<?php
if (!defined('ABSPATH')) {
    exit;
}

class OraBooks_Add_Advance {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_custadvance';
        $customers_table = $wpdb->prefix . 'orabooks_db_customers';
        $payment_types_table = $wpdb->prefix . 'orabooks_db_paymenttypes';

        // Handle Form Submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['orabooks_add_advance_nonce'])) {
            if (!wp_verify_nonce($_POST['orabooks_add_advance_nonce'], 'orabooks_add_advance')) {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            } else {
                // Sanitize and Validate Inputs
                $advance_date = sanitize_text_field($_POST['advance_date']);
                $customer_id = intval($_POST['customer_id']);
                $amount = floatval($_POST['amount']);
                $payment_type = sanitize_text_field($_POST['payment_type']);
                $note = sanitize_textarea_field($_POST['note']);

                if (empty($advance_date) || empty($customer_id) || empty($amount) || empty($payment_type)) {
                    echo '<div class="notice notice-error"><p>Please fill in all required fields.</p></div>';
                } else {
                    // Insert into Database
                    $current_user = wp_get_current_user();
                    $data = [
                        'store_id'  => 1,
                        'payment_date' => $advance_date,
                        'customer_id' => $customer_id,
                        'amount' => $amount,
                        'payment_type' => $payment_type,
                        'note' => $note,
                        'created_by' => $current_user->user_login,
                        'created_date' => current_time('Y-m-d'),
                        'created_time' => current_time('H:i:s'),
                        'system_ip' => $_SERVER['REMOTE_ADDR'],
                        'status' => 1
                    ];
                    
                    $inserted = $wpdb->insert($table_name, $data, ['%d', '%s', '%d', '%f', '%s', '%s', '%s', '%s', '%s', '%s', '%d']);
                    
                    if ($inserted) {
                        echo '<div class="notice notice-success is-dismissible"><p>Advance added successfully.</p></div>';
                        // Optional: Redirect to list page
                        // echo '<script>window.location.href="?page=orabooks-advance-list";</script>';
                    } else {
                        echo '<div class="notice notice-error"><p>Failed to add advance. Error: ' . $wpdb->last_error . '</p></div>';
                    }
                }
            }
        }

        // Fetch Customers and Payment Types for Dropdowns
        $customers = $wpdb->get_results("SELECT id, customer_name, customer_code FROM $customers_table WHERE status = 1 ORDER BY customer_name ASC");
        $payment_types = $wpdb->get_results("SELECT id, payment_type FROM $payment_types_table WHERE status = 1 ORDER BY payment_type ASC");
        ?>
        <style>
            .orabooks-form-container {
                max-width: 700px;
                margin: 30px auto;
                background: #fff;
                border: 2px solid #0073aa;
                border-radius: 8px;
                padding: 30px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            .orabooks-form-container .form-table th {
                width: 200px;
                padding: 15px 10px;
            }
            .orabooks-form-container .form-table td {
                padding: 15px 10px;
            }
            .orabooks-form-container .submit {
                text-align: center;
                margin-top: 20px;
            }
            .required {
                color: #dc3232;
            }
        </style>
        
        <div class="wrap orabooks-wrap">
            <h1 class="wp-heading-inline">Add Advance</h1>
            <a href="?page=orabooks-advance-list" class="button button-secondary" style="vertical-align: super;">Back to List</a>
            <hr />

            <div class="orabooks-form-container">
                <form method="POST" action="" class="orabooks-form">
                    <?php wp_nonce_field('orabooks_add_advance', 'orabooks_add_advance_nonce'); ?>

                    <table class="form-table">
                        <tr>
                            <th scope="row"><label for="advance_date">Advance Date <span class="required">*</span></label></th>
                            <td>
                                <input type="date" name="advance_date" id="advance_date" class="regular-text" required value="<?php echo current_time('Y-m-d'); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="customer_id">Customer Name <span class="required">*</span></label></th>
                            <td>
                                <select name="customer_id" id="customer_id" class="regular-text" required>
                                    <option value="">Select Customer</option>
                                    <?php foreach ($customers as $customer) : ?>
                                        <option value="<?php echo esc_attr($customer->id); ?>">
                                            <?php echo esc_html($customer->customer_name); ?>
                                            <?php if (!empty($customer->customer_code)) : ?>
                                                (<?php echo esc_html($customer->customer_code); ?>)
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="amount">Amount <span class="required">*</span></label></th>
                            <td>
                                <input type="number" name="amount" id="amount" class="regular-text" step="0.01" min="0" required>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="payment_type">Payment Type <span class="required">*</span></label></th>
                            <td>
                                <select name="payment_type" id="payment_type" class="regular-text" required>
                                    <option value="">Select Payment Type</option>
                                    <?php foreach ($payment_types as $type) : ?>
                                        <option value="<?php echo esc_attr($type->payment_type); ?>">
                                            <?php echo esc_html($type->payment_type); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="note">Note</label></th>
                            <td>
                                <textarea name="note" id="note" class="regular-text" rows="4"></textarea>
                            </td>
                        </tr>
                    </table>

                    <p class="submit">
                        <input type="submit" name="submit_advance" id="submit_advance" class="button button-primary" value="Save Advance">
                    </p>
                </form>
            </div>
        </div>
        <?php
    }
}
