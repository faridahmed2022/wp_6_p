<?php
/**
 * Expense AJAX Handler Class
 * 
 * Manages CRUD operations for expenses in Frontend-Accounting plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

class OBN_Expenses {

    public static function init() {
        add_action('wp_ajax_obn_insert_expense', [self::class, 'insert_expense']);
        add_action('wp_ajax_nopriv_obn_insert_expense', [self::class, 'insert_expense']);

        add_action('wp_ajax_obn_update_expense', [self::class, 'update_expense']);
        add_action('wp_ajax_nopriv_obn_update_expense', [self::class, 'update_expense']);

        add_action('wp_ajax_obn_delete_expense', [self::class, 'delete_expense']);
        add_action('wp_ajax_nopriv_obn_delete_expense', [self::class, 'delete_expense']);

        add_action('wp_ajax_obn_toggle_expense_status', [self::class, 'toggle_expense_status']);
        add_action('wp_ajax_nopriv_obn_toggle_expense_status', [self::class, 'toggle_expense_status']);

        add_action('wp_ajax_obn_get_expense', [self::class, 'get_expense']);
        add_action('wp_ajax_nopriv_obn_get_expense', [self::class, 'get_expense']);
    }

    public static function insert_expense() {
        check_ajax_referer('obn_expense_action_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;

        $expense_date = sanitize_text_field($_POST['expense_date'] ?? current_time('Y-m-d'));
        $category_id = intval($_POST['category_id'] ?? 0);
        $expense_for = sanitize_text_field($_POST['expense_for'] ?? '');
        $payment_type = sanitize_text_field($_POST['payment_type'] ?? '');
        $account_id = intval($_POST['account_id'] ?? 0);
        $expense_amt = floatval($_POST['expense_amt'] ?? 0);
        $reference_no = sanitize_text_field($_POST['reference_no'] ?? '');
        $note = sanitize_textarea_field($_POST['note'] ?? '');

        if (!$expense_date || !$category_id || !$expense_for || !$payment_type || !$account_id || $expense_amt <= 0) {
            wp_send_json_error('All required fields must be filled');
        }

        $expense_table = $wpdb->prefix . 'orabooks_db_expense';
        $insert_data = [
            'expense_date' => $expense_date,
            'category_id' => $category_id,
            'reference_no' => $reference_no,
            'expense_for' => $expense_for,
            'expense_amt' => $expense_amt,
            'payment_type' => $payment_type,
            'account_id' => $account_id,
            'note' => $note,
            'created_by' => get_current_user_id(),
            'status' => 1,
        ];

        $inserted = $wpdb->insert($expense_table, $insert_data);

        if (!$inserted) {
            wp_send_json_error('Failed to insert expense: ' . $wpdb->last_error);
        }

        wp_send_json_success(['message' => 'Expense saved successfully']);
    }

    public static function update_expense() {
        check_ajax_referer('obn_expense_action_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;

        $expense_id = intval($_POST['id'] ?? 0);
        if (!$expense_id) wp_send_json_error('Invalid expense ID');

        $expense_date = sanitize_text_field($_POST['expense_date'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);
        $expense_for = sanitize_text_field($_POST['expense_for'] ?? '');
        $payment_type = sanitize_text_field($_POST['payment_type'] ?? '');
        $account_id = intval($_POST['account_id'] ?? 0);
        $expense_amt = floatval($_POST['expense_amt'] ?? 0);
        $reference_no = sanitize_text_field($_POST['reference_no'] ?? '');
        $note = sanitize_textarea_field($_POST['note'] ?? '');

        if (!$expense_date || !$category_id || !$expense_for || !$payment_type || !$account_id || $expense_amt <= 0) {
            wp_send_json_error('All required fields must be filled');
        }

        $expense_table = $wpdb->prefix . 'orabooks_db_expense';
        $update_data = [
            'expense_date' => $expense_date,
            'category_id' => $category_id,
            'reference_no' => $reference_no,
            'expense_for' => $expense_for,
            'expense_amt' => $expense_amt,
            'payment_type' => $payment_type,
            'account_id' => $account_id,
            'note' => $note,
        ];

        $updated = $wpdb->update($expense_table, $update_data, ['id' => $expense_id]);

        if ($updated === false) {
            wp_send_json_error('Failed to update expense: ' . $wpdb->last_error);
        }

        wp_send_json_success(['message' => 'Expense updated successfully']);
    }

    public static function delete_expense() {
        check_ajax_referer('obn_expense_action_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;

        $expense_id = intval($_POST['id'] ?? 0);
        if (!$expense_id) wp_send_json_error('Invalid expense ID');

        $expense_table = $wpdb->prefix . 'orabooks_db_expense';
        $deleted = $wpdb->delete($expense_table, ['id' => $expense_id]);

        if ($deleted === false) {
            wp_send_json_error('Failed to delete expense: ' . $wpdb->last_error);
        }

        wp_send_json_success('Expense deleted successfully');
    }

    public static function toggle_expense_status() {
        check_ajax_referer('obn_expense_action_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;

        $expense_id = intval($_POST['id'] ?? 0);
        $status = intval($_POST['status'] ?? 0);

        if (!$expense_id) wp_send_json_error('Invalid expense ID');

        $expense_table = $wpdb->prefix . 'orabooks_db_expense';
        $updated = $wpdb->update($expense_table, ['status' => $status], ['id' => $expense_id]);

        if ($updated === false) {
            wp_send_json_error('Failed to update status: ' . $wpdb->last_error);
        }

        wp_send_json_success('Status updated successfully');
    }

    public static function get_expense() {
        check_ajax_referer('obn_expense_action_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;

        $expense_id = intval($_POST['id'] ?? 0);
        if (!$expense_id) wp_send_json_error('Invalid expense ID');

        $expense_table = $wpdb->prefix . 'orabooks_db_expense';
        $expense = $wpdb->get_row($wpdb->prepare("SELECT * FROM $expense_table WHERE id = %d", $expense_id));

        if (!$expense) {
            wp_send_json_error('Expense not found');
        }

        wp_send_json_success($expense);
    }
}

OBN_Expenses::init();
