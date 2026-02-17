<?php
/**
 * Edit Purchase Page for OraBooks
 * File: edit-purchase.php
 *
 * Requirements: WP (admin-ajax.php), jQuery, jQuery UI, Select2, Bootstrap 5
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Purchase {

    public static function render() {
        // enqueue scripts/styles
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        wp_enqueue_style('select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
        wp_enqueue_script('select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], null, true);
        
        global $wpdb;
        $nonce = wp_create_nonce('purchase_action_nonce');
        
        // Get purchase ID from URL
        $purchase_id = isset($_GET['purchase_id']) ? intval($_GET['purchase_id']) : 0;
        if (!$purchase_id) {
            echo '<div class="wrap"><div class="notice notice-error"><p>Invalid purchase ID.</p></div></div>';
            return;
        }
        
        // Load purchase data
        $purchase = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}orabooks_db_purchase WHERE id = %d", $purchase_id));
        if (!$purchase) {
            echo '<div class="wrap"><div class="notice notice-error"><p>Purchase not found.</p></div></div>';
            return;
        }
        
        // Load purchase items from purchaseitems table
        $purchase_items_query = $wpdb->get_results($wpdb->prepare("
            SELECT 
                pi.*,
                i.item_name,
                i.item_code,
                i.sku,
                t.tax as tax_percent
            FROM {$wpdb->prefix}orabooks_db_purchaseitems pi
            LEFT JOIN {$wpdb->prefix}orabooks_db_items i ON pi.item_id = i.id
            LEFT JOIN {$wpdb->prefix}orabooks_db_tax t ON pi.tax_id = t.id
            WHERE pi.purchase_id = %d
            ORDER BY pi.id ASC
        ", $purchase_id));
        
        $purchase_items = [];
        foreach ($purchase_items_query as $item) {
            $purchase_items[] = [
                'item_id' => $item->item_id,
                'item_name' => $item->item_name ?? '',
                'item_code' => $item->item_code ?? '',
                'sku' => $item->sku ?? '',
                'qty' => $item->purchase_qty ?? 1,
                'price' => $item->price_per_unit ?? 0,
                'discount' => $item->discount_input ?? 0,
                'tax_amt' => $item->tax_amt ?? 0,
                'tax_percent' => $item->tax_percent ?? 0
            ];
        }
        
        // Load payment data from purchasepayments table
        $payment_data = $wpdb->get_row($wpdb->prepare("
            SELECT * FROM {$wpdb->prefix}orabooks_db_purchasepayments 
            WHERE purchase_id = %d 
            ORDER BY id DESC 
            LIMIT 1
        ", $purchase_id));
        
        // dropdown sources
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY id ASC");
        $suppliers  = $wpdb->get_results("SELECT id, supplier_name FROM {$wpdb->prefix}orabooks_db_suppliers ORDER BY id ASC");
        $payment_types = $wpdb->get_results("SELECT id, payment_type FROM {$wpdb->prefix}orabooks_db_paymenttypes ORDER BY id ASC");
        $accounts = $wpdb->get_results("SELECT id, account_name FROM {$wpdb->prefix}orabooks_ac_accounts ORDER BY id ASC"); 
        $taxes = $wpdb->get_results("SELECT id, tax_name, tax FROM {$wpdb->prefix}orabooks_db_tax WHERE status=1 ORDER BY id ASC");

        ?>
        <div class="wrap orabooks-wrap">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Edit Purchase</h1>
                <a href="<?php echo admin_url('admin.php?page=orabooks-purchase-report'); ?>" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left"></i> Back to List
                </a>
            </div>
            
            <!-- Success Message Container -->
            <div id="success-message" class="alert alert-success alert-dismissible fade" role="alert" style="display: none;">
                <strong>Success!</strong> <span id="success-text"></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            
            <form id="purchase-form">
                <input type="hidden" name="action" value="update_purchase">
                <input type="hidden" name="security" value="<?php echo esc_attr($nonce); ?>">
                <input type="hidden" name="purchase_id" value="<?php echo esc_attr($purchase_id); ?>">
                <input type="hidden" name="store_id" value="<?php echo esc_attr($purchase->store_id); ?>">
                
                <!-- Top Section: Purchase Info -->
                <div class="orabooks-box mb-3">
                    <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Purchase Details</h2>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Purchase Code</label>
                            <input type="text" class="form-control" name="purchase_code" id="purchase_code" readonly style="background-color: #f8f9fa;" value="<?php echo esc_attr($purchase->purchase_code); ?>">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Warehouse <span class="text-danger">*</span></label>
                            <select class="form-select" name="warehouse_id" id="warehouse_id" required>
                                <option value="">- Select -</option>
                                <?php foreach ($warehouses as $w): ?>
                                    <option value="<?php echo esc_attr($w->id); ?>" <?php selected($purchase->warehouse_id, $w->id); ?>><?php echo esc_html($w->warehouse_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Supplier <span class="text-danger">*</span></label>
                            <select class="form-select" name="supplier_id" id="supplier_id" required>
                                <option value="">- Select -</option>
                                <?php foreach ($suppliers as $s): ?>
                                    <option value="<?php echo esc_attr($s->id); ?>" <?php selected($purchase->supplier_id, $s->id); ?>><?php echo esc_html($s->supplier_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Reference No.</label>
                            <input type="text" class="form-control" name="reference_no" id="reference_no" value="<?php echo esc_attr($purchase->reference_no); ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Purchase Date</label>
                            <input type="date" class="form-control" name="purchase_date" id="purchase_date" value="<?php echo esc_attr($purchase->purchase_date); ?>">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Purchase Status</label>
                            <select class="form-select" name="purchase_status" id="purchase_status">
                                <option value="Received" <?php selected($purchase->purchase_status, 'Received'); ?>>Received</option>
                                <option value="Pending" <?php selected($purchase->purchase_status, 'Pending'); ?>>Pending</option>
                                <option value="Ordered" <?php selected($purchase->purchase_status, 'Ordered'); ?>>Ordered</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Middle Section: Items Table -->
                <div class="orabooks-box mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 style="font-size: 16px; font-weight: 600; margin: 0;">Items</h2>
                        <button type="button" id="add-blank-row" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-plus"></i> Add Row
                        </button>
                    </div>
                    
                    <div>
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

                <!-- Bottom Section: Calculations & Payment -->
                <div class="row">
                    <!-- Left: Extras & Notes -->
                    <div class="col-md-6">
                        <div class="orabooks-box mb-3" style="height: 100%;">
                            <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Additional Details</h2>
                            
                            <div class="mb-2 d-flex justify-content-between align-items-center p-2 rounded" style="background-color: #eef2f7;">
                                <span class="fw-bold text-dark">Total Quantity:</span>
                                <span id="total_qty_text" class="fw-bold text-primary" style="font-size: 1.2em;">0.00</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Other Charges</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control" name="other_charges_input" id="other_charges_input" value="<?php echo esc_attr($purchase->other_charges_input); ?>">
                                    <select class="form-select" name="other_charges_tax_id" id="other_charges_tax_id" style="max-width: 150px;">
                                        <option value="">- Tax -</option>
                                        <?php foreach ($taxes as $t): ?>
                                            <option value="<?php echo esc_attr($t->id); ?>" data-percent="<?php echo esc_attr($t->tax); ?>" <?php selected($purchase->other_charges_tax_id, $t->id); ?>><?php echo esc_html($t->tax_name . ' (' . $t->tax . '%)'); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Discount to All</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control" id="discount_to_all_input" name="discount_to_all_input" value="<?php echo esc_attr($purchase->discount_to_all_input); ?>">
                                    <select class="form-select" id="discount_to_all_type" name="discount_to_all_type" style="max-width: 150px;">
                                        <option value="Percentage" <?php selected($purchase->discount_to_all_type, 'Percentage'); ?>>Per%</option>
                                        <option value="Fixed" <?php selected($purchase->discount_to_all_type, 'Fixed'); ?>>Fixed</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Purchase Note</label>
                                <textarea class="form-control" name="purchase_note" id="purchase_note" rows="3" placeholder="Add a note for this purchase..."><?php echo esc_textarea($purchase->purchase_note); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right: Totals & Payment -->
                    <div class="col-md-6">
                        <div class="orabooks-box mb-3">
                            <h2 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Payment & Totals</h2>
                            
                            <table class="table table-borderless mb-4">
                                <tbody>
                                    <tr><td class="text-muted">Subtotal</td><td class="text-end fw-bold"><span id="subtotal_text">0.00</span></td></tr>
                                    <tr><td class="text-muted">Other Charges</td><td class="text-end fw-bold"><span id="other_charges_text">0.00</span></td></tr>
                                    <tr><td class="text-muted">Discount on All</td><td class="text-end fw-bold text-danger">- <span id="discount_all_text">0.00</span></td></tr>
                                    <tr><td class="text-muted">Tax Total</td><td class="text-end fw-bold"><span id="tax_total_text">0.00</span></td></tr>
                                    <tr><td class="text-muted">Round Off</td><td class="text-end fw-bold"><span id="round_off_text">0.00</span></td></tr>
                                    <tr style="border-top: 2px solid #eee;">
                                        <td class="fw-bold" style="font-size: 1.2em; padding-top: 15px;">Grand Total</td>
                                        <td class="text-end fw-bold text-success" style="font-size: 1.4em; padding-top: 15px;"><span id="grand_total_text">0.00</span></td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="p-3 rounded mb-3" style="background-color: #f8f9fa; border: 1px solid #e9ecef;">
                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-wallet"></i> Make Payment</h6>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Payment Type</label>
                                        <select class="form-select form-select-sm" id="payment_type_id" name="payment_type_id">
                                            <option value="">- Select -</option>
                                            <?php foreach ($payment_types as $pt): ?>
                                                <option value="<?php echo esc_attr($pt->id); ?>" <?php if($payment_data) selected($payment_data->payment_type, $pt->id); ?>><?php echo esc_html($pt->payment_type); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Amount</label>
                                        <input type="number" step="0.01" name="payment_amount" id="payment_amount" class="form-control form-control-sm" value="<?php echo $payment_data ? esc_attr($payment_data->payment) : '0'; ?>">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small text-muted">Account</label>
                                        <select class="form-select form-select-sm" id="account_id" name="account_id">
                                            <option value="">- Select -</option>
                                            <?php foreach ($accounts as $a): ?>
                                                <option value="<?php echo esc_attr($a->id); ?>" <?php if($payment_data) selected($payment_data->account_id, $a->id); ?>><?php echo esc_html($a->account_name); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small text-muted">Payment Note</label>
                                        <textarea class="form-control form-control-sm" name="payment_note" id="payment_note" rows="1"><?php echo $payment_data ? esc_textarea($payment_data->payment_note) : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="save-purchase" class="btn btn-success w-100 py-2 fw-bold" style="font-size: 16px;">
                                <i class="fa-solid fa-save"></i> Update Purchase
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>

        <style>
            /* small custom styles */
            #items-table .select2-container { width:100% !important; }
            .select2-container--default .select2-selection--single { height: calc(1.5em + .75rem + 2px); padding: .375rem .75rem; }
            .table .form-control { min-height: 36px; }
            .qty-group { display: flex; align-items: center; }
            .qty-btn { cursor: pointer; padding: 0 10px; background: #eee; border: 1px solid #ccc; user-select: none; }
            .qty-btn:hover { background: #ddd; }
            
            /* Decorate Table Header */
            #items-table thead th {
                background-color: #007cba;
                color: #fff;
                vertical-align: middle;
                border-bottom: none;
            }
            #items-table thead tr {
                border-radius: 4px 4px 0 0;
            }
        </style>

        <script>
        (function($){
            const ajaxurl = '<?php echo admin_url("admin-ajax.php"); ?>';
            const nonce = '<?php echo esc_js($nonce); ?>';

            function fmt(v){ return parseFloat(v||0).toFixed(2); }
            function toFloat(v){ return Number((v||0).toString().replace(/,/g,'')) || 0; }

            // add a row given an item object (item may be from DB or custom)
            function addItemRow(item){
                const id = item.id ?? ('b' + Date.now());
                // build row HTML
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
                row.append(`<td><input type="text" readonly class="form-control form-control-sm row-tax-amt" value="0.00"></td>`);
                row.append(`<td><input type="text" readonly class="form-control form-control-sm row-total" value="0.00"></td>`);
                row.append(`<td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row">x</button></td>`);

                // append
                $('#items-tbody').append(row);

                // initialize select2 for this row's item-select
                const sel = row.find('.item-select');
                sel.select2({
                    placeholder: 'Select item',
                    allowClear: true,
                    ajax: {
                        url: ajaxurl,
                        dataType: 'json',
                        type: 'POST',
                        delay: 250,
                        data: function(params){ return { action: 'search_items', term: params.term, security: nonce }; },
                        processResults: function(data){
                            if (!data.success) return { results: [] };
                            return {
                                results: data.data.map(function(i){ return { id: i.id, text: i.item_name + ' | ' + (i.item_code||i.sku||''), data: i }; })
                            };
                        }
                    }
                });

                // if item has data, set selected option
                if (item.id || item.item_id) {
                    const itemId = item.id || item.item_id;
                    const itemName = item.item_name || 'Item';
                    // create new option and select it
                    const option = new Option(itemName + ' | ' + (item.item_code||item.sku||''), itemId, true, true);
                    option.data = item; // attach
                    sel.append(option).trigger('change');
                    sel.trigger({
                        type: 'select2:select',
                        params: { data: item }
                    });
                } else {
                    // if custom blank item, set placeholder text
                    sel.append(new Option(item.item_name || 'Custom item', '', false, false));
                }

                // bind events
                row.find('.row-qty, .row-price, .row-discount, .row-tax').on('input', recalc);
                row.find('.remove-row').on('click', function(){ $(this).closest('tr').remove(); recalc(); });
                
                // Qty buttons logic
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

                // when select2 item chosen, update row metadata (price/tax)
                sel.on('select2:select', function(e){
                    const data = e.params.data.data || null;
                    if (!data) return;
                    // set hidden item id
                    $(this).closest('td').find('input[type=hidden][name^="items"]').val(data.id);
                    // set price, tax
                    row.find('.row-price').val(fmt(data.price || 0));
                    row.find('.row-tax').val(fmt(data.tax_percent || 0));
                    row.find('.item-meta').text(data.item_code || data.sku || '');
                    recalc();
                });

                // clear selects remove hidden id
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

            // top autocomplete (search by name/code/sku). Adds new row on selection.
            function initAutocomplete(){
                $('#item-autocomplete').autocomplete({
                    source: function(request, response){
                        $.post(ajaxurl, { action: 'search_items', term: request.term, security: nonce }, function(res){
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

            // add blank row -> item-select (select2) will let user choose item or leave empty and edit fields
            $('#add-blank-row').on('click', function(){
                addItemRow({ id: null, item_name: '', price: 0, tax_percent: 0 });
            });

            // recalc totals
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
                
                // other charges
                const other_charges = toFloat($('#other_charges_input').val());
                let other_tax_amt = 0;
                const other_tax_sel = $('#other_charges_tax_id option:selected');
                if (other_tax_sel.length) {
                    const pct = toFloat(other_tax_sel.data('percent'));
                    other_tax_amt = (other_charges * pct) / 100;
                }
                
                // discount to all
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

            // collect items and submit via AJAX
            function collectAndSubmit(){
                if (!$('#warehouse_id').val()) { alert('Select warehouse'); return; }
                if (!$('#supplier_id').val()) { alert('Select supplier'); return; }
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
                    action: 'update_purchase',
                    purchase_id: $('input[name="purchase_id"]').val(),
                    security: nonce,
                    store_id: $('input[name="store_id"]').val(),
                    warehouse_id: $('#warehouse_id').val(),
                    purchase_code: $('#purchase_code').val(),
                    reference_no: $('#reference_no').val(),
                    purchase_date: $('#purchase_date').val(),
                    purchase_status: $('#purchase_status').val(),
                    supplier_id: $('#supplier_id').val(),
                    other_charges_input: toFloat($('#other_charges_input').val()),
                    other_charges_tax_id: $('#other_charges_tax_id').val(),
                    discount_to_all_input: toFloat($('#discount_to_all_input').val()),
                    discount_to_all_type: $('#discount_to_all_type').val(),
                    subtotal: toFloat($('#subtotal_text').text()),
                    tax_total: toFloat($('#tax_total_text').text()),
                    round_off: toFloat($('#round_off_text').text()),
                    grand_total: toFloat($('#grand_total_text').text()),
                    purchase_note: $('#purchase_note').val(),
                    payment_type_id: $('#payment_type_id').val(),
                    payment_amount: toFloat($('#payment_amount').val()),
                    payment_note: $('#payment_note').val(),
                    account_id: $('#account_id').val(),
                    items_json: JSON.stringify(items)
                };

                $('#save-purchase').prop('disabled', true).text('Saving...');
                $.post(ajaxurl, payload, function(res){
                    if (res.success) {
                        // Show success message
                        $('#success-text').text(res.data.message || 'Purchase updated successfully!');
                        $('#success-message').show().addClass('show');
                        
                        // Scroll to top to show message
                        $('html, body').animate({ scrollTop: 0 }, 'slow');
                        
                        // Reload page after 2 seconds
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        alert('❌ ' + (res.data || 'Failed to update purchase.'));
                    }
                }, 'json').fail(function(xhr){
                    alert('AJAX error: ' + xhr.statusText);
                }).always(function(){
                    $('#save-purchase').prop('disabled', false).text('Update Purchase');
                });
            }

            // init on DOM ready
            $(function(){
                // init autocomplete + select2
                initAutocomplete();

                // init select2 default transport for any existing item-select fields (none initially)
                $(document).on('focus', '.item-select', function(){
                    if (!$(this).data('select2')) {
                        $(this).select2({
                            placeholder: 'Select item',
                            allowClear: true,
                            ajax: {
                                url: ajaxurl,
                                dataType: 'json',
                                type: 'POST',
                                delay: 250,
                                data: function(params){ return { action: 'search_items', term: params.term, security: nonce }; },
                                processResults: function(data){
                                    if (!data.success) return { results: [] };
                                    return { results: data.data.map(function(i){ return { id: i.id, text: i.item_name + ' | ' + (i.item_code||i.sku||''), data: i }; }) };
                                }
                            }
                        });
                    }
                });

                // Load existing items
                const existingItems = <?php echo json_encode($purchase_items); ?>;
                console.log('Existing items to load:', existingItems);
                
                if (existingItems && existingItems.length > 0) {
                    console.log('Loading', existingItems.length, 'items');
                    existingItems.forEach(item => {
                        console.log('Adding item:', item);
                        addItemRow({
                            id: item.item_id,
                            item_name: item.item_name,
                            item_code: item.item_code,
                            sku: item.sku,
                            price: item.price,
                            qty: item.qty,
                            discount: item.discount,
                            tax_amt: item.tax_amt,
                            tax_percent: item.tax_percent
                        });
                    });
                } else {
                    console.log('No existing items found, adding blank row');
                    $('#add-blank-row').trigger('click');
                }
                
                // events
                $('#other_charges_input, #other_charges_tax_id, #discount_to_all_input, #discount_to_all_type').on('input change', recalc);
                $('#save-purchase').on('click', collectAndSubmit);
            });

        })(jQuery);
        </script>

        <?php
    }
}

/* ============================================
   AJAX Handler for Update Purchase
   ============================================ */

// Update purchase
add_action('wp_ajax_update_purchase', function(){
    check_ajax_referer('purchase_action_nonce', 'security');
    if (!current_user_can('edit_posts')) wp_send_json_error('Unauthorized');
    
    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_purchase';
    
    $purchase_id = intval($_POST['purchase_id'] ?? 0);
    if (!$purchase_id) wp_send_json_error('Invalid purchase ID');
    
    $warehouse_id = intval($_POST['warehouse_id'] ?? 0);
    $supplier_id  = intval($_POST['supplier_id'] ?? 0);
    if (!$warehouse_id || !$supplier_id) wp_send_json_error('Warehouse and Supplier required');

    $items_json = wp_kses_post($_POST['items_json'] ?? '[]');
    $data = [
        'warehouse_id'      => $warehouse_id,
        'reference_no'      => sanitize_text_field($_POST['reference_no'] ?? ''),
        'purchase_date'     => sanitize_text_field($_POST['purchase_date'] ?? current_time('Y-m-d')),
        'purchase_status'   => sanitize_text_field($_POST['purchase_status'] ?? 'Received'),
        'supplier_id'       => $supplier_id,
        'other_charges_input'   => floatval($_POST['other_charges_input'] ?? 0),
        'other_charges_tax_id'  => intval($_POST['other_charges_tax_id'] ?? 0),
        'discount_to_all_input' => floatval($_POST['discount_to_all_input'] ?? 0),
        'discount_to_all_type'  => sanitize_text_field($_POST['discount_to_all_type'] ?? 'Percentage'),
        'subtotal'              => floatval($_POST['subtotal'] ?? 0),
        'round_off'             => floatval($_POST['round_off'] ?? 0),
        'grand_total'           => floatval($_POST['grand_total'] ?? 0),
        'purchase_note'         => sanitize_textarea_field($_POST['purchase_note'] ?? ''),
        'paid_amount'           => floatval($_POST['payment_amount'] ?? 0),
    ];
    
    // Update payment_status based on paid_amount
    if ($data['paid_amount'] > 0) {
        if ($data['paid_amount'] >= $data['grand_total']) {
            $data['payment_status'] = 'Paid';
        } else {
            $data['payment_status'] = 'Partial';
        }
    } else {
        $data['payment_status'] = 'Unpaid';
    }
    
    $updated = $wpdb->update($table, $data, ['id' => $purchase_id]);
    
    // Delete existing purchase items
    $wpdb->delete($wpdb->prefix . 'orabooks_db_purchaseitems', ['purchase_id' => $purchase_id]);
    
    // Insert new purchase items
    $items = json_decode(stripslashes($_POST['items_json']), true);
    $items_inserted = true;
    if (is_array($items) && count($items) > 0) {
        foreach ($items as $item) {
            $item_data = [
                'store_id' => intval($_POST['store_id'] ?? 1),
'purchase_id' => $purchase_id,
                'purchase_status' => $data['purchase_status'],
                'item_id' => intval($item['item_id'] ?? 0),
                'purchase_qty' => floatval($item['qty'] ?? 0),
                'price_per_unit' => floatval($item['unit_price'] ?? 0),
                'tax_amt' => floatval($item['tax_amt'] ?? 0),
                'tax_id' => 0,
                'discount_type' => 'Fixed',
                'discount_input' => floatval($item['discount'] ?? 0),
                'discount_amt' => floatval($item['discount'] ?? 0),
                'unit_total_cost' => floatval($item['unit_price'] ?? 0) * floatval($item['qty'] ?? 0),
                'total_cost' => floatval($item['total'] ?? 0),
                'status' => 1
            ];
            $result = $wpdb->insert($wpdb->prefix . 'orabooks_db_purchaseitems', $item_data);
            if (!$result) {
                $items_inserted = false;
            }
        }
    }
    
    // Handle payment updates if payment amount is provided
    $payinserted = true;
    if (isset($_POST['payment_amount']) && floatval($_POST['payment_amount']) > 0) {
        // Delete existing payments for this purchase
        $wpdb->delete($wpdb->prefix . 'orabooks_db_purchasepayments', ['purchase_id' => $purchase_id]);
        
        // Insert new payment
        $created_by = get_current_user_id();
        $system_ip = sanitize_text_field(getHostByName(getHostName()));
        
        $paydata = [
            'store_id'      => intval($_POST['store_id'] ?? 1),
            'purchase_id'   => $purchase_id,
            'supplier_id'   => $supplier_id,
            'payment_date'  => $data['purchase_date'],
            'payment_type'  => intval($_POST['payment_type_id'] ?? 0),
            'payment'       => floatval($_POST['payment_amount'] ?? 0),
            'payment_note'  => sanitize_textarea_field($_POST['payment_note'] ?? ''),
            'system_ip'     => $system_ip,
            'system_name'   => php_uname('n'),
            'created_time'  => current_time('H:i:s'),
            'created_date'  => current_time('Y-m-d'),
            'created_by'    => $created_by,
            'status'        => 1,
            'account_id'    => intval($_POST['account_id'] ?? 0)
        ];
        $payinserted = $wpdb->insert($wpdb->prefix . 'orabooks_db_purchasepayments', $paydata);
    }
    
    if ($updated !== false && $items_inserted && $payinserted) {
        wp_send_json_success(['message' => 'Purchase updated successfully', 'purchase_id' => $purchase_id]);
    } else {
        wp_send_json_error('DB update failed: ' . $wpdb->last_error);
    }
});
