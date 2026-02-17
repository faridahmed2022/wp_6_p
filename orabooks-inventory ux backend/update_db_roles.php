<?php
// Load WordPress environment
require_once('../../../../wp-load.php');

global $wpdb;
$table_name = $wpdb->prefix . 'orabooks_db_permissions';

// Check if table exists
if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
    echo "Table $table_name does not exist.\n";
    exit;
}

// Alter table to change permissions column to TEXT
$result = $wpdb->query("ALTER TABLE $table_name MODIFY permissions TEXT DEFAULT NULL");

if ($result !== false) {
    echo "Successfully updated 'permissions' column to TEXT in $table_name.\n";
} else {
    echo "Failed to update table or column already TEXT.\n";
    echo "Error: " . $wpdb->last_error . "\n";
}
?>
