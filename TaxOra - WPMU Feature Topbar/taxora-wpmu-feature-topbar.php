<?php
/**
 * Plugin Name: TaxOra - WPMU Feature Topbar
 * Plugin URI: https://www.enest.com.bd/plugins/wpmu-taxora-feature-topbar
 * Description: Clean and simple feature navigation topbar with language toggle for TaxOra membership system.
 * Version: 1.0.0
 * Author: TaxOra Development Team
 * Author URI: https://www.taxora.com
 * License: GPL2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: taxora-feature-topbar
 *
 * Minimum PHP: 8.0.30
 * Minimum WP: 6.8
 * @author 		TaxOra Development Team
 * @package		TaxOra Feature Topbar
 *
 * @copyright 	Copyright (c) 2025, TaxOra LLC USA
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define constants
define('TAXORA_TOPBAR_VERSION', '1.0.0');
define('TAXORA_TOPBAR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TAXORA_TOPBAR_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Check for TaxOra Membership Plugin dependency
 */
/*
function taxora_topbar_check_dependency() {
    // Check for common OraBooks functions/classes
    if (function_exists('orabooks_register_addon') || 
        function_exists('orabooks_is_feature_enabled') ||
        function_exists('orabooks_get_available_features') ||
        class_exists('OraBooks') || 
        defined('ORABOOKS_VERSION')) {
        return true;
    }

    // Fallback check for active plugins list
    if (!function_exists('is_plugin_active')) {
        include_once(ABSPATH . 'wp-admin/includes/plugin.php');
    }

    $active_plugins = (array) get_option('active_plugins', array());
    if (is_multisite()) {
        $network_active = (array) get_site_option('active_sitewide_plugins', array());
        $active_plugins = array_merge($active_plugins, array_keys($network_active));
    }

    foreach ($active_plugins as $plugin_path) {
        if (stripos($plugin_path, 'taxora') !== false && stripos($plugin_path, 'membership') !== false) {
            return true;
        }
        if (stripos($plugin_path, 'taxora-membership') !== false) {
            return true;
        }
    }

    return false;
}

function taxora_topbar_dependency_notice() {
    echo '<div class="notice notice-error is-dismissible"><p>' . 
         esc_html__('TaxOra - WPMU Feature Topbar requires the TaxOra - WPMU Membership Subscription Panel to be installed and activated.', 'taxora-feature-topbar') . 
         '</p></div>';
}
*/
/**
 * Enforce dependency: Deactivate if membership plugin is missing
 */
/*
function taxora_topbar_enforce_dependency() {
    if (!is_admin() || !current_user_can('activate_plugins')) {
        return;
    }

    if (!taxora_topbar_check_dependency()) {
        $plugin_file = plugin_basename(__FILE__);
        if (is_plugin_active($plugin_file)) {
            deactivate_plugins($plugin_file);
            add_action('admin_notices', 'taxora_topbar_dependency_notice');
            add_action('network_admin_notices', 'taxora_topbar_dependency_notice');
            if (isset($_GET['activate'])) {
                unset($_GET['activate']);
            }
        }
    }
}
add_action('admin_init', 'taxora_topbar_enforce_dependency');
*/

/**
 * Plugin activation hook with dependency check
 */
register_activation_hook(__FILE__, 'taxora_topbar_activate');

function taxora_topbar_activate() {
    // if (!taxora_topbar_check_dependency()) {
    //     deactivate_plugins(plugin_basename(__FILE__));
    //     return;
    // }
    
    // Flush rewrite rules for profile and settings pages
    flush_rewrite_rules();
}

/**
 * Plugin deactivation hook
 */
register_deactivation_hook(__FILE__, 'taxora_topbar_deactivate');

function taxora_topbar_deactivate() {
    flush_rewrite_rules();
}

// Include main topbar class
require_once TAXORA_TOPBAR_PLUGIN_DIR . 'includes/class-taxora-topbar.php';
require_once TAXORA_TOPBAR_PLUGIN_DIR . 'includes/class-user-pages.php';

