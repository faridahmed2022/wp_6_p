<?php
/**
 * Expenses List Page
 * File: admin/expense/expense-list.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Expense_List {

    public static function render() {
        global $wpdb;
        $expense_table = $wpdb->prefix . 'orabooks_db_expense';
        $cat_table = $wpdb->prefix . 'orabooks_db_expense_category';
        $account_table = $wpdb->prefix . 'orabooks_ac_accounts';
        $payment_table = $wpdb->prefix . 'orabooks_db_paymenttypes';
        
        // Fetch expenses with category name and account name
        $expenses = $wpdb->get_results("
            SELECT e.*, c.category_name, a.account_name 
            FROM $expense_table e
            LEFT JOIN $cat_table c ON e.category_id = c.id
            LEFT JOIN $account_table a ON e.account_id = a.id
            ORDER BY e.expense_date DESC, e.id DESC
        ");

        // Fetch Dropdown Data
        $categories = $wpdb->get_results("SELECT * FROM $cat_table WHERE status = 1");
        $accounts = $wpdb->get_results("SELECT * FROM $account_table WHERE status = 1");
        $payment_types = $wpdb->get_results("SELECT * FROM $payment_table WHERE status = 1");
        
        ?>
        <div class="wrap orabooks-wrap">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Expenses List</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                    <i class="fa-solid fa-plus"></i> Add Expense
                </button>
            </div>

            <div class="orabooks-box">
                <div class="table-responsive">
                    <table class="orabooks-table" id="expenses-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Reference No.</th>
                                <th>Expense For</th>
                                <th>Amount</th>
                                <th>Account</th>
                                <th>Note</th>
                                <th>Created By</th>
                                <th style="width: 15%; text-align: center;">Status</th>
                                <th style="width: 15%; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($expenses): ?>
                                <?php foreach ($expenses as $exp): ?>
                                    <tr data-id="<?php echo esc_attr($exp->id); ?>">
                                        <td><?php echo esc_html($exp->expense_date); ?></td>
                                        <td><?php echo esc_html($exp->category_name); ?></td>
                                        <td><?php echo esc_html($exp->reference_no); ?></td>
                                        <td><?php echo esc_html($exp->expense_for); ?></td>
                                        <td><?php echo number_format($exp->expense_amt, 2); ?></td>
                                        <td><?php echo esc_html($exp->account_name); ?></td>
                                        <td><?php echo esc_html($exp->note); ?></td>
                                        <td><?php echo esc_html($exp->created_by); ?></td>
                                        <td style="width: 15%; text-align: center;">
                                            <label class="switch">
                                                <input type="checkbox" class="status-toggle" data-id="<?php echo esc_attr($exp->id); ?>" <?php checked($exp->status, 1); ?>>
                                                <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td style="width: 15%; text-align: center;">
                                            <button type="button" class="btn btn-sm btn-info edit-expense-btn" 
                                                data-id="<?php echo esc_attr($exp->id); ?>"
                                                data-date="<?php echo esc_attr($exp->expense_date); ?>"
                                                data-cat="<?php echo esc_attr($exp->category_id); ?>"
                                                data-ref="<?php echo esc_attr($exp->reference_no); ?>"
                                                data-for="<?php echo esc_attr($exp->expense_for); ?>"
                                                data-amt="<?php echo esc_attr($exp->expense_amt); ?>"
                                                data-pay="<?php echo esc_attr($exp->payment_type); ?>"
                                                data-acc="<?php echo esc_attr($exp->account_id); ?>"
                                                data-note="<?php echo esc_attr($exp->note); ?>"
                                                data-bs-toggle="modal" data-bs-target="#editExpenseModal">
                                                <i class="fa-solid fa-edit"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger delete-expense-btn" 
                                                data-id="<?php echo esc_attr($exp->id); ?>">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="10" class="text-center">No expenses found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Expense Modal -->
        <div class="modal fade" id="addExpenseModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Expense</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addExpenseForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expense Date</label>
                                    <input type="date" class="form-control" name="expense_date" required value="<?php echo date('Y-m-d'); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category</label>
                                    <select class="form-select" name="category_id" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat->id; ?>"><?php echo esc_html($cat->category_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expense For</label>
                                    <input type="text" class="form-control" name="expense_for" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Type</label>
                                    <select class="form-select" name="payment_type" required>
                                        <option value="">Select Payment Type</option>
                                        <?php foreach ($payment_types as $pt): ?>
                                            <option value="<?php echo esc_attr($pt->payment_type); ?>"><?php echo esc_html($pt->payment_type); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Account</label>
                                    <select class="form-select" name="account_id" required>
                                        <option value="">Select Account</option>
                                        <?php foreach ($accounts as $acc): ?>
                                            <option value="<?php echo $acc->id; ?>"><?php echo esc_html($acc->account_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Amount</label>
                                    <input type="number" step="0.01" class="form-control" name="expense_amt" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Reference No</label>
                                    <input type="text" class="form-control" name="reference_no">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Note</label>
                                    <textarea class="form-control" name="note" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Expense</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Expense Modal -->
        <div class="modal fade" id="editExpenseModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Expense</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editExpenseForm">
                            <input type="hidden" name="id" id="edit_expense_id">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expense Date</label>
                                    <input type="date" class="form-control" name="expense_date" id="edit_expense_date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category</label>
                                    <select class="form-select" name="category_id" id="edit_category_id" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat->id; ?>"><?php echo esc_html($cat->category_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expense For</label>
                                    <input type="text" class="form-control" name="expense_for" id="edit_expense_for" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Type</label>
                                    <select class="form-select" name="payment_type" id="edit_payment_type" required>
                                        <option value="">Select Payment Type</option>
                                        <?php foreach ($payment_types as $pt): ?>
                                            <option value="<?php echo esc_attr($pt->payment_type); ?>"><?php echo esc_html($pt->payment_type); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Account</label>
                                    <select class="form-select" name="account_id" id="edit_account_id" required>
                                        <option value="">Select Account</option>
                                        <?php foreach ($accounts as $acc): ?>
                                            <option value="<?php echo $acc->id; ?>"><?php echo esc_html($acc->account_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Amount</label>
                                    <input type="number" step="0.01" class="form-control" name="expense_amt" id="edit_expense_amt" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Reference No</label>
                                    <input type="text" class="form-control" name="reference_no" id="edit_reference_no">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Note</label>
                                    <textarea class="form-control" name="note" id="edit_note" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update Expense</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            const nonce = '<?php echo wp_create_nonce("expense_nonce"); ?>';
            const ajaxurl = '<?php echo admin_url("admin-ajax.php"); ?>';

            // Add Expense
            $('#addExpenseForm').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize() + '&action=save_expense&security=' + nonce;
                
                $.post(ajaxurl, formData, function(res) {
                    if(res.success) {
                        location.reload();
                    } else {
                        alert(res.data || 'Failed to save expense');
                    }
                });
            });

            // Edit Expense - Populate Modal
            $('.edit-expense-btn').on('click', function() {
                $('#edit_expense_id').val($(this).data('id'));
                $('#edit_expense_date').val($(this).data('date'));
                $('#edit_category_id').val($(this).data('cat'));
                $('#edit_expense_for').val($(this).data('for'));
                $('#edit_payment_type').val($(this).data('pay'));
                $('#edit_account_id').val($(this).data('acc'));
                $('#edit_expense_amt').val($(this).data('amt'));
                $('#edit_reference_no').val($(this).data('ref'));
                $('#edit_note').val($(this).data('note'));
            });

            // Update Expense
            $('#editExpenseForm').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize() + '&action=update_expense&security=' + nonce;
                
                $.post(ajaxurl, formData, function(res) {
                    if(res.success) {
                        location.reload();
                    } else {
                        alert(res.data || 'Failed to update expense');
                    }
                });
            });

            // Status Toggle
            $('.status-toggle').on('change', function() {
                const id = $(this).data('id');
                const status = $(this).is(':checked') ? 1 : 0;
                
                $.post(ajaxurl, {
                    action: 'update_expense_status',
                    security: nonce,
                    id: id,
                    status: status
                }, function(res) {
                    if(!res.success) {
                        alert('Failed to update status');
                    }
                });
            });

            // Delete Expense
            $('.delete-expense-btn').on('click', function() {
                if(!confirm('Are you sure you want to delete this expense?')) return;
                
                const btn = $(this);
                const id = btn.data('id');
                
                $.post(ajaxurl, {
                    action: 'delete_expense',
                    security: nonce,
                    id: id
                }, function(res) {
                    if(res.success) {
                        btn.closest('tr').fadeOut(function() { $(this).remove(); });
                    } else {
                        alert(res.data || 'Failed to delete expense');
                    }
                });
            });
        });
        </script>
        <?php
    }
}
