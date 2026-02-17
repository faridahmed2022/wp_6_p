<?php
/**
 * Transfer List Page
 * File: admin/stock/transfer-list.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Transfer_List {
    
    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_stocktransfer';
        $items_table = $wpdb->prefix . 'orabooks_db_stocktransferitems';
        $warehouse_table = $wpdb->prefix . 'orabooks_db_warehouse';
        
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        $page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $where = "WHERE 1=1";
        if ($search) {
            $where .= $wpdb->prepare(" AND (t.note LIKE %s OR t.id LIKE %s)", "%$search%", "%$search%");
        }
        
        $total_items = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name} t $where");
        $total_pages = ceil($total_items / $limit);
        
        $transfers = $wpdb->get_results("
            SELECT t.*, 
                w1.warehouse_name as from_warehouse_name, 
                w2.warehouse_name as to_warehouse_name,
                u.display_name as created_by_name,
                (SELECT COUNT(*) FROM {$items_table} WHERE stocktransfer_id = t.id) as item_count
            FROM {$table_name} t
            LEFT JOIN {$warehouse_table} w1 ON t.warehouse_from = w1.id
            LEFT JOIN {$warehouse_table} w2 ON t.warehouse_to = w2.id
            LEFT JOIN {$wpdb->users} u ON t.created_by = u.ID
            $where
            ORDER BY t.id DESC
            LIMIT $limit OFFSET $offset
        ");
        
        ?>
        <div class="wrap orabooks-wrap">
            <h1 class="wp-heading-inline">Stock Transfer List</h1>
            <a href="?page=orabooks-add-transfer" class="page-title-action button-primary">+ Add Transfer</a>
            <hr>
            
            <!-- Search Box -->
            <form method="get" class="search-box" style="margin-bottom: 20px; float: right;">
                <input type="hidden" name="page" value="orabooks-transfer-list">
                <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search transfer...">
                <button type="submit" class="button">Search</button>
            </form>
            <div class="clear"></div>
            
            <div class="orabooks-box table-responsive">
                <table class="wp-list-table widefat striped table-view-list orabooks-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Transfer Date</th>
                            <th>From Warehouse</th>
                            <th>To Warehouse</th>
                            <th>Details</th>
                            <th>Note</th>
                            <th>Created by</th>
                            <th width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($transfers): ?>
                            <?php foreach ($transfers as $row): ?>
                                <tr>
                                    <td><?php echo $row->id; ?></td>
                                    <td><?php echo date('d M Y', strtotime($row->transfer_date)); ?></td>
                                    <td><?php echo esc_html($row->from_warehouse_name); ?></td>
                                    <td><?php echo esc_html($row->to_warehouse_name); ?></td>
                                    <td><?php echo $row->item_count; ?> Items</td>
                                    <td><?php echo esc_html($row->note); ?></td>
                                    <td><?php echo esc_html($row->created_by_name); ?></td>
                                    <td>
                                        <a href="?page=orabooks-transfer-invoice&id=<?php echo $row->id; ?>" class="button button-small" title="View Details">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="?page=orabooks-edit-transfer&id=<?php echo $row->id; ?>" class="button button-small" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="button button-small delete-transfer" data-id="<?php echo $row->id; ?>" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 20px;">
                                    No transfers found. Click "+ Add Transfer" to create one.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="tablenav bottom">
                <div class="tablenav-pages">
                    <span class="pagination-links">
                        <?php 
                        echo paginate_links(array(
                            'base' => add_query_arg('paged', '%#%'),
                            'format' => '',
                            'prev_text' => __('&laquo;'),
                            'next_text' => __('&raquo;'),
                            'total' => $total_pages,
                            'current' => $page
                        ));
                        ?>
                    </span>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            $('.delete-transfer').on('click', function() {
                if(confirm('Are you sure you want to delete this transfer? This will reverse the stock changes.')) {
                    var id = $(this).data('id');
                    $.post(ajaxurl, {
                        action: 'delete_transfer',
                        id: id,
                        nonce: '<?php echo wp_create_nonce("delete_transfer"); ?>' // Ideally localise this
                    }, function(res) {
                        if(res.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + res.data);
                        }
                    });
                }
            });
        });
        </script>
        <?php
    }
}
