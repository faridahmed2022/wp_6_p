<?php
/*
Plugin Name: OraBook.s Inventory
Description: Modern admin dashboard built with core PHP and modular structure (CSS, JS, settings).
Version: 1.2
Author: ExtrimNest
*/

if (!defined('ABSPATH')) {
    exit;
}

// ======================================================
// DEFINE CONSTANTS
// ======================================================
define('ORABOOKS_INV_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('ORABOOKS_INV_PLUGIN_URL', plugin_dir_url(__FILE__));
// Backward compatibility for files still using legacy constants
if (!defined('ORABOOKS_PLUGIN_PATH')) {
    define('ORABOOKS_PLUGIN_PATH', ORABOOKS_INV_PLUGIN_PATH);
}
if (!defined('ORABOOKS_PLUGIN_URL')) {
    define('ORABOOKS_PLUGIN_URL', ORABOOKS_INV_PLUGIN_URL);
}

// ====== Include required admin pages ======//
require_once ORABOOKS_INV_PLUGIN_PATH . 'admin/inventory-dashboard-page.php';
// require_once ORABOOKS_INV_PLUGIN_PATH . 'admin/create-inventory-pages.php';

// User management pages
require_once ORABOOKS_PLUGIN_PATH . 'admin/view-users.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/add-users.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/edit-users.php';

require_once ORABOOKS_PLUGIN_PATH . 'admin/users/role-list.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/users/add-role.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/users/edit-role.php';

// Fix DB Schema for Permissions
add_action('admin_init', 'orabooks_fix_permissions_schema');
function orabooks_fix_permissions_schema() {
    if (get_option('orabooks_permissions_schema_fixed') === 'done') return;
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'orabooks_db_permissions';
    
    // Check if table exists
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
        $wpdb->query("ALTER TABLE $table_name MODIFY permissions TEXT DEFAULT NULL");
        update_option('orabooks_permissions_schema_fixed', 'done');
    }
}

// Customers management pages
require_once ORABOOKS_PLUGIN_PATH . 'admin/add-customers.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/view-customers.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/edit-customers.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/view-customer-details.php';

// Supplier management pages
require_once ORABOOKS_PLUGIN_PATH . 'admin/add-supplier.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/view-suppliers.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/edit-supplier.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/view-supplier-details.php';

// Item management pages
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/add-item.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/add-service.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/view-items.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/edit-item.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/view-item-details.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/variants-list.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/print-label.php';

require_once ORABOOKS_PLUGIN_PATH . 'admin/item/view-item-category.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/view-item-brand.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/item/view-item-unit.php';

//Purchase page-------------------
require_once ORABOOKS_PLUGIN_PATH . 'admin/purchase/add-purchase.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/purchase/purchase-invoice.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/purchase/edit-purchase.php';

//Stock page-------------------
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/adjustment-list.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/add-stock-adjustment.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/transfer-list.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/stock-adjustment-invoice.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/edit-stock-adjustment.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/add-transfer.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/edit-transfer.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/stock/transfer-invoice.php';

//Sales page-------------------
require_once ORABOOKS_PLUGIN_PATH . 'admin/sales/add-sales.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/sales/edit-sales.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/sales/sales-invoice.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/sales/pos-sale.php';

// Settings pages----------------------------Start

//Warehouse
require_once ORABOOKS_PLUGIN_PATH . 'admin/settings/add-warehouse.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/settings/view-warehouse.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/settings/edit-warehouse.php';

// Store Configuration
require_once ORABOOKS_PLUGIN_PATH . 'admin/settings/add-store.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/settings/db-backup.php';

//Reports------------------------------------Start
require_once ORABOOKS_PLUGIN_PATH . 'admin/reports/sales-report.php';
require_once ORABOOKS_PLUGIN_PATH . 'admin/reports/purchase-report.php';

