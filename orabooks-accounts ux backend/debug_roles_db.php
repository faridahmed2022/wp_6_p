<?php
require_once('../../../../wp-load.php');
global $wpdb;

$role_table = $wpdb->prefix . 'orabooks_db_roles';
$perm_table = $wpdb->prefix . 'orabooks_db_permissions';

echo "Checking tables...\n";

// Check Roles Table Schema
echo "Roles Table ($role_table):\n";
$cols = $wpdb->get_results("DESCRIBE $role_table");
foreach ($cols as $col) {
    echo " - " . $col->Field . " (" . $col->Type . ")\n";
}

echo "\nPermissions Table ($perm_table):\n";
$cols = $wpdb->get_results("DESCRIBE $perm_table");
foreach ($cols as $col) {
    echo " - " . $col->Field . " (" . $col->Type . ")\n";
}

echo "\nLast 5 Permissions Rows:\n";
$rows = $wpdb->get_results("SELECT * FROM $perm_table ORDER BY id DESC LIMIT 5");
foreach ($rows as $row) {
    echo "ID: " . $row->id . " | Role ID: " . $row->role_id . " | Permissions Length: " . strlen($row->permissions) . " | Permissions: " . substr($row->permissions, 0, 50) . "...\n";
}
?>
