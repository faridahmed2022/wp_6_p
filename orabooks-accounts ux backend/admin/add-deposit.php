<?php
if (!defined('ABSPATH')) {
    exit;
}

class OraBooks_Add_Deposit {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_ac_moneydeposits';
        $accounts_table = $wpdb->prefix . 'orabooks_ac_accounts';

        // Handle Form Submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['orabooks_add_deposit_nonce'])) {
            if (!wp_verify_nonce($_POST['orabooks_add_deposit_nonce'], 'orabooks_add_deposit')) {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            } else {
                // Sanitize and Validate Inputs
                $deposit_date = sanitize_text_field($_POST['deposit_date']);
                $reference_no = sanitize_text_field($_POST['reference_no']);
                $debit_account_id = intval($_POST['debit_account_id']);
                $credit_account_id = intval($_POST['credit_account_id']);
                $amount = floatval($_POST['amount']);
                $note = sanitize_textarea_field($_POST['note']);

                if (empty($deposit_date) || empty($debit_account_id) || empty($credit_account_id) || empty($amount)) {
                    echo '<div class="notice notice-error"><p>Please fill in all required fields.</p></div>';
                } else {
                    // Insert into Database
                    $current_user = wp_get_current_user();
                    $data = [
                        'store_id'  => 1,
                        'deposit_date' => $deposit_date,
                        'reference_no' => $reference_no,
                        'debit_account_id' => $debit_account_id,
                        'credit_account_id' => $credit_account_id,
                        'amount' => $amount,
                        'note' => $note,
                        'created_by' => $current_user->user_login,
                        'created_date' => current_time('Y-m-d'),
                        'created_time' => current_time('H:i:s'),
                        'system_ip' => $_SERVER['REMOTE_ADDR'],
                        'status' => 1
                    ];
                    
                    $inserted = $wpdb->insert($table_name, $data, ['%d', '%s', '%s', '%d', '%d', '%f', '%s', '%s', '%s', '%s', '%s', '%d']);
                    
                    if ($inserted) {
                        echo '<div class="notice notice-success is-dismissible"><p>Deposit added successfully.</p></div>';
                        // Optional: Redirect to view page
                        // echo '<script>window.location.href="?page=orabooks-view-deposit";</script>';
                    } else {
                        echo '<div class="notice notice-error"><p>Failed to add deposit. Error: ' . $wpdb->last_error . '</p></div>';
                    }
                }
            }
        }

        // Fetch Accounts for Dropdowns
        $accounts = $wpdb->get_results("SELECT id, account_name FROM $accounts_table ORDER BY account_name ASC");
        ?>
        <div class="wrap orabooks-wrap">
            <h1 class="wp-heading-inline">Add Deposit</h1>
            <a href="?page=orabooks-view-deposit" class="button button-secondary" style="vertical-align: super;">Back to List</a>
            <hr />

            <form method="POST" action="" class="orabooks-form" style="max-width: 600px; margin-top: 20px;">
                <?php wp_nonce_field('orabooks_add_deposit', 'orabooks_add_deposit_nonce'); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="deposit_date">Deposit Date <span class="required">*</span></label></th>
                        <td>
                            <input type="date" name="deposit_date" id="deposit_date" class="regular-text" required value="<?php echo current_time('Y-m-d'); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="reference_no">Reference No.</label></th>
                        <td>
                            <input type="text" name="reference_no" id="reference_no" class="regular-text">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="debit_account_id">Debit Account <span class="required">*</span></label></th>
                        <td>
                            <select name="debit_account_id" id="debit_account_id" class="regular-text" required>
                                <option value="">Select Debit Account</option>
                                <?php foreach ($accounts as $account) : ?>
                                    <option value="<?php echo esc_attr($account->id); ?>"><?php echo esc_html($account->account_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="credit_account_id">Credit Account <span class="required">*</span></label></th>
                        <td>
                            <select name="credit_account_id" id="credit_account_id" class="regular-text" required>
                                <option value="">Select Credit Account</option>
                                <?php foreach ($accounts as $account) : ?>
                                    <option value="<?php echo esc_attr($account->id); ?>"><?php echo esc_html($account->account_name); ?></option>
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
                        <th scope="row"><label for="note">Note</label></th>
                        <td>
                            <textarea name="note" id="note" class="regular-text" rows="4"></textarea>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <input type="submit" name="submit_deposit" id="submit_deposit" class="button button-primary" value="Save Deposit">
                </p>
            </form>
        </div>
        <?php
    }
}
