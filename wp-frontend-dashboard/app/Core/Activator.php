<?php
namespace WPFD\Core;

class Activator {
    public static function activate() {
        // Enqueue Router rules and flush
        (new Router)->register();
        flush_rewrite_rules();
    }
}
