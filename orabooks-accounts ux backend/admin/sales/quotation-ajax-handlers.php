<?php
/**
 * Quotation AJAX Handlers
 * Add this code to the end of orabooks-dashboard.php (before the closing PHP tag)
 */

// Generate Quotation Code
add_action('wp_ajax_generate_quotation_code', function(){
    check_ajax_referer('quotation_action_nonce', 'security');
    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_quotation';
    
    // Get last quotation code
    $last = $wpdb->get_var("SELECT quotation_code FROM $table ORDER BY id DESC LIMIT 1");
    $next = 1;
    if ($last && preg_match('/QT-(\\d+)/', $last, $m)) {
        $next = intval($m[1]) + 1;
    }
    $code = 'QT-' . str_pad($next,  5, '0', STR_PAD_LEFT);
    wp_send_json_success(['code' => $code]);
});

// Search Items for Quotation (autocomplete/Select2)
add_action('wp_ajax_search_quotation_items', function(){
    check_ajax_referer('quotation_action_nonce', 'security');
    global $wpdb;
    $term = isset($_POST['term']) ? sanitize_text_field($_POST['term']) : '';
    
    if (strlen($term) < 1) {
        wp_send_json_success([]);
        return;
    }
    
    $like = '%' . $wpdb->esc_like($term) . '%';
    $table = $wpdb->prefix . 'orabooks_db_items';
    
    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT id, item_name, item_code, sku, price, tax_id 
         FROM $table 
         WHERE status=1 AND (item_name LIKE %s OR sku LIKE %s OR item_code LIKE %s) 
         LIMIT 30",
        $like, $like, $like
    ));
    
    $data = [];
    foreach ($rows as $r) {
        $tax_percent = 0;
        if (!empty($r->tax_id)) {
            $tax = $wpdb->get_row($wpdb->prepare(
                "SELECT tax FROM {$wpdb->prefix}orabooks_db_tax WHERE id=%d", 
                intval($r->tax_id)
            ));
            $tax_percent = $tax ? floatval($tax->tax) : 0;
        }
        
        $data[] = [
            'id' => intval($r->id),
            'item_name' => $r->item_name,
            'item_code' => $r->item_code,
            'sku' => $r->sku,
            'price' => floatval($r->price),
            'tax_id' => intval($r->tax_id),
            'tax_percent' => $tax_percent
        ];
    }
    
    wp_send_json_success($data);
});

// Insert Quotation
add_action('wp_ajax_insert_quotation', function(){
    check_ajax_referer('quotation_action_nonce', 'security');
    
    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Unauthorized');
        return;
    }
    
    global $wpdb;
    $quotation_table = $wpdb->prefix . 'orabooks_db_quotation';
    $items_table = $wpdb->prefix . 'orabooks_db_quotationitems';
    
    // Validate required fields
    $warehouse_id = intval($_POST['warehouse_id'] ?? 0);
    $customer_id  = intval($_POST['customer_id'] ?? 0);
    
    if (!$warehouse_id || !$customer_id) {
        wp_send_json_error('Warehouse and Customer are required');
        return;
    }
    
    // Parse items
    $items_json = wp_kses_post($_POST['items_json'] ?? '[]');
    $items = json_decode(stripslashes($items_json), true);
    
    if (empty($items)) {
        wp_send_json_error('At least one item is required');
        return;
    }
    
    // Calculate totals
    $other_charges = floatval($_POST['other_charges_input'] ?? 0);
    $other_tax_id = intval($_POST['other_charges_tax_id'] ?? 0);
    $discount_input = floatval($_POST['discount_to_all_input'] ?? 0);
    $discount_type = sanitize_text_field($_POST['discount_to_all_type'] ?? 'Percentage');
    
    // Other charges tax calculation
    $other_charges_amt = $other_charges;
    if ($other_tax_id > 0) {
        $tax_row = $wpdb->get_row($wpdb->prepare(
            "SELECT tax FROM {$wpdb->prefix}orabooks_db_tax WHERE id=%d", 
            $other_tax_id
        ));
        if ($tax_row) {
            $tax_pct = floatval($tax_row->tax);
            $other_charges_amt = $other_charges + ($other_charges * $tax_pct / 100);
        }
    }
    
    // Insert quotation record
    $quotation_data = [
        'store_id' => intval($_POST['store_id'] ?? 1),
        'warehouse_id' => $warehouse_id,
        'quotation_code' => sanitize_text_field($_POST['quotation_code'] ?? ''),
        'reference_no' => sanitize_text_field($_POST['reference_no'] ?? ''),
        'quotation_date' => sanitize_text_field($_POST['quotation_date'] ?? current_time('Y-m-d')),
        'expire_date' => sanitize_text_field($_POST['expiry_date'] ?? current_time('Y-m-d')),
        'quotation_status' => sanitize_text_field($_POST['quotation_status'] ?? 'Draft'),
        'customer_id' => $customer_id,
        'other_charges_input' => $other_charges,
        'other_charges_tax_id' => $other_tax_id,
        'other_charges_amt' => $other_charges_amt,
        'discount_to_all_input' => $discount_input,
        'discount_to_all_type' => $discount_type,
        'tot_discount_to_all_amt' => floatval($_POST['discount_all_text'] ?? 0),
        'subtotal' => floatval($_POST['subtotal'] ?? 0),
        'round_off' => floatval($_POST['round_off'] ?? 0),
        'grand_total' => floatval($_POST['grand_total'] ?? 0),
        'quotation_note' => sanitize_textarea_field($_POST['quotation_note'] ?? ''),
        'created_date' => current_time('Y-m-d'),
        'created_time' => current_time('H:i:s'),
        'created_by' => get_current_user_id(),
        'system_ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        'system_name' => gethostname(),
        'company_id' => 1,
        'status' => 1
    ];
    
    $inserted = $wpdb->insert($quotation_table, $quotation_data);
    
    if (!$inserted) {
        wp_send_json_error('Failed to insert quotation: ' . $wpdb->last_error);
        return;
    }
    
    $quotation_id = $wpdb->insert_id;
    
    // Insert quotation items
    foreach ($items as $item) {
        $item_data = [
            'quotation_id' => $quotation_id,
            'item_id' => intval($item['item_id'] ?? 0),
            'quotation_qty' => floatval($item['qty'] ?? 0),
            'price_per_unit' => floatval($item['unit_price'] ?? 0),
            'discount_amt' => floatval($item['discount'] ?? 0),
            'tax_type' => floatval($item['tax_percent'] ?? 0),
            'tax_amt' => floatval($item['tax_amt'] ?? 0),
            'total_cost' => floatval($item['total'] ?? 0),
            'status' => 1
        ];
        
        $wpdb->insert($items_table, $item_data);
    }
    
    wp_send_json_success([
        'message' => 'Quotation saved successfully', 
        'quotation_id' => $quotation_id
    ]);
});

// Delete Quotation
add_action('wp_ajax_delete_quotation', function(){
    check_ajax_referer('delete_quotation_nonce', 'security');
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Permission denied');
        return;
    }
    
    global $wpdb;
    $id = intval($_POST['id'] ?? 0);
    $table = $wpdb->prefix . 'orabooks_db_quotation';
    
    // Soft delete - set status to 0
    $deleted = $wpdb->update(
        $table, 
        ['status' => 0], 
        ['id' => $id], 
        ['%d'], 
        ['%d']
    );
    
    if ($deleted !== false) {
        wp_send_json_success('Quotation deleted successfully');
    } else {
        wp_send_json_error('Failed to delete quotation');
    }
});