// ======================================================
// MAIN PLUGIN CLASS
// ======================================================
class OraBooks_Inventory_Plugin {
    public function __construct() {
        add_action('admin_menu', [$this, 'register_pages']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        
    }
    
    public function register_pages() {
    
        add_menu_page(
            'Inventory',
            'Inventory',
            'manage_options',
            'orabooks-inventory-dashboard',
            ['OraBooks_Inventory_Dashboard', 'render'],
            'dashicons-chart-area',
            3
        );
        
        /* ===========================
            * GROUP: SETTINGS
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Settings', '<span class="inv-submenu-group" data-group="settings"><i class="fa-solid fa-gear"></i> Settings</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'Store Profile', '<span class="inv-submenu-child settings"><i class="fa-solid fa-store"></i> Store Profile</span>', 'manage_options', 'orabooks-add-store', ['OraBooks_Add_Store', 'render']);
        
        add_submenu_page('orabooks-inventory-dashboard', 'Warehouse', '<span class="inv-submenu-child settings"><i class="fa-solid fa-warehouse"></i> Warehouse</span>', 'manage_options', 'orabooks-view-warehouse', ['OraBooks_View_Warehouse', 'render']);    
        add_submenu_page(null, 'Add Warehouse', ' Add Warehouse', 'manage_options', 'orabooks-add-warehouse', ['OraBooks_Add_Warehouse', 'render']);
        add_submenu_page(null, 'Edit Warehouse', ' Edit Warehouse', 'manage_options', 'orabooks-edit-warehouse', ['OraBooks_Edit_Warehouse', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'DB Backup', '<span class="inv-submenu-child settings"><i class="fa-solid fa-database"></i> DB Backup</span>', 'manage_options', 'orabooks-db-backup', ['OraBooks_DB_Backup', 'render']);
        /* ===========================
            * GROUP: ITEMS
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Items', '<span class="inv-submenu-group" data-group="items"><i class="fa-solid fa-box"></i> Items</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'View Items', '<span class="inv-submenu-child items"><i class="fa-solid fa-boxes-stacked"></i> View Items</span>', 'manage_options', 'orabooks-view-items', ['OraBooks_View_Items', 'render']);
        add_submenu_page(null, 'Add Item', ' Add Item', 'manage_options', 'orabooks-add-item', ['OraBooks_Add_Item', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Add Service', '<span class="inv-submenu-child items"><i class="fa-solid fa-concierge-bell"></i> Add Service</span>', 'manage_options', 'orabooks-add-service', ['OraBooks_Add_Service', 'render']);
        add_submenu_page(null, 'Edit Item', 'Edit Item', 'manage_options', 'orabooks-edit-item', ['OraBooks_Edit_Item', 'render']);
        add_submenu_page(null, 'View Item Details', 'View Item Details', 'manage_options', 'orabooks-view-item-details', ['OraBooks_View_Item_Details', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Categories', '<span class="inv-submenu-child items"><i class="fa-solid fa-tags"></i> Categories</span>', 'manage_options', 'orabooks-view-items-category', ['OraBooks_View_Item_Category', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Brands', '<span class="inv-submenu-child items"><i class="fa-solid fa-trademark"></i> Brands</span>', 'manage_options', 'orabooks-view-items-brand', ['OraBooks_View_Item_Brand', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Units', '<span class="inv-submenu-child items"><i class="fa-solid fa-ruler-combined"></i> Units</span>', 'manage_options', 'orabooks-view-items-unit', ['OraBooks_View_Item_Unit', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Variants List', '<span class="inv-submenu-child items"><i class="fa-solid fa-layer-group"></i> Variants List</span>', 'manage_options', 'orabooks-variants-list', ['OraBooks_Variants_List', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Print Label', '<span class="inv-submenu-child items"><i class="fa-solid fa-print"></i> Print Label</span>', 'manage_options', 'orabooks-print-label', ['OraBooks_Print_Label', 'render']);
        
        /* ===========================
            * GROUP: CUSTOMERS & SUPPLIERS
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Customers', '<span class="inv-submenu-group" data-group="customers"><i class="fa-solid fa-user-group"></i> Contact</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'View Customers', '<span class="inv-submenu-child customers"><i class="fa-regular fa-eye"></i> Customers</span>', 'manage_options', 'orabooks-view-customers', ['OraBooks_View_Customers', 'render']);
        add_submenu_page(null, 'Add Customer', '<span class="inv-submenu-child customers"><i class="fa-solid fa-user-plus"></i> Add Customer</span>', 'manage_options', 'orabooks-add-customers', ['OraBooks_Add_Customers', 'render']);
        add_submenu_page(null, 'Edit Customer', 'Edit Customer', 'manage_options', 'orabooks-edit-customers', ['OraBooks_Edit_Customers', 'render']);
        add_submenu_page(null, 'View Customer Details', 'View Customer Details', 'manage_options', 'orabooks-view-customer-details', ['OraBooks_View_Customer_Details', 'render']);
        
        add_submenu_page('orabooks-inventory-dashboard', 'View Suppliers', '<span class="inv-submenu-child customers"><i class="fa-regular fa-eye"></i> Suppliers</span>', 'manage_options', 'orabooks-view-suppliers', ['OraBooks_View_Suppliers', 'render']);
        add_submenu_page(null, 'Add Supplier', '<span class="inv-submenu-child customers"><i class="fa-solid fa-user-plus"></i> Add Supplier</span>', 'manage_options', 'orabooks-add-supplier', ['OraBooks_Add_Supplier', 'render']);
        add_submenu_page(null, 'Edit Supplier', 'Edit Supplier', 'manage_options', 'orabooks-edit-supplier', ['OraBooks_Edit_Supplier', 'render']);
        add_submenu_page(null, 'View Supplier Details', 'View Supplier Details', 'manage_options', 'orabooks-view-supplier-details', ['OraBooks_View_Supplier_Details', 'render']);
        
        /* ===========================
            * GROUP: SALES
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Sales', '<span class="inv-submenu-group" data-group="sales"><i class="fa-solid fa-cart-shopping"></i> Sales</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'Add Sale', '<span class="inv-submenu-child sales"><i class="fa-solid fa-plus"></i> Add Sale</span>', 'manage_options', 'orabooks-add-sale', ['OraBooks_Add_Sale', 'render']);
        add_submenu_page(null, 'Sales Invoice', '<span class="inv-submenu-child sales"><i class="fa-solid fa-file-invoice"></i> Sales Invoice</span>', 'manage_options', 'orabooks-sales-invoice', ['OraBooks_Sales_Invoice', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'POS Sale', '<span class="inv-submenu-child sales"><i class="fa-solid fa-cash-register"></i> POS Sale</span>', 'manage_options', 'orabooks-pos-sale', ['OraBooks_POS_Sale', 'render']);
        add_submenu_page(null, 'Edit Sale', '<span class="inv-submenu-child sales"><i class="fa-solid fa-pen"></i> Edit Sale</span>', 'manage_options', 'orabooks-edit-sale', ['OraBooks_Edit_Sale', 'render']);

        /* ===========================
            * GROUP: PURCHASE
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Purchase', '<span class="inv-submenu-group" data-group="purchase"><i class="fa-solid fa-bag-shopping"></i> Purchase</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'Add Purchase', '<span class="inv-submenu-child purchase"><i class="fa-solid fa-plus"></i> Add Purchase</span>', 'manage_options', 'orabooks-add-purchase', ['OraBooks_Add_Purchase', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Edit Purchase', '<span class="inv-submenu-child purchase"><i class="fa-solid fa-pen-to-square"></i> Edit Purchase</span>', 'manage_options', 'orabooks-edit-purchase', ['OraBooks_Edit_Purchase', 'render']);
        add_submenu_page(null, 'Purchase Invoice', '<span class="inv-submenu-child purchase"><i class="fa-solid fa-file-invoice"></i> Purchase Invoice</span>', 'manage_options', 'orabooks-purchase-invoice', ['OraBooks_Purchase_Invoice', 'render']);
        
        /* ===========================
            * GROUP: STOCK
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Stock', '<span class="inv-submenu-group" data-group="stock"><i class="fa-solid fa-boxes-stacked"></i> Stock</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'Adjustment List', '<span class="inv-submenu-child stock"><i class="fa-solid fa-list"></i> Adjustment List</span>', 'manage_options', 'orabooks-adjustment-list', ['OraBooks_Adjustment_List', 'render']);
        add_submenu_page(null, 'Add Adjustment', 'Add Adjustment', 'manage_options', 'orabooks-add-adjustment', ['OraBooks_Add_Adjustment', 'render']);
        add_submenu_page(null, 'Edit Stock Adjustment', 'Edit Stock Adjustment', 'manage_options', 'orabooks-edit-stock-adjustment', ['OraBooks_Edit_Stock_Adjustment', 'render']);
        add_submenu_page(null, 'Stock Adjustment Invoice', 'Stock Adjustment Invoice', 'manage_options', 'orabooks-stock-adjustment-invoice', ['OraBooks_Stock_Adjustment_Invoice', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Transfer List', '<span class="inv-submenu-child stock"><i class="fa-solid fa-list"></i> Transfer List</span>', 'manage_options', 'orabooks-transfer-list', ['OraBooks_Transfer_List', 'render']);
        add_submenu_page(null, 'Add Transfer', 'Add Transfer', 'manage_options', 'orabooks-add-transfer', ['OraBooks_Add_Transfer', 'render']);
        add_submenu_page(null, 'Edit Transfer', 'Edit Transfer', 'manage_options', 'orabooks-edit-transfer', ['OraBooks_Edit_Transfer', 'render']);
        add_submenu_page(null, 'Transfer Invoice', 'Transfer Invoice', 'manage_options', 'orabooks-transfer-invoice', ['OraBooks_Transfer_Invoice', 'render']);
        
        /* ===========================
            * GROUP: REPORTS
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Reports', '<span class="inv-submenu-group" data-group="reports"><i class="fa-solid fa-chart-pie"></i> Reports</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'Sales Report', '<span class="inv-submenu-child reports"><i class="fa-solid fa-chart-line"></i> Sales Report</span>', 'manage_options', 'orabooks-sales-report', ['OraBooks_Sales_Report', 'render']);
        add_submenu_page('orabooks-inventory-dashboard', 'Purchase Report', '<span class="inv-submenu-child reports"><i class="fa-solid fa-chart-line"></i> Purchase Report</span>', 'manage_options', 'orabooks-purchase-report', ['OraBooks_Purchase_Report', 'render']);
        
        /* ===========================
            * GROUP: USERS
            * =========================== */
        add_submenu_page('orabooks-inventory-dashboard', 'Users', '<span class="inv-submenu-group" data-group="users"><i class="fa-solid fa-users"></i> Users</span>', 'manage_options', '#', '');
        
        add_submenu_page('orabooks-inventory-dashboard', 'View Users', '<span class="inv-submenu-child users"><i class="fa-regular fa-eye"></i> View Users</span>', 'manage_options', 'orabooks-view-users', ['OraBooks_View_Users', 'render']);
        add_submenu_page(null, 'Add User', '<span class="inv-submenu-child users"><i class="fa-solid fa-user-plus"></i> Add User</span>', 'manage_options', 'orabooks-add-users', ['OraBooks_Add_Users', 'render']);
        add_submenu_page(null, 'Edit User', 'Edit User', 'manage_options', 'orabooks-edit-user', ['OraBooks_Edit_User', 'render']);
        
        add_submenu_page('orabooks-inventory-dashboard', 'Roles List', '<span class="inv-submenu-child users"><i class="fa-solid fa-user-tag"></i> Roles List</span>', 'manage_options', 'orabooks-role-list', ['OraBooks_Role_List', 'render']);
        add_submenu_page(null, 'Add Role', 'Add Role', 'manage_options', 'orabooks-add-role', ['OraBooks_Add_Role', 'render']);
        add_submenu_page(null, 'Edit Role', 'Edit Role', 'manage_options', 'orabooks-edit-role', ['OraBooks_Edit_Role', 'render']);
    }
    
    /** Enqueue CSS and JS for plugin pages */
    public function enqueue_assets($hook) {
        if (strpos($hook, 'orabooks') === false) return;
        
        // Tailwind CDN
        wp_enqueue_style('tailwindcss', 'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css', [], null);
        wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [], null);
        // Bootstrap CDN (optional if you want both)
        wp_enqueue_script('chartjs', 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js', [], null, true);
        // Your plugin’s own CSS + JS
        
        wp_enqueue_style('orabooks-bootstrap', ORABOOKS_INV_PLUGIN_URL . 'admin/assets/css/bootstrap.min.css', [], '1.2');
        wp_enqueue_style('orabooks-jquery-ui', ORABOOKS_INV_PLUGIN_URL . 'admin/assets/css/jquery-ui.css', [], '1.2');
        wp_enqueue_script('orabooks-bootstrap-js', ORABOOKS_INV_PLUGIN_URL . 'admin/assets/js/bootstrap.bundle.min.js', [], null, true);
        
        wp_enqueue_style('orabooks-dashboard-css', ORABOOKS_INV_PLUGIN_URL . 'admin/assets/css/dashboard.css', [], '1.2');
        wp_enqueue_script('orabooks-dashboard-js', ORABOOKS_INV_PLUGIN_URL . 'admin/assets/js/dashboard.js', ['jquery'], '1.2', true);
    }

}//End of class

// Initialize plugin
new OraBooks_Inventory_Plugin();

add_action('admin_head', function () {
    $current_page = $_GET['page'] ?? '';
    ?>
    <style>
        /* Submenu group (main collapsible header) */
        .inv-submenu-group {
            display: flex;
            align-items: center;
            font-weight: bold;
            cursor: pointer;
            padding-left: 3px;
            box-sizing: border-box;
            width: 100%;
            // color: #f0f0f1 !important;
        }
        .inv-submenu-group:hover {
            // background: #e5e5e6;
            // color: #2271b1 !important;
        }
        .inv-submenu-group i {
            margin-right: 6px;
        }
        
        /* Submenu children */
        .inv-submenu-child {
            display: flex;
            align-items: center;
            padding: 5px 5px !important; /* Reduced vertical padding */
            padding-left: 5px !important;
            box-sizing: border-box;
            width: 100%;
            background-color: #0b0b1fff !important;
            /* display: none; REMOVED to fix visibility issue */
            border-left: 3px solid transparent;
            /* color: #f0f0f1 !important; */
        }
        .inv-submenu-child i {
            margin-right: 10px;
        }
        .inv-submenu-child:hover {
            background: #e4e4e5 !important;
            border-left-color: #007cba;
            // color: #2271b1 !important;
        }
        
        /* Active submenu highlight */
        .wp-has-current-submenu .current span.inv-submenu-child {
            font-weight: bold;
            border-left-color: #007cba !important;
            /* Fix overflow */
            width: 100% !important;
            box-sizing: border-box !important;
            max-width: 100% !important;
            /* background: #e8e8ea !important; */
        }
        
        /* Ensure parent anchor doesn't overflow */
        #adminmenu .wp-submenu a {
            max-width: 100%;
            overflow: hidden;
            box-sizing: border-box;
        }

        #subchildcolor55{
            color: #fff !important;
        }
        
