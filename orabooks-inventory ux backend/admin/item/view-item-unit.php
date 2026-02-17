<?php
/**
 * View Item Units
 * Table: wp_orabooks_db_units
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Item_Unit {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_units';
        $units = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        $nonce = wp_create_nonce('unit_action_nonce');
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">View Units</h1>
            <button class="page-title-action button-primary" data-bs-toggle="modal" data-bs-target="#addUnitModal">+ Add New Unit</button>
            <hr>

            <style>
                /* Slider Switch Style */
                .switch {
                    position: relative;
                    display: inline-block;
                    width: 50px;
                    height: 25px;
                }
                .switch input {display:none;}
                .slider {
                    position: absolute;
                    cursor: pointer;
                    top: 0; left: 0; right: 0; bottom: 0;
                    background-color: #ccc;
                    transition: .4s;
                    border-radius: 34px;
                }
                .slider:before {
                    position: absolute;
                    content: "";
                    height: 19px; width: 19px;
                    left: 3px; bottom: 3px;
                    background-color: white;
                    transition: .4s;
                    border-radius: 50%;
                }
                input:checked + .slider {
                    background-color: #4CAF50;
                }
                input:checked + .slider:before {
                    transform: translateX(24px);
                }
            </style>

            <div class="table-responsive mt-3">
                <table class="wp-list-table widefat striped">
                    <thead>
                        <tr>
                            <th>Unit Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody id="unit-table-body">
                        <?php if (!empty($units)) : ?>
                            <?php foreach ($units as $u) : ?>
                                <tr data-id="<?php echo esc_attr($u->id); ?>">
                                    <td><strong><?php echo esc_html($u->unit_name); ?></strong></td>
                                    <td><?php echo esc_html($u->description); ?></td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($u->id); ?>" <?php checked($u->status, 1); ?>>
                                            <span class="slider"></span>
                                        </label>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <button class="button button-primary button-small edit-unit" data-id="<?php echo esc_attr($u->id); ?>"><span class="dashicons dashicons-edit"></span></button>
                                        <button class="button button-danger button-small delete-unit" data-id="<?php echo esc_attr($u->id); ?>"><span class="dashicons dashicons-trash"></span></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="4">No units found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD UNIT MODAL -->
        <div class="modal fade" id="addUnitModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form id="add-unit-form">
                <div class="modal-header">
                  <h5 class="modal-title">Add New Unit</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label">Unit Name</label>
                    <input type="text" name="unit_name" id="unit_name" class="form-control" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control"></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" id="save-btn" class="button button-primary">Save Unit</button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- EDIT UNIT MODAL -->
        <div class="modal fade" id="editUnitModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form id="edit-unit-form">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Unit</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" id="edit_id">

                  <div class="mb-3">
                    <label class="form-label">Unit Name</label>
                    <input type="text" name="unit_name" id="edit_unit_name" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edit_description" class="form-control"></textarea>
                  </div>

                </div>
                <div class="modal-footer">
                  <button type="submit" id="update-btn" class="button button-primary">Update Unit</button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <script>
        jQuery(document).ready(function($){

            // Add Unit
            $('#add-unit-form').on('submit', function(e){
                e.preventDefault();
                let formData = $(this).serialize() + '&action=add_unit&security=<?php echo $nonce; ?>';
				$('#save-btn').prop('disabled', true).text('Saving...');
                $.post(ajaxurl, formData, function(response){
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + (response.data || 'Insert failed'));
                }, 'json');
            });

            // Edit Modal Load
            $('.edit-unit').on('click', function(){
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'get_unit', id:id, security:'<?php echo $nonce; ?>'}, function(res){
                    if(res.success){
                        let u = res.data;
                        $('#edit_id').val(u.id);
                        $('#edit_unit_name').val(u.unit_name);
                        $('#edit_description').val(u.description);
                        $('#editUnitModal').modal('show');
                    } else alert(res.data);
                },'json');
            });

            // Update Unit
            $('#edit-unit-form').on('submit', function(e){
                e.preventDefault();
                let data = $(this).serialize() + '&action=update_unit&security=<?php echo $nonce; ?>';
				$('#update-btn').prop('disabled', true).text('Updating...');
                $.post(ajaxurl, data, function(response){
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + response.data);
                },'json');
            });

            // Delete Unit
            $('.delete-unit').on('click', function(){
                if(!confirm('Are you sure to delete this unit?')) return;
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'delete_unit', id:id, security:'<?php echo $nonce; ?>'}, function(response){
                    if(response.success){
                        alert('🗑 ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + response.data);
                },'json');
            });

            // Toggle Status (Slider)
            $('.toggle-status').on('change', function(){
                let id = $(this).data('id');
                let newStatus = $(this).is(':checked') ? 1 : 0;
                $.post(ajaxurl, {action:'toggle_unit_status', id:id, status:newStatus, security:'<?php echo $nonce; ?>'}, function(res){
                    if(!res.success) alert('❌ ' + res.data);
                },'json');
            });
        });
        </script>

        <?php
    }
}

/* ===============================
   AJAX HANDLERS
=============================== */
add_action('wp_ajax_add_unit', function(){
    check_ajax_referer('unit_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_units';

    $data = [
        'store_id' => 1,
        'unit_name' => sanitize_text_field($_POST['unit_name']),
        'description' => sanitize_textarea_field($_POST['description']),
        'status' => 1,
    ];
    $ins = $wpdb->insert($table, $data);
    $ins ? wp_send_json_success(['message'=>'Unit added successfully']) :
           wp_send_json_error('Insert failed');
});

add_action('wp_ajax_get_unit', function(){
    check_ajax_referer('unit_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_units';
    $id = intval($_POST['id']);
    $unit = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id));
    if ($unit) wp_send_json_success($unit);
    else wp_send_json_error('Unit not found');
});

add_action('wp_ajax_update_unit', function(){
    check_ajax_referer('unit_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_units';
    $id = intval($_POST['id']);
    $data = [
        'unit_name' => sanitize_text_field($_POST['unit_name']),
        'description' => sanitize_textarea_field($_POST['description']),
    ];
    $up = $wpdb->update($table, $data, ['id'=>$id]);
    $up !== false ? wp_send_json_success(['message'=>'Unit updated successfully']) :
                    wp_send_json_error('Update failed');
});

add_action('wp_ajax_delete_unit', function(){
    check_ajax_referer('unit_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_units';
    $id = intval($_POST['id']);
    $del = $wpdb->delete($table, ['id'=>$id]);
    $del ? wp_send_json_success(['message'=>'Unit deleted successfully']) :
           wp_send_json_error('Delete failed');
});

add_action('wp_ajax_toggle_unit_status', function(){
    check_ajax_referer('unit_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_units';
    $id = intval($_POST['id']);
    $status = intval($_POST['status']);
    $wpdb->update($table, ['status'=>$status], ['id'=>$id]);
    wp_send_json_success();
});
