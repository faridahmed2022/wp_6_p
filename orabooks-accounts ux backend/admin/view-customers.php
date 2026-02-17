<?php
/**
 * View Customers Page
 * File: view-customers.php
 * Table: wp_orabooks_db_customers
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Customers {

	public static function render() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'orabooks_db_customers';

		// Search handling
		$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

		$where = '';
		if (!empty($search_query)) {
			$where = $wpdb->prepare(
				"WHERE customer_name LIKE %s OR mobile LIKE %s OR email LIKE %s",
				"%{$search_query}%", "%{$search_query}%", "%{$search_query}%"
			);
		}
		// Fetch customers
		$customers = $wpdb->get_results("SELECT * FROM $table_name $where ORDER BY id DESC");
		$nonce = wp_create_nonce('customer_action_nonce');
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
			<h1 class="wp-heading-inline">View Customers</h1>
			<a href="?page=orabooks-add-customers" class="page-title-action button button-primary" style="vertical-align: super;">+ Add New</a>
			<hr />

			<!-- Search Form -->
			<form method="get">
				<input type="hidden" name="page" value="orabooks-view-customers">
				<p class="search-box">
					<label class="screen-reader-text" for="search-input">Search Customers:</label>
					<input type="search" id="search-input" name="s" value="<?php echo esc_attr($search_query); ?>" placeholder="Search by name, mobile, or email">
					<?php submit_button('Search', '', '', false, ['id' => 'search-submit']); ?>
				</p>
			</form>
			
			<!-- Customers Table -->
			<table id="accounts-table" class="widefat striped">
				<thead>
					<tr>
						<th>Customer ID</th>
						<th>Customer Name</th>
						<th>Mobile</th>
						<th>Email</th>
						<th>Location</th>
						<th>Credit Limit</th>
						<th>Previous Due</th>
						<th>Sales Return Due(+)</th>
						<th>Advance</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($customers)) : ?>
						<?php foreach ($customers as $cust) : ?>
							<tr data-id="<?php echo esc_attr( $cust->id ); ?>">
								<td><?php echo esc_html($cust->id); ?></td>
								<td><strong><?php echo esc_html($cust->customer_name); ?></strong></td>
								<td><?php echo esc_html($cust->mobile); ?></td>
								<td><?php echo esc_html($cust->email); ?></td>
								<td><?php echo esc_html($cust->city . ', ' . $cust->state_id . ', ' . $cust->country_id); ?></td>
								<td><?php echo number_format((float)$cust->credit_limit, 2); ?></td>
								<td><?php echo number_format((float)$cust->opening_balance, 2); ?></td>
								<td><?php echo number_format((float)($cust->sales_return_due ?? 0), 2); ?></td>
								<td><?php echo number_format((float)($cust->advance ?? 0), 2); ?></td>
								<td>
									<label class="status-toggle">
										<input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($cust->id); ?>" <?php checked($cust->status, 1); ?>>
										<span class="slider round"></span>
									</label>
								</td>
								<td style="text-align:center;">
									<!-- Edit -->
									<a href="?page=orabooks-edit-customers&id=<?php echo $cust->id; ?>"
									   class="my-button my-button-small my-ob-btn-primary"
									   title="Edit Customer">
										<span class="dashicons dashicons-edit"></span>
									</a>

									<!-- View -->
									<a href="?page=orabooks-view-customer-details&id=<?php echo $cust->id; ?>"
									   class="my-button my-button-small my-ob-btn-success"
									   title="View Customer">
										<span class="dashicons dashicons-visibility"></span>
									</a>

									<!-- Delete -->
									<a href="?page=orabooks-view-customers&delete=<?php echo $cust->id; ?>"
									   class="my-button my-button-small my-ob-btn-danger"
									   title="Delete Customer"
									   onclick="return confirm('Are you sure you want to delete this customer?');">
										<span class="dashicons dashicons-trash"></span>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr data-id="001"><td colspan="11">No customers found.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<script>
			jQuery(document).ready(function($) {

				$('.toggle-status').on('change', function() {
				// alert('change');
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 1 : 0;
				// alert(id)
					$.ajax({
						url: ajaxurl,
						type: 'POST',
						dataType: 'json',
						data: {
							action: 'orabooks_toggle_customer_status',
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
			echo '<div class="notice notice-success"><p>✅ Customer deleted successfully.</p></div>';
			echo '<meta http-equiv="refresh" content="1;url=?page=orabooks-view-customers">';
		}
		
	}
}

	// ✅ AJAX: Toggle Status
	add_action('wp_ajax_orabooks_toggle_customer_status', function() {
		check_ajax_referer('customer_action_nonce', 'security');
		if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

		global $wpdb;
		$table = $wpdb->prefix . 'orabooks_db_customers';

		$id = intval($_POST['id']);
		$status = intval($_POST['status']);

		$updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
		$updated ? wp_send_json_success() : wp_send_json_error();
	});
?>
