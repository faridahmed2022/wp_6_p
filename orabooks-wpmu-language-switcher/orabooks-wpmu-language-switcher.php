<?php
/**
 * Plugin Name: OraBooks - WPMU Language Switcher
 * Plugin URI: https://www.enest.com.bd/plugins/wpmu-tob-febacc
 * Description: A powerful, multisite-compatible language switcher with automatic content translation.
 * Version: 1/26
 * Author: Engr. AnwarIT CASDP and Farid Ahmed
 * Author URI: https://www.anwarit.com
 * Creditse: TOB Developer Team
 * License: GPL2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wpmu tob febacc
 *
 * Minimum PHP: 8.0.30
 * Minimum WP: 6.8
 * @author 		Engr.AnwarIT- CASDP/TaxOra
 * @package		WPMU Language Switcher
 *
 * @copyright 	Copyright (c) 2026, TaxOra LLC USA
 * Orabooks Addon: true
 */

if (!defined('ABSPATH')) exit;

/**
 * Check for TaxOra Feature Topbar dependency
 */
function orabooks_language_switcher_check_dependency() {
    // Check if Topbar plugin is active
    if (defined('TAXORA_TOPBAR_VERSION') || defined('TAXORA_TOPBAR_PLUGIN_DIR')) {
        return true;
    }

    // Fallback check for active plugins list
    if (!function_exists('is_plugin_active')) {
        include_once(ABSPATH . 'wp-admin/includes/plugin.php');
    }

    $active_plugins = (array) get_option('active_plugins', array());
    if (is_multisite()) {
        $network_active = (array) get_site_option('active_sitewide_plugins', array());
        $active_plugins = array_merge($active_plugins, array_keys($network_active));
    }

    foreach ($active_plugins as $plugin_path) {
        if (stripos($plugin_path, 'taxora') !== false && stripos($plugin_path, 'topbar') !== false) {
            return true;
        }
        if (stripos($plugin_path, 'feature-topbar') !== false) {
            return true;
        }
    }

    return false;
}

function orabooks_language_switcher_dependency_notice() {
    echo '<div class="notice notice-error is-dismissible"><p>' . 
         esc_html__('OraBooks - WPMU Language Switcher requires the TaxOra - WPMU Feature Topbar plugin to be installed and activated.', 'wpmu-language-switcher') . 
         '</p></div>';
}

/**
 * Enforce dependency: Deactivate if Topbar plugin is missing
 */
function orabooks_language_switcher_enforce_dependency() {
    if (!is_admin() || !current_user_can('activate_plugins')) {
        return;
    }

    if (!orabooks_language_switcher_check_dependency()) {
        $plugin_file = plugin_basename(__FILE__);
        if (!function_exists('is_plugin_active')) {
            include_once(ABSPATH . 'wp-admin/includes/plugin.php');
        }
        
        if (is_plugin_active($plugin_file)) {
            deactivate_plugins($plugin_file);
            if (isset($_GET['activate'])) {
                unset($_GET['activate']);
            }
            orabooks_language_switcher_dependency_notice();
        }
    }
}
add_action('admin_init', 'orabooks_language_switcher_enforce_dependency');

/**
 * Plugin activation hook with dependency check
 */
function orabooks_language_switcher_activate() {
    if (!orabooks_language_switcher_check_dependency()) {
        deactivate_plugins(plugin_basename(__FILE__));
    }
}
register_activation_hook(__FILE__, 'orabooks_language_switcher_activate');

