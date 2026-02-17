<?php
/**
 * View Payment Types Page
 * File: view-payment-types.php
 * Table: wp_orabooks_db_paymenttypes
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Payment_Types {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_paymenttypes';
        $payment_types = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Payment Types</h1>
            <a href="?page=orabooks-add-payment-type" class="page-title-action button-primary">+ Add New Payment Type</a>
            <hr>

            <div class="card p-4 shadow-sm mt-3">
                <table class="wp-list-table widefat striped table-view-list" id="payment-types-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Payment Type</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($payment_types): ?>
                            <?php $i = 1; foreach ($payment_types as $pt): ?>
                                <tr data-id="<?php echo esc_attr($pt->id); ?>">
                                    <td><?php echo esc_html($i++); ?></td>
                                    <td><?php echo esc_html($pt->payment_type); ?></td>
                                    <td>
										<label class="switch">
											<input type="checkbox" class="toggle-status" 
												   data-id="<?php echo esc_attr($pt->id); ?>" 
												   data-status="<?php echo esc_attr($pt->status); ?>" 
												   data-nonce="<?php echo esc_attr( wp_create_nonce( 'orabooks_toggle_status' ) ); ?>"
												   <?php echo ($pt->status == 1) ? 'checked' : ''; ?>>
											<span class="slider round"></span>
										</label>
									</td>
                                    <td class="text-center">
										<!-- Edit -->
										<a href="?page=orabooks-edit-payment-type&id=<?php echo $pt->id; ?>"
										   class="button button-primary button-small"
										   title="Edit Supplier">
											<span class="dashicons dashicons-edit"></span>
										</a>
                                        <button class="button button-secondary button-small delete-payment-type text-danger" data-id="<?php echo esc_attr($pt->id); ?>">
                                            <span class="dashicons dashicons-trash"></span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">No payment types found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script type="text/javascript">
        jQuery(document).ready(function($) {
			//Status Toggle (Active / Inactive) start
			$('#payment-types-table').on('change', '.toggle-status', function(e) {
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
			
            // Delete payment type
            $(document).on('click', '.delete-payment-type', function() {
                const id = $(this).data('id');
                if (!confirm('Are you sure you want to delete this payment type?')) return;

                const button = $(this);
                button.prop('disabled', true).text('Deleting...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'orabooks_delete_payment_type',
                        id: id,
                        _wpnonce: '<?php echo wp_create_nonce("delete_payment_type_nonce"); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#row-' + id).fadeOut(300, function() { $(this).remove(); });
                            alert('✅ ' + response.data.message);
							window.location.reload(true);
                        } else {
                            alert('❌ ' + (response.data || 'Delete failed.'));
                        }
                    },
                    error: function() {
                        alert('❌ AJAX request failed.');
                    },
                    complete: function() {
                        button.prop('disabled', false).html('<span class="dashicons dashicons-trash"></span>');
                    }
                });
            });

        });
        </script>

        <style>
        .card {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 6px;
			max-width: 100% !important;
        }
        #payment-types-table th, #payment-types-table td {
            padding: 10px 12px;
            vertical-align: middle;
        }
        .delete-payment-type {
            background: #dc3545;
            border-color: #dc3545;
            color: #fff;
            border-radius: 4px;
            transition: 0.2s ease;
        }
        .delete-payment-type:hover {
            background: #b02a37;
            border-color: #a52834;
        }
        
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
        <?php
    }
}

// ✅ AJAX handler for delete
add_action('wp_ajax_orabooks_delete_payment_type', function() {
    global $wpdb;

    check_ajax_referer('delete_payment_type_nonce');

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if (!$id) wp_send_json_error('Invalid ID.');

    $table = $wpdb->prefix . 'orabooks_db_paymenttypes';
    $deleted = $wpdb->delete($table, ['id' => $id]);

    if ($deleted) {
        wp_send_json_success(['message' => 'Payment type deleted successfully.']);
    } else {
        wp_send_json_error('Delete failed.');
    }
});
