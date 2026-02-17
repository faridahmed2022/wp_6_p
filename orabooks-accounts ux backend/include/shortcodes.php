<?php
/**
 * OraBooks Accounting - Frontend Shortcodes
 * File: include/shortcodes.php
 * 
 * This file contains all shortcodes for displaying admin pages on the frontend
 * Organized by page name with List -> Add -> Edit sequence
 */

if (!defined('ABSPATH')) exit;

// ==============================================
// PORTAL DASHBOARD
// ==============================================

// Shortcode: [orabooks_portal_dashboard]
function orabooks_portal_dashboard_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    
    ob_start();
    ?>
    <div class="orabooks-portal-dashboard">
        <h1>Welcome to Accounting Portal</h1>
        <p class="portal-intro">Manage all your accounting operations from this portal</p>
        
        <div class="portal-sections" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
            
            <!-- Settings -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-cog"></i> Settings</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/currency/'); ?>">Currency</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/payment-types/'); ?>">Payment Types</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/tax/'); ?>">Tax</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/warehouse/'); ?>">Warehouse</a></li>
                </ul>
            </div>
            
            <!-- Items -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-box"></i> Items</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/items/'); ?>">Items List</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/categories/'); ?>">Categories</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/brands/'); ?>">Brands</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/units/'); ?>">Units</a></li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-users"></i> Contact</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/customers/'); ?>">Customers</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/suppliers/'); ?>">Suppliers</a></li>
                </ul>
            </div>
            
            <!-- Sales -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-shopping-cart"></i> Sales</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/sales/sale-add/'); ?>">Add Sale</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/advance/'); ?>">Advance</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/quotations/'); ?>">Quotations</a></li>
                </ul>
            </div>
            
            <!-- Purchase -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-shopping-bag"></i> Purchase</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/purchase/purchase-add/'); ?>">Add Purchase</a></li>
                </ul>
            </div>
            
            <!-- Expenses -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-money-bill"></i> Expenses</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/expenses/'); ?>">Expenses List</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/expenses/expense-categories/'); ?>">Categories</a></li>
                </ul>
            </div>
            
            <!-- Accounts -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-university"></i> Accounts</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/accounts/'); ?>">Accounts</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/deposits/'); ?>">Deposits</a></li>
                </ul>
            </div>
            
            <!-- Reports -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-chart-bar"></i> Reports</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/reports/sales-report/'); ?>">Sales Report</a></li>
                    <li><a href="<?php echo site_url('/accounting-portal/reports/purchase-report/'); ?>">Purchase Report</a></li>
                </ul>
            </div>
            
            <!-- Users -->
            <div class="portal-card" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h3><i class="fas fa-user"></i> Users</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="<?php echo site_url('/accounting-portal/users/'); ?>">Users List</a></li>
                </ul>
            </div>
            
        </div>
    </div>
    
    <style>
        .orabooks-portal-dashboard h1 {
            margin-bottom: 10px;
            color: #333;
        }
        .portal-intro {
            color: #666;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .portal-card h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .portal-card h3 i {
            margin-right: 8px;
        }
        .portal-card ul li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .portal-card ul li:last-child {
            border-bottom: none;
        }
        .portal-card ul li a {
            color: #555;
            text-decoration: none;
            transition: color 0.2s;
        }
        .portal-card ul li a:hover {
            color: #667eea;
        }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('orabooks_portal_dashboard', 'orabooks_portal_dashboard_shortcode');

// ==============================================
// SETTINGS - CURRENCY
// ==============================================

// Shortcode: [orabooks_currency_list]
function orabooks_currency_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Currency::render();
    return ob_get_clean();
}
add_shortcode('orabooks_currency_list', 'orabooks_currency_list_shortcode');

// Shortcode: [orabooks_add_currency]
function orabooks_add_currency_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Currency::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_currency', 'orabooks_add_currency_shortcode');

// Shortcode: [orabooks_edit_currency id="123"]
function orabooks_edit_currency_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Currency::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_currency', 'orabooks_edit_currency_shortcode');

// ==============================================
// SETTINGS - PAYMENT TYPES
// ==============================================

// Shortcode: [orabooks_payment_types_list]
function orabooks_payment_types_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Payment_Types::render();
    return ob_get_clean();
}
add_shortcode('orabooks_payment_types_list', 'orabooks_payment_types_list_shortcode');

// Shortcode: [orabooks_add_payment_type]
function orabooks_add_payment_type_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Payment_Types::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_payment_type', 'orabooks_add_payment_type_shortcode');

// Shortcode: [orabooks_edit_payment_type id="123"]
function orabooks_edit_payment_type_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Payment_Type::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_payment_type', 'orabooks_edit_payment_type_shortcode');

// ==============================================
// SETTINGS - TAX
// ==============================================

// Shortcode: [orabooks_tax_list]
function orabooks_tax_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Tax::render();
    return ob_get_clean();
}
add_shortcode('orabooks_tax_list', 'orabooks_tax_list_shortcode');

// Shortcode: [orabooks_add_tax]
function orabooks_add_tax_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Tax::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_tax', 'orabooks_add_tax_shortcode');

