<?php
/**
 * Variants List Page
 * File: variants-list.php
 * Table: wp_orabooks_db_variants
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Variants_List {

    public static function render() {
        global $wpdb;
        $table = $wpdb->prefix . 'orabooks_db_variants';
        
        // ✅ Auto-create table if it doesn't exist
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table'");
        if ($table_exists != $table) {
            $charset_collate = $wpdb->get_charset_collate();
            $sql = "CREATE TABLE {$table} (
                `id` int(5) NOT NULL AUTO_INCREMENT,
                `store_id` int(11) DEFAULT NULL,
                `variant_code` varchar(50) DEFAULT NULL,
                `variant_name` varchar(100) DEFAULT NULL,
                `description` mediumtext DEFAULT NULL,
                `status` int(1) DEFAULT 1,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB {$charset_collate};";
            require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
            dbDelta($sql);
        }
        
        $variants = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
        $nonce = wp_create_nonce('variant_action_nonce');
        
        // Debug info (can remove after testing)
        // echo '<div class="notice notice-info"><p><strong>Debug:</strong> Table = ' . esc_html($table) . ' | Prefix = ' . esc_html($wpdb->prefix) . ' | Records = ' . count($variants) . '</p></div>';
        ?>

        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

        <style>
            .switch {
                position: relative;
                display: inline-block;
                width: 50px;
                height: 24px;
            }
            .switch input { display: none; }
            .slider {
                position: absolute;
                cursor: pointer;
                top: 0; left: 0;
                right: 0; bottom: 0;
                background-color: #ccc;
                transition: .4s;
                border-radius: 24px;
            }
            .slider:before {
                position: absolute;
                content: "";
                height: 18px; width: 18px;
                left: 3px; bottom: 3px;
                background-color: white;
                transition: .4s;
                border-radius: 50%;
            }
            input:checked + .slider {
                background-color: #4CAF50;
            }
            input:checked + .slider:before {
                transform: translateX(26px);
            }
            .variants-table-wrapper {
                overflow-x: auto;
                width: 100%;
                margin-top: 20px;
            }
            #variants-table { width: 100%; }
            #variants-table th, #variants-table td { white-space: nowrap; }
            
            .my-ob-btn-primary { background: #0073aa !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
            .my-ob-btn-primary:hover { background: #006799 !important; }
            .my-ob-btn-danger { background: #dc3232 !important; color: #fff !important; padding: 3px 5px; margin: 1px; }
            .my-ob-btn-danger:hover { background: #b22b2b !important; }
            .my-button.my-button-small {
                padding: 3px 6px !important;
                margin: 0 3px !important;
                border-radius: 4px !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
            }
            .dashicons { font-size: 18px !important; line-height: 1.4 !important; vertical-align: middle !important; }
            
            /* DataTables custom styling */
            .dt-buttons { margin-bottom: 15px; }
            .dt-buttons .btn { margin-right: 5px; }
            div.dataTables_wrapper div.dataTables_filter { text-align: right; }
            div.dataTables_wrapper div.dataTables_length { text-align: left; }
            
            /* Modal z-index fix */
            .modal { z-index: 100050 !important; }
            .modal-backdrop { z-index: 100040 !important; }
            .modal-content { z-index: 100051 !important; }
            .modal-dialog { z-index: 100052 !important; }
            
            /* Ensure inputs are clickable */
            .modal input, .modal textarea, .modal select {
                pointer-events: auto !important;
                z-index: 100053 !important;
                position: relative;
            }
        </style>

        <div class="wrap">
            <h1 class="wp-heading-inline">Variants List</h1>
            <button class="page-title-action button-primary" data-bs-toggle="modal" data-bs-target="#addVariantModal">+ Create Variant</button>
            <hr>

            <div class="variants-table-wrapper">
                <table id="variants-table" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Variant Code</th>
                            <th>Variant Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th style="width: 140px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="variant-table-body">
                        <?php if (!empty($variants)) : ?>
                            <?php foreach ($variants as $v) : ?>
                                <tr data-id="<?php echo esc_attr($v->id); ?>">
                                    <td><?php echo esc_html($v->variant_code); ?></td>
                                    <td><strong><?php echo esc_html($v->variant_name); ?></strong></td>
                                    <td><?php echo esc_html($v->description); ?></td>
                                    <td>
                                        <label class="switch">
                                            <input type="checkbox" class="toggle-status" data-id="<?php echo esc_attr($v->id); ?>" <?php checked($v->status, 1); ?>>
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <button class="my-button my-button-small my-ob-btn-primary edit-variant" data-id="<?php echo esc_attr($v->id); ?>"><span class="dashicons dashicons-edit"></span></button>
                                        <button class="my-button my-button-small my-ob-btn-danger delete-variant" data-id="<?php echo esc_attr($v->id); ?>"><span class="dashicons dashicons-trash"></span></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADD VARIANT MODAL -->
        <div class="modal fade" id="addVariantModal" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="true">
          <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Create New Variant</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                  <div class="mb-3">
                    <label class="form-label">Variant Code</label>
                    <input type="text" name="variant_code" id="variant_code" class="form-control" readonly>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Variant Name <span class="text-danger">*</span></label>
                    <input type="text" name="variant_name" id="variant_name" class="form-control">
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                  </div>

                </div>
                <div class="modal-footer">
                  <button type="button" id="save-btn" class="button button-primary" onclick="saveVariant()">Save Variant</button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
          </div>
        </div>

        <!-- EDIT VARIANT MODAL -->
        <div class="modal fade" id="editVariantModal" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <form id="edit-variant-form">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Variant</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" id="edit_id">

                  <div class="mb-3">
                    <label class="form-label">Variant Code</label>
                    <input type="text" name="variant_code" id="edit_variant_code" class="form-control" readonly>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Variant Name <span class="text-danger">*</span></label>
                    <input type="text" name="variant_name" id="edit_variant_name" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                  </div>
				
                </div>
                <div class="modal-footer">
                  <button type="submit" id="update-btn" class="button button-primary">Update Variant</button>
                  <button type="button" class="button button-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

        <script>
        jQuery(document).ready(function($){

            // ✅ Initialize DataTable with buttons
            $('#variants-table').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    'copy', 'excel', 'pdf', 'print', 'csv', 'colvis'
                ],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                order: [[0, 'desc']],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });

            // ✅ Auto Generate Variant Code
            $('#addVariantModal').on('show.bs.modal', function(){
                $.post(ajaxurl, { action:'generate_variant_code', security:'<?php echo $nonce; ?>' }, function(res){
                    if(res.success){
                        $('#variant_code').val(res.data.code);
                    } else {
                        $('#variant_code').val('VAR-ERROR');
                    }
                }, 'json');
            });

            // ✅ Fix for Bootstrap modal input focus issue
            $('#addVariantModal').on('shown.bs.modal', function () {
                $(this).find('input, textarea, select').removeAttr('tabindex');
                $('#variant_name').focus();
            });
            
            $('#editVariantModal').on('shown.bs.modal', function () {
                $(this).find('input, textarea, select').removeAttr('tabindex');
                $('#edit_variant_name').focus();
            });
            
            // Prevent WordPress from stealing focus
            $(document).on('focusin', '.modal', function(e) {
                e.stopPropagation();
            });

        });
        
        // ✅ Save Variant Function (called by onclick)
        function saveVariant() {
            var $ = jQuery;
            
            // Validate required fields
            var variantName = $('#variant_name').val();
            if (!variantName || variantName.trim() === '') {
                alert('Please enter a Variant Name');
                $('#variant_name').focus();
                return false;
            }
            
            var variantCode = $('#variant_code').val() || '';
            var description = $('#description').val() || '';
            
            var postData = {
                action: 'add_variant',
                security: '<?php echo $nonce; ?>',
                variant_code: variantCode,
                variant_name: variantName.trim(),
                description: description
            };
            
            console.log('Sending data:', postData);
            
            $('#save-btn').prop('disabled', true).text('Saving...');
            
            jQuery.ajax({
                url: ajaxurl,
                type: 'POST',
                data: postData,
                dataType: 'json',
                success: function(response) {
                    console.log('Response:', response);
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else {
                        alert('❌ ' + (response.data || 'Insert failed'));
                        $('#save-btn').prop('disabled', false).text('Save Variant');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error, xhr.responseText);
                    alert('AJAX error: ' + error);
                    $('#save-btn').prop('disabled', false).text('Save Variant');
                }
            });
            
            return false;
        }

        // ✅ Other event handlers in separate document ready
        jQuery(document).ready(function($){
            // ✅ Edit Modal Load
            $(document).on('click', '.edit-variant', function(){
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'get_variant', id:id, security:'<?php echo $nonce; ?>'}, function(res){
                    if(res.success){
                        let v = res.data;
                        $('#edit_id').val(v.id);
                        $('#edit_variant_code').val(v.variant_code);
                        $('#edit_variant_name').val(v.variant_name);
                        $('#edit_description').val(v.description);
                        $('#editVariantModal').modal('show');
                    } else alert(res.data);
                },'json');
            });

            // ✅ Update Variant
            $('#edit-variant-form').on('submit', function(e){
                e.preventDefault();
                let data = $(this).serialize() + '&action=update_variant&security=<?php echo $nonce; ?>';
                $('#update-btn').prop('disabled', true).text('Updating...');
                $.post(ajaxurl, data, function(response){
                    if(response.success){
                        alert('✅ ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + response.data);
                },'json');
            });

            // ✅ Delete Variant
            $(document).on('click', '.delete-variant', function(){
                if(!confirm('Are you sure to delete this variant?')) return;
                let id = $(this).data('id');
                $.post(ajaxurl, {action:'delete_variant', id:id, security:'<?php echo $nonce; ?>'}, function(response){
                    if(response.success){
                        alert('🗑 ' + response.data.message);
                        location.reload();
                    } else alert('❌ ' + response.data);
                },'json');
            });

            // ✅ Toggle Status
            $(document).on('change', '.toggle-status', function() {
                let id = $(this).data('id');
                let status = $(this).is(':checked') ? 1 : 0;

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'toggle_variant_status',
                        id: id,
                        status: status,
                        security: '<?php echo $nonce; ?>'
                    },
                    success: function(response) {
                        if (!response.success) {
                            alert('❌ Failed to update status.');
                        }
                    },
                    error: function() {
                        alert('⚠️ AJAX error while updating status.');
                    }
                });
            });
        });
        </script>

        <?php
    }
}

