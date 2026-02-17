<?php
/**
 * Frontend-Accounting Payment Types handlers (copied / adapted from Orabooks Accounts)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class OBN_PaymentTypes {

    public function __construct() {
        add_action('wp_ajax_obn_insert_payment_type', array( $this, 'insert_payment_type' ) );
        add_action('wp_ajax_nopriv_obn_insert_payment_type', array( $this, 'insert_payment_type' ) );

        add_action('wp_ajax_obn_update_payment_type', array( $this, 'update_payment_type' ) );
        add_action('wp_ajax_nopriv_obn_update_payment_type', array( $this, 'update_payment_type' ) );

        add_action('wp_ajax_obn_delete_payment_type', array( $this, 'delete_payment_type' ) );
        add_action('wp_ajax_nopriv_obn_delete_payment_type', array( $this, 'delete_payment_type' ) );
        
        add_action('wp_ajax_obn_toggle_payment_status', array( $this, 'toggle_status' ) );
        add_action('wp_ajax_nopriv_obn_toggle_payment_status', array( $this, 'toggle_status' ) );
    }

    public static function insert_payment_type() {
        check_ajax_referer('obn_auth_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_paymenttypes';

        $payment_type = sanitize_text_field( $_POST['payment_type'] ?? '' );

        if ( empty( $payment_type ) ) {
            wp_send_json_error('Payment type is required.');
        }

        $exists = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE payment_type = %s", $payment_type ) );
        if ( $exists > 0 ) {
            wp_send_json_error('Payment type already exists.');
        }

        $inserted = $wpdb->insert( $table, array(
            'payment_type' => $payment_type,
            'status' => 1
        ) );

        if ( $inserted ) {
            wp_send_json_success( array( 'message' => 'Payment type added successfully.' ) );
        } else {
            wp_send_json_error('Database insert failed.');
        }
    }

    public static function update_payment_type() {
        check_ajax_referer('obn_auth_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_paymenttypes';

        $id = intval( $_POST['id'] ?? 0 );
        $payment_type = sanitize_text_field( $_POST['payment_type'] ?? '' );

        if ( ! $id || empty( $payment_type ) ) {
            wp_send_json_error('All fields are required.');
        }

        $updated = $wpdb->update( $table, array( 'payment_type' => $payment_type ), array( 'id' => $id ) );

        if ( $updated !== false ) {
            wp_send_json_success( array( 'message' => 'Payment type updated successfully.' ) );
        } else {
            wp_send_json_error('Failed to update payment type.');
        }
    }

    public static function delete_payment_type() {
        check_ajax_referer('obn_auth_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }

        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_paymenttypes';
        $id = intval( $_POST['id'] ?? 0 );

        if ( $id <= 0 ) {
            wp_send_json_error('Invalid payment type ID.');
        }

        $deleted = $wpdb->delete( $table, array( 'id' => $id ) );
        if ( $deleted ) {
            wp_send_json_success( array( 'message' => 'Payment type deleted successfully.' ) );
        } else {
            wp_send_json_error('Failed to delete payment type.');
        }
    }

    public static function toggle_status() {
        check_ajax_referer('obn_auth_nonce', 'security');

        $auth = new OBN_Auth();
        if ( ! is_user_logged_in() || ! $auth->can_access_accounting() ) {
            wp_send_json_error('Access denied.');
        }
        global $wpdb;
        $table = sanitize_text_field( $_POST['table'] ?? '' );
        $id = intval( $_POST['id'] ?? 0 );
        $status = intval( $_POST['status'] ?? 0 );

        // ensure table is expected
        $expected_table = $wpdb->prefix . 'orabooks_db_paymenttypes';
        if ( $table !== $expected_table ) {
            $table = $expected_table;
        }

        if ( $id <= 0 ) {
            wp_send_json_error('Invalid ID.');
        }

        $new_status = $status == 1 ? 0 : 1;
        $updated = $wpdb->update( $table, array( 'status' => $new_status ), array( 'id' => $id ) );

        if ( $updated !== false ) {
            wp_send_json_success( array( 'new_status' => $new_status ) );
        } else {
            wp_send_json_error('Failed to toggle status.');
        }
    }

}

// instantiate to register actions
new OBN_PaymentTypes();
