<?php
/**
 * Edit Quotation Page for OraBooks Accounting
 * File: edit-quotation.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Quotation {

    public static function render() {
        if (!isset($_GET['id'])) {
            echo '<div class="wrap"><div class="notice notice-error"><p>Invalid Quotation ID.</p></div></div>';
            return;
        }

        $quotation_id = intval($_GET['id']);
        global $wpdb;

        // Fetch Quotation Data
        $quotation = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_quotation WHERE id = %d", $quotation_id));

        if (!$quotation) {
            echo '<div class="wrap"><div class="notice notice-error"><p>Quotation not found.</p></div></div>';
            return;
        }

        // Fetch Quotation Items
        $items = $wpdb->get_results($wpdb->prepare("
            SELECT qi.*, i.item_name, i.item_code, i.sku 
            FROM {$wpdb->prefix}orabooks_db_quotationitems qi
            LEFT JOIN {$wpdb->prefix}orabooks_db_items i ON qi.item_id = i.id
            WHERE qi.quotation_id = %d
        ", $quotation_id));

        // Prepare items for JS
        $js_items = [];
        foreach ($items as $item) {
            // Calculate tax percent from tax amount and taxable amount if not stored directly
            // But we need tax_percent for the UI. 
            // The table schema in insert_quotation doesn't seem to store tax_percent directly in items table, 
            // it stores tax_id. We should fetch tax percent from tax_id.
            
            $tax_percent = 0;
            if ($item->tax_id) {
                $tax_row = $wpdb->get_row($wpdb->prepare("SELECT tax FROM {$wpdb->prefix}orabooks_db_tax WHERE id = %d", $item->tax_id));
                if ($tax_row) $tax_percent = floatval($tax_row->tax);
            }

            $js_items[] = [
                'id' => $item->item_id,
                'item_name' => $item->item_name ? $item->item_name : $item->description,
                'item_code' => $item->item_code,
                'sku' => $item->sku,
                'qty' => floatval($item->quotation_qty),
                'price' => floatval($item->price_per_unit),
                'discount' => floatval($item->discount_amt),
                'tax_id' => $item->tax_id,
                'tax_percent' => $tax_percent,
                'tax_amt' => floatval($item->tax_amt),
                'total' => floatval($item->total_cost)
            ];
        }

        // Enqueue scripts/styles
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        wp_enqueue_style('select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
        wp_enqueue_script('select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], null, true);
        
        $nonce = wp_create_nonce('quotation_action_nonce');
        
        // Dropdown sources
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY id ASC");
        $customers  = $wpdb->get_results("SELECT id, customer_name FROM {$wpdb->prefix}orabooks_db_customers ORDER BY id ASC");
        $taxes = $wpdb->get_results("SELECT id, tax_name, tax FROM {$wpdb->prefix}orabooks_db_tax WHERE status=1 ORDER BY id ASC");

        ?>
        <div class="wrap orabooks-wrap">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Edit Quotation</h1>
                <a href="<?php echo admin_url('admin.php?page=orabooks-view-quotations'); ?>" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left"></i> Back to List
                </a>
            </div>
            
            <form id="quotation-form">
                <input type="hidden" name="action" value="update_quotation">
                <input type="hidden" name="security" value="<?php echo esc_attr($nonce); ?>">
                <input type="hidden" name="quotation_id" value="<?php echo esc_attr($quotation_id); ?>">
                <input type="hidden" name="store_id" value="<?php echo esc_attr($quotation->store_id); ?>">
                
                <!-- Top Section: Quotation Info -->
                <div class="orabooks-box mb-4">
                    <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Quotation Details</h2>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Quotation Code</label>
                            <input type="text" class="form-control" name="quotation_code" id="quotation_code" value="<?php echo esc_attr($quotation->quotation_code); ?>" readonly style="background-color: #f8f9fa;">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Warehouse <span class="text-danger">*</span></label>
                            <select class="form-select" name="warehouse_id" id="warehouse_id" required>
                                <option value="">- Select -</option>
                                <?php foreach ($warehouses as $w): ?>
                                    <option value="<?php echo esc_attr($w->id); ?>" <?php selected($quotation->warehouse_id, $w->id); ?>><?php echo esc_html($w->warehouse_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Customer <span class="text-danger">*</span></label>
                            <select class="form-select" name="customer_id" id="customer_id" required>
                                <option value="">- Select -</option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?php echo esc_attr($c->id); ?>" <?php selected($quotation->customer_id, $c->id); ?>><?php echo esc_html($c->customer_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Reference No.</label>
                            <input type="text" class="form-control" name="reference_no" id="reference_no" value="<?php echo esc_attr($quotation->reference_no); ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Quotation Date</label>
                            <input type="date" class="form-control" name="quotation_date" id="quotation_date" value="<?php echo esc_attr($quotation->quotation_date); ?>">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Expiry Date</label>
                            <input type="date" class="form-control" name="expiry_date" id="expiry_date" value="<?php echo esc_attr($quotation->expire_date); ?>">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Status</label>
                            <select class="form-select" name="quotation_status" id="quotation_status">
                                <option value="Draft" <?php selected($quotation->quotation_status, 'Draft'); ?>>Draft</option>
                                <option value="Sent" <?php selected($quotation->quotation_status, 'Sent'); ?>>Sent</option>
                                <option value="Accepted" <?php selected($quotation->quotation_status, 'Accepted'); ?>>Accepted</option>
                                <option value="Declined" <?php selected($quotation->quotation_status, 'Declined'); ?>>Declined</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Middle Section: Items Table -->
                <div class="orabooks-box mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 style="font-size: 16px; font-weight: 600; margin: 0;">Items</h2>
                        <button type="button" id="add-blank-row" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-plus"></i> Add Row
                        </button>
                    </div>
                    
                    <div class="mb-3">
                        <input type="text" id="item-autocomplete" class="form-control" placeholder="🔍 Search item by name / barcode / code and press Enter" style="max-width: 600px;">
                    </div>

                    <div class="table-responsive">
                        <table class="orabooks-table" id="items-table">
                            <thead>
                                <tr>
                                    <th style="width:30%;">Item Name</th>
                                    <th style="width:12%;">Qty</th>
                                    <th style="width:12%;">Unit Price</th>
                                    <th style="width:10%;">Discount</th>
                                    <th style="width:8%;">Tax %</th>
                                    <th style="width:12%;">Tax Amt</th>
                                    <th style="width:12%;">Total</th>
                                    <th style="width:6%; text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="items-tbody">
                                <!-- rows appended dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bottom Section: Calculations & Notes -->
                <div class="row">
                    <!-- Left: Extras & Notes -->
                    <div class="col-md-6">
                        <div class="orabooks-box mb-4" style="height: 100%;">
                            <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Additional Details</h2>
                            
                            <div class="mb-3 d-flex justify-content-between align-items-center p-3 rounded" style="background-color: #eef2f7;">
                                <span class="fw-bold text-dark">Total Quantity:</span>
                                <span id="total_qty_text" class="fw-bold text-primary" style="font-size: 1.2em;">0.00</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Other Charges</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control" name="other_charges_input" id="other_charges_input" value="<?php echo esc_attr($quotation->other_charges_input); ?>">
                                    <select class="form-select" name="other_charges_tax_id" id="other_charges_tax_id" style="max-width: 150px;">
                                        <option value="">- Tax -</option>
                                        <?php foreach ($taxes as $t): ?>
                                            <option value="<?php echo esc_attr($t->id); ?>" data-percent="<?php echo esc_attr($t->tax); ?>" <?php selected($quotation->other_charges_tax_id, $t->id); ?>><?php echo esc_html($t->tax_name . ' (' . $t->tax . '%)'); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Discount to All</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control" id="discount_to_all_input" name="discount_to_all_input" value="<?php echo esc_attr($quotation->discount_to_all_input); ?>">
                                    <select class="form-select" id="discount_to_all_type" name="discount_to_all_type" style="max-width: 150px;">
                                        <option value="Percentage" <?php selected($quotation->discount_to_all_type, 'Percentage'); ?>>Per%</option>
                                        <option value="Fixed" <?php selected($quotation->discount_to_all_type, 'Fixed'); ?>>Fixed</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Quotation Note</label>
                                <textarea class="form-control" name="quotation_note" id="quotation_note" rows="3" placeholder="Add a note for this quotation..."><?php echo esc_textarea($quotation->quotation_note); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right: Totals -->
                    <div class="col-md-6">
                        <div class="orabooks-box mb-4">
                            <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Totals</h2>
                            
                            <table class="table table-borderless mb-4">
                                <tbody>
                                    <tr><td class="text-muted">Subtotal</td><td class="text-end fw-bold"><span id="subtotal_text"><?php echo number_format($quotation->subtotal, 2); ?></span></td></tr>
                                    <tr><td class="text-muted">Other Charges</td><td class="text-end fw-bold"><span id="other_charges_text"><?php echo number_format($quotation->other_charges_amt, 2); ?></span></td></tr>
                                    <tr><td class="text-muted">Discount on All</td><td class="text-end fw-bold text-danger">- <span id="discount_all_text"><?php echo number_format($quotation->tot_discount_to_all_amt, 2); ?></span></td></tr>
                                    <tr><td class="text-muted">Tax Total</td><td class="text-end fw-bold"><span id="tax_total_text">0.00</span></td></tr>
                                    <tr><td class="text-muted">Round Off</td><td class="text-end fw-bold"><span id="round_off_text"><?php echo number_format($quotation->round_off, 2); ?></span></td></tr>
                                    <tr style="border-top: 2px solid #eee;">
                                        <td class="fw-bold" style="font-size: 1.2em; padding-top: 15px;">Grand Total</td>
                                        <td class="text-end fw-bold text-success" style="font-size: 1.4em; padding-top: 15px;"><span id="grand_total_text"><?php echo number_format($quotation->grand_total, 2); ?></span></td>
                                    </tr>
                                </tbody>
                            </table>

                            <button type="button" id="save-quotation" class="btn btn-success w-100 py-2 fw-bold" style="font-size: 16px;">
                                <i class="fa-solid fa-save"></i> Update Quotation
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>

        <style>
            /* Custom styles */
            #items-table .select2-container { width:100% !important; }
            .select2-container--default .select2-selection--single { height: calc(1.5em + .75rem + 2px); padding: .375rem .75rem; }
            .table .form-control { min-height: 36px; }
        </style>

        <script>
        (function($){
            const ajaxurl = '<?php echo admin_url("admin-ajax.php"); ?>';
            const nonce = '<?php echo esc_js($nonce); ?>';
            const initialItems = <?php echo json_encode($js_items); ?>;

            function fmt(v){ return parseFloat(v||0).toFixed(2); }
            function toFloat(v){ return Number((v||0).toString().replace(/,/g,'')) || 0; }

            // Add item row
            function addItemRow(item){
                const id = item.id ?? ('b' + Date.now());
                const row = $('<tr>').attr('data-item-id', id);
                const hiddenItemIdInput = item.id ? `<input type="hidden" name="items[][item_id]" value="${item.id}">` : `<input type="hidden" name="items[][item_id]" value="">`;
                row.append(`<td>
                    ${hiddenItemIdInput}
                    <select class="form-control item-select" name="items[][item_reference]"></select>
                    <div class="small text-muted mt-1 item-meta">${item.item_code || item.sku || ''}</div>
                </td>`);
                
                // Qty with +/- buttons
                row.append(`<td>
                    <div class="input-group input-group-sm">
                        <button type="button" class="btn btn-outline-secondary qty-dec">-</button>
                        <input type="number" min="0.01" step="0.01" class="form-control text-center row-qty" name="items[][qty]" value="${item.qty ?? 1}">
                        <button type="button" class="btn btn-outline-secondary qty-inc">+</button>
                    </div>
                </td>`);
                
                row.append(`<td><input type="number" step="0.01" class="form-control form-control-sm row-price" name="items[][unit_price]" value="${fmt(item.price ?? 0)}"></td>`);
                row.append(`<td><input type="number" step="0.01" class="form-control form-control-sm row-discount" name="items[][discount]" value="${fmt(item.discount ?? 0)}"></td>`);
                row.append(`<td><input type="number" step="0.01" class="form-control form-control-sm row-tax" name="items[][tax_percent]" value="${fmt(item.tax_percent ?? 0)}"></td>`);
                row.append(`<td><input type="text" readonly class="form-control form-control-sm row-tax-amt" value="${fmt(item.tax_amt ?? 0)}"></td>`);
                row.append(`<td><input type="text" readonly class="form-control form-control-sm row-total" value="${fmt(item.total ?? 0)}"></td>`);
                row.append(`<td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row">x</button></td>`);

                $('#items-tbody').append(row);

                // Initialize select2
                const sel = row.find('.item-select');
                sel.select2({
                    placeholder: 'Select item',
                    allowClear: true,
                    ajax: {
                        url: ajaxurl,
                        dataType: 'json',
                        type: 'POST',
                        delay: 250,
                        data: function(params){ return { action: 'search_quotation_items', term: params.term, security: nonce }; },
                        processResults: function(data){
                            if (!data.success) return { results: [] };
                            return {
                                results: data.data.map(function(i){ return { id: i.id, text: i.item_name + ' | ' + (i.item_code||i.sku||''), data: i }; })
                            };
                        }
                    }
                });

                if (item.id) {
                    const option = new Option(item.item_name + ' | ' + (item.item_code||item.sku||''), item.id, true, true);
                    option.data = item;
                    sel.append(option).trigger('change');
                    // sel.trigger({ type: 'select2:select', params: { data: item } });
                } else {
                    sel.append(new Option(item.item_name || 'Custom item', '', false, false));
                }

                // Bind events
                row.find('.row-qty, .row-price, .row-discount, .row-tax').on('input', recalc);
                row.find('.remove-row').on('click', function(){ $(this).closest('tr').remove(); recalc(); });
                
                // Qty buttons
                row.find('.qty-dec').on('click', function(){
                    let input = $(this).next('input');
                    let val = parseFloat(input.val()) || 0;
                    if(val > 1) input.val(val - 1).trigger('input');
                });
                row.find('.qty-inc').on('click', function(){
                    let input = $(this).prev('input');
                    let val = parseFloat(input.val()) || 0;
                    input.val(val + 1).trigger('input');
                });

                // Select2 item chosen
                sel.on('select2:select', function(e){
                    const data = e.params.data.data || null;
                    if (!data) return;
                    $(this).closest('td').find('input[type=hidden][name^="items"]').val(data.id);
                    row.find('.row-price').val(fmt(data.price || 0));
                    row.find('.row-tax').val(fmt(data.tax_percent || 0));
                    row.find('.item-meta').text(data.item_code || data.sku || '');
                    recalc();
                });

                sel.on('select2:clear', function(){
                    row.find('input[type=hidden][name^="items"]').val('');
                    row.find('.row-price').val('0.00');
                    row.find('.row-tax').val('0.00');
                    row.find('.item-meta').text('');
                    recalc();
                });

                recalc();
                return row;
            }

            // Autocomplete
            function initAutocomplete(){
                $('#item-autocomplete').autocomplete({
                    source: function(request, response){
                        $.post(ajaxurl, { action: 'search_quotation_items', term: request.term, security: nonce }, function(res){
                            if (res.success) {
                                response(res.data.map(function(i){ return { label: i.item_name + ' | ' + (i.item_code||i.sku||''), value: i.item_name, data: i }; }));
                            } else response([]);
                        }, 'json');
                    },
                    minLength: 1,
                    select: function(evt, ui){
                        addItemRow(ui.item.data);
                        $(this).val('');
                        return false;
                    }
                });
            }

            $('#add-blank-row').on('click', function(){
                addItemRow({ id: null, item_name: '', price: 0, tax_percent: 0 });
            });

            // Recalc totals
            function recalc(){
                let subtotal = 0, tax_total = 0, total_qty = 0;

                $('#items-tbody tr').each(function(){
                    const qty = toFloat($(this).find('.row-qty').val());
                    const price = toFloat($(this).find('.row-price').val());
                    const discount = toFloat($(this).find('.row-discount').val());
                    const tax_pct = toFloat($(this).find('.row-tax').val());

                    const line_before = qty * price;
                    const line_discount = discount;
                    const taxable = Math.max(0, line_before - line_discount);
                    const tax_amt = (taxable * tax_pct) / 100;
                    const line_total = taxable + tax_amt;

                    $(this).find('.row-tax-amt').val(fmt(tax_amt));
                    $(this).find('.row-total').val(fmt(line_total));

                    subtotal += taxable;
                    tax_total += tax_amt;
                    total_qty += qty;
                });
                
                // Other charges
                const other_charges = toFloat($('#other_charges_input').val());
                let other_tax_amt = 0;
                const other_tax_sel = $('#other_charges_tax_id option:selected');
                if (other_tax_sel.length && other_tax_sel.val()) {
                    const pct = toFloat(other_tax_sel.data('percent'));
                    other_tax_amt = (other_charges * pct) / 100;
                }
                
                // Discount to all
                const discount_val = toFloat($('#discount_to_all_input').val());
                const discount_type = $('#discount_to_all_type').val();
                let discount_all_amt = 0;
                if (discount_type === 'Percentage') {
                    discount_all_amt = (subtotal * discount_val) / 100;
                } else {
                    discount_all_amt = discount_val;
                }
                
                const subtotal_after_discount = Math.max(0, subtotal - discount_all_amt);
                const tax_total_sum = tax_total + other_tax_amt;
                const grand_before_round = subtotal_after_discount + tax_total_sum + other_charges;
                const grand_total = Math.round((grand_before_round) * 100) / 100;
                const round_off = +(grand_total - grand_before_round).toFixed(2);
                
                $('#subtotal_text').text(fmt(subtotal));
                $('#other_charges_text').text(fmt(other_charges + other_tax_amt));
                $('#discount_all_text').text(fmt(discount_all_amt));
                $('#tax_total_text').text(fmt(tax_total_sum));
                $('#round_off_text').text(fmt(round_off));
                $('#grand_total_text').text(fmt(grand_total));
                $('#total_qty_text').text(fmt(total_qty));
            }

            // Collect and submit
            function collectAndSubmit(){
                if (!$('#warehouse_id').val()) { alert('Select warehouse'); return; }
                if (!$('#customer_id').val()) { alert('Select customer'); return; }
                if ($('#items-tbody tr').length === 0) { alert('Add at least one item'); return; }

                const items = [];
                $('#items-tbody tr').each(function(){
                    const item_id = $(this).find('input[type=hidden][name^="items"]').val() || null;
                    const name = $(this).find('.item-select').find('option:selected').text() || '';
                    const qty = toFloat($(this).find('.row-qty').val());
                    const unit_price = toFloat($(this).find('.row-price').val());
                    const discount = toFloat($(this).find('.row-discount').val());
                    const tax_percent = toFloat($(this).find('.row-tax').val());
                    const tax_amt = toFloat($(this).find('.row-tax-amt').val());
                    const total = toFloat($(this).find('.row-total').val());
                    items.push({ item_id, name, qty, unit_price, discount, tax_percent, tax_amt, total });
                });

                const payload = {
                    action: 'update_quotation',
                    security: nonce,
                    quotation_id: $('input[name="quotation_id"]').val(),
                    store_id: $('input[name="store_id"]').val(),
                    warehouse_id: $('#warehouse_id').val(),
                    quotation_code: $('#quotation_code').val(),
                    reference_no: $('#reference_no').val(),
                    quotation_date: $('#quotation_date').val(),
                    expiry_date: $('#expiry_date').val(),
                    quotation_status: $('#quotation_status').val(),
                    customer_id: $('#customer_id').val(),
                    other_charges_input: toFloat($('#other_charges_input').val()),
                    other_charges_tax_id: $('#other_charges_tax_id').val(),
                    discount_to_all_input: toFloat($('#discount_to_all_input').val()),
                    discount_to_all_type: $('#discount_to_all_type').val(),
                    subtotal: toFloat($('#subtotal_text').text()),
                    tax_total: toFloat($('#tax_total_text').text()),
                    round_off: toFloat($('#round_off_text').text()),
                    grand_total: toFloat($('#grand_total_text').text()),
                    quotation_note: $('#quotation_note').val(),
                    items_json: JSON.stringify(items)
                };

                $('#save-quotation').prop('disabled', true).text('Updating...');
                $.post(ajaxurl, payload, function(res){
                    if (res.success) {
                        alert('✅ Quotation updated successfully.');
                        window.location.href = '<?php echo admin_url("admin.php?page=orabooks-view-quotations"); ?>';
                    } else {
                        alert('❌ ' + (res.data || 'Failed to update quotation.'));
                    }
                }, 'json').fail(function(xhr){
                    alert('AJAX error: ' + xhr.statusText);
                }).always(function(){
                    $('#save-quotation').prop('disabled', false).html('<i class="fa-solid fa-save"></i> Update Quotation');
                });
            }

            // Init on DOM ready
            $(function(){
                initAutocomplete();
                
                // Pre-fill items
                if (initialItems && initialItems.length > 0) {
                    initialItems.forEach(item => addItemRow(item));
                } else {
                    $('#add-blank-row').trigger('click');
                }
                
                $('#other_charges_input, #other_charges_tax_id, #discount_to_all_input, #discount_to_all_type').on('input change', recalc);
                $('#save-quotation').on('click', collectAndSubmit);
            });

        })(jQuery);
        </script>

        <?php
    }
}
