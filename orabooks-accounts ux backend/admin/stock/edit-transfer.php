<?php
/**
 * Edit Stock Transfer Page
 * File: admin/stock/edit-transfer.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Transfer {

    public static function render() {
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        
        global $wpdb;
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if(!$id) {
             echo '<div class="notice notice-error"><p>Transfer not found.</p></div>';
             return;
        }
        
        // Fetch Transfer
        $transfer = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_stocktransfer WHERE id = %d LIMIT 1", $id));
        if(!$transfer) {
             echo '<div class="notice notice-error"><p>Transfer not found.</p></div>';
             return;
        }
        
        // Fetch Items
        $items = $wpdb->get_results($wpdb->prepare("
            SELECT ti.*, i.item_name, i.item_code 
            FROM {$wpdb->prefix}orabooks_db_stocktransferitems ti
            LEFT JOIN {$wpdb->prefix}orabooks_db_items i ON ti.item_id = i.id
            WHERE ti.stocktransfer_id = %d
        ", $id), ARRAY_A);
        
        // Fetch warehouses
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY id ASC");
        
        $nonce = wp_create_nonce('search_items_transfer');
        $save_nonce = wp_create_nonce('update_transfer_action');
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Edit Stock Transfer</h1>
            <a href="?page=orabooks-transfer-list" class="page-title-action">← Back to List</a>
            <hr>
            
            <div class="orabooks-box" style="max-width: 900px; margin: 20px auto; border: 1px solid #ccc; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 25px;">
                <form id="edit-transfer-form" method="post">
                    <input type="hidden" name="action" value="update_transfer">
                    <input type="hidden" name="security" value="<?php echo $save_nonce; ?>">
                    <input type="hidden" name="transfer_id" value="<?php echo $id; ?>">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Transfer Date <span class="text-danger">*</span></strong></label>
                                <input type="date" name="transfer_date" id="transfer_date" class="form-control" value="<?php echo esc_attr($transfer->transfer_date); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>From Warehouse <span class="text-danger">*</span></strong></label>
                                <select name="warehouse_from" id="warehouse_from" class="form-control" required disabled>
                                    <option value="">Select Origin Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?php echo $warehouse->id; ?>" <?php selected($transfer->warehouse_from, $warehouse->id); ?>>
                                            <?php echo esc_html($warehouse->warehouse_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="hidden" name="warehouse_from" value="<?php echo $transfer->warehouse_from; ?>">
                                <small class="text-muted">Origin cannot be changed to prevent data inconsistency.</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>To Warehouse <span class="text-danger">*</span></strong></label>
                                <select name="warehouse_to" id="warehouse_to" class="form-control" required >
                                    <option value="">Select Destination Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?php echo $warehouse->id; ?>" <?php selected($transfer->warehouse_to, $warehouse->id); ?>>
                                            <?php echo esc_html($warehouse->warehouse_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <!-- <input type="hidden" name="warehouse_to" value="<?php echo $transfer->warehouse_to; ?>">
                                <small class="text-muted">Destination cannot be changed.</small> -->
                            </div>
                        </div>
                    </div>
                    
                    <!-- Item Search -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Search Item</strong></label>
                                <div class="input-group">
                                    <input type="text" id="item-autocomplete" class="form-control" placeholder="🔍 Search item by name / barcode / code and press Enter">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Items Table -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <h3>Transfer Items</h3>
                            <table class="table table-bordered" id="items-table">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="40%">Item Name</th>
                                        <th width="20%">Current Transfer Qty</th>
                                        <th width="20%">New Quantity</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="items-tbody">
                                    <!-- Populated by JS -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-right"><strong>Total Quantity:</strong></td>
                                        <td><input type="text" id="total_qty" class="form-control" readonly value="0"></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Note -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Note</strong></label>
                                <textarea name="note" id="note" class="form-control" rows="3"><?php echo esc_textarea($transfer->note); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                             <div class="text-center">
                                <button type="submit" class="button button-primary button-large" id="submit-btn">
                                    <i class="fa fa-save"></i> Update Transfer
                                </button>
                                <a href="?page=orabooks-transfer-list" class="button button-large">
                                    <i class="fa fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <style>
        .form-group { margin-bottom: 15px; }
        .form-control { width: 100%; padding: 8px; }
        .text-danger { color: red; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { padding: 10px; border: 1px solid #ddd; }
        .table thead th { background: #f5f5f5; font-weight: 600; }
        .ui-autocomplete { z-index: 10000; max-height: 200px; overflow-y: auto; overflow-x: hidden; background: #fff; border: 1px solid #ccc; }
        .ui-menu-item { padding: 5px 10px; cursor: pointer; }
        .ui-menu-item:hover { background-color: #f0f0f0; }
        </style>
        
        <script>
        jQuery(document).ready(function($) {
            var itemsData = [];
            var itemIndex = 0;
            
            // Initial Data Load
            var existingItems = <?php echo json_encode($items); ?>;
            if(existingItems) {
                existingItems.forEach(function(item) {
                     itemsData.push({
                         id: item.item_id,
                         // We track the loaded qty separately if needed, but for now just push ID
                         original_qty: item.transfer_qty 
                     });
                     
                     var row = '<tr data-item-id="' + item.item_id + '">';
                     row += '<td>' + (itemIndex + 1) + '</td>';
                     row += '<td>' + item.item_name + ' (' + item.item_code + ')' + 
                            '<input type="hidden" name="items[' + itemIndex + '][item_id]" value="' + item.item_id + '">' + 
                            '</td>';
                     row += '<td class="text-center">' + parseFloat(item.transfer_qty) + '</td>';
                     row += '<td><input type="number" name="items[' + itemIndex + '][qty]" class="form-control qty-input" ' + 
                            'value="' + parseFloat(item.transfer_qty) + '" min="1" step="1" required style="width: 120px;"></td>';
                     row += '<td><button type="button" class="button remove-item"><i class="fa fa-trash"></i> Remove</button></td>';
                     row += '</tr>';
                     
                     $('#items-tbody').append(row);
                     itemIndex++;
                });
                calculateTotal();
            }

            // Autocomplete
            $('#item-autocomplete').autocomplete({
                source: function(request, response) {
                    var warehouse_id = $('#warehouse_from').val(); // Hidden input has value
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'search_stock_items',
                            security: '<?php echo wp_create_nonce("search_stock_items"); ?>',
                            search: request.term,
                            warehouse_id: warehouse_id,
                            check_stock: 1 
                        },
                        success: function(res) {
                            if (res.success) {
                                response(res.data.map(function(item) {
                                    return {
                                        label: item.item_name + ' (' + item.item_code + ')',
                                        value: item.item_name,
                                        data: item
                                    };
                                }));
                            } else {
                                response([]);
                            }
                        }
                    });
                },
                minLength: 1,
                select: function(event, ui) {
                    var item = ui.item.data;
                    
                    if (itemsData.find(i => i.id == item.id)) {
                        alert('Item already added!');
                        $(this).val('');
                        return false;
                    }
                    
                    addItemToTable(item);
                    $(this).val('');
                    return false;
                }
            });
            
            function addItemToTable(item) {
                itemsData.push({ id: item.id });
                
                var row = '<tr data-item-id="' + item.id + '">';
                row += '<td>' + (itemsData.length) + '</td>';
                row += '<td>' + item.item_name + ' (' + item.item_code + ')' + 
                       '<input type="hidden" name="items[' + itemIndex + '][item_id]" value="' + item.id + '">' + 
                       '</td>';
                row += '<td class="text-center">-</td>'; // New item has 0 previous transfer
                row += '<td><input type="number" name="items[' + itemIndex + '][qty]" class="form-control qty-input" value="1" min="1" step="1" required style="width: 120px;"></td>';
                row += '<td><button type="button" class="button remove-item"><i class="fa fa-trash"></i> Remove</button></td>';
                row += '</tr>';
                
                $('#items-tbody').append(row);
                itemIndex++;
                calculateTotal();
            }
            
            // Calculate Total
            function calculateTotal() {
                var total = 0;
                $('.qty-input').each(function() {
                    var val = parseFloat($(this).val());
                    if(!isNaN(val)) {
                        total += val;
                    }
                });
                $('#total_qty').val(total);
            }

            // Remove
            $(document).on('click', '.remove-item', function() {
                if(confirm('Are you sure? Removing this item will effectively return stock to source warehouse upon update.')) {
                    var row = $(this).closest('tr');
                    var id = row.data('item-id');
                    itemsData = itemsData.filter(i => i.id != id);
                    row.remove();
                    
                    // Re-index
                    $('#items-tbody tr').each(function(i) {
                        $(this).find('td:first').text(i + 1);
                    });
                    
                    calculateTotal();
                }
            });
            
            // Qty Change
            $(document).on('input', '.qty-input', function() {
                calculateTotal();
            });
            
            // Submit
            $('#edit-transfer-form').on('submit', function(e) {
                e.preventDefault();
                
                if (itemsData.length === 0) {
                    alert('Please add at least one item.');
                    return;
                }
                
                var formData = $(this).serialize();
                $('#submit-btn').prop('disabled', true).text('Processing...');
                
                $.post(ajaxurl, formData, function(res) {
                    if (res.success) {
                        alert('Transfer updated successfully!');
                        window.location.href = '?page=orabooks-transfer-list';
                    } else {
                        alert('Error: ' + res.data);
                        $('#submit-btn').prop('disabled', false).text('Update Transfer');
                    }
                });
            });
        });
        </script>
        <?php
    }
}
