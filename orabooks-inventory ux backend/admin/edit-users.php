<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Edit_User {

    public static function render() {
        global $wpdb;

        if (!current_user_can('manage_options')) wp_die('Unauthorized access.');

        $table_name = $wpdb->prefix . 'orabooks_db_users';
        $warehouses_table = $wpdb->prefix . 'orabooks_db_warehouse';
        $user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if (!$user_id) {
            echo '<div class="error"><p>Invalid user ID.</p></div>';
            return;
        }

        // ✅ Fetch user data
        $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $user_id));
        if (!$user) {
            echo '<div class="error"><p>User not found.</p></div>';
            return;
        }
        // $warehouse_data = $wpdb->get_row($wpdb->prepare("SELECT * FROM $warehouses_table WHERE id=%d", $user->default_warehouse));
        $warehouses = $wpdb->get_results("SELECT * FROM $warehouses_table WHERE status=1 ORDER BY warehouse_name ASC");

        $errors = [];
        $success = '';

        // ✅ Handle Update
        if (isset($_POST['update_orabooks_user'])) {
            check_admin_referer('update_orabooks_user_' . $user_id);

            $username         = sanitize_user($_POST['username']);
            $first_name       = sanitize_text_field($_POST['first_name']);
            $last_name        = sanitize_text_field($_POST['last_name']);
            $mobile           = sanitize_text_field($_POST['mobile']);
            $email            = sanitize_email($_POST['email']);
            $role             = sanitize_text_field($_POST['role']);
            $warehouse        = sanitize_text_field($_POST['default_warehouse']);
            $status           = sanitize_text_field($_POST['status']);
            $password         = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // ✅ Validate input
            if (empty($username)) $errors[] = 'Username is required.';
            if (empty($email) || !is_email($email)) $errors[] = 'Please enter a valid email address.';
            if (!empty($mobile) && !preg_match('/^[0-9]{10,15}$/', $mobile)) $errors[] = 'Invalid mobile number.';

            // ✅ Password (optional)
            $hashed_password = $user->password;
            if (!empty($password)) {
                $password_pattern = '/^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]).{8,}$/';
                if (!preg_match($password_pattern, $password)) {
                    $errors[] = 'Password must be at least 8 characters long and include an uppercase letter, number, and symbol.';
                } elseif ($password !== $confirm_password) {
                    $errors[] = 'Passwords do not match.';
                } else {
                    $hashed_password = wp_hash_password($password);
                }
            }

            // ✅ Handle image upload
            $profile_picture = $user->profile_picture;
            if (!empty($_FILES['profile_picture']['name'])) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
                $uploaded = wp_handle_upload($_FILES['profile_picture'], ['test_form' => false]);

                if (!isset($uploaded['error']) && isset($uploaded['url'])) {
                    $profile_picture = esc_url($uploaded['url']);
                } else {
                    $errors[] = 'Image upload failed: ' . esc_html($uploaded['error']);
                }
            }

            // ✅ Update if no errors
            if (empty($errors)) {
                $updated = $wpdb->update(
                    $table_name,
                    [
                        'username'          => $username,
                        'first_name'        => $first_name,
                        'last_name'         => $last_name,
                        'mobile'            => $mobile,
                        'email'             => $email,
                        'role_id'              => $role,
                        'default_warehouse_id' => $warehouse,
                        'status'            => $status,
                        'password'          => $hashed_password,
                        'profile_picture'   => $profile_picture,
                    ],
                    ['id' => $user_id],
                    ['%s','%s','%s','%s','%s','%s','%s','%s','%s','%s'],
                    ['%d']
                );

                if ($updated !== false) {
                    $success = 'User updated successfully!';
                    // Refresh data
                    $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $user_id));
                } else {
                    $errors[] = 'Update failed or no changes made.';
                }
            }
        }
        ?>

        <div class="wrap orabooks-wrap">
            <h1>Edit User</h1>
            <hr />
            <?php
            if (!empty($errors)) {
                echo '<div class="error"><ul>';
                foreach ($errors as $e) echo '<li>' . esc_html($e) . '</li>';
                echo '</ul></div>';
            }
            if (!empty($success)) {
                echo '<div class="updated"><p>' . esc_html($success) . '</p></div>';
            }
            ?>

            <form method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('update_orabooks_user_' . $user_id); ?>
                <div class="orabooks-form-container">
                    <div class="orabooks-form-left">
                        <table class="form-table">
                            <tr>
                                <th><label for="username">Username</label></th>
                                <td><input type="text" name="username" id="username" class="regular-text" value="<?php echo esc_attr($user->username); ?>" required></td>
                            </tr>
                            <tr>
                                <th><label for="first_name">First Name</label></th>
                                <td><input type="text" name="first_name" id="first_name" class="regular-text" value="<?php echo esc_attr($user->first_name); ?>"></td>
                            </tr>
                            <tr>
                                <th><label for="last_name">Last Name</label></th>
                                <td><input type="text" name="last_name" id="last_name" class="regular-text" value="<?php echo esc_attr($user->last_name); ?>"></td>
                            </tr>
                            <tr>
                                <th><label for="mobile">Mobile</label></th>
                                <td><input type="text" name="mobile" id="mobile" class="regular-text" value="<?php echo esc_attr($user->mobile); ?>"></td>
                            </tr>
                            <tr>
                                <th><label for="email">Email</label></th>
                                <td><input type="email" name="email" id="email" class="regular-text" value="<?php echo esc_attr($user->email); ?>"></td>
                            </tr>
                            <tr>
                                <th><label for="role">Role</label></th>
                                <td>
                                    <select name="role" id="role" class="regular-text">
                                        <option value="1">Subscriber</option>
                                        <option value="2">Editor</option>
                                        <option value="3">Administrator</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="password">New Password</label></th>
                                <td>
                                    <input type="password" name="password" id="password" class="regular-text">
                                    <button type="button" class="show-pass-btn" onclick="togglePassword('password', this)">👁️</button>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="confirm_password">Confirm Password</label></th>
                                <td>
                                    <input type="password" name="confirm_password" id="confirm_password" class="regular-text">
                                    <button type="button" class="show-pass-btn" onclick="togglePassword('confirm_password', this)">👁️</button>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="default_warehouse">Default Warehouse</label></th>
                                <td>
                                    <select class="regular-text" id="default_warehouse" name="default_warehouse">
										<option value="">- Select -</option>
										<?php foreach ($warehouses as $warehouse): ?>
											<option value="<?php echo $warehouse->id; ?>" <?php selected($warehouse ? $warehouse->id : 0, $user->default_warehouse_id); ?>><?php echo esc_html($warehouse->warehouse_name); ?></option>
										<?php endforeach; ?>
									</select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="status">Status</label></th>
                                <td>
                                    <select name="status" id="status" class="regular-text">
                                        <option value="1" <?php selected($user->status, 'active'); ?>>Active</option>
                                        <option value="0" <?php selected($user->status, 'inactive'); ?>>Inactive</option>
                                    </select>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="orabooks-form-right">
                        <h3>Profile Picture</h3>
                        <input type="file" name="profile_picture" id="profile_picture" accept="image/*" onchange="previewImage(event)">
                        <div class="image-preview-box">
                            <img id="imagePreview" src="<?php echo esc_url($user->profile_picture); ?>" alt="Profile Picture">
                        </div>
                    </div>
                </div>
                <hr />
                <p style="clear: both; text-align: center; margin: 0;">
                    <input type="submit" name="update_orabooks_user" class="button button-primary" value="Update User">
                    <a href="<?php echo admin_url( 'admin.php?page=orabooks-view-users' ); ?>" class="button">Back to List</a>
                </p>
            </form>
        </div>

        <script>
        function togglePassword(fieldId, btn) {
            const field = document.getElementById(fieldId);
            if (field.type === "password") {
                field.type = "text";
                btn.textContent = "🙈";
            } else {
                field.type = "password";
                btn.textContent = "👁️";
            }
        }

        function previewImage(event) {
            const output = document.getElementById('imagePreview');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.style.display = 'block';
        }
        </script>

        <style>
            .orabooks-form-container {
                display: flex;
                justify-content: space-between;
                gap: 40px;
            }
            .orabooks-form-left { flex: 2; }
            .orabooks-form-right {
                flex: 1;
                border: 1px solid #ccd0d4;
                padding: 15px;
                background: #fff;
                text-align: center;
            }
            .image-preview-box {
                margin-top: 15px;
                border: 1px solid #ccc;
                width: 200px;
                height: 200px;
                overflow: hidden;
                border-radius: 4px;
            }
            .image-preview-box img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .show-pass-btn {
                // position: absolute;
                // right: 10px;
                // top: 6px;
                background: transparent;
                border: none;
                cursor: pointer;
                font-size: 18px;
                color: #555;
            }
        </style>
        <?php
    }
}
