<?php
/**
 * Add Tax Page
 * File: add-tax.php
 * Table: wp_orabooks_db_tax
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Tax {

	public static function render() {
		$nonce = wp_create_nonce('add_tax_nonce');
		?>

		<div class="wrap">
			<h1>Add New Tax</h1>
			<hr />
			<div class="card p-4 shadow-sm mt-4" style="max-width:650px; margin: auto;">
				<form id="add-tax-form" method="post">
					<input type="hidden" name="action" value="orabooks_insert_tax">
					<input type="hidden" name="security" value="<?php echo esc_attr($nonce); ?>">

					<table class="form-table">
						<tr>
							<th><label for="tax_name">Tax Name <span class="required">*</span></label></th>
							<td><input type="text" name="tax_name" id="tax_name" class="regular-text" placeholder="e.g. VAT" required></td>
						</tr>
						
						<tr>
							<th><label for="tax">Tax Percentage (%) <span class="required">*</span></label></th>
							<td><input type="number" step="0.01" name="tax" id="tax" class="regular-text" placeholder="e.g. 15" required></td>
						</tr>
					</table>
					
					<div class="submit text-right">
						<button type="submit" id="saveTaxBtn" class="button button-primary">💾 Save Tax</button>
						<a href="?page=orabooks-view-tax" class="button">⬅️ View Tax List</a>
					</div>
				</form>
			</div>
		</div>

		<style>
			.required { color: red; }
			.wrap { background: #fff; padding: 20px; border-radius: 8px; }
			.form-table th { width: 200px; }
		</style>

		<script type="text/javascript">
		jQuery(document).ready(function($) {
			$('#add-tax-form').on('submit', function(e) {
				e.preventDefault();
				
				let tax_name = $('#tax_name').val().trim();
				let tax = $('#tax').val().trim();
				
				if (!tax_name) {
					alert('⚠️ Please enter a Tax Name.');
					return;
				}
				if (!tax || isNaN(tax)) {
					alert('⚠️ Please enter a valid Tax Percentage.');
					return;
				}
				
				$('#saveTaxBtn').prop('disabled', true).text('Saving...');
				
				$.ajax({
					url: ajaxurl,
					type: 'POST',
					dataType: 'json',
					data: $(this).serialize(),
					success: function(response) {
						if (response.success) {
							alert('✅ Tax added successfully!');
							$('#add-tax-form')[0].reset();
						} else {
							alert('❌ ' + (response.data || 'Failed to add tax.'));
						}
					},
					error: function(xhr) {
						alert('❌ AJAX Error: ' + xhr.statusText);
					},
					complete: function() {
						$('#saveTaxBtn').prop('disabled', false).text('💾 Save Tax');
					}
				});
			});
		});
		</script>

		<?php
	}
}

// ✅ AJAX Handler: Insert Tax
add_action('wp_ajax_orabooks_insert_tax', function() {
	check_ajax_referer('add_tax_nonce', 'security');
	if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

	global $wpdb;
	$table = $wpdb->prefix . 'orabooks_db_tax';

	$tax_name = sanitize_text_field($_POST['tax_name'] ?? '');
	$tax = floatval($_POST['tax'] ?? 0);

	if (empty($tax_name) || $tax <= 0) {
		wp_send_json_error('Please provide valid tax information.');
	}

	$data = [
		'store_id' => 1,
		'tax_name' => $tax_name,
		'tax' => $tax,
		'status' => 1,
	];

	$inserted = $wpdb->insert($table, $data);

	if ($inserted) {
		wp_send_json_success('Tax added successfully.');
	} else {
		wp_send_json_error('Database insert failed.');
	}
});
