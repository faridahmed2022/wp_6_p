<?php
/**
 * View Quotations Page for OraBooks Accounting
 * File: view-quotations.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Quotations {
    
    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_quotation';
        $customers_table = $wpdb->prefix . 'orabooks_db_customers';
        
        // Get filter values
        $filter_warehouse = isset($_GET['warehouse_id']) ? intval($_GET['warehouse_id']) : 0;
        $filter_from_date = isset($_GET['from_date']) ? sanitize_text_field($_GET['from_date']) : '';
        $filter_to_date = isset($_GET['to_date']) ? sanitize_text_field($_GET['to_date']) : '';
        $filter_user = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
        
        // Build WHERE conditions
        $where_conditions = ["q.status = 1"];
        
        if ($filter_warehouse > 0) {
            $where_conditions[] = $wpdb->prepare("q.warehouse_id = %d", $filter_warehouse);
        }
        
        if (!empty($filter_from_date)) {
            $where_conditions[] = $wpdb->prepare("q.quotation_date >= %s", $filter_from_date);
        }
        
        if (!empty($filter_to_date)) {
            $where_conditions[] = $wpdb->prepare("q.quotation_date <= %s", $filter_to_date);
        }
        
        if ($filter_user > 0) {
            $where_conditions[] = $wpdb->prepare("q.created_by = %d", $filter_user);
        }
        
        $where_sql = implode(" AND ", $where_conditions);
        
        // Fetch quotations with customer names and user info
        $users_table = $wpdb->prefix . 'users';
        $quotations = $wpdb->get_results("
            SELECT q.*, c.customer_name, u.display_name as created_by_name
            FROM $table_name q 
            LEFT JOIN $customers_table c ON q.customer_id = c.id 
            LEFT JOIN $users_table u ON q.created_by = u.ID
            WHERE $where_sql
            ORDER BY q.id DESC
        ");
        
        // Get warehouses for dropdown
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY warehouse_name ASC");
        
        // Get users who have created quotations
        $users = $wpdb->get_results("
            SELECT DISTINCT u.ID, u.display_name 
            FROM $users_table u
            INNER JOIN $table_name q ON u.ID = q.created_by
            WHERE q.status = 1
            ORDER BY u.display_name ASC
        ");
        
        // Calculate summary totals
        $total_quotations = count($quotations);
        $total_amount = 0;
        foreach ($quotations as $q) {
            $total_amount += floatval($q->grand_total);
        }
        
        ?>
        <div class="wrap orabooks-wrap">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="wp-heading-inline">Quotation List</h1>
                <a href="<?php echo admin_url('admin.php?page=orabooks-add-quotation'); ?>" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Add New Quotation
                </a>
            </div>
            
            <!-- Search Filters -->
            <div class="orabooks-box mb-4">
                <form method="get" action="">
                    <input type="hidden" name="page" value="orabooks-view-quotations">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Warehouse</label>
                            <select name="warehouse_id" class="form-select">
                                <option value="">- All -</option>
                                <?php foreach ($warehouses as $w): ?>
                                    <option value="<?php echo esc_attr($w->id); ?>" <?php selected($filter_warehouse, $w->id); ?>>
                                        <?php echo esc_html($w->warehouse_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label fw-bold">From Date</label>
                            <input type="date" name="from_date" class="form-control" value="<?php echo esc_attr($filter_from_date); ?>">
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label fw-bold">To Date</label>
                            <input type="date" name="to_date" class="form-control" value="<?php echo esc_attr($filter_to_date); ?>">
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label fw-bold">Created By</label>
                            <select name="user_id" class="form-select">
                                <option value="">- All Users -</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?php echo esc_attr($user->ID); ?>" <?php selected($filter_user, $user->ID); ?>>
                                        <?php echo esc_html($user->display_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-search"></i> Search
                            </button>
                            <a href="<?php echo admin_url('admin.php?page=orabooks-view-quotations'); ?>" class="btn btn-secondary">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="orabooks-box">
                <div class="table-responsive">
                    <table class="orabooks-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 12%;">Quotation Code</th>
                                <th style="width: 10%;">Date</th>
                                <th style="width: 10%;">Expiry Date</th>
                                <th style="width: 10%;">Reference</th>
                                <th style="width: 15%;">Customer</th>
                                <th style="width: 10%;">Grand Total</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 10%;">Created By</th>
                                <th style="width: 8%;" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($quotations)): ?>
                                <?php $counter = 1; foreach ($quotations as $q): ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><strong><?php echo esc_html($q->quotation_code); ?></strong></td>
                                        <td><?php echo esc_html(date('d M Y', strtotime($q->quotation_date))); ?></td>
                                        <td><?php echo esc_html(date('d M Y', strtotime($q->expire_date))); ?></td>
                                        <td><?php echo esc_html($q->reference_no ?: '-'); ?></td>
                                        <td><?php echo esc_html($q->customer_name); ?></td>
                                        <td><strong><?php echo number_format($q->grand_total, 2); ?></strong></td>
                                        <td>
                                            <?php 
                                            $status_class = '';
                                            switch($q->quotation_status) {
                                                case 'Draft': $status_class = 'secondary'; break;
                                                case 'Sent': $status_class = 'info'; break;
                                                case 'Accepted': $status_class = 'success'; break;
                                                case 'Declined': $status_class = 'danger'; break;
                                                case 'Converted': $status_class = 'primary'; break;
                                                default: $status_class = 'secondary';
                                            }
                                            ?>
                                            <span class="badge bg-<?php echo $status_class; ?>"><?php echo esc_html($q->quotation_status); ?></span>
                                        </td>
                                        <td><?php echo esc_html($q->created_by_name ?: 'Unknown'); ?></td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?php echo admin_url('admin.php?page=orabooks-quotation-invoice&id=' . $q->id); ?>" class="btn btn-sm btn-info text-white" title="View Invoice">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="<?php echo admin_url('admin.php?page=orabooks-edit-quotation&id=' . $q->id); ?>" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="fa-solid fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger delete-quotation" data-id="<?php echo $q->id; ?>" title="Delete">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted" style="padding: 40px;">
                                        <i class="fa-solid fa-file-invoice fa-3x mb-3"></i>
                                        <p class="mb-0">No quotations found. <a href="<?php echo admin_url('admin.php?page=orabooks-add-quotation'); ?>">Create your first quotation</a></p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($quotations)): ?>
                        <tfoot>
                            <tr style="background-color: #f8f9fa; font-weight: bold; border-top: 2px solid #dee2e6;">
                                <td colspan="6" class="text-end" style="padding: 12px;">Total (<?php echo $total_quotations; ?> Quotations):</td>
                                <td style="padding: 12px;"><strong style="color: #0d6efd; font-size: 1.1em;"><?php echo number_format($total_amount, 2); ?></strong></td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>

        <script>
        jQuery(document).ready(function($){
            $('.delete-quotation').on('click', function(){
                if (!confirm('Are you sure you want to delete this quotation?')) return;
                
                var quotationId = $(this).data('id');
                var row = $(this).closest('tr');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'delete_quotation',
                        id: quotationId,
                        security: '<?php echo wp_create_nonce("delete_quotation_nonce"); ?>'
                    },
                    success: function(response){
                        if (response.success) {
                            row.fadeOut(400, function(){ $(this).remove(); });
                            alert('Quotation deleted successfully!');
                        } else {
                            alert('Error: ' + response.data);
                        }
                    },
                    error: function(){
                        alert('An error occurred while deleting the quotation.');
                    }
                });
            });
        });
        </script>
        <?php
    }
}
