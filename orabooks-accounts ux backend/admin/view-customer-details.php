<?php
/**
 * View Customer Details
 * File: view-customer-details.php
 * Table: wp_orabooks_db_customers
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

class OraBooks_View_Customer_Details {
    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_customers';
        
        // Get customer ID from URL
        $customer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$customer_id) {
            echo '<div class="notice notice-error"><p>❌ Invalid customer ID.</p></div>';
            return;
        }
        ob_start();
        // Fetch customer record
        $customer = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $customer_id));
        if (!$customer) {
            echo '<div class="notice notice-error"><p>❌ Customer not found.</p></div>';
            return;
        }
        ob_end_clean();
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">
                <span class="dashicons dashicons-id"></span> Customer Details
            </h1>
            <a href="?page=orabooks-view-customers" class="page-title-action">← Back to Customers</a>
            <hr />

            <div class="orabooks-customer-container">
                <!-- LEFT COLUMN -->
                <div class="orabooks-box">
                    <h2><span class="dashicons dashicons-admin-users"></span> Basic Information</h2>
                    <table class="widefat ">
                        <tbody>
                            <tr><th>Customer ID</th><td>#<?php echo esc_html($customer->id); ?></td></tr>
                            <tr><th>Customer Name</th><td><strong><?php echo esc_html($customer->customer_name); ?></strong></td></tr>
                            <tr><th>Mobile</th><td><?php echo esc_html($customer->mobile); ?></td></tr>
                            <tr><th>Email</th><td><?php echo esc_html($customer->email); ?></td></tr>
                            <tr><th>Phone</th><td><?php echo esc_html($customer->phone); ?></td></tr>
                            <tr><th>GST Number</th><td><?php echo esc_html($customer->gstin); ?></td></tr>
                            <tr><th>Tax Number</th><td><?php echo esc_html($customer->tax_number); ?></td></tr>
                            <tr><th>Credit Limit</th><td><?php echo esc_html(number_format($customer->credit_limit, 2)); ?></td></tr>
                            <tr><th>Previous Due</th><td><?php echo esc_html(number_format($customer->opening_balance, 2)); ?></td></tr>
                            <tr><th>Price Level</th><td><?php echo esc_html($customer->price_level_type . ' ' . $customer->price_level . '%'); ?></td></tr>
                            <tr><th>Status</th>
                                <td>
                                    <?php echo $customer->status ? '<span class="status-active">Active</span>' : '<span class="status-inactive">Inactive</span>'; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="orabooks-box">
                    <h2><span class="dashicons dashicons-location"></span> Billing Address</h2>
                    <table class="widefat ">
                        <tbody>
                            <tr><th>Country</th><td><?php echo esc_html($customer->country_id); ?></td></tr>
                            <tr><th>State</th><td><?php echo esc_html($customer->state_id); ?></td></tr>
                            <tr><th>City</th><td><?php echo esc_html($customer->city); ?></td></tr>
                            <tr><th>Postcode</th><td><?php echo esc_html($customer->postcode); ?></td></tr>
                            <tr><th>Address</th><td><?php echo nl2br(esc_html($customer->address)); ?></td></tr>
                            <tr><th>Location Link</th><td>
                                <?php if (!empty($customer->location_link)) : ?>
                                    <a href="<?php echo esc_url($customer->location_link); ?>" target="_blank">View on Map</a>
                                <?php endif; ?>
                            </td></tr>
                        </tbody>
                    </table>

                    <h2 style="margin-top:20px;"><span class="dashicons dashicons-admin-site"></span> Shipping Address</h2>
                    <table class="widefat ">
                        <tbody>
                            <tr><th>Country</th><td><?php echo esc_html($customer->ship_country_id); ?></td></tr>
                            <tr><th>State</th><td><?php echo esc_html($customer->ship_state_id); ?></td></tr>
                            <tr><th>City</th><td><?php echo esc_html($customer->ship_city); ?></td></tr>
                            <tr><th>Postcode</th><td><?php echo esc_html($customer->ship_postcode); ?></td></tr>
                            <tr><th>Address</th><td><?php echo nl2br(esc_html($customer->ship_address)); ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="orabooks-extra-box">
                <h2><span class="dashicons dashicons-media-default"></span> Additional Info</h2>
                <table class="widefat ">
                    <tbody>
                        <tr><th>System IP</th><td><?php echo esc_html($customer->system_ip); ?></td></tr>
                        <tr><th>System Name</th><td><?php echo esc_html($customer->system_name); ?></td></tr>
                        <tr><th>Created By (User ID)</th><td><?php echo esc_html($customer->created_by); ?></td></tr>
                        <tr><th>Created Date</th><td><?php echo esc_html($customer->created_date); ?></td></tr>
                        <tr><th>Created Time</th><td><?php echo esc_html($customer->created_time); ?></td></tr>
                        <?php if (!empty($customer->attachment_1)) : ?>
                            <tr><th>Attachment</th><td><a href="<?php echo esc_url($customer->attachment_1); ?>" target="_blank">View Attachment</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <style>
            .orabooks-customer-container {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                margin-top: 20px;
            }
            .orabooks-box {
                flex: 1;
                min-width: 450px;
                background: #fff;
                border: 1px solid #ccd0d4;
                border-radius: 6px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.05);
                padding: 15px 20px;
            }
            .orabooks-box h2 {
                font-size: 16px;
                border-bottom: 1px solid #eee;
                padding-bottom: 6px;
                margin-top: 0;
                color: #0073aa;
            }
            .widefat.fixed th {
                width: 180px;
                background: #f9f9f9;
                color: #333;
            }
            .widefat.fixed td {
                background: #fff;
            }
            .status-active {
                background: #46b450;
                color: #fff;
                padding: 3px 8px;
                border-radius: 4px;
                font-size: 12px;
            }
            .status-inactive {
                background: #dc3232;
                color: #fff;
                padding: 3px 8px;
                border-radius: 4px;
                font-size: 12px;
            }
            .orabooks-extra-box {
                margin-top: 25px;
                background: #fff;
                padding: 15px 20px;
                border: 1px solid #ccd0d4;
                border-radius: 6px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            }
        </style>
        <?php
    }
}
?>