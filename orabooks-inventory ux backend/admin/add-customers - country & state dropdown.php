<?php
	/**
	 * Add Customers Page
	 * File: add-customers.php
	 * Table: wp_orabooks_db_customers
	 */

	// Exit if accessed directly
	if (!defined('ABSPATH')) exit;
	  class OraBooks_Add_Customers {

		public static function render() {
			// Handle form submission
			global $wpdb;
			$table_name      = $wpdb->prefix . 'orabooks_db_customers';
			$country_table   = $wpdb->prefix . 'orabooks_db_country';
			$state_table     = $wpdb->prefix . 'orabooks_db_states';

			// Fetch countries and states
			$countries = $wpdb->get_results("SELECT id, country FROM $country_table ORDER BY country ASC");
			$states    = $wpdb->get_results("SELECT id, state FROM $state_table ORDER BY state ASC");

			// Handle form submission
			if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_customer_nonce']) && wp_verify_nonce($_POST['add_customer_nonce'], 'add_customer_action')) {

				$customer_name = sanitize_text_field($_POST['customer_name']);
				if (empty($customer_name)) {
					echo '<div class="notice notice-error"><p>❌ Customer Name is required.</p></div>';
				} else {
					$data = [
						'customer_name'       => $customer_name,
						'mobile'              => sanitize_text_field($_POST['mobile']),
						'email'               => sanitize_email($_POST['email']),
						'phone'               => sanitize_text_field($_POST['phone']),
						'gstin'               => sanitize_text_field($_POST['gstin']),
						'tax_number'          => sanitize_text_field($_POST['tax_number']),
						'credit_limit'        => floatval($_POST['credit_limit']),
						'opening_balance'     => floatval($_POST['opening_balance']),
						'country'             => intval($_POST['country']),
						'state'               => intval($_POST['state']),
						'city'                => sanitize_text_field($_POST['city']),
						'postcode'            => sanitize_text_field($_POST['postcode']),
						'address'             => sanitize_textarea_field($_POST['address']),
						'location_link'       => esc_url_raw($_POST['location_link']),
						'shipping_country'    => intval($_POST['shipping_country']),
						'shipping_state'      => intval($_POST['shipping_state']),
						'shipping_city'       => sanitize_text_field($_POST['shipping_city']),
						'shipping_postcode'   => sanitize_text_field($_POST['shipping_postcode']),
						'shipping_address'    => sanitize_textarea_field($_POST['shipping_address']),
						'shipping_location_link' => esc_url_raw($_POST['shipping_location_link']),
						'price_level_type'    => sanitize_text_field($_POST['price_level_type']),
						'price_level'         => floatval($_POST['price_level']),
						'created_at'          => current_time('mysql'),
					];

					// Handle file upload
					if (!empty($_FILES['attachment_1']['name'])) {
						require_once(ABSPATH . 'wp-admin/includes/file.php');
						$upload = wp_handle_upload($_FILES['attachment_1'], ['test_form' => false]);
						if (isset($upload['url'])) {
							$data['attachment_1'] = esc_url_raw($upload['url']);
						}
					}

					$inserted = $wpdb->insert($table_name, $data);

					echo $inserted
						? '<div class="notice notice-success"><p>✅ Customer added successfully!</p></div>'
						: '<div class="notice notice-error"><p>❌ Failed to add customer.</p></div>';
				}
			}
			?>

			<div class="wrap">
				<h1 class="wp-heading-inline">Add New Customer</h1>
				<hr>

				<form method="post" enctype="multipart/form-data">
					<?php wp_nonce_field('add_customer_action', 'add_customer_nonce'); ?>

					<div class="metabox-holder columns-2" style="display:flex; gap:20px; flex-wrap:wrap;">

						<!-- LEFT COLUMN -->
						<div class="postbox" style="flex:1; min-width:400px;">
							<h2 class="hndle"><span>Basic Information</span></h2>
							<div class="inside">
								<p><label><strong>Customer Name *</strong></label><br>
									<input type="text" name="customer_name" class="regular-text" required>
								</p>
								<p><label><strong>Mobile</strong></label><br>
									<input type="text" name="mobile" class="regular-text">
								</p>
								<p><label><strong>Email</strong></label><br>
									<input type="email" name="email" class="regular-text">
								</p>
								<p><label><strong>Phone</strong></label><br>
									<input type="text" name="phone" class="regular-text">
								</p>
								<p><label><strong>GST Number</strong></label><br>
									<input type="text" name="gstin" class="regular-text">
								</p>
								<p><label><strong>Tax Number</strong></label><br>
									<input type="text" name="tax_number" class="regular-text">
								</p>
								<p><label><strong>Credit Limit</strong></label><br>
									<input type="number" step="0.01" name="credit_limit" class="regular-text" placeholder="-1 for No Limit">
								</p>
								<p><label><strong>Previous Due</strong></label><br>
									<input type="number" step="0.01" name="opening_balance" class="regular-text">
								</p>
								<p><label><strong>Attachment (Max 2MB)</strong></label><br>
									<input type="file" name="attachment_1">
								</p>
							</div>

							<h2 class="hndle"><span>Address Details</span></h2>
							<div class="inside">
								<p><label><strong>Country</strong></label><br>
									<select name="country" class="regular-text">
										<option value="">Select Country</option>
										<?php foreach ($countries as $c): ?>
											<option value="<?php echo esc_attr($c->id); ?>"><?php echo esc_html($c->country); ?></option>
										<?php endforeach; ?>
									</select>
								</p>
								<p><label><strong>State</strong></label><br>
									<select name="state" class="regular-text">
										<option value="">Select State</option>
										<?php foreach ($states as $s): ?>
											<option value="<?php echo esc_attr($s->id); ?>"><?php echo esc_html($s->state); ?></option>
										<?php endforeach; ?>
									</select>
								</p>
								<p><label><strong>City</strong></label><br>
									<input type="text" name="city" class="regular-text">
								</p>
								<p><label><strong>Postcode</strong></label><br>
									<input type="text" name="postcode" class="regular-text">
								</p>
								<p><label><strong>Address</strong></label><br>
									<textarea name="address" rows="3" class="large-text"></textarea>
								</p>
								<p><label><strong>Location Link</strong></label><br>
									<input type="url" name="location_link" class="regular-text">
								</p>
							</div>
						</div>

						<!-- RIGHT COLUMN -->
						<div class="postbox" style="flex:1; min-width:400px;">
							<h2 class="hndle"><span>Shipping Address</span></h2>
							<div class="inside">
								<p><label><strong>Country</strong></label><br>
									<select name="shipping_country" class="regular-text">
										<option value="">Select Country</option>
										<?php foreach ($countries as $c): ?>
											<option value="<?php echo esc_attr($c->id); ?>"><?php echo esc_html($c->country); ?></option>
										<?php endforeach; ?>
									</select>
								</p>
								<p><label><strong>State</strong></label><br>
									<select name="shipping_state" class="regular-text">
										<option value="">Select State</option>
										<?php foreach ($states as $s): ?>
											<option value="<?php echo esc_attr($s->id); ?>"><?php echo esc_html($s->state); ?></option>
										<?php endforeach; ?>
									</select>
								</p>
								<p><label><strong>City</strong></label><br>
									<input type="text" name="shipping_city" class="regular-text">
								</p>
								<p><label><strong>Postcode</strong></label><br>
									<input type="text" name="shipping_postcode" class="regular-text">
								</p>
								<p><label><strong>Address</strong></label><br>
									<textarea name="shipping_address" rows="3" class="large-text"></textarea>
								</p>
								<p><label><strong>Location Link</strong></label><br>
									<input type="url" name="shipping_location_link" class="regular-text">
								</p>
							</div>

							<h2 class="hndle"><span>Advanced Settings</span></h2>
							<div class="inside">
								<p><label><strong>Price Level Type</strong></label><br>
									<select name="price_level_type" class="regular-text">
										<option value="Increase">Increase</option>
										<option value="Decrease">Decrease</option>
									</select>
								</p>
								<p><label><strong>Price Level (%)</strong></label><br>
									<input type="number" step="0.01" name="price_level" class="regular-text">
								</p>
							</div>
						</div>

					</div>

					<p style="text-align:center; margin-top:20px;">
						<?php submit_button('Save Customer', 'primary', 'save_customer', false); ?>
						<a href="<?php echo admin_url(); ?>" class="button button-secondary">Cancel</a>
					</p>
				</form>
			</div>
			<?php
		}
	  }
