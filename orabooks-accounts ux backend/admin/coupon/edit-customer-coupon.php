<?php
// Prevent direct access
if (!defined('ABSPATH')) { exit; }

class OraBooks_Edit_Customer_Coupon {

    public static function render() {
        global $wpdb;

        $cc_table = $wpdb->prefix . 'orabooks_db_customer_coupons';
        $customers = $wpdb->get_results("SELECT id, customer_name, customer_code FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1 ORDER BY customer_name ASC");
        $coupons = $wpdb->get_results("SELECT id, name, code, value, type, expire_date FROM {$wpdb->prefix}orabooks_db_coupons WHERE status = 1 ORDER BY name ASC");

        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $row = $id ? $wpdb->get_row($wpdb->prepare("SELECT * FROM $cc_table WHERE id = %d", $id)) : null;

        if (!$row) {
            echo '<div class="wrap"><div class="notice notice-error"><p>Customer coupon not found.</p></div></div>';
            return;
        }

        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_style('jquery-ui-css', 'https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css');

        $nonce = wp_create_nonce('coupon_action_nonce');
        $display_expire = $row->expire_date ? date('d-m-Y', strtotime($row->expire_date)) : '';
        ?>

        <div class="wrap">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-pen text-indigo-600"></i>
                        Edit Customer Coupon
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Update assigned coupon details</p>
                </div>
                <a href="<?php echo admin_url('admin.php?page=orabooks-customer-coupons-list'); ?>" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-list"></i> Back to List
                </a>
            </div>

            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                        <h2 class="text-white text-lg font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-user-tag"></i>
                            Coupon Code: <?php echo esc_html($row->code); ?>
                        </h2>
                    </div>

                    <form id="editCustomerCouponForm" class="p-6 space-y-5">
                        <input type="hidden" name="security" value="<?php echo $nonce; ?>">
                        <input type="hidden" id="cc_id" value="<?php echo intval($row->id); ?>">

                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-user text-indigo-500 mr-2"></i>
                                Customer Name <span class="text-red-500 ml-1">*</span>
                            </label>
                            <select id="customer_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white">
                                <option value="">Select Customer</option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?php echo esc_attr($c->id); ?>" <?php selected($row->customer_id, $c->id); ?>>
                                        <?php echo esc_html($c->customer_name); ?><?php echo $c->customer_code ? ' (' . esc_html($c->customer_code) . ')' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-gift text-indigo-500 mr-2"></i>
                                Occasion Name <span class="text-red-500 ml-1">*</span>
                            </label>
                            <select id="coupon_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white">
                                <option value="">Select Occasion/Coupon</option>
                                <?php foreach ($coupons as $cp): ?>
                                    <option value="<?php echo esc_attr($cp->id); ?>" 
                                            data-value="<?php echo esc_attr($cp->value); ?>"
                                            data-type="<?php echo esc_attr($cp->type); ?>"
                                            data-expire="<?php echo esc_attr($cp->expire_date); ?>"
                                            data-code="<?php echo esc_attr($cp->code); ?>"
                                            <?php selected($row->coupon_id, $cp->id); ?>>
                                        <?php echo esc_html($cp->name); ?> (<?php echo esc_html($cp->value); ?><?php echo $cp->type === 'Percentage' ? '%' : ''; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-barcode text-indigo-500 mr-2"></i>
                                Coupon Code <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" id="coupon_code" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white"
                                   value="<?php echo esc_attr($row->code); ?>">
                        </div>

                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-calendar-days text-indigo-500 mr-2"></i>
                                Expire Date
                            </label>
                            <input type="text" id="expire_date"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white datepicker"
                                   value="<?php echo esc_attr($display_expire); ?>">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="flex items-center text-sm font-medium text-gray-700">
                                    <i class="fa-solid fa-coins text-indigo-500 mr-2"></i>
                                    Coupon Value
                                </label>
                                <input type="number" id="coupon_value" step="0.01" min="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white"
                                       value="<?php echo esc_attr($row->value); ?>">
                            </div>

                            <div class="space-y-2">
                                <label class="flex items-center text-sm font-medium text-gray-700">
                                    <i class="fa-solid fa-percent text-indigo-500 mr-2"></i>
                                    Coupon Type
                                </label>
                                <select id="coupon_type"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white">
                                    <option value="">Select Type</option>
                                    <option value="Percentage" <?php selected($row->type, 'Percentage'); ?>>Percentage (%)</option>
                                    <option value="Fixed" <?php selected($row->type, 'Fixed'); ?>>Fixed Amount</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-align-left text-indigo-500 mr-2"></i>
                                Description
                            </label>
                            <textarea id="description" rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white resize-none"
                                      placeholder="Optional: Add note for this customer coupon..."><?php echo esc_textarea($row->description); ?></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-medium text-gray-700">
                                <i class="fa-solid fa-toggle-on text-indigo-500 mr-2"></i>
                                Status
                            </label>
                            <select id="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-gray-50 hover:bg-white">
                                <option value="1" <?php selected($row->status, 1); ?>>Active</option>
                                <option value="0" <?php selected($row->status, 0); ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="pt-4">
                            <button type="submit" id="updateCustomerCouponBtn"
                                    class="w-full py-3 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                Update Coupon
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-circle-info text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-blue-900">Tip</h4>
                            <p class="text-sm text-blue-700 mt-1">
                                Changing status here immediately affects customer usage of this coupon code.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 text-center transform transition-all">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Customer Coupon Updated!</h3>
                <p class="text-gray-600 mb-6">Changes have been saved successfully.</p>
                <div class="flex gap-3 justify-center">
                    <a href="<?php echo admin_url('admin.php?page=orabooks-customer-coupons-list'); ?>" 
                       class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all">
                        Back to List
                    </a>
                    <button onclick="closeCustomerEditModal()" 
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all">
                        Continue Editing
                    </button>
                </div>
            </div>
        </div>

        <script>
        jQuery(function($) {
            $('.datepicker').datepicker({
                dateFormat: 'dd-mm-yy',
                minDate: 0
            });

            $('#editCustomerCouponForm').on('submit', function(e) {
                e.preventDefault();

                let $btn = $('#updateCustomerCouponBtn');
                let originalText = $btn.html();

                $btn.html('<i class="fa-solid fa-spinner fa-spin mr-2"></i> Saving...').prop('disabled', true);

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'update_customer_coupon',
                        security: $('input[name="security"]').val(),
                        id: $('#cc_id').val(),
                        customer_id: $('#customer_id').val(),
                        coupon_id: $('#coupon_id').val(),
                        coupon_code: $('#coupon_code').val(),
                        expire_date: $('#expire_date').val(),
                        coupon_value: $('#coupon_value').val(),
                        coupon_type: $('#coupon_type').val(),
                        description: $('#description').val(),
                        status: $('#status').val()
                    },
                    success: function(response) {
                        $btn.html(originalText).prop('disabled', false);

                        if (response.success) {
                            $('#successModal').removeClass('hidden').addClass('flex');
                        } else {
                            alert('Error: ' + (response.data || 'Failed to update customer coupon'));
                        }
                    },
                    error: function() {
                        $btn.html(originalText).prop('disabled', false);
                        alert('AJAX Error: Could not update customer coupon');
                    }
                });
            });
        });

        function closeCustomerEditModal() {
            jQuery('#successModal').removeClass('flex').addClass('hidden');
        }
        </script>

        <?php
    }
}

