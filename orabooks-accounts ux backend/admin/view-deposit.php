<?php
if (!defined('ABSPATH')) {
    exit;
}

class OraBooks_View_Deposit {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_ac_moneydeposits';
        $accounts_table = $wpdb->prefix . 'orabooks_ac_accounts';
        // $users_table = $wpdb->prefix . 'orabooks_db_users';
        $users_table = $wpdb->prefix . 'users';

        // Handle Delete Action
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])) {
            $deposit_id = intval($_GET['id']);
            check_admin_referer('delete_deposit_' . $deposit_id);

            $deleted = $wpdb->delete($table_name, ['id' => $deposit_id], ['%d']);

            if ($deleted) {
                echo '<div class="notice notice-success is-dismissible"><p>Deposit deleted successfully.</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>Failed to delete deposit.</p></div>';
            }
        }

        // Fetch Filters Data
        $accounts = $wpdb->get_results("SELECT id, account_name FROM $accounts_table ORDER BY account_name ASC");
        // $users = $wpdb->get_results("SELECT id, username, first_name, last_name FROM $users_table ORDER BY username ASC");
        $users = $wpdb->get_results("SELECT ID, user_login FROM $users_table ORDER BY ID ASC");

        // Build Query with Filters
        $where = "WHERE 1=1";
        $params = [];

        if (!empty($_GET['deposit_date'])) {
            $where .= " AND m.deposit_date = %s";
            $params[] = sanitize_text_field($_GET['deposit_date']);
        }

        if (!empty($_GET['debit_account'])) {
            $where .= " AND m.debit_account_id = %d";
            $params[] = intval($_GET['debit_account']);
        }

        if (!empty($_GET['credit_account'])) {
            $where .= " AND m.credit_account_id = %d";
            $params[] = intval($_GET['credit_account']);
        }

        if (!empty($_GET['user_id'])) {
            // Assuming created_by stores the username or we join with user table. 
            // The schema says created_by is varchar(50). 
            // If it stores username:
            $user_info = get_userdata(intval($_GET['user_id']));
            if ($user_info) {
                 $where .= " AND m.created_by = %s"; // Adjust if created_by stores ID
                 $params[] = $user_info->user_login; // Or display_name
            }
             // Alternative: if created_by stores ID, use %d and $_GET['user_id']
             // Based on other tables, it seems to store a string name. 
             // Let's try to match loosely or if the user dropdown value is the name itself.
             // For safety, let's assume the dropdown sends the username if we use username as value, or we look it up.
             // Let's use the username as the value in the dropdown for simplicity if created_by is a string.
        }
        
        // Re-logic for User Filter:
        // If the dropdown submits a username string, we can use it directly.
        if (!empty($_GET['created_by'])) {
             $where .= " AND m.created_by = %s";
             $params[] = sanitize_text_field($_GET['created_by']);
        }


        $query = "SELECT m.*, 
                         da.account_name as debit_account_name, 
                         ca.account_name as credit_account_name 
                  FROM {$table_name} m
                  LEFT JOIN {$accounts_table} da ON m.debit_account_id = da.id
                  LEFT JOIN {$accounts_table} ca ON m.credit_account_id = ca.id
                  $where
                  ORDER BY m.id DESC";

        if (!empty($params)) {
            $prepared_query = $wpdb->prepare($query, $params);
            $deposits = $wpdb->get_results($prepared_query);
        } else {
            $deposits = $wpdb->get_results($query);
        }

        ?>
        <div class="wrap orabooks-wrap">
            <h1 class="wp-heading-inline">View Deposits</h1>
            <a href="?page=orabooks-add-deposit" class="button button-primary" style="vertical-align: super;">+ Add Deposit</a>
            <hr />

            <!-- Search Filters -->
            <form method="GET" action="">
                <input type="hidden" name="page" value="orabooks-view-deposit" />
                <div class="tablenav top" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; height: auto; padding-bottom: 10px;">
                    
                    <!-- Date Filter -->
                    <div class="alignleft actions">
                        <input type="date" name="deposit_date" value="<?php echo isset($_GET['deposit_date']) ? esc_attr($_GET['deposit_date']) : ''; ?>" class="regular-text" placeholder="Deposit Date" style="height: 30px; line-height: normal;">
                    </div>

                    <!-- Debit Account Filter -->
                    <div class="alignleft actions">
                        <select name="debit_account" style="max-width: 200px;">
                            <option value="">Select Debit Account</option>
                            <?php foreach ($accounts as $account) : ?>
                                <option value="<?php echo esc_attr($account->id); ?>" <?php selected(isset($_GET['debit_account']) ? $_GET['debit_account'] : '', $account->id); ?>>
                                    <?php echo esc_html($account->account_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Credit Account Filter -->
                    <div class="alignleft actions">
                        <select name="credit_account" style="max-width: 200px;">
                            <option value="">Select Credit Account</option>
                            <?php foreach ($accounts as $account) : ?>
                                <option value="<?php echo esc_attr($account->id); ?>" <?php selected(isset($_GET['credit_account']) ? $_GET['credit_account'] : '', $account->id); ?>>
                                    <?php echo esc_html($account->account_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- User Filter -->
                    <div class="alignleft actions">
                        <select name="created_by" style="max-width: 200px;">
                            <option value="">Select User</option>
                            <?php foreach ($users as $user) : 
                                $display_name = $user->user_login; 
                                // You might want to combine first/last name if available
                                // if(!empty($user->first_name) || !empty($user->last_name)) {
                                //     $display_name .= " (" . trim($user->first_name . ' ' . $user->last_name) . ")";
                                // }
                            ?>
                                <option value="<?php echo esc_attr($user->ID); ?>">
                                    <?php echo esc_html($display_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="alignleft actions">
                        <input type="submit" class="button" value="Filter">
                        <a href="?page=orabooks-view-deposit" class="button">Reset</a>
                    </div>
                </div>
            </form>

            <!-- Data Table -->
            <table class="widefat striped" style="margin-top:10px;">
                <thead>
                    <tr>
                        <th>Deposit Date</th>
                        <th>Reference No.</th>
                        <th>Debit Account</th>
                        <th>Credit Account</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created by</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($deposits)) : ?>
                        <?php foreach ($deposits as $deposit) : 
                            $delete_url = wp_nonce_url(
                                admin_url('admin.php?page=orabooks-view-deposit&action=delete&id=' . $deposit->id),
                                'delete_deposit_' . $deposit->id
                            );
                            $status_class = $deposit->status == 1 ? 'checked' : '';
                        ?>
                            <tr>
                                <td><?php echo esc_html($deposit->deposit_date); ?></td>
                                <td><?php echo esc_html($deposit->reference_no); ?></td>
                                <td><?php echo esc_html($deposit->debit_account_name); ?></td>
                                <td><?php echo esc_html($deposit->credit_account_name); ?></td>
                                <td><?php echo number_format_i18n($deposit->amount, 2); ?></td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" class="toggle-status" 
                                               data-id="<?php echo esc_attr($deposit->id); ?>" 
                                               data-table="<?php echo esc_attr($table_name); ?>" 
                                               data-status="<?php echo esc_attr($deposit->status); ?>" 
                                               data-nonce="<?php echo wp_create_nonce('orabooks_toggle_status'); ?>"
                                               <?php echo $status_class; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td><?php echo esc_html($deposit->created_by); ?></td>
                                <td>
                                    <a href="<?php echo admin_url('admin.php?page=orabooks-edit-deposit&id=' . $deposit->id); ?>" class="button button-small">Edit</a>
                                    <a href="<?php echo esc_url($delete_url); ?>" class="button button-small button-danger" onclick="return confirm('Are you sure you want to delete this deposit?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7">No deposits found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <style>
            .switch {
                position: relative;
                display: inline-block;
                width: 34px;
                height: 20px;
            }
            .switch input { 
                opacity: 0;
                width: 0;
                height: 0;
            }
            .slider {
                position: absolute;
                cursor: pointer;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: #ccc;
                -webkit-transition: .4s;
                transition: .4s;
            }
            .slider:before {
                position: absolute;
                content: "";
                height: 12px;
                width: 12px;
                left: 4px;
                bottom: 4px;
                background-color: white;
                -webkit-transition: .4s;
                transition: .4s;
            }
            input:checked + .slider {
                background-color: #2196F3;
            }
            input:focus + .slider {
                box-shadow: 0 0 1px #2196F3;
            }
            input:checked + .slider:before {
                -webkit-transform: translateX(14px);
                -ms-transform: translateX(14px);
                transform: translateX(14px);
            }
            .slider.round {
                border-radius: 34px;
            }
            .slider.round:before {
                border-radius: 50%;
            }
        </style>

        <script>
        jQuery(document).ready(function($) {
            $('.toggle-status').on('change', function() {
                var checkbox = $(this);
                var id = checkbox.data('id');
                var table = checkbox.data('table');
                var status = checkbox.data('status'); // Current status (before toggle)
                var nonce = checkbox.data('nonce');
                
                // Optimistic UI update is already handled by the checkbox change
                // But we need to update the data-status attribute for next time
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'orabooks_toggle_status',
                        id: id,
                        table: table,
                        status: status,
                        security: nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update the data-status attribute
                            checkbox.data('status', response.data.new_status);
                            // Optional: Show a toast or small notification
                        } else {
                            alert('Failed to update status: ' + response.data);
                            // Revert checkbox state
                            checkbox.prop('checked', !checkbox.prop('checked'));
                        }
                    },
                    error: function() {
                        alert('Request failed');
                        // Revert checkbox state
                        checkbox.prop('checked', !checkbox.prop('checked'));
                    }
                });
            });
        });
        </script>
        <?php
    }
}
