<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Frontend_Inventory_Contacts {

    public static function init() {
        // Customers
        add_action( 'wp_ajax_frontend_save_customer', array( __CLASS__, 'handle_save_customer' ) );
        add_action( 'wp_ajax_nopriv_frontend_save_customer', array( __CLASS__, 'handle_save_customer' ) );
        add_action( 'wp_ajax_frontend_delete_customer', array( __CLASS__, 'handle_delete_customer' ) );
        add_action( 'wp_ajax_nopriv_frontend_delete_customer', array( __CLASS__, 'handle_delete_customer' ) );
        add_action( 'wp_ajax_frontend_update_customer_status', array( __CLASS__, 'handle_update_customer_status' ) );
        add_action( 'wp_ajax_nopriv_frontend_update_customer_status', array( __CLASS__, 'handle_update_customer_status' ) );

        // Customer Import
        add_action( 'wp_ajax_frontend_import_customers', array( __CLASS__, 'handle_import_customers' ) );
        add_action( 'wp_ajax_frontend_download_customer_template', array( __CLASS__, 'handle_download_customer_template' ) );

        // Suppliers
        add_action( 'wp_ajax_frontend_save_supplier', array( __CLASS__, 'handle_save_supplier' ) );
        add_action( 'wp_ajax_nopriv_frontend_save_supplier', array( __CLASS__, 'handle_save_supplier' ) );
        add_action( 'wp_ajax_frontend_delete_supplier', array( __CLASS__, 'handle_delete_supplier' ) );
        add_action( 'wp_ajax_nopriv_frontend_delete_supplier', array( __CLASS__, 'handle_delete_supplier' ) );
        add_action( 'wp_ajax_frontend_update_supplier_status', array( __CLASS__, 'handle_update_supplier_status' ) );
        add_action( 'wp_ajax_nopriv_frontend_update_supplier_status', array( __CLASS__, 'handle_update_supplier_status' ) );

        // Supplier Import
        add_action( 'wp_ajax_frontend_import_suppliers', array( __CLASS__, 'handle_import_suppliers' ) );
        add_action( 'wp_ajax_frontend_download_supplier_template', array( __CLASS__, 'handle_download_supplier_template' ) );
    }

    /* ========================= CUSTOMERS ========================= */

    public static function handle_save_customer() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );

        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_customers';

        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        $name = sanitize_text_field( $_POST['customer_name'] );

        if ( empty( $name ) ) {
            wp_send_json_error( array( 'message' => 'Customer Name is required' ) );
        }

        $store_id = isset($_POST['store_id']) ? intval($_POST['store_id']) : 1;
        $count_id = 0;
        $customer_code = '';

        // Prevent Duplicate: Check if customer_code already exists
        $req_customer_code = sanitize_text_field($_POST['customer_code'] ?? '');
        if ($id == 0 && !empty($req_customer_code)) {
            $existing_customer = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE customer_code = %s", $req_customer_code));
            if ($existing_customer) {
                wp_send_json_error( array( 'message' => 'Duplicate Entry: Customer code ' . $req_customer_code . ' already exists.' ) );
            }
        }

        if ( $id == 0 ) {
            // Atomic generation for new record
            $count_id = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(count_id) FROM $table WHERE store_id = %d", $store_id ) );
            $count_id = ( $count_id ) ? intval( $count_id ) + 1 : 1;
            
            // Get prefix from store
            $prefix = $wpdb->get_var( $wpdb->prepare( "SELECT customer_init FROM {$wpdb->prefix}orabooks_db_store WHERE id = %d", $store_id ) );
            if ( ! $prefix ) $prefix = 'CUS-';
            $customer_code = $prefix . str_pad( $count_id, 6, '0', STR_PAD_LEFT );
        }

        $data = array(
            'store_id'         => $store_id,
            'customer_name'    => $name,
            'mobile'           => sanitize_text_field( $_POST['mobile'] ),
            'phone'            => sanitize_text_field( $_POST['phone'] ),
            'email'            => sanitize_email( $_POST['email'] ),
            'gstin'            => sanitize_text_field( $_POST['gstin'] ),
            'tax_number'       => sanitize_text_field( $_POST['tax_number'] ),
            'credit_limit'     => floatval( $_POST['credit_limit'] ),
            'opening_balance'  => floatval( $_POST['opening_balance'] ),
            'country_id'       => sanitize_text_field( $_POST['country_id'] ),
            'state_id'         => sanitize_text_field( $_POST['state_id'] ),
            'city'             => sanitize_text_field( $_POST['city'] ),
            'postcode'         => sanitize_text_field( $_POST['postcode'] ),
            'address'          => sanitize_textarea_field( $_POST['address'] ),
            'location_link'    => esc_url_raw( $_POST['location_link'] ),
            
            // Shipping
            'ship_country_id'  => sanitize_text_field( $_POST['ship_country_id'] ),
            'ship_state_id'    => sanitize_text_field( $_POST['ship_state_id'] ),
            'ship_city'        => sanitize_text_field( $_POST['ship_city'] ),
            'ship_postcode'    => sanitize_text_field( $_POST['ship_postcode'] ),
            'ship_address'     => sanitize_textarea_field( $_POST['ship_address'] ),
            
            // Advanced
            'price_level_type' => sanitize_text_field( $_POST['price_level_type'] ),
            'price_level'      => floatval( $_POST['price_level'] ),

            // Defaults (might be overwritten by plugin-wide settings if integrated further)
            'created_date'    => current_time( 'Y-m-d' ),
            'created_time'    => current_time( 'mysql' ),
            'status'          => 1
        );

        if ( $id == 0 ) {
            $data['count_id'] = $count_id;
            $data['customer_code'] = $customer_code;
        }

        // Handle File Upload
        if ( ! empty( $_FILES['attachment_1']['name'] ) ) {
            require_once( ABSPATH . 'wp-admin/includes/file.php' );
            $upload = wp_handle_upload( $_FILES['attachment_1'], array( 'test_form' => false ) );
            if ( isset( $upload['url'] ) ) {
                $data['attachment_1'] = esc_url_raw( $upload['url'] );
            }
        }

        if ( $id > 0 ) {
            // Update
            unset($data['created_date']);
            unset($data['created_time']);
            unset($data['status']); // Don't reset status on edit
            
            $wpdb->update( $table, $data, array( 'id' => $id ) );
            wp_send_json_success( array( 'message' => 'Customer updated' ) );
        } else {
            // Add system info for new customer
            $data['system_ip'] = sanitize_text_field( getHostByName(getHostName()));
            $data['system_name'] = sanitize_text_field( gethostname() );
            $data['created_by'] = get_current_user_id();

            // Insert
            $inserted = $wpdb->insert( $table, $data );
            if ( $inserted ) {
                $new_customer_id = $wpdb->insert_id;
                wp_send_json_success( array( 
                    'message' => 'Customer added',
                    'customer_id' => $new_customer_id,
                    'customer_name' => $name
                ) );
            } else {
                wp_send_json_error( array( 'message' => 'Database error' ) );
            }
        }
    }

    public static function handle_delete_customer() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );
        global $wpdb;
        $wpdb->delete( $wpdb->prefix . 'orabooks_db_customers', array( 'id' => intval( $_POST['id'] ) ) );
        wp_send_json_success();
    }

    public static function handle_update_customer_status() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );
        global $wpdb;
        $wpdb->update( 
            $wpdb->prefix . 'orabooks_db_customers', 
            array( 'status' => intval( $_POST['status'] ) ), 
            array( 'id' => intval( $_POST['id'] ) ) 
        );
        wp_send_json_success();
    }

    /* ========================= CUSTOMER IMPORT ========================= */

    public static function handle_download_customer_template() {
        if ( ! orabooks_can_access_inventory() ) {
            wp_die( 'Access denied.' );
        }

        $headers = array(
            'Customer Name', 'Mobile', 'Email', 'Phone', 'GST Number', 'TAX Number', 
            'Previous Due', 'Credit Limit', 'Country Name', 'State Name', 'Postcode', 
            'Address', 'Location Link'
        );

        $sample_data = array(
            'John Doe', '1234567890', 'john@example.com', '0987654321', 'GST12345', 'TAX54321', 
            '500.00', '-1', 'Bangladesh', 'Dhaka', '1200', '123 Street, Dhaka', 'https://maps.google.com/...'
        );

        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=customer_import_template.csv' );

        $output = fopen( 'php://output', 'w' );
        fputcsv( $output, $headers );
        fputcsv( $output, $sample_data );
        fclose( $output );
        exit;
    }

    public static function handle_import_customers() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error( array( 'message' => 'Access denied.' ) );
        }

        if ( empty( $_FILES['customer_csv']['tmp_name'] ) ) {
            wp_send_json_error( array( 'message' => 'Please upload a CSV file.' ) );
        }

        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_customers';
        $store_table = $wpdb->prefix . 'orabooks_db_store';
        
        $store_id = 1; // Default
        $prefix = 'CUS-';
        $store = $wpdb->get_row("SELECT id, customer_init FROM $store_table LIMIT 1");
        if ($store) {
            $store_id = $store->id;
            if (!empty($store->customer_init)) $prefix = $store->customer_init;
        }

        $file = $_FILES['customer_csv']['tmp_name'];
        $handle = fopen( $file, 'r' );

        if ( $handle === false ) {
            wp_send_json_error( array( 'message' => 'Failed to open file.' ) );
        }

        // Read header row
        $headers = fgetcsv( $handle );
        
        $imported_count = 0;
        $error_count = 0;
        $errors = array();

        while ( ( $row = fgetcsv( $handle ) ) !== false ) {
            if ( count( $row ) < 1 ) continue;

            $name          = sanitize_text_field( $row[0] );
            $mobile        = sanitize_text_field( $row[1] );
            $email         = sanitize_email( $row[2] );
            $phone         = sanitize_text_field( $row[3] );
            $gstin         = sanitize_text_field( $row[4] );
            $tax_number    = sanitize_text_field( $row[5] );
            $previous_due  = floatval( $row[6] );
            $credit_limit  = floatval( $row[7] );
            $country       = sanitize_text_field( $row[8] );
            $state         = sanitize_text_field( $row[9] );
            $postcode      = sanitize_text_field( $row[10] );
            $address       = sanitize_textarea_field( $row[11] );
            $location_link = esc_url_raw( $row[12] );

            if ( empty( $name ) ) {
                $error_count++;
                $errors[] = "Row " . ($imported_count + $error_count + 1) . ": Customer Name is required.";
                continue;
            }

            // Generate Code
            $last_count = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(count_id) FROM $table WHERE store_id = %d", $store_id ) );
            $count_id = ( $last_count ) ? intval( $last_count ) + 1 : 1;
            $customer_code = $prefix . str_pad( $count_id, 6, '0', STR_PAD_LEFT );

            $data = array(
                'store_id'        => $store_id,
                'count_id'        => $count_id,
                'customer_code'   => $customer_code,
                'customer_name'   => $name,
                'mobile'          => $mobile,
                'email'           => $email,
                'phone'           => $phone,
                'gstin'           => $gstin,
                'tax_number'      => $tax_number,
                'opening_balance' => $previous_due,
                'credit_limit'    => $credit_limit,
                'country_id'      => $country,
                'state_id'        => $state,
                'postcode'        => $postcode,
                'address'         => $address,
                'location_link'   => $location_link,
                'created_date'    => current_time( 'Y-m-d' ),
                'created_time'    => current_time( 'mysql' ),
                'system_ip'       => sanitize_text_field( getHostByName(getHostName())),
                'system_name'     => sanitize_text_field( gethostname() ),
                'created_by'      => get_current_user_id(),
                'status'          => 1
            );

            $inserted = $wpdb->insert( $table, $data );
            if ( $inserted ) {
                $imported_count++;
            } else {
                $error_count++;
                $errors[] = "Row " . ($imported_count + $error_count) . ": Database error - " . $wpdb->last_error;
            }
        }

        fclose( $handle );

        wp_send_json_success( array( 
            'message' => "Import completed! $imported_count customers imported.",
            'imported' => $imported_count,
            'errors' => $errors
        ) );
    }

    /* ========================= SUPPLIERS ========================= */

    public static function handle_save_supplier() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );

        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_suppliers';

        $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;
        $name = sanitize_text_field( $_POST['supplier_name'] );

        if ( empty( $name ) ) {
            wp_send_json_error( array( 'message' => 'Supplier Name is required' ) );
        }

        $store_id = isset($_POST['store_id']) ? intval($_POST['store_id']) : 1;
        $count_id = 0;
        $supplier_code = '';

        // Prevent Duplicate: Check if supplier_code already exists
        $req_supplier_code = sanitize_text_field($_POST['supplier_code'] ?? '');
        if ($id == 0 && !empty($req_supplier_code)) {
            $existing_supplier = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE supplier_code = %s", $req_supplier_code));
            if ($existing_supplier) {
                wp_send_json_error( array( 'message' => 'Duplicate Entry: Supplier code ' . $req_supplier_code . ' already exists.' ) );
            }
        }

        if ( $id == 0 ) {
            // Atomic generation for new record
            $count_id = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(count_id) FROM $table WHERE store_id = %d", $store_id ) );
            $count_id = ( $count_id ) ? intval( $count_id ) + 1 : 1;
            
            // Get prefix from store
            $prefix = $wpdb->get_var( $wpdb->prepare( "SELECT supplier_init FROM {$wpdb->prefix}orabooks_db_store WHERE id = %d", $store_id ) );
            if ( ! $prefix ) $prefix = 'SUP-';
            $supplier_code = $prefix . str_pad( $count_id, 6, '0', STR_PAD_LEFT );
        }

        $data = array(
            'store_id'        => $store_id,
            'supplier_name'   => $name,
            'mobile'          => sanitize_text_field( $_POST['mobile'] ),
            'email'           => sanitize_email( $_POST['email'] ),
            'gstin'           => sanitize_text_field( $_POST['gst_number'] ),
            'tax_number'      => sanitize_text_field( $_POST['tax_number'] ),
            'opening_balance' => floatval( $_POST['opening_balance'] ),
            'country_id'      => sanitize_text_field( $_POST['country'] ),
            'state_id'        => sanitize_text_field( $_POST['state'] ),
            'city'            => sanitize_text_field( $_POST['city'] ),
            'postcode'        => sanitize_text_field( $_POST['postcode'] ),
            'address'         => sanitize_textarea_field( $_POST['address'] ),
            // Defaults
            'system_ip'       => sanitize_text_field( getHostByName(getHostName())),
            'system_name'     => sanitize_text_field( gethostname() ),
            'created_date'    => current_time( 'Y-m-d' ),
            'created_time'    => current_time( 'mysql' ),
            'created_by'      => get_current_user_id(),
            'status'          => 1
        );

        if ( $id == 0 ) {
            $data['count_id'] = $count_id;
            $data['supplier_code'] = $supplier_code;
        }

        if ( $id > 0 ) {
            // Update
            unset($data['created_date']);
            unset($data['created_time']);
            unset($data['status']);
            
            $wpdb->update( $table, $data, array( 'id' => $id ) );
            wp_send_json_success( array( 
                'message' => 'Supplier updated',
                'supplier_id' => $id,
                'supplier_name' => $name
            ) );
        } else {
            // Insert
            $inserted = $wpdb->insert( $table, $data );
            if ( $inserted ) {
                $new_id = $wpdb->insert_id;
                wp_send_json_success( array( 
                    'message' => 'Supplier added',
                    'supplier_id' => $new_id,
                    'supplier_name' => $name
                ) );
            } else {
                wp_send_json_error( array( 'message' => 'Database error' ) );
            }
        }
    }

    public static function handle_delete_supplier() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );
        global $wpdb;
        $wpdb->delete( $wpdb->prefix . 'orabooks_db_suppliers', array( 'id' => intval( $_POST['id'] ) ) );
        wp_send_json_success();
    }

    public static function handle_update_supplier_status() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );
        global $wpdb;
        $wpdb->update( 
            $wpdb->prefix . 'orabooks_db_suppliers', 
            array( 'status' => intval( $_POST['status'] ) ), 
            array( 'id' => intval( $_POST['id'] ) ) 
        );
        wp_send_json_success();
    }

    /* ========================= SUPPLIER IMPORT ========================= */

    public static function handle_download_supplier_template() {
        if ( ! orabooks_can_access_inventory() ) {
            wp_die( 'Access denied.' );
        }

        $headers = array(
            'Supplier Name', 'Mobile', 'Email', 'Phone', 'GST Number', 'TAX Number', 
            'Country Name', 'State Name', 'Postcode', 'Address', 'Opening Balance'
        );

        $sample_data = array(
            'Acme Supplies', '1234567890', 'sales@acme.com', '0987654321', 'GST99988', 'TAX77766', 
            'Bangladesh', 'Dhaka', '1200', '456 Industrial Ave, Dhaka', '1500.00'
        );

        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=supplier_import_template.csv' );

        $output = fopen( 'php://output', 'w' );
        fputcsv( $output, $headers );
        fputcsv( $output, $sample_data );
        fclose( $output );
        exit;
    }

    public static function handle_import_suppliers() {
        check_ajax_referer( 'frontend_ajax_nonce', 'security' );

        if ( ! orabooks_can_access_inventory() ) {
            wp_send_json_error( array( 'message' => 'Access denied.' ) );
        }

        if ( empty( $_FILES['supplier_csv']['tmp_name'] ) ) {
            wp_send_json_error( array( 'message' => 'Please upload a CSV file.' ) );
        }

        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_suppliers';
        $store_table = $wpdb->prefix . 'orabooks_db_store';
        
        $store_id = 1; 
        $prefix = 'SUP-';
        $store = $wpdb->get_row("SELECT id, supplier_init FROM $store_table LIMIT 1");
        if ($store) {
            $store_id = $store->id;
            if (!empty($store->supplier_init)) $prefix = $store->supplier_init;
        }

        $file = $_FILES['supplier_csv']['tmp_name'];
        $handle = fopen( $file, 'r' );

        if ( $handle === false ) {
            wp_send_json_error( array( 'message' => 'Failed to open file.' ) );
        }

        // Read header row
        $headers = fgetcsv( $handle );
        
        $imported_count = 0;
        $error_count = 0;
        $errors = array();

        while ( ( $row = fgetcsv( $handle ) ) !== false ) {
            if ( count( $row ) < 1 ) continue;

            $name          = sanitize_text_field( $row[0] );
            $mobile        = sanitize_text_field( $row[1] );
            $email         = sanitize_email( $row[2] );
            $phone         = sanitize_text_field( $row[3] );
            $gstin         = sanitize_text_field( $row[4] );
            $tax_number    = sanitize_text_field( $row[5] );
            $country       = sanitize_text_field( $row[6] );
            $state         = sanitize_text_field( $row[7] );
            $postcode      = sanitize_text_field( $row[8] );
            $address       = sanitize_textarea_field( $row[9] );
            $opening_bal   = floatval( $row[10] );

            if ( empty( $name ) ) {
                $error_count++;
                $errors[] = "Row " . ($imported_count + $error_count + 1) . ": Supplier Name is required.";
                continue;
            }

            // Generate Code
            $last_count = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(count_id) FROM $table WHERE store_id = %d", $store_id ) );
            $count_id = ( $last_count ) ? intval( $last_count ) + 1 : 1;
            $supplier_code = $prefix . str_pad( $count_id, 6, '0', STR_PAD_LEFT );

            $data = array(
                'store_id'        => $store_id,
                'count_id'        => $count_id,
                'supplier_code'   => $supplier_code,
                'supplier_name'   => $name,
                'mobile'          => $mobile,
                'email'           => $email,
                'phone'           => $phone,
                'gstin'           => $gstin,
                'tax_number'      => $tax_number,
                'country_id'      => $country,
                'state_id'        => $state,
                'postcode'        => $postcode,
                'address'         => $address,
                'opening_balance' => $opening_bal,
                'created_date'    => current_time( 'Y-m-d' ),
                'created_time'    => current_time( 'mysql' ),
                'system_ip'       => sanitize_text_field( getHostByName(getHostName())),
                'system_name'     => sanitize_text_field( gethostname() ),
                'created_by'      => get_current_user_id(),
                'status'          => 1
            );

            $inserted = $wpdb->insert( $table, $data );
            if ( $inserted ) {
                $imported_count++;
            } else {
                $error_count++;
                $errors[] = "Row " . ($imported_count + $error_count) . ": Database error - " . $wpdb->last_error;
            }
        }

        fclose( $handle );

        wp_send_json_success( array( 
            'message' => "Import completed! $imported_count suppliers imported.",
            'imported' => $imported_count,
            'errors' => $errors
        ) );
    }
}

Frontend_Inventory_Contacts::init();
