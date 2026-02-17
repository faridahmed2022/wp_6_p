<?php
/**
 * OraBooks Inventory - Frontend Shortcodes
 * File: include/inventory-shortcodes.php
 * 
 * This file contains all shortcodes for displaying inventory admin pages on the frontend
 * Organized by section with List -> Add -> Edit sequence
 */

if (!defined('ABSPATH')) exit;

// ==============================================
// INVENTORY DASHBOARD
// ==============================================

// Shortcode: [orabooks_inventory_dashboard]
function orabooks_inventory_dashboard_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    
    ob_start();
    OraBooks_Inventory_Frontend_Dashboard::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inventory_dashboard', 'orabooks_inventory_dashboard_shortcode');

// ==============================================
// SETTINGS - STORE PROFILE
// ==============================================

// Shortcode: [orabooks_inv_store_profile]
function orabooks_inv_store_profile_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Store::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_store_profile', 'orabooks_inv_store_profile_shortcode');

// ==============================================
// SETTINGS - WAREHOUSE
// ==============================================

// Shortcode: [orabooks_inv_warehouse_list]
function orabooks_inv_warehouse_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Warehouse::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_warehouse_list', 'orabooks_inv_warehouse_list_shortcode');

// Shortcode: [orabooks_inv_add_warehouse]
function orabooks_inv_add_warehouse_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Warehouse::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_warehouse', 'orabooks_inv_add_warehouse_shortcode');

// Shortcode: [orabooks_inv_edit_warehouse id="123"]
function orabooks_inv_edit_warehouse_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Warehouse::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_warehouse', 'orabooks_inv_edit_warehouse_shortcode');

// ==============================================
// SETTINGS - DB BACKUP
// ==============================================

// Shortcode: [orabooks_inv_db_backup]
function orabooks_inv_db_backup_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_DB_Backup::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_db_backup', 'orabooks_inv_db_backup_shortcode');

// ==============================================
// ITEMS - ITEMS
// ==============================================

// Shortcode: [orabooks_inv_items_list]
function orabooks_inv_items_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Items::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_items_list', 'orabooks_inv_items_list_shortcode');

// Shortcode: [orabooks_inv_add_item]
function orabooks_inv_add_item_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Item::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_item', 'orabooks_inv_add_item_shortcode');

// Shortcode: [orabooks_inv_add_service]
function orabooks_inv_add_service_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Service::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_service', 'orabooks_inv_add_service_shortcode');

// Shortcode: [orabooks_inv_edit_item id="123"]
function orabooks_inv_edit_item_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Item::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_item', 'orabooks_inv_edit_item_shortcode');

// Shortcode: [orabooks_inv_item_details id="123"]
function orabooks_inv_item_details_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_View_Item_Details::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_item_details', 'orabooks_inv_item_details_shortcode');

// ==============================================
// ITEMS - CATEGORIES
// ==============================================

// Shortcode: [orabooks_inv_categories_list]
function orabooks_inv_categories_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Item_Category::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_categories_list', 'orabooks_inv_categories_list_shortcode');

// ==============================================
// ITEMS - BRANDS
// ==============================================

// Shortcode: [orabooks_inv_brands_list]
function orabooks_inv_brands_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Item_Brand::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_brands_list', 'orabooks_inv_brands_list_shortcode');

// ==============================================
// ITEMS - UNITS
// ==============================================

// Shortcode: [orabooks_inv_units_list]
function orabooks_inv_units_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Item_Unit::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_units_list', 'orabooks_inv_units_list_shortcode');

// ==============================================
// ITEMS - VARIANTS
// ==============================================

// Shortcode: [orabooks_inv_variants_list]
function orabooks_inv_variants_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Variants_List::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_variants_list', 'orabooks_inv_variants_list_shortcode');

// ==============================================
// ITEMS - PRINT LABEL
// ==============================================

// Shortcode: [orabooks_inv_print_label]
function orabooks_inv_print_label_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Print_Label::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_print_label', 'orabooks_inv_print_label_shortcode');

// ==============================================
// CONTACT - CUSTOMERS
// ==============================================

// Shortcode: [orabooks_inv_customers_list]
function orabooks_inv_customers_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Customers::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_customers_list', 'orabooks_inv_customers_list_shortcode');

// Shortcode: [orabooks_inv_add_customer]
function orabooks_inv_add_customer_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Customers::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_customer', 'orabooks_inv_add_customer_shortcode');

// Shortcode: [orabooks_inv_edit_customer id="123"]
function orabooks_inv_edit_customer_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Customers::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_customer', 'orabooks_inv_edit_customer_shortcode');

// Shortcode: [orabooks_inv_customer_details id="123"]
function orabooks_inv_customer_details_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_View_Customer_Details::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_customer_details', 'orabooks_inv_customer_details_shortcode');

// ==============================================
// CONTACT - SUPPLIERS
// ==============================================

// Shortcode: [orabooks_inv_suppliers_list]
function orabooks_inv_suppliers_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Suppliers::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_suppliers_list', 'orabooks_inv_suppliers_list_shortcode');

// Shortcode: [orabooks_inv_add_supplier]
function orabooks_inv_add_supplier_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Supplier::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_supplier', 'orabooks_inv_add_supplier_shortcode');

