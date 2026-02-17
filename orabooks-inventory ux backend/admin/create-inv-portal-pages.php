<?php
/**
 * OraBooks Inventory Portal - Automated Page Creator
 * File: admin/create-inv-portal-pages.php
 * 
 * Creates all frontend portal pages with shortcodes
 * Run this file once to setup the complete portal structure
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Inv_Portal_Creator {
    
    private static $parent_page_id = 0;
    private static $created_pages = array();
    
    public static function create_inv_all_pages() {
        
        // Create parent portal page
        self::$parent_page_id = self::create_inv_page(
            'Inventory',
            'inventory',
            '[orabooks_inventory_dashboard]', // Standard inventory dashboard shortcode
            0,
            'Inventory home with summary widgets and quick links'
        );
        
        if (!self::$parent_page_id) {
            return array('error' => 'Failed to create parent inventory page');
        }
        
        // Create all section pages
        self::create_inv_settings_pages();
        self::create_inv_items_pages();
        self::create_inv_contact_pages();
        self::create_inv_sales_pages();
        self::create_inv_advance_pages();
        self::create_inv_quotation_pages();
        self::create_inv_purchase_pages();
        self::create_inv_stock_pages();
        self::create_inv_expenses_pages();
        self::create_inv_accounts_pages(); 
        self::create_inv_reports_pages();
        self::create_inv_users_pages();
        
        return self::$created_pages;
    }
    
    private static function create_inv_settings_pages() {
        // Store Profile (Direct child of Portal)
        self::create_inv_page('Store Profile', 'store-profile', '[orabooks_inv_store_profile]', self::$parent_page_id);
        
        // DB Backup (Direct child of Portal)
        self::create_inv_page('DB Backup', 'db-backup', '[orabooks_inv_db_backup]', self::$parent_page_id);

        // Warehouse
        $warehouse_parent = self::create_inv_page('Warehouse', 'warehouse', '[orabooks_inv_warehouse_list]', self::$parent_page_id);
        self::create_inv_page('Add Warehouse', 'warehouse-add', '[orabooks_inv_add_warehouse]', $warehouse_parent);
        self::create_inv_page('Edit Warehouse', 'warehouse-edit', '<?php echo do_shortcode("[orabooks_inv_edit_warehouse id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $warehouse_parent);
    }
    
    private static function create_inv_items_pages() {
        // Items
        $items_parent = self::create_inv_page('Items', 'view-items', '[orabooks_inv_items_list]', self::$parent_page_id);
        self::create_inv_page('Add Item', 'item-add', '[orabooks_inv_add_item]', $items_parent);
        self::create_inv_page('Edit Item', 'item-edit', '<?php echo do_shortcode("[orabooks_inv_edit_item id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $items_parent);
        self::create_inv_page('Item Details', 'item-details', '<?php echo do_shortcode("[orabooks_inv_item_details id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $items_parent);
        
        // Categories, Brands, Units
        self::create_inv_page('Add Service', 'service-add', '[orabooks_inv_add_service]', $items_parent);
        self::create_inv_page('Categories', 'categories', '[orabooks_inv_categories_list]', $items_parent);
        self::create_inv_page('Brands', 'brands', '[orabooks_inv_brands_list]', $items_parent);
        self::create_inv_page('Units', 'units', '[orabooks_inv_units_list]', $items_parent);
        self::create_inv_page('Variants', 'variants', '[orabooks_inv_variants_list]', $items_parent);
        self::create_inv_page('Print Label', 'print-label', '[orabooks_inv_print_label]', $items_parent);
    }
    
    private static function create_inv_contact_pages() {
        // Customers
        $customers_parent = self::create_inv_page('Customers', 'customers', '[orabooks_inv_customers_list]', self::$parent_page_id);
        self::create_inv_page('Add Customer', 'customer-add', '[orabooks_inv_add_customer]', $customers_parent);
        self::create_inv_page('Edit Customer', 'customer-edit', '<?php echo do_shortcode("[orabooks_inv_edit_customer id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $customers_parent);
        self::create_inv_page('Customer Details', 'customer-details', '<?php echo do_shortcode("[orabooks_inv_customer_details id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $customers_parent);
        
        // Suppliers
        $suppliers_parent = self::create_inv_page('Suppliers', 'suppliers', '[orabooks_inv_suppliers_list]', self::$parent_page_id);
        self::create_inv_page('Add Supplier', 'supplier-add', '[orabooks_inv_add_supplier]', $suppliers_parent);
        self::create_inv_page('Edit Supplier', 'supplier-edit', '<?php echo do_shortcode("[orabooks_inv_edit_supplier id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $suppliers_parent);
        self::create_inv_page('Supplier Details', 'supplier-details', '<?php echo do_shortcode("[orabooks_inv_supplier_details id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $suppliers_parent);
    }
    
    private static function create_inv_sales_pages() {
        $sales_parent = self::create_inv_page('Sales', 'sales', '<p>Manage your sales transactions</p>', self::$parent_page_id);
        self::create_inv_page('Add Sale', 'sale-add', '[orabooks_inv_add_sale]', $sales_parent);
        self::create_inv_page('Edit Sale', 'sale-edit', '<?php echo do_shortcode("[orabooks_inv_edit_sale id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $sales_parent);
        self::create_inv_page('Sales Invoice', 'sales-invoice', '<?php echo do_shortcode("[orabooks_inv_sales_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $sales_parent);
        self::create_inv_page('POS Sale', 'pos-sale', '[orabooks_inv_pos_sale]', $sales_parent);
    }
    
    private static function create_inv_advance_pages() {
        $advance_parent = self::create_inv_page('Advance', 'advance', '[orabooks_advance_list]', self::$parent_page_id);
        self::create_inv_page('Add Advance', 'advance-add', '[orabooks_add_advance]', $advance_parent);
        self::create_inv_page('Edit Advance', 'advance-edit', '<?php echo do_shortcode("[orabooks_edit_advance id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $advance_parent);
    }
    
    private static function create_inv_quotation_pages() {
        $quotation_parent = self::create_inv_page('Quotations', 'quotations', '[orabooks_quotations_list]', self::$parent_page_id);
        self::create_inv_page('Add Quotation', 'quotation-add', '[orabooks_add_quotation]', $quotation_parent);
        self::create_inv_page('Edit Quotation', 'quotation-edit', '<?php echo do_shortcode("[orabooks_edit_quotation id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $quotation_parent);
        self::create_inv_page('Quotation Invoice', 'quotation-invoice', '<?php echo do_shortcode("[orabooks_quotation_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $quotation_parent);
    }
    
    private static function create_inv_purchase_pages() {
        $purchase_parent = self::create_inv_page('Purchase', 'purchase', '<p>Manage your purchases</p>', self::$parent_page_id);
        self::create_inv_page('Add Purchase', 'purchase-add', '[orabooks_inv_add_purchase]', $purchase_parent);
        self::create_inv_page('Edit Purchase', 'purchase-edit', '<?php echo do_shortcode("[orabooks_inv_edit_purchase id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $purchase_parent);
        self::create_inv_page('Purchase Invoice', 'purchase-invoice', '<?php echo do_shortcode("[orabooks_inv_purchase_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $purchase_parent);
    }
    
    private static function create_inv_stock_pages() {
        $stock_parent = self::create_inv_page('Stock', 'stock', '<p>Manage stock adjustments and transfers</p>', self::$parent_page_id);
        
        self::create_inv_page('Adjustment List', 'adjustment-list', '[orabooks_inv_adjustment_list]', $stock_parent);
        self::create_inv_page('Add Adjustment', 'adjustment-add', '[orabooks_inv_add_adjustment]', $stock_parent);
        self::create_inv_page('Edit Adjustment', 'adjustment-edit', '<?php echo do_shortcode("[orabooks_inv_edit_adjustment id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $stock_parent);
        self::create_inv_page('Adjustment Invoice', 'adjustment-invoice', '<?php echo do_shortcode("[orabooks_inv_adjustment_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $stock_parent);
        
        self::create_inv_page('Transfer List', 'transfer-list', '[orabooks_inv_transfer_list]', $stock_parent);
        self::create_inv_page('Add Transfer', 'transfer-add', '[orabooks_inv_add_transfer]', $stock_parent);
        self::create_inv_page('Edit Transfer', 'transfer-edit', '<?php echo do_shortcode("[orabooks_inv_edit_transfer id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $stock_parent);
        self::create_inv_page('Transfer Invoice', 'transfer-invoice', '<?php echo do_shortcode("[orabooks_inv_transfer_invoice id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $stock_parent);
    }
    
    private static function create_inv_expenses_pages() {
        $expenses_parent = self::create_inv_page('Expenses', 'expenses', '[orabooks_expenses_list]', self::$parent_page_id);
        self::create_inv_page('Expense Categories', 'expense-categories', '[orabooks_expense_categories_list]', $expenses_parent);
    }
    
    private static function create_inv_accounts_pages() {
        // Accounts
        $accounts_parent = self::create_inv_page('Accounts', 'accounts', '[orabooks_accounts_list]', self::$parent_page_id);
        self::create_inv_page('Add Account', 'account-add', '[orabooks_add_account]', $accounts_parent);
        self::create_inv_page('Edit Account', 'account-edit', '<?php echo do_shortcode("[orabooks_edit_account id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $accounts_parent);
        
        // Deposits
        $deposits_parent = self::create_inv_page('Deposits', 'deposits', '[orabooks_deposit_list]', self::$parent_page_id);
        self::create_inv_page('Add Deposit', 'deposit-add', '[orabooks_add_deposit]', $deposits_parent);
        self::create_inv_page('Edit Deposit', 'deposit-edit', '<?php echo do_shortcode("[orabooks_edit_deposit id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $deposits_parent);
    }
    
    private static function create_inv_reports_pages() {
        $reports_parent = self::create_inv_page('Reports', 'reports', '<p>View accounting reports</p>', self::$parent_page_id);
        self::create_inv_page('Sales Report', 'sales-report', '[orabooks_inv_sales_report]', $reports_parent);
        self::create_inv_page('Purchase Report', 'purchase-report', '[orabooks_inv_purchase_report]', $reports_parent);
    }
    
    private static function create_inv_users_pages() {
        $users_parent = self::create_inv_page('Users', 'users', '[orabooks_inv_users_list]', self::$parent_page_id);
        self::create_inv_page('Add User', 'user-add', '[orabooks_inv_add_user]', $users_parent);
        self::create_inv_page('Edit User', 'user-edit', '<?php echo do_shortcode("[orabooks_inv_edit_user id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $users_parent);
        self::create_inv_page('Roles', 'roles', '[orabooks_inv_roles_list]', $users_parent);
        self::create_inv_page('Add Role', 'role-add', '[orabooks_inv_add_role]', $users_parent);
        self::create_inv_page('Edit Role', 'role-edit', '<?php echo do_shortcode("[orabooks_inv_edit_role id=\"" . (isset($_GET["id"]) ? intval($_GET["id"]) : 0) . "\"]"); ?>', $users_parent);
    }
    
    private static function create_inv_page($title, $slug, $content, $parent_id = 0, $excerpt = '') {
        // Check if page already exists
        $existing_page = get_page_by_path($slug, OBJECT, 'page');
        
        // Also check if it exists under the parent (if check by slug isn't sufficient for nested pages without full path)
        if (!$existing_page && $parent_id) {
             $children = get_children(array(
                'post_parent' => $parent_id,
                'post_type'   => 'page',
                'post_name'   => $slug // This might not work as expected if post_name isn't exact
            ));
             if (!empty($children)) {
                 $existing_page = reset($children);
             }
        }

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
    
    public static function delete_inv_all_pages() {
        // Safety check
        if (!current_user_can('manage_options')) {
            return array('error' => 'Insufficient permissions');
        }
        
        $deleted = array();
        
        // 1. Find and delete "Inventory" Tree
        $parent_page = get_page_by_path('inventory', OBJECT, 'page');
        if ($parent_page) {
            $children = self::get_inv_page_children($parent_page->ID);
            foreach ($children as $child_id) {
                wp_delete_post($child_id, true);
                $deleted[] = $child_id;
            }
            wp_delete_post($parent_page->ID, true);
            $deleted[] = $parent_page->ID;
        }

        // 2. Find and delete old "Accounting Portal" Tree (explicit cleanup request)
        $old_parent = get_page_by_path('accounting-portal', OBJECT, 'page');
        if ($old_parent) {
            $children_old = self::get_inv_page_children($old_parent->ID);
            foreach ($children_old as $child_id) {
                wp_delete_post($child_id, true);
                $deleted[] = $child_id;
            }
            wp_delete_post($old_parent->ID, true);
            $deleted[] = $old_parent->ID;
        }
        
        if (empty($deleted)) {
            return array('error' => 'No inventory or accounting portal pages found to delete.');
        }
        
        return array('deleted_count' => count($deleted), 'deleted_ids' => $deleted);
    }
    
    private static function get_inv_page_children($parent_id) {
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
        'orabooks-inventory-dashboard',
        'Create Inventory Pages',
        'Create Portal',
        'manage_options',
        'orabooks-create-inv-portal',
        function() {
            ?>
            <div class="wrap">
                <h1>OraBooks Inventory Page Creator</h1>
                
                <?php
                if (isset($_POST['create_portal']) && check_admin_referer('create_inv_portal_pages')) {
                    $result = OraBooks_Inv_Portal_Creator::create_inv_all_pages();
                    
                    echo '<div class="notice notice-success"><p><strong>Inventory pages created successfully!</strong></p></div>';
                    echo '<h2>Created Pages:</h2>';
                    echo '<table class="widefat"><thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>URL</th></tr></thead><tbody>';
                    foreach ($result as $page) {
                        $status_class = $page['status'] == 'created' ? 'success' : 'warning';
                        echo '<tr>';
                        echo '<td>' . esc_html($page['title']) . '</td>';
                        echo '<td>' . esc_html($page['slug']) . '</td>';
                        echo '<td><span class="dashicons dashicons-' . ($page['status'] == 'created' ? 'yes' : 'update') . '"></span> ' . esc_html($page['status']) . '</td>';
                        echo '<td><a href="' . esc_url(get_permalink($page['id'])) . '" target="_blank">View Page</a></td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                }
                
                if (isset($_POST['delete_portal']) && check_admin_referer('delete_inv_portal_pages')) {
                    $result = OraBooks_Inv_Portal_Creator::delete_inv_all_pages();
                    
                    if (isset($result['error'])) {
                        echo '<div class="notice notice-error"><p>' . esc_html($result['error']) . '</p></div>';
                    } else {
                        echo '<div class="notice notice-success"><p><strong>Deleted ' . $result['deleted_count'] . ' inventory pages!</strong></p></div>';
                    }
                }
                ?>
                
                <div class="card" style="max-width: 800px; margin-top: 20px;">
                    <h2>Create Complete Inventory Portal</h2>
                    <p>This will create 60+ WordPress pages with all shortcodes for the complete frontend accounting/inventory portal.</p>
                    <p>Parent Page: <code>/inventory/</code></p>
                    <form method="post">
                        <?php wp_nonce_field('create_inv_portal_pages'); ?>
                        <p>
                            <button type="submit" name="create_portal" class="button button-primary button-large">
                                <span class="dashicons dashicons-plus-alt"></span> Create All Inventory Pages
                            </button>
                        </p>
                    </form>
                </div>
                
                <div class="card" style="max-width: 800px; margin-top: 20px;">
                    <h2>Delete Inventory Pages</h2>
                    <p class="description" style="color: red;">⚠️ Warning: This will permanently delete all inventory pages (and potentially old accounting-portal pages)!</p>
                    <form method="post" onsubmit="return confirm('Are you sure you want to delete all inventory pages? This cannot be undone!');">
                        <?php wp_nonce_field('delete_inv_portal_pages'); ?>
                        <p>
                            <button type="submit" name="delete_portal" class="button button-secondary">
                                <span class="dashicons dashicons-trash"></span> Delete All Inventory Pages
                            </button>
                        </p>
                    </form>
                </div>
            </div>
            <?php
        }
    );
});
