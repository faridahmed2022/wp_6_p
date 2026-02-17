<?php
if (!defined('ABSPATH')) exit;

class OraBooks_View_Users {

    public static function render() {
        global $wpdb;
        
        if (!current_user_can('manage_options')) wp_die('Unauthorized access.');
        
        $table_name = $wpdb->prefix . 'orabooks_db_users'; // your custom table
        
        // ✅ Handle Status Toggle (Active / Inactive)
        /*if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'toggle_status' ) {
            $user_id = intval( $_GET['id'] );

            // Verify nonce
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'toggle_status_' . $user_id ) ) {
                // Get current status
                $current_status = $wpdb->get_var( $wpdb->prepare( "SELECT status FROM {$table_name} WHERE id = %d", $user_id ) );
                $new_status = ( $current_status == 1 ) ? 0 : 1;
                // echo $new_status;
                // Update in database
                $updated = $wpdb->update(
                    $table_name,
                    [ 'status' => $new_status ],
                    [ 'id' => $user_id ],
                    [ '%d' ],
                    [ '%d' ]
                );

                if ( $updated !== false ) {
                    echo '<div class="notice notice-success is-dismissible"><p>Status updated successfully.</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>Failed to update status.</p></div>';
                }
            } else {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            }
        }*/
        ob_start();
        // ✅ Handle Delete Request
        if (isset($_GET['delete']) && current_user_can('manage_options')) {
            $user_id = intval($_GET['delete']);
            check_admin_referer('delete_user_' . $user_id);
            $wpdb->delete($table_name, ['id' => $user_id], ['%d']);
            echo '<div class="updated"><p>User deleted successfully.</p></div>';
        }


        $search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        $paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $per_page = 10;
        $offset = ($paged - 1) * $per_page;
        
        // ✅ Build WHERE clause for search
        $where = '';
        $params = [];
        if (!empty($search_query)) {
            $where = "WHERE username LIKE %s OR email LIKE %s OR first_name LIKE %s OR last_name LIKE %s OR mobile LIKE %s";
            $like = '%' . $wpdb->esc_like($search_query) . '%';
            $params = [$like, $like, $like, $like, $like];
        }
        
        // ✅ Fetch data from custom table
        $query = "SELECT * FROM $table_name $where ORDER BY id DESC LIMIT %d OFFSET %d";
        $params = array_merge($params, [$per_page, $offset]);
        $users = $wpdb->get_results($wpdb->prepare($query, $params));
        
        // ✅ Count total users for pagination
        $count_query = "SELECT COUNT(*) FROM $table_name " . ($where ? $where : '');
        $total_users = $where ? $wpdb->get_var($wpdb->prepare($count_query, [$like, $like, $like, $like, $like])) : $wpdb->get_var($count_query);
        $total_pages = ceil($total_users / $per_page);
        
        ob_end_clean();
        ?>

        <div class="wrap orabooks-wrap">
            <h1>Users List</h1>
            <hr />
            <!-- Search Form -->
            <form method="get" action="">
                <input type="hidden" name="page" value="orabooks-users">
                <input type="search" name="s" value="<?php echo esc_attr($search_query); ?>" placeholder="Search by name, email, or mobile" style="padding:0px 5px; width:250px;">
                <input type="submit" class="button" value="Search"> 
                <a href="<?php echo admin_url('admin.php?page=orabooks-add-users'); ?>" class="button button-primary">+ Add New User</a>
            </form>

            <!-- Table -->
            <table id="accounts-table" class="widefat striped" style="margin-top:20px;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Store Name</th>
                        <th>User Name</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (!empty($users)) :
                    $i = $offset + 1;
                    foreach ($users as $user) :
                        $full_name = trim($user->first_name . ' ' . $user->last_name);
                        $status_label = isset($user->status) == 1 ? 'Active' : 'Inactive';
                        $created_date = date_i18n('Y-m-d', strtotime($user->created_date));
                        
                        // $toggle_url = wp_nonce_url(
                            // admin_url( 'admin.php?page=orabooks-view-users&action=toggle_status&id=' . $user->id ),
                            // 'toggle_status_' . $user->id
                        // );
                        ?>
                        <tr data-id="<?php echo esc_attr( $user->id ); ?>">
                            <td><?php echo esc_html($i++); ?></td>
                            <td><?php echo esc_html($user->default_warehouse_id ?: '-'); ?></td>
                            <td><?php echo esc_html($user->username); ?></td>
                            <td><?php echo esc_html($full_name ?: '-'); ?></td>
                            <td><?php echo esc_html($user->mobile ?: '-'); ?></td>
                            <td><a href="mailto:<?php echo esc_attr($user->email); ?>"><?php echo esc_html($user->email); ?></a></td>
                            <td><?php echo esc_html($user->role_id ?: '-'); ?></td>
                            <td><?php echo esc_html($created_date); ?></td>
                            <td>
                                <a href="#" class="toggle-status" 
                                   data-status="<?php echo esc_attr( $user->status ); ?>"
                                   data-nonce="<?php echo esc_attr( wp_create_nonce( 'toggle_status_' . $user->id ) ); ?>">
                                   <?php if ( $user->status == 1 ) : ?>
                                       <span style="color:green; font-weight:600;">Active</span>
                                   <?php else : ?>
                                       <span style="color:red; font-weight:600;">Inactive</span>
                                   <?php endif; ?>
                                </a>
                            </td>
                            <td>
                                <a href="<?php echo esc_url(admin_url('admin.php?page=orabooks-edit-user&id=' . $user->id)); ?>" class="button button-small">Edit</a>
                                <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=orabooks-users&delete=' . $user->id), 'delete_user_' . $user->id)); ?>" class="button button-small button-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                            </td>
                        </tr>
                        <?php
                    endforeach;
                else :
                    echo '<tr><td colspan="10">No users found.</td></tr>';
                endif;
                ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="tablenav" style="margin-top:15px;">
                    <div class="tablenav-pages">
                        <?php
                        $base_url = admin_url('admin.php?page=orabooks-users&s=' . urlencode($search_query));
                        for ($p = 1; $p <= $total_pages; $p++) {
                            $class = ($p == $paged) ? 'button-primary' : 'button';
                            echo '<a class="' . esc_attr($class) . '" style="margin-right:5px; vertical-align: middle;" href="' . esc_url($base_url . '&paged=' . $p) . '">' . esc_html($p) . '</a>';
                        }
                        
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <style>
            .orabooks-wrap table.widefat th, 
            .orabooks-wrap table.widefat td {
                text-align: left;
                vertical-align: middle;
            }
            .orabooks-wrap table.widefat td a.button.small {
                padding: 2px 8px;
                font-size: 12px;
                line-height: 1.4;
            }
        </style>
        <script>
            jQuery(document).ready(function($) {
                //Status Toggle (Active / Inactive) start
                $('#accounts-table').on('click', '.toggle-status', function(e) {
                    e.preventDefault();
                    let $link = $(this);
                    let row = $link.closest('tr');
                    let table = 'wp_orabooks_db_users';
                    let id = row.data('id');
                    let status = $link.data('status');
                    let nonce = $link.data('nonce');

                    $.post(ajaxurl, {
                        action: 'orabooks_toggle_status',
                        table: table,
                        id: id,
                        status: status,
                        _wpnonce: nonce
                    }, function(response) {
                        if (response.success) {
                            // Update link text & color dynamically
                            if (response.data.new_status == 1) {
                                alert('Activated successfully.');
                                $link.html('<span style="color:green; font-weight:600;">Active</span>');
                            } else {
                                alert('Inactivated successfully.');
                                $link.html('<span style="color:red; font-weight:600;">Inactive</span>');
                            }
                            
                            $link.data('status', response.data.new_status);
                        } else {
                            alert(response.data || 'Error updating status');
                        }
                    });
                });
                //status active/inactive end
            });
        </script>
        <?php
    }
}
