<?php
/**
 * OraBooks Language Switcher - Simplified Translation Proxy
 * Version: 2.1.0
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Disable XDebug if it's interfering
if (function_exists('xdebug_disable')) xdebug_disable();

ob_start(); // Start buffer early to prevent any premature output

$debug_mode = true;
$log_file = __DIR__ . '/debug_log.txt';

function ls_log($message) {
    global $debug_mode, $log_file;
    if ($debug_mode) {
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
    }
}

ls_log("Request received: GLANG=" . ($_GET['glang'] ?? 'none') . " GURL=" . ($_GET['gurl'] ?? 'none'));

// 1. Locate WordPress root
$wp_load_path = '';
$plugin_dir = dirname(__DIR__); 
$wp_root = dirname($plugin_dir, 2); // plugins is 2 levels deep from root

$search_paths = [
    $wp_root . '/wp-load.php',
    dirname(__DIR__, 4) . '/wp-load.php',
    $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php',
    $_SERVER['DOCUMENT_ROOT'] . '/wp_6_9/wp-load.php',
];

foreach ($search_paths as $path) {
    $path = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $path);
    if (file_exists($path)) {
        $wp_load_path = $path;
        ls_log("WordPress found at: $path");
        break;
    }
}

if (!$wp_load_path) {
    ls_log("FATAL: Could not locate wp-load.php");
    die("Translation Configuration Error. Please contact support. Paths tried: " . implode(', ', $search_paths));
}

// 2. Setup environment for WordPress
$glang = $_GET['glang'] ?? 'en';
$gurl = $_GET['gurl'] ?? '';

// Fix REQUEST_URI so WordPress knows what page to load, including query string
$query_string = $_SERVER['QUERY_STRING'] ?? '';
parse_str($query_string, $params);
unset($params['glang'], $params['gurl']);
$new_query = http_build_query($params);

// Crucial for sub-directory installs: The URI must match what WP expects relative to root
$base_path = '/wp_6_9/'; 
$_SERVER['REQUEST_URI'] = $base_path . ltrim($gurl, '/') . ($new_query ? '?' . $new_query : '');

// Mimic a standard index.php load
$_SERVER['SCRIPT_NAME'] = $base_path . 'index.php';
$_SERVER['PHP_SELF'] = $base_path . 'index.php';
$_SERVER['SCRIPT_FILENAME'] = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, dirname($wp_load_path) . '/index.php');

ls_log("Adjusted REQUEST_URI to: " . $_SERVER['REQUEST_URI']);
ls_log("Mimicking SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME']);

// 3. Load WordPress via wp-blog-header.php for full theme/routing support
define('WP_USE_THEMES', true);

// Force Google Translate cookie in PHP
if ($glang === 'en') {
    setcookie('googtrans', '', time() - 3600, '/');
    unset($_COOKIE['googtrans']);
} else {
    setcookie('googtrans', '/en/' . $glang, 0, '/');
    $_COOKIE['googtrans'] = '/en/' . $glang; 
}

try {
    $wp_header_path = str_replace('wp-load.php', 'wp-blog-header.php', $wp_load_path);
    if (file_exists($wp_header_path)) {
        ls_log("Loading WordPress via: $wp_header_path");
        require_once($wp_header_path);
    } else {
        ls_log("FALLBACK: loading via wp-load.php");
        require_once($wp_load_path);
    }
} catch (Throwable $e) {
    ls_log("FATAL ERROR: " . $e->getMessage());
    echo "<h1>Fatal Error</h1><p>" . htmlspecialchars($e->getMessage()) . "</p>";
}
// Check for redirects
foreach (headers_list() as $header) {
    if (stripos($header, 'Location:') === 0) {
        ls_log("Redirect detected: $header");
        ob_end_flush();
        ls_log("Proxy execution finished (Redirect)");
        exit;
    }
}

// Now handle the buffer and injection
$output = ob_get_clean();

// Check content type
$is_html = true;
foreach (headers_list() as $header) {
    if (stripos($header, 'Content-Type:') === 0 && stripos($header, 'text/html') === false) {
        $is_html = false;
        break;
    }
}

if (empty($output)) {
    ls_log("WARNING: Final output is empty.");
    // If it's empty, maybe WP did an exit without output (common in some AJAX/API calls or redirects)
    echo "<h1>Empty Output</h1><p>The page at " . htmlspecialchars($_SERVER['REQUEST_URI']) . " produced no content. This usually means a redirect occurred or a login is required.</p>";
} elseif (!$is_html) {
    ls_log("Non-HTML output detected. Skipping injection.");
    echo $output;
} else {
    $js = "
    <style>
        .goog-te-banner-frame, .goog-te-balloon-frame, .skiptranslate, #goog-gt-tt, .goog-te-gadget { display: none !important; }
        body { top: 0 !important; }
    </style>
    <div id='google_translate_element' style='display:none' class='notranslate'></div>
    <script type='text/javascript'>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({pageLanguage:'en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false}, 'google_translate_element');
        }
    </script>
    <script type='text/javascript' src='https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit'></script>
    <script>
        (function() {
            document.cookie = 'googtrans=/en/$glang; path=/';
            var checkInterval = setInterval(function() {
                var bar = document.querySelector('.goog-te-banner-frame');
                if (bar) bar.style.display = 'none';
                if (document.body) document.body.style.top = '0';
            }, 100);
            setTimeout(function() { clearInterval(checkInterval); }, 5000);
        })();
    </script>";
    
    if (strpos($output, '</body>') !== false) {
        $last_pos = strrpos($output, '</body>');
        $output = substr_replace($output, $js . '</body>', $last_pos, strlen('</body>'));
    } else {
        $output .= $js;
    }
    echo $output;
}

ls_log("Proxy execution finished");
