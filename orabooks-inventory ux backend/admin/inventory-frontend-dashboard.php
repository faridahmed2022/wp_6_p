<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Inventory_Frontend_Dashboard {

    public static function render() {
        if (!is_user_logged_in()) {
            wp_redirect(wp_login_url(home_url('/inventory')));
            exit;
        }

        ob_start();
        include ORABOOKS_INV_PLUGIN_PATH . 'admin/inv-template/inventory-frontend-dashboard-fixed.php';
        return ob_get_clean();
    }
}
