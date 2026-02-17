<?php
/**
 * Edit Stock Adjustment Page
 * File: edit-stock-adjustment.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Stock_Adjustment {

    public static function render() {
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        
        global $wpdb;

        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if (!$id) {
            echo '<div class="notice notice-warning"><p>No adjustment specified.</p></div>';
            return;
        }

        // Fetch Adjustment Data
        $adjustment = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_stockadjustment WHERE id = %d LIMIT 1", $id));

        if (!$adjustment) {
            echo '<div class="notice notice-error"><p>Adjustment not found.</p></div>';
            return;
        }

        // Fetch Adjustment Items
        $items = $wpdb->get_results($wpdb->prepare("
            SELECT ai.*, i.item_name, i.item_code 
            FROM {$wpdb->prefix}orabooks_db_stockadjustmentitems ai 
            LEFT JOIN {$wpdb->prefix}orabooks_db_items i ON ai.item_id = i.id 
            WHERE ai.adjustment_id = %d
        ", $id), ARRAY_A);

        // Fetch warehouses
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY id ASC");
        
        $search_nonce = wp_create_nonce('search_stock_items');
        $update_nonce = wp_create_nonce('update_adjustment_action');
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Edit Stock Adjustment</h1>
            <a href="?page=orabooks-adjustment-list" class="page-title-action">← Back to List</a>
            <hr>
            
            <div class="orabooks-box" style="max-width: 900px; margin: 20px auto; border: 1px solid #ccc; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 25px;">
                <form id="edit-adjustment-form" method="post">
                    <input type="hidden" name="action" value="update_adjustment">
                    <input type="hidden" name="security" value="<?php echo $update_nonce; ?>">
                    <input type="hidden" name="adjustment_id" value="<?php echo $id; ?>">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Warehouse <span class="text-danger">*</span></strong></label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control" required>
                                    <option value="">Select Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?php echo $warehouse->id; ?>" <?php selected($adjustment->warehouse_id, $warehouse->id); ?>>
                                            <?php echo esc_html($warehouse->warehouse_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <!-- <input type="hidden" name="warehouse_id" value="<?php echo $adjustment->warehouse_id; ?>"> -->
                                <!-- <small class="text-muted">Warehouse cannot be changed.</small> -->
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Adjustment Date <span class="text-danger">*</span></strong></label>
                                <input type="date" name="adjustment_date" id="adjustment_date" class="form-control" 
                                       value="<?php echo esc_attr($adjustment->adjustment_date); ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Reference No.</strong></label>
                                <input type="text" name="reference_no" id="reference_no" class="form-control" 
                                       value="<?php echo esc_attr($adjustment->reference_no); ?>" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Item Autocomplete -->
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
                            <h3>Adjustment Items</h3>
                            <table class="table table-bordered" id="items-table">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="40%">Item Name</th>
                                        <th width="20%">Current Stock</th>
                                        <th width="20%">Adjustment Qty</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="items-tbody">
                                    <!-- Rows will be populated via JS -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" style="text-align: right;">Total Quantity:</th>
                                        <th><span id="total-qty">0.00</span></th>
                                        <th></th>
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
                                <textarea name="adjustment_note" id="adjustment_note" class="form-control" rows="3"><?php echo esc_textarea($adjustment->adjustment_note); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                             <div class="text-center">
                                <button type="submit" class="button button-primary button-large">
                                    <i class="fa fa-save"></i> Update Adjustment
                                </button>
                                <a href="?page=orabooks-adjustment-list" class="button button-large">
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
            
            // Pre-load items
            var existingItems = <?php echo json_encode($items); ?>;
            
            // Need to fetch current stock for existing items to allow proper validation
            // We'll trust the loaded stock is accessible or we might need to fetch it.
            // For simplicity in Edit, we might display "N/A" for current stock if not fetching fresh, 
            // OR we fetch fresh stock for these items via AJAX on load.
            // Better approach: Loop and render, then maybe async fetch stock.
            
            existingItems.forEach(function(item) {
                 // Format for our JS structure
                 // We need 'stock' which is current stock in DB. 
                 // The 'adjustment_qty' in adjustment is the change.
                 // We will approximate stock or just display 0 until we have a better way, 
                 // BUT validation depends on it. 
                 // Ideally we should make an AJAX call "get_item_stock" or similar.
                 
                 // For now, we push what we have.
                 addItemToTable({
                     id: item.item_id,
                     item_name: item.item_name,
                     item_code: item.item_code,
                     // We don't have current stock here easily without query. 
                     // We will assume 0 or handle validation loosely.
                     stock: 0 
                 }, parseFloat(item.adjustment_qty)); // DB column is adjustment_qty
            });
            
            // Update stock Display for loaded items
            if(existingItems.length > 0) {
                 var ids = existingItems.map(i => i.item_id);
                 var warehouse_id = $('#warehouse_id').val();
                 $.post(ajaxurl, {
                     action: 'get_items_stock_batch', // You might need to make this handler
                     item_ids: ids,
                     warehouse_id: warehouse_id
                 }, function(res) {
                     if(res.success) {
                         res.data.forEach(function(d) {
                             // Update local data
                             var found = itemsData.find(i => i.id == d.item_id);
                             if(found) {
                                 found.data.stock = parseFloat(d.stock);
                                 // update DOM
                                 var rows = $('#items-tbody tr');
                                 rows.each(function(){
                                     if($(this).data('item-id') == d.item_id) {
                                         $(this).find('td:eq(2)').text(d.stock);
                                     }
                                 });
                             }
                         });
                     }
                 });
            }
            
            // Initialize Autocomplete
            $('#item-autocomplete').autocomplete({
                source: function(request, response) {
                    var warehouse_id = $('#warehouse_id').val();
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'search_stock_items',
                            security: '<?php echo $search_nonce; ?>',
                            search: request.term,
                            warehouse_id: warehouse_id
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
                    addItemToTable(ui.item.data);
                    $(this).val('');
                    return false;
                }
            });
            
            function addItemToTable(item, qty = 0) {
                // Check if already exists
                var exists = itemsData.find(i => i.id == item.id);
                if (exists) {
                    alert('Item already added!');
                    return;
                }
                
                itemsData.push({
                    id: item.id,
                    data: item
                });
                
                var row = '<tr data-item-id="' + item.id + '">';
                row += '<td>' + (itemsData.length) + '</td>';
                row += '<td>' + item.item_name + '<input type="hidden" name="items[' + itemIndex + '][item_id]" value="' + item.id + '"></td>';
                row += '<td class="text-center">' + (item.stock || 0) + '</td>';
                row += '<td><input type="number" name="items[' + itemIndex + '][qty]" class="form-control qty-input" value="' + qty + '" step="1" required style="width: 120px;"></td>';
                row += '<td><button type="button" class="button remove-item"><i class="fa fa-trash"></i> Remove</button></td>';
                row += '</tr>';
                
                $('#items-tbody').append(row);
                itemIndex++;
                updateTotal();
            }
            
            // Remove item
            $(document).on('click', '.remove-item', function() {
                var row = $(this).closest('tr');
                var id = row.data('item-id');
                itemsData = itemsData.filter(i => i.id != id);
                row.remove();
                
                // Re-index
                $('#items-tbody tr').each(function(index) {
                    $(this).find('td:first').text(index + 1);
                });
                updateTotal();
            });
            
            // Update total on qty change
            $(document).on('input', '.qty-input', function() {
                // Validation
                var row = $(this).closest('tr');
                var found = itemsData.find(it => it.id == row.data('item-id'));
                var itemsStock = (found && found.data.stock) ? parseFloat(found.data.stock) : 0;
                var currentVal = parseFloat($(this).val()) || 0;
                
                if (itemsStock + currentVal < 0) {
                    alert('Error: Adjustment quantity cannot reduce stock below zero!\nCurrent Stock: ' + itemsStock + '\nMax reduction allowed: -' + itemsStock);
                    $(this).val(0); 
                } 

                updateTotal();
            });
            
            function updateTotal() {
                var total = 0;
                $('.qty-input').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#total-qty').text(total.toFixed(0));
            }
            
            // Submit form
             $('#edit-adjustment-form').on('submit', function(e) {
                e.preventDefault();
                
                if (itemsData.length === 0) {
                    alert('Please add at least one item!');
                    return;
                }
                
                var formData = $(this).serialize();
                
                $.post(ajaxurl, formData, function(res) {
                    if (res.success) {
                        alert('Adjustment updated successfully!');
                        window.location.href = '?page=orabooks-adjustment-list';
                    } else {
                        alert('Error: ' + res.data);
                    }
                });
            });
        });
        </script>
        <?php
    }
}
