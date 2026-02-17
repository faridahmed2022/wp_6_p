<?php
/**
 * Add Stock Transfer Page
 * File: admin/stock/add-transfer.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Transfer {

    public static function render() {
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        
        global $wpdb;
        
        // Fetch warehouses
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY id ASC");
        
        $nonce = wp_create_nonce('search_items_transfer');
        $save_nonce = wp_create_nonce('save_transfer_action');
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Add Stock Transfer</h1>
            <a href="?page=orabooks-transfer-list" class="page-title-action">← Back to List</a>
            <hr>
            
            <div class="orabooks-box" style="max-width: 900px; margin: 20px auto; border: 1px solid #ccc; box-shadow: 0 4px 8px rgba(0,0,0,0.1); padding: 25px;">
                <form id="add-transfer-form" method="post">
                    <input type="hidden" name="action" value="insert_transfer">
                    <input type="hidden" name="security" value="<?php echo $save_nonce; ?>">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>Transfer Date <span class="text-danger">*</span></strong></label>
                                <input type="date" name="transfer_date" id="transfer_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>From Warehouse <span class="text-danger">*</span></strong></label>
                                <select name="warehouse_from" id="warehouse_from" class="form-control" required>
                                    <option value="">Select Origin Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?php echo $warehouse->id; ?>"><?php echo esc_html($warehouse->warehouse_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label><strong>To Warehouse <span class="text-danger">*</span></strong></label>
                                <select name="warehouse_to" id="warehouse_to" class="form-control" required>
                                    <option value="">Select Destination Warehouse</option>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                        <option value="<?php echo $warehouse->id; ?>"><?php echo esc_html($warehouse->warehouse_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Item Search -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Search Item</strong></label>
                                <div class="input-group">
                                    <input type="text" id="item-autocomplete" class="form-control" placeholder="🔍 Search item by name / barcode / code and press Enter" disabled>
                                    <small class="text-muted" id="search-hint">Select 'From Warehouse' first to search items.</small>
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
                                        <th width="20%">Available Stock (From)</th>
                                        <th width="20%">Transfer Quantity</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="items-tbody">
                                    <!-- Rows populated by JS -->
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
                                <textarea name="note" id="note" class="form-control" rows="3" placeholder="Additional notes..."></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                             <div class="text-center">
                                <button type="submit" class="button button-primary button-large" id="submit-btn">
                                    <i class="fa fa-save"></i> Save Transfer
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
            const searchNonce = '<?php echo esc_js($nonce); ?>';
            
            // Enable search only when From Warehouse is selected
            $('#warehouse_from').on('change', function() {
                var wh = $(this).val();
                if(wh) {
                    $('#item-autocomplete').prop('disabled', false);
                    $('#search-hint').hide();
                    
                    // Clear existing items if warehouse changes?
                    if(itemsData.length > 0) {
                        if(confirm('Changing "From Warehouse" will clear current items. Continue?')) {
                            itemsData = [];
                            $('#items-tbody').empty();
                            updateTotal();
                        } else {
                            // Revert selection?
                            // For simplicity, we just clear for now or warning.
                        }
                    }
                } else {
                    $('#item-autocomplete').prop('disabled', true);
                    $('#search-hint').show();
                    itemsData = [];
                    $('#items-tbody').empty();
                    updateTotal();
                }
            });

            // Autocomplete
            $('#item-autocomplete').autocomplete({
                source: function(request, response) {
                    var warehouse_id = $('#warehouse_from').val();
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'search_stock_items', // Re-using stock item search
                            security: '<?php echo wp_create_nonce("search_stock_items"); ?>', // Using existing nonce
                            search: request.term,
                            warehouse_id: warehouse_id, // Pass warehouse to get specific stock
                            check_stock: 1 // Flag to backend to maybe return available_qty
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
                    // Fetch real stock for this item in this warehouse
                    // The search might return it, if not fetch it.
                    // Assuming search_stock_items returns stock if warehouse_id is passed?
                    // If not, we trigger get_items_stock_batch for single item
                    var item = ui.item.data;
                    
                    // Check if exists
                    if (itemsData.find(i => i.id == item.id)) {
                        alert('Item already added!');
                        $(this).val('');
                        return false;
                    }

                    // Get specific stock
                    $.post(ajaxurl, {
                        action: 'get_items_stock_batch',
                        item_ids: [item.id],
                        warehouse_id: $('#warehouse_from').val()
                    }, function(res) {
                        var stock = 0;
                        if(res.success && res.data.length > 0) {
                            stock = parseFloat(res.data[0].stock);
                        }
                        
                        addItemToTable(item, stock);
                        $('#item-autocomplete').val('');
                    });
                    
                    return false;
                }
            });
            
            function addItemToTable(item, stock) {
                itemsData.push({
                    id: item.id,
                    stock: stock
                });
                
                var row = '<tr data-item-id="' + item.id + '">';
                row += '<td>' + itemsData.length + '</td>';
                row += '<td>' + item.item_name + ' (' + item.item_code + ')' + 
                       '<input type="hidden" name="items[' + itemIndex + '][item_id]" value="' + item.id + '">' + 
                       '</td>';
                row += '<td class="text-center">' + stock + '</td>';
                row += '<td><input type="number" name="items[' + itemIndex + '][qty]" class="form-control qty-input" min="1" step="1" required style="width: 120px;"></td>';
                row += '<td><button type="button" class="button remove-item"><i class="fa fa-trash"></i> Remove</button></td>';
                row += '</tr>';
                
                $('#items-tbody').append(row);
                itemIndex++;
            }
            
            // Remove
            $(document).on('click', '.remove-item', function() {
                var row = $(this).closest('tr');
                var id = row.data('item-id');
                itemsData = itemsData.filter(i => i.id != id);
                row.remove();
                
                // Re-index logic if needed for numbers
                $('#items-tbody tr').each(function(i) {
                    $(this).find('td:first').text(i + 1);
                });
                updateTotal();
            });
            
            // Qty Change Validation
            $(document).on('input', '.qty-input', function() {
                var row = $(this).closest('tr');
                var id = row.data('item-id');
                var val = parseFloat($(this).val()) || 0;
                var itemObj = itemsData.find(i => i.id == id);
                var stock = itemObj ? itemObj.stock : 0;
                
                if(val > stock) {
                    alert('Transfer quantity cannot exceed available stock (' + stock + ')!');
                    $(this).val(stock);
                    val = stock;
                }
                
                if(val < 0) {
                     $(this).val(0);
                     val = 0;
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
            
            // Submit
            $('#add-transfer-form').on('submit', function(e) {
                e.preventDefault();
                
                var from = $('#warehouse_from').val();
                var to = $('#warehouse_to').val();
                
                if (!from || !to) {
                    alert('Please select both warehouses.');
                    return;
                }
                
                if (from == to) {
                    alert('Source and Destination warehouses cannot be the same!');
                    return;
                }
                
                if (itemsData.length === 0) {
                    alert('Please add at least one item to transfer.');
                    return;
                }
                
                var formData = $(this).serialize();
                $('#submit-btn').prop('disabled', true).text('Processing...');
                
                $.post(ajaxurl, formData, function(res) {
                    if (res.success) {
                        alert('Transfer saved successfully!');
                        window.location.href = '?page=orabooks-transfer-list';
                    } else {
                        alert('Error: ' + res.data);
                        $('#submit-btn').prop('disabled', false).text('Save Transfer');
                    }
                });
            });
        });
        </script>
        <?php
    }
}
