<?php
namespace WPFD\Core;

class Router {
    public function register() {
        add_action('init', function () {
            // Dashboard catch-all
            add_rewrite_rule('dashboard(/.*)?$', 'index.php?wpfd_route=dashboard', 'top');
            add_rewrite_rule('login/?$', 'index.php?wpfd_route=login', 'top');
            add_rewrite_rule('register/?$', 'index.php?wpfd_route=register', 'top');
            add_rewrite_rule('logout/?$', 'index.php?wpfd_route=logout', 'top');
        });

        add_filter('query_vars', function ($vars) {
            $vars[] = 'wpfd_route';
            return $vars;
        });

        // Robust detection for virtual routes (handles both subdomain and subdirectory)
        add_filter('request', function ($query_vars) {
            // Priority 1: WordPress query vars (if rewrite rules are active)
            if (isset($query_vars['pagename'])) {
                $pagename = $query_vars['pagename'];
                if (in_array($pagename, ['login', 'register', 'dashboard', 'logout'])) {
                    $query_vars['wpfd_route'] = $pagename;
                    return $query_vars;
                } elseif (str_starts_with($pagename, 'dashboard/')) {
                    $query_vars['wpfd_route'] = 'dashboard';
                    return $query_vars;
                }
            }
            
            // Priority 2: Direct URI detection (fallback if rewrite rules are bypassed or not flushed)
            $home_path = parse_url(home_url(), PHP_URL_PATH) ?: '';
            $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '';
            
            // Get path relative to the site's home path
            $relative_path = $request_uri;
            if ($home_path && $home_path !== '/' && str_starts_with($request_uri, $home_path)) {
                $relative_path = substr($request_uri, strlen($home_path));
            }
            $relative_path = trim($relative_path, '/');

            if ($relative_path === 'login') $query_vars['wpfd_route'] = 'login';
            elseif ($relative_path === 'register') $query_vars['wpfd_route'] = 'register';
            elseif ($relative_path === 'logout') $query_vars['wpfd_route'] = 'logout';
            elseif ($relative_path === 'dashboard' || str_starts_with($relative_path, 'dashboard/')) {
                $query_vars['wpfd_route'] = 'dashboard';
            }

            return $query_vars;
        });

        add_action('template_redirect', function () {
            $route = get_query_var('wpfd_route');
            if (!$route) return;

            // Prevent direct access to dashboard if not logged in, not a member, or not an administrator
            if ($route === 'dashboard') {
                if (!is_user_logged_in()) {
                    wp_redirect(home_url('/login'));
                    exit;
                }
                
                // Multisite: Check membership, admin role, or Super Admin status
                if (is_multisite()) {
                    // Check if user is Super Admin or has admin permissions for THIS blog
                    if (!is_super_admin() && !current_user_can('manage_options')) {
                        wp_logout();
                        wp_redirect(home_url('/login?error=admin_required'));
                        exit;
                    }
                    
                    // Check blog membership
                    if (!is_user_member_of_blog(get_current_user_id(), get_current_blog_id())) {
                        wp_logout();
                        wp_redirect(home_url('/login?error=access_denied'));
                        exit;
                    }
                } else {
                    // Single site: Check if user is administrator
                    if (!current_user_can('manage_options')) {
                        wp_logout();
                        wp_redirect(home_url('/login?error=admin_required'));
                        exit;
                    }
                }
            }

            // Handle Logout
            if ($route === 'logout') {
                wp_logout();
                // Ensure cookies are cleared network-wide if needed
                if (is_multisite()) {
                    setcookie(LOGGED_IN_COOKIE, ' ', time() - YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN);
                    setcookie(LOGGED_IN_COOKIE, ' ', time() - YEAR_IN_SECONDS, SITECOOKIEPATH, COOKIE_DOMAIN);
                }
                wp_redirect(home_url('/login'));
                exit;
            }

            // Stop WordPress from redirecting to wp-login.php
            remove_action('template_redirect', 'wp_redirect_admin_locations', 1000);

            // Load the React app shell
            header('Cache-Control: no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
            status_header(200);
            ?>
            <!DOCTYPE html>
            <html <?php language_attributes(); ?>>
            <head>
                <meta charset="<?php bloginfo('charset'); ?>">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <?php wp_head(); ?>
            </head>
            <body class="bg-slate-900 border-0 m-0 p-0 overflow-x-hidden">
                <div id="wpfd-root"></div>
                <?php wp_footer(); ?>
            </body>
            </html>
            <?php
            exit;
        }, 1);

        // Disable canonical redirect for our routes
        add_filter('redirect_canonical', function ($redirect_url, $requested_url) {
            if (get_query_var('wpfd_route')) {
                return false;
            }
            return $redirect_url;
        }, 10, 2);
    }
}
