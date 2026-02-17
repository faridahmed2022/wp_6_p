<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Add_Role {

    public static function render() {
        if (!current_user_can('manage_options')) wp_die('Unauthorized access.');
        
        $nonce = wp_create_nonce('orabooks_role_nonce');
        
        // Define Modules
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
            <h1>Add Role</h1>
            <hr />
            
            <form id="add-role-form">
                <table class="form-table orabooks-form-table">
                    <tr>
                        <th scope="row"><label for="role_name">Role Name <span class="text-danger">*</span></label></th>
                        <td><input type="text" name="role_name" id="role_name" class="regular-text" required placeholder="e.g. Sales Manager"></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="description">Description</label></th>
                        <td><textarea name="description" id="description" class="regular-text" rows="3" placeholder="Description of the role..."></textarea></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="status">Status</label></th>
                        <td>
                             <select name="status" id="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="margin: 0;">Permissions</h3>
                    <button type="button" class="button button-primary" id="save-home-btn">Save & Back to List</button>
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
                                    // Define specific permissions per module if needed, or generic ones
                                    // For now, using standard set + view as requested, but can be customized per module key if required.
                                    $perms = ['add' => 'Add', 'edit' => 'Edit', 'delete' => 'Delete', 'view' => 'View'];
                                    
                                    // Custom permissions for specific modules can be handled here
                                    if ($key === 'dashboard') $perms = ['view' => 'View']; 
                                    
                                    foreach ($perms as $perm_key => $perm_label) : 
                                        $chk_name = "permissions[{$key}][{$perm_key}]";
                                        $chk_id = "perm_{$key}_{$perm_key}";
                                    ?>
                                        <label style="margin-right: 15px;">
                                            <input type="checkbox" name="<?php echo $chk_name; ?>" id="<?php echo $chk_id; ?>" value="1" class="permission-chk"> 
                                            <?php echo $perm_label; ?>
                                        </label>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p class="submit" style="text-align: center;">
                    <button type="submit" class="button button-primary button-large" id="save-role-btn">Save Role</button>
                    <a href="<?php echo admin_url('admin.php?page=orabooks-role-list'); ?>" class="button button-secondary">Cancel</a>
                    <span class="spinner" id="save-spinner"></span>
                </p>
            </form>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            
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
            
            // Uncheck "Select All" if individual unchecked
            $('.permission-chk').on('change', function() {
                 var group = $(this).closest('.permission-group');
                 var module = group.data('module');
                 
                 // Check if all in group are checked
                 var allInGroup = group.find('.permission-chk').length === group.find('.permission-chk:checked').length;
                 $('.select-row[data-module="' + module + '"]').prop('checked', allInGroup);
                 
                 // Global check
                 var allGlobal = $('.permission-chk').length === $('.permission-chk:checked').length;
                 $('#select_all_modules').prop('checked', allGlobal);
            });
            
            // Handle Save & Back to Home click
            $('#save-home-btn').on('click', function(e) {
                e.preventDefault();
                submitRoleForm(true);
            });

            // Submit Form
            $('#add-role-form').on('submit', function(e) {
                e.preventDefault();
                submitRoleForm(false);
            });

            function submitRoleForm(redirectHome) {
                var btn = $('#save-role-btn');
                var homeBtn = $('#save-home-btn');
                var spinner = $('#save-spinner');
                
                btn.prop('disabled', true);
                homeBtn.prop('disabled', true);
                spinner.addClass('is-active');
                
                var formData = $('#add-role-form').serialize();
                formData += '&action=orabooks_insert_role&security=<?php echo $nonce; ?>';
                
                $.post(ajaxurl, formData, function(response) {
                    btn.prop('disabled', false);
                    homeBtn.prop('disabled', false);
                    spinner.removeClass('is-active');
                    
                    if (response.success) {
                        alert('Role added successfully!');
                        if (redirectHome) {
                            window.location.href = '<?php echo admin_url('admin.php?page=orabooks-role-list'); ?>';
                        } else {
                            window.location.href = '<?php echo admin_url('admin.php?page=orabooks-role-list'); ?>';
                        }
                    } else {
                        alert(response.data || 'Failed to add role.');
                    }
                }).fail(function() {
                     btn.prop('disabled', false);
                     homeBtn.prop('disabled', false);
                     spinner.removeClass('is-active');
                     alert('Server Error');
                });
            }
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
