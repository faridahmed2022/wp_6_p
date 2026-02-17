<?php
/**
 * View Suppliers Page
 * File: view-suppliers.php
 * Table: wp_orabooks_db_suppliers
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Suppliers {

	public static function render() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'orabooks_db_suppliers';

		// Search handling
		$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

		$where = '';
		if (!empty($search_query)) {
			$where = $wpdb->prepare(
				"WHERE supplier_name LIKE %s OR mobile LIKE %s OR email LIKE %s",
				"%{$search_query}%", "%{$search_query}%", "%{$search_query}%"
			);
		}

		// Fetch suppliers
		$suppliers = $wpdb->get_results("SELECT * FROM $table_name $where ORDER BY id DESC");
		$nonce = wp_create_nonce('suppliers_action_nonce');
		?>
		<style>
			.wp-list-table .my-button.my-button-small {
				padding: 3px 6px !important;
				margin: 0 3px !important;
				border-radius: 4px !important;
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
			}

			.wp-list-table .dashicons {
				font-size: 18px !important;
				line-height: 1.4 !important;
				vertical-align: middle !important;
			}

			/* 🎨 Color-coded buttons */
			.my-ob-btn-primary {
				background: #0073aa !important;
				color: #fff !important;
				padding: 3px 5px;
				margin: 1px;
			}
			.my-ob-btn-primary:hover {
				background: #006799 !important;
			}

			.my-ob-btn-success {
				background: #46b450 !important;
				color: #fff !important;
				padding: 3px 5px;
				margin: 1px;
			}
			.my-ob-btn-success:hover {
				background: #3da743 !important;
			}

			.my-ob-btn-danger {
				background: #dc3232 !important;
				color: #fff !important;
				padding: 3px 5px;
				margin: 1px;
			}
			.my-ob-btn-danger:hover {
				background: #b22b2b !important;
			}

			.wp-list-table td {
				vertical-align: middle !important;
			}

			/* ✅ Sliding Toggle Switch */
			.status-toggle {
				position: relative;
				display: inline-block;
				width: 50px;
				height: 24px;
			}
			.status-toggle input { opacity: 0; width: 0; height: 0; }
			.slider {
				position: absolute;
				cursor: pointer;
				top: 0; left: 0; right: 0; bottom: 0;
				background-color: #ccc;
				transition: .4s;
				border-radius: 24px;
			}
			.slider:before {
				position: absolute;
				content: "";
				height: 18px;
				width: 18px;
				left: 3px;
				bottom: 3px;
				background-color: white;
				transition: .4s;
				border-radius: 50%;
			}
			input:checked + .slider { background-color: #46b450; }
			input:checked + .slider:before { transform: translateX(26px); }
			.slider.round { border-radius: 24px; }
			.slider.round:before { border-radius: 50%; }
		</style>
		<div class="wrap">
			<h1 class="wp-heading-inline">View Suppliers</h1>
			<a href="?page=orabooks-add-supplier" class="page-title-action button-primary">+ Add New</a>
			<hr />

			<!-- Search Form -->
			<form method="get">
				<input type="hidden" name="page" value="orabooks-view-suppliers">
				<p class="search-box">
					<label class="screen-reader-text" for="search-input">Search Suppliers:</label>
					<input type="search" id="search-input" name="s" value="<?php echo esc_attr($search_query); ?>" placeholder="Search by name, mobile, or email">
					<?php submit_button('Search', '', '', false, ['id' => 'search-submit']); ?>
				</p>
			</form>
			
			<!-- Suppliers Table -->
			<div class="suppliers-table-wrapper">
				<table id="suppliers-table" class="widefat striped">
					<thead>
						<tr>
							<th>Supplier ID</th>
							<th>Supplier Name</th>
							<th>Mobile</th>
							<th>Email</th>
							<th>Previous Balance</th>
							<th>Purchase Due</th>
							<th>Purchase Return Due</th>
							<th>Total(+)</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($suppliers)) : ?>
							<?php foreach ($suppliers as $sup) : 
								$total_plus = floatval($sup->opening_balance) + floatval($sup->purchase_due) + floatval($sup->purchase_return_due);
							?>
								<tr data-id="<?php echo esc_attr( $sup->id ); ?>">
									<td><?php echo esc_html($sup->supplier_code ?: $sup->id); ?></td>
									<td><strong><?php echo esc_html($sup->supplier_name); ?></strong></td>
									<td><?php echo esc_html($sup->mobile); ?></td>
									<td><?php echo esc_html($sup->email); ?></td>
									<td><?php echo number_format((float)$sup->opening_balance, 2); ?></td>
									<td><?php echo number_format((float)$sup->purchase_due, 2); ?></td>
									<td><?php echo number_format((float)$sup->purchase_return_due, 2); ?></td>
									<td><strong><?php echo number_format($total_plus, 2); ?></strong></td>
									<td>
										<label class="status-toggle">
											<input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($sup->id); ?>" <?php checked($sup->status, 1); ?>>
											<span class="slider round"></span>
										</label>
									</td>
									<td style="white-space:nowrap; text-align:center;">
										<!-- Edit -->
										<a href="?page=orabooks-edit-supplier&id=<?php echo $sup->id; ?>"
										   class="my-button my-button-small my-ob-btn-primary"
										   title="Edit Supplier">
											<span class="dashicons dashicons-edit"></span>
										</a>

										<!-- View -->
										<a href="?page=orabooks-view-supplier-details&id=<?php echo $sup->id; ?>"
										   class="my-button my-button-small my-ob-btn-success"
										   title="View Supplier">
											<span class="dashicons dashicons-visibility"></span>
										</a>

										<!-- Delete -->
										<a href="?page=orabooks-view-suppliers&delete=<?php echo $sup->id; ?>"
										   class="my-button my-button-small my-ob-btn-danger"
										   title="Delete Supplier"
										   onclick="return confirm('Are you sure you want to delete this supplier?');">
											<span class="dashicons dashicons-trash"></span>
										</a>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr><td colspan="10">No suppliers found.</td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
		<script>
			jQuery(document).ready(function($) {
				$('.toggle-status').on('change', function() {
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 1 : 0;
					$.ajax({
						url: ajaxurl,
						type: 'POST',
						dataType: 'json',
						data: {
							action: 'orabooks_toggle_supplier_status',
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
			});
		</script>
		<?php
		// Handle deletion
		if (isset($_GET['delete'])) {
			$delete_id = intval($_GET['delete']);
			$wpdb->delete($table_name, ['id' => $delete_id]);
			echo '<div class="notice notice-success"><p>✅ Supplier deleted successfully.</p></div>';
			echo '<meta http-equiv="refresh" content="1;url=?page=orabooks-view-suppliers">';
		}
	}
}

// ✅ AJAX: Toggle Status
add_action('wp_ajax_orabooks_toggle_supplier_status', function() {
	check_ajax_referer('suppliers_action_nonce', 'security');
	if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

	global $wpdb;
	$table = $wpdb->prefix . 'orabooks_db_suppliers';

	$id = intval($_POST['id']);
	$status = intval($_POST['status']);

	$updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
	$updated ? wp_send_json_success() : wp_send_json_error();
});
?>
