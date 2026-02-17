<?php
/**
 * Edit Payment Type Page
 * File: edit-payment-type.php
 * Table: wp_orabooks_db_paymenttypes
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Payment_Type {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_paymenttypes';
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if (!$id) {
            echo '<div class="notice notice-error"><p>Invalid Payment Type ID.</p></div>';
            return;
        }

        $payment_type = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id));
        if (!$payment_type) {
            echo '<div class="notice notice-error"><p>Payment Type not found.</p></div>';
            return;
        }
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">Edit Payment Type</h1>
            <hr>

            <div class="card p-4 shadow-sm mt-4" style="max-width:500px; margin: auto;">
                <form id="edit-payment-type-form">
                    <input type="hidden" name="id" value="<?php echo esc_attr($payment_type->id); ?>">
                    <input type="hidden" name="action" value="orabooks_update_payment_type">
                    <input type="hidden" name="security" value="<?php echo wp_create_nonce('update_payment_type_nonce'); ?>">

                    <div class="form-group mb-3">
                        <label for="payment_type">Payment Type Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="payment_type" name="payment_type"
                               value="<?php echo esc_attr($payment_type->payment_type); ?>" required>
                        <small id="error-message" class="text-danger"></small>
                    </div>
                    <hr class="mt-4">
                    <div class="text-right">
                        <button type="submit" id="update-btn" class="button button-primary">💾 Update Payment Type</button>
                        <a href="?page=orabooks-view-payment-types" class="button">⬅ Back to List</a>
                    </div>
                </form>
            </div>
        </div>

        <script type="text/javascript">
        jQuery(document).ready(function($) {

            $('#edit-payment-type-form').on('submit', function(e) {
                e.preventDefault();

                const paymentType = $('#payment_type').val().trim();
                if (!paymentType) {
                    $('#error-message').text('Payment type name is required.');
                    return;
                } else {
                    $('#error-message').text('');
                }

                const formData = $(this).serialize();

                $('#update-btn').prop('disabled', true).text('Updating...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            alert('✅ ' + response.data.message);
                            window.location.href = '?page=orabooks-view-payment-types';
                        } else {
                            alert('❌ ' + (response.data || 'Update failed.'));
                        }
                    },
                    error: function() {
                        alert('❌ AJAX error occurred.');
                    },
                    complete: function() {
                        $('#update-btn').prop('disabled', false).text('Update');
                    }
                });
            });
        });
        </script>

        <style>
        .card {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 8px;
        }
        label {
            font-weight: 600;
        }
        .form-control {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        </style>
        <?php
    }
}

// ✅ AJAX: Update Payment Type
add_action('wp_ajax_orabooks_update_payment_type', function() {
    check_ajax_referer('update_payment_type_nonce', 'security');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error('Unauthorized access.');
    }
	
    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_paymenttypes';
	
    $id = intval($_POST['id']);
    $payment_type = sanitize_text_field($_POST['payment_type']);
	
    if (empty($payment_type)) {
        wp_send_json_error('Payment type name is required.');
    }
	
    $updated = $wpdb->update(
        $table,
        [
            'payment_type' => $payment_type,
            // 'updated_at' => current_time('mysql'),
        ],
        ['id' => $id]
    );
	
    if ($updated !== false) {
        wp_send_json_success(['message' => 'Payment type updated successfully.']);
    } else {
        wp_send_json_error('No changes made or database update failed.');
    }
});