class OraBooks_Language_Switcher {
    private $languages = [
        'af' => ['name' => 'Afrikaans', 'flag' => 'za'],
        'sq' => ['name' => 'Albanian', 'flag' => 'al'],
        'am' => ['name' => 'Amharic', 'flag' => 'et'],
        'ar' => ['name' => 'Arabic', 'flag' => 'sa'],
        'hy' => ['name' => 'Armenian', 'flag' => 'am'],
        'az' => ['name' => 'Azerbaijani', 'flag' => 'az'],
        'eu' => ['name' => 'Basque', 'flag' => 'es'],
        'be' => ['name' => 'Belarusian', 'flag' => 'by'],
        'bn' => ['name' => 'Bengali', 'flag' => 'bd'],
        'bs' => ['name' => 'Bosnian', 'flag' => 'ba'],
        'bg' => ['name' => 'Bulgarian', 'flag' => 'bg'],
        'ca' => ['name' => 'Catalan', 'flag' => 'es'],
        'ceb' => ['name' => 'Cebuano', 'flag' => 'ph'],
        'ny' => ['name' => 'Chichewa', 'flag' => 'mw'],
        'zh-CN' => ['name' => 'Chinese (Simplified)', 'flag' => 'cn'],
        'zh-TW' => ['name' => 'Chinese (Traditional)', 'flag' => 'tw'],
        'co' => ['name' => 'Corsican', 'flag' => 'fr'],
        'hr' => ['name' => 'Croatian', 'flag' => 'hr'],
        'cs' => ['name' => 'Czech', 'flag' => 'cz'],
        'da' => ['name' => 'Danish', 'flag' => 'dk'],
        'nl' => ['name' => 'Dutch', 'flag' => 'nl'],
        'en' => ['name' => 'English', 'flag' => 'us'],
        'eo' => ['name' => 'Esperanto', 'flag' => 'eu'],
        'et' => ['name' => 'Estonian', 'flag' => 'ee'],
        'tl' => ['name' => 'Filipino', 'flag' => 'ph'],
        'fi' => ['name' => 'Finnish', 'flag' => 'fi'],
        'fr' => ['name' => 'French', 'flag' => 'fr'],
        'fy' => ['name' => 'Frisian', 'flag' => 'nl'],
        'gl' => ['name' => 'Galician', 'flag' => 'es'],
        'ka' => ['name' => 'Georgian', 'flag' => 'ge'],
        'de' => ['name' => 'German', 'flag' => 'de'],
        'el' => ['name' => 'Greek', 'flag' => 'gr'],
        'gu' => ['name' => 'Gujarati', 'flag' => 'in'],
        'ht' => ['name' => 'Haitian Creole', 'flag' => 'ht'],
        'ha' => ['name' => 'Hausa', 'flag' => 'ng'],
        'haw' => ['name' => 'Hawaiian', 'flag' => 'us'],
        'iw' => ['name' => 'Hebrew', 'flag' => 'il'],
        'hi' => ['name' => 'Hindi', 'flag' => 'in'],
        'hmn' => ['name' => 'Hmong', 'flag' => 'la'],
        'hu' => ['name' => 'Hungarian', 'flag' => 'hu'],
        'is' => ['name' => 'Icelandic', 'flag' => 'is'],
        'ig' => ['name' => 'Igbo', 'flag' => 'ng'],
        'id' => ['name' => 'Indonesian', 'flag' => 'id'],
        'ga' => ['name' => 'Irish', 'flag' => 'ie'],
        'it' => ['name' => 'Italian', 'flag' => 'it'],
        'ja' => ['name' => 'Japanese', 'flag' => 'jp'],
        'jw' => ['name' => 'Javanese', 'flag' => 'id'],
        'kn' => ['name' => 'Kannada', 'flag' => 'in'],
        'kk' => ['name' => 'Kazakh', 'flag' => 'kz'],
        'km' => ['name' => 'Khmer', 'flag' => 'kh'],
        'ko' => ['name' => 'Korean', 'flag' => 'kr'],
        'ku' => ['name' => 'Kurdish (Kurmanji)', 'flag' => 'tr'],
        'ky' => ['name' => 'Kyrgyz', 'flag' => 'kg'],
        'lo' => ['name' => 'Lao', 'flag' => 'la'],
        'la' => ['name' => 'Latin', 'flag' => 'it'],
        'lv' => ['name' => 'Latvian', 'flag' => 'lv'],
        'lt' => ['name' => 'Lithuanian', 'flag' => 'lt'],
        'lb' => ['name' => 'Luxembourgish', 'flag' => 'lu'],
        'mk' => ['name' => 'Macedonian', 'flag' => 'mk'],
        'mg' => ['name' => 'Malagasy', 'flag' => 'mg'],
        'ms' => ['name' => 'Malay', 'flag' => 'my'],
        'ml' => ['name' => 'Malayalam', 'flag' => 'in'],
        'mt' => ['name' => 'Maltese', 'flag' => 'mt'],
        'mi' => ['name' => 'Maori', 'flag' => 'nz'],
        'mr' => ['name' => 'Marathi', 'flag' => 'in'],
        'mn' => ['name' => 'Mongolian', 'flag' => 'mn'],
        'my' => ['name' => 'Myanmar (Burmese)', 'flag' => 'mm'],
        'ne' => ['name' => 'Nepali', 'flag' => 'np'],
        'no' => ['name' => 'Norwegian', 'flag' => 'no'],
        'ps' => ['name' => 'Pashto', 'flag' => 'af'],
        'fa' => ['name' => 'Persian', 'flag' => 'ir'],
        'pl' => ['name' => 'Polish', 'flag' => 'pl'],
        'pt' => ['name' => 'Portuguese', 'flag' => 'pt'],
        'pa' => ['name' => 'Punjabi', 'flag' => 'in'],
        'ro' => ['name' => 'Romanian', 'flag' => 'ro'],
        'ru' => ['name' => 'Russian', 'flag' => 'ru'],
        'sm' => ['name' => 'Samoan', 'flag' => 'ws'],
        'gd' => ['name' => 'Scots Gaelic', 'flag' => 'gb'],
        'sr' => ['name' => 'Serbian', 'flag' => 'rs'],
        'st' => ['name' => 'Sesotho', 'flag' => 'ls'],
        'sn' => ['name' => 'Shona', 'flag' => 'zw'],
        'sd' => ['name' => 'Sindhi', 'flag' => 'pk'],
        'si' => ['name' => 'Sinhala', 'flag' => 'lk'],
        'sk' => ['name' => 'Slovak', 'flag' => 'sk'],
        'sl' => ['name' => 'Slovenian', 'flag' => 'si'],
        'so' => ['name' => 'Somali', 'flag' => 'so'],
        'es' => ['name' => 'Spanish', 'flag' => 'es'],
        'su' => ['name' => 'Sundanese', 'flag' => 'id'],
        'sw' => ['name' => 'Swahili', 'flag' => 'tz'],
        'sv' => ['name' => 'Swedish', 'flag' => 'se'],
        'tg' => ['name' => 'Tajik', 'flag' => 'tj'],
        'ta' => ['name' => 'Tamil', 'flag' => 'in'],
        'te' => ['name' => 'Telugu', 'flag' => 'in'],
        'th' => ['name' => 'Thai', 'flag' => 'th'],
        'tr' => ['name' => 'Turkish', 'flag' => 'tr'],
        'uk' => ['name' => 'Ukrainian', 'flag' => 'ua'],
        'ur' => ['name' => 'Urdu', 'flag' => 'pk'],
        'uz' => ['name' => 'Uzbek', 'flag' => 'uz'],
        'vi' => ['name' => 'Vietnamese', 'flag' => 'vn'],
        'cy' => ['name' => 'Welsh', 'flag' => 'gb'],
        'xh' => ['name' => 'Xhosa', 'flag' => 'za'],
        'yi' => ['name' => 'Yiddish', 'flag' => 'il'],
        'yo' => ['name' => 'Yoruba', 'flag' => 'ng'],
        'zu' => ['name' => 'Zulu', 'flag' => 'za']
    ];

