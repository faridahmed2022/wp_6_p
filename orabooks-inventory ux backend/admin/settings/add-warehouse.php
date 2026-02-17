<?php
/**
 * Add Warehouse Page
 * File: add-warehouse.php
 * Table: wp_orabooks_db_warehouse
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Warehouse {

    public static function render() {
        // Enqueue jQuery
        wp_enqueue_script('jquery');
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">Add New Warehouse</h1>
            <hr />
			<div class="card p-4 shadow-sm mt-4" style="max-width:650px; margin: auto;">
				<form id="add-warehouse-form">
					<input type="hidden" name="action" value="orabooks_insert_warehouse">
					<input type="hidden" name="security" value="<?php echo wp_create_nonce('insert_warehouse_nonce'); ?>">

					<table class="form-table">
						<tr>
							<th><label for="warehouse_name">Warehouse Name <span style="color:red">*</span></label></th>
							<td><input type="text" id="warehouse_name" name="warehouse_name" class="regular-text" required></td>
						</tr>

						<tr>
							<th><label for="mobile">Mobile</label></th>
							<td><input type="text" id="mobile" name="mobile" class="regular-text"></td>
						</tr>

						<tr>
							<th><label for="email">Email</label></th>
							<td><input type="email" id="email" name="email" class="regular-text"></td>
						</tr>
					</table>

					<div class="submit text-right">
						<button type="submit" id="save-warehouse" class="button button-primary">💾 Save Warehouse</button>
						<a href="?page=orabooks-view-warehouse" class="button button-secondary">⬅ Back to List</a>
					</div>
				</form>
			</div>
        </div>

        <script type="text/javascript">
        jQuery(document).ready(function($) {

            $('#add-warehouse-form').on('submit', function(e) {
                e.preventDefault();

                let name = $('#warehouse_name').val().trim();
                let mobile = $('#mobile').val().trim();
                let email = $('#email').val().trim();

                if (!name) {
                    alert('⚠️ Warehouse Name is required.');
                    return;
                }

                // Basic email validation
                if (email && !/^[\w\.-]+@[\w\.-]+\.\w+$/.test(email)) {
                    alert('⚠️ Invalid email address.');
                    return;
                }

                let formData = $(this).serialize();

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: formData,
                    beforeSend: function() {
                        $('#save-warehouse').text('Saving...').prop('disabled', true);
                    },
                    success: function(response) {
                        $('#save-warehouse').text('💾 Save Warehouse').prop('disabled', false);
                        if (response.success) {
                            alert('✅ ' + response.data.message);
                            $('#add-warehouse-form')[0].reset();
                        } else {
                            alert('❌ ' + (response.data || 'Insert failed.'));
                        }
                    },
                    error: function() {
                        $('#save-warehouse').text('💾 Save Warehouse').prop('disabled', false);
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

// ✅ AJAX: Insert Warehouse
add_action('wp_ajax_orabooks_insert_warehouse', function() {
    check_ajax_referer('insert_warehouse_nonce', 'security');

    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized access.');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_warehouse';

    $warehouse_name = sanitize_text_field($_POST['warehouse_name'] ?? '');
    $mobile = sanitize_text_field($_POST['mobile'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');

    if (empty($warehouse_name)) {
        wp_send_json_error('Warehouse name is required.');
    }

    $data = [
        'store_id'       => 1,
        'warehouse_type' => 'custom',
        'warehouse_name' => $warehouse_name,
        'mobile'         => $mobile,
        'email'          => $email,
        'status'         => 1,
        'created_date'   => current_time('mysql'),
    ];

    $inserted = $wpdb->insert($table, $data);

    if ($inserted) {
        wp_send_json_success(['message' => 'Warehouse added successfully.']);
    } else {
        wp_send_json_error('Database insert failed.');
    }
});
