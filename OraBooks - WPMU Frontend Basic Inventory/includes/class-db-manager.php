<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Frontend_Inventory_DB_Manager {

    public static function create_table() {
        global $wpdb;
        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

        $charset_collate = $wpdb->get_charset_collate();

        // Store Profile Table
        $table_store = $wpdb->prefix . 'orabooks_db_store';
        $sql = "CREATE TABLE $table_store (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_code varchar(50) DEFAULT NULL,
            store_name varchar(100) DEFAULT NULL,
            mobile varchar(55) DEFAULT NULL,
            email varchar(100) DEFAULT NULL,
            phone varchar(55) DEFAULT NULL,
            gst_no varchar(100) DEFAULT NULL,
            tax_number varchar(100) DEFAULT NULL,
            pan_no varchar(100) DEFAULT NULL,
            store_website varchar(100) DEFAULT NULL,
            bank_details mediumtext DEFAULT NULL,
            country varchar(100) DEFAULT NULL,
            state varchar(100) DEFAULT NULL,
            city varchar(100) DEFAULT NULL,
            postcode varchar(50) DEFAULT NULL,
            address mediumtext DEFAULT NULL,
            footer_text text DEFAULT NULL,
            store_logo text DEFAULT NULL,
            signature_image text DEFAULT NULL,
            show_signature int(1) DEFAULT 0,
            currency_id int(5) DEFAULT NULL,
            currency_placement varchar(50) DEFAULT 'before',
            timezone varchar(100) DEFAULT NULL,
            date_format varchar(50) DEFAULT 'd-m-Y',
            time_format varchar(50) DEFAULT '12',
            decimals int(5) DEFAULT 2,
            qty_decimals int(5) DEFAULT 2,
            default_sales_discount double(10,2) DEFAULT 0.00,
            sales_invoice_format_id varchar(50) DEFAULT 'Standard',
            pos_invoice_format_id varchar(50) DEFAULT 'Standard',
            invoice_terms text DEFAULT NULL,
            total_items int(10) DEFAULT 0,
            language_id varchar(50) DEFAULT 'en',
            category_init varchar(50) DEFAULT 'CAT',
            supplier_init varchar(50) DEFAULT 'SUP',
            purchase_return_init varchar(50) DEFAULT 'PR',
            sales_init varchar(50) DEFAULT 'SL',
            expense_init varchar(50) DEFAULT 'EXP',
            quotation_init varchar(50) DEFAULT 'QT',
            sales_payment_init varchar(50) DEFAULT 'SP',
            purchase_payment_init varchar(50) DEFAULT 'PP',
            expense_payment_init varchar(50) DEFAULT 'EP',
            item_init varchar(50) DEFAULT 'IT',
            purchase_init varchar(50) DEFAULT 'PO',
            customer_init varchar(50) DEFAULT 'CUST',
            sales_return_init varchar(50) DEFAULT 'SR',
            accounts_init varchar(50) DEFAULT 'ACC',
            money_transfer_init varchar(50) DEFAULT 'MT',
            sales_return_payment_init varchar(50) DEFAULT 'SRP',
            purchase_return_payment_init varchar(50) DEFAULT 'PRP',
            cust_advance_init varchar(50) DEFAULT 'AD',
            sales_description text DEFAULT NULL,
            round_off int(1) DEFAULT 0,
            default_account_id int(5) DEFAULT NULL,
            sales_discount double(20,2) DEFAULT NULL,
            mrp_column int(11) DEFAULT 0,
            show_paid_change_pos int(1) DEFAULT 0,
            previous_balance_bit int(1) DEFAULT 0,
            number_to_words varchar(20) DEFAULT 'Indian',
            t_and_c_status text DEFAULT NULL,
            created_time varchar(50) DEFAULT NULL,
            created_date date DEFAULT NULL,
            created_by varchar(50) DEFAULT NULL,
            system_ip varchar(50) DEFAULT NULL,
            system_name varchar(100) DEFAULT NULL,
            status int(1) DEFAULT 1,
            PRIMARY KEY  (id)
        ) $charset_collate;";



        // Warehouse Table
        $table_warehouse = $wpdb->prefix . 'orabooks_db_warehouse';
        $sql_warehouse = "CREATE TABLE $table_warehouse (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            warehouse_type varchar(50) DEFAULT 'custom',
            warehouse_name varchar(100) DEFAULT NULL,
            mobile varchar(50) DEFAULT NULL,
            email varchar(100) DEFAULT NULL,
            status int(1) DEFAULT 1,
            created_date datetime DEFAULT '0000-00-00 00:00:00',
            PRIMARY KEY  (id)
        ) $charset_collate;";



        // Items Table
        $table_items = $wpdb->prefix . 'orabooks_db_items';
        $sql_items = "CREATE TABLE $table_items (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(11) DEFAULT NULL,
            `count_id` int(10) DEFAULT NULL,
            `item_code` varchar(50) DEFAULT NULL,
            `item_name` varchar(100) DEFAULT NULL,
            `category_id` int(10) DEFAULT NULL,
            `sku` varchar(50) DEFAULT NULL,
            `hsn` varchar(50) DEFAULT NULL,
            `sac` varchar(50) DEFAULT NULL,
            `unit_id` int(10) DEFAULT NULL,
            `alert_qty` double(20,2) DEFAULT NULL,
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
            `item_type` varchar(50) DEFAULT NULL,
            `parent_id` int(5) DEFAULT NULL,
            `variant_id` int(5) DEFAULT NULL,
            `child_bit` int(1) DEFAULT 0,
            `mrp` double(20,4) DEFAULT NULL,
            `warehouse_id` int(11) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Combine SQLs
        $sql .= $sql_warehouse;
        $sql .= $sql_items;

        // Customers Table
        $table_customers = $wpdb->prefix . 'orabooks_db_customers';
        $sql .= "CREATE TABLE $table_customers (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            count_id int(10) DEFAULT NULL,
            customer_code varchar(50) DEFAULT NULL,
            customer_name varchar(100) DEFAULT NULL,
            mobile varchar(55) DEFAULT NULL,
            email varchar(100) DEFAULT NULL,
            phone varchar(55) DEFAULT NULL,
            gstin varchar(100) DEFAULT NULL,
            tax_number varchar(100) DEFAULT NULL,
            credit_limit double(20,2) DEFAULT NULL,
            opening_balance double(20,2) DEFAULT NULL,
            country_id varchar(100) DEFAULT NULL,
            state_id varchar(100) DEFAULT NULL,
            city varchar(100) DEFAULT NULL,
            postcode varchar(50) DEFAULT NULL,
            address text DEFAULT NULL,
            ship_country_id varchar(100) DEFAULT NULL,
            ship_state_id varchar(100) DEFAULT NULL,
            ship_city varchar(100) DEFAULT NULL,
            ship_postcode varchar(50) DEFAULT NULL,
            ship_address text DEFAULT NULL,
            location_link text DEFAULT NULL,
            attachment_1 text DEFAULT NULL,
            price_level_type varchar(50) DEFAULT 'Increase',
            price_level double(20,2) DEFAULT NULL,
            created_date date DEFAULT NULL,
            created_time varchar(50) DEFAULT NULL,
            created_by varchar(50) DEFAULT NULL,
            system_ip varchar(50) DEFAULT NULL,
            system_name varchar(100) DEFAULT NULL,
            status int(1) DEFAULT 1,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Suppliers Table
        $table_suppliers = $wpdb->prefix . 'orabooks_db_suppliers';
        $sql .= "CREATE TABLE $table_suppliers (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            count_id int(10) DEFAULT NULL,
            supplier_code varchar(50) DEFAULT NULL,
            supplier_name varchar(100) DEFAULT NULL,
            mobile varchar(55) DEFAULT NULL,
            email varchar(100) DEFAULT NULL,
            phone varchar(55) DEFAULT NULL,
            gstin varchar(100) DEFAULT NULL,
            tax_number varchar(100) DEFAULT NULL,
            opening_balance double(20,2) DEFAULT NULL,
            country_id varchar(100) DEFAULT NULL,
            state_id varchar(100) DEFAULT NULL,
            city varchar(100) DEFAULT NULL,
            postcode varchar(50) DEFAULT NULL,
            address text DEFAULT NULL,
            created_date date DEFAULT NULL,
            created_time varchar(50) DEFAULT NULL,
            created_by varchar(50) DEFAULT NULL,
            system_ip varchar(50) DEFAULT NULL,
            system_name varchar(100) DEFAULT NULL,
            status int(1) DEFAULT 1,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Currency Table
        $table_currency = $wpdb->prefix . 'orabooks_db_currency';
        $sql .= "CREATE TABLE $table_currency (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            currency_name varchar(100) DEFAULT NULL,
            currency_code varchar(50) DEFAULT NULL,
            currency_symbol varchar(50) DEFAULT NULL,
            status int(1) DEFAULT 1,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Brands Table
        $table_brands = $wpdb->prefix . 'orabooks_db_brands';
        $sql .= "CREATE TABLE $table_brands (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            brand_code varchar(50) DEFAULT NULL,
            brand_name varchar(100) DEFAULT NULL,
            description mediumtext DEFAULT NULL,
            status int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Category Table
        $table_category = $wpdb->prefix . 'orabooks_db_category';
        $sql .= "CREATE TABLE $table_category (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            count_id int(10) DEFAULT NULL,
            category_code varchar(50) DEFAULT NULL,
            category_name varchar(100) DEFAULT NULL,
            description mediumtext DEFAULT NULL,
            company_id int(5) DEFAULT NULL,
            status int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Units Table
        $table_units = $wpdb->prefix . 'orabooks_db_units';
        $sql .= "CREATE TABLE $table_units (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            unit_name varchar(50) DEFAULT NULL,
            description mediumtext DEFAULT NULL,
            status int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Tax Table
        $table_tax = $wpdb->prefix . 'orabooks_db_tax';
        $sql .= "CREATE TABLE $table_tax (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            tax_name varchar(50) DEFAULT NULL,
            tax double(10,2) DEFAULT NULL,
            status int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Variants Table
        $table_variants = $wpdb->prefix . 'orabooks_db_variants';
        $sql .= "CREATE TABLE $table_variants (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            variant_code varchar(50) DEFAULT NULL,
            variant_name varchar(100) DEFAULT NULL,
            description mediumtext DEFAULT NULL,
            status int(1) DEFAULT 1,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Payment Types Table
        $table_paymenttypes = $wpdb->prefix . 'orabooks_db_paymenttypes';
        $sql .= "CREATE TABLE $table_paymenttypes (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            payment_type varchar(50) DEFAULT NULL,
            status int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Accounts Table
        $table_accounts = $wpdb->prefix . 'orabooks_ac_accounts';
        $sql .= "CREATE TABLE $table_accounts (
            id int(11) NOT NULL AUTO_INCREMENT,
            count_id int(5) DEFAULT NULL,
            store_id int(5) DEFAULT NULL,
            parent_id int(5) DEFAULT NULL,
            sort_code varchar(100) DEFAULT NULL,
            account_name varchar(50) DEFAULT NULL,
            account_code varchar(50) DEFAULT NULL,
            balance double(20,4) DEFAULT NULL,
            note text DEFAULT NULL,
            created_by varchar(50) DEFAULT NULL,
            created_date date DEFAULT NULL,
            created_time varchar(50) DEFAULT NULL,
            system_ip varchar(50) DEFAULT NULL,
            system_name varchar(50) DEFAULT NULL,
            status int(1) DEFAULT NULL,
            delete_bit int(1) DEFAULT 0,
            account_selection_name varchar(50) DEFAULT NULL,
            paymenttypes_id int(1) DEFAULT NULL,
            customer_id int(5) DEFAULT NULL,
            supplier_id int(5) DEFAULT NULL,
            expense_id int(5) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Sales Table
        $table_sales = $wpdb->prefix . 'orabooks_db_sales';
        $sql .= "CREATE TABLE $table_sales (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            warehouse_id int(5) DEFAULT NULL,
            init_code varchar(100) DEFAULT NULL,
            count_id decimal(20,0) DEFAULT NULL,
            sales_code varchar(50) DEFAULT NULL,
            reference_no varchar(50) DEFAULT NULL,
            sales_date date DEFAULT NULL,
            due_date date DEFAULT NULL,
            sales_status varchar(50) DEFAULT NULL,
            customer_id int(5) DEFAULT NULL,
            other_charges_input double(20,2) DEFAULT NULL,
            other_charges_tax_id int(5) DEFAULT NULL,
            other_charges_amt double(20,2) DEFAULT NULL,
            discount_to_all_input double(20,2) DEFAULT NULL,
            discount_to_all_type varchar(50) DEFAULT NULL,
            tot_discount_to_all_amt double(20,2) DEFAULT NULL,
            subtotal double(20,2) DEFAULT NULL,
            round_off double(20,2) DEFAULT NULL,
            grand_total double(20,4) DEFAULT NULL,
            sales_note text DEFAULT NULL,
            payment_status varchar(50) DEFAULT NULL,
            paid_amount double(20,4) DEFAULT NULL,
            created_date date DEFAULT NULL,
            created_time varchar(50) DEFAULT NULL,
            created_by varchar(50) DEFAULT NULL,
            system_ip varchar(100) DEFAULT NULL,
            system_name varchar(100) DEFAULT NULL,
            company_id int(5) DEFAULT NULL,
            pos int(1) DEFAULT NULL,
            status int(1) DEFAULT NULL,
            return_bit int(1) DEFAULT NULL,
            customer_previous_due double(20,2) DEFAULT NULL,
            customer_total_due double(20,2) DEFAULT NULL,
            quotation_id int(5) DEFAULT NULL,
            coupon_id int(10) DEFAULT NULL,
            coupon_amt double(20,2) DEFAULT 0.00,
            invoice_terms text DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Sales Items Table
        $table_salesitems = $wpdb->prefix . 'orabooks_db_salesitems';
        $sql .= "CREATE TABLE $table_salesitems (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            sales_id int(5) DEFAULT NULL,
            sales_status varchar(50) DEFAULT NULL,
            item_id int(5) DEFAULT NULL,
            description text DEFAULT NULL,
            sales_qty double(20,2) DEFAULT NULL,
            price_per_unit double(20,4) DEFAULT NULL,
            tax_type varchar(50) DEFAULT NULL,
            tax_id int(5) DEFAULT NULL,
            tax_amt double(20,4) DEFAULT NULL,
            discount_type varchar(50) DEFAULT NULL,
            discount_input double(20,4) DEFAULT NULL,
            discount_amt double(20,4) DEFAULT NULL,
            unit_total_cost double(20,4) DEFAULT NULL,
            total_cost double(20,4) DEFAULT NULL,
            status int(5) DEFAULT NULL,
            seller_points double(20,2) DEFAULT 0.00,
            purchase_price double(20,3) DEFAULT 0.000,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Sales Payments Table
        $table_salespayments = $wpdb->prefix . 'orabooks_db_salespayments';
        $sql .= "CREATE TABLE $table_salespayments (
            id int(5) NOT NULL AUTO_INCREMENT,
            count_id int(5) DEFAULT NULL,
            payment_code varchar(50) DEFAULT NULL,
            store_id int(11) DEFAULT NULL,
            sales_id int(5) DEFAULT NULL,
            payment_date date DEFAULT NULL,
            payment_type varchar(50) DEFAULT NULL,
            payment double(20,4) DEFAULT NULL,
            payment_note text DEFAULT NULL,
            change_return double(20,4) DEFAULT NULL,
            system_ip varchar(50) DEFAULT NULL,
            system_name varchar(50) DEFAULT NULL,
            created_time varchar(50) DEFAULT NULL,
            created_date date DEFAULT NULL,
            created_by varchar(50) DEFAULT NULL,
            status int(1) DEFAULT NULL,
            account_id int(5) DEFAULT NULL,
            customer_id int(5) DEFAULT NULL,
            short_code varchar(50) DEFAULT NULL,
            advance_adjusted double(20,4) DEFAULT NULL,
            cheque_number varchar(100) DEFAULT NULL,
            cheque_period int(10) DEFAULT NULL,
            cheque_status varchar(100) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Purchase Table
        $table_purchase = $wpdb->prefix . 'orabooks_db_purchase';
        $sql .= "CREATE TABLE $table_purchase (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            warehouse_id int(5) DEFAULT NULL,
            count_id int(10) DEFAULT NULL,
            purchase_code varchar(50) DEFAULT NULL,
            reference_no varchar(50) DEFAULT NULL,
            purchase_date date DEFAULT NULL,
            purchase_status varchar(50) DEFAULT NULL,
            supplier_id int(5) DEFAULT NULL,
            other_charges_input double(20,4) DEFAULT NULL,
            other_charges_tax_id int(5) DEFAULT NULL,
            other_charges_amt double(20,4) DEFAULT NULL,
            discount_to_all_input double(20,4) DEFAULT NULL,
            discount_to_all_type varchar(50) DEFAULT NULL,
            tot_discount_to_all_amt double(20,4) DEFAULT NULL,
            subtotal double(20,4) DEFAULT NULL,
            round_off double(20,4) DEFAULT NULL,
            grand_total double(20,4) DEFAULT NULL,
            purchase_note text DEFAULT NULL,
            payment_status varchar(50) DEFAULT NULL,
            paid_amount double(20,4) DEFAULT NULL,
            created_date date DEFAULT NULL,
            created_time varchar(50) DEFAULT NULL,
            created_by varchar(50) DEFAULT NULL,
            system_ip varchar(100) DEFAULT NULL,
            system_name varchar(100) DEFAULT NULL,
            company_id int(5) DEFAULT NULL,
            status int(1) DEFAULT NULL,
            return_bit int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Purchase Items Table
        $table_purchaseitems = $wpdb->prefix . 'orabooks_db_purchaseitems';
        $sql .= "CREATE TABLE $table_purchaseitems (
            id int(5) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            purchase_id int(5) DEFAULT NULL,
            purchase_status varchar(50) DEFAULT NULL,
            item_id int(5) DEFAULT NULL,
            purchase_qty double(20,2) DEFAULT NULL,
            price_per_unit double(20,4) DEFAULT NULL,
            tax_type varchar(50) DEFAULT NULL,
            tax_id int(5) DEFAULT NULL,
            tax_amt double(20,4) DEFAULT NULL,
            discount_type varchar(50) DEFAULT NULL,
            discount_input double(20,4) DEFAULT NULL,
            discount_amt double(20,4) DEFAULT NULL,
            unit_total_cost double(20,4) DEFAULT NULL,
            total_cost double(20,4) DEFAULT NULL,
            profit_margin_per double(20,4) DEFAULT NULL,
            unit_sales_price double(20,4) DEFAULT NULL,
            status int(5) DEFAULT NULL,
            description text DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        // 42. Purchase Payments Table
        $table_purchasepayments = $wpdb->prefix . 'orabooks_db_purchasepayments';
        $sql_purchasepayments = "CREATE TABLE $table_purchasepayments (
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
        ) $charset_collate;";
        dbDelta($sql_purchasepayments);

       // 60. Stock Adjustment Table
        $table_stockadjustment = $wpdb->prefix . 'orabooks_db_stockadjustment';
        $sql_stockadjustment = "CREATE TABLE $table_stockadjustment (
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
        ) $charset_collate;";
        dbDelta($sql_stockadjustment);

        // 61. Stock Adjustment Items Table
        $table_stockadjustmentitems = $wpdb->prefix . 'orabooks_db_stockadjustmentitems';
        $sql_stockadjustmentitems = "CREATE TABLE $table_stockadjustmentitems (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `warehouse_id` int(5) DEFAULT NULL,
            `adjustment_id` int(5) DEFAULT NULL,
            `item_id` int(5) DEFAULT NULL,
            `adjustment_qty` double(20,2) DEFAULT NULL,
            `status` int(5) DEFAULT NULL,
            `description` text DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";
        dbDelta($sql_stockadjustmentitems);

        // 63. Stock Transfer Table
        $table_stocktransfer = $wpdb->prefix . 'orabooks_db_stocktransfer';
        $sql_stocktransfer = "CREATE TABLE $table_stocktransfer (
            `id` int(5) NOT NULL AUTO_INCREMENT,
            `store_id` int(5) DEFAULT NULL,
            `to_store_id` int(11) DEFAULT NULL,
            `warehouse_from` int(5) DEFAULT NULL,
            `warehouse_to` int(5) DEFAULT NULL,
            `transfer_date` date DEFAULT NULL,
            `note` text DEFAULT NULL,
            `created_by` varchar(50) DEFAULT NULL,
            `created_date` date DEFAULT NULL,
            `created_time` varchar(50) DEFAULT NULL,
            `system_ip` varchar(50) DEFAULT NULL,
            `system_name` varchar(50) DEFAULT NULL,
            `status` int(1) DEFAULT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";
        dbDelta($sql_stocktransfer);

        // Stock Transfer Items
        $table_stock_transfer_items = $wpdb->prefix . 'orabooks_db_stocktransferitems';
        $sql_stock_transfer_items = "CREATE TABLE $table_stock_transfer_items (
            id int(11) NOT NULL AUTO_INCREMENT,
            stocktransfer_id int(11) NOT NULL,
            store_id int(11) DEFAULT NULL,
            warehouse_from int(11) DEFAULT NULL,
            warehouse_to int(11) DEFAULT NULL,
            item_id int(11) NOT NULL,
            transfer_qty double(20,2) NOT NULL,
            status int(1) DEFAULT 1,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        dbDelta( $sql_stock_transfer_items );

        // Warehouse Items Table
        $table_warehouse_items = $wpdb->prefix . 'orabooks_db_warehouseitems';
        $sql_warehouse_items = "CREATE TABLE $table_warehouse_items (
            id int(11) NOT NULL AUTO_INCREMENT,
            store_id int(11) DEFAULT NULL,
            warehouse_id int(11) DEFAULT NULL,
            item_id int(11) DEFAULT NULL,
            available_qty double(20,2) DEFAULT 0.00,
            PRIMARY KEY (id)
        ) $charset_collate;";
        dbDelta( $sql_warehouse_items );

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql ); 
        dbDelta( $sql_purchasepayments );
        dbDelta( $sql_stockadjustment );
        dbDelta( $sql_stockadjustmentitems );
        dbDelta( $sql_stocktransfer );
        dbDelta( $sql_stock_transfer_items );
        dbDelta( $sql_warehouse_items );
    }
}
