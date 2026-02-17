<?php
/**
 * Plugin Name: WP Frontend Dashboard
 * Network: true
 */

defined('ABSPATH') || exit;

// Include the autoloader
require_once __DIR__ . '/autoload.php';

use WPFD\Core\Plugin;
use WPFD\Core\Activator;

register_activation_hook(__FILE__, [Activator::class, 'activate']);

Plugin::init();