        /* Increase Sidebar Width */
        #adminmenu, #adminmenu .wp-submenu, #adminmenuback, #adminmenuwrap {
            /* width: 220px !important; */
        }
        #wpcontent, #wpfooter {
            /* margin-left: 220px !important; */
        }
        #adminmenu .wp-submenu {
            /* left: 220px !important; */
        }
    </style>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const allChildren = document.querySelectorAll(".inv-submenu-child");

        // Hide all child menus initially
        allChildren.forEach(child => {
            child.closest("li").style.display = "none";
        });

        // Click to expand/collapse groups
        document.querySelectorAll(".inv-submenu-group").forEach(group => {
            group.addEventListener("click", function (e) {
                e.preventDefault(); // Prevent default anchor behavior
                const groupName = this.getAttribute("data-group");
                toggleGroup(groupName);
            });
        });
        
        function toggleGroup(groupName) {
            const items = document.querySelectorAll(".inv-submenu-child." + groupName);
            
            items.forEach(function (child) {
                let li = child.closest("li");
                
                if (li.style.display === "none") {
                    li.style.display = "block";
                    li.style.maxHeight = "0px";
                    setTimeout(() => { li.style.maxHeight = "500px"; }, 10);
                } else {
                    li.style.maxHeight = "0px";
                    setTimeout(() => { li.style.display = "none"; }, 200);
                }
            });
        }
        
        // -------------------------------------------
        // AUTO-OPEN ACTIVE SUBMENU BASED ON CURRENT PAGE
        // -------------------------------------------
        
        const currentPage = "<?php echo esc_js($current_page); ?>";
        
        if (currentPage !== "") {
            const activeItem = document.querySelector(
                '.inv-submenu-child[href*="' + currentPage + '"], ' +
                'li.current a .inv-submenu-child'
            );
            
            if (activeItem) {
                const classes = activeItem.classList;
                classes.forEach(cls => {
                    if (cls !== "inv-submenu-child") {
                        toggleGroup(cls); // open correct group
                    }
                });
            }
        }
    });
    </script>
    <?php
});

