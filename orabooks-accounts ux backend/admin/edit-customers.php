<?php
/**
 * Edit Customer Page
 * File: edit-customers.php
 * Table: wp_orabooks_db_customers
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Customers {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_customers';

        $customer_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$customer_id) {
            echo '<div class="notice notice-error"><p>❌ Invalid Customer ID.</p></div>';
            return;
        }
		
        $notice = '';
		
        ob_start();
        $customer = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $customer_id));
        if (!$customer) {
            echo '<div class="notice notice-error"><p>❌ Customer not found.</p></div>';
            return;
        }

        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_customer_nonce']) && wp_verify_nonce($_POST['edit_customer_nonce'], 'edit_customer_action')) {
            $customer_name = sanitize_text_field($_POST['customer_name']);
            if (empty($customer_name)) {
                $notice = '<div class="notice notice-error"><p>❌ Customer Name is required.</p></div>';
            } else {
				$current_user = wp_get_current_user();
				$user_id = $current_user->ID;
				$username = $current_user->user_login;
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
					'price_level_type'        => sanitize_text_field($_POST['price_level_type']),
					'price_level'             => floatval($_POST['price_level']),
					'created_date'            => date('Y-m-d'),
					'created_time'            => current_time('mysql'),
					'status'        		  => intval($_POST['status']),
                ];

                // Handle file upload
                if (!empty($_FILES['attachment_1']['name'])) {
                    require_once(ABSPATH . 'wp-admin/includes/file.php');
                    $upload = wp_handle_upload($_FILES['attachment_1'], ['test_form' => false]);
                    if (isset($upload['url'])) {
                        $data['attachment_1'] = esc_url_raw($upload['url']);
                    }
                }

                $updated = $wpdb->update($table_name, $data, ['id' => $customer_id]);

                $notice = $updated !== false
                    ? '<div class="notice notice-success"><p>✅ Customer updated successfully!</p></div>'
                    : '<div class="notice notice-warning"><p>ℹ️ No changes were made.</p></div>';

                // Refresh to reflect updates
                $customer = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $customer_id));
            }
        }
        ob_end_clean();
		
		echo $notice;
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Edit Customer</h1>
            <hr />
            <form method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('edit_customer_action', 'edit_customer_nonce'); ?>
                
                <div style="display:flex; flex-wrap:wrap; gap:20px;">
                    <!-- LEFT COLUMN -->
                    <div style="flex:1; min-width:450px;" class="postbox">
                        <h2 class="hndle"><span style="padding-left: 12px;">Basic Information</span></h2>
                        <div class="inside">
                            <table class="form-table">
                                <tr><th>Customer Name *</th><td><input type="text" name="customer_name" required value="<?php echo esc_attr($customer->customer_name); ?>" class="regular-text"></td></tr>
                                <tr><th>Mobile</th><td><input type="text" name="mobile" value="<?php echo esc_attr($customer->mobile); ?>" class="regular-text"></td></tr>
                                <tr><th>Email</th><td><input type="email" name="email" value="<?php echo esc_attr($customer->email); ?>" class="regular-text"></td></tr>
                                <tr><th>Phone</th><td><input type="text" name="phone" value="<?php echo esc_attr($customer->phone); ?>" class="regular-text"></td></tr>
                                <tr><th>GST Number</th><td><input type="text" name="gstin" value="<?php echo esc_attr($customer->gstin); ?>" class="regular-text"></td></tr>
                                <tr><th>Tax Number</th><td><input type="text" name="tax_number" value="<?php echo esc_attr($customer->tax_number); ?>" class="regular-text"></td></tr>
                                <tr><th>Credit Limit</th><td><input type="number" name="credit_limit" value="<?php echo esc_attr($customer->credit_limit); ?>" class="regular-text"></td></tr>
                                <tr><th>Previous Due</th><td><input type="number" name="opening_balance" value="<?php echo esc_attr($customer->opening_balance); ?>" class="regular-text"></td></tr>
                                <tr><th>Attachment</th>
                                    <td>
                                        <?php if (!empty($customer->attachment_1)) : ?>
                                            <a href="<?php echo esc_url($customer->attachment_1); ?>" target="_blank">View Current File</a><br>
                                        <?php endif; ?>
                                        <input type="file" name="attachment_1"><br><small>Max: 2MB</small>
                                    </td>
                                </tr>
                            </table>

                            <h3>Address Details</h3>
                            <table class="form-table">
                                <tr><th>Country</th>
                                    <td>
                                    <select name="country" id="country" class="regular-text">
                                        <option value="">Loading...</option>
                                    </select>
                                </td>
                                </tr>
                            <tr><th>State</th>
                                <td><select name="state" id="state" class="regular-text">
                                    <option value="">Loading...</option>
                                </select></td></tr>
                            <tr><th>City</th><td><input type="text" name="city" value="<?php echo esc_attr($customer->city); ?>" class="regular-text"></td></tr>
                            <tr><th>Postcode</th><td><input type="text" name="postcode" value="<?php echo esc_attr($customer->postcode); ?>" class="regular-text"></td></tr>
                            <tr><th>Address</th><td><textarea name="address" rows="3" class="large-text" style="width:70%;"><?php echo esc_textarea($customer->address); ?></textarea></td></tr>
                                <tr><th>Location Link</th><td><input type="url" name="location_link" value="<?php echo esc_attr($customer->location_link); ?>" class="regular-text"></td></tr>
                            </table>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div style="flex:1; min-width:450px;" class="postbox">
                        <h2 class="hndle"><span style="padding-left: 12px;">Shipping Address</span></h2>
                        <div class="inside">
                            <table class="form-table">
                                <tr><th>Country</th>
                                    <td><select name="shipping_country" id="shipping_country" class="regular-text"><option value="">Loading...</option></select></td></tr>
                                <tr><th>State</th>
                                    <td><select name="shipping_state" id="shipping_state" class="regular-text"><option value="">Loading...</option></select></td></tr>
                                <tr><th>City</th><td><input type="text" name="shipping_city" value="<?php echo esc_attr($customer->ship_city); ?>" class="regular-text"></td></tr>
                                <tr><th>Postcode</th><td><input type="text" name="shipping_postcode" value="<?php echo esc_attr($customer->ship_postcode); ?>" class="regular-text"></td></tr>
                                <tr><th>Address</th><td><textarea name="shipping_address" rows="3" class="large-text" style="width:70%;"><?php echo esc_textarea($customer->ship_address); ?></textarea></td></tr>
                            </table>

                            <h3>Advanced Settings</h3>
                            <table class="form-table">
                                <tr><th>Price Level Type</th><td>
                                    <select name="price_level_type" class="regular-text">
                                        <option value="Increase" <?php selected($customer->price_level_type, 'Increase'); ?>>Increase</option>
                                        <option value="Decrease" <?php selected($customer->price_level_type, 'Decrease'); ?>>Decrease</option>
                                    </select>
                                </td></tr>
                                <tr><th>Price Level (%)</th><td><input type="number" name="price_level" step="0.01" value="<?php echo esc_attr($customer->price_level); ?>" class="regular-text"></td></tr>
                                <tr><th>Status</th><td>
                                    <select name="status" class="regular-text">
                                        <option value="1" <?php selected($customer->status, 1); ?>>Active</option>
                                        <option value="0" <?php selected($customer->status, 0); ?>>Inactive</option>
                                    </select>
                                </td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <hr />
                <p style="text-align:center; margin: 0;">
                    <?php submit_button('Update Customer', 'primary', 'update_customer', false); ?>
                    <a href="?page=orabooks-view-customers" class="button button-secondary">Back to List</a>
                </p>
            </form>
        </div>

        <!-- Country & State API Scripts -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Saved values from PHP
                const savedData = {
                    billing: {
                        country: "<?php echo esc_js($customer->country_id); ?>",
                        state: "<?php echo esc_js($customer->state_id); ?>"
                    },
                    shipping: {
                        country: "<?php echo esc_js($customer->ship_country_id); ?>",
                        state: "<?php echo esc_js($customer->ship_state_id); ?>"
                    }
                };

                // Elements
                const billingCountrySelect = document.getElementById('country');
                const billingStateSelect = document.getElementById('state');
                const shippingCountrySelect = document.getElementById('shipping_country');
                const shippingStateSelect = document.getElementById('shipping_state');

                // Helper function to load countries
                function loadCountries(selectElement, savedCountry, stateSelectElement, savedState) {
                    fetch('https://restcountries.com/v3.1/all?fields=name')
                        .then(res => res.json())
                        .then(data => {
                            const sorted = data.sort((a, b) => a.name.common.localeCompare(b.name.common));
                            selectElement.innerHTML = '<option value="">Select Country</option>';
                            sorted.forEach(c => {
                                const opt = document.createElement('option');
                                opt.value = c.name.common;
                                opt.textContent = c.name.common;
                                if (c.name.common === savedCountry) {
                                    opt.selected = true;
                                }
                                selectElement.appendChild(opt);
                            });

                            // If a country is pre-selected, load its states
                            if (savedCountry) {
                                loadStates(savedCountry, stateSelectElement, savedState);
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            selectElement.innerHTML = '<option value="">Error loading countries</option>';
                        });
                }

                // Helper function to load states
                function loadStates(countryName, stateSelectElement, savedState) {
                    stateSelectElement.innerHTML = '<option>Loading states...</option>';

                    if (!countryName) {
                        stateSelectElement.innerHTML = '<option value="">Select a country first</option>';
                        return;
                    }

                    fetch('https://countriesnow.space/api/v0.1/countries/states', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                country: countryName
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data && data.data && data.data.states && data.data.states.length) {
                                stateSelectElement.innerHTML = '<option value="">Select State</option>';
                                data.data.states.forEach(st => {
                                    const opt = document.createElement('option');
                                    opt.value = st.name;
                                    opt.textContent = st.name;
                                    if (st.name === savedState) {
                                        opt.selected = true;
                                    }
                                    stateSelectElement.appendChild(opt);
                                });
                            } else {
                                stateSelectElement.innerHTML = '<option value="">No states found</option>';
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            stateSelectElement.innerHTML = '<option value="">Failed to load states</option>';
                        });
                }

                // Initialize Billing Address
                loadCountries(billingCountrySelect, savedData.billing.country, billingStateSelect, savedData.billing.state);

                // Initialize Shipping Address
                loadCountries(shippingCountrySelect, savedData.shipping.country, shippingStateSelect, savedData.shipping.state);

                // Event Listeners for changes
                billingCountrySelect.addEventListener('change', function() {
                    loadStates(this.value, billingStateSelect, '');
                });

                shippingCountrySelect.addEventListener('change', function() {
                    loadStates(this.value, shippingStateSelect, '');
                });
            });
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_API_KEY&libraries=places&callback=initAutocomplete" async defer></script>
        <?php
    }
}
