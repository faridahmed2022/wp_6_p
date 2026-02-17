<?php
/**
 * Adjustment List Page
 * File: admin/stock/adjustment-list.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Adjustment_List {
    
    public static function render() {
        global $wpdb;
        
        // Get warehouses for dropdown
        $warehouses = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status = 1");
        
        //Get filter values
        $warehouse_id = isset($_GET['warehouse_id']) ? intval($_GET['warehouse_id']) : 0;
        
        // Build query
        $where = " WHERE 1=1";
        if ($warehouse_id > 0) {
            $where .= " AND s.warehouse_id = $warehouse_id";
        }
        
        // Get adjustments
        $adjustments = $wpdb->get_results("
            SELECT s.*, w.warehouse_name, u.username as created_by_name
            FROM {$wpdb->prefix}orabooks_db_stockadjustment s
            LEFT JOIN {$wpdb->prefix}orabooks_db_warehouse w ON s.warehouse_id = w.id
            LEFT JOIN {$wpdb->prefix}orabooks_db_users u ON s.created_by = u.id
            $where
            ORDER BY s.id DESC
        ");
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Stock Adjustment List</h1>
            <a href="?page=orabooks-add-adjustment" class="page-title-action button-primary">+ Add Adjustment</a>
            <hr>
            
            <!-- Search Filters -->
            <div class="orabooks-box" style="margin: 20px 0; padding: 15px;">
                <form method="get" action="">
                    <input type="hidden" name="page" value="orabooks-adjustment-list">
                    <div style="display: flex; gap: 15px; align-items: end;">
                        <div style="flex: 1;">
                            <label><strong>Warehouse:</strong></label><br>
                            <select name="warehouse_id" class="form-control" style="width: 100%; max-width: 300px;">
                                <option value="0">All Warehouses</option>
                                <?php foreach ($warehouses as $warehouse): ?>
                                    <option value="<?php echo $warehouse->id; ?>" <?php selected($warehouse_id, $warehouse->id); ?>>
                                        <?php echo esc_html($warehouse->warehouse_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="button button-primary">
                                <i class="fa fa-search"></i> Search
                            </button>
                            <a href="?page=orabooks-adjustment-list" class="button">
                                <i class="fa fa-refresh"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="table-responsive mt-4">
                <table class="wp-list-table widefat striped table-view-list">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Adjustment Date</th>
                            <th>Reference No.</th>
                            <th>Warehouse</th>
                            <th>Created By</th>
                            <th width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($adjustments) > 0): ?>
                            <?php $sl = 1; foreach ($adjustments as $row): ?>
                                <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($row->adjustment_date)); ?></td>
                                    <td><?php echo esc_html($row->reference_no); ?></td>
                                    <td><?php echo esc_html($row->warehouse_name); ?></td>
                                    <td><?php echo esc_html($row->created_by_name); ?></td>
                                    <td>
                                        <a href="?page=orabooks-stock-adjustment-invoice&id=<?php echo $row->id; ?>" class="button button-small" title="View Details">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="?page=orabooks-edit-stock-adjustment&id=<?php echo $row->id; ?>" class="button button-small" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="button button-small delete-adjustment" data-id="<?php echo $row->id; ?>" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 20px;">
                                    No adjustments found. Click "Add Adjustment" to create one.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            $('.delete-adjustment').on('click', function() {
                if (!confirm('Are you sure you want to delete this adjustment?')) {
                    return;
                }
                
                var id = $(this).data('id');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'delete_adjustment',
                        id: id,
                        nonce: '<?php echo wp_create_nonce('delete_adjustment'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Adjustment deleted successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + response.data);
                        }
                    }
                });
            });
        });
        </script>
        <?php
    }
}
