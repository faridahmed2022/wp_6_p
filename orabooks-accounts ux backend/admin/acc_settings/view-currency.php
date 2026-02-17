<?php
/**
 * View Currency Page
 * File: view-currency.php
 * Table: wp_orabooks_db_currency
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Currency {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_currency';
        $currencies = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Currency List</h1>
            <a href="?page=orabooks-add-currency" class="page-title-action button-primary">+ Add New Currency</a>
            <!-- <a href="?page=orabooks-create-portal-pages" class="page-title-action button-primary">+ Add New Currency</a> -->
            <hr>
			
            <div class="table-responsive mt-4">
                <table class="wp-list-table widefat striped table-view-list" id="currency-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Currency Name</th>
                            <th>Currency Code</th>
                            <th>Symbol</th>
                            <th>Status</th>
                            <th width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($currencies): ?>
                            <?php $i = 1; foreach ($currencies as $row): ?>
                                <tr data-id="<?php echo esc_attr($row->id); ?>">
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo esc_html($row->currency_name); ?></td>
                                    <td><?php echo esc_html($row->currency_code); ?></td>
                                    <td><?php echo esc_html($row->symbol); ?></td>
                                    <td>
										<label class="switch">
											<input type="checkbox" class="toggle-status" 
												   data-id="<?php echo esc_attr($row->id); ?>" 
												   data-status="<?php echo esc_attr($row->status); ?>" 
												   data-nonce="<?php echo esc_attr( wp_create_nonce( 'orabooks_toggle_status' ) ); ?>"
												   <?php echo ($row->status == 1) ? 'checked' : ''; ?>>
											<span class="slider round"></span>
										</label>
									</td>
                                    <td>
                                        <a href="?page=orabooks-edit-currency&id=<?php echo esc_attr($row->id); ?>" class="button button-small">Edit</a>
                                        <button class="button button-small button-danger delete-currency" data-id="<?php echo esc_attr($row->id); ?>">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No currency found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <style>
        .table-responsive { overflow-x: auto; max-width: 100%; }
        .button-danger { background-color: #dc3545 !important; color: #fff !important; border: none; }
        .button-danger:hover { background-color: #b02a37 !important; }
        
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
        </style>

        <script type="text/javascript">
        jQuery(document).ready(function($) {
			//Status Toggle (Active / Inactive) start
			$('#currency-table').on('change', '.toggle-status', function(e) {
				e.preventDefault();
				let $checkbox = $(this);
				let row = $checkbox.closest('tr');
				let table = '<?php echo $table; ?>';
				let id = row.data('id');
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
						// Update data-status for next toggle
						$checkbox.data('status', response.data.new_status);
						// Optional: Alert or Toast
						// alert(response.data.new_status == 1 ? 'Activated successfully.' : 'Inactivated successfully.');
					} else {
						alert(response.data || 'Error updating status');
						// Revert checkbox state on error
						$checkbox.prop('checked', !$checkbox.prop('checked'));
					}
				}).fail(function() {
					alert('Request failed');
					$checkbox.prop('checked', !$checkbox.prop('checked'));
				});
			});
			//status active/inactive end
			
            // ✅ Delete Currency
            $('.delete-currency').on('click', function() {
                if (!confirm('Are you sure you want to delete this currency?')) return;

                let id = $(this).data('id');
                let row = $('#row-' + id);

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'orabooks_delete_currency',
                        id: id,
                        security: '<?php echo wp_create_nonce("delete_currency_nonce"); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('✅ ' + response.data.message);
                            row.fadeOut(300, function() { $(this).remove(); });
							window.location.reload(true);
                        } else {
                            alert('❌ ' + (response.data || 'Delete failed.'));
                        }
                    },
                    error: function() {
                        alert('❌ AJAX error occurred.');
                    }
                });
            });
        });
        </script>
        <?php
    }
}

// ✅ AJAX: Delete Currency
add_action('wp_ajax_orabooks_delete_currency', function() {
    check_ajax_referer('delete_currency_nonce', 'security');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized access.');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_currency';
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        wp_send_json_error('Invalid currency ID.');
    }

    $deleted = $wpdb->delete($table, ['id' => $id]);
    if ($deleted) {
        wp_send_json_success(['message' => 'Currency deleted successfully.']);
    } else {
        wp_send_json_error('Failed to delete currency.');
    }
});
