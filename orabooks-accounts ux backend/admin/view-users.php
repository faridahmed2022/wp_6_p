<?php
if (!defined('ABSPATH')) exit;

class OraBooks_View_Users {

    public static function render() {
        global $wpdb;
        
        if (!current_user_can('manage_options')) wp_die('Unauthorized access.');
        
        $table_name = $wpdb->prefix . 'orabooks_db_users'; // your custom table
        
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
        $nonce = wp_create_nonce('user_action_nonce');
        ob_end_clean();
        ?>
        <style>
			.wp-list-table .my-button.my-button-small {
				padding: 3px 6px !important;
				margin: 0 3px !important;
				border-radius: 4px !important;
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
			}
			.wp-list-table .dashicons { font-size: 18px !important; line-height: 1.4 !important; vertical-align: middle !important; }

			.my-ob-btn-primary { background: #0073aa !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
			.my-ob-btn-primary:hover { background: #006799 !important; }
			.my-ob-btn-success { background: #46b450 !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
			.my-ob-btn-success:hover { background: #3da743 !important; }
			.my-ob-btn-danger { background: #dc3232 !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
			.my-ob-btn-danger:hover { background: #b22b2b !important; }

			.wp-list-table td { vertical-align: middle !important; }
			.items-table-wrapper { overflow-x: auto; width: 100%; margin-top: 20px; }
			#items-table { width: 100%; min-width: 1300px; }
			#items-table th, #items-table td { white-space: nowrap; }

			.item-image-thumb {
				width: 45px; height: 45px;
				object-fit: cover;
				border-radius: 4px;
				border: 1px solid #ddd;
			}
			@media (max-width: 1400px) { #items-table { font-size: 13px; } }
			
			/* ✅ Sliding Toggle Switch */
			.status-toggle {
				position: relative;
				display: inline-block;
				width: 50px;
				height: 24px;
			}
			.status-toggle input { opacity: 0; width: 0; height: 0; }
			.slider {
				position: absolute;
				cursor: pointer;
				top: 0; left: 0; right: 0; bottom: 0;
				background-color: #ccc;
				transition: .4s;
				border-radius: 24px;
			}
			.slider:before {
				position: absolute;
				content: "";
				height: 18px;
				width: 18px;
				left: 3px;
				bottom: 3px;
				background-color: white;
				transition: .4s;
				border-radius: 50%;
			}
			input:checked + .slider { background-color: #46b450; }
			input:checked + .slider:before { transform: translateX(26px); }
			.slider.round { border-radius: 24px; }
			.slider.round:before { border-radius: 50%; }
		</style>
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
                                <label class="status-toggle">
                                    <input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($user->id); ?>" <?php checked($user->status, 1); ?>>
                                    <span class="slider round"></span>
                                </label>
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
			// ✅ AJAX: Toggle Status
			jQuery(document).ready(function($) {
				$('.toggle-status').on('change', function() {
					// alert('change');
					let id = $(this).data('id');
					let status = $(this).is(':checked') ? 1 : 0;
					// alert(id)
					$.ajax({
						url: ajaxurl,
						type: 'POST',
						dataType: 'json',
						data: {
							action: 'orabooks_toggle_user_status',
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
// ✅ AJAX: Toggle Status
add_action('wp_ajax_orabooks_toggle_user_status', function() {
    check_ajax_referer('user_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_users';

    $id = intval($_POST['id']);
    $status = intval($_POST['status']);

    $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
    $updated ? wp_send_json_success() : wp_send_json_error();
});