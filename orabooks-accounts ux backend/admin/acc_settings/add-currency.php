<?php
/**
 * Add Currency Page
 * File: add-currency.php
 * Table: wp_orabooks_db_currency
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Currency {

    public static function render() {
        global $wpdb;
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Add New Currency</h1>
            <hr>

            <div class="card p-4 shadow-sm mt-4" style="max-width:650px; margin: auto;">
                <form id="currency-form">
                    <input type="hidden" name="action" value="orabooks_insert_currency">
                    <input type="hidden" name="security" value="<?php echo wp_create_nonce('insert_currency_nonce'); ?>">

                    <!-- Currency Name -->
                    <div class="form-group mb-3">
                        <label for="currency_name">Currency Name <span class="text-danger">*</span></label>
                        <input type="text" id="currency_name" name="currency_name" class="form-control" placeholder="US Dollar" required>
                        <small id="name-error" class="text-danger"></small>
                    </div>

                    <!-- Currency Code -->
                    <div class="form-group mb-3">
                        <label for="currency_code">Currency Code <span class="text-danger">*</span></label>
                        <input type="text" id="currency_code" name="currency_code" class="form-control" maxlength="3" placeholder="USD" required>
                        <small id="code-error" class="text-danger"></small>
                    </div>

                    <!-- Symbol -->
                    <div class="form-group mb-3">
                        <label for="symbol">Symbol <span class="text-danger">*</span></label>
                        <input type="text" id="symbol" name="symbol" class="form-control" maxlength="5" placeholder="$" required>
                        <small id="symbol-error" class="text-danger"></small>
                    </div>

                    <div class="mt-4 text-right">
                        <button type="submit" id="save-btn" class="button button-primary">Save Currency</button>
                        <a href="?page=orabooks-view-currency" class="button">Back to List</a>
                    </div>
                </form>
            </div>
        </div>

        <style>
        .card {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 8px;
        }
        label { font-weight: 600; }
        .form-control {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        </style>

        <script type="text/javascript">
        jQuery(document).ready(function($) {

            $('#currency-form').on('submit', function(e) {
                e.preventDefault();
				
                let name = $('#currency_name').val().trim();
                let code = $('#currency_code').val().trim();
                let symbol = $('#symbol').val().trim();
				
                // ✅ Basic validation
                if (!name) { $('#name-error').text('Currency name is required.'); return; } else { $('#name-error').text(''); }
                if (!code) { $('#code-error').text('Currency code is required.'); return; } else { $('#code-error').text(''); }
                if (!symbol) { $('#symbol-error').text('Symbol is required.'); return; } else { $('#symbol-error').text(''); }
				
                // Uppercase currency code
                $('#currency_code').val(code.toUpperCase());

                let formData = $(this).serialize();

                $('#save-btn').prop('disabled', true).text('Saving...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            alert('✅ ' + response.data.message);
                            $('#currency-form')[0].reset();
                        } else {
                            alert('❌ ' + (response.data || 'Insert failed.'));
                        }
                    },
                    error: function() {
                        alert('❌ AJAX error occurred.');
                    },
                    complete: function() {
                        $('#save-btn').prop('disabled', false).text(' Currency');
                    }
                });
            });
        });
        </script>
        <?php
    }
}

// ✅ AJAX: Insert Currency
add_action('wp_ajax_orabooks_insert_currency', function() {
    check_ajax_referer('insert_currency_nonce', 'security');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized access.');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_currency';

    $name = sanitize_text_field($_POST['currency_name'] ?? '');
    $code = strtoupper(sanitize_text_field($_POST['currency_code'] ?? ''));
    $symbol = sanitize_text_field($_POST['symbol'] ?? '');

    if (empty($name) || empty($code) || empty($symbol)) {
        wp_send_json_error('All fields are required.');
    }

    // ✅ Check duplicate
    $exists = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table WHERE currency_code = %s OR currency_name = %s",
        $code, $name
    ));

    if ($exists > 0) {
        wp_send_json_error('Currency already exists.');
    }

    $inserted = $wpdb->insert(
        $table,
        [
            'currency_name' => $name,
            'currency_code' => $code,
            'symbol' => $symbol,
            'status' => 1
        ]
    );

    if ($inserted) {
        wp_send_json_success(['message' => 'Currency added successfully.']);
    } else {
        wp_send_json_error('Database insert failed.');
    }
});
