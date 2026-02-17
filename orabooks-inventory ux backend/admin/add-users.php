<?php
if (!defined('ABSPATH')) exit;

class OraBooks_add_users {

    public static function render() {
        global $wpdb;
        if (!current_user_can('manage_options')) wp_die('Unauthorized access.');

        $table_name = $wpdb->prefix . 'orabooks_db_users'; // your custom table
        $warehouses_table = $wpdb->prefix . 'orabooks_db_warehouse';
        $warehouses = $wpdb->get_results("SELECT * FROM $warehouses_table WHERE status=1 ORDER BY warehouse_name ASC");
        $errors = [];
        $success = '';

        // Handle Form Submission
        if (isset($_POST['save_orabooks_settings'])) {
            check_admin_referer('save_orabooks_settings');

            $username         = sanitize_user($_POST['username']);
            $first_name       = sanitize_text_field($_POST['first_name']);
            $last_name        = sanitize_text_field($_POST['last_name']);
            $mobile           = sanitize_text_field($_POST['mobile']);
            $email            = sanitize_email($_POST['email']);
            $role             = sanitize_text_field($_POST['role']);
            $password         = $_POST['password']; // don’t sanitize yet (for regex)
            $confirm_password = $_POST['confirm_password'];
            $warehouse        = sanitize_text_field($_POST['default_warehouse']);

            // Validate fields
            if (empty($username)) $errors[] = 'Username is required.';
            if (empty($email) || !is_email($email)) $errors[] = 'Please enter a valid email.';
            if (empty($mobile) || !preg_match('/^[0-9]{10,15}$/', $mobile)) $errors[] = 'Please enter a valid mobile number (10–15 digits).';
            
            $password         = isset($_POST['password']) ? $_POST['password'] : '';
            $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

            $password_pattern = '/^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]).{8,}$/';

            if (empty($password)) {
                $errors[] = 'Password field is required.';
            } elseif (!preg_match($password_pattern, $password)) {
                $errors[] = 'Password must be at least 8 characters long and at least one uppercase letter, one lowercase letter, one number, and one special symbol (@$!%*?&).';
            } elseif ($password !== $confirm_password) {
                $errors[] = 'Passwords do not match.';
            } else {
                // Use WordPress built-in hash function
                $hashed_password = wp_hash_password($password);
            }

            // Check if username/email already exists in custom table
            $existing_user = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table_name WHERE username = %s OR email = %s", $username, $email));
            if ($existing_user) {
                $errors[] = 'Username or email already exists.';
            }

            // Proceed if no errors
            if (empty($errors)) {

                // Hash password securely using WordPress native function
                //$hashed_password = wp_hash_password($password);

                // Handle image upload (optional)
                $profile_url = '';
                if (!empty($_FILES['profile_picture']['name'])) {
                    require_once ABSPATH . 'wp-admin/includes/file.php';
                    $uploaded = wp_handle_upload($_FILES['profile_picture'], ['test_form' => false]);

                    if (!isset($uploaded['error']) && isset($uploaded['url'])) {
                        $profile_url = esc_url($uploaded['url']);
                    } else {
                        $errors[] = 'Image upload failed: ' . esc_html($uploaded['error']);
                    }
                }

                // Insert into your custom table
                if (empty($errors)) {
                    $inserted = $wpdb->insert(
                        $table_name,
                        [
                            'username'             => $username,
                            'first_name'           => $first_name,
                            'last_name'            => $last_name,
                            'mobile'               => $mobile,
                            'email'                => $email,
                            'role_id'              => $role,
                            'password'             => $hashed_password,
                            'default_warehouse_id' => $warehouse,
                            'profile_picture'      => $profile_url,
                            'created_date'         => date('Y-m-d'),
                            'created_time'         => current_time('mysql'),
                            'status'               => 1,
                        ],
                        [
                            '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s'
                        ]
                    );

                    if ($inserted) {
                        $success = 'User added successfully!';
                    } else {
                        $errors[] = 'Database insert failed.';
                    }
                }
            }
        }
        ?>
        <div class="wrap orabooks-wrap">
            <h1>Add New User</h1>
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
                <?php wp_nonce_field('save_orabooks_settings'); ?>
                
                <div class="orabooks-form-container">
                    <!-- LEFT SIDE -->
                    <div class="orabooks-form-left">
                        <table class="form-table">
                            <tr>
                                <th><label for="username">Username</label><span class="text-danger">*</span></th>
                                <td><input type="text" name="username" id="username" class="regular-text" required></td>
                            </tr>
                            <tr>
                                <th><label for="first_name">First Name</label></th>
                                <td><input type="text" name="first_name" id="first_name" class="regular-text"></td>
                            </tr>
                            <tr>
                                <th><label for="last_name">Last Name</label></th>
                                <td><input type="text" name="last_name" id="last_name" class="regular-text"></td>
                            </tr>
                            <tr>
                                <th><label for="mobile">Mobile</label><span class="text-danger">*</span></th>
                                <td><input type="text" name="mobile" id="mobile" class="regular-text" required></td>
                            </tr>
                            <tr>
                                <th><label for="email">Email</label><span class="text-danger">*</span></th>
                                <td><input type="email" name="email" id="email" class="regular-text" required></td>
                            </tr>
                            <tr>
                                <th><label for="role">Role</label></th>
                                <td>
                                    <select name="role" id="role" class="regular-text">
                                        <option value="subscriber">Subscriber</option>
                                        <option value="editor">Editor</option>
                                        <option value="administrator">Administrator</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="password">Password</label><span class="text-danger">*</span></th>
                                <td>
                                    <input type="password" name="password" id="password" class="regular-text" required>
                                    <button type="button" class="show-pass-btn" onclick="togglePassword('password', this)">
                                        👁️
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="confirm_password">Confirm Password</label><span class="text-danger">*</span></th>
                                <td><input type="password" name="confirm_password" id="confirm_password" class="regular-text" required></td>
                            </tr>
                            <tr>
                                <th><label for="default_warehouse">Default Warehouse</label></th>
                                <td>
                                    <!-- <input type="text" name="default_warehouse" id="default_warehouse" class="regular-text"> -->
                                    <select name="default_warehouse" id="default_warehouse" class="regular-text">
                                        <option value="">Select Warehouse</option>
                                        <?php foreach ($warehouses as $warehouse) { ?>
                                            <option value="<?php echo esc_attr($warehouse->id); ?>"><?php echo esc_html($warehouse->warehouse_name); ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="orabooks-form-right">
                        <h3>Profile Picture</h3>
                        <input type="file" name="profile_picture" id="profile_picture" accept="image/*" onchange="previewImage(event)">
                        <p class="description">Max Size: 500KB | 500x500px</p>
                        <div class="image-preview-box">
                            <img id="imagePreview" src="" alt="Preview">
                        </div>
                    </div>
                </div>
                <hr />
                <p style="clear: both; text-align: center; margin: 0;">
                    <input type="submit" name="save_orabooks_settings" class="button button-primary" value="Save New User">
                    <a href="<?php echo admin_url( 'admin.php?page=orabooks-view-users' ); ?>" class="button">Back to List</a>
                </p>
            </form>
        </div>

        <script>
        function previewImage(event) {
            const output = document.getElementById('imagePreview');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.style.display = 'block';
        }
        </script>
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
        </script>
        <style>
            .text-danger { color: #d63638; }
            .error ul { margin: 0; padding-left: 20px; }
            .orabooks-form-container {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 40px;
            }
            .orabooks-form-left {
                flex: 2;
            }
            .orabooks-form-right {
                flex: 1;
                border: 1px solid #ccd0d4;
                padding: 15px;
                border-radius: 6px;
                background: #fff;
                text-align: center;
            }
            .image-preview-box {
                margin-top: 15px;
                border: 1px solid #ccc;
                width: 200px;
                height: 200px;
                display: inline-block;
                overflow: hidden;
                background: #f9f9f9;
                border-radius: 4px;
            }
            .image-preview-box img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: none;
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
            .show-pass-btn:hover {
                color: #000;
            }
        </style>
        <?php
    }
}