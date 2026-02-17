<?php
/**
 * OraBooks Inventory - Frontend Page Creator
 * This file creates all frontend pages for the inventory system
 */

if (!defined('ABSPATH')) exit;

function orabooks_create_inventory_frontend_pages() {
    // Create main Inventory page
    $page_title = 'Inventory';
    $page_slug  = 'inventory';
    $page_check = get_page_by_path($page_slug);
    
    $main_page_id = null;
    
    // Only create main page if it doesn't already exist
    if (!$page_check) {
        $main_page_id = wp_insert_post([
            'post_title'     => $page_title,
            'post_name'      => $page_slug,
            'post_content'   => '[orabooks_inventory_dashboard]',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_author'    => get_current_user_id(),
        ]);
    } else {
        $main_page_id = $page_check->ID;
    }
    
    // Define all inventory pages with their hierarchy
    $inventory_pages = [
        // Settings Section
        [
            'title' => 'Store Profile',
            'slug' => 'inventory/store-profile',
            'shortcode' => '[orabooks_inv_store_profile]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Warehouse',
            'slug' => 'inventory/warehouse',
            'shortcode' => '[orabooks_inv_warehouse_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'DB Backup',
            'slug' => 'inventory/db-backup',
            'shortcode' => '[orabooks_inv_db_backup]',
            'parent' => $main_page_id
        ],
        
        // Items Section
        [
            'title' => 'Items',
            'slug' => 'inventory/items',
            'shortcode' => '[orabooks_inv_items_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Add Item',
            'slug' => 'inventory/items/add-item',
            'shortcode' => '[orabooks_inv_add_item]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Add Service',
            'slug' => 'inventory/items/add-service',
            'shortcode' => '[orabooks_inv_add_service]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Categories',
            'slug' => 'inventory/items/categories',
            'shortcode' => '[orabooks_inv_categories_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Brands',
            'slug' => 'inventory/items/brands',
            'shortcode' => '[orabooks_inv_brands_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Units',
            'slug' => 'inventory/items/units',
            'shortcode' => '[orabooks_inv_units_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Variants',
            'slug' => 'inventory/items/variants',
            'shortcode' => '[orabooks_inv_variants_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Print Label',
            'slug' => 'inventory/items/print-label',
            'shortcode' => '[orabooks_inv_print_label]',
            'parent' => $main_page_id
        ],
        
        // Contact Section
        [
            'title' => 'Customers',
            'slug' => 'inventory/customers',
            'shortcode' => '[orabooks_inv_customers_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Add Customer',
            'slug' => 'inventory/customers/add',
            'shortcode' => '[orabooks_inv_add_customer]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Suppliers',
            'slug' => 'inventory/suppliers',
            'shortcode' => '[orabooks_inv_suppliers_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Add Supplier',
            'slug' => 'inventory/suppliers/add',
            'shortcode' => '[orabooks_inv_add_supplier]',
            'parent' => $main_page_id
        ],
        
        // Sales Section
        [
            'title' => 'Add Sale',
            'slug' => 'inventory/sales/add-sale',
            'shortcode' => '[orabooks_inv_add_sale]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'POS Sale',
            'slug' => 'inventory/sales/pos-sale',
            'shortcode' => '[orabooks_inv_pos_sale]',
            'parent' => $main_page_id
        ],
        
        // Purchase Section
        [
            'title' => 'Add Purchase',
            'slug' => 'inventory/purchase/add-purchase',
            'shortcode' => '[orabooks_inv_add_purchase]',
            'parent' => $main_page_id
        ],
        
        // Stock Section
        [
            'title' => 'Adjustment List',
            'slug' => 'inventory/stock/adjustment-list',
            'shortcode' => '[orabooks_inv_adjustment_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Add Adjustment',
            'slug' => 'inventory/stock/add-adjustment',
            'shortcode' => '[orabooks_inv_add_adjustment]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Transfer List',
            'slug' => 'inventory/stock/transfer-list',
            'shortcode' => '[orabooks_inv_transfer_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Add Transfer',
            'slug' => 'inventory/stock/add-transfer',
            'shortcode' => '[orabooks_inv_add_transfer]',
            'parent' => $main_page_id
        ],
        
        // Reports Section
        [
            'title' => 'Sales Report',
            'slug' => 'inventory/reports/sales-report',
            'shortcode' => '[orabooks_inv_sales_report]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Purchase Report',
            'slug' => 'inventory/reports/purchase-report',
            'shortcode' => '[orabooks_inv_purchase_report]',
            'parent' => $main_page_id
        ],
        
        // Users Section
        [
            'title' => 'Users',
            'slug' => 'inventory/users',
            'shortcode' => '[orabooks_inv_users_list]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Add User',
            'slug' => 'inventory/users/add',
            'shortcode' => '[orabooks_inv_add_user]',
            'parent' => $main_page_id
        ],
        [
            'title' => 'Roles List',
            'slug' => 'inventory/users/roles',
            'shortcode' => '[orabooks_inv_roles_list]',
            'parent' => $main_page_id
        ],
    ];
    
    // Create all inventory pages
    foreach ($inventory_pages as $page) {
        $existing_page = get_page_by_path($page['slug']);
        
        if (!$existing_page) {
            wp_insert_post([
                'post_title'     => $page['title'],
                'post_name'      => basename($page['slug']),
                'post_content'   => $page['shortcode'],
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'post_author'    => get_current_user_id(),
                'post_parent'    => $page['parent']
            ]);
        }
    }
}

// Register activation hook
register_activation_hook(ORABOOKS_INV_PLUGIN_PATH . 'inventory-dashboard.php', 'orabooks_create_inventory_frontend_pages');