// ======================================================
// Database Execution Code
// ======================================================
require_once ORABOOKS_PLUGIN_PATH . 'include/db_driver.php';

// ======================================================
// SHORTCODES FOR FRONTEND
// ======================================================
require_once ORABOOKS_INV_PLUGIN_PATH . 'admin/inventory-frontend-dashboard.php';
require_once ORABOOKS_INV_PLUGIN_PATH . 'include/inventory-shortcodes.php';
add_shortcode('orabooks_inventory_dashboard', ['OraBooks_Inventory_Frontend_Dashboard', 'render']);
require_once ORABOOKS_INV_PLUGIN_PATH . 'admin/create-inv-portal-pages.php';
// ======================================================
// STOCK ADJUSTMENT AJAX HANDLERS
// ======================================================

// Search items for autocomplete
// function orabooks_handle_search_items() {
    // check_ajax_referer('search_stock_items', 'security');
    // global $wpdb;
    
    // $search = sanitize_text_field($_POST['search']);
    // $warehouse_id = intval($_POST['warehouse_id']);
    
    // $items = $wpdb->get_results($wpdb->prepare("
        // SELECT i.*, 
               // COALESCE(wi.available_qty, 0) as stock
        // FROM {$wpdb->prefix}orabooks_db_items i
        // LEFT JOIN {$wpdb->prefix}orabooks_db_warehouseitems wi 
            // ON i.id = wi.item_id
        // WHERE (i.item_name LIKE %s OR i.item_code LIKE %s)
            // AND i.status = 1
        // LIMIT 10
    // ", '%' . $wpdb->esc_like($search) . '%', '%' . $wpdb->esc_like($search) . '%'));

    // wp_send_json_success($items);
// }

