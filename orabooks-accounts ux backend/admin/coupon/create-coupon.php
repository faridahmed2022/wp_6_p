<?php
// Prevent direct access
if (!defined('ABSPATH')) { exit; }

class OraBooks_Create_Coupon {

    public static function render() {
        global $wpdb;
        
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_style('jquery-ui-css', 'https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css');
        
        $nonce = wp_create_nonce('coupon_action_nonce');
        ?>
        
        <div class="wrap">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-ticket text-indigo-600"></i>
                        Discount Coupon
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Create master discount coupons for occasions</p>
                </div>
                <a href="<?php echo admin_url('admin.php?page=orabooks-coupons-master'); ?>" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-list"></i> View Coupons Master
                </a>
            </div>

            <!-- Form Container -->
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                        <h2 class="text-white text-lg font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-plus-circle"></i>
                            Create New Coupon
                        </h2>
                    </div>
                    
                    <!-- Form Body -->
                    <form id="createCouponForm" class="p-6 space-y-5">
                        <input type="hidden" name="security" value="<?php echo $nonce; ?>">
                        
                        <!-- Occasion Name -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-gift text-indigo-500 mr-2"></i>
                                Occasion Name <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" name="occasion_name" id="occasion_name" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white"
                                   placeholder="e.g., New Year Sale, Eid Discount, Anniversary">
                        </div>
                        
                        <!-- Expire Date -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-calendar-days text-indigo-500 mr-2"></i>
                                Expire Date <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" name="expire_date" id="expire_date" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white datepicker"
                                   placeholder="Select expiry date">
                        </div>
                        
                        <!-- Coupon Value & Type Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Coupon Value -->
                            <div class="space-y-2">
                                <label class="flex items-center text-sm font-medium text-gray-700">
                                    <i class="fa-solid fa-coins text-indigo-500 mr-2"></i>
                                    Coupon Value <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="number" name="coupon_value" id="coupon_value" required step="0.01" min="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white"
                                       placeholder="Enter value">
                            </div>
                            
                            <!-- Coupon Type -->
                            <div class="space-y-2">
                                <label class="flex items-center text-sm font-medium text-gray-700">
                                    <i class="fa-solid fa-percent text-indigo-500 mr-2"></i>
                                    Coupon Type <span class="text-red-500 ml-1">*</span>
                                </label>
                                <select name="coupon_type" id="coupon_type" required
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
                                      placeholder="Optional: Add coupon description or terms..."></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" id="submitCouponBtn"
                                    class="w-full py-3 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                Save Coupon
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Info Card -->
                <div class="mt-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-lightbulb text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-blue-900">Pro Tip</h4>
                            <p class="text-sm text-blue-700 mt-1">
                                Create occasion-based coupons here, then assign them to specific customers from the "Create Customer Coupon" page.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Success Modal -->
        <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 text-center transform transition-all">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Coupon Created!</h3>
                <p class="text-gray-600 mb-6">Your discount coupon has been saved successfully.</p>
                <div class="flex gap-3 justify-center">
                    <a href="<?php echo admin_url('admin.php?page=orabooks-coupons-master'); ?>" 
                       class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all">
                        View List
                    </a>
                    <button onclick="closeModalAndReset()" 
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all">
                        Create Another
                    </button>
                </div>
            </div>
        </div>

        <script>
        jQuery(function($) {
            // Initialize datepicker
            $('.datepicker').datepicker({
                dateFormat: 'dd-mm-yy',
                minDate: 0
            });
            
            // Form submission
            $('#createCouponForm').on('submit', function(e) {
                e.preventDefault();
                
                let $btn = $('#submitCouponBtn');
                let originalText = $btn.html();
                
                $btn.html('<i class="fa-solid fa-spinner fa-spin mr-2"></i> Saving...').prop('disabled', true);
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'insert_coupon',
                        security: $('input[name="security"]').val(),
                        occasion_name: $('#occasion_name').val(),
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
                            alert('Error: ' + (response.data || 'Failed to save coupon'));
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
            jQuery('#createCouponForm')[0].reset();
        }
        </script>
        
        <?php
    }
}

// AJAX: Insert Master Coupon
add_action('wp_ajax_insert_coupon', 'orabooks_insert_coupon');
function orabooks_insert_coupon() {
    check_ajax_referer('coupon_action_nonce', 'security');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;

    $occasion_name = sanitize_text_field($_POST['occasion_name'] ?? '');
    $expire_input  = sanitize_text_field($_POST['expire_date'] ?? '');
    $coupon_value  = floatval($_POST['coupon_value'] ?? 0);
    $coupon_type   = sanitize_text_field($_POST['coupon_type'] ?? '');
    $description   = sanitize_textarea_field($_POST['description'] ?? '');

    if ($occasion_name === '' || $expire_input === '' || $coupon_value <= 0 || $coupon_type === '') {
        wp_send_json_error('All required fields must be provided');
    }

    // Support both dd-mm-yy (UI) and Y-m-d (fallback) inputs.
    $expire_date = '';
    $date_obj = DateTime::createFromFormat('d-m-Y', $expire_input);
    if ($date_obj instanceof DateTime) {
        $expire_date = $date_obj->format('Y-m-d');
    } else {
        $date_obj_alt = DateTime::createFromFormat('Y-m-d', $expire_input);
        if ($date_obj_alt instanceof DateTime) {
            $expire_date = $date_obj_alt->format('Y-m-d');
        }
    }

    if ($expire_date === '') {
        wp_send_json_error('Invalid expiry date format');
    }

    $table = $wpdb->prefix . 'orabooks_db_coupons';

    // Generate a unique coupon code.
    $code = '';
    do {
        $code = 'CPN-' . strtoupper(wp_generate_password(6, false, false));
        $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE code = %s", $code));
    } while ($exists);

    $data = [
        'store_id'     => intval($_POST['store_id'] ?? 1),
        'code'         => $code,
        'name'         => $occasion_name,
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
    ];

    $inserted = $wpdb->insert($table, $data);

    if (!$inserted) {
        wp_send_json_error('Failed to save coupon: ' . $wpdb->last_error);
    }

    wp_send_json_success([
        'id'   => $wpdb->insert_id,
        'code' => $code,
    ]);
}