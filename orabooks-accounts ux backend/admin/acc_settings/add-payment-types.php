<?php
/**
 * Add Payment Type Page
 * File: add-payment-types.php
 * Table: wp_orabooks_db_paymenttypes
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Payment_Types {

    public static function render() {
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Add Payment Type</h1>
            <a href="?page=orabooks-view-payment-types" class="page-title-action button button-primary" style="vertical-align: super;">View List of Payment Types</a>
            <hr>
            <form id="payment-type-form" method="POST" enctype="multipart/form-data">
                <div class="card p-4 shadow-sm" style="max-width:600px; margin: auto;">
                    <div class="form-group mb-3">
                        <label for="payment_type" style="font-weight:600;">Payment Type <span style="color:red">*</span></label>
                        <input type="text" id="payment_type" name="payment_type" class="regular-text" placeholder="e.g. Cash, Credit Card, Bank Transfer" required>
                    </div>

                    <div class="form-group mt-3 text-right">
                        <button type="submit" id="save-payment-type" class="button button-primary">Save Payment Type</button>
                        <span id="form-message" style="margin-left:10px;"></span>
                    </div>
                </div>
            </form>
        </div>

        <script type="text/javascript">
        jQuery(document).ready(function($) {

            $('#payment-type-form').on('submit', function(e) {
                e.preventDefault();

                let payment_type = $('#payment_type').val().trim();
                let messageEl = $('#form-message');

                messageEl.text('').css('color', '');

                // Validation
                if (payment_type === '') {
                    messageEl.text('⚠️ Please enter a payment type.').css('color', 'red');
                    $('#payment_type').focus();
                    return;
                }

                // Disable button during save
                $('#save-payment-type').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'orabooks_insert_payment_type',
                        payment_type: payment_type,
                        _wpnonce: '<?php echo wp_create_nonce("insert_payment_type_nonce"); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            messageEl.text('✅ ' + response.data.message).css('color', 'green');
                            $('#payment_type').val('');
                        } else {
                            messageEl.text('❌ ' + (response.data || 'Error saving payment type.')).css('color', 'red');
                        }
                    },
                    error: function() {
                        messageEl.text('❌ AJAX error occurred.').css('color', 'red');
                    },
                    complete: function() {
                        $('#save-payment-type').prop('disabled', false).text('Save Payment Type');
                    }
                });
            });

        });
        </script>
        <?php
    }
}

// AJAX handler
add_action('wp_ajax_orabooks_insert_payment_type', function() {
    global $wpdb;

    check_ajax_referer('insert_payment_type_nonce');

    $payment_type = isset($_POST['payment_type']) ? sanitize_text_field($_POST['payment_type']) : '';

    if (empty($payment_type)) {
        wp_send_json_error('Payment type is required.');
    }

    $table = $wpdb->prefix . 'orabooks_db_paymenttypes';

    // Check for duplicates
    $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE payment_type = %s", $payment_type));
    if ($exists > 0) {
        wp_send_json_error('This payment type already exists.');
    }

    $inserted = $wpdb->insert($table, [
        'store_id' => 1,
        'payment_type' => $payment_type,
        'status' => 1
    ]);

    if ($inserted) {
        wp_send_json_success(['message' => 'Payment type added successfully.']);
    } else {
        wp_send_json_error('Database insert failed.');
    }
});
