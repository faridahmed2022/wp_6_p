<?php
namespace WPFD\Core;

class Assets {
    public function register() {
        add_action('wp_enqueue_scripts', function () {
            $route = get_query_var('wpfd_route');
            if (!$route) return;

            // Isolate our routes from theme conflicts
            // We dequeue everything EXCEPT essential core and our plugin assets
            $clean_slate = function() {
                global $wp_scripts, $wp_styles;
                
                // Essential handles to keep
                $keep_scripts = ['wpfd-app', 'jquery', 'jquery-core', 'jquery-migrate'];
                $keep_styles = [];
                
                // Dynamically identify our plugin's style handles (wpfd-style-*)
                foreach ($wp_styles->registered as $handle => $style) {
                    if (str_starts_with($handle, 'wpfd-style-')) {
                        $keep_styles[] = $handle;
                    }
                }

                // De-enqueue non-essential scripts
                foreach ($wp_scripts->queue as $handle) {
                    if (!in_array($handle, $keep_scripts)) {
                        wp_dequeue_script($handle);
                    }
                }

                // De-enqueue non-essential styles (This is the key to preventing "Broken Badly" CSS)
                foreach ($wp_styles->queue as $handle) {
                    if (!in_array($handle, $keep_styles)) {
                        wp_dequeue_style($handle);
                    }
                }
            };

            // Hook late to ensure theme assets are already enqueued and then removed
            add_action('wp_print_scripts', $clean_slate, 1);
            add_action('wp_print_styles', $clean_slate, 1);

            $base_dir = dirname(dirname(dirname(__FILE__))); // wp-frontend-dashboard root
            $manifest_path = $base_dir . '/build/.vite/manifest.json';
            $build_url = plugin_dir_url($base_dir . '/index.php') . 'build/';

            if (!file_exists($manifest_path)) return;

            $manifest = json_decode(file_get_contents($manifest_path), true);
            $entry = isset($manifest['src/main.tsx']) ? $manifest['src/main.tsx'] : null;
            if (!$entry) return;

            $v = filemtime($manifest_path);

            // Enqueue JS
            if (isset($entry['file'])) {
                wp_enqueue_script(
                    'wpfd-app',
                    $build_url . $entry['file'],
                    [],
                    $v,
                    true
                );
            }

            // Enqueue CSS
            if (isset($entry['css'])) {
                foreach ($entry['css'] as $css_file) {
                    wp_enqueue_style(
                        'wpfd-style-' . md5($css_file),
                        $build_url . $css_file,
                        [],
                        $v
                    );
                }
            }

            wp_localize_script('wpfd-app', 'WPFD', [
                'api' => esc_url_raw(rest_url()),
                'nonce' => wp_create_nonce('wp_rest'),
                'base' => rtrim(parse_url(home_url(), PHP_URL_PATH), '/') . '/',
            ]);
        });
    }
}
