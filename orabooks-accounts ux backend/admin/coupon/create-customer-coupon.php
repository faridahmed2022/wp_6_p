<?php
// Prevent direct access
if (!defined('ABSPATH')) { exit; }

class OraBooks_Create_Customer_Coupon {

    public static function render() {
        global $wpdb;
        
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_style('jquery-ui-css', 'https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css');
        
        // Fetch customers
        $customers = $wpdb->get_results("SELECT id, customer_name, customer_code FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1 ORDER BY customer_name ASC");
        
        // Fetch master coupons (occasions)
        $coupons = $wpdb->get_results("SELECT id, name, code, value, type, expire_date FROM {$wpdb->prefix}orabooks_db_coupons WHERE status = 1 ORDER BY name ASC");
        
        $nonce = wp_create_nonce('coupon_action_nonce');
        ?>
        
        <div class="wrap">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-user-tag text-emerald-600"></i>
                        Create Customer Coupon
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Assign discount coupons to specific customers</p>
                </div>
                <a href="<?php echo admin_url('admin.php?page=orabooks-customer-coupons-list'); ?>" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-list"></i> Customer Coupons List
                </a>
            </div>

            <!-- Form Container -->
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <!-- Alert Header -->
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 px-6 py-3">
                        <p class="text-white text-sm font-medium flex items-center gap-2">
                            <i class="fa-solid fa-circle-info"></i>
                            Please Enter Valid Data
                        </p>
                    </div>
                    
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                        <h2 class="text-white text-lg font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-user-plus"></i>
                            Assign Coupon to Customer
                        </h2>
                    </div>
                    
                    <!-- Form Body -->
                    <form id="createCustomerCouponForm" class="p-6 space-y-5">
                        <input type="hidden" name="security" value="<?php echo $nonce; ?>">
                        
                        <!-- Customer Name -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-user text-indigo-500 mr-2"></i>
                                Customer Name <span class="text-red-500 ml-1">*</span>
                            </label>
                            <select name="customer_id" id="customer_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white">
                                <option value="">Select Customer</option>
                                <?php foreach ($customers as $customer): ?>
                                    <option value="<?php echo esc_attr($customer->id); ?>">
                                        <?php echo esc_html($customer->customer_name); ?>
                                        <?php if (!empty($customer->customer_code)): ?>
                                            (<?php echo esc_html($customer->customer_code); ?>)
                                        <?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Occasion Name (from Master Coupons) -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-gift text-indigo-500 mr-2"></i>
                                Occasion Name <span class="text-red-500 ml-1">*</span>
                            </label>
                            <select name="coupon_id" id="coupon_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white">
                                <option value="">Select Occasion/Coupon</option>
                                <?php foreach ($coupons as $coupon): ?>
                                    <option value="<?php echo esc_attr($coupon->id); ?>" 
                                            data-value="<?php echo esc_attr($coupon->value); ?>"
                                            data-type="<?php echo esc_attr($coupon->type); ?>"
                                            data-expire="<?php echo esc_attr($coupon->expire_date); ?>"
                                            data-code="<?php echo esc_attr($coupon->code); ?>">
                                        <?php echo esc_html($coupon->name); ?> 
                                        (<?php echo esc_html($coupon->value); ?><?php echo $coupon->type === 'Percentage' ? '%' : ''; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Coupon Code -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-barcode text-indigo-500 mr-2"></i>
                                Coupon Code <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="flex gap-2">
                                <input type="text" name="coupon_code" id="coupon_code" required
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200 bg-gray-50 hover:bg-white"
                                       placeholder="Enter or generate code">
                                <button type="button" id="generateCodeBtn"
                                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl transition-all flex items-center gap-1">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i> Generate
                                </button>
                            </div>
                        </div>
                        
                        <!-- Expire Date -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-calendar-days text-indigo-500 mr-2"></i>
                                Expire Date
                            </label>
                            <input type="text" name="expire_date" id="expire_date"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white datepicker"
                                   placeholder="Select expiry date">
                        </div>
                        
                        <!-- Value & Type Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Coupon Value -->
                            <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-coins text-indigo-500 mr-2"></i>
                                    Coupon Value
                                </label>
                                <input type="number" name="coupon_value" id="coupon_value" step="0.01" min="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white"
                                       placeholder="Enter value">
                            </div>
                            
                            <!-- Coupon Type -->
                            <div class="space-y-2">
                                <label class="flex items-center text-sm font-medium text-gray-700">
                                    <i class="fa-solid fa-percent text-indigo-500 mr-2"></i>
                                    Coupon Type
                                </label>
                                <select name="coupon_type" id="coupon_type"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white">
                                    <option value="">Select Type</option>
                                    <option value="Percentage">Percentage (%)</option>
                                    <option value="Fixed">Fixed Amount</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-align-left text-indigo-500 mr-2"></i>
                                Description
                            </label>
                            <textarea name="description" id="description" rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white resize-none"
                                      placeholder="Optional: Add note for this customer coupon..."></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" id="submitBtn"
                                    class="w-full py-3 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                Save and Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Success Modal -->
        <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 text-center transform transition-all">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Coupon Assigned!</h3>
                <p class="text-gray-600 mb-6">The coupon has been assigned to the customer successfully.</p>
                <div class="flex gap-3 justify-center">
                    <a href="<?php echo admin_url('admin.php?page=orabooks-customer-coupons-list'); ?>" 
                       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all">
                        View List
                    </a>
                    <button onclick="closeModalAndReset()" 
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all">
                        Create Another
                    </button>
                </div>
            </div>
        </div>

        <script>
        jQuery(function($) {
            // Initialize datepicker
            $('.datepicker').datepicker({
                dateFormat: 'yy-mm-dd',
                minDate: 0
            });
            
            // Auto-fill from selected occasion/coupon
            $('#coupon_id').on('change', function() {
                var selected = $(this).find(':selected');
                if (selected.val()) {
                    $('#coupon_value').val(selected.data('value'));
                    $('#coupon_type').val(selected.data('type'));
                    $('#expire_date').val(selected.data('expire'));
                    if (selected.data('code')) {
                        $('#coupon_code').val(selected.data('code') + '-' + Math.random().toString(36).substring(2, 8).toUpperCase());
                    }
                }
            });
            
            // Generate unique coupon code
            $('#generateCodeBtn').on('click', function() {
                var prefix = 'CPN';
                var random = Math.random().toString(36).substring(2, 10).toUpperCase();
                $('#coupon_code').val(prefix + '-' + random);
            });
            
            // Form submission
            $('#createCustomerCouponForm').on('submit', function(e) {
                e.preventDefault();
                
                let $btn = $('#submitBtn');
                let originalText = $btn.html();
                
                $btn.html('<i class="fa-solid fa-spinner fa-spin mr-2"></i> Saving...').prop('disabled', true);
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'insert_customer_coupon',
                        security: $('input[name="security"]').val(),
                        customer_id: $('#customer_id').val(),
                        coupon_id: $('#coupon_id').val(),
                        coupon_code: $('#coupon_code').val(),
                        expire_date: $('#expire_date').val(),
                        coupon_value: $('#coupon_value').val(),
                        coupon_type: $('#coupon_type').val(),
                        description: $('#description').val()
                    },
                    success: function(response) {
                        $btn.html(originalText).prop('disabled', false);
                        
                        if (response.success) {
                            $('#successModal').removeClass('hidden').addClass('flex');
                        } else {
                            alert('Error: ' + (response.data || 'Failed to assign coupon'));
                        }
                    },
                    error: function() {
                        $btn.html(originalText).prop('disabled', false);
                        alert('AJAX Error: Could not save coupon');
                    }
                });
            });
        });
        
        function closeModalAndReset() {
            jQuery('#successModal').removeClass('flex').addClass('hidden');
            jQuery('#createCustomerCouponForm')[0].reset();
        }
        </script>
        
        <?php
    }
}

