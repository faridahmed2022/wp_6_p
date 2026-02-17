<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Role {

    public static function render() {
        if (!current_user_can('manage_options')) wp_die('Unauthorized access.');
        
        global $wpdb;
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        $role = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_roles WHERE id = %d", $id));
        
        if (!$role) {
            echo '<div class="wrap"><div class="notice notice-error"><p>Role not found.</p></div></div>';
            return;
        }
        
        // Fetch Permissions
        $perm_row = $wpdb->get_row($wpdb->prepare("SELECT permissions FROM {$wpdb->prefix}orabooks_db_permissions WHERE role_id = %d", $id));
        
        $current_perms = [];
        if ($perm_row && !empty($perm_row->permissions)) {
            $decoded = json_decode($perm_row->permissions, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $current_perms = $decoded;
            }
        }
        
        $nonce = wp_create_nonce('orabooks_role_nonce');
        
        // Define Modules (Same as Add)
        $modules = [
            'users' => 'Users', 'roles' => 'Roles', 'tax' => 'Tax', 'units' => 'Units', 
            'payment_types' => 'Payment Types', 'warehouse' => 'Warehouse', 'store' => 'Store', 
            'dashboard' => 'Dashboard', 'accounts' => 'Accounts', 'expenses' => 'Expenses', 
            'items' => 'Items', 'services' => 'Services', 'stock_transfer' => 'Stock Transfer', 
            'stock_adjustment' => 'Stock Adjustment', 'brands' => 'Brands', 'variants' => 'Variants', 
            'suppliers' => 'Suppliers', 'customers' => 'Customers', 'cust_adv_payments' => 'Customer Advance Payments', 
            'purchase' => 'Purchase', 'purchase_return' => 'Purchase Return', 'sales' => 'Sales', 
            'discount_coupon' => 'Discount Coupon', 'customer_coupon' => 'Customer Coupon', 
            'quotation' => 'Quotation', 'sales_return' => 'Sales Return', 'sms' => 'SMS', 
            'smtp' => 'SMTP', 'subscription' => 'Subscription', 'reports' => 'Reports', 
            'help_document' => 'Help Document'
        ];
        
        ?>
        <div class="wrap orabooks-wrap">
            <h1>Edit Role: <?php echo esc_html($role->role_name); ?></h1>
            <hr />
            
            <form id="edit-role-form">
                <input type="hidden" name="role_id" value="<?php echo $role->id; ?>">
                
                <table class="form-table orabooks-form-table">
                    <tr>
                        <th scope="row"><label for="role_name">Role Name <span class="text-danger">*</span></label></th>
                        <td><input type="text" name="role_name" id="role_name" class="regular-text" required value="<?php echo esc_attr($role->role_name); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="description">Description</label></th>
                        <td><textarea name="description" id="description" class="regular-text" rows="3"><?php echo esc_textarea($role->description); ?></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="status">Status</label></th>
                        <td>
                             <select name="status" id="status">
                                <option value="1" <?php selected($role->status, 1); ?>>Active</option>
                                <option value="0" <?php selected($role->status, 0); ?>>Inactive</option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; margin-bottom: 10px;">
                    <h3 style="margin: 0;">Permissions</h3>
                    <button type="button" class="button button-primary" id="save-back-btn">Save & Back to List</button>
                </div>
                
                <table class="table table-bordered table-striped" id="permissions-table">
                    <thead>
                        <tr>
                            <th width="200">Module</th>
                            <th>Select All <input type="checkbox" id="select_all_modules"></th>
                            <th>Permissions <small>(Specific actions)</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($modules as $key => $label) : ?>
                            <tr>
                                <td><strong><?php echo esc_html($label); ?></strong></td>
                                <td>
                                    <label><input type="checkbox" class="select-row" data-module="<?php echo esc_attr($key); ?>"> Select All</label>
                                </td>
                                <td class="permission-group" data-module="<?php echo esc_attr($key); ?>">
                                    <?php 
                                    $perms = ['add' => 'Add', 'edit' => 'Edit', 'delete' => 'Delete', 'view' => 'View'];
                                    if ($key === 'dashboard') $perms = ['view' => 'View']; 
                                    
                                    foreach ($perms as $perm_key => $perm_label) : 
                                        $chk_name = "permissions[{$key}][{$perm_key}]";
                                        $chk_id = "perm_{$key}_{$perm_key}";
                                        
                                        // Check if permission exists
                                        $is_checked = isset($current_perms[$key][$perm_key]) && $current_perms[$key][$perm_key] == 1;
                                    ?>
                                        <label style="margin-right: 15px;">
                                            <input type="checkbox" name="<?php echo $chk_name; ?>" id="<?php echo $chk_id; ?>" value="1" class="permission-chk" <?php checked($is_checked, true); ?>> 
                                            <?php echo $perm_label; ?>
                                        </label>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p class="submit" style="text-align: center;">
                    <button type="submit" class="button button-primary button-large" id="update-role-btn">Update Role</button>
                    <a href="<?php echo admin_url('admin.php?page=orabooks-role-list'); ?>" class="button button-secondary">Cancel</a>
                    <span class="spinner" id="save-spinner"></span>
                </p>
            </form>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            
            // Helper to update "Select All" states on load
            function updateSelectAllStates() {
                // Row level
                $('.permission-group').each(function() {
                     var group = $(this);
                     var module = group.data('module');
                     var allInGroup = group.find('.permission-chk').length === group.find('.permission-chk:checked').length;
                     $('.select-row[data-module="' + module + '"]').prop('checked', allInGroup);
                });
                
                // Global level
                var allGlobal = $('.permission-chk').length === $('.permission-chk:checked').length;
                $('#select_all_modules').prop('checked', allGlobal);
            }
            
            updateSelectAllStates();
            
            // "Select All" for everything
            $('#select_all_modules').on('change', function() {
                var checked = $(this).is(':checked');
                $('.permission-chk, .select-row').prop('checked', checked);
            });
            
            // "Select All" for row
            $('.select-row').on('change', function() {
                var module = $(this).data('module');
                var checked = $(this).is(':checked');
                $('.permission-group[data-module="' + module + '"] .permission-chk').prop('checked', checked);
            });
            
            // Uncheck "Select All" if individual unchecked (Same logic as Add)
            $('.permission-chk').on('change', function() {
                 var group = $(this).closest('.permission-group');
                 var module = group.data('module');
                 
                 var allInGroup = group.find('.permission-chk').length === group.find('.permission-chk:checked').length;
                 $('.select-row[data-module="' + module + '"]').prop('checked', allInGroup);
                 
                 var allGlobal = $('.permission-chk').length === $('.permission-chk:checked').length;
                 $('#select_all_modules').prop('checked', allGlobal);
            });
            
            // Submit Form Handler Logic
            function submitRoleForm(redirectToList) {
                var btn = redirectToList ? $('#save-back-btn') : $('#update-role-btn');
                var spinner = $('#save-spinner');
                
                // Disable buttons
                $('#save-back-btn, #update-role-btn').prop('disabled', true);
                spinner.addClass('is-active');
                
                var formData = $('#edit-role-form').serialize();
                formData += '&action=orabooks_update_role&security=<?php echo $nonce; ?>';
                
                $.post(ajaxurl, formData, function(response) {
                    $('#save-back-btn, #update-role-btn').prop('disabled', false);
                    spinner.removeClass('is-active');
                    
                    if (response.success) {
                        alert('Role updated successfully!');
                        if (redirectToList) {
                            window.location.href = '<?php echo admin_url('admin.php?page=orabooks-role-list'); ?>';
                        } else {
                            window.location.reload();
                        }
                    } else {
                        alert(response.data || 'Failed to update role.');
                    }
                }).fail(function() {
                     $('#save-back-btn, #update-role-btn').prop('disabled', false);
                     spinner.removeClass('is-active');
                     alert('Server Error');
                });
            }
            
            // "Save & Back" Click
            $('#save-back-btn').on('click', function(e) {
                e.preventDefault();
                submitRoleForm(true);
            });
            
            // "Update Role" (Stay on page) Click
            $('#edit-role-form').on('submit', function(e) {
                e.preventDefault();
                submitRoleForm(false);
            });
        });
        </script>
        
        <style>
             .orabooks-wrap h1 { margin-bottom: 20px; }
             #permissions-table { background: #fff; margin-top: 20px; border-collapse: collapse; }
             #permissions-table th { background: #f9f9f9; padding: 10px; border: 1px solid #ddd; text-align: left; }
             #permissions-table td { padding: 10px; border: 1px solid #ddd; vertical-align: middle; }
             .permission-group label { display: inline-block; margin-bottom: 5px; cursor: pointer; }
        </style>
        <?php
    }
}
?>
