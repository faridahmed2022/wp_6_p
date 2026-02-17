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
			$table_name = $wpdb->prefix . 'orabooks_db_customers';

			// Handle form submission
			if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_customer_nonce']) && wp_verify_nonce($_POST['add_customer_nonce'], 'add_customer_action')) {
			
				$customer_name = sanitize_text_field($_POST['customer_name']);
				if (empty($customer_name)) {
					echo '<div class="notice notice-error"><p>❌ Customer Name is required.</p></div>';
				} else {
					if ( is_user_logged_in() ) {
						$current_user = wp_get_current_user();
						$user_id  = $current_user->ID;
						$username = $current_user->user_login;
						$storeid  = $current_user->store_id;
						
						// echo "Logged-in Username: " . $username . "<br>";
						// echo "Logged-in User ID: " . $user_id;
					} else {
						echo "No user is currently logged in.";
					}
					//IPv4 Address of my pc and pc username
					$system_ip   = sanitize_text_field( getHostByName(getHostName()));
					$system_name = sanitize_text_field( gethostname() );
					$data = [
						'customer_name'           => $customer_name,
						'mobile'                  => sanitize_text_field($_POST['mobile']),
						'phone'                   => sanitize_text_field($_POST['phone']),
						'email'                   => sanitize_email($_POST['email']),
						'gstin'                   => sanitize_text_field($_POST['gstin']),
						'tax_number'              => sanitize_text_field($_POST['tax_number']),
						'credit_limit'            => floatval($_POST['credit_limit']),
						'opening_balance'         => floatval($_POST['opening_balance']),
						'country_id'              => sanitize_text_field($_POST['country']),
						'state_id'                => sanitize_text_field($_POST['state']),
						'city'                    => sanitize_text_field($_POST['city']),
						'postcode'                => sanitize_text_field($_POST['postcode']),
						'address'                 => sanitize_textarea_field($_POST['address']),
						'location_link'           => esc_url_raw($_POST['location_link']),
						'ship_country_id'         => sanitize_text_field($_POST['shipping_country']),
						'ship_state_id'           => sanitize_text_field($_POST['shipping_state']),
						'ship_city'               => sanitize_text_field($_POST['shipping_city']),
						'ship_postcode'           => sanitize_text_field($_POST['shipping_postcode']),
						'ship_address'            => sanitize_textarea_field($_POST['shipping_address']),
						'system_ip'     		  => $system_ip,
						'system_name'   		  => $system_name,
						'created_by'   		  	  => $user_id,
						//'shipping_location_link'  => esc_url_raw($_POST['shipping_location_link']),
						'price_level_type'        => sanitize_text_field($_POST['price_level_type']),
						'price_level'             => floatval($_POST['price_level']),
						'created_date'            => date('Y-m-d'),
						'created_time'            => current_time('mysql'),
						'status'        		  => 1,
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
				<hr />

				<form method="post" enctype="multipart/form-data">
					<?php wp_nonce_field('add_customer_action', 'add_customer_nonce'); ?>

					<div style="display:flex; flex-wrap:wrap; gap:20px;">
						
						<!-- LEFT COLUMN -->
						<div style="flex:1; min-width:450px;" class="postbox">
							<h2 class="hndle"><span style="padding-left: 12px;">Basic Information</span></h2>
							<div class="inside">
								<table class="form-table">
									<tr><th>Customer Name *</th><td><input type="text" name="customer_name" required class="regular-text"></td></tr>
									<tr><th>Mobile</th><td><input type="text" name="mobile" class="regular-text"></td></tr>
									<tr><th>Email</th><td><input type="email" name="email" class="regular-text"></td></tr>
									<tr><th>Phone</th><td><input type="text" name="phone" class="regular-text"></td></tr>
									<tr><th>GST Number</th><td><input type="text" name="gstin" class="regular-text"></td></tr>
									<tr><th>Tax Number</th><td><input type="text" name="tax_number" class="regular-text"></td></tr>
									<tr><th>Credit Limit</th><td><input type="number" name="credit_limit" class="regular-text" placeholder="-1 for No Limit"></td></tr>
									<tr><th>Previous Due</th><td><input type="number" name="opening_balance" class="regular-text"></td></tr>
									<tr><th>Attachment</th><td><input type="file" name="attachment_1"><br><small>Max: 2MB</small></td></tr>
								</table>
								
								<h3>Address Details</h3>
								<table class="form-table">
									<tr><th>Country</th><td>
										<select name="country" id="country" class="regular-text"><option value="">Loading...</option></select>
									</td></tr>
									<tr><th>State</th><td><select name="state" id="state" class="regular-text"><option value="">Loading...</option></select></td></tr>
									<tr><th>City</th><td><input type="text" name="city" class="regular-text"></td></tr>
									<tr><th>Postcode</th><td><input type="text" name="postcode" class="regular-text"></td></tr>
									<tr><th>Address</th><td><textarea name="address" rows="3" class="large-text" style="width: 70%;"></textarea></td></tr>
									<tr><th>Location Link</th><td><input type="url" name="location_link" class="regular-text"></td></tr>
								</table>
							</div>
						</div>
						
						<!-- RIGHT COLUMN -->
						<div style="flex:1; min-width:450px;" class="postbox">
							<h2 class="hndle"><span style="padding-left: 12px;">Shipping Address</span></h2>
							<div class="inside">
								<table class="form-table">
									<tr><th>Country</th><td>
										<select name="shipping_country" id="shipping_country" class="regular-text"><option value="">Loading...</option></select>
									</td></tr>
									<tr><th>State</th><td><select name="shipping_state" id="shipping_state" class="regular-text"><option value="">Loading...</option></select></td></tr>
									<tr><th>City</th><td><input type="text" name="shipping_city" class="regular-text"></td></tr>
									<tr><th>Postcode</th><td><input type="text" name="shipping_postcode" class="regular-text"></td></tr>
									<tr><th>Address</th><td><textarea name="shipping_address" rows="3" class="large-text" style="width: 70%;"></textarea></td></tr>
									<tr><th>Location Link</th><td><input type="url" name="shipping_location_link" class="regular-text"></td></tr>
								</table>
								
								<h3>Advanced Settings</h3>
								<table class="form-table">
									<tr><th>Price Level Type</th><td>
										<select name="price_level_type" class="regular-text">
											<option value="Increase">Increase</option>
											<option value="Decrease">Decrease</option>
										</select>
									</td></tr>
									<tr><th>Price Level (%)</th><td><input type="number" name="price_level" step="0.01" class="regular-text"></td></tr>
								</table>
							</div>
						</div>
					</div>
					<hr />
					<p style="text-align:center; margin: 0;">
						<?php submit_button('Save Customer', 'primary', 'save_customer', false); ?>
						<a href="<?php echo admin_url( 'admin.php?page=orabooks-view-customers' ); ?>" class="button">Back to List</a>
						<a href="<?php echo admin_url(); ?>" class="button button-secondary">Cancel</a>
					</p>
				</form>
			</div>
			
			<!-- Load Country + Google API -->
			<!-- Load Country + Google API -->
			<script>
				document.addEventListener('DOMContentLoaded', function() {
					const countrySelect = document.getElementById('country');
					const stateSelect   = document.getElementById('state');
					
					// 1️⃣ Load all countries
					fetch('https://restcountries.com/v3.1/all?fields=name')
						.then(res => res.json())
						.then(data => {
							const sorted = data.sort((a,b)=>a.name.common.localeCompare(b.name.common));
							countrySelect.innerHTML = '<option value="">Select Country</option>';
							sorted.forEach(c => {
								const opt = document.createElement('option');
								opt.value = c.name.common;
								opt.textContent = c.name.common;
								countrySelect.appendChild(opt);
							});
						})
						.catch(err => {
							console.error(err);
							countrySelect.innerHTML = '<option value="">Error loading countries</option>';
						});
					
					// 2️⃣ When country changes → Load states
					countrySelect.addEventListener('change', function() {
						const selectedCountry = this.value;
						// console.log(stateSelect);
						stateSelect.innerHTML = '<option>Loading states...</option>';
						
						if (!selectedCountry) {
							stateSelect.innerHTML = '<option value="">Select a country first</option>';
							return;
						}

						fetch('https://countriesnow.space/api/v0.1/countries/states', {
							method: 'POST',
							headers: { 'Content-Type': 'application/json' },
							body: JSON.stringify({ country: selectedCountry })
						})
						.then(res => res.json())
						.then(data => {
							if (data && data.data && data.data.states && data.data.states.length) {
								stateSelect.innerHTML = '<option value="">Select State</option>';
								data.data.states.forEach(st => {
									const opt = document.createElement('option');
									opt.value = st.name;
									opt.textContent = st.name;
									stateSelect.appendChild(opt);
								});
							} else {
								stateSelect.innerHTML = '<option value="">No states found</option>';
							}
						})
						.catch(err => {
							console.error(err);
							stateSelect.innerHTML = '<option value="">Failed to load states</option>';
						});
					});
				});
				
				document.addEventListener('DOMContentLoaded', function() {
					const countrySelect1 = document.getElementById('shipping_country');
					const stateSelect1   = document.getElementById('shipping_state');
					
					// 1️⃣ Load all countries
					fetch('https://restcountries.com/v3.1/all?fields=name')
						.then(res => res.json())
						.then(data => {
							const sorted = data.sort((a,b)=>a.name.common.localeCompare(b.name.common));
							countrySelect1.innerHTML = '<option value="">Select Country</option>';
							sorted.forEach(c => {
								const opt = document.createElement('option');
								opt.value = c.name.common;
								opt.textContent = c.name.common;
								countrySelect1.appendChild(opt);
							});
						})
						.catch(err => {
							console.error(err);
							countrySelect.innerHTML = '<option value="">Error loading countries</option>';
						});
					
					// 2️⃣ When country changes → Load states
					countrySelect1.addEventListener('change', function() {
						const selectedCountry = this.value;
						// console.log(stateSelect1);
						stateSelect1.innerHTML = '<option>Loading states...</option>';
						
						if (!selectedCountry) {
							stateSelect1.innerHTML = '<option value="">Select a country first</option>';
							return;
						}

						fetch('https://countriesnow.space/api/v0.1/countries/states', {
							method: 'POST',
							headers: { 'Content-Type': 'application/json' },
							body: JSON.stringify({ country: selectedCountry })
						})
						.then(res => res.json())
						.then(data => {
							if (data && data.data && data.data.states && data.data.states.length) {
								stateSelect1.innerHTML = '<option value="">Select State</option>';
								data.data.states.forEach(st => {
									const opt = document.createElement('option');
									opt.value = st.name;
									opt.textContent = st.name;
									stateSelect1.appendChild(opt);
								});
							} else {
								stateSelect1.innerHTML = '<option value="">No states found</option>';
							}
						})
						.catch(err => {
							console.error(err);
							stateSelect1.innerHTML = '<option value="">Failed to load states</option>';
						});
					});
				});
			</script>
			<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_API_KEY&libraries=places&callback=initAutocomplete" async defer></script>
			<?php
		}
	  }