// Shortcode: [orabooks_edit_tax id="123"]
function orabooks_edit_tax_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Tax::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_tax', 'orabooks_edit_tax_shortcode');

// ==============================================
// SETTINGS - WAREHOUSE
// ==============================================

// Shortcode: [orabooks_warehouse_list]
function orabooks_warehouse_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Warehouse::render();
    return ob_get_clean();
}
add_shortcode('orabooks_warehouse_list', 'orabooks_warehouse_list_shortcode');

// Shortcode: [orabooks_add_warehouse]
function orabooks_add_warehouse_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Warehouse::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_warehouse', 'orabooks_add_warehouse_shortcode');

// Shortcode: [orabooks_edit_warehouse id="123"]
function orabooks_edit_warehouse_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Warehouse::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_warehouse', 'orabooks_edit_warehouse_shortcode');

// ==============================================
// ITEMS - ITEMS
// ==============================================

// Shortcode: [orabooks_items_list]
function orabooks_items_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Items::render();
    return ob_get_clean();
}
add_shortcode('orabooks_items_list', 'orabooks_items_list_shortcode');

// Shortcode: [orabooks_add_item]
function orabooks_add_item_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Item::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_item', 'orabooks_add_item_shortcode');

// Shortcode: [orabooks_edit_item id="123"]
function orabooks_edit_item_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Item::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_item', 'orabooks_edit_item_shortcode');

// Shortcode: [orabooks_item_details id="123"]
function orabooks_item_details_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_View_Item_Details::render();
    return ob_get_clean();
}
add_shortcode('orabooks_item_details', 'orabooks_item_details_shortcode');

// ==============================================
// ITEMS - CATEGORIES
// ==============================================

// Shortcode: [orabooks_categories_list]
function orabooks_categories_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Item_Category::render();
    return ob_get_clean();
}
add_shortcode('orabooks_categories_list', 'orabooks_categories_list_shortcode');

// ==============================================
// ITEMS - BRANDS
// ==============================================

// Shortcode: [orabooks_brands_list]
function orabooks_brands_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Item_Brand::render();
    return ob_get_clean();
}
add_shortcode('orabooks_brands_list', 'orabooks_brands_list_shortcode');

// ==============================================
// ITEMS - UNITS
// ==============================================

// Shortcode: [orabooks_units_list]
function orabooks_units_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Item_Unit::render();
    return ob_get_clean();
}
add_shortcode('orabooks_units_list', 'orabooks_units_list_shortcode');

// ==============================================
// CONTACT - CUSTOMERS
// ==============================================

// Shortcode: [orabooks_customers_list]
function orabooks_customers_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Customers::render();
    return ob_get_clean();
}
add_shortcode('orabooks_customers_list', 'orabooks_customers_list_shortcode');

// Shortcode: [orabooks_add_customer]
function orabooks_add_customer_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Customer::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_customer', 'orabooks_add_customer_shortcode');

// Shortcode: [orabooks_edit_customer id="123"]
function orabooks_edit_customer_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Customer::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_customer', 'orabooks_edit_customer_shortcode');

// Shortcode: [orabooks_customer_details id="123"]
function orabooks_customer_details_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_View_Customer_Details::render();
    return ob_get_clean();
}
add_shortcode('orabooks_customer_details', 'orabooks_customer_details_shortcode');

// ==============================================
// CONTACT - SUPPLIERS
// ==============================================

// Shortcode: [orabooks_suppliers_list]
function orabooks_suppliers_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Suppliers::render();
    return ob_get_clean();
}
add_shortcode('orabooks_suppliers_list', 'orabooks_suppliers_list_shortcode');

// Shortcode: [orabooks_add_supplier]
function orabooks_add_supplier_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Supplier::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_supplier', 'orabooks_add_supplier_shortcode');

// Shortcode: [orabooks_edit_supplier id="123"]
function orabooks_edit_supplier_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Supplier::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_supplier', 'orabooks_edit_supplier_shortcode');

// Shortcode: [orabooks_supplier_details id="123"]
function orabooks_supplier_details_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_View_Supplier_Details::render();
    return ob_get_clean();
}
add_shortcode('orabooks_supplier_details', 'orabooks_supplier_details_shortcode');

// ==============================================
// SALES
// ==============================================

// Shortcode: [orabooks_add_sale]
function orabooks_add_sale_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Sales::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_sale', 'orabooks_add_sale_shortcode');

// Shortcode: [orabooks_edit_sale id="123"]
function orabooks_edit_sale_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Sales::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_sale', 'orabooks_edit_sale_shortcode');

// Shortcode: [orabooks_sales_invoice id="123"]
function orabooks_sales_invoice_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Sales_Invoice::render();
    return ob_get_clean();
}
add_shortcode('orabooks_sales_invoice', 'orabooks_sales_invoice_shortcode');

// ==============================================
// ADVANCE
// ==============================================

// Shortcode: [orabooks_advance_list]
function orabooks_advance_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Advance_List::render();
    return ob_get_clean();
}
add_shortcode('orabooks_advance_list', 'orabooks_advance_list_shortcode');

