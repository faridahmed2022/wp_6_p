<?php
if (!defined('ABSPATH')) exit;

class OraBooks_DB_Tables {

    /** ✅ Create tables on plugin activation */
    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        
        // 1️⃣ Table: orabooks_db_users
        $table1 = $wpdb->prefix . 'orabooks_db_users';
        $sql1 = "CREATE TABLE {$table1} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `username` varchar(50) DEFAULT NULL,
            `first_name` varchar(100) DEFAULT NULL,
            `last_name` varchar(100) DEFAULT NULL,
            `password` blob DEFAULT NULL,
            `member_of` varchar(50) DEFAULT NULL,
            `firstname` varchar(50) DEFAULT NULL,
            `lastname` varchar(50) DEFAULT NULL,
            `mobile` varchar(50) DEFAULT NULL,
            `email` varchar(50) DEFAULT NULL,
            `photo` blob DEFAULT NULL,
            `gender` varchar(50) DEFAULT NULL,
            `dob` date DEFAULT NULL,
            `country` varchar(50) DEFAULT NULL,
            `state` varchar(50) DEFAULT NULL,
            `city` varchar(50) DEFAULT NULL,
            `address` blob DEFAULT NULL,
            `postcode` varchar(50) DEFAULT NULL,
            `role_name` varchar(50) DEFAULT NULL,
            `role_id` int(5) DEFAULT NULL,
            `profile_picture` text DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `status` double DEFAULT NULL,
            `creater_id` int(5) DEFAULT NULL,
            `updater_id` int(5) DEFAULT NULL,
            `updated_at` timestamp NULL DEFAULT NULL,
            `default_warehouse_id` int(11) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 41️⃣ Table: orabooks_db_store (New Store Configuration)
        $table41 = $wpdb->prefix . 'orabooks_db_store';
        $sql41 = "CREATE TABLE {$table41} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `store_code` varchar(50) DEFAULT NULL,
            `store_name` varchar(150) DEFAULT NULL,
            `mobile` varchar(50) DEFAULT NULL,
            `email` varchar(100) DEFAULT NULL,
            `phone` varchar(50) DEFAULT NULL,
            `gst_no` varchar(50) DEFAULT NULL,
            `tax_number` varchar(50) DEFAULT NULL,
            `pan_no` varchar(50) DEFAULT NULL,
            `store_website` varchar(150) DEFAULT NULL,
            `show_signature` int(1) DEFAULT 0,
            `signature_image` text DEFAULT NULL,
            `bank_details` mediumtext DEFAULT NULL,
            `country` varchar(100) DEFAULT NULL,
            `state` varchar(100) DEFAULT NULL,
            `city` varchar(100) DEFAULT NULL,
            `postcode` varchar(50) DEFAULT NULL,
            `address` text DEFAULT NULL,
            `store_logo` text DEFAULT NULL,
            
            /* System Tab */
            `timezone` varchar(100) DEFAULT NULL,
            `date_format` varchar(50) DEFAULT NULL,
            `time_format` varchar(50) DEFAULT NULL,
            `currency_id` int(5) DEFAULT NULL,
            `currency_placement` varchar(50) DEFAULT NULL,
            `decimals` int(2) DEFAULT NULL,
            `qty_decimals` int(2) DEFAULT NULL,
            `language` varchar(50) DEFAULT NULL,
            `round_off` int(1) DEFAULT 0,
            
            /* Sales Tab */
            `default_account_id` int(11) DEFAULT NULL,
            `default_sales_discount` double(20,2) DEFAULT NULL,
            `sales_invoice_format` varchar(50) DEFAULT NULL,
            `pos_invoice_format` varchar(50) DEFAULT NULL,
            `show_mrp_pos` int(1) DEFAULT 0,
            `show_paid_change_pos` int(1) DEFAULT 0,
            `show_prev_balance` int(1) DEFAULT 0,
            `num_to_words_format` varchar(50) DEFAULT NULL,
            `invoice_terms` text DEFAULT NULL, /* JSON or serialized */
            `sales_description` text DEFAULT NULL,
            
