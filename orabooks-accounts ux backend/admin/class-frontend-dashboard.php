<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Frontend_Dashboard {

    public static function render() {
        if (!is_user_logged_in()) {
            wp_redirect(wp_login_url(home_url('/accounting')));
            exit;
        }

        ob_start();
        include ORABOOKS_ACC_PLUGIN_PATH . 'admin/templates/frontend-dashboard.php';
        return ob_get_clean();
    }
}
