<?php
	// Security check
	if ( ! defined( 'ABSPATH' ) ) {
		exit;
	}
	class OraBooks_View_Accounts {

		public static function render() {
			global $wpdb;
			$table_name = $wpdb->prefix . 'orabooks_ac_accounts';
			
			// Handle delete action
			if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete' && ! empty( $_GET['id'] ) ) {
				$account_id = intval( $_GET['id'] );

				// Verify nonce
				check_admin_referer( 'delete_account_' . $account_id );

				$deleted = $wpdb->delete( $table_name, [ 'id' => $account_id ], [ '%d' ] );

				if ( $deleted ) {
					echo '<div class="notice notice-success is-dismissible"><p>Account deleted successfully.</p></div>';
				} else {
					echo '<div class="notice notice-error"><p>Failed to delete account.</p></div>';
				}
			}
			
			ob_start();
			// Fetch accounts
			$accounts = $wpdb->get_results("
				SELECT 
					a.id,
					a.parent_id,
					a.account_code,
					a.account_name,
					a.balance,
					a.note,
					a.created_date,
					a.created_time,
					a.system_ip,
					a.system_name,
					a.status,
					p.account_name AS parent_account_name
				FROM {$table_name} AS a
				LEFT JOIN {$table_name} AS p ON a.parent_id = p.id
				ORDER BY a.id DESC
			");
			ob_end_clean();
			$nonce = wp_create_nonce('accounts_action_nonce');
			?>
			<style>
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
			<div class="wrap orabooks-wrap">
				<h1 class="wp-heading-inline">Accounts List</h1>
				<a href="?page=orabooks-add-accounts" class="button button-primary" style="vertical-align: super;">+ Add New</a>
				<hr />
				<table id="accounts-table" class="widefat striped" style="margin-top:20px;">
					<thead>
						<tr>
							<th width="40">ID</th>
							<th>Parent Account</th>
							<th>Account Code</th>
							<th>Account Name</th>
							<th>Opening Balance</th>
							<th>Note</th>
							<th>Created Date</th>
							<th>Created Time</th>
							<th>System IP</th>
							<th>System Name</th>
							<th>Status</th>
							<th width="120">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php if ( !empty( $accounts ) ) : ?>
						<?php foreach ( $accounts as $acc ) : ?>
							<?php
								$delete_url = wp_nonce_url(
									admin_url( 'admin.php?page=orabooks-view-accounts&action=delete&id=' . $acc->id ),
									'delete_account_' . $acc->id
								);
								
								$edit_url = admin_url( 'admin.php?page=orabooks-edit-accounts&id=' . $acc->id );
								
							?>
							<tr data-id="<?php echo esc_attr( $acc->id ); ?>">
								<td><?php echo esc_html( $acc->id ); ?></td>
								<td><?php echo esc_html( $acc->parent_account_name ?: '—' ); ?></td>
								<td><?php echo esc_html( $acc->account_code ); ?></td>
								<td><?php echo esc_html( $acc->account_name ); ?></td>
								<td><?php echo number_format_i18n( $acc->balance, 2 ); ?></td>
								<td><?php echo esc_html( $acc->note ); ?></td>
								<td><?php echo esc_html( $acc->created_date ); ?></td>
								<td><?php echo esc_html( $acc->created_time ); ?></td>
								<td><?php echo esc_html( $acc->system_ip ); ?></td>
								<td><?php echo esc_html( $acc->system_name ); ?></td>
								<td>
									<label class="status-toggle">
										<input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($acc->id); ?>" <?php checked($acc->status, 1); ?>>
										<span class="slider round"></span>
									</label>
								</td>
								<td>
									<a href="<?php echo esc_url( $edit_url ); ?>" class="button button-small">Edit</a>
									<a href="<?php echo esc_url( $delete_url ); ?>" class="button button-small button-danger" onclick="return confirm('Are you sure you want to delete this account?');">Delete</a>
								</td>
							</tr>
						<?php endforeach; ?>
						<?php else : ?>
							<tr data-id="001"><td colspan="12">No accounts found.</td></tr>
						<?php endif; ?>
					</tbody>
				</table>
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
								action: 'orabooks_toggle_accounts_status',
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
		}
	}

	// ✅ AJAX: Toggle Status
	add_action('wp_ajax_orabooks_toggle_accounts_status', function() {
		check_ajax_referer('accounts_action_nonce', 'security');
		if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

		global $wpdb;
		$table = $wpdb->prefix . 'orabooks_ac_accounts';

		$id = intval($_POST['id']);
		$status = intval($_POST['status']);

		$updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
		$updated ? wp_send_json_success() : wp_send_json_error();
	});