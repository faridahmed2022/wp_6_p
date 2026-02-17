<?php
/**
 * View Items Page
 * File: view-items.php
 * Table: wp_orabooks_db_items
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Items {
	
	public static function render() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'orabooks_db_items';
		
		// Search
		$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
		
		$where = '';
		if (!empty($search_query)) {
			$where = $wpdb->prepare(
				"WHERE item_name LIKE %s OR item_code LIKE %s OR brand LIKE %s",
				"%{$search_query}%", "%{$search_query}%", "%{$search_query}%"
			);
		}
		
		// Fetch items
		$items = $wpdb->get_results("SELECT * FROM $table_name $where ORDER BY id DESC");
		$nonce = wp_create_nonce('item_action_nonce');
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
			.wp-list-table .dashicons { font-size: 18px !important; line-height: 1.4 !important; vertical-align: middle !important; }

			.my-ob-btn-primary { background: #0073aa !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
			.my-ob-btn-primary:hover { background: #006799 !important; }
			.my-ob-btn-success { background: #46b450 !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
			.my-ob-btn-success:hover { background: #3da743 !important; }
			.my-ob-btn-danger { background: #dc3232 !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
			.my-ob-btn-danger:hover { background: #b22b2b !important; }

			.wp-list-table td { vertical-align: middle !important; }
			.items-table-wrapper { overflow-x: auto; width: 100%; margin-top: 20px; }
			#items-table { width: 100%; min-width: 1300px; }
			#items-table th, #items-table td { white-space: nowrap; }

			.item-image-thumb {
				width: 45px; height: 45px;
				object-fit: cover;
				border-radius: 4px;
				border: 1px solid #ddd;
			}
			@media (max-width: 1400px) { #items-table { font-size: 13px; } }
			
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
			<h1 class="wp-heading-inline">View Items</h1>
			<a href="?page=orabooks-add-item" class="page-title-action button-primary">+ Add New Item</a>
			<hr />
			
			<!-- Search -->
			<form method="get">
				<input type="hidden" name="page" value="orabooks-view-items">
				<p class="search-box">
					<label class="screen-reader-text" for="search-input">Search Items:</label>
					<input type="search" id="search-input" name="s" value="<?php echo esc_attr($search_query); ?>" placeholder="Search by name, code, or brand">
					<?php submit_button('Search', '', '', false, ['id' => 'search-submit']); ?>
				</p>
			</form>
			
			<!-- Items Table -->
			<div class="items-table-wrapper">
				<table id="items-table" class="widefat striped">
					<thead>
						<tr>
							<th>Image</th>
							<th>Item Code</th>
							<th>Item Name</th>
							<th>Brand</th>
							<th>Category / Item Type</th>
							<th>Unit</th>
							<th>Stock</th>
							<th>Alert Quantity</th>
							<th>Sales Price</th>
							<th>Tax</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
					<?php if (!empty($items)) : ?>
						<?php foreach ($items as $item) : ?>
							<tr data-id="<?php echo esc_attr($item->id); ?>">
								<td>
									<?php if (!empty($item->item_image)) : ?>
										<img src="<?php echo esc_url($item->item_image); ?>" alt="Item" class="item-image-thumb">
									<?php else : ?>
										<span style="color:#999;">No Image</span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html($item->item_code); ?></td>
								<td><strong><?php echo esc_html($item->item_name); ?></strong></td>
								<td><?php echo esc_html(@$item->brand); ?></td>
								<td>
									<?php echo esc_html(@$item->category . ' / ' . @$item->item_type); ?>
									<?php if (!empty($item->service_bit) && $item->service_bit == 1) : ?>
										<span style="background: linear-gradient(135deg, #a79c10ff 0%, #764ba2 100%); color: #fff; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 6px; font-weight: 500;">(Service)</span>
									<?php else : ?>
										<span style="background: linear-gradient(135deg, #096f9eff 0%, #10a2a7ff 100%); color: #fff; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 6px; font-weight: 500;">(Item)</span>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html(@$item->unit); ?></td>
								<td><?php echo number_format((float)$item->stock, 2); ?></td>
								<td><?php echo number_format((float)$item->alert_qty, 2); ?></td>
								<td><?php echo number_format((float)$item->sales_price, 2); ?></td>
								<td><?php echo number_format((float)@$item->tax, 2) . '%'; ?></td>
								<td>
									<label class="status-toggle">
										<input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($item->id); ?>" <?php checked($item->status, 1); ?>>
										<span class="slider round"></span>
									</label>
								</td>
								<td style="white-space:nowrap; text-align:center;">
									<a href="?page=orabooks-edit-item&id=<?php echo $item->id; ?>" class="my-button my-button-small my-ob-btn-primary" title="Edit Item">
										<span class="dashicons dashicons-edit"></span>
									</a>

									<a href="?page=orabooks-view-item-details&id=<?php echo $item->id; ?>" class="my-button my-button-small my-ob-btn-success" title="View Item">
										<span class="dashicons dashicons-visibility"></span>
									</a>

									<a href="?page=orabooks-view-items&delete=<?php echo $item->id; ?>" class="my-button my-button-small my-ob-btn-danger" title="Delete Item" onclick="return confirm('Are you sure you want to delete this item?');">
										<span class="dashicons dashicons-trash"></span>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr><td colspan="12">No items found.</td></tr>
					<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>

		<script>
			// ✅ AJAX: Toggle Status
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
							action: 'orabooks_toggle_item_status',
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
			echo '<div class="notice notice-success"><p>✅ Item deleted successfully.</p></div>';
			echo '<meta http-equiv="refresh" content="1;url=?page=orabooks-view-items">';
		}

	}
}

	// ✅ AJAX: Toggle Status
	add_action('wp_ajax_orabooks_toggle_item_status', function() {
		check_ajax_referer('item_action_nonce', 'security');
		if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

		global $wpdb;
		$table = $wpdb->prefix . 'orabooks_db_items';

		$id = intval($_POST['id']);
		$status = intval($_POST['status']);

		$updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
		$updated ? wp_send_json_success() : wp_send_json_error();
	});
?>
