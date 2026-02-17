<?php
/**
 * View Brands
 * Table: wp_orabooks_db_brands
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Item_Brand {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_brands';
        $brands = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        $nonce = wp_create_nonce('brand_action_nonce');
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">View Brands Lits</h1>
            <button class="page-title-action button-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">+ Add New Brand</button>
            <hr>

            <div class="table-responsive mt-3">
                <table class="wp-list-table widefat striped">
                    <thead>
                        <tr>
                            <th>Brand Code</th>
                            <th>Brand Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody id="brand-table-body">
                        <?php if (!empty($brands)) : ?>
                            <?php foreach ($brands as $b) : ?>
                                <tr data-id="<?php echo esc_attr($b->id); ?>">
                                    <td><?php echo esc_html($b->brand_code); ?></td>
                                    <td><strong><?php echo esc_html($b->brand_name); ?></strong></td>
                                    <td><?php echo esc_html($b->description); ?></td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($b->id); ?>" <?php checked($b->status, 1); ?>>
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <button class="button button-primary button-small edit-brand" data-id="<?php echo esc_attr($b->id); ?>"><span class="dashicons dashicons-edit"></span></button>
                                        <button class="button button-danger button-small delete-brand" data-id="<?php echo esc_attr($b->id); ?>"><span class="dashicons dashicons-trash"></span></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="5">No brands found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD BRAND MODAL -->
        <div class="modal fade" id="addBrandModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form id="add-brand-form">
                <div class="modal-header">
                  <h5 class="modal-title">Add New Brand</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                  <div class="mb-3">
                    <label class="form-label">Brand Code</label>
                    <input type="text" name="brand_code" id="brand_code" class="form-control" readonly>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" name="brand_name" id="brand_name" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control"></textarea>
                  </div>

                </div>
                <div class="modal-footer">
                  <button type="submit" id="save-btn" class="button button-primary">Save Brand</button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- EDIT BRAND MODAL -->
        <div class="modal fade" id="editBrandModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form id="edit-brand-form">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Brand</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" id="edit_id">

                  <div class="mb-3">
                    <label class="form-label">Brand Code</label>
                    <input type="text" name="brand_code" id="edit_brand_code" class="form-control" readonly>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" name="brand_name" id="edit_brand_name" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edit_description" class="form-control"></textarea>
                  </div>
				
                </div>
                <div class="modal-footer">
                  <button type="submit" id="update-btn" class="button button-primary">Update Brand</button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>
		<style>
            .switch {
                position: relative;
                display: inline-block;
                width: 50px;
                height: 24px;
            }
            .switch input { display:none; }
            .slider {
                position: absolute;
                cursor: pointer;
                top: 0; left: 0;
                right: 0; bottom: 0;
                background-color: #ccc;
                transition: .4s;
                border-radius: 24px;
            }
            .slider:before {
                position: absolute;
                content: "";
                height: 18px; width: 18px;
                left: 3px; bottom: 3px;
                background-color: white;
                transition: .4s;
                border-radius: 50%;
            }
            input:checked + .slider {
                background-color: #4CAF50;
            }
            input:checked + .slider:before {
                transform: translateX(26px);
            }
        </style>
        <script>
        jQuery(document).ready(function($){

            // ✅ Auto Generate Brand Code
            $('#addBrandModal').on('show.bs.modal', function(){
                $.post(ajaxurl, { action:'generate_brand_code', security:'<?php echo $nonce; ?>' }, function(res){
                    if(res.success){
                        $('#brand_code').val(res.data.code);
                    } else {
                        $('#brand_code').val('IBRAND-ERROR');
                    }
                }, 'json');
            });

            // ✅ Add Brand
            $('#add-brand-form').on('submit', function(e){
                e.preventDefault();
                let formData = $(this).serialize() + '&action=add_brand&security=<?php echo $nonce; ?>';
				$('#save-btn').prop('disabled', true).text('Saving...');
                $.post(ajaxurl, formData, function(response){
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + (response.data || 'Insert failed'));
                }, 'json');
            });

            // ✅ Edit Modal Load
            $('.edit-brand').on('click', function(){
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'get_brand', id:id, security:'<?php echo $nonce; ?>'}, function(res){
                    if(res.success){
                        let b = res.data;
                        $('#edit_id').val(b.id);
                        $('#edit_brand_code').val(b.brand_code);
                        $('#edit_brand_name').val(b.brand_name);
                        $('#edit_description').val(b.description);
                        $('#editBrandModal').modal('show');
                    } else alert(res.data);
                },'json');
            });

            // ✅ Update Brand
            $('#edit-brand-form').on('submit', function(e){
                e.preventDefault();
                let data = $(this).serialize() + '&action=update_brand&security=<?php echo $nonce; ?>';
				$('#update-btn').prop('disabled', true).text('Updating...');
                $.post(ajaxurl, data, function(response){
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + response.data);
                },'json');
            });

            // ✅ Delete Brand
            $('.delete-brand').on('click', function(){
                if(!confirm('Are you sure to delete this brand?')) return;
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'delete_brand', id:id, security:'<?php echo $nonce; ?>'}, function(response){
                    if(response.success){
                        alert('🗑 ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + response.data);
                },'json');
            });

            // ✅ Toggle Status
			$('.toggle-status').on('change', function() {
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 1 : 0;

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'toggle_brand_status',
                        id: id,
                        status: status,
                        security: '<?php echo $nonce; ?>'
                    },
                    success: function(response) {
                        if (!response.success) {
                            alert('❌ Failed to update status.');
                        }
                    },
                    error: function() {
                        alert('⚠️ AJAX error while updating status.');
                    }
                });
            });
        });
        </script>

        <?php
    }
}

/* ===============================
   AJAX HANDLERS
=============================== */
add_action('wp_ajax_generate_brand_code', function(){
    check_ajax_referer('brand_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_brands';

    $last = $wpdb->get_var("SELECT brand_code FROM $table ORDER BY id DESC LIMIT 1");
    $next_num = 1;
    if ($last && preg_match('/IBRAND-(\d+)/', $last, $m)) {
        $next_num = intval($m[1]) + 1;
    }
    $code = 'IBRAND-' . str_pad($next_num, 5, '0', STR_PAD_LEFT);
    wp_send_json_success(['code'=>$code]);
});

add_action('wp_ajax_add_brand', function(){
    check_ajax_referer('brand_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_brands';

    $data = [
        'store_id' => 1,
        'brand_code' => sanitize_text_field($_POST['brand_code']),
        'brand_name' => sanitize_text_field($_POST['brand_name']),
        'description' => sanitize_textarea_field($_POST['description']),
        'status' => 1,
    ];
    $ins = $wpdb->insert($table, $data);
    $ins ? wp_send_json_success(['message'=>'Brand added successfully']) :
           wp_send_json_error('Insert failed');
});

add_action('wp_ajax_get_brand', function(){
    check_ajax_referer('brand_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_brands';
    $id = intval($_POST['id']);
    $brand = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id));
    if ($brand) wp_send_json_success($brand);
    else wp_send_json_error('Brand not found');
});

add_action('wp_ajax_update_brand', function(){
    check_ajax_referer('brand_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_brands';
    $id = intval($_POST['id']);
    $data = [
        'brand_name' => sanitize_text_field($_POST['brand_name']),
        'description' => sanitize_textarea_field($_POST['description']),
    ];
    $up = $wpdb->update($table, $data, ['id'=>$id]);
    $up !== false ? wp_send_json_success(['message'=>'Brand updated successfully']) :
                    wp_send_json_error('Update failed');
});

add_action('wp_ajax_delete_brand', function(){
    check_ajax_referer('brand_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_brands';
    $id = intval($_POST['id']);
    $del = $wpdb->delete($table, ['id'=>$id]);
    $del ? wp_send_json_success(['message'=>'Brand deleted successfully']) :
           wp_send_json_error('Delete failed');
});

// add_action('wp_ajax_toggle_brand_status', function(){
    // check_ajax_referer('brand_action_nonce', 'security');
    // global $wpdb; 
    // $table = $wpdb->prefix.'orabooks_db_brands';
    // $id = intval($_POST['id']);
    // $status = intval($_POST['status']);
    // $new_status = $status == 1 ? 0 : 1;
    // $wpdb->update($table, ['status'=>$new_status], ['id'=>$id]);
    // wp_send_json_success(['new_status'=>$new_status]);
// });
add_action('wp_ajax_toggle_brand_status', function() {
    check_ajax_referer('brand_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_brands';

    $id = intval($_POST['id']);
    $status = intval($_POST['status']);

    $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
    $updated ? wp_send_json_success() : wp_send_json_error();
});