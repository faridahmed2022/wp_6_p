<?php
namespace WPFD\Core;

/**
 * Admin Redirect Handler
 * Blocks wp-admin access for subsite users and redirects to frontend dashboard
 */
class AdminRedirect {
    
    public function register() {
        // Redirect users away from wp-admin
        add_action('admin_init', [$this, 'redirect_from_admin']);
        
        // Block admin bar for non-super-admins
        add_action('after_setup_theme', [$this, 'remove_admin_bar']);
    }
    
    /**
     * Redirect non-super-admin users from wp-admin to frontend dashboard
     */
    public function redirect_from_admin() {
        // Skip if not multisite
        if (!is_multisite()) {
            return;
        }
        
        // Allow super admins full access
        if (is_super_admin()) {
            return;
        }
        
        // Allow AJAX requests
        if (defined('DOING_AJAX') && DOING_AJAX) {
            return;
        }
        
        // Allow cron jobs
        if (defined('DOING_CRON') && DOING_CRON) {
            return;
        }
        
        // Allow REST API requests
        if (defined('REST_REQUEST') && REST_REQUEST) {
            return;
        }
        
        // Get current user
        $current_user = wp_get_current_user();
        
        // If not logged in, let WordPress handle it
        if (!$current_user->ID) {
            return;
        }
        
        // Allow access to admin-ajax.php and admin-post.php
        $script = basename($_SERVER['SCRIPT_FILENAME']);
        if (in_array($script, ['admin-ajax.php', 'admin-post.php'])) {
            return;
        }
        
        // Allow profile.php (so users can update their profile if needed)
        global $pagenow;
        if ($pagenow === 'profile.php') {
            return;
        }
        
        // Redirect to frontend dashboard
        $site_url = get_site_url();
        $dashboard_url = trailingslashit($site_url) . 'dashboard';
        
        wp_safe_redirect($dashboard_url);
        exit;
    }
    
    /**
     * Remove admin bar for non-super-admin users
     */
    public function remove_admin_bar() {
        if (!is_multisite()) {
            return;
        }
        
        // Keep admin bar for super admins
        if (is_super_admin()) {
            return;
        }
        
        // Remove admin bar for all other users
        show_admin_bar(false);
    }
}
