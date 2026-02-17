<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Settings_Page {

    public static function render() {
        if (!current_user_can('manage_options')) wp_die('Unauthorized');

        if (isset($_POST['save_orabooks_settings'])) {
            check_admin_referer('save_orabooks_settings');

            $settings = [
                'company_name' => sanitize_text_field($_POST['company_name']),
                'currency' => sanitize_text_field($_POST['currency']),
                'theme_color' => sanitize_hex_color($_POST['theme_color']),
            ];

            update_option('orabooks_settings', $settings);
            echo '<div class="updated"><p>Settings saved!</p></div>';
        }

        $settings = get_option('orabooks_settings', [
            'company_name' => '',
            'currency' => '$',
            'theme_color' => '#2b8cff'
        ]);
        ?>

        <div class="wrap orabooks-wrap">
            <h1>OraBooks Settings</h1>

            <form method="post" action="">
                <?php wp_nonce_field('save_orabooks_settings'); ?>
                <table class="form-table">
                    <tr>
                        <th><label for="company_name">Company Name</label></th>
                        <td><input type="text" name="company_name" value="<?php echo esc_attr($settings['company_name']); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="currency">Currency Symbol</label></th>
                        <td><input type="text" name="currency" value="<?php echo esc_attr($settings['currency']); ?>" class="regular-text" style="width:60px;"></td>
                    </tr>
                    <tr>
                        <th><label for="theme_color">Theme Color</label></th>
                        <td><input type="color" name="theme_color" value="<?php echo esc_attr($settings['theme_color']); ?>"></td>
                    </tr>
                </table>
                <p><input type="submit" name="save_orabooks_settings" class="button button-primary" value="Save Settings"></p>
            </form>
        </div>
        <?php
    }
}
