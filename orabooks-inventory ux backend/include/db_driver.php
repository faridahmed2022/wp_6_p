<?php
// ======================================================
// AJAX: Toggle User/Account/Supplier Status (Active/Inactive)
// ======================================================

add_action('wp_ajax_orabooks_toggle_status', function() {
    global $wpdb;

    $table_name = sanitize_text_field($_POST['table'] ?? '');
    $id = intval($_POST['id'] ?? 0);
    $status = intval($_POST['status'] ?? 0);
    $nonce = $_POST['_wpnonce'] ?? '';
    // alert($table_name);
    if (!wp_verify_nonce($nonce, 'toggle_status_' . $id)) {
        wp_send_json_error('Security check failed.');
    }

    $new_status = ($status === 1) ? 0 : 1;

    $updated = $wpdb->update(
        $table_name,
        ['status' => $new_status],
        ['id' => $id],
        ['%d'],
        ['%d']
    );

    if ($updated !== false) {
        wp_send_json_success(['new_status' => $new_status]);
    } else {
        wp_send_json_error('Database update failed.');
    }
});

// ======================================================
// AJAX: Add Supplier
// ======================================================
function orabooks_enqueue_admin_scripts($hook) {
    wp_enqueue_script('jquery');
    wp_localize_script('jquery', 'ajax_object', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
}
add_action('admin_enqueue_scripts', 'orabooks_enqueue_admin_scripts');

add_action('wp_ajax_insert_supplier', 'orabooks_insert_supplier_callback');
add_action('wp_ajax_nopriv_insert_supplier', 'orabooks_insert_supplier_callback');

function orabooks_insert_supplier_callback() {
    global $wpdb;

    if (
        !isset($_POST['add_supplier_nonce']) ||
        !wp_verify_nonce($_POST['add_supplier_nonce'], 'add_supplier_nonce_action')
    ) {
        wp_send_json_error('Invalid nonce.');
    }

    $table = $wpdb->prefix . 'orabooks_db_suppliers';
    $system_ip   = sanitize_text_field(gethostbyname(gethostname()));
    $system_name = sanitize_text_field(gethostname());
    $user_id     = get_current_user_id();

    $data = [
        'supplier_name'   => sanitize_text_field($_POST['supplier_name'] ?? ''),
        'mobile'          => sanitize_text_field($_POST['mobile'] ?? ''),
        'email'           => sanitize_email($_POST['email'] ?? ''),
        'phone'           => sanitize_text_field($_POST['phone'] ?? ''),
        'gstin'           => sanitize_text_field($_POST['gst_number'] ?? ''),
        'tax_number'      => sanitize_text_field($_POST['tax_number'] ?? ''),
        'opening_balance' => floatval($_POST['opening_balance'] ?? 0),
        'country_id'      => sanitize_text_field($_POST['country'] ?? ''),
        'state_id'        => sanitize_text_field($_POST['state'] ?? ''),
        'city'            => sanitize_text_field($_POST['city'] ?? ''),
        'postcode'        => sanitize_text_field($_POST['postcode'] ?? ''),
        'address'         => sanitize_textarea_field($_POST['address'] ?? ''),
        'system_ip'       => $system_ip,
        'system_name'     => $system_name,
        'created_date'    => date('Y-m-d'),
        'created_time'    => current_time('mysql'),
        'created_by'      => $user_id,
        'status'          => 1
    ];

    $inserted = $wpdb->insert($table, $data);

    if ($inserted) {
        wp_send_json_success('Supplier inserted successfully.');
    } else {
        wp_send_json_error('Database insert failed: ' . $wpdb->last_error);
    }

    wp_die();
}

// --- Update Supplier ---
add_action('wp_ajax_update_supplier', 'orabooks_update_supplier');
function orabooks_update_supplier() {
    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_suppliers';

    if (!isset($_POST['edit_supplier_nonce']) || !wp_verify_nonce($_POST['edit_supplier_nonce'], 'edit_supplier_nonce_action')) {
        wp_send_json_error('Security check failed');
    }

    $id = intval($_POST['supplier_id']);
    if (!$id) wp_send_json_error('Invalid Supplier ID');

    $data = [
        'supplier_name' => sanitize_text_field($_POST['supplier_name'] ?? ''),
        'mobile'        => sanitize_text_field($_POST['mobile'] ?? ''),
        'email'         => sanitize_email($_POST['email'] ?? ''),
        'phone'         => sanitize_text_field($_POST['phone'] ?? ''),
        'gstin'         => sanitize_text_field($_POST['gst_number'] ?? ''),
        'tax_number'    => sanitize_text_field($_POST['tax_number'] ?? ''),
        'opening_balance' => floatval($_POST['opening_balance'] ?? 0),
        'country_id'    => sanitize_text_field($_POST['country'] ?? ''),
        'state_id'      => sanitize_text_field($_POST['state'] ?? ''),
        'city'          => sanitize_text_field($_POST['city'] ?? ''),
        'postcode'      => sanitize_text_field($_POST['postcode'] ?? ''),
        'address'       => sanitize_textarea_field($_POST['address'] ?? ''),
    ];

    $updated = $wpdb->update($table, $data, ['id' => $id]);

    if ($updated !== false) {
        wp_send_json_success(['message' => 'Supplier updated successfully']);
    } else {
        wp_send_json_error($wpdb->last_error ?: 'Update failed');
    }
}

// --- --- Insert Item --- ---
add_action('wp_ajax_insert_item', 'orabooks_insert_item');
add_action('wp_ajax_nopriv_insert_item', 'orabooks_insert_item');
function orabooks_insert_item() {
    
    check_ajax_referer('ajax-nonce', 'security');
    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_items';
    $whtable = $wpdb->prefix . 'orabooks_db_warehouseitems';
    
    // 🖼️ Image upload handling
    if (!empty($_FILES['item_image']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        $upload = wp_handle_upload($_FILES['item_image'], ['test_form' => false]);
        if (isset($upload['url'])) {
            $image_url = esc_url_raw($upload['url']);
        } else {
            wp_send_json_error('Image upload failed.');
        }
    } else {
        $image_url = '';
    }
    //Image upload end
    
    $data = [
        'store_id' => intval($_POST['store_id']),
        'count_id' => intval($_POST['count_id']),
        'item_code' => sanitize_text_field($_POST['item_code']),
        'item_name' => sanitize_text_field($_POST['item_name']),
        'category_id' => intval($_POST['category_id']),
        'brand_id' => intval($_POST['brand_id']),
        'unit_id' => intval($_POST['unit_id']),
        'sku' => sanitize_text_field($_POST['sku']),
        'hsn' => sanitize_text_field($_POST['hsn']),
        'alert_qty' => floatval($_POST['alert_qty']),
        'seller_points' => floatval($_POST['seller_points']),
        'custom_barcode' => floatval($_POST['custom_barcode']),
        'description' => sanitize_textarea_field($_POST['description']),
        'item_image' => $image_url,
        'discount_type' => sanitize_text_field($_POST['discount_type']),
        'discount' => floatval($_POST['discount']),
        'price' => floatval($_POST['price']),
        'tax_id' => intval($_POST['tax_id']),
        'purchase_price' => floatval($_POST['purchase_price']),
        'tax_type' => sanitize_text_field($_POST['tax_type']),
        'profit_margin' => floatval($_POST['profit_margin']),
        'sales_price' => floatval($_POST['sales_price']),
        'mrp' => floatval($_POST['mrp']),
        'stock' => floatval($_POST['adjustment_qty']),
        'item_group' => floatval($_POST['item_group']),
        //'warehouse_id' => intval($_POST['warehouse_id']),
        'created_date' => current_time('Y-m-d'),
        'created_time' => current_time('H:i:s'),
        'created_by' => get_current_user_id(),
        'status' => 1,
    ];

    $inserted = $wpdb->insert($table, $data);
    if ($inserted) {
        $item_id = $wpdb->insert_id;
        $whdata = [
            'store_id' => 1,
            'warehouse_id' => intval($_POST['warehouse_id']),
            'item_id' => $item_id,
            'available_qty' => floatval($_POST['adjustment_qty']),
        ];
        $whinserted = $wpdb->insert($whtable, $whdata);
        if ($whinserted) {
            wp_send_json_success(['message' => 'Item inserted successfully']);
        } else {
            echo $wpdb->last_error;
            wp_send_json_error('Warehouse insert failed.');
        }
    } else {
        wp_send_json_error('Item insert failed.');
    }
}
// --- --- Update Item --- ---
add_action('wp_ajax_update_item', 'orabooks_update_item');
add_action('wp_ajax_nopriv_update_item', 'orabooks_update_item');

function orabooks_update_item() {
    check_ajax_referer('ajax-nonce', 'security');
    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_items';
    $whtable = $wpdb->prefix . 'orabooks_db_warehouse_items';
    $item_id = intval($_POST['item_id']);
    if (!$item_id) wp_send_json_error('Invalid item ID.');

    // 🖼️ Handle image upload or keep existing
    $image_url = sanitize_text_field($_POST['existing_image']);
    if (!empty($_FILES['item_image']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        $upload = wp_handle_upload($_FILES['item_image'], ['test_form' => false]);
        if (isset($upload['url'])) {
            $image_url = esc_url_raw($upload['url']);
        } else {
            wp_send_json_error('Image upload failed.');
        }
    }

    $data = [
        'store_id' => intval($_POST['store_id']),
        'item_code' => sanitize_text_field($_POST['item_code']),
        'item_name' => sanitize_text_field($_POST['item_name']),
        'category_id' => intval($_POST['category_id']),
        'brand_id' => intval($_POST['brand_id']),
        'unit_id' => intval($_POST['unit_id']),
        'sku' => sanitize_text_field($_POST['sku']),
        'hsn' => sanitize_text_field($_POST['hsn']),
        'alert_qty' => floatval($_POST['alert_qty']),
        'seller_points' => floatval($_POST['seller_points']),
        'custom_barcode' => floatval($_POST['custom_barcode']),
        'description' => sanitize_textarea_field($_POST['description']),
        'item_image' => $image_url,
        'discount_type' => sanitize_text_field($_POST['discount_type']),
        'discount' => floatval($_POST['discount']),
        'price' => floatval($_POST['price']),
        'tax_id' => intval($_POST['tax_id']),
        'purchase_price' => floatval($_POST['purchase_price']),
        'tax_type' => sanitize_text_field($_POST['tax_type']),
        'profit_margin' => floatval($_POST['profit_margin']),
        'sales_price' => floatval($_POST['sales_price']),
        'mrp' => floatval($_POST['mrp']),
        'stock' => floatval($_POST['adjustment_qty']),
        'item_group' => floatval($_POST['item_group']),
        //'warehouse_id' => intval($_POST['warehouse_id']),
        'created_date' => current_time('Y-m-d'),
        'created_time' => current_time('H:i:s'),
        'created_by' => get_current_user_id(),
        'status' => 1,
    ];

    $updated = $wpdb->update($table, $data, ['id' => $item_id]);

    if ($updated !== false) {
        wp_send_json_success(['message' => 'Item updated successfully']);
    } else {
        $whdata = [
            'store_id' => 1,
            'warehouse_id' => intval($_POST['warehouse_id']),
            'item_id' => $item_id,
            'available_qty' => floatval($_POST['adjustment_qty']),
        ];
        $wpdb->update($whtable, $whdata, ['item_id' => $item_id]);

        wp_send_json_error('Database update failed.');
    }
}

// -- Insert unit data
add_action('wp_ajax_save_unit', 'save_unit_callback');
function save_unit_callback(){
    // Security check
    check_ajax_referer('unit_nonce', 'security');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_units';

    $unit_name = sanitize_text_field($_POST['unit_name']);
    $description = sanitize_textarea_field($_POST['description']);

    if(empty($unit_name)){
        wp_send_json_error('Unit name is required');
    }

    $inserted = $wpdb->insert($table, [
        'store_id' => 1, // replace with dynamic store_id
        'unit_name' => $unit_name,
        'description' => $description,
        'status' => 1
    ], ['%d', '%s', '%s', '%d']);

    if($inserted){
        $id = $wpdb->insert_id;
        wp_send_json_success(['id' => $id, 'unit_name' => $unit_name]);
    } else {
        wp_send_json_error('Failed to save unit');
    }
}

// -- Insert Brand data
add_action('wp_ajax_save_brand', 'save_brand_callback');
function save_brand_callback(){
    // Security check
    check_ajax_referer('brand_nonce', 'security');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_brands';

    $brand_name = sanitize_text_field($_POST['brand_name']);
    $description = sanitize_textarea_field($_POST['description']);

    if(empty($brand_name)){
        wp_send_json_error('Brand name is required');
    }

    $inserted = $wpdb->insert($table, [
        'store_id' => 1, // replace with dynamic store_id
        'brand_name' => $brand_name,
        'description' => $description,
        'status' => 1
    ], ['%d', '%s', '%s', '%d']);

    if($inserted){
        $id = $wpdb->insert_id;
        wp_send_json_success(['id' => $id, 'brand_name' => $brand_name]);
    } else {
        wp_send_json_error('Failed to save brand');
    }
}

// -- Insert Category data
add_action('wp_ajax_save_category', 'save_category_callback');
function save_category_callback(){
    // Security check
    check_ajax_referer('category_nonce', 'security');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_category';

    $category_name = sanitize_text_field($_POST['category_name']);
    $catdescription = sanitize_textarea_field($_POST['catdescription']);

    if(empty($category_name)){
        wp_send_json_error('Category name is required');
    }

    $inserted = $wpdb->insert($table, [
        'store_id' => 1, // replace with dynamic store_id
        'category_name' => $category_name,
        'description' => $catdescription,
        'status' => 1
    ], ['%d', '%s', '%s', '%d']);

    if($inserted){
        $id = $wpdb->insert_id;
        wp_send_json_success(['id' => $id, 'category_name' => $category_name]);
    } else {
        wp_send_json_error('Failed to save category');
    }
}

// --- --- Insert Service --- ---
// Inserts services into items table with service_bit = 1
add_action('wp_ajax_insert_service', 'orabooks_insert_service');
add_action('wp_ajax_nopriv_insert_service', 'orabooks_insert_service');

function orabooks_insert_service() {
    check_ajax_referer('ajax-nonce', 'security');
    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_items';
    
    // 🖼️ Image upload handling
    $image_url = '';
    if (!empty($_FILES['service_image']['name'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        $upload = wp_handle_upload($_FILES['service_image'], ['test_form' => false]);
        if (isset($upload['url'])) {
            $image_url = esc_url_raw($upload['url']);
        }
    }
    
    // Get system info
    $system_ip = sanitize_text_field(gethostbyname(gethostname()));
    $system_name = sanitize_text_field(gethostname());
    
    $data = [
        'store_id'        => intval($_POST['store_id'] ?? 1),
        'count_id'        => intval($_POST['count_id'] ?? 0),
        'item_code'       => sanitize_text_field($_POST['item_code'] ?? ''),
        'item_name'       => sanitize_text_field($_POST['item_name'] ?? ''),
        'category_id'     => intval($_POST['category_id'] ?? 0),
        'sku'             => '',
        'hsn'             => sanitize_text_field($_POST['hsn'] ?? ''),
        'sac'             => sanitize_text_field($_POST['sac'] ?? ''),
        'unit_id'         => 0,
        'alert_qty'       => 0,
        'brand_id'        => 0,
        'lot_number'      => '',
        'expire_date'     => null,
        'price'           => floatval($_POST['price'] ?? 0),
        'tax_id'          => intval($_POST['tax_id'] ?? 0),
        'purchase_price'  => floatval($_POST['price'] ?? 0),
        'tax_type'        => sanitize_text_field($_POST['tax_type'] ?? 'Inclusive'),
        'profit_margin'   => 0,
        'sales_price'     => floatval($_POST['sales_price'] ?? 0),
        'stock'           => 0,
        'item_image'      => $image_url,
        'system_ip'       => $system_ip,
        'system_name'     => $system_name,
        'created_date'    => current_time('Y-m-d'),
        'created_time'    => current_time('H:i:s'),
        'created_by'      => get_current_user_id(),
        'company_id'      => 0,
        'status'          => 1,
        'discount_type'   => sanitize_text_field($_POST['discount_type'] ?? 'Percentage'),
        'discount'        => floatval($_POST['discount'] ?? 0),
        'service_bit'     => 1, // ✅ Service flag - always 1 for services
        'seller_points'   => floatval($_POST['seller_points'] ?? 0),
        'custom_barcode'  => sanitize_text_field($_POST['custom_barcode'] ?? ''),
        'description'     => sanitize_textarea_field($_POST['description'] ?? ''),
        'item_group'      => 0,
        'parent_id'       => 0,
        'variant_id'      => 0,
        'child_bit'       => 0,
        'mrp'             => floatval($_POST['sales_price'] ?? 0),
    ];

    $inserted = $wpdb->insert($table, $data);
    
    if ($inserted) {
        wp_send_json_success(['message' => 'Service added successfully!', 'id' => $wpdb->insert_id]);
    } else {
        wp_send_json_error('Service insert failed. ' . $wpdb->last_error);
    }
}

// -- Insert Tax data
add_action('wp_ajax_save_tax', 'save_tax_callback');
function save_tax_callback(){
    // Security check
    check_ajax_referer('tax_nonce', 'security');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_tax';

    $tax_name = sanitize_text_field($_POST['tax_name']);
    $tax_percent = sanitize_textarea_field($_POST['tax_percent']);

    if(empty($tax_name)){
        wp_send_json_error('Tax name is required');
    }

    $inserted = $wpdb->insert($table, [
        'store_id'  => 1, // replace with dynamic store_id
        'tax_name'  => $tax_name,
        'tax'       => $tax_percent,
        'group_bit' => $tax_percent ?  1 : 0,
        'status'    => 1
    ], ['%d', '%s', '%s', '%d']);

    if($inserted){
        $id = $wpdb->insert_id;
        wp_send_json_success(['id' => $id, 'tax_name' => $tax_name]);
    } else {
        wp_send_json_error('Failed to save Tax');
    }
}


// Save adjustment
add_action('wp_ajax_save_adjustment', function() {
    check_ajax_referer('save_adjustment', 'nonce');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');
    
    global $wpdb;
    
    $warehouse_id = intval($_POST['warehouse_id']);
    $adjustment_date = sanitize_text_field($_POST['adjustment_date']);
    $reference_no = sanitize_text_field($_POST['reference_no']);
    $adjustment_note = sanitize_textarea_field($_POST['adjustment_note']);
    $items = isset($_POST['items']) ? $_POST['items'] : [];
    
    if (empty($items)) {
        wp_send_json_error('No items provided');
    }
    
    // Insert adjustment
    $adjustment_data = [
        'store_id' => 1,
        'warehouse_id' => $warehouse_id,
        'reference_no' => $reference_no,
        'adjustment_date' => $adjustment_date,
        'adjustment_note' => $adjustment_note,
        'created_date' => current_time('mysql', false),
        'created_time' => current_time('mysql', true),
        'created_by' => get_current_user_id(),
        'system_ip' => $_SERVER['REMOTE_ADDR'],
        'system_name' => gethostname(),
        'status' => 1
    ];
    
    $inserted = $wpdb->insert(
        $wpdb->prefix . 'orabooks_db_stockadjustment',
        $adjustment_data
    );
    
    if (!$inserted) {
        wp_send_json_error('Failed to save adjustment');
    }
    
    $adjustment_id = $wpdb->insert_id;
    
    // Insert adjustment items
    foreach ($items as $item) {
        $item_data = [
            'store_id' => 1,
            'warehouse_id' => $warehouse_id,
            'adjustment_id' => $adjustment_id,
            'item_id' => intval($item['item_id']),
            'adjustment_qty' => floatval($item['qty']),
            'status' => 1
        ];
        
        $wpdb->insert(
            $wpdb->prefix . 'orabooks_db_stockadjustmentitems',
            $item_data
        );
        
        // Update warehouse stock
        $current_stock = $wpdb->get_var($wpdb->prepare("
            SELECT available_qty FROM {$wpdb->prefix}orabooks_db_warehouseitems
            WHERE warehouse_id = %d AND item_id = %d
        ", $warehouse_id, intval($item['item_id'])));
        
        $new_stock = ($current_stock ? $current_stock : 0) + floatval($item['qty']);
        
        if ($current_stock !== null) {
            $wpdb->update(
                $wpdb->prefix . 'orabooks_db_warehouseitems',
                ['available_qty' => $new_stock],
                ['warehouse_id' => $warehouse_id, 'item_id' => intval($item['item_id'])]
            );
        } else {
            $wpdb->insert(
                $wpdb->prefix . 'orabooks_db_warehouseitems',
                [
                    'store_id' => 1,
                    'warehouse_id' => $warehouse_id,
                    'item_id' => intval($item['item_id']),
                    'available_qty' => $new_stock
                ]
            );
        }
    }
    
    if ($inserted) {
        wp_send_json_success('Adjustment saved successfully');
    } else {
        wp_send_json_error('Failed to save adjustment');
    }
});


// Update Adjustment
add_action('wp_ajax_update_adjustment', function() {
    check_ajax_referer('update_adjustment_action', 'security');
    global $wpdb;
    
    $adj_id = intval($_POST['adjustment_id']);
    $note = sanitize_textarea_field($_POST['adjustment_note']);
    $items = $_POST['items']; 
    $date = sanitize_text_field($_POST['adjustment_date']);
    
    if(!$adj_id) wp_send_json_error('Invalid ID');
    
    // Update main table
    $wpdb->update(
        $wpdb->prefix . 'orabooks_db_stock_adjustment',
        ['note' => $note, 'adjustment_date' => $date],
        ['id' => $adj_id]
    );
    
    // Delete old items
    $wpdb->delete($wpdb->prefix . 'orabooks_db_stock_adjustment_items', ['adjustment_id' => $adj_id]);
    
    // Insert new items
    if (!empty($items) && is_array($items)) {
        foreach ($items as $item) {
            $wpdb->insert(
                $wpdb->prefix . 'orabooks_db_stock_adjustment_items',
                [
                    'adjustment_id' => $adj_id,
                    'item_id' => intval($item['item_id']),
                    'quantity' => floatval($item['qty']),
                    'type' => (floatval($item['qty']) >= 0) ? 'Addition' : 'Subtraction'
                ]
            );
        }
    }
    
    wp_send_json_success('Updated');
});

// Batch Get Stock
add_action('wp_ajax_get_items_stock_batch', function() {
    global $wpdb;
    $ids = isset($_POST['item_ids']) ? array_map('intval', $_POST['item_ids']) : [];
    $wh_id = intval($_POST['warehouse_id']);
    
    if(empty($ids)) wp_send_json_success([]);
    
    // Prepare IDs for IN clause
    $ids_placeholder = implode(',', array_fill(0, count($ids), '%d'));
    
    // Fetch stock
    // Use warehouseitems table
    $query = $wpdb->prepare("
        SELECT item_id, available_qty as stock 
        FROM {$wpdb->prefix}orabooks_db_warehouseitems 
        WHERE warehouse_id = %d AND item_id IN ($ids_placeholder)
    ", array_merge([$wh_id], $ids));
    
    $results = $wpdb->get_results($query, ARRAY_A);
    
    // Map back to ensure even 0 stock items are returned or handled by frontend
    $data = [];
    foreach($ids as $id) {
        $found = 0;
        foreach($results as $r) {
            if($r['item_id'] == $id) {
                $found = floatval($r['stock']);
                break;
            }
        }
        $data[] = ['item_id' => $id, 'stock' => $found];
    }
    
    wp_send_json_success($data);
});


// Delete adjustment
add_action('wp_ajax_delete_adjustment', function() {
    check_ajax_referer('delete_adjustment', 'nonce');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');
    
    global $wpdb;
    $id = intval($_POST['id']);
    
    // Get adjustment items before deleting
    $items = $wpdb->get_results($wpdb->prepare("
        SELECT * FROM {$wpdb->prefix}orabooks_db_stockadjustmentitems
        WHERE adjustment_id = %d
    ", $id));
    
    // Reverse stock adjustments
    foreach ($items as $item) {
        $current_stock = $wpdb->get_var($wpdb->prepare("
            SELECT available_qty FROM {$wpdb->prefix}orabooks_db_warehouseitems
            WHERE warehouse_id = %d AND item_id = %d
        ", $item->warehouse_id, $item->item_id));
        
        $new_stock = $current_stock - $item->adjustment_qty;
        
        $wpdb->update(
            $wpdb->prefix . 'orabooks_db_warehouseitems',
            ['available_qty' => $new_stock],
            ['warehouse_id' => $item->warehouse_id, 'item_id' => $item->item_id]
        );
    }
    
    // Delete adjustment items
    $wpdb->delete(
        $wpdb->prefix . 'orabooks_db_stockadjustmentitems',
        ['adjustment_id' => $id]
    );
    
    // Delete adjustment
    $deleted = $wpdb->delete(
        $wpdb->prefix . 'orabooks_db_stockadjustment',
        ['id' => $id]
    );
    
    if ($deleted !== false) wp_send_json_success('Adjustment deleted');
    else wp_send_json_error('Failed to delete adjustment');
});

// Insert Transfer
add_action('wp_ajax_insert_transfer', function() {
    check_ajax_referer('save_transfer_action', 'security');
    global $wpdb;
    
    $date = sanitize_text_field($_POST['transfer_date']);
    $from = intval($_POST['warehouse_from']);
    $to = intval($_POST['warehouse_to']);
    $note = sanitize_textarea_field($_POST['note']);
    $items = $_POST['items'];
    
    if (!$from || !$to || empty($items)) {
        wp_send_json_error('Invalid data');
    }
    
    // Insert Transfer
    $wpdb->insert(
        $wpdb->prefix . 'orabooks_db_stocktransfer',
        [
            'store_id' => 1,
            'warehouse_from' => $from,
            'warehouse_to' => $to,
            'transfer_date' => $date,
            'note' => $note,
            'created_by' => get_current_user_id(),
            'created_date' => current_time('mysql'),
            'status' => 1
        ]
    );
    $transfer_id = $wpdb->insert_id;
    
    // Process Items
    foreach ($items as $item) {
        $item_id = intval($item['item_id']);
        $qty = floatval($item['qty']);
        
        $wpdb->insert(
            $wpdb->prefix . 'orabooks_db_stocktransferitems',
            [
                'stocktransfer_id' => $transfer_id,
                'store_id' => 1,
                'warehouse_from' => $from,
                'warehouse_to' => $to,
                'item_id' => $item_id,
                'transfer_qty' => $qty,
                'status' => 1
            ]
        );
        
        // Update From Warehouse (Decrease)
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty - %f WHERE warehouse_id = %d AND item_id = %d", $qty, $from, $item_id));
        
        // Update To Warehouse (Increase)
        // Check if exists first
        $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_db_warehouseitems WHERE warehouse_id = %d AND item_id = %d", $to, $item_id));
        
        if ($exists) {
            $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty + %f WHERE warehouse_id = %d AND item_id = %d", $qty, $to, $item_id));
        } else {
             $wpdb->insert(
                $wpdb->prefix . 'orabooks_db_warehouseitems',
                [
                    'store_id' => 1,
                    'warehouse_id' => $to,
                    'item_id' => $item_id,
                    'available_qty' => $qty
                ]
            );
        }
    }
    
    wp_send_json_success('Transfer saved successfully');
});


add_action('wp_ajax_update_transfer', function() {
    check_ajax_referer('update_transfer_action', 'security');
    global $wpdb;
    
    $transfer_id = intval($_POST['transfer_id']);
    $date = sanitize_text_field($_POST['transfer_date']);
    $note = sanitize_textarea_field($_POST['note']);
    $items = $_POST['items'];
    
    if (!$transfer_id) wp_send_json_error('Invalid ID');
    
    // Get Transfer details
    $transfer = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_stocktransfer WHERE id = %d", $transfer_id));
    if (!$transfer) wp_send_json_error('Transfer not found');
    
    $from = $transfer->warehouse_from;
    $to = $transfer->warehouse_to;
    
    // 1. Revert Stock for ALL existing items
    $existing_items = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_stocktransferitems WHERE stocktransfer_id = %d", $transfer_id));
    foreach ($existing_items as $item) {
        $qty = floatval($item->transfer_qty);
        // From: Increase back
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty + %f WHERE warehouse_id = %d AND item_id = %d", $qty, $from, $item->item_id));
        
        // To: Decrease back
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty - %f WHERE warehouse_id = %d AND item_id = %d", $qty, $to, $item->item_id));
    }
    
    // 2. Delete ALL existing items
    $wpdb->delete($wpdb->prefix . 'orabooks_db_stocktransferitems', ['stocktransfer_id' => $transfer_id]);
    
    // 3. Update Main
    $wpdb->update(
        $wpdb->prefix . 'orabooks_db_stocktransfer',
        ['transfer_date' => $date, 'note' => $note],
        ['id' => $transfer_id]
    );
    
    // 4. Insert NEW items and Apply Stock
    if (!empty($items) && is_array($items)) {
        foreach ($items as $item) {
            $item_id = intval($item['item_id']);
            $qty = floatval($item['qty']);
            
            // Insert Item
            $wpdb->insert(
                $wpdb->prefix . 'orabooks_db_stocktransferitems',
                [
                    'stocktransfer_id' => $transfer_id,
                    'store_id' => 1,
                    'warehouse_from' => $from,
                    'warehouse_to' => $to,
                    'item_id' => $item_id,
                    'transfer_qty' => $qty,
                    'status' => 1
                ]
            );
            
            // Update From Warehouse (Decrease)
            $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty - %f WHERE warehouse_id = %d AND item_id = %d", $qty, $from, $item_id));
            
            // Update To Warehouse (Increase)
            $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_db_warehouseitems WHERE warehouse_id = %d AND item_id = %d", $to, $item_id));
            
            if ($exists) {
                $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty + %f WHERE warehouse_id = %d AND item_id = %d", $qty, $to, $item_id));
            } else {
                 $wpdb->insert(
                    $wpdb->prefix . 'orabooks_db_warehouseitems',
                    [
                        'store_id' => 1,
                        'warehouse_id' => $to,
                        'item_id' => $item_id,
                        'available_qty' => $qty
                    ]
                );
            }
        }
    }
    
    wp_send_json_success('Transfer updated successfully');
});
// Delete Transfer
add_action('wp_ajax_delete_transfer', function() {
    check_ajax_referer('delete_transfer', 'nonce'); 
    
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');
    
    global $wpdb;
    $id = intval($_POST['id']);
    
    $transfer = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_stocktransfer WHERE id = %d", $id));
    if (!$transfer) wp_send_json_error('Transfer not found');
    
    $items = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_stocktransferitems WHERE stocktransfer_id = %d", $id));
    
    // Revert Stock
    foreach ($items as $item) {
        $qty = floatval($item->transfer_qty);
        // From: Increase back
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty + %f WHERE warehouse_id = %d AND item_id = %d", $qty, $transfer->warehouse_from, $item->item_id));
        
        // To: Decrease back
        $wpdb->query($wpdb->prepare("UPDATE {$wpdb->prefix}orabooks_db_warehouseitems SET available_qty = available_qty - %f WHERE warehouse_id = %d AND item_id = %d", $qty, $transfer->warehouse_to, $item->item_id));
    }
    
    // Delete
    $wpdb->delete($wpdb->prefix . 'orabooks_db_stocktransferitems', ['stocktransfer_id' => $id]);
    $wpdb->delete($wpdb->prefix . 'orabooks_db_stocktransfer', ['id' => $id]);
    
    wp_send_json_success('Transfer deleted successfully');
});

    /**
     * Role Management AJAX Handlers
     */
    add_action('wp_ajax_orabooks_insert_role', function() {
        check_ajax_referer('orabooks_role_nonce', 'security');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');

        global $wpdb;
        $role_table = $wpdb->prefix . 'orabooks_db_roles';
        $perm_table = $wpdb->prefix . 'orabooks_db_permissions';

        $role_name = sanitize_text_field($_POST['role_name']);
        $description = sanitize_textarea_field($_POST['description']);
        $status = intval($_POST['status']);
        
        // Debug
        $permissions = isset($_POST['permissions']) ? $_POST['permissions'] : []; 
        $log = "Insert Role: $role_name\n";
        $log .= "Permissions Received: " . print_r($permissions, true) . "\n";
        
        // Insert Role
        $inserted = $wpdb->insert($role_table, [
            'store_id' => 1, // Default store
            'role_name' => $role_name,
            'description' => $description,
            'status' => $status
        ]);

        if ($inserted) {
            $role_id = $wpdb->insert_id;
            
            // Serialize permissions
            $perm_data = json_encode($permissions);

            // Insert Permissions
            $res = $wpdb->insert($perm_table, [
                'store_id' => 1,
                'role_id' => $role_id,
                'permissions' => $perm_data
            ]);
            
            $log .= "Role ID Created: $role_id\n";
            $log .= "Permissions Insert Result: " . ($res === false ? 'FALSE' : $res) . " | Error: " . $wpdb->last_error . "\n";
            file_put_contents(plugin_dir_path(__FILE__) . 'debug_role_log.txt', $log, FILE_APPEND);

            wp_send_json_success(['message' => 'Role added successfully', 'role_id' => $role_id]);
        } else {
            $log .= "Role Insert Failed: " . $wpdb->last_error . "\n";
            file_put_contents(plugin_dir_path(__FILE__) . 'debug_role_log.txt', $log, FILE_APPEND);
            wp_send_json_error('Failed to insert role');
        }
    });
    
    add_action('wp_ajax_orabooks_update_role', function() {
        check_ajax_referer('orabooks_role_nonce', 'security');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');

        global $wpdb;
        $role_table = $wpdb->prefix . 'orabooks_db_roles';
        $perm_table = $wpdb->prefix . 'orabooks_db_permissions';

        $role_id = intval($_POST['role_id']);
        $role_name = sanitize_text_field($_POST['role_name']);
        $description = sanitize_textarea_field($_POST['description']);
        $status = intval($_POST['status']);
        
        // Debug
        $permissions = isset($_POST['permissions']) ? $_POST['permissions'] : [];
        $log = "Update Role ID: $role_id\n";
        $log .= "Permissions Received: " . print_r($permissions, true) . "\n";
        
        // Handle Magic Quotes if necessary (though usually arrays are fine, values might be slashed)
        // If needed: $permissions = map_deep($permissions, 'stripslashes_from_strings_only_if_needed'); 
        // But keys are simple strings.
        
        // Update Role
        $wpdb->update($role_table, [
            'role_name' => $role_name,
            'description' => $description,
            'status' => $status
        ], ['id' => $role_id]);

        // Update Permissions
        $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM $perm_table WHERE role_id = %d", $role_id));
        $perm_data = json_encode($permissions);

        $log .= "Encoded Data: " . $perm_data . "\n";

        if ($exists) {
            $res = $wpdb->update($perm_table, ['permissions' => $perm_data], ['role_id' => $role_id]);
            $log .= "Update Result: " . ($res === false ? 'FALSE' : $res) . " | Error: " . $wpdb->last_error . "\n";
        } else {
             $res = $wpdb->insert($perm_table, [
                'store_id' => 1,
                'role_id' => $role_id,
                'permissions' => $perm_data
            ]);
            $log .= "Insert Result: " . ($res === false ? 'FALSE' : $res) . " | Error: " . $wpdb->last_error . "\n";
        }
        
        file_put_contents(plugin_dir_path(__FILE__) . 'debug_role_log.txt', $log, FILE_APPEND);

        wp_send_json_success('Role updated successfully');
    });

    add_action('wp_ajax_orabooks_delete_role', function() {
        check_ajax_referer('orabooks_role_nonce', 'security');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');

        global $wpdb;
        $role_id = intval($_POST['id']);

        $wpdb->delete($wpdb->prefix . 'orabooks_db_roles', ['id' => $role_id]);
        $wpdb->delete($wpdb->prefix . 'orabooks_db_permissions', ['role_id' => $role_id]);

        wp_send_json_success('Role deleted successfully');
    });

    add_action('wp_ajax_orabooks_toggle_role_status', function() {
        check_ajax_referer('orabooks_role_nonce', 'security');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');
    
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_roles';
    
        $id = intval($_POST['id']);
        $status = intval($_POST['status']);
    
        $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
        $updated !== false ? wp_send_json_success() : wp_send_json_error();
    });

    // Search Items for Print Label
    add_action('wp_ajax_search_label_items', function() {
        check_ajax_referer('search_label_items', 'security');
        global $wpdb;
        $term = isset($_POST['term']) ? sanitize_text_field($_POST['term']) : '';
        
        if (strlen($term) < 1) {
            wp_send_json_success([]);
            return;
        }
        
        $like = '%' . $wpdb->esc_like($term) . '%';
        $table = $wpdb->prefix . 'orabooks_db_items';
        
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT id, item_name, item_code, sku, price, stock 
             FROM $table 
             WHERE status=1 AND (item_name LIKE %s OR sku LIKE %s OR item_code LIKE %s) 
             LIMIT 30",
            $like, $like, $like
        ));
        
        $data = [];
        foreach ($rows as $r) {
            $data[] = [
                'id' => intval($r->id),
                'item_name' => $r->item_name,
                'item_code' => $r->item_code,
                'sku' => $r->sku,
                'price' => floatval($r->price),
                'stock' => floatval($r->stock)
            ];
        }
        
        wp_send_json_success($data);
    });

// ======================================================
// END OF FILE — DO NOT ADD ANYTHING BELOW THIS LINE
// ======================================================