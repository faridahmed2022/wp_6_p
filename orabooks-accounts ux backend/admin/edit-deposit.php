<?php
if (!defined('ABSPATH')) {
    exit;
}

class OraBooks_Edit_Deposit {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_ac_moneydeposits';
        $accounts_table = $wpdb->prefix . 'orabooks_ac_accounts';

        // Get Deposit ID
        $deposit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($deposit_id === 0) {
            echo '<div class="notice notice-error"><p>Invalid Deposit ID.</p></div>';
            return;
        }

        // Handle Form Submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['orabooks_edit_deposit_nonce'])) {
            if (!wp_verify_nonce($_POST['orabooks_edit_deposit_nonce'], 'orabooks_edit_deposit')) {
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
                    // Update Database
                    $data = [
                        'deposit_date' => $deposit_date,
                        'reference_no' => $reference_no,
                        'debit_account_id' => $debit_account_id,
                        'credit_account_id' => $credit_account_id,
                        'amount' => $amount,
                        'note' => $note
                    ];

                    $updated = $wpdb->update($table_name, $data, ['id' => $deposit_id], ['%s', '%s', '%d', '%d', '%f', '%s'], ['%d']);

                    if ($updated !== false) {
                        echo '<div class="notice notice-success is-dismissible"><p>Deposit updated successfully.</p></div>';
                    } else {
                        echo '<div class="notice notice-error"><p>Failed to update deposit. Error: ' . $wpdb->last_error . '</p></div>';
                    }
                }
            }
        }

        // Fetch Existing Data
        $deposit = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $deposit_id));

        if (!$deposit) {
            echo '<div class="notice notice-error"><p>Deposit not found.</p></div>';
            return;
        }

        // Fetch Accounts for Dropdowns
        $accounts = $wpdb->get_results("SELECT id, account_name FROM $accounts_table ORDER BY account_name ASC");
        ?>
        <div class="wrap orabooks-wrap">
            <h1 class="wp-heading-inline">Edit Deposit</h1>
            <a href="?page=orabooks-view-deposit" class="button button-secondary" style="vertical-align: super;">Back to List</a>
            <hr />

            <form method="POST" action="" class="orabooks-form" style="max-width: 600px; margin-top: 20px;">
                <?php wp_nonce_field('orabooks_edit_deposit', 'orabooks_edit_deposit_nonce'); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="deposit_date">Deposit Date <span class="required">*</span></label></th>
                        <td>
                            <input type="date" name="deposit_date" id="deposit_date" class="regular-text" required value="<?php echo esc_attr($deposit->deposit_date); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="reference_no">Reference No.</label></th>
                        <td>
                            <input type="text" name="reference_no" id="reference_no" class="regular-text" value="<?php echo esc_attr($deposit->reference_no); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="debit_account_id">Debit Account <span class="required">*</span></label></th>
                        <td>
                            <select name="debit_account_id" id="debit_account_id" class="regular-text" required>
                                <option value="">Select Debit Account</option>
                                <?php foreach ($accounts as $account) : ?>
                                    <option value="<?php echo esc_attr($account->id); ?>" <?php selected($deposit->debit_account_id, $account->id); ?>><?php echo esc_html($account->account_name); ?></option>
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
                                    <option value="<?php echo esc_attr($account->id); ?>" <?php selected($deposit->credit_account_id, $account->id); ?>><?php echo esc_html($account->account_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="amount">Amount <span class="required">*</span></label></th>
                        <td>
                            <input type="number" name="amount" id="amount" class="regular-text" step="0.01" min="0" required value="<?php echo esc_attr($deposit->amount); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="note">Note</label></th>
                        <td>
                            <textarea name="note" id="note" class="regular-text" rows="4"><?php echo esc_textarea($deposit->note); ?></textarea>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <input type="submit" name="submit_deposit" id="submit_deposit" class="button button-primary" value="Update Deposit">
                </p>
            </form>
        </div>
        <?php
    }
}
