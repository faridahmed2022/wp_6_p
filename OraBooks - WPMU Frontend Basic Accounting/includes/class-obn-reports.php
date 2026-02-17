<?php
/**
 * Frontend-Accounting Reports handlers
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class OBN_Reports {

    public function __construct() {
        add_action('wp_ajax_obn_filter_cash_transactions', array($this, 'filter_cash_transactions'));
        add_action('wp_ajax_nopriv_obn_filter_cash_transactions', array($this, 'filter_cash_transactions'));

        add_action('wp_ajax_obn_delete_cash_transaction', array($this, 'delete_cash_transaction'));
        add_action('wp_ajax_nopriv_obn_delete_cash_transaction', array($this, 'delete_cash_transaction'));
    }

    public function filter_cash_transactions() {
        check_ajax_referer('obn_auth_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        ob_start();
        include OBN_ACCOUNTING_PLUGIN_DIR . 'includes/reports/cash-transactions.php';
        $content = ob_get_clean();

        wp_send_json_success($content);
    }

    public function delete_cash_transaction() {
        check_ajax_referer('obn_auth_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;
        $id = intval($_POST['id'] ?? 0);
        $type = sanitize_text_field($_POST['type'] ?? '');

        if ($id <= 0 || !in_array($type, ['Sales', 'Purchase'])) {
            wp_send_json_error('Invalid parameters.');
        }

        $table = ($type === 'Sales') ? $wpdb->prefix . 'orabooks_db_salespayments' : $wpdb->prefix . 'orabooks_db_purchasepayments';

        $deleted = $wpdb->delete($table, ['id' => $id], ['%d']);

        if ($deleted) {
            wp_send_json_success('Transaction deleted successfully.');
        } else {
            wp_send_json_error('Failed to delete transaction.');
        }
    }
}

new OBN_Reports();
