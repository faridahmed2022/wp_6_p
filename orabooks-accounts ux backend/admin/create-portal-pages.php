<?php
/**
 * OraBooks Portal - Automated Page Creator
 * File: admin/create-portal-pages.php
 * 
 * Creates all frontend portal pages with shortcodes
 * Run this file once to setup the complete portal structure
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Portal_Creator {
    
    private static $parent_page_id = 0;
    private static $created_pages = array();
    
    public static function create_all_pages() {
        
        // Create parent portal page
        self::$parent_page_id = self::create_page(
            'Accounting Portal',
            'accounting-portal',
            '[orabooks_portal_dashboard]', // Custom dashboard shortcode
            0,
            'Portal home with summary widgets and quick links'
        );
        
        if (!self::$parent_page_id) {
            return array('error' => 'Failed to create parent portal page');
        }
        
        // Create all section pages
        self::create_settings_pages();
        self::create_items_pages();
        self::create_contact_pages();
        self::create_sales_pages();
        self::create_advance_pages();
        self::create_quotation_pages();
        self::create_purchase_pages();
        self::create_expenses_pages();
        self::create_accounts_pages();
        self::create_reports_pages();
        self::create_users_pages();
        
        return self::$created_pages;
    }
    
    private static function create_settings_pages() {
        // Currency
        $currency_parent = self::create_page('Currency', 'currency', '[orabooks_currency_list]', self::$parent_page_id);
        self::create_page('Add Currency', 'currency-add', '[orabooks_add_currency]', $currency_parent);
        self::create_page('Edit Currency', 'currency-edit', '<?php echo do_shortcode("[orabooks_edit_currency id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $currency_parent);
        
        // Payment Types
        $payment_parent = self::create_page('Payment Types', 'payment-types', '[orabooks_payment_types_list]', self::$parent_page_id);
        self::create_page('Add Payment Type', 'payment-type-add', '[orabooks_add_payment_type]', $payment_parent);
        self::create_page('Edit Payment Type', 'payment-type-edit', '<?php echo do_shortcode("[orabooks_edit_payment_type id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $payment_parent);
        
        // Tax
        $tax_parent = self::create_page('Tax', 'tax', '[orabooks_tax_list]', self::$parent_page_id);
        self::create_page('Add Tax', 'tax-add', '[orabooks_add_tax]', $tax_parent);
        self::create_page('Edit Tax', 'tax-edit', '<?php echo do_shortcode("[orabooks_edit_tax id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $tax_parent);
        
        // Warehouse
        $warehouse_parent = self::create_page('Warehouse', 'warehouse', '[orabooks_warehouse_list]', self::$parent_page_id);
        self::create_page('Add Warehouse', 'warehouse-add', '[orabooks_add_warehouse]', $warehouse_parent);
        self::create_page('Edit Warehouse', 'warehouse-edit', '<?php echo do_shortcode("[orabooks_edit_warehouse id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $warehouse_parent);
    }
    
    private static function create_items_pages() {
        // Items
        $items_parent = self::create_page('Items', 'items', '[orabooks_items_list]', self::$parent_page_id);
        self::create_page('Add Item', 'item-add', '[orabooks_add_item]', $items_parent);
        self::create_page('Edit Item', 'item-edit', '<?php echo do_shortcode("[orabooks_edit_item id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $items_parent);
        self::create_page('Item Details', 'item-details', '<?php echo do_shortcode("[orabooks_item_details id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $items_parent);
        
        // Categories, Brands, Units
        self::create_page('Categories', 'categories', '[orabooks_categories_list]', $items_parent);
        self::create_page('Brands', 'brands', '[orabooks_brands_list]', $items_parent);
        self::create_page('Units', 'units', '[orabooks_units_list]', $items_parent);
    }
    
    private static function create_contact_pages() {
        // Customers
        $customers_parent = self::create_page('Customers', 'customers', '[orabooks_customers_list]', self::$parent_page_id);
        self::create_page('Add Customer', 'customer-add', '[orabooks_add_customer]', $customers_parent);
        self::create_page('Edit Customer', 'customer-edit', '<?php echo do_shortcode("[orabooks_edit_customer id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $customers_parent);
        self::create_page('Customer Details', 'customer-details', '<?php echo do_shortcode("[orabooks_customer_details id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $customers_parent);
        
        // Suppliers
        $suppliers_parent = self::create_page('Suppliers', 'suppliers', '[orabooks_suppliers_list]', self::$parent_page_id);
        self::create_page('Add Supplier', 'supplier-add', '[orabooks_add_supplier]', $suppliers_parent);
        self::create_page('Edit Supplier', 'supplier-edit', '<?php echo do_shortcode("[orabooks_edit_supplier id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $suppliers_parent);
        self::create_page('Supplier Details', 'supplier-details', '<?php echo do_shortcode("[orabooks_supplier_details id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $suppliers_parent);
    }
    
    private static function create_sales_pages() {
        $sales_parent = self::create_page('Sales', 'sales', '<p>Manage your sales transactions</p>', self::$parent_page_id);
        self::create_page('Add Sale', 'sale-add', '[orabooks_add_sale]', $sales_parent);
        self::create_page('Edit Sale', 'sale-edit', '<?php echo do_shortcode("[orabooks_edit_sale id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $sales_parent);
        self::create_page('Sales Invoice', 'sale-invoice', '<?php echo do_shortcode("[orabooks_sales_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $sales_parent);
    }
    
    private static function create_advance_pages() {
        $advance_parent = self::create_page('Advance', 'advance', '[orabooks_advance_list]', self::$parent_page_id);
        self::create_page('Add Advance', 'advance-add', '[orabooks_add_advance]', $advance_parent);
        self::create_page('Edit Advance', 'advance-edit', '<?php echo do_shortcode("[orabooks_edit_advance id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $advance_parent);
    }
    
    private static function create_quotation_pages() {
        $quotation_parent = self::create_page('Quotations', 'quotations', '[orabooks_quotations_list]', self::$parent_page_id);
        self::create_page('Add Quotation', 'quotation-add', '[orabooks_add_quotation]', $quotation_parent);
        self::create_page('Edit Quotation', 'quotation-edit', '<?php echo do_shortcode("[orabooks_edit_quotation id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $quotation_parent);
        self::create_page('Quotation Invoice', 'quotation-invoice', '<?php echo do_shortcode("[orabooks_quotation_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $quotation_parent);
    }
    
    private static function create_purchase_pages() {
        $purchase_parent = self::create_page('Purchase', 'purchase', '<p>Manage your purchases</p>', self::$parent_page_id);
        self::create_page('Add Purchase', 'purchase-add', '[orabooks_add_purchase]', $purchase_parent);
        self::create_page('Edit Purchase', 'purchase-edit', '<?php echo do_shortcode("[orabooks_edit_purchase id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $purchase_parent);
        self::create_page('Purchase Invoice', 'purchase-invoice', '<?php echo do_shortcode("[orabooks_purchase_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $purchase_parent);
    }
    
    private static function create_expenses_pages() {
        $expenses_parent = self::create_page('Expenses', 'expenses', '[orabooks_expenses_list]', self::$parent_page_id);
        self::create_page('Expense Categories', 'expense-categories', '[orabooks_expense_categories_list]', $expenses_parent);
    }
    
    private static function create_accounts_pages() {
        // Accounts
        $accounts_parent = self::create_page('Accounts', 'accounts', '[orabooks_accounts_list]', self::$parent_page_id);
        self::create_page('Add Account', 'account-add', '[orabooks_add_account]', $accounts_parent);
        self::create_page('Edit Account', 'account-edit', '<?php echo do_shortcode("[orabooks_edit_account id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $accounts_parent);
        
        // Deposits
        $deposits_parent = self::create_page('Deposits', 'deposits', '[orabooks_deposit_list]', self::$parent_page_id);
        self::create_page('Add Deposit', 'deposit-add', '[orabooks_add_deposit]', $deposits_parent);
        self::create_page('Edit Deposit', 'deposit-edit', '<?php echo do_shortcode("[orabooks_edit_deposit id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $deposits_parent);
    }
    
    private static function create_reports_pages() {
        $reports_parent = self::create_page('Reports', 'reports', '<p>View accounting reports</p>', self::$parent_page_id);
        self::create_page('Sales Report', 'sales-report', '[orabooks_sales_report]', $reports_parent);
        self::create_page('Purchase Report', 'purchase-report', '[orabooks_purchase_report]', $reports_parent);
    }
    
    private static function create_users_pages() {
        $users_parent = self::create_page('Users', 'users', '[orabooks_users_list]', self::$parent_page_id);
        self::create_page('Add User', 'user-add', '[orabooks_add_user]', $users_parent);
        self::create_page('Edit User', 'user-edit', '<?php echo do_shortcode("[orabooks_edit_user id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $users_parent);
    }
    
    private static function create_page($title, $slug, $content, $parent_id = 0, $excerpt = '') {
        // Check if page already exists
        $existing_page = get_page_by_path($slug, OBJECT, 'page');
        if ($existing_page) {
            self::$created_pages[] = array(
                'title' => $title,
                'slug' => $slug,
                'status' => 'already_exists',
                'id' => $existing_page->ID
            );
            return $existing_page->ID;
        }
        
        // Create new page
        $page_data = array(
            'post_title'    => $title,
            'post_name'     => $slug,
            'post_content'  => $content,
            'post_excerpt'  => $excerpt,
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_parent'   => $parent_id,
            'post_author'   => get_current_user_id(),
            'comment_status' => 'closed',
            'ping_status'   => 'closed'
        );
        
        $page_id = wp_insert_post($page_data);
        
        if ($page_id && !is_wp_error($page_id)) {
            // Set page template (optional)
            update_post_meta($page_id, '_wp_page_template', 'default');
            
            self::$created_pages[] = array(
                'title' => $title,
                'slug' => $slug,
                'status' => 'created',
                'id' => $page_id,
                'url' => get_permalink($page_id)
            );
            
            return $page_id;
        }
        
        return false;
    }
    
    public static function delete_all_pages() {
        // Safety check
        if (!current_user_can('manage_options')) {
            return array('error' => 'Insufficient permissions');
        }
        
        // Find parent page
        $parent_page = get_page_by_path('accounting-portal', OBJECT, 'page');
        
        if (!$parent_page) {
            return array('error' => 'Portal parent page not found');
        }
        
        $deleted = array();
        
        // Get all child pages recursively
        $children = self::get_page_children($parent_page->ID);
        
        // Delete child pages first
        foreach ($children as $child_id) {
            wp_delete_post($child_id, true);
            $deleted[] = $child_id;
        }
        
        // Delete parent page
        wp_delete_post($parent_page->ID, true);
        $deleted[] = $parent_page->ID;
        
        return array('deleted_count' => count($deleted), 'deleted_ids' => $deleted);
    }
    
    private static function get_page_children($parent_id) {
        $children = array();
        $child_pages = get_pages(array('child_of' => $parent_id));
        
        foreach ($child_pages as $child) {
            $children[] = $child->ID;
        }
        
        return $children;
    }
}

// Admin page to run the creator
add_action('admin_menu', function() {
    add_submenu_page(
        'orabooks-dashboard',
        'Create Portal Pages',
        'Create Portal',
        'manage_options',
        'orabooks-create-portal',
        function() {
            ?>
            <div class="wrap">
                <h1>OraBooks Portal Creator</h1>
                
                <?php
                if (isset($_POST['create_portal']) && check_admin_referer('create_portal_pages')) {
                    $result = OraBooks_Portal_Creator::create_all_pages();
                    
                    echo '<div class="notice notice-success"><p><strong>Portal pages created successfully!</strong></p></div>';
                    echo '<h2>Created Pages:</h2>';
                    echo '<table class="widefat"><thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>URL</th></tr></thead><tbody>';
                    foreach ($result as $page) {
                        $status_class = $page['status'] == 'created' ? 'success' : 'warning';
                        echo '<tr>';
                        echo '<td>' . esc_html($page['title']) . '</td>';
                        echo '<td>' . esc_html($page['slug']) . '</td>';
                        echo '<td><span class="dashicons dashicons-' . ($page['status'] == 'created' ? 'yes' : 'update') . '"></span> ' . esc_html($page['status']) . '</td>';
                        echo '<td><a href="' . esc_url($page['url']) . '" target="_blank">View Page</a></td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                }
                
                if (isset($_POST['delete_portal']) && check_admin_referer('delete_portal_pages')) {
                    $result = OraBooks_Portal_Creator::delete_all_pages();
                    
                    if (isset($result['error'])) {
                        echo '<div class="notice notice-error"><p>' . esc_html($result['error']) . '</p></div>';
                    } else {
                        echo '<div class="notice notice-success"><p><strong>Deleted ' . $result['deleted_count'] . ' portal pages!</strong></p></div>';
                    }
                }
                ?>
                
                <div class="card" style="max-width: 800px; margin-top: 20px;">
                    <h2>Create Complete Portal</h2>
                    <p>This will create 60+ WordPress pages with all shortcodes for the complete frontend accounting portal.</p>
                    <form method="post">
                        <?php wp_nonce_field('create_portal_pages'); ?>
                        <p>
                            <button type="submit" name="create_portal" class="button button-primary button-large">
                                <span class="dashicons dashicons-plus-alt"></span> Create All Portal Pages
                            </button>
                        </p>
                    </form>
                </div>
                
                <div class="card" style="max-width: 800px; margin-top: 20px;">
                    <h2>Delete Portal Pages</h2>
                    <p class="description" style="color: red;">⚠️ Warning: This will permanently delete all portal pages!</p>
                    <form method="post" onsubmit="return confirm('Are you sure you want to delete all portal pages? This cannot be undone!');">
                        <?php wp_nonce_field('delete_portal_pages'); ?>
                        <p>
                            <button type="submit" name="delete_portal" class="button button-secondary">
                                <span class="dashicons dashicons-trash"></span> Delete All Portal Pages
                            </button>
                        </p>
                    </form>
                </div>
            </div>
            <?php
        }
    );
});
