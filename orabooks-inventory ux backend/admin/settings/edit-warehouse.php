<?php
/**
 * Edit Warehouse Page
 * File: edit-warehouse.php
 * Table: wp_orabooks_db_warehouse
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Warehouse {

    public static function render() {
        global $wpdb;

        $table = $wpdb->prefix . 'orabooks_db_warehouse';
        $id = intval($_GET['id'] ?? 0);

        if (!$id) {
            echo '<div class="notice notice-error"><p>Invalid warehouse ID.</p></div>';
            return;
        }

        $warehouse = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));
        if (!$warehouse) {
            echo '<div class="notice notice-error"><p>Warehouse not found.</p></div>';
            return;
        }

        $nonce = wp_create_nonce('edit_warehouse_nonce');
        ?>
		
        <div class="wrap">
            <h1>Edit Warehouse</h1>
			<hr>
			<div class="card p-4 shadow-sm mt-4" style="max-width:650px; margin: auto;">
				<form id="edit-warehouse-form" method="post">
					<input type="hidden" name="id" value="<?php echo esc_attr($warehouse->id); ?>">
					<input type="hidden" name="action" value="orabooks_update_warehouse">
					<input type="hidden" name="security" value="<?php echo esc_attr($nonce); ?>">

					<table class="form-table">
						<tr>
							<th><label for="warehouse_name">Warehouse Name <span class="required">*</span></label></th>
							<td><input type="text" name="warehouse_name" id="warehouse_name" class="regular-text" value="<?php echo esc_attr($warehouse->warehouse_name); ?>" required></td>
						</tr>
						<tr>
							<th><label for="mobile">Mobile <span class="required">*</span></label></th>
							<td><input type="text" name="mobile" id="mobile" class="regular-text" value="<?php echo esc_attr($warehouse->mobile); ?>" required></td>
						</tr>
						<tr>
							<th><label for="email">Email</label></th>
							<td><input type="email" name="email" id="email" class="regular-text" value="<?php echo esc_attr($warehouse->email); ?>"></td>
						</tr>
					</table>
					<hr class="mt-4">
					<div class="text-right">
						<button type="submit" class="button button-primary" id="updateWarehouseBtn">💾 Update Warehouse</button>
						<a href="?page=orabooks-view-warehouse" class="button">⬅️ Back to List</a>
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
            $('#edit-warehouse-form').on('submit', function(e) {
                e.preventDefault();

                let form = $(this);
                let formData = form.serialize();

                // Basic validation
                if (!$('#warehouse_name').val()) {
                    alert('⚠️ Please enter warehouse name.');
                    return;
                }
                if (!$('#mobile').val()) {
                    alert('⚠️ Please enter mobile number.');
                    return;
                }

                $('#updateWarehouseBtn').prop('disabled', true).text('Updating...');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            alert('✅ Warehouse updated successfully!');
                            window.location.href = '?page=orabooks-view-warehouse';
                        } else {
                            alert('❌ ' + (response.data || 'Update failed.'));
                        }
                    },
                    error: function(xhr) {
                        alert('❌ AJAX Error: ' + xhr.statusText);
                    },
                    complete: function() {
                        $('#updateWarehouseBtn').prop('disabled', false).text('💾 Update Warehouse');
                    }
                });
            });
        });
        </script>

        <?php
    }
}

// ✅ AJAX: Update Warehouse
add_action('wp_ajax_orabooks_update_warehouse', function() {
    check_ajax_referer('edit_warehouse_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_warehouse';

    $id = intval($_POST['id'] ?? 0);
    $warehouse_name = sanitize_text_field($_POST['warehouse_name'] ?? '');
    $mobile = sanitize_text_field($_POST['mobile'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');

    if (!$id || empty($warehouse_name) || empty($mobile)) {
        wp_send_json_error('Missing required fields.');
    }

    $data = [
        'warehouse_name' => $warehouse_name,
        'mobile' => $mobile,
        'email' => $email,
    ];

    $updated = $wpdb->update($table, $data, ['id' => $id]);

    if ($updated !== false) {
        wp_send_json_success('Warehouse updated successfully.');
    } else {
        wp_send_json_error('Update failed or no changes made.');
    }
});
