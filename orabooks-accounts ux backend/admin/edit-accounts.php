<?php
	// Prevent direct access
	if ( ! defined( 'ABSPATH' ) ) {
		exit;
	}
	class OraBooks_Edit_Accounts {

		public static function render() {
			global $wpdb;
			$table_name = $wpdb->prefix . 'orabooks_ac_accounts';

			// Get account ID
			$account_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;

			if ( ! $account_id ) {
				echo '<div class="notice notice-error"><p>Invalid account ID.</p></div>';
				return;
			}

			// Fetch account record
			$account = $wpdb->get_row( $wpdb->prepare("SELECT * FROM {$table_name} WHERE id = %d", $account_id) );

			if ( ! $account ) {
				echo '<div class="notice notice-error"><p>Account not found.</p></div>';
				return;
			}

			// Fetch parent accounts for dropdown
			$parent_accounts = $wpdb->get_results( "SELECT id, account_name FROM {$table_name} WHERE id != {$account_id} ORDER BY account_name ASC" );

			$errors = [];
			$success_message = '';

			if ( isset( $_POST['update_account_submit'] ) ) {
				// Sanitize input
				$parent_account  = intval( $_POST['parent_account'] ?? 0 );
				$account_name    = sanitize_text_field( $_POST['account_name'] ?? '' );
				$account_code    = sanitize_text_field( $_POST['account_code'] ?? '' );
				$opening_balance = floatval( $_POST['opening_balance'] ?? 0 );
				$note            = sanitize_textarea_field( $_POST['note'] ?? '' );

				// Validation
				if ( empty( $account_name ) ) {
					$errors[] = 'Account Name is required.';
				}
				if ( empty( $account_code ) ) {
					$errors[] = 'Account Code is required.';
				}

				if ( empty( $errors ) ) {
					// $system_ip   = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
					$system_ip   = sanitize_text_field( getHostByName(getHostName()));
					$system_name = sanitize_text_field( gethostname() );
					$updated = $wpdb->update(
						$table_name,
						[
							'parent_id'    => $parent_account,
							'account_name' => $account_name,
							'account_code' => $account_code,
							'balance'      => $opening_balance,
							'note'         => $note,
							'system_ip'    => $system_ip,
							'system_name'  => $system_name,
						],
						[ 'id' => $account_id ],
						[ '%d', '%s', '%s', '%f', '%s', '%s', '%s' ],
						[ '%d' ]
					);

					if ( $updated !== false ) {
						$success_message = 'Account updated successfully!';
						// Refresh the data
						$account = $wpdb->get_row( $wpdb->prepare("SELECT * FROM {$table_name} WHERE id = %d", $account_id) );
					} else {
						$errors[] = 'No changes made or update failed.';
					}
				}
			}
			?>

			<style>
				.add-account-container {
					display: flex;
					flex-wrap: wrap;
					gap: 30px;
				}
				.add-account-left, .add-account-right {
					flex: 1;
					min-width: 300px;
				}
				.add-account-right textarea {
					width: 70%;
					height: 100px;
					resize: vertical;
				}
				.center-submit {
					text-align: center;
					margin-top: 5px;
				}
			</style>

			<div class="wrap">
				<h1>Edit Account</h1>
				<hr />
				<?php if ( ! empty( $errors ) ) : ?>
					<div class="notice notice-error"><ul>
						<?php foreach ( $errors as $error ) : ?>
							<li><?php echo esc_html( $error ); ?></li>
						<?php endforeach; ?>
					</ul></div>
				<?php endif; ?>

				<?php if ( ! empty( $success_message ) ) : ?>
					<div class="notice notice-success is-dismissible">
						<p><?php echo esc_html( $success_message ); ?></p>
					</div>
				<?php endif; ?>
				
				<form method="post">
					<div class="add-account-container">
						<div class="add-account-left">
							<table class="form-table">
								<tr>
									<th><label for="parent_account">Parent Account</label></th>
									<td>
										<select name="parent_account" id="parent_account" style="width: 100%;">
											<option value="0">— Select Parent Head —</option>
											<?php foreach ( $parent_accounts as $pa ) : ?>
												<option value="<?php echo esc_attr( $pa->id ); ?>" <?php selected( $pa->id, $account->parent_id ); ?>>
													<?php echo esc_html( $pa->account_name ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</td>
								</tr>

								<tr>
									<th><label for="account_code">Account Code <span style="color:red">*</span></label></th>
									<td><input type="text" name="account_code" id="account_code" value="<?php echo esc_attr( $account->account_code ); ?>" required style="width: 76%;"></td>
								</tr>

								<tr>
									<th><label for="account_name">Account Name <span style="color:red">*</span></label></th>
									<td><input type="text" name="account_name" id="account_name" value="<?php echo esc_attr( $account->account_name ); ?>" required style="width: 76%;"></td>
								</tr>

								<tr>
									<th><label for="opening_balance">Opening Balance <span style="color:red">*</span></label></th>
									<td><input type="number" step="0.01" name="opening_balance" id="opening_balance" value="<?php echo esc_attr( $account->balance ); ?>" required style="width: 76%;"></td>
								</tr>
							</table>
						</div>

						<div class="add-account-right">
							<label for="note" style="vertical-align: top;"><strong>Note</strong></label>
							<textarea name="note" id="note"><?php echo esc_textarea( $account->note ); ?></textarea>
						</div>
					</div>
					<hr />
					<div class="center-submit">
						<?php submit_button( 'Update Account', 'primary', 'update_account_submit', false ); ?>
						<a href="<?php echo admin_url( 'admin.php?page=orabooks-view-accounts' ); ?>" class="button">Back to List</a>
					</div>
				</form>
			</div>
		<?php
		}
	}
