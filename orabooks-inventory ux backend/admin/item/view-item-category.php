<?php
/**
 * View Item Categories with Auto Category Code (ICAT-00001)
 * Table: wp_orabooks_db_category
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Item_Category {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_category';
        $categories = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        $nonce = wp_create_nonce('category_action_nonce');
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">View Category List</h1>
            <button class="page-title-action button-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">+ Add New Category</button>
            <hr>

            <div class="table-responsive mt-3">
                <table class="wp-list-table widefat striped">
                    <thead>
                        <tr>
                            <th>Category Code</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody id="category-table-body">
                        <?php if (!empty($categories)) : ?>
                            <?php foreach ($categories as $cat) : ?>
                                <tr data-id="<?php echo esc_attr($cat->id); ?>">
                                    <td><?php echo esc_html($cat->category_code); ?></td>
                                    <td><strong><?php echo esc_html($cat->category_name); ?></strong></td>
                                    <td><?php echo esc_html($cat->description); ?></td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($cat->id); ?>" <?php checked($cat->status, 1); ?>>
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <button class="button button-primary button-small edit-category" data-id="<?php echo esc_attr($cat->id); ?>"><span class="dashicons dashicons-edit"></span></button>
                                        <button class="button button-danger button-small delete-category" data-id="<?php echo esc_attr($cat->id); ?>"><span class="dashicons dashicons-trash"></span></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="5">No categories found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD CATEGORY MODAL -->
        <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form id="add-category-form">
                <div class="modal-header">
                  <h5 class="modal-title">Add New Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                  <div class="mb-3">
                    <label class="form-label">Category Code</label>
                    <input type="text" name="category_code" id="category_code" class="form-control" readonly>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="category_name" id="category_name" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control"></textarea>
                  </div>

                </div>
                <div class="modal-footer">
                  <button type="submit" id="save-btn" class="button button-primary">💾 Save Category </button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal"> Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- EDIT CATEGORY MODAL -->
        <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form id="edit-category-form">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" id="edit_id">

                  <div class="mb-3">
                    <label class="form-label">Category Code</label>
                    <input type="text" name="category_code" id="edit_category_code" class="form-control" readonly>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="category_name" id="edit_category_name" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edit_description" class="form-control"></textarea>
                  </div>

                </div>
                <div class="modal-footer">
                  <button type="submit" id="update-btn" class="button button-primary">💾 Update Category </button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal"> Close</button>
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

            // ✅ Auto Generate Category Code
            $('#addCategoryModal').on('show.bs.modal', function(){
                $.post(ajaxurl, { action:'generate_category_code', security:'<?php echo $nonce; ?>' }, function(res){
                    if(res.success){
                        $('#category_code').val(res.data.code);
                    } else {
                        $('#category_code').val('ICAT-ERROR');
                    }
                }, 'json');
            });

            // ✅ Add Category
            $('#add-category-form').on('submit', function(e){
                e.preventDefault();
                let formData = $(this).serialize() + '&action=add_category&security=<?php echo $nonce; ?>';
                $('#save-btn').prop('disabled', true).text('Saving...');
                $.post(ajaxurl, formData, function(response){
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + (response.data || 'Insert failed'));
                }, 'json');
            });

            // ✅ Edit Modal Load
            $('.edit-category').on('click', function(){
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'get_category', id:id, security:'<?php echo $nonce; ?>'}, function(res){
                    if(res.success){
                        let c = res.data;
                        $('#edit_id').val(c.id);
                        $('#edit_category_code').val(c.category_code);
                        $('#edit_category_name').val(c.category_name);
                        $('#edit_description').val(c.description);
                        $('#editCategoryModal').modal('show');
                    } else alert(res.data);
                },'json');
            });

            // ✅ Update Category
            $('#edit-category-form').on('submit', function(e){
                e.preventDefault();
                let data = $(this).serialize() + '&action=update_category&security=<?php echo $nonce; ?>';
                $('#update-btn').prop('disabled', true).text('Updating...');
                $.post(ajaxurl, data, function(response){
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + response.data);
                },'json');
            });

            // ✅ Delete Category
            $('.delete-category').on('click', function(){
                if(!confirm('Are you sure to delete this category?')) return;
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'delete_category', id:id, security:'<?php echo $nonce; ?>'}, function(response){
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
                        action: 'toggle_category_status',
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
add_action('wp_ajax_generate_category_code', function(){
    check_ajax_referer('category_action_nonce', 'security');
    global $wpdb; $table = $wpdb->prefix.'orabooks_db_category';

    $last = $wpdb->get_var("SELECT category_code FROM $table ORDER BY id DESC LIMIT 1");
    $next_num = 1;
    if ($last && preg_match('/ICAT-(\d+)/', $last, $m)) {
        $next_num = intval($m[1]) + 1;
    }
    $code = 'ICAT-' . str_pad($next_num, 5, '0', STR_PAD_LEFT);
    wp_send_json_success(['code'=>$code]);
});

add_action('wp_ajax_add_category', function(){
    check_ajax_referer('category_action_nonce', 'security');
    global $wpdb; $table = $wpdb->prefix.'orabooks_db_category';

    $data = [
        'store_id' => 1,
        'count_id' => $code,
        'category_code' => sanitize_text_field($_POST['category_code']),
        'category_name' => sanitize_text_field($_POST['category_name']),
        'description' => sanitize_textarea_field($_POST['description']),
        'status' => 1
    ];
    $ins = $wpdb->insert($table, $data);
    $ins ? wp_send_json_success(['message'=>'Category added successfully']) :
           wp_send_json_error('Insert failed');
});

add_action('wp_ajax_get_category', function(){
    check_ajax_referer('category_action_nonce', 'security');
    global $wpdb; $table = $wpdb->prefix.'orabooks_db_category';
    $id = intval($_POST['id']);
    $cat = $wpdb->get_row("SELECT * FROM $table WHERE id=$id");
    $cat ? wp_send_json_success($cat) : wp_send_json_error('Category not found');
});

add_action('wp_ajax_update_category', function(){
    check_ajax_referer('category_action_nonce', 'security');
    global $wpdb; $table = $wpdb->prefix.'orabooks_db_category';
    $id = intval($_POST['id']);
    $data = [
        'category_code'=>sanitize_text_field($_POST['category_code']),
        'category_name'=>sanitize_text_field($_POST['category_name']),
        'description'=>sanitize_textarea_field($_POST['description']),
    ];
    $u = $wpdb->update($table, $data, ['id'=>$id]);
    $u !== false ? wp_send_json_success(['message'=>'Category updated successfully']) :
                   wp_send_json_error('Update failed');
});

add_action('wp_ajax_delete_category', function(){
    check_ajax_referer('category_action_nonce', 'security');
    global $wpdb; $table = $wpdb->prefix.'orabooks_db_category';
    $id = intval($_POST['id']);
    $d = $wpdb->delete($table, ['id'=>$id]);
    $d ? wp_send_json_success(['message'=>'Category deleted successfully']) :
         wp_send_json_error('Delete failed');
});

// ✅ AJAX: Toggle Status
add_action('wp_ajax_toggle_category_status', function() {
    check_ajax_referer('category_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_category';

    $id = intval($_POST['id']);
    $status = intval($_POST['status']);

    $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
    $updated ? wp_send_json_success() : wp_send_json_error();
});

/* other existing AJAX handlers remain unchanged... */
