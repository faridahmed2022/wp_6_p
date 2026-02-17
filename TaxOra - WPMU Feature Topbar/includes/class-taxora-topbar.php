<?php
/**
 * TaxOra Feature Topbar Class
 * Clean and simple feature navigation topbar with language toggle
 *
 * @author TaxOra Development Team
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class Taxora_Feature_Topbar {
    
    private $user_features = [];
    private $current_feature = null;
    
    public function __construct() {
        $this->user_features = [];
        $this->current_feature = null;
        
        // Hook into WordPress
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_footer', [$this, 'render_topbar'], 5);
        add_action('wp_ajax_get_topbar_data', [$this, 'ajax_get_topbar_data']);
        add_action('wp_ajax_nopriv_get_topbar_data', [$this, 'ajax_get_topbar_data']);
    }
    
    /**
     * Get translated text
     */
    private function translate($key) {
        $translations = [
            'home' => 'Home',
            'dashboard' => 'Dashboard',
            'profile' => 'Profile',
            'settings' => 'Settings',
            'logout' => 'Logout'
        ];
        
        return $translations[$key] ?? $key;
    }
    
    /**
     * Enqueue CSS and JS for topbar
     */
    public function enqueue_scripts() {
        // Always enqueue on frontend to ensure topbar shows
        if (is_admin()) {
            return;
        }
        
        // Check settings
        $enabled = get_option('taxora_topbar_enabled', '1');
        if ($enabled !== '1') {
            return;
        }
        
        // Don't load on specific pages
        $excluded_patterns = ['/wp-admin/', '/wp-login.php', '/wp-signup.php'];
        foreach ($excluded_patterns as $pattern) {
            if (strpos($_SERVER['REQUEST_URI'], $pattern) !== false) {
                return;
            }
        }
        
        // Enqueue styles with highest priority
        wp_enqueue_style(
            'taxora-topbar-style', 
            TAXORA_TOPBAR_PLUGIN_URL . 'assets/css/topbar.css', 
            [], 
            TAXORA_TOPBAR_VERSION . '.' . time(), // Cache busting
            'all'
        );
        
        // Force style loading with inline CSS as backup
        $inline_css = "
        body #taxora-feature-topbar.taxora-topbar {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 999999 !important;
        }
        body.has-taxora-topbar {
            padding-top: 56px !important;
        }";
        
        wp_add_inline_style('taxora-topbar-style', $inline_css);
        
        // Enqueue scripts in footer
        wp_enqueue_script(
            'taxora-topbar-script', 
            TAXORA_TOPBAR_PLUGIN_URL . 'assets/js/topbar.js', 
            ['jquery'], 
            TAXORA_TOPBAR_VERSION . '.' . time(), // Cache busting
            true
        );
        
        
        wp_localize_script('taxora-topbar-script', 'TopbarAjax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('topbar_nonce'),
            'home_url' => home_url(),
            'current_feature' => $this->get_current_feature(),
            'show_features' => get_option('taxora_topbar_show_features', '1'),
            'show_quick_actions' => get_option('taxora_topbar_show_quick_actions', '1'),
            'show_calendar' => get_option('taxora_topbar_show_calendar', '1'),
            'show_language_switcher' => get_option('taxora_topbar_show_language_switcher', '1')
        ]);

        // Enqueue calendar assets for topbar calendar (if present)
        $show_calendar = get_option('taxora_topbar_show_calendar', '1');
        if ($show_calendar === '1') {
            wp_enqueue_style(
                'taxora-topbar-calendar',
                TAXORA_TOPBAR_PLUGIN_URL . 'calendar/assets/css/topbar-calendar.css',
                [],
                TAXORA_TOPBAR_VERSION
            );

            wp_enqueue_script(
                'taxora-topbar-calendar',
                TAXORA_TOPBAR_PLUGIN_URL . 'calendar/assets/js/topbar-calendar.js',
                ['jquery'],
                TAXORA_TOPBAR_VERSION,
                true
            );

            wp_localize_script('taxora-topbar-calendar', 'TaxoraCalendarData', [
                'locale' => get_locale(),
            ]);
        }
    }
    
    /**
     * Check if topbar should be shown
     */
    private function should_show_topbar() {
        if (is_admin()) {
            return false;
        }
        
        if (in_array($GLOBALS['pagenow'], ['wp-login.php', 'wp-signup.php'])) {
            return false;
        }
        
        // Check if current page is a feature page first
        if ($this->is_feature_page()) {
            return true;
        }
        
        // For logged-in users, also check if they have assigned features
        if (is_user_logged_in()) {
            $user_id = get_current_user_id();
            $this->user_features = $this->get_user_features($user_id);
            $has_features = !empty($this->user_features);
            
            // If user has features, show topbar
            if ($has_features) {
                return true;
            }
        }
        
        // Additional check: If accounting plugin is active, show topbar on frontend
        if (is_plugin_active('orabooks-wpmu-frontend-basic-accounting/orabooks-wpmu-febacc.php') ||
            is_plugin_active('OraBooks - WPMU febacc.php')) {
            // Show on frontend pages if accounting plugin is active
            if (!is_admin() && !in_array($GLOBALS['pagenow'], ['wp-login.php', 'wp-signup.php'])) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Get user's available features
     */
    private function get_user_features($user_id) {
        if (!function_exists('orabooks_get_level_features')) {
            return [];
        }
        
        $level_id = get_user_meta($user_id, 'orabooks_level', true);
        if (!$level_id) {
            return [];
        }
        
        $features = orabooks_get_level_features($level_id);
        $user_features = [];
        
        foreach ($features as $feature) {
            $user_features[$feature->feature_key] = [
                'name' => $feature->feature_name,
                'icon' => $feature->feature_icon ?? '📄',
                'url' => $this->get_feature_url($feature->feature_key),
                'description' => $feature->feature_description ?? ''
            ];
        }
        
        return $user_features;
    }
    
    /**
     * Get URL for a feature
     */
    private function get_feature_url($feature_key) {
        if (!function_exists('orabooks_get_available_features')) {
            return '#';
        }
        
        $available_features = orabooks_get_available_features();
        
        if (isset($available_features[$feature_key])) {
            $feature = $available_features[$feature_key];
            
            if (isset($feature['subdomain_path'])) {
                if (is_multisite()) {
                    $current_blog = get_current_blog_id();
                    $subdomain = get_blog_details($current_blog)->domain;
                    return 'https://' . $subdomain . $feature['subdomain_path'];
                } else {
                    return home_url($feature['subdomain_path']);
                }
            }
            
            $pages = get_pages(['meta_key' => '_orabooks_feature_page', 'meta_value' => $feature_key]);
            if (!empty($pages)) {
                return get_permalink($pages[0]->ID);
            }
        }
        
        return '#';
    }
    
    /**
     * Check if current page is a feature page
     */
    private function is_feature_page() {
        $current_url = $_SERVER['REQUEST_URI'] ?? '';
        
        // Check for accounting pages specifically (multiple detection methods)
        $is_accounting_page = false;
        
        // Method 1: Check URL for /accounting
        if (strpos($current_url, '/accounting') !== false || 
            strpos($current_url, 'accounting') !== false) {
            $is_accounting_page = true;
        }
        
        // Method 2: Check if current page has accounting shortcode
        if (is_page()) {
            global $post;
            if ($post && isset($post->post_content)) {
                if (has_shortcode($post->post_content, 'orabooks_accounting') || 
                    strpos($post->post_content, 'orabooks_accounting') !== false) {
                    $is_accounting_page = true;
                }
            }
            
            // Method 3: Check page slug
            if ($post && isset($post->post_name) && $post->post_name === 'accounting') {
                $is_accounting_page = true;
            }
        }
        
        // Method 4: Check page title (fallback)
        if (is_page()) {
            global $post;
            if ($post && isset($post->post_title) && 
                (stripos($post->post_title, 'accounting') !== false || 
                 stripos($post->post_title, 'Accounting') !== false)) {
                $is_accounting_page = true;
            }
        }
        
        if ($is_accounting_page) {
            $this->current_feature = 'accounting';
            return true;
        }
        
        // Check for inventory pages
        if (strpos($current_url, '/inventory') !== false || 
            strpos($current_url, 'inventory') !== false) {
            $this->current_feature = 'inventory';
            return true;
        }
        
        // Check registered feature paths
        if (function_exists('orabooks_get_available_features')) {
            $available_features = orabooks_get_available_features();
            
            foreach ($available_features as $feature_key => $feature) {
                if (isset($feature['subdomain_path'])) {
                    if (strpos($current_url, $feature['subdomain_path']) !== false) {
                        $this->current_feature = $feature_key;
                        return true;
                    }
                }
            }
        }
        
        // Final fallback: Check if accounting plugin is active and we might be on an accounting page
        if (is_plugin_active('orabooks-wpmu-frontend-basic-accounting/orabooks-wpmu-febacc.php') ||
            is_plugin_active('OraBooks - WPMU febacc.php')) {
            // If accounting plugin is active and no other feature detected, assume accounting
            if (!$this->current_feature && !is_admin() && !in_array($GLOBALS['pagenow'], ['wp-login.php', 'wp-signup.php'])) {
                $this->current_feature = 'accounting';
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Get current feature
     */
    private function get_current_feature() {
        if ($this->current_feature === null) {
            $this->is_feature_page();
        }
        return $this->current_feature;
    }
    
    
    /**
     * Render clean topbar HTML
     */
    public function render_topbar() {
        if (!$this->should_show_topbar()) {
            return;
        }
        
        $current_feature = $this->get_current_feature();
        $home_url = home_url();
        $user_features = $this->user_features;
        $all_features = function_exists('orabooks_get_available_features') ? orabooks_get_available_features() : [];
        
        // Get settings
        $show_features = get_option('taxora_topbar_show_features', '1');
        $show_quick_actions = get_option('taxora_topbar_show_quick_actions', '1');
        $show_calendar = get_option('taxora_topbar_show_calendar', '1');
        $show_language_switcher = get_option('taxora_topbar_show_language_switcher', '1');
        
        ?>
        <div id="taxora-feature-topbar" class="taxora-topbar">
            <div class="taxora-topbar-container">
                <!-- Logo and Home -->
                <div class="taxora-topbar-left">
                    <button id="taxora-mobile-menu-toggle" class="taxora-mobile-menu-toggle" aria-label="Toggle Menu">
                        <span class="taxora-icon">☰</span>
                    </button>
                    <a href="<?php echo esc_url($home_url); ?>" class="taxora-topbar-home">
                        <span class="taxora-icon">🏠</span>
                        <span class="taxora-label"><?php echo esc_html($this->translate('home')); ?></span>
                    </a>
                </div>
                
                <!-- Current Feature -->
                <?php if ($current_feature && isset($all_features[$current_feature])): ?>
                    <div class="taxora-topbar-center">
                        <div class="taxora-current-feature">
                            <span class="taxora-feature-icon"><?php echo esc_html($all_features[$current_feature]['icon'] ?? '📄'); ?></span>
                            <span><?php echo esc_html($all_features[$current_feature]['name'] ?? 'Feature'); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Features and Quick Actions -->
                <div class="taxora-topbar-right">
                    <!-- Calendar (shows left of language toggle) -->
                    <?php if ($show_calendar === '1'): ?>
                    <div class="taxora-calendar-wrapper notranslate">
                        <button id="taxora-calendar-toggle" class="taxora-calendar-toggle notranslate" aria-expanded="false" aria-controls="taxora-calendar-popup">
                            <span id="taxora-calendar-date" class="taxora-calendar-date notranslate">&nbsp;</span>
                        </button>
                        <div id="taxora-calendar-popup" class="taxora-calendar-popup notranslate" role="dialog" aria-hidden="true">
                            <div class="taxora-calendar-header">
                                <button id="taxora-cal-prev" class="cal-nav" aria-label="Previous month">&lt;</button>
                                <div id="taxora-cal-month" class="cal-month">Month Year</div>
                                <button id="taxora-cal-next" class="cal-nav" aria-label="Next month">&gt;</button>
                            </div>
                            <table id="taxora-cal-table" class="cal-table" role="grid" aria-label="Calendar"></table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($show_language_switcher === '1' && class_exists('OraBooks_Language_Switcher')): 
                        global $orabooks_language_switcher;
                        // Determine current language
                        $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
                        $segments = explode('/', $path);
                        $current_lang = 'en';
                        
                        // Use a reflection or direct access if available, but for now we follow the plugin logic
                        if (isset($_COOKIE['googtrans'])) {
                            $parts = explode('/', $_COOKIE['googtrans']);
                            $current_lang = end($parts);
                        }
                        foreach ($segments as $segment) {
                            if (strlen($segment) === 2) { $current_lang = $segment; break; }
                        }

                        // Get languages from OraBooks LS settings
                        $ls_instance = $GLOBALS['orabooks_language_switcher'] ?? null;
                        $langs = ($ls_instance && method_exists($ls_instance, 'get_languages')) ? $ls_instance->get_languages() : [
                            'en' => ['name' => 'English', 'flag' => 'us'],
                            'bn' => ['name' => 'Bengali', 'flag' => 'bd'],
                            'es' => ['name' => 'Spanish', 'flag' => 'es'],
                            'fr' => ['name' => 'French', 'flag' => 'fr'],
                            'de' => ['name' => 'German', 'flag' => 'de'],
                            'ja' => ['name' => 'Japanese', 'flag' => 'jp'],
                            'zh-CN' => ['name' => 'Chinese (Simplified)', 'flag' => 'cn'],
                            'ar' => ['name' => 'Arabic', 'flag' => 'sa'],
                            'ru' => ['name' => 'Russian', 'flag' => 'ru']
                        ];
                        
                        $enabled_codes = get_option('orabooks_ls_enabled_languages', array_keys($langs));
                        $current_lang_data = isset($langs[$current_lang]) ? $langs[$current_lang] : ['name' => strtoupper($current_lang), 'flag' => 'us'];
                        ?>
                        <div class="taxora-language-switcher-wrapper">
                            <div id="taxora-ls-selected" class="taxora-ls-selected notranslate">
                                <img src="https://flagcdn.com/w20/<?php echo $current_lang_data['flag']; ?>.png" alt="<?php echo $current_lang_data['name']; ?>">
                                <span class="notranslate"><?php echo strtoupper($current_lang); ?></span>
                                <span class="taxora-arrow">▼</span>
                            </div>
                            <div id="taxora-ls-dropdown" class="taxora-ls-dropdown">
                                <?php foreach ($enabled_codes as $code): 
                                    if (!isset($langs[$code])) continue;
                                    $data = $langs[$code];
                                ?>
                                    <a href="javascript:void(0)" onclick="orabooksChangeLang('<?php echo $code; ?>', '<?php echo $this->get_feature_lang_url($code); ?>')" class="taxora-ls-item notranslate <?php echo $code === $current_lang ? 'active' : ''; ?>">
                                        <img src="https://flagcdn.com/w20/<?php echo $data['flag']; ?>.png" alt="<?php echo $data['name']; ?>">
                                        <span class="notranslate"><?php echo $data['name']; ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if ($show_features === '1'): ?>
                    <!-- Features Dropdown -->
                    <div class="taxora-features-dropdown">
                        <button class="taxora-features-toggle" id="taxora-features-toggle">
                            <span class="taxora-icon">📋</span>
                            <span class="taxora-label">Features</span>
                            <span class="taxora-arrow">▼</span>
                        </button>
                        
                        <div class="taxora-features-menu" id="taxora-features-menu">
                            <div class="taxora-features-header">
                                <h3>Quick Access</h3>
                                <button class="taxora-close-menu" id="taxora-close-menu">×</button>
                            </div>
                            
                            <div class="taxora-features-list">
                                <?php if (is_user_logged_in() && !empty($user_features)): ?>
                                    <?php foreach ($user_features as $feature_key => $feature): ?>
                                        <a href="<?php echo esc_url($feature['url']); ?>" 
                                           class="taxora-feature-item <?php echo $feature_key === $current_feature ? 'current' : ''; ?>"
                                           data-feature="<?php echo esc_attr($feature_key); ?>">
                                            <span class="taxora-feature-icon"><?php echo esc_html($feature['icon']); ?></span>
                                            <div class="taxora-feature-info">
                                                <span class="taxora-feature-name"><?php echo esc_html($feature['name']); ?></span>
                                                <span class="taxora-feature-desc"><?php echo esc_html($feature['description']); ?></span>
                                            </div>
                                            <?php if ($feature_key === $current_feature): ?>
                                                <span class="taxora-current-indicator">✓</span>
                                            <?php endif; ?>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <?php foreach ($all_features as $feature_key => $feature): ?>
                                        <div class="taxora-feature-item taxora-locked-feature">
                                            <span class="taxora-feature-icon"><?php echo esc_html($feature['icon'] ?? '📄'); ?></span>
                                            <div class="taxora-feature-info">
                                                <span class="taxora-feature-name"><?php echo esc_html($feature['name']); ?></span>
                                                <span class="taxora-feature-desc"><?php echo esc_html($feature['description'] ?? ''); ?></span>
                                            </div>
                                            <span class="taxora-lock-icon">🔒</span>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <?php if (!is_user_logged_in()): ?>
                                        <div class="taxora-features-cta">
                                            <a href="<?php echo esc_url(wp_login_url()); ?>" class="taxora-login-btn">
                                                Login to Access
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            
                            <div class="taxora-features-footer">
                                <a href="<?php echo esc_url($home_url); ?>/pricing" class="taxora-upgrade-link">
                                    Upgrade Plan →
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($show_quick_actions === '1'): ?>
                    <!-- Quick Access -->
                    <div class="taxora-quick-actions">
                        <button class="taxora-quick-toggle" id="taxora-quick-toggle" title="Quick Access">
                            <span class="taxora-icon">👤</span>
                        </button>
                        
                        <div class="taxora-quick-menu" id="taxora-quick-menu">
                            <a href="<?php echo esc_url($home_url); ?>/dashboard" class="taxora-quick-item">
                                <span class="taxora-icon">📊</span>
                                <?php echo esc_html($this->translate('dashboard')); ?>
                            </a>
                            <a href="<?php echo esc_url($home_url); ?>/profile" class="taxora-quick-item">
                                <span class="taxora-icon">👤</span>
                                <?php echo esc_html($this->translate('profile')); ?>
                            </a>
                            <a href="<?php echo esc_url($home_url); ?>/settings" class="taxora-quick-item">
                                <span class="taxora-icon">⚙️</span>
                                <?php echo esc_html($this->translate('settings')); ?>
                            </a>
                            <?php if (is_user_logged_in()): ?>
                                <a href="<?php echo esc_url(wp_logout_url($home_url)); ?>" class="taxora-quick-item taxora-logout">
                                    <span class="taxora-icon">🚪</span>
                                    <?php echo esc_html($this->translate('logout')); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php
    }
    
    /**
     * AJAX handler for getting topbar data
     */
    public function ajax_get_topbar_data() {
        check_ajax_referer('topbar_nonce', 'nonce');
        
        if (!is_user_logged_in()) {
            wp_send_json_error('User not logged in');
        }
        
        $user_id = get_current_user_id();
        $features = $this->get_user_features($user_id);
        
        wp_send_json_success([
            'features' => $features,
            'current_feature' => $this->get_current_feature(),
            'home_url' => home_url()
        ]);
    }
    
    /**
     * Get language URL based on OraBooks Logic
     */
    private function get_feature_lang_url($code) {
        $home_url = home_url('/');
        $current_path = str_replace($home_url, '', (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        $current_path = ltrim($current_path, '/');
        
        // Simplified core languages list for prefix removal
        $prefixes = ['af','sq','am','ar','hy','az','eu','be','bn','bs','bg','ca','ceb','ny','zh-CN','zh-TW','co','hr','cs','da',
                    'nl','en','eo','et','tl','fi','fr','fy','gl','ka','de','el','gu','ht','ha','haw','iw','hi','hmn','hu',
                    'is','ig','id','ga','it','ja','jw','kn','kk','km','ko','ku','ky','lo','la','lv','lt','lb','mk','mg',
                    'ms','ml','mt','mi','mr','mn','my','ne','no','ps','fa','pl','pt','pa','ro','ru','sm','gd','sr','st',
                    'sn','sd','si','sk','sl','so','es','su','sw','sv','tg','ta','te','th','tr','uk','ur','uz','vi','cy',
                    'xh','yi','yo','zu'];

        foreach ($prefixes as $prefix) {
            if (strpos($current_path, $prefix . '/') === 0) {
                $current_path = substr($current_path, strlen($prefix) + 1);
                break;
            } elseif ($current_path === $prefix) {
                $current_path = '';
                break;
            }
        }

        if ($code === 'en') {
            return $home_url . $current_path;
        }

        return $home_url . $code . '/' . $current_path;
    }

}