// Shortcode: [orabooks_inv_edit_supplier id="123"]
function orabooks_inv_edit_supplier_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Supplier::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_supplier', 'orabooks_inv_edit_supplier_shortcode');

// Shortcode: [orabooks_inv_supplier_details id="123"]
function orabooks_inv_supplier_details_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_View_Supplier_Details::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_supplier_details', 'orabooks_inv_supplier_details_shortcode');

// ==============================================
// SALES
// ==============================================

// Shortcode: [orabooks_inv_add_sale]
function orabooks_inv_add_sale_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Sale::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_sale', 'orabooks_inv_add_sale_shortcode');

// Shortcode: [orabooks_inv_edit_sale id="123"]
function orabooks_inv_edit_sale_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Sale::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_sale', 'orabooks_inv_edit_sale_shortcode');

// Shortcode: [orabooks_inv_sales_invoice id="123"]
function orabooks_inv_sales_invoice_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Sales_Invoice::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_sales_invoice', 'orabooks_inv_sales_invoice_shortcode');

// Shortcode: [orabooks_inv_pos_sale]
function orabooks_inv_pos_sale_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_POS_Sale::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_pos_sale', 'orabooks_inv_pos_sale_shortcode');

// ==============================================
// PURCHASE
// ==============================================

// Shortcode: [orabooks_inv_add_purchase]
function orabooks_inv_add_purchase_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Purchase::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_purchase', 'orabooks_inv_add_purchase_shortcode');

// Shortcode: [orabooks_inv_edit_purchase id="123"]
function orabooks_inv_edit_purchase_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Purchase::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_purchase', 'orabooks_inv_edit_purchase_shortcode');

// Shortcode: [orabooks_inv_purchase_invoice id="123"]
function orabooks_inv_purchase_invoice_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Purchase_Invoice::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_purchase_invoice', 'orabooks_inv_purchase_invoice_shortcode');

// ==============================================
// STOCK - ADJUSTMENT
// ==============================================

// Shortcode: [orabooks_inv_adjustment_list]
function orabooks_inv_adjustment_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Adjustment_List::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_adjustment_list', 'orabooks_inv_adjustment_list_shortcode');

// Shortcode: [orabooks_inv_add_adjustment]
function orabooks_inv_add_adjustment_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Adjustment::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_adjustment', 'orabooks_inv_add_adjustment_shortcode');

// Shortcode: [orabooks_inv_edit_adjustment id="123"]
function orabooks_inv_edit_adjustment_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Stock_Adjustment::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_adjustment', 'orabooks_inv_edit_adjustment_shortcode');

// Shortcode: [orabooks_inv_adjustment_invoice id="123"]
function orabooks_inv_adjustment_invoice_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Stock_Adjustment_Invoice::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_adjustment_invoice', 'orabooks_inv_adjustment_invoice_shortcode');

// ==============================================
// STOCK - TRANSFER
// ==============================================

// Shortcode: [orabooks_inv_transfer_list]
function orabooks_inv_transfer_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Transfer_List::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_transfer_list', 'orabooks_inv_transfer_list_shortcode');

// Shortcode: [orabooks_inv_add_transfer]
function orabooks_inv_add_transfer_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Transfer::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_transfer', 'orabooks_inv_add_transfer_shortcode');

// Shortcode: [orabooks_inv_edit_transfer id="123"]
function orabooks_inv_edit_transfer_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Transfer::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_transfer', 'orabooks_inv_edit_transfer_shortcode');

// Shortcode: [orabooks_inv_transfer_invoice id="123"]
function orabooks_inv_transfer_invoice_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Transfer_Invoice::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_transfer_invoice', 'orabooks_inv_transfer_invoice_shortcode');

// ==============================================
// REPORTS
// ==============================================

// Shortcode: [orabooks_inv_sales_report]
function orabooks_inv_sales_report_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Sales_Report::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_sales_report', 'orabooks_inv_sales_report_shortcode');

// Shortcode: [orabooks_inv_purchase_report]
function orabooks_inv_purchase_report_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Purchase_Report::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_purchase_report', 'orabooks_inv_purchase_report_shortcode');

// ==============================================
// USERS
// ==============================================

// Shortcode: [orabooks_inv_users_list]
function orabooks_inv_users_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Users::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_users_list', 'orabooks_inv_users_list_shortcode');

// Shortcode: [orabooks_inv_add_user]
function orabooks_inv_add_user_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Users::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_user', 'orabooks_inv_add_user_shortcode');

// Shortcode: [orabooks_inv_edit_user id="123"]
function orabooks_inv_edit_user_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_User::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_user', 'orabooks_inv_edit_user_shortcode');

// Shortcode: [orabooks_inv_roles_list]
function orabooks_inv_roles_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Role_List::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_roles_list', 'orabooks_inv_roles_list_shortcode');

// Shortcode: [orabooks_inv_add_role]
function orabooks_inv_add_role_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Role::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_add_role', 'orabooks_inv_add_role_shortcode');

// Shortcode: [orabooks_inv_edit_role id="123"]
function orabooks_inv_edit_role_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Role::render();
    return ob_get_clean();
}
add_shortcode('orabooks_inv_edit_role', 'orabooks_inv_edit_role_shortcode');
