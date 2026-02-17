<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Frontend_Inventory_Purchases {

    public function __construct() {
        // AJAX handlers
        add_action('wp_ajax_search_purchase_items', [$this, 'handle_search_purchase_items']);
        add_action('wp_ajax_generate_purchase_code', [$this, 'handle_generate_purchase_code']);
        add_action('wp_ajax_insert_purchase', [$this, 'handle_insert_purchase']);
        add_action('wp_ajax_get_purchase_details', [$this, 'handle_get_purchase_details']);
        add_action('wp_ajax_update_purchase', [$this, 'handle_update_purchase']);
        add_action('wp_ajax_delete_purchase', [$this, 'handle_delete_purchase']);
    }

    public function handle_get_purchase_details() {
        check_ajax_referer('frontend_ajax_nonce', 'security');

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error('Access denied.');
        }
        global $wpdb;
        $id = intval($_GET['id']);
        if(!$id) wp_send_json_error('Invalid ID');

        $purchase = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_purchase WHERE id=%d", $id));
        if(!$purchase) wp_send_json_error('Purchase not found');

        $items = $wpdb->get_results($wpdb->prepare("
            SELECT pi.*, i.item_name, i.item_code, i.sku, i.stock 
            FROM {$wpdb->prefix}orabooks_db_purchaseitems pi
            LEFT JOIN {$wpdb->prefix}orabooks_db_items i ON pi.item_id = i.id
            WHERE pi.purchase_id=%d
        ", $id));

        $payments = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM {$wpdb->prefix}orabooks_db_purchasepayments 
            WHERE purchase_id=%d 
            ORDER BY id ASC
        ", $id));

        wp_send_json_success(['purchase' => $purchase, 'items' => $items, 'payments' => $payments]);
    }

    public function handle_update_purchase() {
        check_ajax_referer('frontend_ajax_nonce', 'security');

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error('Access denied.');
        }
        // Removed auth check as requested
        
        global $wpdb;
        $id = intval($_POST['purchase_id']);
        if(!$id) wp_send_json_error('Invalid Purchase ID');

        $table = $wpdb->prefix . 'orabooks_db_purchase';
        
        // Revert old stock
        $old_purchase = $wpdb->get_row($wpdb->prepare("SELECT warehouse_id, purchase_status FROM {$wpdb->prefix}orabooks_db_purchase WHERE id=%d", $id));
        $old_items = $wpdb->get_results($wpdb->prepare("SELECT item_id, purchase_qty FROM {$wpdb->prefix}orabooks_db_purchaseitems WHERE purchase_id=%d", $id));
        if($old_items && $old_purchase && $old_purchase->purchase_status === 'Received') {
             foreach($old_items as $oi) {
                 $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_items SET stock = stock - %f WHERE id=%d", $oi->purchase_qty, $oi->item_id));
                 
                 // Revert warehouse stock
                 $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty - %f WHERE warehouse_id = %d AND item_id = %d", $oi->purchase_qty, $old_purchase->warehouse_id, $oi->item_id));
             }
        }
        $wpdb->delete($wpdb->prefix . 'orabooks_db_purchaseitems', ['purchase_id' => $id]);

        $warehouse_id = intval($_POST['warehouse_id'] ?? 0);
        $supplier_id  = intval($_POST['supplier_id'] ?? 0);
        
        $other_charges_input   = floatval($_POST['other_charges_input'] ?? 0);
        $other_charges_tax_id  = intval($_POST['other_charges_tax_id'] ?? 0);
        $other_tax_percent = 0;
        if ($other_charges_tax_id > 0) {
            $other_tax_percent = floatval($wpdb->get_var($wpdb->prepare("SELECT tax FROM {$wpdb->prefix}orabooks_db_tax WHERE id = %d", $other_charges_tax_id)));
        }
        $other_charges_amt = $other_charges_input + ($other_charges_input * $other_tax_percent / 100);

        $discount_to_all_input = floatval($_POST['discount_to_all_input'] ?? 0);
        $discount_to_all_type  = sanitize_text_field($_POST['discount_to_all_type'] ?? 'Percentage');
        $subtotal              = floatval($_POST['subtotal'] ?? 0);
        $tot_discount_to_all_amt = ($discount_to_all_type === 'Percentage') ? ($subtotal * $discount_to_all_input / 100) : $discount_to_all_input;

        $data = [
            'warehouse_id'      => $warehouse_id,
            'reference_no'      => sanitize_text_field($_POST['reference_no'] ?? ''),
            'purchase_date'     => sanitize_text_field($_POST['purchase_date'] ?? ''),
            'purchase_status'   => sanitize_text_field($_POST['purchase_status'] ?? 'Received'),
            'supplier_id'       => $supplier_id,
            'other_charges_input'   => $other_charges_input,
            'other_charges_tax_id'  => $other_charges_tax_id,
            'other_charges_amt'     => $other_charges_amt,
            'discount_to_all_input' => $discount_to_all_input,
            'discount_to_all_type'  => $discount_to_all_type,
            'tot_discount_to_all_amt' => $tot_discount_to_all_amt,
            'subtotal'                => $subtotal,
            'round_off'               => floatval($_POST['round_off'] ?? 0),
            'grand_total'             => floatval($_POST['grand_total'] ?? 0),
            'purchase_note'           => sanitize_textarea_field($_POST['purchase_note'] ?? ''),
            'paid_amount'             => floatval($_POST['payment_amount'] ?? 0),
        ];

        if ($data['paid_amount'] > 0) {
            $data['payment_status'] = ($data['paid_amount'] >= $data['grand_total']) ? 'Paid' : 'Partial';
        } else {
            $data['payment_status'] = 'Unpaid';
        }
        
        if ($wpdb->update($table, $data, ['id' => $id])) {
            $this->create_purchase_journal_entry($id);
        }
        
        $items = json_decode(stripslashes($_POST['items_json'] ?? '[]'), true);
        if (is_array($items)) {
            // Delete old items first to avoid duplicates on update
            $wpdb->delete($wpdb->prefix . 'orabooks_db_purchaseitems', ['purchase_id' => $id]);
            
            foreach ($items as $item) {
                if (empty($item['item_id'])) continue;
                
                $item_data = [
                    'store_id' => $store_id,
                    'purchase_id' => $id,
                    'purchase_status' => $data['purchase_status'],
                    'item_id' => intval($item['item_id']),
                    'description' => sanitize_text_field($item['name'] ?? ''),
                    'purchase_qty' => floatval($item['qty'] ?? 0),
                    'price_per_unit' => floatval($item['unit_price'] ?? 0),
                    'tax_type' => 'Percentage',
                    'tax_id' => 0,
                    'tax_amt' => floatval($item['tax_amt'] ?? 0),
                    'discount_type' => 'Fixed',
                    'discount_input' => floatval($item['discount'] ?? 0),
                    'discount_amt' => floatval($item['discount'] ?? 0),
                    'unit_total_cost' => floatval($item['unit_price'] ?? 0) * floatval($item['qty'] ?? 0),
                    'total_cost' => floatval($item['total'] ?? 0),
                    'status' => 1,
                ];
                $wpdb->insert($wpdb->prefix . 'orabooks_db_purchaseitems', $item_data);
                
                if ($data['purchase_status'] == 'Received') {
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_items SET stock = stock + %f WHERE id = %d", $item_data['purchase_qty'], $item_data['item_id']));
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_items SET purchase_price = %f WHERE id = %d", $item_data['price_per_unit'], $item_data['item_id']));

                    // Update warehouse stock
                    $wh_res = $wpdb->get_row($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_db_warehouseitems WHERE warehouse_id = %d AND item_id = %d", $warehouse_id, $item_data['item_id']));
                    if ($wh_res) {
                        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty + %f WHERE id = %d", $item_data['purchase_qty'], $wh_res->id));
                    } else {
                        $wpdb->insert($wpdb->prefix . 'orabooks_db_warehouseitems', [
                            'store_id' => $store_id,
                            'warehouse_id' => $warehouse_id,
                            'item_id' => $item_data['item_id'],
                            'available_qty' => $item_data['purchase_qty']
                        ]);
                    }
                }
            }
        }

        if (floatval($_POST['payment_amount'] ?? 0) > 0) {
            $payment_type_id = intval($_POST['payment_type_id'] ?? 0);
            $account_id = intval($_POST['account_id'] ?? 0);
            
            // Revert old transactions
            $payment_ids = $wpdb->get_col($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_db_purchasepayments WHERE purchase_id = %d", $id));
            if(!empty($payment_ids)) {
                 $id_str = implode(',', array_map('intval', $payment_ids));
                 $old_transactions = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}orabooks_ac_transactions WHERE ref_purchasepayments_id IN ($id_str)");
                 foreach ($old_transactions as $ot) {
                    if ($ot->credit_account_id > 0) {
                        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance + %f WHERE id = %d", $ot->credit_amt, $ot->credit_account_id));
                    }
                    if ($ot->debit_account_id > 0) {
                        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance - %f WHERE id = %d", $ot->debit_amt, $ot->debit_account_id));
                    }
                 }
                 $wpdb->query("DELETE FROM {$wpdb->prefix}orabooks_ac_transactions WHERE ref_purchasepayments_id IN ($id_str)");
                 $wpdb->query("DELETE FROM {$wpdb->prefix}orabooks_db_supplier_payments WHERE purchasepayment_id IN ($id_str)");
            }
            $wpdb->delete($wpdb->prefix . 'orabooks_db_purchasepayments', ['purchase_id' => $id]);

            $payment_code = $this->generate_purchase_payment_code();
            $payment_count_id = $wpdb->get_var($wpdb->prepare("SELECT MAX(count_id) FROM {$wpdb->prefix}orabooks_db_purchasepayments WHERE store_id = %d", $store_id));
            $payment_count_id = ($payment_count_id) ? intval($payment_count_id) + 1 : 1;

            $paydata = [
                'store_id'      => $store_id,
                'count_id'      => $payment_count_id,
                'purchase_id'   => $id,
                'payment_code'  => $payment_code,
                'short_code'    => $payment_code,
                'payment_date'  => $data['purchase_date'],
                'payment_type'  => $payment_type_id,
                'payment'       => floatval($_POST['payment_amount'] ?? 0),
                'payment_note'  => sanitize_textarea_field($_POST['payment_note'] ?? ''),
                'account_id'    => $account_id,
                'system_ip'     => $system_ip,
                'system_name'   => 'System',
                'created_time'  => current_time('H:i:s'),
                'created_date'  => current_time('Y-m-d'),
                'created_by'    => $created_by,
                'status'        => 1,
                'supplier_id'   => $supplier_id,
            ];
            $wpdb->insert($wpdb->prefix . 'orabooks_db_purchasepayments', $paydata);
            $purchasepayment_id = $wpdb->insert_id;

            // Insert into orabooks_db_supplier_payments
            $wpdb->insert($wpdb->prefix . 'orabooks_db_supplier_payments', [
                'purchasepayment_id' => $purchasepayment_id,
                'supplier_id'        => $supplier_id,
                'payment_date'       => $paydata['payment_date'],
                'payment_type'       => $paydata['payment_type'],
                'payment'            => $paydata['payment'],
                'payment_note'       => $paydata['payment_note'],
                'system_ip'          => $paydata['system_ip'],
                'system_name'        => $paydata['system_name'],
                'created_time'       => $paydata['created_time'],
                'created_date'       => $paydata['created_date'],
                'created_by'         => $paydata['created_by'],
                'status'             => 1
            ]);

            // Get Supplier Account from orabooks_ac_accounts
            $supplier_account_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_accounts WHERE supplier_id = %d", $supplier_id));

            // Insert into orabooks_ac_transactions
            if ($paydata['account_id'] > 0 || $supplier_account_id > 0) {
                $wpdb->insert($wpdb->prefix . 'orabooks_ac_transactions', [
                    'store_id'          => $store_id,
                    'payment_code'      => $payment_code,
                    'transaction_date'  => $data['purchase_date'],
                    'transaction_type'  => 'Purchase',
                    'debit_account_id'  => $supplier_account_id,
                    'credit_account_id' => $paydata['account_id'],
                    'debit_amt'         => $paydata['payment'],
                    'note'              => $paydata['payment_note'],
                    'created_by'        => $created_by,
                    'created_date'      => current_time('Y-m-d'),
                    'ref_purchasepayments_id' => $purchasepayment_id,
                    'supplier_id'       => $supplier_id,
                    'short_code'        => $payment_code,
                ]);

                // Update Account Balances
                if ($paydata['account_id'] > 0) {
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance - %f WHERE id = %d", $paydata['payment'], $paydata['account_id']));
                }
                if ($supplier_account_id > 0) {
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance + %f WHERE id = %d", $paydata['payment'], $supplier_account_id));
                }
            }
        }
        
        wp_send_json_success(['message' => 'Purchase updated successfully', 'purchase_id' => $id]);
    }

    public function handle_search_purchase_items() {
        check_ajax_referer('frontend_ajax_nonce', 'security');

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error('Access denied.');
        }
        global $wpdb;
        $term = isset($_POST['term']) ? sanitize_text_field($_POST['term']) : '';
        
        $like = '%' . $wpdb->esc_like($term) . '%';
        $table = $wpdb->prefix . 'orabooks_db_items';
        
        $sql = "SELECT id, item_name, item_code, sku, price, purchase_price, tax_id, stock FROM $table WHERE (item_name LIKE %s OR sku LIKE %s OR item_code LIKE %s) AND status=1 LIMIT 50";
        
        if (empty($term)) {
            $sql = "SELECT id, item_name, item_code, sku, price, purchase_price, tax_id, stock FROM $table WHERE status=1 LIMIT 50";
            $rows = $wpdb->get_results($sql);
        } else {
            $rows = $wpdb->get_results($wpdb->prepare($sql, $like, $like, $like));
        }

        $data = [];
        foreach ($rows as $r) {
            $tax_percent = 0;
            if (!empty($r->tax_id)) {
                $tax = $wpdb->get_row($wpdb->prepare("SELECT tax FROM {$wpdb->prefix}orabooks_db_tax WHERE id=%d", intval($r->tax_id)));
                $tax_percent = $tax ? floatval($tax->tax) : 0;
            }
            $data[] = [
                'id' => intval($r->id),
                'item_name' => $r->item_name,
                'item_code' => $r->item_code,
                'sku' => $r->sku,
                'purchase_price' => floatval($r->purchase_price ?: $r->price),
                'tax_percent' => $tax_percent,
                'stock' => floatval($r->stock)
            ];
        }
        wp_send_json_success($data);
    }

    public function handle_delete_purchase() {
        check_ajax_referer('frontend_ajax_nonce', 'security');

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error('Access denied.');
        }
        // Removed auth check as requested
        
        global $wpdb;
        $id = intval($_POST['purchase_id']);
        if (!$id) wp_send_json_error('Invalid ID');

        // Revert stock if purchase was 'Received'
        $purchase = $wpdb->get_row($wpdb->prepare("SELECT warehouse_id, purchase_status FROM {$wpdb->prefix}orabooks_db_purchase WHERE id=%d", $id));
        if ($purchase && $purchase->purchase_status === 'Received') {
            $items = $wpdb->get_results($wpdb->prepare("SELECT item_id, purchase_qty FROM {$wpdb->prefix}orabooks_db_purchaseitems WHERE purchase_id=%d", $id));
            if ($items) {
                foreach ($items as $item) {
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_items SET stock = stock - %f WHERE id=%d", $item->purchase_qty, $item->item_id));
                    
                    // Revert warehouse stock
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty - %f WHERE warehouse_id = %d AND item_id = %d", $item->purchase_qty, $purchase->warehouse_id, $item->item_id));
                }
            }
        }

        // Revert payment balances before deletion
        $transactions = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_ac_transactions WHERE ref_purchasepayments_id IN (SELECT id FROM {$wpdb->prefix}orabooks_db_purchasepayments WHERE purchase_id = %d)", $id));
        foreach ($transactions as $t) {
            if ($t->credit_account_id > 0) {
                $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance + %f WHERE id = %d", $t->credit_amt, $t->credit_account_id));
            }
            if ($t->debit_account_id > 0) {
                $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance - %f WHERE id = %d", $t->debit_amt, $t->debit_account_id));
            }
        }

        // Delete records
        $wpdb->delete($wpdb->prefix . 'orabooks_db_purchase', ['id' => $id]);
        $wpdb->delete($wpdb->prefix . 'orabooks_db_purchaseitems', ['purchase_id' => $id]);
        
        // Get payment IDs to delete from transactions
        $payment_ids = $wpdb->get_col($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_db_purchasepayments WHERE purchase_id = %d", $id));
        if(!empty($payment_ids)) {
             $wpdb->query("DELETE FROM {$wpdb->prefix}orabooks_ac_transactions WHERE ref_purchasepayments_id IN (" . implode(',', array_map('intval', $payment_ids)) . ")");
        }

        $wpdb->delete($wpdb->prefix . 'orabooks_db_purchasepayments', ['purchase_id' => $id]);

        // Delete Journal Entry
        $existing_entry_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_journal_entry WHERE source_type = 'Purchase' AND source_id = %d", $id));
        if ($existing_entry_id) {
            $wpdb->delete($wpdb->prefix . 'orabooks_ac_journal_line', ['journal_entry_id' => $existing_entry_id]);
            $wpdb->delete($wpdb->prefix . 'orabooks_ac_journal_entry', ['id' => $existing_entry_id]);
        }

        wp_send_json_success('Purchase deleted successfully');
    }

    public function handle_generate_purchase_code() {
        check_ajax_referer('frontend_ajax_nonce', 'security');

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error('Access denied.');
        }
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_purchase';
        $store_table = $wpdb->prefix . 'orabooks_db_store';
        
        // Fetch prefix from store settings
        $prefix = $wpdb->get_var("SELECT purchase_init FROM $store_table WHERE id = 1");
        if (!$prefix) {
            $prefix = 'PUR-';
        }

        // Check if table exists
        if($wpdb->get_var("SHOW TABLES LIKE '$table'") != $table) {
             wp_send_json_success(['code' => $prefix . str_pad(1, 6, '0', STR_PAD_LEFT)]);
             return;
        }

        $last = $wpdb->get_var("SELECT purchase_code FROM $table WHERE purchase_code LIKE '$prefix%' ORDER BY id DESC LIMIT 1");
        $next = 1;
        if ($last) {
            $num = str_replace($prefix, '', $last);
            if (is_numeric($num)) {
                $next = intval($num) + 1;
            }
        }
        $code = $prefix . str_pad($next, 6, '0', STR_PAD_LEFT);
        wp_send_json_success(['code' => $code]);
    }

    private function generate_purchase_payment_code() {
        global $wpdb;
        $store_prefix = $wpdb->get_var("SELECT purchase_payment_init FROM {$wpdb->prefix}orabooks_db_store LIMIT 1");
        if (empty($store_prefix)) {
            $store_prefix = 'PP-';
        }

        $table = $wpdb->prefix . 'orabooks_db_purchasepayments';
        $last = $wpdb->get_var("SELECT payment_code FROM $table WHERE payment_code LIKE '$store_prefix%' ORDER BY id DESC LIMIT 1");
        $next = 1;
        if ($last) {
            $last_num = str_replace($store_prefix, '', $last);
            if (is_numeric($last_num)) {
                $next = intval($last_num) + 1;
            }
        }
        
        return $store_prefix . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    public function handle_insert_purchase() {
        check_ajax_referer('frontend_ajax_nonce', 'security');

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error('Access denied.');
        }
        // Removed auth check as requested
        
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_purchase';
        
        $warehouse_id = intval($_POST['warehouse_id'] ?? 0);
        $supplier_id  = intval($_POST['supplier_id'] ?? 0);
        $created_by   = get_current_user_id();
        $system_ip    = sanitize_text_field($_SERVER['REMOTE_ADDR']);

        // Prevent Duplicate: Check if purchase_code already exists
        $purchase_code = sanitize_text_field($_POST['purchase_code'] ?? '');
        if (!empty($purchase_code)) {
            $existing_purchase = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE purchase_code = %s", $purchase_code));
            if ($existing_purchase) {
                wp_send_json_error(['message' => 'Duplicate Entry: Purchase code ' . $purchase_code . ' already exists.']);
            }
        }

        if (!$warehouse_id || !$supplier_id) wp_send_json_error('Warehouse and Supplier required');

        $items_json = wp_kses_post($_POST['items_json'] ?? '[]');
        
        $store_id = intval($_POST['store_id'] ?? 1);
        $count_id = $wpdb->get_var($wpdb->prepare("SELECT MAX(count_id) FROM $table WHERE store_id = %d", $store_id));
        $count_id = ($count_id) ? intval($count_id) + 1 : 1;

        $other_charges_input   = floatval($_POST['other_charges_input'] ?? 0);
        $other_charges_tax_id  = intval($_POST['other_charges_tax_id'] ?? 0);
        $other_tax_percent = 0;
        if ($other_charges_tax_id > 0) {
            $other_tax_percent = floatval($wpdb->get_var($wpdb->prepare("SELECT tax FROM {$wpdb->prefix}orabooks_db_tax WHERE id = %d", $other_charges_tax_id)));
        }
        $other_charges_amt = $other_charges_input + ($other_charges_input * $other_tax_percent / 100);

        $discount_to_all_input = floatval($_POST['discount_to_all_input'] ?? 0);
        $discount_to_all_type  = sanitize_text_field($_POST['discount_to_all_type'] ?? 'Percentage');
        $subtotal              = floatval($_POST['subtotal'] ?? 0);
        $tot_discount_to_all_amt = ($discount_to_all_type === 'Percentage') ? ($subtotal * $discount_to_all_input / 100) : $discount_to_all_input;

        $data = [
            'store_id'          => $store_id,
            'count_id'          => $count_id,
            'warehouse_id'      => $warehouse_id,
            'purchase_code'     => sanitize_text_field($_POST['purchase_code'] ?? ''),
            'reference_no'      => sanitize_text_field($_POST['reference_no'] ?? ''),
            'purchase_date'     => sanitize_text_field($_POST['purchase_date'] ?? current_time('Y-m-d')),
            'purchase_status'   => sanitize_text_field($_POST['purchase_status'] ?? 'Received'),
            'supplier_id'       => $supplier_id,
            'other_charges_input'   => $other_charges_input,
            'other_charges_tax_id'  => $other_charges_tax_id,
            'other_charges_amt'     => $other_charges_amt,
            'discount_to_all_input' => $discount_to_all_input,
            'discount_to_all_type'  => $discount_to_all_type,
            'tot_discount_to_all_amt' => $tot_discount_to_all_amt,
            'subtotal'                => $subtotal,
            'round_off'               => floatval($_POST['round_off'] ?? 0),
            'grand_total'             => floatval($_POST['grand_total'] ?? 0),
            'purchase_note'           => sanitize_textarea_field($_POST['purchase_note'] ?? ''),
            'payment_status'          => 'Unpaid',
            'paid_amount'             => floatval($_POST['payment_amount'] ?? 0),
            'created_date'            => current_time('Y-m-d'),
            'created_time'            => current_time('H:i:s'),
            'created_by'              => $created_by,
            'system_ip'               => $system_ip,
            'system_name'             => 'System',
            'company_id'              => 1,
            'status'                  => 1,
            'return_bit'              => 0,
        ];

        if ($data['paid_amount'] > 0) {
            if ($data['paid_amount'] >= $data['grand_total']) {
                $data['payment_status'] = 'Paid';
            } else {
                $data['payment_status'] = 'Partial';
            }
        } else {
            $data['payment_status'] = 'Due';
        }

        $inserted = $wpdb->insert($table, $data);
        if (!$inserted) wp_send_json_error('DB insert failed: ' . $wpdb->last_error);

        $last_id = $wpdb->insert_id;
        
        // Items
        $items = json_decode(stripslashes($_POST['items_json']), true);
        if (is_array($items) && count($items) > 0) {
            foreach ($items as $item) {
                if (empty($item['item_id'])) continue;

                $item_data = [
                    'store_id' => $data['store_id'],
                    'purchase_id' => $last_id,
                    'purchase_status' => $data['purchase_status'],
                    'item_id' => intval($item['item_id']),
                    'description' => sanitize_text_field($item['name'] ?? ''),
                    'purchase_qty' => floatval($item['qty'] ?? 0),
                    'price_per_unit' => floatval($item['unit_price'] ?? 0),
                    'tax_type' => 'Percentage',
                    'tax_id' => 0,
                    'tax_amt' => floatval($item['tax_amt'] ?? 0),
                    'discount_type' => 'Fixed',
                    'discount_input' => floatval($item['discount'] ?? 0),
                    'discount_amt' => floatval($item['discount'] ?? 0),
                    'unit_total_cost' => floatval($item['unit_price'] ?? 0) * floatval($item['qty'] ?? 0),
                    'total_cost' => floatval($item['total'] ?? 0),
                    'status' => 1,
                ];
                $wpdb->insert($wpdb->prefix . 'orabooks_db_purchaseitems', $item_data);
                
                // Update stock (Increment)
                if ($data['purchase_status'] == 'Received') {
                    $wpdb->query($wpdb->prepare(
                        "UPDATE {$wpdb->prefix}orabooks_db_items SET stock = stock + %f WHERE id = %d",
                        $item_data['purchase_qty'],
                        $item_data['item_id']
                    ));
                    
                    // Update Item Purchase Price to latest
                    $wpdb->query($wpdb->prepare(
                         "UPDATE {$wpdb->prefix}orabooks_db_items SET purchase_price = %f WHERE id = %d",
                         $item_data['price_per_unit'],
                         $item_data['item_id']
                    ));

                    // Update warehouse stock
                    $wh_res = $wpdb->get_row($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_db_warehouseitems WHERE warehouse_id = %d AND item_id = %d", $warehouse_id, $item_data['item_id']));
                    if ($wh_res) {
                        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty + %f WHERE id = %d", $item_data['purchase_qty'], $wh_res->id));
                    } else {
                        $wpdb->insert($wpdb->prefix . 'orabooks_db_warehouseitems', [
                            'store_id' => $data['store_id'],
                            'warehouse_id' => $warehouse_id,
                            'item_id' => $item_data['item_id'],
                            'available_qty' => $item_data['purchase_qty']
                        ]);
                    }
                }
            }
        }
        
        // Payments
        if(floatval($_POST['payment_amount'] ?? 0) > 0) {
            $payment_type_id = intval($_POST['payment_type_id'] ?? 0);
            $account_id = intval($_POST['account_id'] ?? 0);
            
            $payment_code = $this->generate_purchase_payment_code();
            $payment_count_id = $wpdb->get_var($wpdb->prepare("SELECT MAX(count_id) FROM {$wpdb->prefix}orabooks_db_purchasepayments WHERE store_id = %d", $store_id));
            $payment_count_id = ($payment_count_id) ? intval($payment_count_id) + 1 : 1;

            $paydata = [
                'store_id'      => $store_id,
                'count_id'      => $payment_count_id,
                'purchase_id'   => $last_id,
                'payment_code'  => $payment_code,
                'short_code'    => $payment_code,
                'payment_date'  => $data['purchase_date'],
                'payment_type'  => $payment_type_id,
                'payment'       => floatval($_POST['payment_amount'] ?? 0),
                'payment_note'  => sanitize_textarea_field($_POST['payment_note'] ?? ''),
                'account_id'    => $account_id,
                'system_ip'     => $system_ip,
                'system_name'   => 'System',
                'created_time'  => current_time('H:i:s'),
                'created_date'  => current_time('Y-m-d'),
                'created_by'    => $created_by,
                'status'        => 1,
                'supplier_id'   => $supplier_id,
            ];
            $wpdb->insert($wpdb->prefix . 'orabooks_db_purchasepayments', $paydata);
            $purchasepayment_id = $wpdb->insert_id;

            // Insert into orabooks_db_supplier_payments
            $wpdb->insert($wpdb->prefix . 'orabooks_db_supplier_payments', [
                'purchasepayment_id' => $purchasepayment_id,
                'supplier_id'        => $supplier_id,
                'payment_date'       => $paydata['payment_date'],
                'payment_type'       => $paydata['payment_type'],
                'payment'            => $paydata['payment'],
                'payment_note'       => $paydata['payment_note'],
                'system_ip'          => $paydata['system_ip'],
                'system_name'        => $paydata['system_name'],
                'created_time'       => $paydata['created_time'],
                'created_date'       => $paydata['created_date'],
                'created_by'         => $paydata['created_by'],
                'status'             => 1
            ]);

            // Get Supplier Account from orabooks_ac_accounts
            $supplier_account_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_accounts WHERE supplier_id = %d", $supplier_id));

            // Insert into orabooks_ac_transactions
            if ($paydata['account_id'] > 0 || $supplier_account_id > 0) {
                $wpdb->insert($wpdb->prefix . 'orabooks_ac_transactions', [
                    'store_id'          => $data['store_id'],
                    'payment_code'      => $payment_code,
                    'transaction_date'  => $data['purchase_date'],
                    'transaction_type'  => 'Purchase',
                    'debit_account_id'  => $supplier_account_id,
                    'credit_account_id' => $paydata['account_id'],
                    'debit_amt'         => $paydata['payment'],
                    'note'              => $paydata['payment_note'],
                    'created_by'        => $created_by,
                    'created_date'      => current_time('Y-m-d'),
                    'ref_purchasepayments_id' => $purchasepayment_id,
                    'supplier_id'       => $supplier_id,
                    'short_code'        => $payment_code,
                ]);

                // Update Account Balances
                if ($paydata['account_id'] > 0) {
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance - %f WHERE id = %d", $paydata['payment'], $paydata['account_id']));
                }
                if ($supplier_account_id > 0) {
                    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_ac_accounts SET balance = balance + %f WHERE id = %d", $paydata['payment'], $supplier_account_id));
                }
            }
        }

        if ($inserted) {
            $this->create_purchase_journal_entry($last_id);
        }

        wp_send_json_success(['message' => 'Purchase saved successfully', 'purchase_id' => $last_id]);
    }

    /**
     * Create IFRS Journal Entry for Purchase
     */
    private function create_purchase_journal_entry($purchase_id) {
        global $wpdb;

        // Fetch Purchase Details
        $purchase = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_purchase WHERE id = %d", $purchase_id));
        if (!$purchase) return;

        $store_id    = $purchase->store_id;
        $supplier_id = $purchase->supplier_id;
        $grand_total = floatval($purchase->grand_total);
        $paid_amount = floatval($purchase->paid_amount);
        $due_amount  = $grand_total - $paid_amount;
        $purchase_date  = $purchase->purchase_date;

        // Fetch Currency
        $currency_code = $wpdb->get_var($wpdb->prepare("SELECT currency_code FROM {$wpdb->prefix}orabooks_db_currency WHERE id = (SELECT currency_id FROM {$wpdb->prefix}orabooks_db_store WHERE id = %d LIMIT 1)", $store_id));
        if (!$currency_code) $currency_code = 'BDT';

        // 1. Find Accounts (Filtered by store_id)
        // Inventory Account (Lookup by code 1100 or name)
        $inventory_account_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_accounts WHERE store_id = %d AND (account_code = '1100' OR account_name LIKE '%%Inventory%%' OR account_name LIKE '%%Stock%%') AND status=1 LIMIT 1", $store_id));
        
        // Accounts Payable Account (Supplier specific or general AP)
        $ap_account_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_accounts WHERE store_id = %d AND supplier_id = %d AND status=1 LIMIT 1", $store_id, $supplier_id));
        if (!$ap_account_id) {
            $ap_account_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_accounts WHERE store_id = %d AND (account_code = '2000' OR account_name LIKE '%%Accounts Payable%%' OR account_name LIKE '%%Creditors%%') AND status=1 LIMIT 1", $store_id));
        }

        // Cash/Bank Account (From payment record)
        $payment = $wpdb->get_row($wpdb->prepare("SELECT account_id FROM {$wpdb->prefix}orabooks_db_purchasepayments WHERE purchase_id = %d ORDER BY id DESC LIMIT 1", $purchase_id));
        $cash_account_id = $payment ? intval($payment->account_id) : 0;
        if (!$cash_account_id && $paid_amount > 0) {
             $cash_account_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_accounts WHERE store_id = %d AND (account_code = '1000' OR account_name LIKE '%%Cash%%' OR account_name LIKE '%%Bank%%' OR account_name LIKE '%%Petty%%') AND status=1 LIMIT 1", $store_id));
        }

        // Generate Entry Number
        $entry_number = 'JE-PUR-' . str_pad($purchase_id, 6, '0', STR_PAD_LEFT);

        // Check if journal entry already exists for this purchase
        $existing_entry_id = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_ac_journal_entry WHERE source_type = 'Purchase' AND source_id = %d", $purchase_id));
        if ($existing_entry_id) {
            $wpdb->delete($wpdb->prefix . 'orabooks_ac_journal_line', ['journal_entry_id' => $existing_entry_id]);
            $wpdb->delete($wpdb->prefix . 'orabooks_ac_journal_entry', ['id' => $existing_entry_id]);
        }

        // 2. Insert Journal Entry (wpf_orabooks_ac_journal_entry)
        $entry_data = [
            'store_id'        => $store_id,
            'organization_id' => $store_id,
            'entry_number'    => $entry_number,
            'entry_date'      => $purchase_date,
            'posting_date'    => $purchase_date,
            'document_date'   => $purchase_date,
            'description'     => 'Purchase Journal Entry for ' . $purchase->purchase_code,
            'source_type'     => 'Purchase',
            'source_id'       => $purchase_id,
            'status'          => 'Posted',
            'currency'        => $currency_code,
            'base_currency'   => $currency_code,
            'total_debit'     => $grand_total,
            'total_credit'    => $grand_total,
            'created_by'      => $purchase->created_by,
            'created_at'      => current_time('mysql'),
            'posted_at'       => current_time('mysql'),
            'locked'          => 1
        ];
        
        $wpdb->insert($wpdb->prefix . 'orabooks_ac_journal_entry', $entry_data);
        $journal_entry_id = $wpdb->insert_id;

        if (!$journal_entry_id) return;

        // 3. Insert Journal Lines (wpf_orabooks_ac_journal_line)
        $line_num = 1;

        // --- DEBIT: Inventory (Total Amount) ---
        if ($inventory_account_id) {
            $wpdb->insert($wpdb->prefix . 'orabooks_ac_journal_line', [
                'journal_entry_id' => $journal_entry_id,
                'account_id'       => $inventory_account_id,
                'description'      => 'Inventory - ' . $purchase->purchase_code,
                'debit'            => $grand_total,
                'credit'           => 0,
                'debit_amt'        => $grand_total,
                'credit_amt'       => 0,
                'currency'         => $currency_code,
                'exchange_rate'    => 1,
                'amount_base'      => $grand_total,
                'line_number'      => $line_num++,
                'status'           => 1
            ]);
        }

        // --- CREDIT: Cash/Bank (Paid Portion) ---
        if ($paid_amount > 0 && $cash_account_id) {
            $wpdb->insert($wpdb->prefix . 'orabooks_ac_journal_line', [
                'journal_entry_id' => $journal_entry_id,
                'account_id'       => $cash_account_id,
                'contact_id'       => $supplier_id,
                'description'      => 'Cash/Bank Paid - ' . $purchase->purchase_code,
                'debit'            => 0,
                'credit'           => $paid_amount,
                'debit_amt'        => 0,
                'credit_amt'       => $paid_amount,
                'currency'         => $currency_code,
                'exchange_rate'    => 1,
                'amount_base'      => $paid_amount,
                'line_number'      => $line_num++,
                'status'           => 1
            ]);
        }

        // --- CREDIT: Accounts Payable (Due Portion) ---
        if ($due_amount > 0 && $ap_account_id) {
            $wpdb->insert($wpdb->prefix . 'orabooks_ac_journal_line', [
                'journal_entry_id' => $journal_entry_id,
                'account_id'       => $ap_account_id,
                'contact_id'       => $supplier_id,
                'description'      => 'Accounts Payable - ' . $purchase->purchase_code,
                'debit'            => 0,
                'credit'           => $due_amount,
                'debit_amt'        => 0,
                'credit_amt'       => $due_amount,
                'currency'         => $currency_code,
                'exchange_rate'    => 1,
                'amount_base'      => $due_amount,
                'line_number'      => $line_num++,
                'status'           => 1
            ]);
        }
    }
}

new Frontend_Inventory_Purchases();
