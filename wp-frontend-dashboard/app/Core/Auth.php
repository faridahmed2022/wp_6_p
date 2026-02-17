<?php

namespace WPFD\Core;

class Auth {
    public function register() {
        // Block backend access
        add_action('admin_init', [$this, 'blockAdminAccess']);
        
        // Hide admin bar for non-admins
        add_filter('show_admin_bar', [$this, 'hideAdminBar']);
    }

    /**
     * Redirect non-administrator users to the frontend dashboard.
     */
    public function blockAdminAccess() {
        if (defined('DOING_AJAX') && DOING_AJAX) {
            return;
        }

        if (!current_user_can('manage_options')) {
            wp_safe_redirect(home_url('/dashboard'));
            exit;
        }
    }

    /**
     * Disable admin bar for non-administrator users.
     */
    public function hideAdminBar($show) {
        if (!current_user_can('manage_options')) {
            return false;
        }
        return $show;
    }
}