// AJAX: Insert Customer Coupon
add_action('wp_ajax_insert_customer_coupon', 'orabooks_insert_customer_coupon');
function orabooks_insert_customer_coupon() {
    check_ajax_referer('coupon_action_nonce', 'security');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;

    $customer_id  = intval($_POST['customer_id'] ?? 0);
    $coupon_id    = intval($_POST['coupon_id'] ?? 0);
    $coupon_code  = sanitize_text_field($_POST['coupon_code'] ?? '');
    $expire_input = sanitize_text_field($_POST['expire_date'] ?? '');
    $coupon_value = floatval($_POST['coupon_value'] ?? 0);
    $coupon_type  = sanitize_text_field($_POST['coupon_type'] ?? '');
    $description  = sanitize_textarea_field($_POST['description'] ?? '');

    if ($customer_id <= 0 || $coupon_id <= 0 || $coupon_code === '' || $expire_input === '' || $coupon_value <= 0 || $coupon_type === '') {
        wp_send_json_error('All required fields must be provided');
    }

    // Validate master coupon reference.
    $master_table = $wpdb->prefix . 'orabooks_db_coupons';
    $master_coupon = $wpdb->get_row($wpdb->prepare("SELECT id, name FROM $master_table WHERE id = %d", $coupon_id));
    if (!$master_coupon) {
        wp_send_json_error('Selected coupon does not exist');
    }

    // Parse expiry date (supports both Y-m-d and d-m-Y).
    $expire_date = '';
    $date_obj = DateTime::createFromFormat('Y-m-d', $expire_input);
    if ($date_obj instanceof DateTime) {
        $expire_date = $date_obj->format('Y-m-d');
    } else {
        $date_obj_alt = DateTime::createFromFormat('d-m-Y', $expire_input);
        if ($date_obj_alt instanceof DateTime) {
            $expire_date = $date_obj_alt->format('Y-m-d');
        }
    }

    if ($expire_date === '') {
        wp_send_json_error('Invalid expiry date format');
    }

    $table = $wpdb->prefix . 'orabooks_db_customer_coupons';

    // Prevent duplicate active code for same customer.
    $existing = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM $table WHERE customer_id = %d AND code = %s",
        $customer_id,
        $coupon_code
    ));
    if ($existing) {
        wp_send_json_error('This coupon code is already assigned to the customer');
    }

    $data = [
        'store_id'     => intval($_POST['store_id'] ?? 1),
        'code'         => $coupon_code,
        'name'         => $master_coupon->name,
        'description'  => $description,
        'value'        => $coupon_value,
        'type'         => $coupon_type,
        'expire_date'  => $expire_date,
        'status'       => 1,
        'created_by'   => get_current_user_id(),
        'created_date' => current_time('Y-m-d'),
        'created_time' => current_time('H:i:s'),
        'system_name'  => gethostname(),
        'system_ip'    => $_SERVER['REMOTE_ADDR'] ?? '',
        'customer_id'  => $customer_id,
        'coupon_id'    => $coupon_id,
    ];

    $inserted = $wpdb->insert($table, $data);

    if (!$inserted) {
        wp_send_json_error('Failed to save customer coupon: ' . $wpdb->last_error);
    }

    wp_send_json_success(['id' => $wpdb->insert_id]);
}