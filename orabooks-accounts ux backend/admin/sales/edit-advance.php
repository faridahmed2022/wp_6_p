<?php
if (!defined('ABSPATH')) {
    exit;
}

class OraBooks_Edit_Advance {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_custadvance';
        $customers_table = $wpdb->prefix . 'orabooks_db_customers';
        $payment_types_table = $wpdb->prefix . 'orabooks_db_paymenttypes';

        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $advance = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));

        if (!$advance) {
            echo '<div class="notice notice-error"><p>Advance record not found.</p></div>';
            return;
        }

        // Handle Form Submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['orabooks_edit_advance_nonce'])) {
            if (!wp_verify_nonce($_POST['orabooks_edit_advance_nonce'], 'orabooks_edit_advance')) {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            } else {
                // Sanitize and Validate Inputs
                $advance_date = sanitize_text_field($_POST['advance_date']);
                $customer_id = intval($_POST['customer_id']);
                $amount = floatval($_POST['amount']);
                $payment_type = sanitize_text_field($_POST['payment_type']);
                $note = sanitize_textarea_field($_POST['note']);
                $status = intval($_POST['status']);

                if (empty($advance_date) || empty($customer_id) || empty($amount) || empty($payment_type)) {
                    echo '<div class="notice notice-error"><p>Please fill in all required fields.</p></div>';
                } else {
                    // Update Database
                    $data = [
                        'payment_date' => $advance_date,
                        'customer_id' => $customer_id,
                        'amount' => $amount,
                        'payment_type' => $payment_type,
                        'note' => $note,
                        'status' => $status
                    ];
                    
                    $updated = $wpdb->update($table_name, $data, ['id' => $id], ['%s', '%d', '%f', '%s', '%s', '%d'], ['%d']);
                    
                    if ($updated !== false) {
                        echo '<div class="notice notice-success is-dismissible"><p>Advance updated successfully.</p></div>';
                        // Refresh data
                        $advance = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
                    } else {
                        echo '<div class="notice notice-error"><p>Failed to update advance. Error: ' . $wpdb->last_error . '</p></div>';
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
            <h1 class="wp-heading-inline">Edit Advance</h1>
            <a href="?page=orabooks-advance-list" class="button button-secondary" style="vertical-align: super;">Back to List</a>
            <hr />

            <div class="orabooks-form-container">
                <form method="POST" action="" class="orabooks-form">
                    <?php wp_nonce_field('orabooks_edit_advance', 'orabooks_edit_advance_nonce'); ?>

                    <table class="form-table">
                        <tr>
                            <th scope="row"><label for="advance_date">Advance Date <span class="required">*</span></label></th>
                            <td>
                                <input type="date" name="advance_date" id="advance_date" class="regular-text" required value="<?php echo esc_attr($advance->payment_date); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="customer_id">Customer Name <span class="required">*</span></label></th>
                            <td>
                                <select name="customer_id" id="customer_id" class="regular-text" required>
                                    <option value="">Select Customer</option>
                                    <?php foreach ($customers as $customer) : ?>
                                        <option value="<?php echo esc_attr($customer->id); ?>" <?php selected($customer->id, $advance->customer_id); ?>>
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
                                <input type="number" name="amount" id="amount" class="regular-text" step="0.01" min="0" required value="<?php echo esc_attr($advance->amount); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="payment_type">Payment Type <span class="required">*</span></label></th>
                            <td>
                                <select name="payment_type" id="payment_type" class="regular-text" required>
                                    <option value="">Select Payment Type</option>
                                    <?php foreach ($payment_types as $type) : ?>
                                        <option value="<?php echo esc_attr($type->payment_type); ?>" <?php selected($type->payment_type, $advance->payment_type); ?>>
                                            <?php echo esc_html($type->payment_type); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="note">Note</label></th>
                            <td>
                                <textarea name="note" id="note" class="regular-text" rows="4"><?php echo esc_textarea($advance->note); ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="status">Status</label></th>
                            <td>
                                <select name="status" id="status" class="regular-text">
                                    <option value="1" <?php selected(1, $advance->status); ?>>Active</option>
                                    <option value="0" <?php selected(0, $advance->status); ?>>Inactive</option>
                                </select>
                            </td>
                        </tr>
                    </table>

                    <p class="submit">
                        <input type="submit" name="submit_advance" id="submit_advance" class="button button-primary" value="Update Advance">
                    </p>
                </form>
            </div>
        </div>
        <?php
    }
}