// Shortcode: [orabooks_add_advance]
function orabooks_add_advance_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Advance::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_advance', 'orabooks_add_advance_shortcode');

// Shortcode: [orabooks_edit_advance id="123"]
function orabooks_edit_advance_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Advance::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_advance', 'orabooks_edit_advance_shortcode');

// ==============================================
// QUOTATION
// ==============================================

// Shortcode: [orabooks_quotations_list]
function orabooks_quotations_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Quotations::render();
    return ob_get_clean();
}
add_shortcode('orabooks_quotations_list', 'orabooks_quotations_list_shortcode');

// Shortcode: [orabooks_add_quotation]
function orabooks_add_quotation_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Quotation::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_quotation', 'orabooks_add_quotation_shortcode');

// Shortcode: [orabooks_edit_quotation id="123"]
function orabooks_edit_quotation_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Quotation::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_quotation', 'orabooks_edit_quotation_shortcode');

// Shortcode: [orabooks_quotation_invoice id="123"]
function orabooks_quotation_invoice_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Quotation_Invoice::render();
    return ob_get_clean();
}
add_shortcode('orabooks_quotation_invoice', 'orabooks_quotation_invoice_shortcode');

// ==============================================
// PURCHASE
// ==============================================

// Shortcode: [orabooks_add_purchase]
function orabooks_add_purchase_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Purchase::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_purchase', 'orabooks_add_purchase_shortcode');

// Shortcode: [orabooks_edit_purchase id="123"]
function orabooks_edit_purchase_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Purchase::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_purchase', 'orabooks_edit_purchase_shortcode');

// Shortcode: [orabooks_purchase_invoice id="123"]
function orabooks_purchase_invoice_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Purchase_Invoice::render();
    return ob_get_clean();
}
add_shortcode('orabooks_purchase_invoice', 'orabooks_purchase_invoice_shortcode');

// ==============================================
// EXPENSES
// ==============================================

// Shortcode: [orabooks_expenses_list]
function orabooks_expenses_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Expense_List::render();
    return ob_get_clean();
}
add_shortcode('orabooks_expenses_list', 'orabooks_expenses_list_shortcode');

// Shortcode: [orabooks_expense_categories_list]
function orabooks_expense_categories_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Category_List::render();
    return ob_get_clean();
}
add_shortcode('orabooks_expense_categories_list', 'orabooks_expense_categories_list_shortcode');

// ==============================================
// ACCOUNTS
// ==============================================

// Shortcode: [orabooks_accounts_list]
function orabooks_accounts_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Accounts::render();
    return ob_get_clean();
}
add_shortcode('orabooks_accounts_list', 'orabooks_accounts_list_shortcode');

// Shortcode: [orabooks_add_account]
function orabooks_add_account_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Account::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_account', 'orabooks_add_account_shortcode');

// Shortcode: [orabooks_edit_account id="123"]
function orabooks_edit_account_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Account::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_account', 'orabooks_edit_account_shortcode');

// ==============================================
// DEPOSIT
// ==============================================

// Shortcode: [orabooks_deposit_list]
function orabooks_deposit_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Deposit::render();
    return ob_get_clean();
}
add_shortcode('orabooks_deposit_list', 'orabooks_deposit_list_shortcode');

// Shortcode: [orabooks_add_deposit]
function orabooks_add_deposit_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_Deposit::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_deposit', 'orabooks_add_deposit_shortcode');

// Shortcode: [orabooks_edit_deposit id="123"]
function orabooks_edit_deposit_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_Deposit::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_deposit', 'orabooks_edit_deposit_shortcode');

// ==============================================
// REPORTS
// ==============================================

// Shortcode: [orabooks_sales_report]
function orabooks_sales_report_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Sales_Report::render();
    return ob_get_clean();
}
add_shortcode('orabooks_sales_report', 'orabooks_sales_report_shortcode');

// Shortcode: [orabooks_purchase_report]
function orabooks_purchase_report_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Purchase_Report::render();
    return ob_get_clean();
}
add_shortcode('orabooks_purchase_report', 'orabooks_purchase_report_shortcode');

// ==============================================
// USERS
// ==============================================

// Shortcode: [orabooks_users_list]
function orabooks_users_list_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_View_Users::render();
    return ob_get_clean();
}
add_shortcode('orabooks_users_list', 'orabooks_users_list_shortcode');

// Shortcode: [orabooks_add_user]
function orabooks_add_user_shortcode() {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    ob_start();
    OraBooks_Add_User::render();
    return ob_get_clean();
}
add_shortcode('orabooks_add_user', 'orabooks_add_user_shortcode');

// Shortcode: [orabooks_edit_user id="123"]
function orabooks_edit_user_shortcode($atts) {
    if (!is_user_logged_in()) return '<p>Please log in to view this content.</p>';
    $atts = shortcode_atts(array('id' => 0), $atts);
    $_GET['id'] = intval($atts['id']);
    ob_start();
    OraBooks_Edit_User::render();
    return ob_get_clean();
}
add_shortcode('orabooks_edit_user', 'orabooks_edit_user_shortcode');