            /* Prefixes Tab */
            `category_init` varchar(20) DEFAULT NULL,
            `supplier_init` varchar(20) DEFAULT NULL,
            `purchase_return_init` varchar(20) DEFAULT NULL,
            `sales_init` varchar(20) DEFAULT NULL,
            `expense_init` varchar(20) DEFAULT NULL,
            `quotation_init` varchar(20) DEFAULT NULL,
            `sales_payment_init` varchar(20) DEFAULT NULL,
            `purchase_payment_init` varchar(20) DEFAULT NULL,
            `expense_payment_init` varchar(20) DEFAULT NULL,
            `item_init` varchar(20) DEFAULT NULL,
            `purchase_init` varchar(20) DEFAULT NULL,
            `customer_init` varchar(20) DEFAULT NULL,
            `sales_return_init` varchar(20) DEFAULT NULL,
            `accounts_init` varchar(20) DEFAULT NULL,
            `money_transfer_init` varchar(20) DEFAULT NULL,
            `sales_return_payment_init` varchar(20) DEFAULT NULL,
            `purchase_return_payment_init` varchar(20) DEFAULT NULL,
            `cust_advance_init` varchar(20) DEFAULT NULL,

            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `updated_at` timestamp NULL DEFAULT NULL,
            `status` int(1) DEFAULT 1,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 2️⃣ Table: orabooks_db_userswarehouses
        $table2 = $wpdb->prefix . 'orabooks_db_userswarehouses';
        $sql2 = "CREATE TABLE {$table2} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `user_id` int(5) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 3️⃣ Table: orabooks_db_variants
        $table3 = $wpdb->prefix . 'orabooks_db_variants';
        $sql3 = "CREATE TABLE {$table3} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `variant_code` varchar(50) DEFAULT NULL,
            `variant_name` varchar(100) DEFAULT NULL,
            `description` mediumtext DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 4️⃣ Table: orabooks_db_warehouse
        $table4 = $wpdb->prefix . 'orabooks_db_warehouse';
        $sql4 = "CREATE TABLE {$table4} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `warehouse_type` varchar(50) DEFAULT NULL,
            `warehouse_name` varchar(50) DEFAULT NULL,
            `mobile` varchar(20) DEFAULT NULL,
            `email` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 5️⃣ Table: orabooks_db_warehouseitems
        $table5 = $wpdb->prefix . 'orabooks_db_warehouseitems';
        $sql5 = "CREATE TABLE {$table5} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `available_qty` double(20,2) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 6️⃣ Table: orabooks_temp_holdinvoice
        $table6 = $wpdb->prefix . 'orabooks_temp_holdinvoice';
        $sql6 = "CREATE TABLE {$table6} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `invoice_id` int(5) DEFAULT NULL,
            `invoice_date` date DEFAULT NULL,
            `reference_id` varchar(50) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `item_qty` int(5) DEFAULT NULL,
            `item_price` double(10,2) DEFAULT NULL,
            `tax` double(10,2) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `pos` int(5) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 7⃣ Table: orabooks_ac_accounts
        $table7 = $wpdb->prefix . 'orabooks_ac_accounts';
        $sql7 = "CREATE TABLE {$table7} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `count_id` int(5) DEFAULT NULL,
            `store_id` int(5) DEFAULT NULL,
            `parent_id` int(5) DEFAULT NULL,
            `sort_code` varchar(100) DEFAULT NULL,
            `account_name` varchar(50) DEFAULT NULL,
            `account_code` varchar(50) DEFAULT NULL,
            `balance` double(20,4) DEFAULT NULL,
            `note` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `system_ip` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `system_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `delete_bit` int(1) DEFAULT 0,
            `account_selection_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `paymenttypes_id` int(1) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `supplier_id` int(5) DEFAULT NULL,
            `expense_id` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 8⃣ Table: orabooks_ac_moneydeposits
        $table8 = $wpdb->prefix . 'orabooks_ac_moneydeposits';
        $sql8 = "CREATE TABLE {$table8} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `deposit_date` date DEFAULT NULL,
            `reference_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `debit_account_id` int(11) DEFAULT NULL,
            `credit_account_id` int(11) DEFAULT NULL,
            `amount` double(20,4) DEFAULT NULL,
            `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_date` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 9⃣ Table: orabooks_ac_moneytransfer
        $table9 = $wpdb->prefix . 'orabooks_ac_moneytransfer';
        $sql9 = "CREATE TABLE {$table9} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL,
            `transfer_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `transfer_date` date DEFAULT NULL,
            `reference_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `debit_account_id` int(11) DEFAULT NULL,
            `credit_account_id` int(11) DEFAULT NULL,
            `amount` double(20,4) DEFAULT NULL,
            `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_date` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 10⃣ Table: orabooks_ac_transactions
        $table10 = $wpdb->prefix . 'orabooks_ac_transactions';
        $sql10 = "CREATE TABLE {$table10} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `payment_code` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `transaction_date` date DEFAULT NULL,
            `transaction_type` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `debit_account_id` int(5) DEFAULT NULL,
            `credit_account_id` int(5) DEFAULT NULL,
            `debit_amt` double(20,4) DEFAULT NULL,
            `credit_amt` double(20,4) DEFAULT NULL,
            `note` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `ref_accounts_id` int(5) DEFAULT NULL COMMENT 'reference table',
            `ref_moneytransfer_id` int(5) DEFAULT NULL COMMENT 'reference table',
            `ref_moneydeposits_id` int(5) DEFAULT NULL COMMENT 'reference table',
            `ref_salespayments_id` int(5) DEFAULT NULL,
            `ref_salespaymentsreturn_id` int(5) DEFAULT NULL,
            `ref_purchasepayments_id` int(5) DEFAULT NULL,
            `ref_purchasepaymentsreturn_id` int(5) DEFAULT NULL,
            `ref_expense_id` int(5) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `supplier_id` int(5) DEFAULT NULL,
            `short_code` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 11⃣ Table: orabooks_ci_sessions
        $table11 = $wpdb->prefix . 'orabooks_ci_sessions';
        $sql11 = "CREATE TABLE {$table11} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            `timestamp` int(10) UNSIGNED NOT NULL DEFAULT 0,
            `data` blob NOT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 12⃣ Table: orabooks_db_bankdetails
        $table12 = $wpdb->prefix . 'orabooks_db_bankdetails';
        $sql12 = "CREATE TABLE {$table12} (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `country_id` int(5) DEFAULT NULL,
            `holder_name` varchar(250) DEFAULT NULL,
            `bank_name` varchar(250) DEFAULT NULL,
            `branch_name` varchar(250) DEFAULT NULL,
            `code` varchar(250) DEFAULT NULL COMMENT 'IFSC or Bank Code',
            `account_type` varchar(250) DEFAULT NULL,
            `account_number` varchar(250) DEFAULT NULL,
            `other_details` mediumtext DEFAULT NULL,
            `description` mediumtext DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 13⃣ Table: orabooks_db_brands
        $table13 = $wpdb->prefix . 'orabooks_db_brands';
        $sql13 = "CREATE TABLE {$table13} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `brand_code` varchar(50) DEFAULT NULL,
            `brand_name` varchar(100) DEFAULT NULL,
            `description` mediumtext DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 14⃣ Table: orabooks_db_category
        $table14 = $wpdb->prefix . 'orabooks_db_category';
        $sql14 = "CREATE TABLE {$table14} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create category Code',
            `category_code` varchar(50) DEFAULT NULL,
            `category_name` varchar(100) DEFAULT NULL,
            `description` mediumtext DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 15⃣ Table: orabooks_db_cobpayments
        $table15 = $wpdb->prefix . 'orabooks_db_cobpayments';
        $sql15 = "CREATE TABLE {$table15} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `customer_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `payment` double(10,2) DEFAULT NULL,
            `payment_note` mediumtext DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_time` time DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 16⃣ Table: orabooks_db_company
        $table16 = $wpdb->prefix . 'orabooks_db_company';
        $sql16 = "CREATE TABLE {$table16} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `company_code` varchar(150) DEFAULT NULL,
            `company_name` varchar(150) DEFAULT NULL,
            `company_website` varchar(150) DEFAULT NULL,
            `mobile` varchar(150) DEFAULT NULL,
            `phone` varchar(150) DEFAULT NULL,
            `email` varchar(100) DEFAULT NULL,
            `website` varchar(250) DEFAULT NULL,
            `company_logo` text DEFAULT NULL,
            `logo` mediumtext DEFAULT NULL,
            `upi_id` varchar(50) DEFAULT NULL,
            `upi_code` text DEFAULT NULL,
            `country` varchar(150) DEFAULT NULL,
            `state` varchar(150) DEFAULT NULL,
            `city` varchar(100) DEFAULT NULL,
            `address` varchar(300) DEFAULT NULL,
            `postcode` varchar(50) DEFAULT NULL,
            `gst_no` varchar(50) DEFAULT NULL,
            `vat_no` varchar(50) DEFAULT NULL,
            `pan_no` varchar(50) DEFAULT NULL,
            `bank_details` mediumtext DEFAULT NULL,
            `cid` int(10) DEFAULT NULL,
            `category_init` varchar(5) DEFAULT NULL,
            `item_init` varchar(5) DEFAULT NULL COMMENT 'INITAL CODE',
            `supplier_init` varchar(5) DEFAULT NULL COMMENT 'INITAL CODE',
            `purchase_init` varchar(5) DEFAULT NULL COMMENT 'INITAL CODE',
            `purchase_return_init` varchar(5) DEFAULT NULL,
            `customer_init` varchar(5) DEFAULT NULL COMMENT 'INITAL CODE',
            `sales_init` varchar(5) DEFAULT NULL COMMENT 'INITAL CODE',
            `sales_return_init` varchar(5) DEFAULT NULL,
            `expense_init` varchar(5) DEFAULT NULL,
            `invoice_view` int(5) DEFAULT NULL COMMENT '1=Standard,2=Indian GST',
            `status` int(1) DEFAULT NULL,
            `sms_status` int(1) DEFAULT NULL COMMENT '1=Enable 0=Disable',
            `sales_terms_and_conditions` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";

        // 17⃣ Table: orabooks_db_country
        $table17 = $wpdb->prefix . 'orabooks_db_country';
        $sql17 = "CREATE TABLE {$table17} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `country` varchar(50) DEFAULT NULL,
            `added_on` date DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 18⃣ Table: orabooks_db_coupons
        $table18 = $wpdb->prefix . 'orabooks_db_coupons';
        $sql18 = "CREATE TABLE {$table18} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `code` varchar(50) DEFAULT NULL,
            `name` varchar(100) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `value` double(20,2) DEFAULT NULL,
            `type` varchar(50) DEFAULT NULL,
            `expire_date` date DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `created_by` varchar(100) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(100) DEFAULT NULL,
            `system_name` varchar(250) DEFAULT NULL,
            `system_ip` varchar(250) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 19⃣ Table: orabooks_db_currency
        $table19 = $wpdb->prefix . 'orabooks_db_currency';
        $sql19 = "CREATE TABLE {$table19} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `currency_name` varchar(50) DEFAULT NULL,
            `currency_code` varchar(20) DEFAULT NULL,
            `currency` blob DEFAULT NULL,
            `symbol` mediumtext DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 20⃣ Table: orabooks_db_custadvance
        $table20 = $wpdb->prefix . 'orabooks_db_custadvance';
        $sql20 = "CREATE TABLE {$table20} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `count_id` int(5) DEFAULT NULL,
            `payment_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `amount` double(20,4) DEFAULT NULL,
            `payment_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_ip` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_name` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 21⃣ Table: orabooks_db_customers
        $table21 = $wpdb->prefix . 'orabooks_db_customers';
        $sql21 = "CREATE TABLE {$table21} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create Customer Code',
            `customer_code` varchar(20) DEFAULT NULL,
            `customer_name` varchar(50) DEFAULT NULL,
            `mobile` varchar(15) DEFAULT NULL,
            `phone` varchar(15) DEFAULT NULL,
            `email` varchar(50) DEFAULT NULL,
            `gstin` varchar(100) DEFAULT NULL,
            `tax_number` varchar(50) DEFAULT NULL,
            `vatin` varchar(100) DEFAULT NULL,
            `opening_balance` double(20,4) DEFAULT NULL,
            `sales_due` double(20,4) DEFAULT NULL,
            `sales_return_due` double(20,4) DEFAULT NULL,
            `country_id` varchar(50) DEFAULT NULL,
            `state_id` varchar(50) DEFAULT NULL,
            `city` varchar(50) DEFAULT NULL,
            `postcode` varchar(10) DEFAULT NULL,
            `address` varchar(250) DEFAULT NULL,
            `ship_country_id` varchar(50) DEFAULT NULL,
            `ship_state_id` varchar(50) DEFAULT NULL,
            `ship_city` varchar(100) DEFAULT NULL,
            `ship_postcode` varchar(10) DEFAULT NULL,
            `ship_address` text DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(30) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `location_link` text DEFAULT NULL,
            `attachment_1` text DEFAULT NULL,
            `price_level_type` varchar(50) DEFAULT 'Increase',
            `price_level` double(20,4) DEFAULT 0.0000,
            `delete_bit` int(1) DEFAULT 0,
            `tot_advance` double(20,4) DEFAULT NULL,
            `credit_limit` double(20,4) DEFAULT -1.0000,
            `shippingaddress_id` int(10) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 22⃣ Table: orabooks_db_customer_coupons
        $table22 = $wpdb->prefix . 'orabooks_db_customer_coupons';
        $sql22 = "CREATE TABLE {$table22} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `code` varchar(50) DEFAULT NULL,
            `name` varchar(100) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `value` double(20,2) DEFAULT NULL,
            `type` varchar(50) DEFAULT NULL,
            `expire_date` date DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `created_by` varchar(100) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(100) DEFAULT NULL,
            `system_name` varchar(250) DEFAULT NULL,
            `system_ip` varchar(250) DEFAULT NULL,
            `customer_id` int(10) DEFAULT NULL,
            `coupon_id` int(10) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 23⃣ Table: orabooks_db_customer_payments
        $table23 = $wpdb->prefix . 'orabooks_db_customer_payments';
        $sql23 = "CREATE TABLE {$table23} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `salespayment_id` int(5) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `payment` double(10,2) DEFAULT NULL,
            `payment_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_date` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 24⃣ Table: orabooks_db_emailtemplates
        $table24 = $wpdb->prefix . 'orabooks_db_emailtemplates';
        $sql24 = "CREATE TABLE {$table24} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `key` varchar(150) DEFAULT NULL,
            `template_name` varchar(100) DEFAULT NULL,
            `content` text DEFAULT NULL,
            `variables` text DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `undelete_bit` int(5) DEFAULT NULL,
            `admin_only` int(1) DEFAULT 0,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 25⃣ Table: orabooks_db_expense
        $table25 = $wpdb->prefix . 'orabooks_db_expense';
        $sql25 = "CREATE TABLE {$table25} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create Expense Code',
            `expense_code` varchar(50) DEFAULT NULL,
            `category_id` int(5) DEFAULT NULL,
            `expense_date` date DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `expense_for` varchar(100) DEFAULT NULL,
            `expense_amt` double(20,4) DEFAULT NULL,
            `payment_type` varchar(100) DEFAULT NULL,
            `account_id` int(5) DEFAULT NULL,
            `note` text DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 26⃣ Table: orabooks_db_expense_category
        $table26 = $wpdb->prefix . 'orabooks_db_expense_category';
        $sql26 = "CREATE TABLE {$table26} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `category_code` varchar(50) DEFAULT NULL,
            `category_name` varchar(50) DEFAULT NULL,
            `description` mediumtext DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 27⃣ Table: orabooks_db_fivemojo
        $table27 = $wpdb->prefix . 'orabooks_db_fivemojo';
        $sql27 = "CREATE TABLE {$table27} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `instance_id` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT 0,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 28⃣ Table: orabooks_db_hold
        $table28 = $wpdb->prefix . 'orabooks_db_hold';
        $sql28 = "CREATE TABLE {$table28} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `reference_id` varchar(50) DEFAULT NULL COMMENT 'Temprary',
            `reference_no` varchar(50) DEFAULT NULL,
            `sales_date` date DEFAULT NULL,
            `sales_status` varchar(50) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `other_charges_input` double(20,2) DEFAULT NULL,
            `other_charges_tax_id` int(5) DEFAULT NULL,
            `other_charges_amt` double(20,2) DEFAULT NULL,
            `discount_to_all_input` double(20,2) DEFAULT NULL,
            `discount_to_all_type` varchar(50) DEFAULT NULL,
            `tot_discount_to_all_amt` double(20,2) DEFAULT NULL,
            `subtotal` double(20,2) DEFAULT NULL,
            `round_off` double(20,2) DEFAULT NULL,
            `grand_total` double(20,4) DEFAULT NULL,
            `sales_note` text DEFAULT NULL,
            `pos` int(1) DEFAULT NULL COMMENT '1=yes 0=no',
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 29⃣ Table: orabooks_db_holditems
        $table29 = $wpdb->prefix . 'orabooks_db_holditems';
        $sql29 = "CREATE TABLE {$table29} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `hold_id` int(5) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `sales_qty` double(20,2) DEFAULT NULL,
            `price_per_unit` double(20,4) DEFAULT NULL,
            `tax_type` varchar(50) DEFAULT NULL,
            `tax_id` int(5) DEFAULT NULL,
            `tax_amt` double(20,4) DEFAULT NULL,
            `discount_type` varchar(50) DEFAULT NULL,
            `discount_input` double(20,4) DEFAULT NULL,
            `discount_amt` double(20,4) DEFAULT NULL,
            `unit_total_cost` double(20,4) DEFAULT NULL,
            `total_cost` double(20,4) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 30⃣ Table: orabooks_db_instamojo
        $table30 = $wpdb->prefix . 'orabooks_db_instamojo';
        $sql30 = "CREATE TABLE {$table30} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `sandbox` int(1) DEFAULT NULL,
            `api_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `api_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `updated_at` date DEFAULT NULL,
            `updated_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 31⃣ Table: orabooks_db_instamojopayments
        $table31 = $wpdb->prefix . 'orabooks_db_instamojopayments';
        $sql31 = "CREATE TABLE {$table31} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `phone` varchar(25) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `email` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `buyer_name` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `amount` decimal(16,2) NOT NULL,
            `purpose` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `expires_at` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `status` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `send_sms` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false',
            `send_email` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false',
            `sms_status` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `email_status` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `shorturl` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `longurl` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `redirect_url` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `webhook` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `allow_repeated_payments` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false',
            `customer_id` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `created_at` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            `modified_at` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 32⃣ Table: orabooks_db_items
        $table32 = $wpdb->prefix . 'orabooks_db_items';
        $sql32 = "CREATE TABLE {$table32} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create ITEM Code',
            `item_code` varchar(50) DEFAULT NULL,
            `item_name` varchar(100) DEFAULT NULL,
            `category_id` int(10) DEFAULT NULL,
            `sku` varchar(50) DEFAULT NULL,
            `hsn` varchar(50) DEFAULT NULL,
            `sac` varchar(50) DEFAULT NULL,
            `unit_id` int(10) DEFAULT NULL,
            `alert_qty` int(10) DEFAULT NULL,
            `brand_id` int(5) DEFAULT NULL,
            `lot_number` varchar(50) DEFAULT NULL,
            `expire_date` date DEFAULT NULL,
            `price` double(20,4) DEFAULT NULL,
            `tax_id` int(5) DEFAULT NULL,
            `purchase_price` double(20,4) DEFAULT NULL,
            `tax_type` varchar(50) DEFAULT NULL,
            `profit_margin` double(20,2) DEFAULT NULL,
            `sales_price` double(20,4) DEFAULT NULL,
            `stock` double(20,2) DEFAULT NULL,
            `item_image` text DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `discount_type` varchar(100) DEFAULT 'Percentage',
            `discount` double(20,2) DEFAULT 0.00,
            `service_bit` int(1) DEFAULT 0,
            `seller_points` double(20,2) DEFAULT 0.00,
            `custom_barcode` varchar(100) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `item_group` varchar(50) DEFAULT NULL,
            `parent_id` int(5) DEFAULT NULL,
            `variant_id` int(5) DEFAULT NULL,
            `child_bit` int(1) DEFAULT 0,
            `mrp` double(20,4) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 33⃣ Table: orabooks_db_languages
        $table33 = $wpdb->prefix . 'orabooks_db_languages';
        $sql33 = "CREATE TABLE {$table33} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `language` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 34⃣ Table: orabooks_db_package
        $table34 = $wpdb->prefix . 'orabooks_db_package';
        $sql34 = "CREATE TABLE {$table34} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `package_type` varchar(50) DEFAULT NULL,
            `package_code` varchar(20) DEFAULT NULL,
            `package_name` varchar(50) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `monthly_price` double(20,2) DEFAULT NULL,
            `annual_price` double(20,2) DEFAULT NULL,
            `trial_days` int(10) DEFAULT NULL,
            `max_users` int(10) DEFAULT NULL,
            `max_items` int(10) DEFAULT NULL,
            `max_invoices` int(10) DEFAULT NULL,
            `max_warehouses` int(10) DEFAULT NULL,
            `expire_date` date DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(30) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `plan_type` varchar(100) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 35⃣ Table: orabooks_db_paymenttypes
        $table35 = $wpdb->prefix . 'orabooks_db_paymenttypes';
        $sql35 = "CREATE TABLE {$table35} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 36⃣ Table: orabooks_db_paypal
        $table36 = $wpdb->prefix . 'orabooks_db_paypal';
        $sql36 = "CREATE TABLE {$table36} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(10) DEFAULT NULL,
            `sandbox` int(1) DEFAULT NULL,
            `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `updated_at` date DEFAULT NULL,
            `updated_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 37⃣ Table: orabooks_db_paypalpaylog
        $table37 = $wpdb->prefix . 'orabooks_db_paypalpaylog';
        $sql37 = "CREATE TABLE {$table37} (
            `payment_id` int(5) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `product_id` int(11) NOT NULL,
            `txn_id` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `payment_gross` float(10,2) NOT NULL,
            `currency_code` varchar(5) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `payer_email` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `payment_status` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            PRIMARY KEY (payment_id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 38⃣ Table: orabooks_db_permissions
        $table38 = $wpdb->prefix . 'orabooks_db_permissions';
        $sql38 = "CREATE TABLE {$table38} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `role_id` int(5) DEFAULT NULL,
            `permissions` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 39⃣ Table: orabooks_db_purchase
        $table39 = $wpdb->prefix . 'orabooks_db_purchase';
        $sql39 = "CREATE TABLE {$table39} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create Purchase Code',
            `purchase_code` varchar(50) DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `purchase_date` date DEFAULT NULL,
            `purchase_status` varchar(50) DEFAULT NULL,
            `supplier_id` int(5) DEFAULT NULL,
            `other_charges_input` double(20,4) DEFAULT NULL,
            `other_charges_tax_id` int(5) DEFAULT NULL,
            `other_charges_amt` double(20,4) DEFAULT NULL,
            `discount_to_all_input` double(20,4) DEFAULT NULL,
            `discount_to_all_type` varchar(50) DEFAULT NULL,
            `tot_discount_to_all_amt` double(20,4) DEFAULT NULL,
            `subtotal` double(20,4) DEFAULT NULL COMMENT 'Purchased qty',
            `round_off` double(20,4) DEFAULT NULL COMMENT 'Pending Qty',
            `grand_total` double(20,4) DEFAULT NULL,
            `purchase_note` text DEFAULT NULL,
            `payment_status` varchar(50) DEFAULT NULL,
            `paid_amount` double(20,4) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `return_bit` int(1) DEFAULT NULL COMMENT 'Purchase return raised',
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 40⃣ Table: orabooks_db_purchaseitems
        $table40 = $wpdb->prefix . 'orabooks_db_purchaseitems';
        $sql40 = "CREATE TABLE {$table40} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `purchase_id` int(5) DEFAULT NULL,
            `purchase_status` varchar(50) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `purchase_qty` double(20,2) DEFAULT NULL,
            `price_per_unit` double(20,4) DEFAULT NULL,
            `tax_type` varchar(50) DEFAULT NULL,
            `tax_id` int(5) DEFAULT NULL,
            `tax_amt` double(20,4) DEFAULT NULL,
            `discount_type` varchar(50) DEFAULT NULL,
            `discount_input` double(20,4) DEFAULT NULL,
            `discount_amt` double(20,4) DEFAULT NULL,
            `unit_total_cost` double(20,4) DEFAULT NULL,
            `total_cost` double(20,4) DEFAULT NULL,
            `profit_margin_per` double(20,4) DEFAULT NULL,
            `unit_sales_price` double(20,4) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 41⃣ Table: orabooks_db_purchaseitemsreturn
        $table41 = $wpdb->prefix . 'orabooks_db_purchaseitemsreturn';
        $sql41 = "CREATE TABLE {$table41} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `purchase_id` int(5) DEFAULT NULL,
            `return_id` int(5) DEFAULT NULL,
            `return_status` varchar(50) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `return_qty` double(20,2) DEFAULT NULL,
            `price_per_unit` double(20,4) DEFAULT NULL,
            `tax_id` int(5) DEFAULT NULL,
            `tax_amt` double(20,4) DEFAULT NULL,
            `tax_type` varchar(50) DEFAULT NULL,
            `discount_input` double(20,4) DEFAULT NULL,
            `discount_amt` double(20,4) DEFAULT NULL,
            `discount_type` varchar(50) DEFAULT NULL,
            `unit_total_cost` double(20,4) DEFAULT NULL,
            `total_cost` double(20,4) DEFAULT NULL,
            `profit_margin_per` double(20,4) DEFAULT NULL,
            `unit_sales_price` double(20,4) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 42⃣ Table: orabooks_db_purchasepayments
        $table42 = $wpdb->prefix . 'orabooks_db_purchasepayments';
        $sql42 = "CREATE TABLE {$table42} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `count_id` int(5) DEFAULT NULL,
            `payment_code` varchar(50) DEFAULT NULL,
            `store_id` int(11) DEFAULT NULL,
            `purchase_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `payment` double(20,4) DEFAULT NULL,
            `payment_note` text DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_time` time DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `account_id` int(5) DEFAULT NULL,
            `supplier_id` int(11) DEFAULT NULL,
            `short_code` varchar(50) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 43⃣ Table: orabooks_db_purchasepaymentsreturn
        $table43 = $wpdb->prefix . 'orabooks_db_purchasepaymentsreturn';
        $sql43 = "CREATE TABLE {$table43} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `count_id` int(5) DEFAULT NULL,
            `payment_code` varchar(50) DEFAULT NULL,
            `store_id` int(11) DEFAULT NULL,
            `purchase_id` int(11) DEFAULT NULL,
            `return_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `payment` double(20,4) DEFAULT NULL,
            `payment_note` text DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_time` time DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `account_id` int(5) DEFAULT NULL,
            `supplier_id` int(11) DEFAULT NULL,
            `short_code` varchar(50) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 44⃣ Table: orabooks_db_purchasereturn
        $table44 = $wpdb->prefix . 'orabooks_db_purchasereturn';
        $sql44 = "CREATE TABLE {$table44} (
            `id` int(5) NOT NULL,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create Purchase Return Code',
            `warehouse_id` int(5) DEFAULT NULL,
            `purchase_id` int(11) DEFAULT NULL,
            `return_code` varchar(50) DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `return_date` date DEFAULT NULL,
            `return_status` varchar(50) DEFAULT NULL,
            `supplier_id` int(5) DEFAULT NULL,
            `other_charges_input` double(20,4) DEFAULT NULL,
            `other_charges_tax_id` int(5) DEFAULT NULL,
            `other_charges_amt` double(20,4) DEFAULT NULL,
            `discount_to_all_input` double(20,4) DEFAULT NULL,
            `discount_to_all_type` varchar(50) DEFAULT NULL,
            `tot_discount_to_all_amt` double(20,4) DEFAULT NULL,
            `subtotal` double(20,4) DEFAULT NULL COMMENT 'Purchased qty',
            `round_off` double(20,4) DEFAULT NULL COMMENT 'Pending Qty',
            `grand_total` double(20,4) DEFAULT NULL,
            `return_note` text DEFAULT NULL,
            `payment_status` varchar(50) DEFAULT NULL,
            `paid_amount` double(20,4) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL
            ) ENGINE=InnoDB {$charset_collate};";
        