    public function __construct() {
        $GLOBALS['orabooks_language_switcher'] = $this;
        add_action('init', [$this, 'init']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_switcher']);
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        
        // Ensure pro/enterprise features are enabled as per user requirements
        add_filter('orabooks_ls_is_pro', '__return_true');
        add_filter('orabooks_ls_is_enterprise', '__return_true');

        // Handle URL rewriting support
        add_action('generate_rewrite_rules', [$this, 'add_rewrite_rules']);
        add_filter('query_vars', [$this, 'add_query_vars']);
    }

    public function init() {
        // Handle language selection from URL if not using proxy
        // Prioritize URL path segment for language detection
        $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $segments = explode('/', $path);
        $detected_lang_from_path = null;
        foreach ($segments as $segment) {
            if (isset($this->languages[$segment])) {
                $detected_lang_from_path = $segment;
                break;
            }
        }

        if ($detected_lang_from_path) {
            // If a language is detected in the path, set the cookie and manual flag
            setcookie('googtrans', '/en/' . sanitize_text_field($detected_lang_from_path), time() + 3600 * 24 * 30, COOKIEPATH, COOKIE_DOMAIN);
            setcookie('orabooks_ls_manual', '1', time() + 3600 * 24 * 30, COOKIEPATH, COOKIE_DOMAIN);
        } elseif (isset($_GET['glang'])) {
            // Fallback to glang parameter if no language in path
            setcookie('googtrans', '/en/' . sanitize_text_field($_GET['glang']), time() + 3600 * 24 * 30, COOKIEPATH, COOKIE_DOMAIN);
            setcookie('orabooks_ls_manual', '1', time() + 3600 * 24 * 30, COOKIEPATH, COOKIE_DOMAIN);
        } else {
            // No language detected from URL or param. Check for default language.
            $default_lang = get_option('orabooks_ls_default_language', 'en');
            // ONLY redirect if default language is not English AND user hasn't manually chosen anything yet
            if ($default_lang !== 'en' && !isset($_GET['glang']) && !isset($_COOKIE['googtrans']) && !isset($_COOKIE['orabooks_ls_manual'])) {
                if (!is_admin() && $_SERVER['REQUEST_METHOD'] === 'GET') {
                    // Redirect to default language URL for frontend
                    $url = $this->get_language_url($default_lang);
                    wp_redirect($url);
                    exit;
                } else {
                    // Just set cookie for admin or non-GET requests
                    setcookie('googtrans', '/en/' . $default_lang, time() + 3600 * 24 * 30, COOKIEPATH, COOKIE_DOMAIN);
                }
            }
        }
    }

    public function enqueue_assets() {
        wp_enqueue_style('orabooks-ls-style', plugin_dir_url(__FILE__) . 'assets/style.css', [], '1.0.1');
    }

    private function get_current_language() {
        if (isset($_GET['glang'])) return sanitize_text_field($_GET['glang']);
        
        // Check URL path for language code (e.g. /bn/ or /fr/)
        $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $segments = explode('/', $path);
        foreach ($segments as $segment) {
            if (isset($this->languages[$segment])) return $segment;
        }

        if (isset($_COOKIE['googtrans'])) {
            $parts = explode('/', $_COOKIE['googtrans']);
            $lang = end($parts);
            if ($lang === 'en') return 'en'; // Explicit English
            if (isset($this->languages[$lang])) return $lang;
        }
        
        // Return default language from settings or 'en'
        return get_option('orabooks_ls_default_language', 'en');
    }

    public function render_switcher() {
        $enabled_codes = get_option('orabooks_ls_enabled_languages', array_keys($this->languages));
        $current_lang = $this->get_current_language();
        $current_lang_data = isset($this->languages[$current_lang]) ? $this->languages[$current_lang] : $this->languages['en'];
        $position = get_option('orabooks_ls_position', 'bottom-right');
        
        // Filter available languages
        $available_languages = array_intersect_key($this->languages, array_flip($enabled_codes));
        if (empty($available_languages)) $available_languages = $this->languages;

        ?>
        <script>
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: '<?php echo implode(',', array_keys($available_languages)); ?>',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                    autoDisplay: false
                }, 'google_translate_element');
            }
            (function() {
                var gt = document.createElement('script');
                gt.type = 'text/javascript';
                gt.async = true;
                gt.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
                document.head.appendChild(gt);
            })();


            function toggleOraBooksLS(e) {
                if (e) e.stopPropagation();
                var dropdown = document.getElementById('orabooks-ls-dropdown');
                if (dropdown) dropdown.classList.toggle('show');
            }
            window.addEventListener('click', function(event) {
                if (!event.target.closest('.orabooks-ls-container')) {
                    var dropdowns = document.getElementsByClassName("orabooks-ls-dropdown");
                    for (var i = 0; i < dropdowns.length; i++) {
                        dropdowns[i].classList.remove('show');
                    }
                }
            });
            function orabooksChangeLang(code, url) {
                
                var domain = window.location.hostname.includes('.') ? ';domain=.' + window.location.hostname.split('.').slice(-2).join('.') : '';
                var expiry = ';max-age=' + (30 * 24 * 60 * 60);

                // Set manual choice flag to prevent automatic redirects back to default language
                document.cookie = 'orabooks_ls_manual=1' + expiry + '; path=/;';
                if (domain) document.cookie = 'orabooks_ls_manual=1' + expiry + '; path=/;' + domain;
                
                // For English, we need to COMPLETELY clear the Google Translate cookies to revert the UI
                if (code === 'en') {
                    document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:01 GMT; path=/;';
                    document.cookie = 'googtrans=/en/en' + expiry + '; path=/;'; // Set to /en/en as a backup
                    if (domain) {
                        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:01 GMT; path=/;' + domain;
                        document.cookie = 'googtrans=/en/en' + expiry + '; path=/;' + domain;
                    }
                } else {
                    var cookieValue = '/en/' + code;
                    document.cookie = 'googtrans=' + cookieValue + expiry + '; path=/;';
                    if (domain) document.cookie = 'googtrans=' + cookieValue + expiry + '; path=/;' + domain;
                }
                
                setTimeout(function() { window.location.href = url; }, 150);
            }

        </script>
        <!-- Floating switcher omitted as it is now integrated into TaxOra Topbar -->
        <div id="google_translate_element" style="display:none"></div>
        <?php
    }

    private function get_language_url($code) {
        $home_url = home_url('/');
        $current_path = str_replace($home_url, '', (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
        $current_path = ltrim($current_path, '/');
        
        // Remove existing language prefix if any
        foreach ($this->languages as $lang_code => $data) {
            if (strpos($current_path, $lang_code . '/') === 0) {
                $current_path = substr($current_path, strlen($lang_code) + 1);
                break;
            }
        }

        if ($code === 'en') {
            return $home_url . $current_path;
        }

        return $home_url . $code . '/' . $current_path;
    }

    public function add_admin_menu() {
        add_options_page('OraBooks Language Switcher', 'OraBooks LS', 'manage_options', 'orabooks-ls', [$this, 'settings_page']);
    }

    public function settings_page() {
        ?>
        <div class="wrap">
            <h1>OraBooks Language Switcher Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('orabooks_ls_settings');
                do_settings_sections('orabooks-ls');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function register_settings() {
        register_setting('orabooks_ls_settings', 'orabooks_ls_enabled_languages');
        register_setting('orabooks_ls_settings', 'orabooks_ls_position');
        register_setting('orabooks_ls_settings', 'orabooks_ls_default_language');
        
        add_settings_section('orabooks_ls_main', 'General Settings', null, 'orabooks-ls');
        
        add_settings_field('orabooks_ls_languages', 'Enabled Languages', function() {
            $enabled = get_option('orabooks_ls_enabled_languages', array_keys($this->languages));
            echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px;">';
            foreach ($this->languages as $code => $data) {
                echo '<label style="display:flex; align-items:center; gap:8px;">';
                echo '<input type="checkbox" name="orabooks_ls_enabled_languages[]" value="' . $code . '" ' . (in_array($code, $enabled) ? 'checked' : '') . '> ';
                echo '<img src="https://flagcdn.com/w20/' . $data['flag'] . '.png" style="width:20px; height:auto; border-radius:2px;">';
                echo $data['name'];
                echo '</label>';
            }
            echo '</div>';
            echo '<p class="description">Select languages to show in the switcher.</p>';
        }, 'orabooks-ls', 'orabooks_ls_main');

        add_settings_field('orabooks_ls_default_language', 'Default Language', function() {
            $current = get_option('orabooks_ls_default_language', 'en');
            echo '<select name="orabooks_ls_default_language">';
            foreach ($this->languages as $code => $data) {
                echo '<option value="' . $code . '" ' . selected($current, $code, false) . '>' . $data['name'] . '</option>';
            }
            echo '</select>';
            echo '<p class="description">This language will be shown by default when page load.</p>';
        }, 'orabooks-ls', 'orabooks_ls_main');

        add_settings_field('orabooks_ls_position', 'Switcher Position', function() {
            $current = get_option('orabooks_ls_position', 'bottom-right');
            $options = [
                'bottom-right' => 'Bottom Right',
                'bottom-left' => 'Bottom Left',
                'top-right' => 'Top Right',
                'top-left' => 'Top Left'
            ];
            echo '<select name="orabooks_ls_position">';
            foreach ($options as $val => $label) {
                echo '<option value="' . $val . '" ' . selected($current, $val, false) . '>' . $label . '</option>';
            }
            echo '</select>';
            echo '<p class="description">Select where the language switcher should appear on your site.</p>';
        }, 'orabooks-ls', 'orabooks_ls_main');
    }

    public function add_rewrite_rules($wp_rewrite) {
        $new_rules = [];
        foreach ($this->languages as $code => $data) {
            if ($code === 'en') continue;
            $new_rules[$code . '/?(.*)$'] = 'index.php?glang=' . $code . '&gurl=$matches[1]';
        }
        $wp_rewrite->rules = $new_rules + $wp_rewrite->rules;
    }

    public function add_query_vars($vars) {
        $vars[] = 'glang';
        $vars[] = 'gurl';
        return $vars;
    }

    public function get_languages() {
        return $this->languages;
    }
}

new OraBooks_Language_Switcher();