/* ===============================
   AJAX HANDLERS
=============================== */
add_action('wp_ajax_generate_variant_code', function(){
    check_ajax_referer('variant_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_variants';

    $last = $wpdb->get_var("SELECT variant_code FROM $table ORDER BY id DESC LIMIT 1");
    $next_num = 1;
    if ($last && preg_match('/VAR-(\d+)/', $last, $m)) {
        $next_num = intval($m[1]) + 1;
    }
    $code = 'VAR-' . str_pad($next_num, 5, '0', STR_PAD_LEFT);
    wp_send_json_success(['code'=>$code]);
});

add_action('wp_ajax_add_variant', function(){
    // Verify nonce
    if (!isset($_POST['security']) || !wp_verify_nonce($_POST['security'], 'variant_action_nonce')) {
        wp_send_json_error('Security check failed - nonce invalid');
        return;
    }
    
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_variants';
    
    // Get POST data
    $variant_code = isset($_POST['variant_code']) ? sanitize_text_field($_POST['variant_code']) : '';
    $variant_name = isset($_POST['variant_name']) ? sanitize_text_field($_POST['variant_name']) : '';
    $description = isset($_POST['description']) ? sanitize_textarea_field($_POST['description']) : '';
    
    // Validate required field
    if (empty($variant_name)) {
        wp_send_json_error('Variant name is required');
        return;
    }
    
    // Generate variant code if empty
    if (empty($variant_code)) {
        $last = $wpdb->get_var("SELECT variant_code FROM $table ORDER BY id DESC LIMIT 1");
        $next_num = 1;
        if ($last && preg_match('/VAR-(\d+)/', $last, $m)) {
            $next_num = intval($m[1]) + 1;
        }
        $variant_code = 'VAR-' . str_pad($next_num, 5, '0', STR_PAD_LEFT);
    }

    // Insert data
    $result = $wpdb->insert(
        $table, 
        array(
            'store_id' => 1,
            'variant_code' => $variant_code,
            'variant_name' => $variant_name,
            'description' => $description,
            'status' => 1,
        ),
        array('%d', '%s', '%s', '%s', '%d')
    );
    
    if ($result === false) {
        wp_send_json_error('Database insert failed: ' . $wpdb->last_error . ' | Table: ' . $table);
    } else {
        wp_send_json_success(array(
            'message' => 'Variant added successfully',
            'id' => $wpdb->insert_id,
            'code' => $variant_code
        ));
    }
});

add_action('wp_ajax_get_variant', function(){
    check_ajax_referer('variant_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_variants';
    $id = intval($_POST['id']);
    $variant = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $id));
    if ($variant) wp_send_json_success($variant);
    else wp_send_json_error('Variant not found');
});

add_action('wp_ajax_update_variant', function(){
    check_ajax_referer('variant_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_variants';
    $id = intval($_POST['id']);
    $data = [
        'variant_name' => sanitize_text_field($_POST['variant_name']),
        'description' => sanitize_textarea_field($_POST['description']),
    ];
    $up = $wpdb->update($table, $data, ['id'=>$id]);
    $up !== false ? wp_send_json_success(['message'=>'Variant updated successfully']) :
                    wp_send_json_error('Update failed');
});

add_action('wp_ajax_delete_variant', function(){
    check_ajax_referer('variant_action_nonce', 'security');
    global $wpdb; 
    $table = $wpdb->prefix.'orabooks_db_variants';
    $id = intval($_POST['id']);
    $del = $wpdb->delete($table, ['id'=>$id]);
    $del ? wp_send_json_success(['message'=>'Variant deleted successfully']) :
           wp_send_json_error('Delete failed');
});

add_action('wp_ajax_toggle_variant_status', function() {
    check_ajax_referer('variant_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_variants';

    $id = intval($_POST['id']);
    $status = intval($_POST['status']);

    $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
    $updated !== false ? wp_send_json_success() : wp_send_json_error();
});
