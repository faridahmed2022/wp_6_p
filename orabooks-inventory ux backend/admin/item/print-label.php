<?php
/**
 * Print Label Page
 * File: admin/item/print-label.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Print_Label {

    public static function render() {
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        wp_enqueue_script('jsbarcode', 'https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js', [], null, true);
        
        $search_nonce = wp_create_nonce('search_label_items');
        ?>
        <div class="wrap orabooks-wrap">
            <h1 class="wp-heading-inline">Print Label</h1>
            <a href="?page=orabooks-view-items" class="page-title-action">← Back to Items</a>
            <hr>

            <div class="orabooks-box" style="max-width: 1000px; margin: 20px auto; padding: 25px;">
                
                <!-- Search Section -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label><strong>Search Item</strong></label>
                        <div class="input-group">
                            <input type="text" id="item-autocomplete" class="form-control" placeholder="🔍 Search item by name, code or barcode" autofocus>
                        </div>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-hover" id="label-items-table">
                            <thead>
                                <tr>
                                    <th width="50%">Item Name</th>
                                    <th width="30%">Quantity</th>
                                    <th width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody id="label-items-tbody">
                                <!-- Rows will be added dynamically -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th style="text-align: right;">Total Items:</th>
                                    <th><span id="total-qty">0</span></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <button type="button" id="btn-preview" class="button button-primary button-large"><i class="fa fa-eye"></i> Preview</button>
                        <a href="?page=orabooks-view-items" class="button button-large"><i class="fa fa-times"></i> Close</a>
                    </div>
                </div>

                <!-- Preview Section -->
                <div id="preview-section" style="display: none; margin-top: 40px; border-top: 2px dashed #ccc; padding-top: 20px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Label Preview</h3>
                        <button type="button" class="button button-primary" onclick="printLabels()"><i class="fa fa-print"></i> Print</button>
                    </div>
                    
                    <div id="print-area" class="label-grid">
                        <!-- Labels generated here -->
                    </div>
                </div>

            </div>
        </div>

        <style>
            .orabooks-box { background: #fff; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 4px; }
            .label-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }
            .label-item {
                border: 1px dotted #ccc;
                padding: 2px;
                text-align: center;
                width: 2.5in; 
                height: 1in;
                box-sizing: border-box;
                page-break-inside: avoid;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                overflow: hidden;
                background: #fff;
            }
            .label-item h4 { margin: 0; font-size: 13px; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%; }
            .label-item p { margin: 0; font-size: 10px; line-height: 1.2; }
            .barcode-svg { max-width: 95%; height: 35px; margin: 2px 0; }
            
            @media print {
                body * { visibility: hidden; }
                #print-area, #print-area * { visibility: visible; }
                #print-area { position: absolute; left: 0; top: 0; }
                .label-grid { justify-content: flex-start; gap: 0; }
                .label-item { border: none; } /* Remove border on print */
            }
        </style>

        <script>
        jQuery(document).ready(function($) {
            var itemsData = [];
            
            // Autocomplete
            $('#item-autocomplete').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'search_label_items',
                            security: '<?php echo $search_nonce; ?>',
                            term: request.term
                        },
                        success: function(res) {
                            if (res.success && res.data.length > 0) {
                                response(res.data.map(function(i) {
                                    return {
                                        label: i.item_name + ' (' + i.item_code + ')',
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

            function addItemRow(item) {
                // Check if exists
                var existing = itemsData.find(i => i.id === item.id);
                if (existing) {
                    alert('Item already added.');
                    return;
                }

                itemsData.push(item);
                var rowId = 'row-' + item.id;
                var html = `
                    <tr id="${rowId}" data-id="${item.id}">
                        <td>${item.item_name} <br> <small class="text-muted">Code: ${item.item_code}</small></td>
                        <td>
                            <input type="number" class="form-control qty-input" value="1" min="1" onchange="updateTotal()">
                        </td>
                        <td>
                            <button type="button" class="button remove-row" onclick="removeRow(${item.id})"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                `;
                $('#label-items-tbody').append(html);
                updateTotal();
            }

            window.removeRow = function(id) {
                itemsData = itemsData.filter(i => i.id !== id);
                $('#row-' + id).remove();
                updateTotal();
            };

            window.updateTotal = function() {
                var total = 0;
                $('.qty-input').each(function() {
                    total += parseInt($(this).val()) || 0;
                });
                $('#total-qty').text(total);
            };

            // Preview
            $('#btn-preview').click(function() {
                if (itemsData.length === 0) {
                    alert('Please add items first.');
                    return;
                }

                var container = $('#print-area');
                container.empty();

                $('#label-items-tbody tr').each(function() {
                    var id = $(this).data('id');
                    var item = itemsData.find(i => i.id === id);
                    var qty = parseInt($(this).find('.qty-input').val()) || 0;

                    for (var k = 0; k < qty; k++) {
                        var div = $('<div class="label-item"></div>');
                        div.append('<h4>' + item.item_name + '</h4>');
                        
                        // Barcode
                        var svgId = 'barcode-' + id + '-' + k;
                        div.append('<svg id="' + svgId + '" class="barcode-svg"></svg>');
                        
                        // Details Line: Price, Stock, Code
                        var details = [];
                        details.push('<strong>Price:</strong> ' + item.price);
                        if(item.stock !== undefined) details.push('<strong>Stock:</strong> ' + item.stock);
                        if(item.item_code) details.push('<strong>Code:</strong> ' + item.item_code);
                        
                        div.append('<p>' + details.join(' | ') + '</p>');

                        container.append(div);
                    }
                });
                
                $('#preview-section').show(); // Show preview area
                
                // Now generate barcodes
                $('#label-items-tbody tr').each(function() {
                    var id = $(this).data('id');
                    var item = itemsData.find(i => i.id === id);
                    var qty = parseInt($(this).find('.qty-input').val()) || 0;
                    var codeValue = item.item_code || item.sku || ('ITEM-' + item.id);

                    for (var k = 0; k < qty; k++) {
                        var svgId = '#barcode-' + id + '-' + k;
                        try {
                            JsBarcode(svgId, codeValue, {
                                format: "CODE128",
                                width: 1.5,
                                height: 30,
                                displayValue: false, // Hide value in barcode since we show it below
                                margin: 0
                            });
                        } catch(e) {
                            console.error("Barcode error", e);
                        }
                    }
                });
                
                // Scroll to preview
                $('html, body').animate({
                    scrollTop: $("#preview-section").offset().top
                }, 500);
            });

            window.printLabels = function() {
                window.print();
            };
        });
        </script>
        <?php
    }
}
