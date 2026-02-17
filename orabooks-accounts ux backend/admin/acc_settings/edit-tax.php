<?php
/**
 * Edit Tax Page
 * File: edit-tax.php
 * Table: wp_orabooks_db_tax
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Tax {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_tax';

        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$id) {
            echo '<div class="notice notice-error"><p>Invalid Tax ID.</p></div>';
            return;
        }

        $tax = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));
        if (!$tax) {
            echo '<div class="notice notice-error"><p>Tax record not found.</p></div>';
            return;
        }

        $nonce = wp_create_nonce('edit_tax_nonce');
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">Edit Tax</h1>
            <a href="?page=orabooks-view-tax" class="page-title-action">← Back to List</a>
            <hr>
			<div class="card p-4 shadow-sm mt-4" style="max-width:650px; margin: auto;">
				<form id="edit-tax-form" method="post">
					<input type="hidden" name="action" value="update_tax">
					<input type="hidden" name="id" value="<?php echo esc_attr($tax->id); ?>">
					<input type="hidden" name="security" value="<?php echo esc_attr($nonce); ?>">

					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row"><label for="tax_name">Tax Name <span class="text-danger">*</span></label></th>
								<td><input name="tax_name" type="text" id="tax_name" value="<?php echo esc_attr($tax->tax_name); ?>" class="regular-text" required></td>
							</tr>
							<tr>
								<th scope="row"><label for="tax">Tax Percentage (%) <span class="text-danger">*</span></label></th>
								<td><input name="tax" type="number" id="tax" value="<?php echo esc_attr($tax->tax); ?>" class="regular-text" min="0" step="0.01" required></td>
							</tr>
						</tbody>
					</table>
					<hr class="mt-4">
					<div class="text-right">
						<button type="submit" id="update-tax-btn" class="button button-primary">💾 Update Tax</button>
						<a href="?page=orabooks-view-tax" class="button button-secondary">Cancel</a>
					</div>
				</form>
			</div>
        </div>

        <script type="text/javascript">
        jQuery(document).ready(function($) {

            $('#edit-tax-form').on('submit', function(e) {
                e.preventDefault();

                let taxName = $('#tax_name').val().trim();
                let taxPercent = $('#tax').val().trim();

                if (taxName === '' || taxPercent === '') {
                    alert('⚠️ Please fill all required fields.');
                    return;
                }

                $('#update-tax-btn').prop('disabled', true).text('Updating...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert('✅ ' + response.data.message);
                            window.location.href = '?page=orabooks-view-tax';
                        } else {
                            alert('❌ ' + (response.data || 'Update failed.'));
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('⚠️ AJAX Error: ' + xhr.statusText);
                    },
                    complete: function() {
                        $('#update-tax-btn').prop('disabled', false).text('💾 Update Tax');
                    }
                });
            });
        });
        </script>
        <?php
    }
}

// ✅ AJAX: Update Tax Record
add_action('wp_ajax_update_tax', function() {
    check_ajax_referer('edit_tax_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_tax';

    $id = intval($_POST['id']);
    $tax_name = sanitize_text_field($_POST['tax_name']);
    $tax = floatval($_POST['tax']);

    if (empty($tax_name) || $tax < 0) {
        wp_send_json_error('Invalid input values.');
    }

    $data = [
        'tax_name' => $tax_name,
        'tax' => $tax,
        'store_id' => 1,
        'status' => 1
    ];

    $updated = $wpdb->update($table, $data, ['id' => $id]);

    if ($updated !== false) {
        wp_send_json_success(['message' => 'Tax updated successfully.']);
    } else {
        wp_send_json_error('No changes detected or database update failed.');
    }
});
