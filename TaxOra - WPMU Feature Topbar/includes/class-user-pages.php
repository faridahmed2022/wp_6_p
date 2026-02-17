<?php
/**
 * TaxOra Feature Topbar - User Profile and Settings Pages
 * 
 * @package TaxOra Feature Topbar
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class Taxora_User_Pages {
    
    public function __construct() {
        add_action('init', [$this, 'add_rewrite_rules']);
        add_filter('query_vars', [$this, 'add_query_vars']);
        add_action('template_redirect', [$this, 'handle_page_display']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_styles']);
    }
    
    /**
     * Add rewrite rules for profile and settings pages
     */
    public function add_rewrite_rules() {
        add_rewrite_rule('^profile/?$', 'index.php?taxora_page=profile', 'top');
        add_rewrite_rule('^settings/?$', 'index.php?taxora_page=settings', 'top');
    }
    
    /**
     * Add custom query vars
     */
    public function add_query_vars($vars) {
        $vars[] = 'taxora_page';
        return $vars;
    }
    
    /**
     * Enqueue styles for profile and settings pages
     */
    public function enqueue_styles() {
        $page = get_query_var('taxora_page');
        if (in_array($page, ['profile', 'settings'])) {
            wp_enqueue_style(
                'taxora-user-pages',
                TAXORA_TOPBAR_PLUGIN_URL . 'assets/css/user-pages.css',
                [],
                TAXORA_TOPBAR_VERSION
            );
        }
    }
    
    /**
     * Handle page display based on query var
     */
    public function handle_page_display() {
        $page = get_query_var('taxora_page');
        
        if (!$page) {
            return;
        }
        
        // Require login for these pages
        if (!is_user_logged_in()) {
            auth_redirect();
            exit;
        }
        
        switch ($page) {
            case 'profile':
                $this->display_profile_page();
                break;
            case 'settings':
                $this->display_settings_page();
                break;
        }
    }
    
    /**
     * Display profile page
     */
    private function display_profile_page() {
        $current_user = wp_get_current_user();
        
        // Handle profile update
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
            check_admin_referer('taxora_update_profile');
            
            $user_id = $current_user->ID;
            $first_name = sanitize_text_field($_POST['first_name'] ?? '');
            $last_name = sanitize_text_field($_POST['last_name'] ?? '');
            $display_name = sanitize_text_field($_POST['display_name'] ?? '');
            $email = sanitize_email($_POST['email'] ?? '');
            $description = sanitize_textarea_field($_POST['description'] ?? '');
            
            // Update user meta
            update_user_meta($user_id, 'first_name', $first_name);
            update_user_meta($user_id, 'last_name', $last_name);
            update_user_meta($user_id, 'description', $description);
            
            // Update user data
            $userdata = [
                'ID' => $user_id,
                'display_name' => $display_name,
            ];
            
            // Only update email if changed
            if ($email !== $current_user->user_email) {
                if (email_exists($email) && email_exists($email) !== $user_id) {
                    $message = '<div class="taxora-message error">Email already exists!</div>';
                } else {
                    $userdata['user_email'] = $email;
                }
            }
            
            if (empty($message)) {
                wp_update_user($userdata);
                
                // Handle avatar upload
                if (!empty($_FILES['avatar']['name'])) {
                    require_once(ABSPATH . 'wp-admin/includes/file.php');
                    require_once(ABSPATH . 'wp-admin/includes/image.php');
                    require_once(ABSPATH . 'wp-admin/includes/media.php');
                    
                    $attachment_id = media_handle_upload('avatar', 0);
                    if (!is_wp_error($attachment_id)) {
                        update_user_meta($user_id, 'taxora_avatar', $attachment_id);
                    }
                }
                
                $message = '<div class="taxora-message success">Profile updated successfully!</div>';
                // Refresh user data
                $current_user = wp_get_current_user();
            }
        }
        
        // Get user data
        $first_name = get_user_meta($current_user->ID, 'first_name', true);
        $last_name = get_user_meta($current_user->ID, 'last_name', true);
        $description = get_user_meta($current_user->ID, 'description', true);
        $avatar_id = get_user_meta($current_user->ID, 'taxora_avatar', true);
        $avatar_url = $avatar_id ? wp_get_attachment_url($avatar_id) : get_avatar_url($current_user->ID);
        
        // Get user subscription info from membership plugin
        $subscription_plan = get_user_meta($current_user->ID, 'subscription_plan', true) ?: 'Free';
        $subscription_status = get_user_meta($current_user->ID, 'subscription_status', true) ?: 'active';
        
        get_header();
        ?>
        
        <div class="taxora-user-page taxora-profile-page">
            <div class="taxora-page-container">
                <div class="taxora-page-header">
                    <h1>My Profile</h1>
                    <p>Manage your personal information and preferences</p>
                </div>
                
                <?php echo $message; ?>
                
                <div class="taxora-profile-grid">
                    <!-- Profile Card -->
                    <div class="taxora-profile-card">
                        <div class="taxora-profile-avatar">
                            <img src="<?php echo esc_url($avatar_url); ?>" alt="Profile Picture" id="preview-avatar">
                            <div class="taxora-avatar-overlay">
                                <label for="avatar-upload" class="taxora-avatar-label">
                                    Change Photo
                                </label>
                            </div>
                        </div>
                        <div class="taxora-profile-info">
                            <h2><?php echo esc_html($current_user->display_name); ?></h2>
                            <p class="taxora-user-email"><?php echo esc_html($current_user->user_email); ?></p>
                            <div class="taxora-user-meta">
                                <span class="taxora-badge <?php echo esc_attr(strtolower($subscription_plan)); ?>">
                                    <?php echo esc_html($subscription_plan); ?> Plan
                                </span>
                                <span class="taxora-status <?php echo esc_attr($subscription_status); ?>">
                                    <?php echo esc_html(ucfirst($subscription_status)); ?>
                                </span>
                            </div>
                            <div class="taxora-user-stats">
                                <div class="taxora-stat">
                                    <strong>Member Since</strong>
                                    <span><?php echo date('M Y', strtotime($current_user->user_registered)); ?></span>
                                </div>
                                <div class="taxora-stat">
                                    <strong>Last Login</strong>
                                    <span><?php echo date('M d, Y', strtotime(get_user_meta($current_user->ID, 'last_login', true) ?: 'now')); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Form -->
                    <div class="taxora-profile-form">
                        <form method="post" enctype="multipart/form-data">
                            <?php wp_nonce_field('taxora_update_profile'); ?>
                            
                            <input type="file" name="avatar" id="avatar-upload" accept="image/*" style="display: none;">
                            
                            <div class="taxora-form-section">
                                <h3>Personal Information</h3>
                                
                                <div class="taxora-form-row">
                                    <div class="taxora-form-group">
                                        <label for="first_name">First Name</label>
                                        <input type="text" name="first_name" id="first_name" 
                                               value="<?php echo esc_attr($first_name); ?>" 
                                               class="taxora-input">
                                    </div>
                                    
                                    <div class="taxora-form-group">
                                        <label for="last_name">Last Name</label>
                                        <input type="text" name="last_name" id="last_name" 
                                               value="<?php echo esc_attr($last_name); ?>" 
                                               class="taxora-input">
                                    </div>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label for="display_name">Display Name</label>
                                    <input type="text" name="display_name" id="display_name" 
                                           value="<?php echo esc_attr($current_user->display_name); ?>" 
                                           class="taxora-input" required>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email" 
                                           value="<?php echo esc_attr($current_user->user_email); ?>" 
                                           class="taxora-input" required>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label for="description">Bio</label>
                                    <textarea name="description" id="description" rows="4" 
                                              class="taxora-textarea"><?php echo esc_textarea($description); ?></textarea>
                                </div>
                            </div>
                            
                            <div class="taxora-form-actions">
                                <button type="submit" name="update_profile" class="taxora-btn taxora-btn-primary">
                                    Save Changes
                                </button>
                                <a href="<?php echo esc_url(home_url()); ?>" class="taxora-btn taxora-btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const avatarUpload = document.getElementById('avatar-upload');
            const previewAvatar = document.getElementById('preview-avatar');
            
            if (avatarUpload && previewAvatar) {
                avatarUpload.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            previewAvatar.src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
        </script>
        
        <?php
        get_footer();
        exit;
    }
    
    /**
     * Display settings page
     */
    private function display_settings_page() {
        $current_user = wp_get_current_user();
        
        // Handle settings update
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
            check_admin_referer('taxora_update_settings');
            
            $user_id = $current_user->ID;
            
            // Privacy settings
            $show_email = isset($_POST['show_email']) ? '1' : '0';
            $show_profile = isset($_POST['show_profile']) ? '1' : '0';
            update_user_meta($user_id, 'taxora_show_email', $show_email);
            update_user_meta($user_id, 'taxora_show_profile', $show_profile);
            
            // Notification settings
            $email_notifications = isset($_POST['email_notifications']) ? '1' : '0';
            $newsletter = isset($_POST['newsletter']) ? '1' : '0';
            update_user_meta($user_id, 'taxora_email_notifications', $email_notifications);
            update_user_meta($user_id, 'taxora_newsletter', $newsletter);
            
            // Appearance settings
            $theme_mode = sanitize_text_field($_POST['theme_mode'] ?? 'light');
            $language = sanitize_text_field($_POST['language'] ?? 'en');
            update_user_meta($user_id, 'taxora_theme_mode', $theme_mode);
            update_user_meta($user_id, 'taxora_language', $language);
            
            // Password change
            if (!empty($_POST['new_password'])) {
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'];
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                if (wp_check_password($current_password, $current_user->user_pass, $user_id)) {
                    if ($new_password === $confirm_password) {
                        wp_set_password($new_password, $user_id);
                        $message = '<div class="taxora-message success">Settings saved and password updated successfully! Please login again.</div>';
                        wp_logout();
                        wp_redirect(wp_login_url(home_url('/settings')));
                        exit;
                    } else {
                        $message = '<div class="taxora-message error">New passwords do not match!</div>';
                    }
                } else {
                    $message = '<div class="taxora-message error">Current password is incorrect!</div>';
                }
            } else {
                $message = '<div class="taxora-message success">Settings saved successfully!</div>';
            }
        }
        
        // Get settings
        $show_email = get_user_meta($current_user->ID, 'taxora_show_email', true);
        $show_profile = get_user_meta($current_user->ID, 'taxora_show_profile', true);
        $email_notifications = get_user_meta($current_user->ID, 'taxora_email_notifications', true);
        $newsletter = get_user_meta($current_user->ID, 'taxora_newsletter', true);
        $theme_mode = get_user_meta($current_user->ID, 'taxora_theme_mode', true) ?: 'light';
        $language = get_user_meta($current_user->ID, 'taxora_language', true) ?: 'en';
        
        get_header();
        ?>
        
        <div class="taxora-user-page taxora-settings-page">
            <div class="taxora-page-container">
                <div class="taxora-page-header">
                    <h1>Account Settings</h1>
                    <p>Manage your account preferences and security</p>
                </div>
                
                <?php echo $message; ?>
                
                <div class="taxora-settings-layout">
                    <!-- Settings Navigation -->
                    <div class="taxora-settings-nav">
                        <a href="#general" class="taxora-nav-item active" data-tab="general">
                            <span class="taxora-icon">⚙️</span>
                            General
                        </a>
                        <a href="#privacy" class="taxora-nav-item" data-tab="privacy">
                            <span class="taxora-icon">🔒</span>
                            Privacy
                        </a>
                        <a href="#notifications" class="taxora-nav-item" data-tab="notifications">
                            <span class="taxora-icon">🔔</span>
                            Notifications
                        </a>
                        <a href="#security" class="taxora-nav-item" data-tab="security">
                            <span class="taxora-icon">🛡️</span>
                            Security
                        </a>
                    </div>
                    
                    <!-- Settings Content -->
                    <div class="taxora-settings-content">
                        <form method="post">
                            <?php wp_nonce_field('taxora_update_settings'); ?>
                            
                            <!-- General Settings -->
                            <div class="taxora-settings-section active" id="general">
                                <h2>General Settings</h2>
                                
                                <div class="taxora-form-group">
                                    <label for="theme_mode">Theme Mode</label>
                                    <select name="theme_mode" id="theme_mode" class="taxora-input">
                                        <option value="light" <?php selected($theme_mode, 'light'); ?>>Light</option>
                                        <option value="dark" <?php selected($theme_mode, 'dark'); ?>>Dark</option>
                                        <option value="auto" <?php selected($theme_mode, 'auto'); ?>>Auto</option>
                                    </select>
                                    <p class="taxora-help-text">Choose your preferred color scheme</p>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label for="language">Language</label>
                                    <select name="language" id="language" class="taxora-input">
                                        <option value="en" <?php selected($language, 'en'); ?>>English</option>
                                        <option value="es" <?php selected($language, 'es'); ?>>Spanish</option>
                                        <option value="fr" <?php selected($language, 'fr'); ?>>French</option>
                                        <option value="de" <?php selected($language, 'de'); ?>>German</option>
                                        <option value="bn" <?php selected($language, 'bn'); ?>>Bengali</option>
                                    </select>
                                    <p class="taxora-help-text">Select your preferred language</p>
                                </div>
                            </div>
                            
                            <!-- Privacy Settings -->
                            <div class="taxora-settings-section" id="privacy">
                                <h2>Privacy Settings</h2>
                                
                                <div class="taxora-form-group">
                                    <label class="taxora-checkbox-label">
                                        <input type="checkbox" name="show_email" value="1" <?php checked($show_email, '1'); ?>>
                                        <span>Show email address on profile</span>
                                    </label>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label class="taxora-checkbox-label">
                                        <input type="checkbox" name="show_profile" value="1" <?php checked($show_profile, '1'); ?>>
                                        <span>Make profile publicly visible</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Notification Settings -->
                            <div class="taxora-settings-section" id="notifications">
                                <h2>Notification Preferences</h2>
                                
                                <div class="taxora-form-group">
                                    <label class="taxora-checkbox-label">
                                        <input type="checkbox" name="email_notifications" value="1" <?php checked($email_notifications, '1'); ?>>
                                        <span>Email notifications</span>
                                    </label>
                                    <p class="taxora-help-text">Receive email updates about your account activity</p>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label class="taxora-checkbox-label">
                                        <input type="checkbox" name="newsletter" value="1" <?php checked($newsletter, '1'); ?>>
                                        <span>Newsletter subscription</span>
                                    </label>
                                    <p class="taxora-help-text">Receive our monthly newsletter with updates and tips</p>
                                </div>
                            </div>
                            
                            <!-- Security Settings -->
                            <div class="taxora-settings-section" id="security">
                                <h2>Security</h2>
                                
                                <div class="taxora-form-group">
                                    <label for="current_password">Current Password</label>
                                    <input type="password" name="current_password" id="current_password" 
                                           class="taxora-input" autocomplete="current-password">
                                    <p class="taxora-help-text">Required to change password</p>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label for="new_password">New Password</label>
                                    <input type="password" name="new_password" id="new_password" 
                                           class="taxora-input" autocomplete="new-password">
                                    <p class="taxora-help-text">Leave blank to keep current password</p>
                                </div>
                                
                                <div class="taxora-form-group">
                                    <label for="confirm_password">Confirm New Password</label>
                                    <input type="password" name="confirm_password" id="confirm_password" 
                                           class="taxora-input" autocomplete="new-password">
                                </div>
                                
                                <div class="taxora-security-info">
                                    <h3>Account Security</h3>
                                    <p><strong>Last Password Change:</strong> 
                                        <?php 
                                        $last_pass_change = get_user_meta($current_user->ID, 'last_password_change', true);
                                        echo $last_pass_change ? date('M d, Y', strtotime($last_pass_change)) : 'Never';
                                        ?>
                                    </p>
                                    <p><strong>Two-Factor Authentication:</strong> Not enabled</p>
                                </div>
                            </div>
                            
                            <div class="taxora-form-actions">
                                <button type="submit" name="update_settings" class="taxora-btn taxora-btn-primary">
                                    Save Settings
                                </button>
                                <a href="<?php echo esc_url(home_url()); ?>" class="taxora-btn taxora-btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.taxora-nav-item');
            const sections = document.querySelectorAll('.taxora-settings-section');
            
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    const tab = this.getAttribute('data-tab');
                    
                    // Update navigation
                    navItems.forEach(nav => nav.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Update sections
                    sections.forEach(section => section.classList.remove('active'));
                    document.getElementById(tab).classList.add('active');
                });
            });
        });
        </script>
        
        <?php
        get_footer();
        exit;
    }
}

// Initialize user pages on plugins_loaded
add_action('plugins_loaded', function() {
    new Taxora_User_Pages();
});

// Flush rewrite rules on plugin activation
function taxora_user_pages_activation() {
    $user_pages = new Taxora_User_Pages();
    $user_pages->add_rewrite_rules();
    flush_rewrite_rules();
}
register_activation_hook(dirname(dirname(__FILE__)) . '/taxora-wpmu-feature-topbar.php', 'taxora_user_pages_activation');
