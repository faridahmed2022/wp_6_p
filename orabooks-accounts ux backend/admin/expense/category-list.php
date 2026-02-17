<?php
/**
 * Expense Category List Page
 * File: admin/expense/category-list.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Expense_Category_List {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_expense_category';
        
        // Fetch categories
        $categories = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");
        
        $nonce = wp_create_nonce('expense_category_nonce');
        ?>
        <div class="wrap orabooks-wrap">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Expense Category List</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fa-solid fa-plus"></i> Add Category
                </button>
            </div>
            <div class="orabooks-box">
                <div class="table-responsive">
                    <table class="orabooks-table" id="category-table">
                        <thead>
                            <tr>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th style="width: 15%; text-align: center;">Status</th>
                                <th style="width: 15%; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($categories): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <tr data-id="<?php echo esc_attr($cat->id); ?>">
                                        <td class="cat-name"><?php echo esc_html($cat->category_name); ?></td>
                                        <td class="cat-desc"><?php echo esc_html($cat->description); ?></td>
                                        <td style="width: 15%; text-align: center;">
                                            <label class="switch">
                                                <input type="checkbox" class="status-toggle" data-id="<?php echo esc_attr($cat->id); ?>" <?php checked($cat->status, 1); ?>>
                                                <span class="slider round"></span>
                                            </label>
                                        </td>
                                        <td style="width: 15%; text-align: center;">
                                            <button type="button" class="btn btn-sm btn-info edit-cat-btn" 
                                                data-id="<?php echo esc_attr($cat->id); ?>"
                                                data-name="<?php echo esc_attr($cat->category_name); ?>"
                                                data-desc="<?php echo esc_attr($cat->description); ?>"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                                <i class="fa-solid fa-edit"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger delete-cat-btn" 
                                                data-id="<?php echo esc_attr($cat->id); ?>">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">No categories found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Category Modal -->
        <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Expense Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="add-category-form">
                            <div class="mb-3">
                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="category_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="save-category-btn">Save</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Category Modal -->
        <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Expense Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="edit-category-form">
                            <input type="hidden" name="cat_id" id="edit_cat_id">
                            <div class="mb-3">
                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="category_name" id="edit_cat_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="edit_cat_desc" rows="3"></textarea>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="update-category-btn">Update</button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Toggle Switch */
            .switch { position: relative; display: inline-block; width: 34px; height: 20px; }
            .switch input { opacity: 0; width: 0; height: 0; }
            .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
            .slider:before { position: absolute; content: ""; height: 14px; width: 14px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
            input:checked + .slider { background-color: #2196F3; }
            input:checked + .slider:before { transform: translateX(14px); }
        </style>

        <script>
        jQuery(document).ready(function($) {
            const ajaxurl = '<?php echo admin_url("admin-ajax.php"); ?>';
            const nonce = '<?php echo esc_js($nonce); ?>';

            // Save Category
            $('#save-category-btn').on('click', function() {
                const btn = $(this);
                const form = $('#add-category-form');
                
                if(!form[0].checkValidity()) {
                    form[0].reportValidity();
                    return;
                }

                const data = {
                    action: 'save_expense_category',
                    security: nonce,
                    category_name: form.find('input[name="category_name"]').val(),
                    description: form.find('textarea[name="description"]').val()
                };

                btn.prop('disabled', true).text('Saving...');
                
                $.post(ajaxurl, data, function(res) {
                    if(res.success) {
                        location.reload();
                    } else {
                        alert(res.data || 'Error saving category');
                    }
                }).always(function() {
                    btn.prop('disabled', false).text('Save');
                });
            });

            // Open Edit Modal
            $('.edit-cat-btn').on('click', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const desc = $(this).data('desc');
                
                $('#edit_cat_id').val(id);
                $('#edit_cat_name').val(name);
                $('#edit_cat_desc').val(desc);
            });

            // Update Category
            $('#update-category-btn').on('click', function() {
                const btn = $(this);
                const form = $('#edit-category-form');
                
                if(!form[0].checkValidity()) {
                    form[0].reportValidity();
                    return;
                }

                const data = {
                    action: 'update_expense_category',
                    security: nonce,
                    id: $('#edit_cat_id').val(),
                    category_name: $('#edit_cat_name').val(),
                    description: $('#edit_cat_desc').val()
                };

                btn.prop('disabled', true).text('Updating...');
                
                $.post(ajaxurl, data, function(res) {
                    if(res.success) {
                        location.reload();
                    } else {
                        alert(res.data || 'Error updating category');
                    }
                }).always(function() {
                    btn.prop('disabled', false).text('Update');
                });
            });

            // Status Toggle
            $('.status-toggle').on('change', function() {
                const id = $(this).data('id');
                const status = $(this).is(':checked') ? 1 : 0;
                
                $.post(ajaxurl, {
                    action: 'update_expense_category_status',
                    security: nonce,
                    id: id,
                    status: status
                }, function(res) {
                    if(!res.success) {
                        alert('Failed to update status');
                        // Revert toggle if failed (optional but good UX)
                    }
                });
            });

            // Delete Category
            $('.delete-cat-btn').on('click', function() {
                if(!confirm('Are you sure you want to delete this category?')) return;
                
                const btn = $(this);
                const id = btn.data('id');
                
                $.post(ajaxurl, {
                    action: 'delete_expense_category',
                    security: nonce,
                    id: id
                }, function(res) {
                    if(res.success) {
                        btn.closest('tr').fadeOut(function() { $(this).remove(); });
                    } else {
                        alert(res.data || 'Failed to delete category');
                    }
                });
            });
        });
        </script>
        <?php
    }
}