// Initialize the topbar
add_action('plugins_loaded', function() {
    // Initialize topbar (dependency checks removed to ensure calendar integration)
    if (class_exists('Taxora_Feature_Topbar')) {
        new Taxora_Feature_Topbar();
    }
});

// Add settings link to plugins page
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function($links) {
    $settings_link = '<a href="' . esc_url(admin_url('options-general.php?page=taxora-topbar-settings')) . '">' . esc_html__('Settings', 'taxora-feature-topbar') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
});

// Add admin settings page
add_action('admin_menu', function() {
    add_options_page(
        'TaxOra Topbar Settings',
        'Topbar',
        'manage_options',
        'taxora-topbar-settings',
        'taxora_topbar_settings_page'
    );
});

function taxora_topbar_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Handle form submission
    if (isset($_POST['submit'])) {
        check_admin_referer('taxora_topbar_settings');
        
        update_option('taxora_topbar_enabled', isset($_POST['enabled']) ? '1' : '0');
        update_option('taxora_topbar_show_features', isset($_POST['show_features']) ? '1' : '0');
        update_option('taxora_topbar_show_quick_actions', isset($_POST['show_quick_actions']) ? '1' : '0');
        update_option('taxora_topbar_show_calendar', isset($_POST['show_calendar']) ? '1' : '0');
        update_option('taxora_topbar_show_language_switcher', isset($_POST['show_language_switcher']) ? '1' : '0');
        
        echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
    }
    
    $enabled = get_option('taxora_topbar_enabled', '1');
    $show_features = get_option('taxora_topbar_show_features', '1');
    $show_quick_actions = get_option('taxora_topbar_show_quick_actions', '1');
    $show_calendar = get_option('taxora_topbar_show_calendar', '1');
    $show_language_switcher = get_option('taxora_topbar_show_language_switcher', '1');
    ?>
    <div class="wrap">
        <h1>TaxOra Feature Topbar Settings</h1>
        
        <form method="post" action="">
            <?php wp_nonce_field('taxora_topbar_settings'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="enabled">Enable Topbar</label>
                    </th>
                    <td>
                        <input type="checkbox" name="enabled" id="enabled" value="1" <?php checked($enabled, '1'); ?> />
                        <label for="enabled">Enable feature topbar on frontend</label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="show_calendar">Show Calendar</label>
                    </th>
                    <td>
                        <input type="checkbox" name="show_calendar" id="show_calendar" value="1" <?php checked($show_calendar, '1'); ?> />
                        <label for="show_calendar">Show calendar in topbar</label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="show_language_switcher">Show Language Switcher</label>
                    </th>
                    <td>
                        <input type="checkbox" name="show_language_switcher" id="show_language_switcher" value="1" <?php checked($show_language_switcher, '1'); ?> />
                        <label for="show_language_switcher">Show OraBooks language switcher in topbar</label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="show_features">Show Features Menu</label>
                    </th>
                    <td>
                        <input type="checkbox" name="show_features" id="show_features" value="1" <?php checked($show_features, '1'); ?> />
                        <label for="show_features">Show features dropdown menu</label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="show_quick_actions">Show Quick Access</label>
                    </th>
                    <td>
                        <input type="checkbox" name="show_quick_actions" id="show_quick_actions" value="1" <?php checked($show_quick_actions, '1'); ?> />
                        <label for="show_quick_actions">Show quick access menu</label>
                    </td>
                </tr>
            </table>
            
            <?php submit_button(); ?>
        </form>
        
        <h2>Usage</h2>
        <p>The topbar automatically appears on feature pages (accounting, inventory, etc.) and provides:</p>
        <ul>
            <li>Quick navigation back to home</li>
            <li>Access to all available features</li>
            <li>Quick access (dashboard, profile, settings)</li>
            <li>Calendar integration</li>
            <li>OraBooks Language Switcher integration</li>
        </ul>
    </div>
    <?php
}