// AJAX: Update Customer Coupon
add_action('wp_ajax_update_customer_coupon', 'orabooks_update_customer_coupon');
function orabooks_update_customer_coupon() {
    check_ajax_referer('coupon_action_nonce', 'security');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }

    global $wpdb;

    $id           = intval($_POST['id'] ?? 0);
    $customer_id  = intval($_POST['customer_id'] ?? 0);
    $coupon_id    = intval($_POST['coupon_id'] ?? 0);
    $coupon_code  = sanitize_text_field($_POST['coupon_code'] ?? '');
    $expire_input = sanitize_text_field($_POST['expire_date'] ?? '');
    $coupon_value = floatval($_POST['coupon_value'] ?? 0);
    $coupon_type  = sanitize_text_field($_POST['coupon_type'] ?? '');
    $description  = sanitize_textarea_field($_POST['description'] ?? '');
    $status       = isset($_POST['status']) ? intval($_POST['status']) : 1;

    if ($id <= 0 || $customer_id <= 0 || $coupon_id <= 0 || $coupon_code === '' || $expire_input === '' || $coupon_value < 0 || $coupon_type === '') {
        wp_send_json_error('All required fields must be provided');
    }

    $table = $wpdb->prefix . 'orabooks_db_customer_coupons';
    $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table WHERE id = %d", $id));
    if (!$exists) {
        wp_send_json_error('Customer coupon not found');
    }

    // Validate master coupon reference.
    $master = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$wpdb->prefix}orabooks_db_coupons WHERE id = %d", $coupon_id));
    if (!$master) {
        wp_send_json_error('Selected master coupon does not exist');
    }

    // Parse expiry date (supports dd-mm-yy and Y-m-d).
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

    // Prevent duplicate code for same customer (excluding self).
    $duplicate = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM $table WHERE customer_id = %d AND code = %s AND id <> %d",
        $customer_id,
        $coupon_code,
        $id
    ));
    if ($duplicate) {
        wp_send_json_error('This coupon code is already assigned to the customer');
    }

    $updated = $wpdb->update(
        $table,
        [
            'customer_id' => $customer_id,
            'coupon_id'   => $coupon_id,
            'code'        => $coupon_code,
            'value'       => $coupon_value,
            'type'        => $coupon_type,
            'description' => $description,
            'expire_date' => $expire_date,
            'status'      => $status,
            'system_ip'   => $_SERVER['REMOTE_ADDR'] ?? '',
            'system_name' => gethostname(),
        ],
        ['id' => $id],
        ['%d','%d','%s','%f','%s','%s','%s','%d','%s','%s'],
        ['%d']
    );

    if ($updated === false) {
        wp_send_json_error('Failed to update customer coupon: ' . $wpdb->last_error);
    }

    wp_send_json_success();
}

