<?php
/**
 * View Tax Page
 * File: view-tax.php
 * Table: wp_orabooks_db_tax
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Tax {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_tax';
        $taxes = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        $nonce = wp_create_nonce('tax_action_nonce');
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">Tax List</h1>
            <a href="?page=orabooks-add-tax" class="page-title-action">➕ Add New Tax</a>
            <hr>

            <table class="wp-list-table widefat striped table-view-list">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Tax Name</th>
                        <th>Percentage (%)</th>
                        <th>Status</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($taxes)) : ?>
                        <?php foreach ($taxes as $tax) : ?>
                            <tr data-id="<?php echo esc_attr($tax->id); ?>">
                                <td><?php echo esc_html($tax->id); ?></td>
                                <td><?php echo esc_html($tax->tax_name); ?></td>
                                <td><?php echo esc_html($tax->tax); ?>%</td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($tax->id); ?>" <?php checked($tax->status, 1); ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>
                                    <a href="?page=orabooks-edit-tax&id=<?php echo esc_attr($tax->id); ?>" class="button button-primary button-small">✏️ Edit</a>
                                    <button class="button button-secondary button-small delete-tax text-danger" data-id="<?php echo esc_attr($tax->id); ?>">🗑️ Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="5">No tax records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <style>
            .switch {
                position: relative;
                display: inline-block;
                width: 50px;
                height: 24px;
            }
            .switch input { display:none; }
            .slider {
                position: absolute;
                cursor: pointer;
                top: 0; left: 0;
                right: 0; bottom: 0;
                background-color: #ccc;
                transition: .4s;
                border-radius: 24px;
            }
            .slider:before {
                position: absolute;
                content: "";
                height: 18px; width: 18px;
                left: 3px; bottom: 3px;
                background-color: white;
                transition: .4s;
                border-radius: 50%;
            }
            input:checked + .slider {
                background-color: #4CAF50;
            }
            input:checked + .slider:before {
                transform: translateX(26px);
            }
        </style>

        <script type="text/javascript">
        jQuery(document).ready(function($) {

            // ✅ Toggle Status
            $('.toggle-status').on('change', function() {
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 1 : 0;

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'orabooks_toggle_tax_status',
                        id: id,
                        status: status,
                        security: '<?php echo $nonce; ?>'
                    },
                    success: function(response) {
                        if (!response.success) {
                            alert('❌ Failed to update status.');
                        }
                    },
                    error: function() {
                        alert('⚠️ AJAX error while updating status.');
                    }
                });
            });

            // ✅ Delete Tax
            $('.delete-tax').on('click', function() {
                if (!confirm('Are you sure you want to delete this tax?')) return;

                let id = $(this).data('id');
                let row = $(this).closest('tr');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'orabooks_delete_tax',
                        id: id,
                        security: '<?php echo $nonce; ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('✅ Tax deleted successfully.');
                            row.fadeOut(300, function() { $(this).remove(); });
                        } else {
                            alert('❌ ' + (response.data || 'Delete failed.'));
                        }
                    },
                    error: function() {
                        alert('⚠️ AJAX error while deleting tax.');
                    }
                });
            });

        });
        </script>

        <?php
    }
}

// ✅ AJAX: Toggle Status
add_action('wp_ajax_orabooks_toggle_tax_status', function() {
    check_ajax_referer('tax_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_tax';

    $id = intval($_POST['id']);
    $status = intval($_POST['status']);

    $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
    $updated ? wp_send_json_success() : wp_send_json_error();
});

// ✅ AJAX: Delete Tax
add_action('wp_ajax_orabooks_delete_tax', function() {
    check_ajax_referer('tax_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_tax';

    $id = intval($_POST['id']);
    $deleted = $wpdb->delete($table, ['id' => $id]);
    $deleted ? wp_send_json_success() : wp_send_json_error();
});
