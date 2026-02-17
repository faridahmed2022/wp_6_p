<?php
/**
 * Add / Edit Store Configuration
 * File: admin/settings/add-store.php
 * Table: wp_orabooks_db_store
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Store {

    public static function render() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized access');
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_store';
        
        
        // Fetch existing store data (Assuming single store for now, or edit via ID)
        $store_id = isset($_GET['store_id']) ? intval($_GET['store_id']) : 0;
        
        // If no ID passed, check if any store exists and load the first one (for single store systems)
        if (!$store_id) {
            $existing = $wpdb->get_row("SELECT * FROM $table_name ORDER BY id DESC LIMIT 1");
            if ($existing) {
                $store = $existing;
                $store_id = $existing->id;
                $action_label = "Update Store";
            } else {
                $store = null;
                $action_label = "Save Store";
            }
        } else {
            $store = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id=%d", $store_id));
            $action_label = $store ? "Update Store" : "Save Store";
        }
        
        // Auto-Generate Store Code if adding new
        $auto_store_code = '';
        if (!$store) {
            $last_store = $wpdb->get_row("SELECT store_code FROM $table_name ORDER BY id DESC LIMIT 1");
            if ($last_store && preg_match('/ST-(\d+)/', $last_store->store_code, $matches)) {
                $next_num = intval($matches[1]) + 1;
                $auto_store_code = 'ST-' . str_pad($next_num, 6, '0', STR_PAD_LEFT);
            } else {
                $auto_store_code = 'ST-000001';
            }
        }
        
        
        // --- Form Submission Handler ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_store_nonce']) && wp_verify_nonce($_POST['save_store_nonce'], 'save_store_action')) {
            
            // Collect & Sanitize Data
            
            // Store Tab
            $store_code = isset($_POST['store_code']) ? sanitize_text_field($_POST['store_code']) : 'ST-' . time(); // Basic auto-gen if empty
            $store_name = sanitize_text_field($_POST['store_name']);
            
            // System Tab
            $timezone = sanitize_text_field($_POST['timezone']);
            $date_format = sanitize_text_field($_POST['date_format']);
            $time_format = sanitize_text_field($_POST['time_format']);
            $currency_id = intval($_POST['currency_id']);
            $currency_placement = sanitize_text_field($_POST['currency_placement']);
            $decimals = intval($_POST['decimals']);
            $qty_decimals = intval($_POST['qty_decimals']);
            $language = sanitize_text_field($_POST['language']);
            $round_off = isset($_POST['round_off']) ? 1 : 0;
            
            // Sales Tab
            $default_account_id = intval($_POST['default_account_id']);
            $default_sales_discount = floatval($_POST['default_sales_discount']);
            $sales_invoice_format = sanitize_text_field($_POST['sales_invoice_format']);
            $pos_invoice_format   = sanitize_text_field($_POST['pos_invoice_format']);
            $show_mrp_pos         = isset($_POST['show_mrp_pos']) ? 1 : 0;
            $show_paid_change_pos = isset($_POST['show_paid_change_pos']) ? 1 : 0;
            $show_prev_balance    = isset($_POST['show_prev_balance']) ? 1 : 0;
            $num_to_words_format  = sanitize_text_field($_POST['num_to_words_format']);
            $invoice_terms        = isset($_POST['invoice_terms']) ? json_encode($_POST['invoice_terms']) : ''; // Radio buttons may need logic check
            $sales_description    = sanitize_textarea_field($_POST['sales_description']);

            // Prefixes Tab
            $prefixes = [
               'category_init' => sanitize_text_field($_POST['category_init']),
               'supplier_init' => sanitize_text_field($_POST['supplier_init']),
               'purchase_return_init' => sanitize_text_field($_POST['purchase_return_init']),
               'sales_init' => sanitize_text_field($_POST['sales_init']),
               'expense_init' => sanitize_text_field($_POST['expense_init']),
               'quotation_init' => sanitize_text_field($_POST['quotation_init']),
               'sales_payment_init' => sanitize_text_field($_POST['sales_payment_init']),
               'purchase_payment_init' => sanitize_text_field($_POST['purchase_payment_init']),
               'expense_payment_init' => sanitize_text_field($_POST['expense_payment_init']),
               'item_init' => sanitize_text_field($_POST['item_init']),
               'purchase_init' => sanitize_text_field($_POST['purchase_init']),
               'customer_init' => sanitize_text_field($_POST['customer_init']),
               'sales_return_init' => sanitize_text_field($_POST['sales_return_init']),
               'accounts_init' => sanitize_text_field($_POST['accounts_init']),
               'money_transfer_init' => sanitize_text_field($_POST['money_transfer_init']),
               'sales_return_payment_init' => sanitize_text_field($_POST['sales_return_payment_init']),
               'purchase_return_payment_init' => sanitize_text_field($_POST['purchase_return_payment_init']),
               'cust_advance_init' => sanitize_text_field($_POST['cust_advance_init']),
            ];
            
            // Build Data Array for Insert/Update
            $data = [
                'store_code' => $store_code,
                'store_name' => $store_name,
                'mobile' => sanitize_text_field($_POST['mobile']),
                'email' => sanitize_email($_POST['email']),
                'phone' => sanitize_text_field($_POST['phone']),
                'gst_no' => sanitize_text_field($_POST['gst_no']),
                //'tax_number' => sanitize_text_field($_POST['tax_number']),
                //'pan_no' => sanitize_text_field($_POST['pan_no']),
                'store_website' => esc_url_raw($_POST['store_website']),
                'show_signature' => isset($_POST['show_signature']) ? 1 : 0,
                'bank_details' => sanitize_textarea_field($_POST['bank_details']),
                'country' => sanitize_text_field($_POST['country']),
                'state' => sanitize_text_field($_POST['state']),
                'city' => sanitize_text_field($_POST['city']),
                'postcode' => sanitize_text_field($_POST['postcode']),
                'address' => sanitize_textarea_field($_POST['address']),
                
                // System
                'timezone' => $timezone,
                'date_format' => $date_format,
                'time_format' => $time_format,
                'currency_id' => $currency_id,
                'currency_placement' => $currency_placement,
                'decimals' => $decimals,
                'qty_decimals' => $qty_decimals,
                'language_id' => $language,
                'round_off' => $round_off,
                
                // Sales
                'default_account_id' => $default_account_id,
                'sales_discount' => $default_sales_discount,
                'sales_invoice_format_id' => $sales_invoice_format,
                'pos_invoice_format_id' => $pos_invoice_format,
                'mrp_column' => $show_mrp_pos,
                //'show_paid_change_pos' => $show_paid_change_pos,
                'previous_balance_bit' => $show_prev_balance,
                'number_to_words' => $num_to_words_format,
                't_and_c_status' => $invoice_terms, // Logic TBD closer to requirements
                'invoice_terms' => $sales_description,
            ];
            
            // Merge prefixes
            $data = array_merge($data, $prefixes);
            
            // Handle File Uploads
            require_once(ABSPATH . 'wp-admin/includes/file.php');
            
            if (!empty($_FILES['store_logo']['name'])) {
                $upload = wp_handle_upload($_FILES['store_logo'], ['test_form' => false]);
                if (isset($upload['url'])) {
                    $data['store_logo'] = esc_url_raw($upload['url']);
                }
            }
            if (!empty($_FILES['signature_image']['name'])) {
                $upload = wp_handle_upload($_FILES['signature_image'], ['test_form' => false]);
                if (isset($upload['url'])) {
                    $data['signature'] = esc_url_raw($upload['url']);
                }
            }
            
            if ($store_id) {
                // UPDATE
                // $data['updated_at'] = current_time('mysql');
                $updated = $wpdb->update($table_name, $data, ['id' => $store_id]);
                if ($updated !== false) {
                    echo '<div class="notice notice-success"><p>Store configuration updated successfully!</p></div>';
                    // Refresh data
                    $store = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id=%d", $store_id));
                } else {
                    echo '<div class="notice notice-error"><p>Failed to update store configuration.</p></div>';
                }
            } else {
                // INSERT
                $data['created_date'] = date('Y-m-d');
                $data['created_time'] = current_time('mysql');
                $inserted = $wpdb->insert($table_name, $data);
                if ($inserted) {
                     echo '<div class="notice notice-success"><p>Store configuration saved successfully!</p></div>';
                     $store_id = $wpdb->insert_id;
                     $store = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id=%d", $store_id));
                     $action_label = "Update Store";
                } else {
                     echo '<div class="notice notice-error"><p>Failed to save store configuration.</p></div>';
                }
            }
        }
        
        ?>
        <div class="wrap orabooks-wrap">
            <h1>Store Configuration</h1>
            <hr>
            
            <form method="post" enctype="multipart/form-data" id="store-config-form">
                <?php wp_nonce_field('save_store_action', 'save_store_nonce'); ?>
                <input type="hidden" name="store_id" value="<?php echo esc_attr($store_id); ?>">
                
                <!-- TABS -->
                <h2 class="nav-tab-wrapper">
                    <a href="#tab-store" class="nav-tab nav-tab-active">Store</a>
                    <a href="#tab-system" class="nav-tab">System</a>
                    <a href="#tab-sales" class="nav-tab">Sales</a>
                    <a href="#tab-prefixes" class="nav-tab">Prefixes</a>
                </h2>
                
                <div class="tab-content-wrapper">
                    
                    <!-- 1. STORE TAB -->
                    <div id="tab-store" class="tab-pane active">
                        <div class="store-row">
                            <div class="store-col">
                                <div class="form-group">
                                    <label>Store Code</label>
                                    <input type="text" name="store_code" value="<?php echo esc_attr($store->store_code ?? $auto_store_code); ?>" readonly class="regular-text" style="background:#eee;">
                                </div>
                                <div class="form-group">
                                    <label>Store Name *</label>
                                    <input type="text" name="store_name" value="<?php echo esc_attr($store->store_name ?? ''); ?>" required class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Mobile</label>
                                    <input type="text" name="mobile" value="<?php echo esc_attr($store->mobile ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="<?php echo esc_attr($store->email ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" name="phone" value="<?php echo esc_attr($store->phone ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Store Website</label>
                                    <input type="url" name="store_website" value="<?php echo esc_attr($store->store_website ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Bank Details</label>
                                    <textarea name="bank_details" class="large-text" rows="3"><?php echo esc_textarea($store->bank_details ?? ''); ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="address" class="large-text" rows="3"><?php echo esc_textarea($store->address ?? ''); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="store-col">
                                <div class="form-group">
                                    <label>GST Number</label>
                                    <input type="text" name="gst_no" value="<?php echo esc_attr($store->gst_no ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Tax Number</label>
                                    <input type="text" name="tax_number" value="<?php echo esc_attr($store->tax_number ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>PAN Number</label>
                                    <input type="text" name="pan_no" value="<?php echo esc_attr($store->pan_no ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group checkbox-row">
                                    <label>Show Signature on Invoice <input type="checkbox" name="show_signature" value="1" <?php checked($store->show_signature ?? 0, 1); ?>></label>
                                </div>
                                <div class="form-group">
                                    <label>Signature Image</label>
                                    <div class="input-wrap">
                                        <?php if (!empty($store->signature_image)): ?>
                                            <img src="<?php echo esc_url($store->signature_image); ?>" style="max-height:80px; display:block; margin-bottom:5px;">
                                        <?php endif; ?>
                                        <input type="file" name="signature_image" accept="image/*">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Country</label>
                                    <select name="country" id="country" class="regular-text" data-selected="<?php echo esc_attr($store->country ?? ''); ?>">
                                        <option value="">Loading...</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>State</label>
                                    <select name="state" id="state" class="regular-text" data-selected="<?php echo esc_attr($store->state ?? ''); ?>">
                                        <option value="">Select Country First</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>City</label>
                                    <input type="text" name="city" value="<?php echo esc_attr($store->city ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Postcode</label>
                                    <input type="text" name="postcode" value="<?php echo esc_attr($store->postcode ?? ''); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Store Logo</label>
                                    <div class="input-wrap">
                                        <?php if (!empty($store->store_logo)): ?>
                                            <img src="<?php echo esc_url($store->store_logo); ?>" style="max-height:80px; display:block; margin-bottom:5px;">
                                        <?php endif; ?>
                                        <input type="file" name="store_logo" accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 2. SYSTEM TAB -->
                    <div id="tab-system" class="tab-pane" style="display:none;">
                        <div class="store-row">
                            <div class="store-col">
                                <div class="form-group">
                                    <label>Timezone</label>
                                    <select name="timezone" class="regular-text">
                                        <option value="Asia/Dhaka" <?php selected($store->timezone ?? '', 'Asia/Dhaka'); ?>>Asia/Dhaka</option>
                                        <option value="Asia/Kolkata" <?php selected($store->timezone ?? '', 'Asia/Kolkata'); ?>>Asia/Kolkata</option>
                                        <option value="UTC" <?php selected($store->timezone ?? '', 'UTC'); ?>>UTC</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Date Format</label>
                                    <select name="date_format" class="regular-text">
                                        <option value="d-m-Y" <?php selected($store->date_format ?? '', 'd-m-Y'); ?>>dd-mm-yyyy</option>
                                        <option value="Y-m-d" <?php selected($store->date_format ?? '', 'Y-m-d'); ?>>yyyy-mm-dd</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Time Format</label>
                                    <select name="time_format" class="regular-text">
                                        <option value="12" <?php selected($store->time_format ?? '', '12'); ?>>12 Hours</option>
                                        <option value="24" <?php selected($store->time_format ?? '', '24'); ?>>24 Hours</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Currency</label>
                                    <select name="currency_id" class="regular-text">
                                        <option value="1" <?php selected($store->currency_id ?? 0, 1); ?>>BDT ($)</option>
                                        <option value="2" <?php selected($store->currency_id ?? 0, 2); ?>>USD (৳)</option>
                                        <option value="3" <?php selected($store->currency_id ?? 0, 3); ?>>INR (₹)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="store-col">
                                <div class="form-group">
                                    <label>Currency Position</label>
                                    <select name="currency_placement" class="regular-text">
                                        <option value="before" <?php selected($store->currency_placement ?? '', 'before'); ?>>Before Amount</option>
                                        <option value="after" <?php selected($store->currency_placement ?? '', 'after'); ?>>After Amount</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Decimals (Price)</label>
                                    <select name="decimals" class="regular-text">
                                        <option value="2" <?php selected($store->decimals ?? 2, 2); ?>>2</option>
                                        <option value="4" <?php selected($store->decimals ?? 0, 4); ?>>4</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Decimals (Qty)</label>
                                    <select name="qty_decimals" class="regular-text">
                                        <option value="2" <?php selected($store->qty_decimals ?? 2, 2); ?>>2</option>
                                        <option value="0" <?php selected($store->qty_decimals ?? 0, 0); ?>>0</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Language</label>
                                    <select name="language" class="regular-text">
                                        <option value="en" <?php selected($store->language ?? '', 'en'); ?>>English</option>
                                    </select>
                                </div>

                                <div class="form-group checkbox-row">
                                    <label>Enable Round Off <input type="checkbox" name="round_off" value="1" <?php checked($store->round_off ?? 0, 1); ?>></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 3. SALES TAB -->
                    <div id="tab-sales" class="tab-pane" style="display:none;">
                        <div class="store-row">
                            <div class="store-col">
                                <div class="form-group">
                                    <label>Default Account</label>
                                     <select name="default_account_id" class="regular-text">
                                         <option value="">Select Account</option>
                                         <?php 
                                            $accounts = $wpdb->get_results("SELECT id, account_name FROM {$wpdb->prefix}orabooks_ac_accounts WHERE status=1");
                                            foreach($accounts as $acc) {
                                                echo '<option value="'.$acc->id.'" '.selected($store->default_account_id ?? 0, $acc->id, false).'>'.$acc->account_name.'</option>';
                                            }
                                         ?>
                                     </select>
                                </div>
                                <div class="form-group">
                                    <label>Default Sales Discount (%)</label>
                                    <input type="number" step="0.01" name="default_sales_discount" value="<?php echo esc_attr($store->default_sales_discount ?? 0); ?>" class="regular-text">
                                </div>
                                <div class="form-group">
                                    <label>Sales Invoice Format</label>
                                    <select name="sales_invoice_format" class="regular-text">
                                        <option value="Standard" <?php selected($store->sales_invoice_format ?? '', 'Standard'); ?>>Standard</option>
                                        <option value="GST" <?php selected($store->sales_invoice_format ?? '', 'GST'); ?>>Indian GST</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>POS Invoice Format</label>
                                    <select name="pos_invoice_format" class="regular-text">
                                        <option value="Standard" <?php selected($store->pos_invoice_format ?? '', 'Standard'); ?>>Standard</option>
                                        <option value="Thermal" <?php selected($store->pos_invoice_format ?? '', 'Thermal'); ?>>Thermal</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                     <label>Number to Words Format</label>
                                     <select name="num_to_words_format" class="regular-text">
                                         <option value="Indian" <?php selected($store->num_to_words_format ?? '', 'Indian'); ?>>Indian (Lakhs/Crores)</option>
                                         <option value="International" <?php selected($store->num_to_words_format ?? '', 'International'); ?>>International (Millions)</option>
                                     </select>
                                </div>
                            </div>
                            <div class="store-col">
                                <div class="form-group">
                                    <label><b>POS Settings</b></label>
                                    <div class="input-wrap">
                                        <label>Show MRP on POS <input type="checkbox" name="show_mrp_pos" value="1" <?php checked($store->show_mrp_pos ?? 0, 1); ?>></label><br>
                                        <label>Show Paid & Change Return <input type="checkbox" name="show_paid_change_pos" value="1" <?php checked($store->show_paid_change_pos ?? 0, 1); ?>></label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label><b>Other Settings</b></label>
                                    <div class="input-wrap">
                                        <label>Show Previous Balance on Invoice <input type="checkbox" name="show_prev_balance" value="1" <?php checked($store->show_prev_balance ?? 0, 1); ?>></label>
                                    </div>
                                </div>
                                <div class="form-group">
                                     <label><b>Invoice Terms and Conditions</b></label>
                                     <div class="input-wrap">
                                         <label>Show on Invoice <input type="checkbox" name="invoice_terms[]" value="show_invoice"></label><br>
                                         <label>Hide on Invoice <input type="checkbox" name="invoice_terms[]" value="hide_invoice"></label><br>
                                         <label>Show on POS Invoice <input type="checkbox" name="invoice_terms[]" value="show_pos"></label><br>
                                         <label>Hide on POS Invoice <input type="checkbox" name="invoice_terms[]" value="hide_pos"></label>
                                     </div>
                                </div>
                                <div class="form-group">
                                     <label>Description (Terms)</label>
                                     <textarea name="sales_description" class="large-text" rows="3"><?php echo esc_textarea($store->sales_description ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 4. PREFIXES TAB -->
                    <div id="tab-prefixes" class="tab-pane" style="display:none;">
                        <p>Set the initial prefix code for auto-generated numbers.</p>
                        <div class="store-row">
                            <?php 
                            $fields = [
                                'category_init' => 'Category', 'supplier_init' => 'Supplier', 'purchase_return_init' => 'Purchase Return',
                                'sales_init' => 'Sales', 'expense_init' => 'Expense', 'quotation_init' => 'Quotation',
                                'sales_payment_init' => 'Sales Payment', 'purchase_payment_init' => 'Purchase Payment', 'expense_payment_init' => 'Expense Payment',
                                'item_init' => 'Item', 'purchase_init' => 'Purchase', 'customer_init' => 'Customer',
                                'sales_return_init' => 'Sales Return', 'accounts_init' => 'Accounts', 'money_transfer_init' => 'Money Transfer',
                                'sales_return_payment_init' => 'Sales Return Payment', 'purchase_return_payment_init' => 'Purchase Return Payment', 'cust_advance_init' => 'Cust Advance Payments'
                            ];
                            
                            // Split into two columns array
                            $chunks = array_chunk($fields, ceil(count($fields) / 2), true);
                            
                            foreach ($chunks as $chunk) {
                                echo '<div class="store-col">';
                                foreach ($chunk as $key => $label) {
                                    echo '<div class="form-group">';
                                    echo '<label>'.$label.'</label>';
                                    echo '<input type="text" name="'.$key.'" value="'.esc_attr($store->$key ?? '').'" class="regular-text">';
                                    echo '</div>';
                                }
                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>
                    
                </div>
                
                <hr>
                <p class="submit">
                    <button type="submit" class="button button-primary button-large"><?php echo $action_label; ?></button>
                </p>
            </form>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab Switching Logic
            const tabs = document.querySelectorAll('.nav-tab');
            const panes = document.querySelectorAll('.tab-pane');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active classes
                    tabs.forEach(t => t.classList.remove('nav-tab-active'));
                    panes.forEach(p => p.style.display = 'none');
                    
                    // Activate this
                    this.classList.add('nav-tab-active');
                    const target = this.getAttribute('href');
                    document.querySelector(target).style.display = 'block';
                });
            });
            
            // Country & State Logic (Reused from Add Customer)
            const countrySelect = document.getElementById('country');
            const stateSelect   = document.getElementById('state');
            const selectedCountryName = countrySelect.dataset.selected;
            const selectedStateName   = stateSelect.dataset.selected;
            
            // 1. Load Countries
            fetch('https://restcountries.com/v3.1/all?fields=name')
                .then(res => res.json())
                .then(data => {
                    const sorted = data.sort((a,b)=>a.name.common.localeCompare(b.name.common));
                    countrySelect.innerHTML = '<option value="">Select Country</option>';
                    sorted.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.name.common;
                        opt.textContent = c.name.common;
                        if (c.name.common === selectedCountryName) {
                            opt.selected = true;
                        }
                        countrySelect.appendChild(opt);
                    });
                    
                    // If pre-selected, trigger state load
                    if (selectedCountryName) {
                        loadStates(selectedCountryName, selectedStateName);
                    }
                })
                .catch(err => console.error('Error loading countries:', err));
                
            // 2. Change Listener
            countrySelect.addEventListener('change', function() {
                loadStates(this.value, '');
            });
            
            function loadStates(country, selectedState) {
                if (!country) {
                    stateSelect.innerHTML = '<option value="">Select Country First</option>';
                    return;
                }
                
                stateSelect.innerHTML = '<option>Loading...</option>';
                
                fetch('https://countriesnow.space/api/v0.1/countries/states', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ country: country })
                })
                .then(res => res.json())
                .then(data => {
                    if (data && data.data && data.data.states) {
                        stateSelect.innerHTML = '<option value="">Select State</option>';
                        data.data.states.forEach(st => {
                            const opt = document.createElement('option');
                            opt.value = st.name;
                            opt.textContent = st.name;
                            if (st.name === selectedState) {
                                opt.selected = true;
                            }
                            stateSelect.appendChild(opt);
                        });
                    } else {
                        stateSelect.innerHTML = '<option value="">No states found</option>';
                    }
                })
                .catch(err => {
                    console.error('Error loading states:', err);
                    stateSelect.innerHTML = '<option value="">Error</option>';
                });
            }
        });
        </script>
        
        <style>
             .tab-content-wrapper { background: #fff; padding: 20px; border: 1px solid #ccc; border-top: none; }
             /* Fix WP Admin styles overlap if any */
             .nav-tab-wrapper { margin-bottom: 0; }
             
             /* 2 Column Layout SCSS-like */
             .store-row {
                 display: flex;
                 flex-wrap: wrap;
                 margin: 0 -15px;
             }
             .store-col {
                 flex: 0 0 50%;
                 max-width: 50%;
                 padding: 0 15px;
                 box-sizing: border-box;
             }
             @media(max-width: 782px) {
                 .store-col {
                     flex: 0 0 100%;
                     max-width: 100%;
                 }
                 /* Stack on small screens */
                 .form-group {
                    display: block !important;
                 }
                 .form-group label {
                    flex: 0 0 100% !important;
                    max-width: 100% !important;
                    padding-right: 0 !important;
                    margin-bottom: 5px !important;
                 }
                 .form-group input, .form-group select, .form-group textarea {
                    flex: 0 0 100% !important;
                    max-width: 100% !important;
                 }
             }
             .form-group {
                 margin-bottom: 20px;
                 display: flex;
                 align-items: center;
             }
             .form-group label {
                 display: block;
                 font-weight: 600;
                 margin-bottom: 0;
                 flex: 0 0 30%;
                 max-width: 30%;
                 padding-right: 15px;
                 box-sizing: border-box;
             }
             .form-group input[type="text"],
             .form-group input[type="email"],
             .form-group input[type="url"],
             .form-group input[type="number"],
             .form-group select,
             .form-group textarea,
             .form-group .input-wrap {
                 width: 100%;
                 max-width: 70%;
                 flex: 0 0 70%;
             }
             
             /* Checkbox Row Styling */
             .form-group.checkbox-row label {
                 flex: 0 0 100%;
                 max-width: 100%;
                 display: flex;
                 align-items: center;
                 justify-content: space-between; /* Text left, Checkbox right? Or just inline? */
                 /* User said "Check boxes should be at right of text". */
                 justify-content: flex-start;
             }
             .form-group.checkbox-row label input {
                 margin-left: 10px;
                 width: auto;
                 flex: 0 0 auto;
             }
             
             /* Input Group fixes */
             .input-wrap label {
                 /* Reset label styles inside input-wrap for checkboxes/radios */
                 flex: initial !important; 
                 max-width: initial !important;
                 display: inline-block;
                 margin-right: 15px;
                 font-weight: normal;
             }
             .input-wrap br {
                 /* Ensure breaks work if needed, or use block layout */
             }
         </style>
        <?php
    }
}
?>
