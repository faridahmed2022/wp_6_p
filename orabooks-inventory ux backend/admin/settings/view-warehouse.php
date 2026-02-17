<?php
/**
 * View Warehouses Page
 * File: view-warehouse.php
 * Table: wp_orabooks_db_warehouse
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Warehouse {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_warehouse';
        $warehouses = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        $nonce = wp_create_nonce('warehouse_action_nonce');
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">Warehouses List</h1>
            <a href="?page=orabooks-add-warehouse" class="page-title-action">➕ Add New Warehouse</a>
            <hr />

            <table class="wp-list-table widefat striped table-view-list" id="warehouse-table">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Warehouse Name</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($warehouses)) : ?>
                        <?php foreach ($warehouses as $index => $row) : ?>
                            <tr id="row-<?php echo esc_attr($row->id); ?>">
                                <td><?php echo esc_html($index + 1); ?></td>
                                <td><?php echo esc_html($row->warehouse_name); ?></td>
                                <td><?php echo esc_html($row->mobile); ?></td>
                                <td><?php echo esc_html($row->email); ?></td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" class="toggle-status" 
                                               data-id="<?php echo esc_attr($row->id); ?>" 
                                               data-status="<?php echo esc_attr($row->status); ?>" 
                                               data-nonce="<?php echo esc_attr( wp_create_nonce( 'orabooks_toggle_status' ) ); ?>"
                                               <?php checked($row->status, 1); ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td><?php echo esc_html(date('d-M-Y', strtotime($row->created_date))); ?></td>
                                <td>
                                    <a href="?page=orabooks-edit-warehouse&id=<?php echo esc_attr($row->id); ?>" class="button button-small">✏️ Edit</a>
                                    <button class="button button-small button-danger delete-warehouse" data-id="<?php echo esc_attr($row->id); ?>">🗑 Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="7" style="text-align:center;">No warehouses found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <style>
            /* Switch Toggle CSS */
            .switch { position: relative; display: inline-block; width: 34px; height: 20px; }
            .switch input { opacity: 0; width: 0; height: 0; }
            .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; -webkit-transition: .4s; transition: .4s; }
            .slider:before { position: absolute; content: ""; height: 12px; width: 12px; left: 4px; bottom: 4px; background-color: white; -webkit-transition: .4s; transition: .4s; }
            input:checked + .slider { background-color: #2196F3; }
            input:focus + .slider { box-shadow: 0 0 1px #2196F3; }
            input:checked + .slider:before { -webkit-transform: translateX(14px); -ms-transform: translateX(14px); transform: translateX(14px); }
            .slider.round { border-radius: 34px; }
            .slider.round:before { border-radius: 50%; }

            .button-danger {
                background: #d63638;
                color: #FF0000 !important;
                border-color: #d63638;
            }
            .button-danger:hover {
                background: #b32d2e;
                border-color: #b32d2e;
            }
            #warehouse-table td, #warehouse-table th {
                vertical-align: middle;
            }
        </style>

        <script type="text/javascript">
        jQuery(document).ready(function($) {
            const nonce = '<?php echo esc_js($nonce); ?>';

            // ✅ Delete Warehouse
            $('.delete-warehouse').on('click', function() {
                if (!confirm('⚠️ Are you sure you want to delete this warehouse?')) return;

                let id = $(this).data('id');
                let row = $('#row-' + id);

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'orabooks_delete_warehouse',
                        id: id,
                        security: nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            row.fadeOut(300, function() { $(this).remove(); });
                        } else {
                            alert('❌ ' + (response.data || 'Delete failed.'));
                        }
                    },
                    error: function() {
                        alert('❌ AJAX error occurred.');
                    }
                });
            });
			
            // ✅ Toggle Status
            // ✅ Toggle Status
            $('.toggle-status').on('change', function(e) {
                e.preventDefault();
                let $checkbox = $(this);
                let id = $checkbox.data('id');
                let table = '<?php echo $table; ?>';
                let status = $checkbox.data('status');
                let nonce = $checkbox.data('nonce');
				
                $.post(ajaxurl, {
                    action: 'orabooks_toggle_status',
                    table: table,
                    id: id,
                    status: status,
                    security: nonce
                }, function(response) {
                    if (response.success) {
                        $checkbox.data('status', response.data.new_status);
                    } else {
                        alert('⚠️ ' + (response.data || 'Failed to update status.'));
                        $checkbox.prop('checked', !$checkbox.prop('checked'));
                    }
                }).fail(function() {
                    alert('❌ Request failed.');
                    $checkbox.prop('checked', !$checkbox.prop('checked'));
                });
            });
        });
        </script>

        <?php
    }
}

// ✅ AJAX: Delete Warehouse
add_action('wp_ajax_orabooks_delete_warehouse', function() {
    check_ajax_referer('warehouse_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_warehouse';
    $id = intval($_POST['id'] ?? 0);

    if (!$id) wp_send_json_error('Invalid warehouse ID.');

    $deleted = $wpdb->delete($table, ['id' => $id]);

    if ($deleted) {
        wp_send_json_success(['message' => 'Warehouse deleted successfully.']);
    } else {
        wp_send_json_error('Delete failed.');
    }
});

// ✅ AJAX: Toggle Warehouse Status

