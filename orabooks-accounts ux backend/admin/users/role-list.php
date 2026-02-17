<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Role_List {

    public static function render() {
        global $wpdb;
        
        if (!current_user_can('manage_options')) wp_die('Unauthorized access.');
        
        $table_name = $wpdb->prefix . 'orabooks_db_roles';
        
        // Search and Pagination
        $search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        $paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $per_page = 10;
        $offset = ($paged - 1) * $per_page;
        
        $where = "WHERE store_id = 1"; // Default store
        $params = [];
        
        if (!empty($search_query)) {
            $where .= " AND (role_name LIKE %s OR description LIKE %s)";
            $like = '%' . $wpdb->esc_like($search_query) . '%';
            $params = [$like, $like];
        }
        
        // Query
        $role_query = "SELECT * FROM $table_name $where ORDER BY id DESC LIMIT %d OFFSET %d";
        $role_params = array_merge($params, [$per_page, $offset]);
        $roles = $wpdb->get_results($wpdb->prepare($role_query, $role_params));
        
        // Count
        $count_query = "SELECT COUNT(*) FROM $table_name $where";
        $total_items = !empty($params) ? $wpdb->get_var($wpdb->prepare($count_query, $params)) : $wpdb->get_var($count_query);
        $total_pages = ceil($total_items / $per_page);
        
        $nonce = wp_create_nonce('orabooks_role_nonce');
        ?>
        <div class="wrap orabooks-wrap">
            <h1>List of Roles</h1>
            <hr />
            
            <!-- Search and Actions -->
            <form method="get" action="" style="margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between;">
                <input type="hidden" name="page" value="orabooks-role-list">
                <div>
                    <input type="search" name="s" value="<?php echo esc_attr($search_query); ?>" placeholder="Search Roles..." style="height: 30px; line-height: 30px; padding: 0 10px;">
                    <input type="submit" id="search-submit" class="button" value="Search">
                </div>
                
                <a href="<?php echo admin_url('admin.php?page=orabooks-add-role'); ?>" class="button button-primary"><i class="fa-solid fa-plus"></i> Add Role</a>
            </form>
            
            <div class="table-responsive">
            <table class="wp-list-table widefat striped">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Role Name</th>
                        <th>Description</th>
                        <th width="100">Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($roles)) : ?>
                        <?php foreach ($roles as $index => $role) : 
                             $i = $offset + $index + 1;
                        ?>
                            <tr data-id="<?php echo $role->id; ?>">
                                <td><?php echo $i; ?></td>
                                <td><strong><?php echo esc_html($role->role_name); ?></strong></td>
                                <td><?php echo esc_html($role->description); ?></td>
                                <td>
                                    <label class="status-toggle">
                                        <input type="checkbox" class="toggle-role-status" data-id="<?php echo $role->id; ?>" <?php checked($role->status, 1); ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td>
                                    <a href="<?php echo admin_url('admin.php?page=orabooks-edit-role&id=' . $role->id); ?>" class="button button-small" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <button class="button button-small button-danger delete-role" data-id="<?php echo $role->id; ?>" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="5">No roles found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="tablenav bottom">
                    <div class="tablenav-pages">
                        <span class="displaying-num"><?php echo $total_items; ?> items</span>
                        <?php
                        $base_url = admin_url('admin.php?page=orabooks-role-list&s=' . urlencode($search_query));
                        for ($p = 1; $p <= $total_pages; $p++) {
                            $class = ($p == $paged) ? 'button-primary' : 'button';
                            echo '<a class="' . esc_attr($class) . '" style="margin-right:5px;" href="' . esc_url($base_url . '&paged=' . $p) . '">' . esc_html($p) . '</a>';
                        }
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            // Status Toggle
            $('.toggle-role-status').on('change', function() {
                var id = $(this).data('id');
                var status = $(this).is(':checked') ? 1 : 0;
                
                $.post(ajaxurl, {
                    action: 'orabooks_toggle_role_status',
                    security: '<?php echo $nonce; ?>',
                    id: id,
                    status: status
                }, function(response) {
                    if(!response.success) alert('Failed to change status');
                });
            });
            
            // Delete Role
            $('.delete-role').on('click', function() {
                if (!confirm('Are you sure you want to delete this role?')) return;
                
                var btn = $(this);
                var id = btn.data('id');
                
                $.post(ajaxurl, {
                    action: 'orabooks_delete_role',
                    security: '<?php echo $nonce; ?>',
                    id: id
                }, function(response) {
                    if (response.success) {
                        btn.closest('tr').fadeOut();
                    } else {
                        alert(response.data || 'Failed to delete role');
                    }
                });
            });
        });
        </script>
        <style>
             /* Reusing toggle styles from other pages or ensuring they are present */
            .status-toggle { position: relative; display: inline-block; width: 40px; height: 20px; vertical-align: middle; }
            .status-toggle input { opacity: 0; width: 0; height: 0; }
            .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
            .slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 2px; bottom: 2px; background-color: white; transition: .4s; border-radius: 50%; }
            input:checked + .slider { background-color: #46b450; }
            input:checked + .slider:before { transform: translateX(20px); }
            
            .button-danger { color: #b32d2e; border-color: #b32d2e; }
            .button-danger:hover { background: #b32d2e; color: #fff; }
        </style>
        <?php
    }
}
?>
