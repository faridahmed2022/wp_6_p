<?php
/**
 * Inventory Frontend Test Page
 * Place this file in your plugin root and access it via:
 * http://yoursite.com/wp-content/plugins/orabooks-inventory/test-frontend.php
 */

// Load WordPress
require_once('../../../wp-load.php');

// Force login check
if (!is_user_logged_in()) {
    echo '<h1>❌ You are NOT logged in</h1>';
    echo '<p><a href="' . wp_login_url(get_permalink()) . '">Click here to login</a></p>';
    exit;
}

echo '<h1>✅ Inventory Frontend Diagnostic Test</h1>';
echo '<hr>';

// Test 1: Check if class exists
echo '<h2>Test 1: Class Existence</h2>';
if (class_exists('Inventory_Frontend_Dashboard')) {
    echo '✅ <strong>Inventory_Frontend_Dashboard</strong> class EXISTS<br>';
} else {
    echo '❌ <strong>Inventory_Frontend_Dashboard</strong> class NOT FOUND<br>';
}

// Test 2: Check if shortcode is registered
echo '<h2>Test 2: Shortcode Registration</h2>';
global $shortcode_tags;
if (isset($shortcode_tags['orabooks_inventory_dashboard'])) {
    echo '✅ Shortcode <strong>[orabooks_inventory_dashboard]</strong> is REGISTERED<br>';
} else {
    echo '❌ Shortcode <strong>[orabooks_inventory_dashboard]</strong> is NOT REGISTERED<br>';
}

// Test 3: Check if files exist
echo '<h2>Test 3: Required Files</h2>';
$files = [
    'admin/inventory-frontend-dashboard.php',
    'include/inventory-shortcodes.php',
    'admin/create-inventory-pages.php',
];

foreach ($files as $file) {
    $path = ORABOOKS_INV_PLUGIN_PATH . $file;
    if (file_exists($path)) {
        echo '✅ <strong>' . $file . '</strong> EXISTS<br>';
    } else {
        echo '❌ <strong>' . $file . '</strong> NOT FOUND<br>';
    }
}

// Test 4: Check if page exists
echo '<h2>Test 4: Inventory Page</h2>';
$page = get_page_by_path('inventory');
if ($page) {
    echo '✅ Inventory page EXISTS (ID: ' . $page->ID . ')<br>';
    echo 'URL: <a href="' . get_permalink($page->ID) . '" target="_blank">' . get_permalink($page->ID) . '</a><br>';
    echo 'Content: <code>' . esc_html($page->post_content) . '</code><br>';
} else {
    echo '❌ Inventory page NOT FOUND<br>';
    echo '<p><strong>Solution:</strong> Deactivate and reactivate the plugin to create the page.</p>';
}

// Test 5: Try to render the dashboard
echo '<h2>Test 5: Dashboard Rendering</h2>';
if (class_exists('Inventory_Frontend_Dashboard')) {
    echo '<p>Attempting to render dashboard...</p>';
    echo '<div style="border: 2px solid #ccc; padding: 20px; margin: 20px 0;">';
    try {
        echo Inventory_Frontend_Dashboard::render();
        echo '<p style="color: green;">✅ Dashboard rendered successfully!</p>';
    } catch (Exception $e) {
        echo '<p style="color: red;">❌ Error: ' . $e->getMessage() . '</p>';
    }
    echo '</div>';
} else {
    echo '❌ Cannot render - class not found<br>';
}

// Test 6: Database check
echo '<h2>Test 6: Database Statistics</h2>';
global $wpdb;
$tables = [
    'orabooks_db_items' => 'Items',
    'orabooks_db_customers' => 'Customers',
    'orabooks_db_suppliers' => 'Suppliers',
    'orabooks_db_warehouses' => 'Warehouses',
];

foreach ($tables as $table => $label) {
    $count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}{$table}");
    if ($count !== null) {
        echo '✅ <strong>' . $label . ':</strong> ' . $count . ' records<br>';
    } else {
        echo '❌ <strong>' . $label . ':</strong> Table not found or error<br>';
    }
}

// Test 7: Plugin constants
echo '<h2>Test 7: Plugin Constants</h2>';
echo '✅ ORABOOKS_INV_PLUGIN_PATH: <code>' . ORABOOKS_INV_PLUGIN_PATH . '</code><br>';
echo '✅ ORABOOKS_INV_PLUGIN_URL: <code>' . ORABOOKS_INV_PLUGIN_URL . '</code><br>';

// Test 8: WordPress info
echo '<h2>Test 8: WordPress Environment</h2>';
echo '✅ WordPress Version: <strong>' . get_bloginfo('version') . '</strong><br>';
echo '✅ PHP Version: <strong>' . PHP_VERSION . '</strong><br>';
echo '✅ Active Theme: <strong>' . wp_get_theme()->get('Name') . '</strong><br>';
echo '✅ Site URL: <strong>' . get_site_url() . '</strong><br>';

echo '<hr>';
echo '<h2>Summary</h2>';
echo '<p>If all tests show ✅, the frontend menu should work at: <a href="' . site_url('/inventory/') . '" target="_blank">' . site_url('/inventory/') . '</a></p>';
echo '<p>If you see ❌, check the TROUBLESHOOTING.md file for solutions.</p>';
