<?php
namespace WPFD\Core;

use WPFD\REST\AuthController;
use WPFD\REST\PostController;
use WPFD\REST\PageController;
use WPFD\REST\MenuController;
use WPFD\REST\SettingsController;
use WPFD\REST\ThemeController;
use WPFD\REST\MediaController;
use WPFD\REST\UserController;
use WPFD\REST\CommentController;
use WPFD\REST\PluginController;
use WPFD\REST\SiteHealthController;
use WPFD\REST\AdminMenuController;
use WPFD\REST\DashboardController;
use WPFD\REST\TaxonomyController;
use WPFD\REST\ToolsController;

class Plugin {
    public static function init() {
        // Temporarily allow on main site for testing
        /*
        if (is_multisite() && is_main_site()) {
            return;
        }
        */

        add_action('rest_api_init', function () {
            (new AuthController)->register();
            (new PostController)->register();
            (new PageController)->register();
            (new MenuController)->register();
            (new SettingsController)->register();
            (new ThemeController)->register();
            (new MediaController)->register();
            (new UserController)->register();
            (new CommentController)->register();
            (new PluginController)->register();
            (new SiteHealthController)->register();
            (new AdminMenuController)->register();
            (new DashboardController)->register();
            (new TaxonomyController)->register();
            (new ToolsController)->register();
        });

        (new Assets)->register();
        (new Router)->register();
        (new Auth)->register();
        (new MenuHandler)->register();
        (new AdminRedirect)->register();
    }
}
