<?php
/**
 * Plugin Name: TaxOra Topbar Calendar
 * Description: Displays current date & time in a topbar and shows a calendar popup when clicking the date.
 * Version: 1.0.0
 * Author: TaxOra Development Team
 * Text Domain: taxora-topbar-calendar
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TAXORA_CALENDAR_DIR', plugin_dir_path(__FILE__));
define('TAXORA_CALENDAR_URL', plugin_dir_url(__FILE__));

function taxora_calendar_enqueue_assets() {
    if (is_admin()) {
        return;
    }

    wp_enqueue_style('taxora-topbar-calendar', TAXORA_CALENDAR_URL . 'assets/css/topbar-calendar.css', array(), '1.0.0');
    wp_enqueue_script('taxora-topbar-calendar', TAXORA_CALENDAR_URL . 'assets/js/topbar-calendar.js', array('jquery'), '1.0.0', true);
    wp_localize_script('taxora-topbar-calendar', 'TaxoraCalendarData', array(
        'locale' => get_locale(),
    ));
}
add_action('wp_enqueue_scripts', 'taxora_calendar_enqueue_assets');

function taxora_calendar_render() {
    if (!apply_filters('taxora_topbar_calendar_enabled', true)) {
        return;
    }

    ?><div id="taxora-topbar-calendar" class="taxora-topbar-calendar">
        <button id="taxora-calendar-toggle" class="taxora-calendar-toggle" aria-expanded="false" aria-controls="taxora-calendar-popup">
            <span id="taxora-calendar-date" class="taxora-calendar-date">&nbsp;</span>
            <span id="taxora-calendar-time" class="taxora-calendar-time">&nbsp;</span>
        </button>
        <div id="taxora-calendar-popup" class="taxora-calendar-popup" role="dialog" aria-hidden="true">
            <div class="taxora-calendar-header">
                <button id="taxora-cal-prev" class="cal-nav" aria-label="Previous month">&lt;</button>
                <div id="taxora-cal-month" class="cal-month">Month Year</div>
                <button id="taxora-cal-next" class="cal-nav" aria-label="Next month">&gt;</button>
            </div>
            <table id="taxora-cal-table" class="cal-table" role="grid" aria-label="Calendar"></table>
        </div>
    </div><?php
}
add_action('wp_footer', 'taxora_calendar_render');
