<?php
/**
 * DB Backup Page
 * File: admin/settings/db-backup.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_DB_Backup {

    public static function render() {
        ?>
        <div class="wrap orabooks-wrap">
            <h1 class="wp-heading-inline">Database Backup</h1>
            <hr>
            <div class="orabooks-box" style="max-width: 600px; margin: 40px auto; padding: 40px; text-align: center; background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-radius: 8px;">
                <i class="fa fa-database" style="font-size: 80px; color: #2271b1; margin-bottom: 20px;"></i>
                <h2 style="margin-top: 0;">Export Database</h2>
                <p style="font-size: 16px; color: #666; margin-bottom: 30px;">
                    Click the button below to generate and download a full SQL backup of your database in a ZIP archive.
                </p>
                
                <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
                    <input type="hidden" name="action" value="orabooks_download_db_backup">
                    <?php wp_nonce_field('orabooks_db_backup_nonce'); ?>
                    <button type="submit" class="button button-primary button-hero">
                        <i class="fa fa-download"></i> Download SQL Backup
                    </button>
                </form>
            </div>
        </div>
        <?php
    }

    public static function handle_download() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized access');
        }
        check_admin_referer('orabooks_db_backup_nonce');

        global $wpdb;
        $db_name = DB_NAME;
        $date = date('Y-m-d_H-i-s');
        $filename_sql = $db_name . '_backup_' . $date . '.sql';
        $filename_zip = $db_name . '_backup_' . $date . '.zip';

        // Create temp SQL file
        $tmp_dir = get_temp_dir();
        $tmp_sql_path = $tmp_dir . $filename_sql;
        $handle = fopen($tmp_sql_path, 'w+');

        if (!$handle) {
            wp_die('Cannot open temporary file for writing.');
        }

        // Header
        fwrite($handle, "-- OraBooks Database Backup\n");
        fwrite($handle, "-- Database: $db_name\n");
        fwrite($handle, "-- Date: " . date('Y-m-d H:i:s') . "\n\n");
        fwrite($handle, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
        fwrite($handle, "SET time_zone = \"+00:00\";\n\n");

        // Get Tables
        $tables = $wpdb->get_col("SHOW TABLES");

        foreach ($tables as $table) {
            // Drop Table
            fwrite($handle, "-- --------------------------------------------------------\n\n");
            fwrite($handle, "--\n-- Table structure for table `$table`\n--\n\n");
            fwrite($handle, "DROP TABLE IF EXISTS `$table`;\n");
            
            // Create Table
            $create_table = $wpdb->get_row("SHOW CREATE TABLE `$table`", ARRAY_N);
            fwrite($handle, $create_table[1] . ";\n\n");

            // Data
            fwrite($handle, "--\n-- Dumping data for table `$table`\n--\n\n");
            
            $limit = 1000;
            $count = $wpdb->get_var("SELECT COUNT(*) FROM `$table`");
            
            if ($count > 0) {
                for ($offset = 0; $offset < $count; $offset += $limit) {
                    $rows = $wpdb->get_results("SELECT * FROM `$table` LIMIT $limit OFFSET $offset", ARRAY_N);
                    
                    if ($rows) {
                        fwrite($handle, "INSERT INTO `$table` VALUES ");
                        $values_arr = [];
                        foreach ($rows as $row) {
                            $values_line = [];
                            foreach ($row as $value) {
                                if (!isset($value)) {
                                    $values_line[] = "NULL";
                                } else {
                                    $values_line[] = "'" . esc_sql($value) . "'";
                                }
                            }
                            $values_arr[] = "(" . implode(',', $values_line) . ")";
                        }
                        fwrite($handle, implode(",\n", $values_arr) . ";\n");
                    }
                }
            }
            fwrite($handle, "\n");
        }

        fclose($handle);

        // Download Choice
        if (class_exists('ZipArchive')) {
            // ZIP Creation
            $tmp_zip_path = $tmp_dir . 'backup_' . uniqid() . '.zip';
            $zip = new ZipArchive();

            if ($zip->open($tmp_zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
                // Fallback if ZIP creation fails
                self::download_file($tmp_sql_path, $filename_sql, 'application/sql');
            } else {
                $zip->addFile($tmp_sql_path, $filename_sql);
                $zip->close();
                @unlink($tmp_sql_path); // Remove SQL after zipping
                self::download_file($tmp_zip_path, $filename_zip, 'application/zip');
            }
        } else {
            // Fallback: Download SQL directly
            self::download_file($tmp_sql_path, $filename_sql, 'application/sql');
        }
    }

    private static function download_file($path, $filename, $content_type) {
        if (file_exists($path)) {
            // Clean buffer to avoid whitespace issues
            while (ob_get_level()) {
                ob_end_clean();
            }

            header('Content-Description: File Transfer');
            header('Content-Type: ' . $content_type);
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . filesize($path));
            header('Pragma: no-cache');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            
            readfile($path);
            
            // Cleanup
            @unlink($path);
            exit;
        } else {
            wp_die("Error: Backup file not generated.");
        }
    }
}
