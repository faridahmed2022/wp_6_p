<?php
// Prevent double-loading when multiple OraBooks plugins are active
if (defined('ORABOOKS_DB_DRIVER_LOADED')) {
    return;
}
define('ORABOOKS_DB_DRIVER_LOADED', true);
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

// ======================================================
// END OF FILE — DO NOT ADD ANYTHING BELOW THIS LINE
// ======================================================