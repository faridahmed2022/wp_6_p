<?php
/**
 * Edit Currency Page
 * File: edit-currency.php
 * Table: wp_orabooks_db_currency
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Currency {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_currency';
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($id <= 0) {
            echo '<div class="notice notice-error"><p>❌ Invalid currency ID.</p></div>';
            return;
        }

        $currency = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));
        if (!$currency) {
            echo '<div class="notice notice-error"><p>❌ Currency not found.</p></div>';
            return;
        }
        ?>

        <div class="wrap">
            <h1>Edit Currency</h1>
            <hr>
			<div class="card p-4 shadow-sm mt-4" style="max-width:650px; margin: auto;">
				<form id="edit-currency-form">
					<input type="hidden" name="id" value="<?php echo esc_attr($currency->id); ?>">
					<input type="hidden" name="action" value="orabooks_update_currency">
					<input type="hidden" name="security" value="<?php echo wp_create_nonce('update_currency_nonce'); ?>">

					<table class="form-table">
						<tr>
							<th><label for="currency_name">Currency Name <span style="color:red">*</span></label></th>
							<td><input type="text" id="currency_name" name="currency_name" value="<?php echo esc_attr($currency->currency_name); ?>" class="regular-text" required></td>
						</tr>
						<tr>
							<th><label for="currency_code">Currency Code <span style="color:red">*</span></label></th>
							<td><input type="text" id="currency_code" name="currency_code" value="<?php echo esc_attr($currency->currency_code); ?>" class="regular-text" required></td>
						</tr>
						<tr>
							<th><label for="symbol">Symbol <span style="color:red">*</span></label></th>
							<td><input type="text" id="symbol" name="symbol" value="<?php echo esc_attr($currency->symbol); ?>" class="regular-text" required></td>
						</tr>
					</table>
					<hr class="mt-4">
					<div class="text-right">
						<button type="submit" id="update-currency" class="button button-primary">💾 Update Currency</button>
						<a href="?page=orabooks-view-currency" class="button button-secondary">⬅ Back to List</a>
					</div>
				</form>
			</div>
            <div id="update-msg"></div>
        </div>

        <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('#edit-currency-form').on('submit', function(e) {
                e.preventDefault();

                // Validation
                let name = $('#currency_name').val().trim(),
                    code = $('#currency_code').val().trim(),
                    symbol = $('#symbol').val().trim();

                if (!name || !code || !symbol) {
                    alert('⚠️ All fields are required.');
                    return;
                }

                let formData = $(this).serialize();

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: formData,
                    beforeSend: function() {
                        $('#update-currency').text('Updating...').prop('disabled', true);
                    },
                    success: function(response) {
                        $('#update-currency').text('💾 Update Currency').prop('disabled', false);
                        if (response.success) {
                            alert('✅ ' + response.data.message);
                            window.location.href = '?page=orabooks-view-currency';
                        } else {
                            alert('❌ ' + (response.data || 'Update failed.'));
                        }
                    },
                    error: function() {
                        $('#update-currency').text('💾 Update Currency').prop('disabled', false);
                        alert('❌ AJAX error occurred.');
                    }
                });
            });
        });
        </script>

        <style>
            .wrap { max-width: 100%; }
            .form-table th { width: 180px; }
        </style>

        <?php
    }
}

// ✅ AJAX: Update Currency
add_action('wp_ajax_orabooks_update_currency', function() {
    check_ajax_referer('update_currency_nonce', 'security');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized access.');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_currency';

    $id = intval($_POST['id'] ?? 0);
    $name = sanitize_text_field($_POST['currency_name'] ?? '');
    $code = sanitize_text_field($_POST['currency_code'] ?? '');
    $symbol = sanitize_text_field($_POST['symbol'] ?? '');

    if (!$id || !$name || !$code || !$symbol) {
        wp_send_json_error('All fields are required.');
    }

    $updated = $wpdb->update(
        $table,
        [
            'currency_name' => $name,
            'currency_code' => $code,
            'symbol'        => $symbol,
        ],
        ['id' => $id]
    );

    if ($updated !== false) {
        wp_send_json_success(['message' => 'Currency updated successfully.']);
    } else {
        wp_send_json_error('Failed to update currency.');
    }
});
