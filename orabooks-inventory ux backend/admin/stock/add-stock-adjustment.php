<?php
/**
 * Add Stock Adjustment Page  
 * File: admin/stock/add-stock-adjustment.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Adjustment {
    
    public static function render() {
        global $wpdb;
        
        // Enqueue scripts
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        
        // Get warehouses
        $warehouses = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status = 1");
        
        // Generate reference number
        $reference_no = 'ADJ-' . date('YmdHis');
        $search_nonce = wp_create_nonce('search_stock_items');
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Add Stock Adjustment</h1>
            <a href="?page=orabooks-adjustment-list" class="page-title-action">← Back to List</a>
            <hr>
            
            <div class="orabooks-box" style="max-width: 900px; margin: 20px auto; border: 1px solid #ccc; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 25px;">
                <form id="adjustment-form" method="post">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Warehouse <span class="text-danger">*</span></strong></label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control" required>
                                    <option value="">Select Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?php echo $warehouse->id; ?>">
                                            <?php echo esc_html($warehouse->warehouse_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Adjustment Date <span class="text-danger">*</span></strong></label>
                                <input type="date" name="adjustment_date" id="adjustment_date" class="form-control" 
                                       value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Reference No.</strong></label>
                                <input type="text" name="reference_no" id="reference_no" class="form-control" 
                                       value="<?php echo $reference_no; ?>" readonly>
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
                                    <!-- Rows will be added here -->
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
                                <textarea name="adjustment_note" id="adjustment_note" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="text-center">
                                <button type="submit" class="button button-primary button-large">
                                    <i class="fa fa-save"></i> Save Adjustment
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
            
            // Initialize Autocomplete
            $('#item-autocomplete').autocomplete({
                source: function(request, response) {
                    var warehouse_id = $('#warehouse_id').val();
                    if (!warehouse_id) {
                        alert('Please select a warehouse first!');
                        $('#item-autocomplete').val('');
                        return;
                    }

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
                            if (res.success && res.data.length > 0) {
                                response(res.data.map(function(i) {
                                    return {
                                        label: i.item_name + ' (' + (i.item_code || i.sku || '') + ') - Stock: ' + (i.stock || 0),
                                        value: i.item_name,
                                        data: i
                                    };
                                }));
                            } else {
                                response([]);
                            }
                        }
                    });
                },
                minLength: 2,
                select: function(event, ui) {
                    addItemRow(ui.item.data);
                    $(this).val('');
                    return false;
                }
            });

            // Add item row
            function addItemRow(item) {
                // Check if already added
                if (itemsData.find(it => it.id == item.id)) {
                    alert('Item already added!');
                    return;
                }

                itemsData.push(item);
                itemIndex++;
                
                var row = '<tr data-index="' + itemIndex + '" data-item-id="' + item.id + '">';
                row += '<td>' + itemIndex + '</td>';
                row += '<td>' + item.item_name + '<input type="hidden" name="items[' + itemIndex + '][item_id]" value="' + item.id + '"></td>';
                row += '<td class="text-center">' + (item.stock || 0) + '</td>';
                row += '<td><input type="number" name="items[' + itemIndex + '][qty]" class="form-control qty-input" value="0" step="1" required style="width: 120px;"></td>';
                row += '<td><button type="button" class="button remove-item"><i class="fa fa-trash"></i> Remove</button></td>';
                row += '</tr>';
                
                if ($('#items-tbody tr td[colspan]').length) {
                    $('#items-tbody').html(row);
                } else {
                    $('#items-tbody').append(row);
                }
                
                // Auto-focus on the quantity input of the newly added row
                $('#items-tbody tr:last-child .qty-input').focus().select();
                
                updateTotal();
            }
            
            // Remove item
            $(document).on('click', '.remove-item', function() {
                var row = $(this).closest('tr');
                var itemId = row.data('item-id');
                itemsData = itemsData.filter(it => it.id != itemId);
                row.remove();
                
                if ($('#items-tbody tr').length == 0) {
                    $('#items-tbody').html('<tr><td colspan="5" style="text-align: center; padding: 20px;">No items added. Search and add items above.</td></tr>');
                }
                
                updateTotal();
            });
            
            // Update total on qty change
            $(document).on('input', '.qty-input', function() {
                // Validation: Check if adjustment + stock < 0
                var row = $(this).closest('tr');
                var itemsStock = itemsData.find(it => it.id == row.data('item-id')).data.stock || 0; // Fixed access to stock property
                var currentVal = parseFloat($(this).val()) || 0;
                
                if (parseFloat(itemsStock) + currentVal < 0) {
                    alert('Error: Adjustment quantity cannot reduce stock below zero!\nCurrent Stock: ' + itemsStock + '\nMax reduction allowed: -' + itemsStock);
                    $(this).val(0); 
                } 
                updateTotal();
            });
            
            // Update total
            function updateTotal() {
                var total = 0;
                $('.qty-input').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#total-qty').text(total.toFixed(2));
            }
            
            // Form submit
            $('#adjustment-form').on('submit', function(e) {
                e.preventDefault();
                
                if (itemsData.length == 0) {
                    alert('Please add at least one item!');
                    return;
                }
                
                if (!$('#warehouse_id').val()) {
                    alert('Please select a warehouse!');
                    return;
                }
                
                var formData = $(this).serialize();
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: formData + '&action=save_adjustment&nonce=<?php echo wp_create_nonce('save_adjustment'); ?>',
                    success: function(response) {
                        if (response.success) {
                            alert('Adjustment saved successfully!');
                            window.location.href = '?page=orabooks-adjustment-list';
                        } else {
                            alert('Error: ' + response.data);
                        }
                    }
                });
            });

            // Initial empty state
            $('#items-tbody').html('<tr><td colspan="5" style="text-align: center; padding: 20px;">No items added. Search and add items above.</td></tr>');
        });
        </script>
        <?php
    }
}