        // 45⃣ Table: orabooks_db_quotation
        $table45 = $wpdb->prefix . 'orabooks_db_quotation';
        $sql45 = "CREATE TABLE {$table45} (
            `id` int(5) NOT NULL,
            `store_id` int(11) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create quotation Code',
            `quotation_code` varchar(50) DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `quotation_date` date DEFAULT NULL,
            `expire_date` date DEFAULT NULL,
            `quotation_status` varchar(50) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `other_charges_input` double(20,4) DEFAULT NULL,
            `other_charges_tax_id` int(5) DEFAULT NULL,
            `other_charges_amt` double(20,4) DEFAULT NULL,
            `discount_to_all_input` double(20,4) DEFAULT NULL,
            `discount_to_all_type` varchar(50) DEFAULT NULL,
            `tot_discount_to_all_amt` double(20,4) DEFAULT NULL,
            `subtotal` double(20,4) DEFAULT NULL,
            `round_off` double(20,4) DEFAULT NULL,
            `grand_total` double(20,4) DEFAULT NULL,
            `quotation_note` text DEFAULT NULL,
            `payment_status` varchar(50) DEFAULT NULL,
            `paid_amount` double(20,4) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `pos` int(1) DEFAULT NULL COMMENT '1=yes 0=no',
            `status` int(1) DEFAULT NULL,
            `return_bit` int(1) DEFAULT NULL COMMENT 'quotation return raised',
            `customer_previous_due` double(20,4) DEFAULT NULL,
            `customer_total_due` double(20,4) DEFAULT NULL,
            `sales_status` varchar(50) DEFAULT NULL
            ) ENGINE=InnoDB {$charset_collate};";
        
        // 46⃣ Table: orabooks_db_quotationitems
        $table46 = $wpdb->prefix . 'orabooks_db_quotationitems';
        $sql46 = "CREATE TABLE {$table46} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `count_id` int(5) DEFAULT NULL,
            `payment_code` varchar(50) DEFAULT NULL,
            `store_id` int(11) DEFAULT NULL,
            `purchase_id` int(11) DEFAULT NULL,
            `return_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `payment` double(20,4) DEFAULT NULL,
            `payment_note` text DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_time` time DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `account_id` int(5) DEFAULT NULL,
            `supplier_id` int(11) DEFAULT NULL,
            `short_code` varchar(50) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 47⃣ Table: orabooks_db_roles
        $table47 = $wpdb->prefix . 'orabooks_db_roles';
        $sql47 = "CREATE TABLE {$table47} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `role_name` varchar(50) DEFAULT NULL,
            `description` mediumtext DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 48⃣ Table: orabooks_db_sales
        $table48 = $wpdb->prefix . 'orabooks_db_sales';
        $sql48 = "CREATE TABLE {$table48} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `init_code` varchar(100) DEFAULT NULL,
            `count_id` decimal(20,0) DEFAULT NULL COMMENT 'Use to create Sales Code',
            `sales_code` varchar(50) DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `sales_date` date DEFAULT NULL,
            `due_date` date DEFAULT NULL,
            `sales_status` varchar(50) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `other_charges_input` double(20,2) DEFAULT NULL,
            `other_charges_tax_id` int(5) DEFAULT NULL,
            `other_charges_amt` double(20,2) DEFAULT NULL,
            `discount_to_all_input` double(20,2) DEFAULT NULL,
            `discount_to_all_type` varchar(50) DEFAULT NULL,
            `tot_discount_to_all_amt` double(20,2) DEFAULT NULL,
            `subtotal` double(20,2) DEFAULT NULL,
            `round_off` double(20,2) DEFAULT NULL,
            `grand_total` double(20,4) DEFAULT NULL,
            `sales_note` text DEFAULT NULL,
            `payment_status` varchar(50) DEFAULT NULL,
            `paid_amount` double(20,4) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `pos` int(1) DEFAULT NULL COMMENT '1=yes 0=no',
            `status` int(1) DEFAULT NULL,
            `return_bit` int(1) DEFAULT NULL COMMENT 'sales return raised',
            `customer_previous_due` double(20,2) DEFAULT NULL,
            `customer_total_due` double(20,2) DEFAULT NULL,
            `quotation_id` int(5) DEFAULT NULL,
            `coupon_id` int(10) DEFAULT NULL,
            `coupon_amt` double(20,2) DEFAULT 0.00,
            `invoice_terms` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 49⃣ Table: orabooks_db_salesitems
        $table49 = $wpdb->prefix . 'orabooks_db_salesitems';
        $sql49 = "CREATE TABLE {$table49} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `sales_id` int(5) DEFAULT NULL,
            `sales_status` varchar(50) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `sales_qty` double(20,2) DEFAULT NULL,
            `price_per_unit` double(20,4) DEFAULT NULL,
            `tax_type` varchar(50) DEFAULT NULL,
            `tax_id` int(5) DEFAULT NULL,
            `tax_amt` double(20,4) DEFAULT NULL,
            `discount_type` varchar(50) DEFAULT NULL,
            `discount_input` double(20,4) DEFAULT NULL,
            `discount_amt` double(20,4) DEFAULT NULL,
            `unit_total_cost` double(20,4) DEFAULT NULL,
            `total_cost` double(20,4) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `seller_points` double(20,2) DEFAULT 0.00,
            `purchase_price` double(20,3) DEFAULT 0.000,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 50⃣ Table: orabooks_db_salesitemsreturn
        $table50 = $wpdb->prefix . 'orabooks_db_salesitemsreturn';
        $sql50 = "CREATE TABLE {$table50} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `sales_id` int(5) DEFAULT NULL,
            `return_id` int(5) DEFAULT NULL,
            `return_status` varchar(50) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `return_qty` double(20,2) DEFAULT NULL,
            `price_per_unit` double(20,4) DEFAULT NULL,
            `tax_type` varchar(50) DEFAULT NULL,
            `tax_id` int(5) DEFAULT NULL,
            `tax_amt` double(20,4) DEFAULT NULL,
            `discount_input` double(20,4) DEFAULT NULL,
            `discount_amt` double(20,4) DEFAULT NULL,
            `discount_type` varchar(50) DEFAULT NULL,
            `unit_total_cost` double(20,4) DEFAULT NULL,
            `total_cost` double(20,4) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `purchase_price` double(20,3) DEFAULT 0.000,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 51⃣ Table: orabooks_db_salespayments
        $table51 = $wpdb->prefix . 'orabooks_db_salespayments';
        $sql51 = "CREATE TABLE {$table51} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `count_id` int(5) DEFAULT NULL,
            `payment_code` varchar(50) DEFAULT NULL,
            `store_id` int(11) DEFAULT NULL,
            `sales_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `payment` double(20,4) DEFAULT NULL,
            `payment_note` text DEFAULT NULL,
            `change_return` double(20,4) DEFAULT NULL COMMENT 'Refunding the greater amount',
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `account_id` int(5) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `short_code` varchar(50) DEFAULT NULL,
            `advance_adjusted` double(20,4) DEFAULT NULL,
            `cheque_number` varchar(100) DEFAULT NULL,
            `cheque_period` int(10) DEFAULT NULL,
            `cheque_status` varchar(100) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 52⃣ Table: orabooks_db_salespaymentsreturn
        $table52 = $wpdb->prefix . 'orabooks_db_salespaymentsreturn';
        $sql52 = "CREATE TABLE {$table52} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `count_id` int(5) DEFAULT NULL,
            `payment_code` varchar(50) DEFAULT NULL,
            `store_id` int(11) DEFAULT NULL,
            `sales_id` int(5) DEFAULT NULL,
            `return_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `payment` double(20,4) DEFAULT NULL,
            `payment_note` text DEFAULT NULL,
            `change_return` double(20,4) DEFAULT NULL COMMENT 'Refunding the greater amount',
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_time` time DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            `account_id` int(5) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `short_code` varchar(50) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 53⃣ Table: orabooks_db_salesreturn
        $table53 = $wpdb->prefix . 'orabooks_db_salesreturn';
        $sql53 = "CREATE TABLE {$table53} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create Sales Return Code',
            `sales_id` int(5) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `return_code` varchar(50) DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `return_date` date DEFAULT NULL,
            `return_status` varchar(50) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `other_charges_input` double(20,4) DEFAULT NULL,
            `other_charges_tax_id` int(5) DEFAULT NULL,
            `other_charges_amt` double(20,4) DEFAULT NULL,
            `discount_to_all_input` double(20,4) DEFAULT NULL,
            `discount_to_all_type` varchar(50) DEFAULT NULL,
            `tot_discount_to_all_amt` double(20,4) DEFAULT NULL,
            `subtotal` double(20,4) DEFAULT NULL,
            `round_off` double(20,4) DEFAULT NULL,
            `grand_total` double(20,4) DEFAULT NULL,
            `return_note` text DEFAULT NULL,
            `payment_status` varchar(50) DEFAULT NULL,
            `paid_amount` double(20,4) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `pos` int(1) DEFAULT NULL COMMENT '1=yes 0=no',
            `status` int(1) DEFAULT NULL,
            `return_bit` int(1) DEFAULT NULL COMMENT 'Return raised or not 1 or null',
            `coupon_id` int(11) DEFAULT NULL,
            `coupon_amt` double(20,2) DEFAULT 0.00,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 54⃣ Table: orabooks_db_shippingaddress
        $table54 = $wpdb->prefix . 'orabooks_db_shippingaddress';
        $sql54 = "CREATE TABLE {$table54} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create Sales Return Code',
            `sales_id` int(5) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `return_code` varchar(50) DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `return_date` date DEFAULT NULL,
            `return_status` varchar(50) DEFAULT NULL,
            `customer_id` int(5) DEFAULT NULL,
            `other_charges_input` double(20,4) DEFAULT NULL,
            `other_charges_tax_id` int(5) DEFAULT NULL,
            `other_charges_amt` double(20,4) DEFAULT NULL,
            `discount_to_all_input` double(20,4) DEFAULT NULL,
            `discount_to_all_type` varchar(50) DEFAULT NULL,
            `tot_discount_to_all_amt` double(20,4) DEFAULT NULL,
            `subtotal` double(20,4) DEFAULT NULL,
            `round_off` double(20,4) DEFAULT NULL,
            `grand_total` double(20,4) DEFAULT NULL,
            `return_note` text DEFAULT NULL,
            `payment_status` varchar(50) DEFAULT NULL,
            `paid_amount` double(20,4) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `pos` int(1) DEFAULT NULL COMMENT '1=yes 0=no',
            `status` int(1) DEFAULT NULL,
            `return_bit` int(1) DEFAULT NULL COMMENT 'Return raised or not 1 or null',
            `coupon_id` int(11) DEFAULT NULL,
            `coupon_amt` double(20,2) DEFAULT 0.00,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 55⃣ Table: orabooks_db_sitesettings
        $table55 = $wpdb->prefix . 'orabooks_db_sitesettings';
        $sql55 = "CREATE TABLE {$table55} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `version` varchar(10) DEFAULT NULL,
            `site_name` varchar(100) DEFAULT NULL,
            `logo` mediumtext DEFAULT NULL COMMENT 'path',
            `machine_id` text DEFAULT NULL,
            `domain` text DEFAULT NULL,
            `unique_code` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 56⃣ Table: orabooks_db_smsapi
        $table56 = $wpdb->prefix . 'orabooks_db_smsapi';
        $sql56 = "CREATE TABLE {$table56} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `info` varchar(150) DEFAULT NULL,
            `key` varchar(600) DEFAULT NULL,
            `key_value` varchar(600) DEFAULT NULL,
            `delete_bit` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 57⃣ Table: orabooks_db_smstemplates
        $table57 = $wpdb->prefix . 'orabooks_db_smstemplates';
        $sql57 = "CREATE TABLE {$table57} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `template_name` varchar(100) DEFAULT NULL,
            `content` text DEFAULT NULL,
            `variables` text DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `undelete_bit` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 58⃣ Table: orabooks_db_sobpayments
        $table58 = $wpdb->prefix . 'orabooks_db_sobpayments';
        $sql58 = "CREATE TABLE {$table58} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `supplier_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) DEFAULT NULL,
            `payment` double(10,2) DEFAULT NULL,
            `payment_note` mediumtext DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_time` time DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 59⃣ Table: orabooks_db_states
        $table59 = $wpdb->prefix . 'orabooks_db_states';
        $sql59 = "CREATE TABLE {$table59} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `state_code` varchar(10) DEFAULT NULL,
            `state` varchar(4050) DEFAULT NULL,
            `country_code` varchar(15) DEFAULT NULL,
            `country_id` int(5) DEFAULT NULL,
            `country` varchar(15) DEFAULT NULL,
            `added_on` date DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 60⃣ Table: orabooks_db_stockadjustment
        $table60 = $wpdb->prefix . 'orabooks_db_stockadjustment';
        $sql60 = "CREATE TABLE {$table60} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `reference_no` varchar(50) DEFAULT NULL,
            `adjustment_date` date DEFAULT NULL,
            `adjustment_note` mediumtext DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(100) DEFAULT NULL,
            `system_name` varchar(100) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 61⃣ Table: orabooks_db_stockadjustmentitems
        $table61 = $wpdb->prefix . 'orabooks_db_stockadjustmentitems';
        $sql61 = "CREATE TABLE {$table61} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `adjustment_id` int(5) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `adjustment_qty` double(20,2) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 62⃣ Table: orabooks_db_stockentry
        $table62 = $wpdb->prefix . 'orabooks_db_stockentry';
        $sql62 = "CREATE TABLE {$table62} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `entry_date` date DEFAULT NULL,
            `item_id` int(11) DEFAULT NULL,
            `qty` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 63⃣ Table: orabooks_db_stocktransfer
        $table63 = $wpdb->prefix . 'orabooks_db_stocktransfer';
        $sql63 = "CREATE TABLE {$table63} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL COMMENT 'from store',
            `to_store_id` int(11) DEFAULT NULL COMMENT 'to store transfer',
            `warehouse_from` int(5) DEFAULT NULL,
            `warehouse_to` int(5) DEFAULT NULL,
            `transfer_date` date DEFAULT NULL,
            `note` text CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `system_ip` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `system_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 64⃣ Table: orabooks_db_stocktransferitems
        $table64 = $wpdb->prefix . 'orabooks_db_stocktransferitems';
        $sql64 = "CREATE TABLE {$table64} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `stocktransfer_id` int(5) DEFAULT NULL,
            `store_id` int(5) DEFAULT NULL COMMENT 'from store',
            `to_store_id` int(5) DEFAULT NULL COMMENT 'to store',
            `warehouse_from` int(5) DEFAULT NULL COMMENT 'warehouse ids',
            `warehouse_to` int(11) DEFAULT NULL COMMENT 'warehouse ids',
            `item_id` int(11) DEFAULT NULL,
            `transfer_qty` double(20,2) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 65⃣ Table: orabooks_db_store
        $table65 = $wpdb->prefix . 'orabooks_db_store';
        $sql65 = "CREATE TABLE {$table65} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_code` varchar(150) DEFAULT NULL,
            `store_name` varchar(150) DEFAULT NULL,
            `store_website` varchar(150) DEFAULT NULL,
            `mobile` varchar(150) DEFAULT NULL,
            `phone` varchar(150) DEFAULT NULL,
            `email` varchar(100) DEFAULT NULL,
            `website` varchar(250) DEFAULT NULL,
            `store_logo` text DEFAULT NULL,
            `logo` mediumtext DEFAULT NULL,
            `upi_id` varchar(50) DEFAULT NULL,
            `upi_code` text DEFAULT NULL,
            `country` varchar(150) DEFAULT NULL,
            `state` varchar(150) DEFAULT NULL,
            `city` varchar(100) DEFAULT NULL,
            `address` varchar(300) DEFAULT NULL,
            `postcode` varchar(50) DEFAULT NULL,
            `gst_no` varchar(50) DEFAULT NULL,
            `vat_no` varchar(50) DEFAULT NULL,
            `pan_no` varchar(50) DEFAULT NULL,
            `bank_details` mediumtext DEFAULT NULL,
            `cid` int(50) DEFAULT NULL,
            `category_init` varchar(50) DEFAULT NULL,
            `item_init` varchar(50) DEFAULT NULL COMMENT 'INITAL CODE',
            `supplier_init` varchar(50) DEFAULT NULL COMMENT 'INITAL CODE',
            `purchase_init` varchar(50) DEFAULT NULL COMMENT 'INITAL CODE',
            `purchase_return_init` varchar(50) DEFAULT NULL,
            `customer_init` varchar(50) DEFAULT NULL COMMENT 'INITAL CODE',
            `sales_init` varchar(50) DEFAULT NULL COMMENT 'INITAL CODE',
            `sales_return_init` varchar(50) DEFAULT NULL,
            `expense_init` varchar(50) DEFAULT NULL,
            `accounts_init` varchar(50) DEFAULT NULL,
            `journal_init` varchar(50) DEFAULT NULL,
            `cust_advance_init` varchar(50) DEFAULT NULL,
            `invoice_view` int(5) DEFAULT NULL COMMENT '1=Standard,2=Indian GST',
            `sms_status` int(1) DEFAULT NULL COMMENT '1=Enable 0=Disable',
            `status` int(1) DEFAULT NULL,
            `language_id` int(5) DEFAULT NULL,
            `currency_id` int(5) DEFAULT NULL,
            `currency_placement` varchar(50) DEFAULT NULL,
            `timezone` varchar(50) DEFAULT NULL,
            `date_format` varchar(50) DEFAULT NULL,
            `time_format` int(5) DEFAULT NULL,
            `sales_discount` double(20,4) DEFAULT NULL,
            `currencysymbol_id` int(5) DEFAULT NULL,
            `regno_key` varchar(50) DEFAULT NULL,
            `fav_icon` text DEFAULT NULL,
            `purchase_code` text DEFAULT NULL,
            `change_return` int(2) DEFAULT NULL,
            `sales_invoice_format_id` int(5) DEFAULT NULL,
            `pos_invoice_format_id` int(5) DEFAULT NULL,
            `sales_invoice_footer_text` text DEFAULT NULL,
            `round_off` int(1) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `quotation_init` varchar(50) DEFAULT NULL,
            `decimals` int(1) DEFAULT 2,
            `money_transfer_init` varchar(50) DEFAULT NULL,
            `sales_payment_init` varchar(50) DEFAULT NULL,
            `sales_return_payment_init` varchar(50) DEFAULT NULL,
            `purchase_payment_init` varchar(50) DEFAULT NULL,
            `purchase_return_payment_init` varchar(50) DEFAULT NULL,
            `expense_payment_init` varchar(50) DEFAULT NULL,
            `current_subscriptionlist_id` int(10) DEFAULT 0,
            `smtp_host` varchar(250) DEFAULT NULL,
            `smtp_port` varchar(250) DEFAULT NULL,
            `smtp_user` varchar(250) DEFAULT NULL,
            `smtp_pass` varchar(250) DEFAULT NULL,
            `smtp_status` int(1) DEFAULT 0,
            `sms_url` text DEFAULT NULL,
            `user_id` int(5) NOT NULL,
            `mrp_column` int(1) DEFAULT 0,
            `invoice_terms` text DEFAULT NULL,
            `previous_balance_bit` int(1) DEFAULT 1 COMMENT '1=Show, 0=Hide - Shows on sales invoice',
            `qty_decimals` int(5) DEFAULT 2,
            `signature` text DEFAULT NULL,
            `show_signature` int(1) DEFAULT 0,
            `t_and_c_status` int(1) DEFAULT 1 COMMENT '1=Show, 0=Hide - Shows on sales invoice',
            `t_and_c_status_pos` int(1) DEFAULT 1,
            `number_to_words` varchar(250) DEFAULT 'Default',
            `default_account_id` int(10) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 66⃣ Table: orabooks_db_stripe
        $table66 = $wpdb->prefix . 'orabooks_db_stripe';
        $sql66 = "CREATE TABLE {$table66} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `sandbox` int(1) DEFAULT NULL,
            `publishable_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `api_secret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `updated_at` date DEFAULT NULL,
            `updated_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 67⃣ Table: orabooks_db_stripepayments
        $table67 = $wpdb->prefix . 'orabooks_db_stripepayments';
        $sql67 = "CREATE TABLE {$table67} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `product_id` int(11) NOT NULL,
            `buyer_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `buyer_email` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `paid_amount` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `paid_amount_currency` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `txn_id` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `payment_status` varchar(25) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
            `created` datetime NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 68⃣ Table: orabooks_db_subscription
        $table68 = $wpdb->prefix . 'orabooks_db_subscription';
        $sql68 = "CREATE TABLE {$table68} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `payment_id` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `package_id` int(5) DEFAULT NULL,
            `package_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `package_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `subscription_date` date DEFAULT NULL,
            `expire_date` date DEFAULT NULL,
            `trial_days` int(10) DEFAULT NULL,
            `max_users` int(10) DEFAULT NULL,
            `max_warehouses` int(10) DEFAULT NULL,
            `max_items` int(10) DEFAULT NULL,
            `max_invoices` int(10) DEFAULT NULL,
            `payment_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `txn_id` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `payment_gross` double(10,2) DEFAULT NULL,
            `currency_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `payer_email` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `payment_status` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `package_status` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `payment_type` varchar(250) DEFAULT NULL COMMENT 'manual subscription only',
            `package_count` int(10) DEFAULT NULL COMMENT 'manual subscription only',
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 69⃣ Table: orabooks_db_suppliers
        $table69 = $wpdb->prefix . 'orabooks_db_suppliers';
        $sql69 = "CREATE TABLE {$table69} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL COMMENT 'Use to create supplier Code',
            `supplier_code` varchar(20) DEFAULT NULL,
            `supplier_name` varchar(50) DEFAULT NULL,
            `mobile` varchar(15) DEFAULT NULL,
            `phone` varchar(15) DEFAULT NULL,
            `email` varchar(50) DEFAULT NULL,
            `gstin` varchar(100) DEFAULT NULL,
            `tax_number` varchar(50) DEFAULT NULL,
            `vatin` varchar(100) DEFAULT NULL,
            `opening_balance` double(20,4) DEFAULT NULL,
            `purchase_due` double(20,4) DEFAULT NULL,
            `purchase_return_due` double(20,4) DEFAULT NULL,
            `country_id` varchar(50) DEFAULT NULL,
            `state_id` varchar(50) DEFAULT NULL,
            `city` varchar(50) DEFAULT NULL,
            `postcode` varchar(10) DEFAULT NULL,
            `address` varchar(250) DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(30) DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 70⃣ Table: orabooks_db_supplier_payments
        $table70 = $wpdb->prefix . 'orabooks_db_supplier_payments';
        $sql70 = "CREATE TABLE {$table70} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `purchasepayment_id` int(5) DEFAULT NULL,
            `supplier_id` int(5) DEFAULT NULL,
            `payment_date` date DEFAULT NULL,
            `payment_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `payment` double(10,2) DEFAULT NULL,
            `payment_note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_ip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `system_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_time` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_date` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `created_by` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 71⃣ Table: orabooks_db_tax
        $table71 = $wpdb->prefix . 'orabooks_db_tax';
        $sql71 = "CREATE TABLE {$table71} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `tax_name` varchar(50) DEFAULT NULL,
            `tax` double(20,4) DEFAULT NULL,
            `group_bit` int(1) DEFAULT NULL COMMENT '1=Yes, 0=No',
            `subtax_ids` varchar(10) DEFAULT NULL COMMENT 'Tax groups IDs',
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 72⃣ Table: orabooks_db_timezone
        $table72 = $wpdb->prefix . 'orabooks_db_timezone';
        $sql72 = "CREATE TABLE {$table72} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `timezone` varchar(100) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 73⃣ Table: orabooks_db_twilio
        $table73 = $wpdb->prefix . 'orabooks_db_twilio';
        $sql73 = "CREATE TABLE {$table73} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `account_sid` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `auth_token` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `twilio_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
            `status` int(1) DEFAULT 0,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 74⃣ Table: orabooks_db_units
        $table74 = $wpdb->prefix . 'orabooks_db_units';
        $sql74 = "CREATE TABLE {$table74} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `unit_name` varchar(50) DEFAULT NULL,
            `description` mediumtext DEFAULT NULL,
            `company_id` int(5) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // 75⃣ Table: orabooks_db_quotationitems
        $table75 = $wpdb->prefix . 'orabooks_db_quotationitems';
        $sql75 = "CREATE TABLE {$table75} (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `quotation_id` int(5) DEFAULT NULL,
            `quotation_status` varchar(50) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            `quotation_qty` double(20,2) DEFAULT NULL,
            `price_per_unit` double(20,4) DEFAULT NULL,
            `tax_type` varchar(50) DEFAULT NULL,
            `tax_id` int(5) DEFAULT NULL,
            `tax_amt` double(20,4) DEFAULT NULL,
            `discount_type` varchar(50) DEFAULT NULL,
            `discount_input` double(20,4) DEFAULT NULL,
            `discount_amt` double(20,4) DEFAULT NULL,
            `unit_total_cost` double(20,4) DEFAULT NULL,
            `total_cost` double(20,4) DEFAULT NULL,
            `status` int(1) DEFAULT 1,
            `seller_points` double(20,2) DEFAULT 0.00,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB {$charset_collate};";
        
        // Run dbDelta to safely create or update
        dbDelta($sql1);
        dbDelta($sql2);
        dbDelta($sql3);
        dbDelta($sql4);
        dbDelta($sql5);
        dbDelta($sql6);
        dbDelta($sql7);
        dbDelta($sql8);
        dbDelta($sql9);
        dbDelta($sql10);
        dbDelta($sql11);
        dbDelta($sql12);
        dbDelta($sql13);
        dbDelta($sql14);
        dbDelta($sql15);
        dbDelta($sql41);
        dbDelta($sql42);
        dbDelta($sql43);
        dbDelta($sql44);
        dbDelta($sql45);
        dbDelta($sql46);
        dbDelta($sql47);
        dbDelta($sql48);
        dbDelta($sql49);
        dbDelta($sql50);
        dbDelta($sql51);
        dbDelta($sql52);
        dbDelta($sql53);
        dbDelta($sql54);
        dbDelta($sql55);
        dbDelta($sql56);
        dbDelta($sql57);
        dbDelta($sql58);
        dbDelta($sql59);
        dbDelta($sql60);
        dbDelta($sql61);
        dbDelta($sql62);
        dbDelta($sql63);
        dbDelta($sql64);
        dbDelta($sql65);
        dbDelta($sql66);
        dbDelta($sql67);
        dbDelta($sql68);
        dbDelta($sql69);
        dbDelta($sql70);
        dbDelta($sql71);
        dbDelta($sql72);
        dbDelta($sql73);
        dbDelta($sql74);
        dbDelta($sql75);
    }
    
    /** ✅ Drop tables on plugin deactivation */
    public static function drop_tables() {
        global $wpdb;
        
        $tables = [
            $wpdb->prefix . 'orabooks_db_users',
            $wpdb->prefix . 'orabooks_db_userswarehouses',
            $wpdb->prefix . 'orabooks_db_variants',
            $wpdb->prefix . 'orabooks_db_warehouse',
            $wpdb->prefix . 'orabooks_db_warehouseitems',
            $wpdb->prefix . 'orabooks_temp_holdinvoice',
            $wpdb->prefix . 'orabooks_ac_accounts',
            $wpdb->prefix . 'orabooks_ac_moneydeposits',
            $wpdb->prefix . 'orabooks_ac_moneytransfer',
            $wpdb->prefix . 'orabooks_ac_transactions',
            $wpdb->prefix . 'orabooks_ci_sessions',
            $wpdb->prefix . 'orabooks_db_bankdetails',
            $wpdb->prefix . 'orabooks_db_brands',
            $wpdb->prefix . 'orabooks_db_category',
            $wpdb->prefix . 'orabooks_db_cobpayments',
            $wpdb->prefix . 'orabooks_db_company',
            $wpdb->prefix . 'orabooks_db_country',
            $wpdb->prefix . 'orabooks_db_coupons',
            $wpdb->prefix . 'orabooks_db_currency',
            $wpdb->prefix . 'orabooks_db_custadvance',
            $wpdb->prefix . 'orabooks_db_customers',
            $wpdb->prefix . 'orabooks_db_customer_coupons',
            $wpdb->prefix . 'orabooks_db_customer_payments',
            $wpdb->prefix . 'orabooks_db_emailtemplates',
            $wpdb->prefix . 'orabooks_db_expense',
            $wpdb->prefix . 'orabooks_db_expense_category',
            $wpdb->prefix . 'orabooks_db_fivemojo',
            $wpdb->prefix . 'orabooks_db_hold',
            $wpdb->prefix . 'orabooks_db_holditems',
            $wpdb->prefix . 'orabooks_db_instamojo',
            $wpdb->prefix . 'orabooks_db_instamojopayments',
            $wpdb->prefix . 'orabooks_db_items',
            $wpdb->prefix . 'orabooks_db_languages',
            $wpdb->prefix . 'orabooks_db_package',
            $wpdb->prefix . 'orabooks_db_paymenttypes',
            $wpdb->prefix . 'orabooks_db_paypal',
            $wpdb->prefix . 'orabooks_db_paypalpaylog',
            $wpdb->prefix . 'orabooks_db_permissions',
            $wpdb->prefix . 'orabooks_db_purchase',
            $wpdb->prefix . 'orabooks_db_purchaseitems',
            $wpdb->prefix . 'orabooks_db_purchaseitemsreturn',
            $wpdb->prefix . 'orabooks_db_purchasepayments',
            $wpdb->prefix . 'orabooks_db_purchasepaymentsreturn',
            $wpdb->prefix . 'orabooks_db_purchasereturn',
            $wpdb->prefix . 'orabooks_db_quotation',
            $wpdb->prefix . 'orabooks_db_quotationitems',
            $wpdb->prefix . 'orabooks_db_roles',
            $wpdb->prefix . 'orabooks_db_sales',
            $wpdb->prefix . 'orabooks_db_salesitems',
            $wpdb->prefix . 'orabooks_db_salesitemsreturn',
            $wpdb->prefix . 'orabooks_db_salespayments',
            $wpdb->prefix . 'orabooks_db_salespaymentsreturn',
            $wpdb->prefix . 'orabooks_db_salesreturn',
            $wpdb->prefix . 'orabooks_db_shippingaddress',
            $wpdb->prefix . 'orabooks_db_sitesettings',
            $wpdb->prefix . 'orabooks_db_smsapi',
            $wpdb->prefix . 'orabooks_db_smstemplates',
            $wpdb->prefix . 'orabooks_db_sobpayments',
            $wpdb->prefix . 'orabooks_db_states',
            $wpdb->prefix . 'orabooks_db_stockadjustment',
            $wpdb->prefix . 'orabooks_db_stockadjustmentitems',
            $wpdb->prefix . 'orabooks_db_stockentry',
            $wpdb->prefix . 'orabooks_db_stocktransfer',
            $wpdb->prefix . 'orabooks_db_stocktransferitems',
            $wpdb->prefix . 'orabooks_db_store',
            $wpdb->prefix . 'orabooks_db_stripe',
            $wpdb->prefix . 'orabooks_db_stripepayments',
            $wpdb->prefix . 'orabooks_db_subscription',
            $wpdb->prefix . 'orabooks_db_suppliers',
            $wpdb->prefix . 'orabooks_db_supplier_payments',
            $wpdb->prefix . 'orabooks_db_tax',
            $wpdb->prefix . 'orabooks_db_timezone',
            $wpdb->prefix . 'orabooks_db_twilio',
            $wpdb->prefix . 'orabooks_db_units',
        ];
        
        foreach ($tables as $table) {
            $wpdb->query("DROP TABLE IF EXISTS $table");
        }
    }
}
