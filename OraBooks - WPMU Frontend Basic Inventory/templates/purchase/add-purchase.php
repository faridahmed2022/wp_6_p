<?php
if (!defined('ABSPATH')) exit;

global $wpdb;

// Fetch Dropdown Data
$warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY id ASC");
$suppliers  = $wpdb->get_results("SELECT id, supplier_name FROM {$wpdb->prefix}orabooks_db_suppliers ORDER BY id ASC");
$payment_types = $wpdb->get_results("SELECT id, payment_type FROM {$wpdb->prefix}orabooks_db_paymenttypes ORDER BY id ASC");
$accounts = $wpdb->get_results("SELECT id, account_name FROM {$wpdb->prefix}orabooks_ac_accounts ORDER BY id ASC"); 
$taxes = $wpdb->get_results("SELECT id, tax_name, tax FROM {$wpdb->prefix}orabooks_db_tax WHERE status=1 ORDER BY id ASC");

$nonce = wp_create_nonce('frontend_ajax_nonce');
?>

<style>
.ui-autocomplete {
    z-index: 9999 !important;
    max-height: 300px;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 5px 0;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}
.ui-menu-item {
    padding: 8px 12px;
    cursor: pointer;
    font-size: 14px;
    color: #1e293b;
}
.ui-state-active, .ui-widget-content .ui-state-active {
    background: #eff6ff !important;
    border: none !important;
    color: #2563eb !important;
    margin: 0 !important;
}
</style>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mr-4 shadow-sm">
                <i class="fa-solid fa-cart-plus text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">New Purchase</h1>
                <p class="text-sm text-gray-500 mt-1">Create a new purchase record</p>
            </div>
        </div>
        <a href="?view=view-purchase" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-xl hover:from-indigo-700 hover:to-violet-700 transition-all font-bold text-xs uppercase tracking-widest shadow-lg shadow-indigo-200 hover:shadow-indigo-300 active:scale-95">
            <i class="fa-solid fa-arrow-left-long mr-2"></i> Back to List
        </a>
    </div>

    <form id="purchase-form" class="space-y-6">
        <input type="hidden" name="action" value="insert_purchase">
        <input type="hidden" name="security" value="<?php echo esc_attr($nonce); ?>">
        <input type="hidden" name="store_id" value="1">

        <!-- Top Section: Purchase Info -->
        <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fa-solid fa-file-invoice-dollar mr-2 text-blue-600"></i> Purchase Details
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Code</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-blue-500 pointer-events-none">
                            <!-- <i class="fa-solid fa-hashtag"></i> -->
                        </span>
                        <input type="text" name="purchase_code" id="purchase_code" readonly class="pl-12 w-full rounded-lg border-gray-400 bg-gray-50 text-gray-700 cursor-not-allowed focus:ring-blue-500 focus:border-blue-500 shadow-sm border py-2" placeholder="Generating...">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Warehouse <span class="text-red-500">*</span>
                    </label>
                    <select name="warehouse_id" id="warehouse_id" required class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                        <option value="">- Select Warehouse -</option>
                        <?php foreach ($warehouses as $w): ?>
                            <option value="<?php echo esc_attr($w->id); ?>"><?php echo esc_html($w->warehouse_name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Supplier <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-2">
                        <select name="supplier_id" id="supplier_id" required class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                            <option value="">- Select Supplier -</option>
                            <?php foreach ($suppliers as $s): ?>
                                <option value="<?php echo esc_attr($s->id); ?>"><?php echo esc_html($s->supplier_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" class="min-h-[25px] px-1.5 py-0.5 md:px-3 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 border border-blue-200 transition-colors text-[10px] md:text-base flex-shrink-0" title="Add New Supplier" onclick="openSupplierModal()">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Reference No.</label>
                    <input type="text" name="reference_no" id="reference_no" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2" placeholder="e.g. INV-001">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Date</label>
                    <input type="date" name="purchase_date" id="purchase_date" value="<?php echo date('Y-m-d'); ?>" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2">
                </div>
                
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="purchase_status" id="purchase_status" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm py-2">
                        <option value="Received">Received</option>
                        <option value="Pending">Pending</option>
                        <option value="Ordered">Ordered</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Middle Section: Items Table -->
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
            <div class="p-4 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex-1 flex items-center gap-4 w-full">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center whitespace-nowrap">
                        <i class="fa-solid fa-box mr-2 text-blue-600"></i> Items
                    </h2>
                    <div class="w-full max-w-xl relative flex gap-2">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <!-- <i class="fa-solid fa-search text-blue-400"></i> -->
                            </div>
                            <input type="text" id="item-autocomplete" class="flex-1 block w-full rounded-none rounded-r-lg border-gray-300 leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 sm:text-sm h-11 px-3 py-2" placeholder="Search items by name, code or SKU...">
                        </div>
                        <button type="button" onclick="openItemModal()" class="w-12 h-11 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 border border-blue-200 transition-colors flex items-center justify-center flex-shrink-0" title="Add New Item">
                            <i class="fa-solid fa-plus-circle text-lg"></i>
                        </button>
                    </div>
                </div>
                <button type="button" id="add-new-row" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium flex items-center shadow-sm">
                    <i class="fa-solid fa-plus mr-2"></i> Add Row
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="items-table">
                    <thead>
                        <tr class="bg-indigo-600 text-white text-sm uppercase tracking-wider">
                            <th class="p-3 font-semibold border-b w-1/3">Item Name</th>
                            <th class="p-3 font-semibold border-b w-24 text-center">Stock</th>
                            <th class="p-3 font-semibold border-b w-32">Qty</th>
                            <th class="p-3 font-semibold border-b w-32">Unit Cost</th>
                            <th class="p-3 font-semibold border-b w-24">Discount</th>
                            <th class="p-3 font-semibold border-b w-24">Tax %</th>
                            <th class="p-3 font-semibold border-b w-24">Tax Amt</th>
                            <th class="p-3 font-semibold border-b w-32">Total</th>
                            <th class="p-3 font-semibold border-b w-16 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="items-tbody" class="divide-y divide-gray-100">
                        <!-- rows -->
                         <tr id="empty-row-msg">
                            <td colspan="9" class="p-8 text-center text-gray-400">
                                <i class="fa-solid fa-cart-plus text-4xl mb-3 block opacity-20"></i>
                                Search and select items to add them to the purchase list
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bottom Section: Calculations & Payment -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
             <!-- Left: Extras & Notes -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200 h-full">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Additional Details</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Other Charges</label>
                        <div class="flex rounded-md shadow-sm overflow-hidden border border-gray-300">
                            <input type="number" step="0.01" name="other_charges_input" id="other_charges_input" value="" placeholder="0.00" class="w-[60%] border-0 focus:ring-0 focus:border-0 rounded-l-lg border-r border-gray-200 py-2">
                            <select name="other_charges_tax_id" id="other_charges_tax_id" class="w-[40%] border-0 focus:ring-0 focus:border-0 bg-gray-50 text-sm py-2">
                                <option value="">No Tax</option>
                                <?php foreach ($taxes as $t): ?>
                                    <option value="<?php echo esc_attr($t->id); ?>" data-percent="<?php echo esc_attr($t->tax); ?>"><?php echo esc_html($t->tax_name . ' (' . $t->tax . '%)'); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount to All</label>
                        <div class="flex rounded-md shadow-sm overflow-hidden border border-gray-300">
                            <input type="number" step="0.01" id="discount_to_all_input" name="discount_to_all_input" value="" placeholder="0.00" class="w-[60%] border-0 focus:ring-0 focus:border-0 rounded-l-lg border-r border-gray-200 py-2">
                            <select id="discount_to_all_type" name="discount_to_all_type" class="w-[40%] border-0 focus:ring-0 focus:border-0 bg-gray-50 text-sm py-2">
                                <option value="Percentage">Percentage %</option>
                                <option value="Fixed">Fixed Amount</option>
                            </select>
                        </div>
                    </div>
                
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Purchase Note</label>
                        <textarea name="purchase_note" id="purchase_note" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm" placeholder="Add a note..."></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Right: Totals & Payment -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200 h-full">
                 <h2 class="text-lg font-semibold text-gray-800 mb-4">Payment & Totals</h2>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-bold text-gray-800" id="subtotal_text">0.00</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Other Charges</span>
                        <span class="font-bold text-gray-800" id="other_charges_text">0.00</span>
                    </div>
                    <div class="flex justify-between text-sm text-red-600">
                        <span>Discount on All</span>
                        <span class="font-bold">- <span id="discount_all_text">0.00</span></span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Tax Total</span>
                        <span class="font-bold text-gray-800" id="tax_total_text">0.00</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Round Off</span>
                        <span class="font-bold text-gray-800" id="round_off_text">0.00</span>
                    </div>
                    <div class="border-t border-gray-300 pt-3 flex justify-between text-lg font-bold text-gray-900 items-end">
                        <span>Grand Total</span>
                        <span class="text-2xl text-green-600" id="grand_total_text">0.00</span>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-lg border border-blue-100 shadow-sm mb-4">
                    <h3 class="text-sm font-semibold text-blue-800 mb-3 flex items-center">
                        <i class="fa-solid fa-wallet mr-2"></i> Make Payment
                    </h3>
                    <div class="grid grid-cols-2 gap-3 mb-3">
                         <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Payment Type</label>
                            <select id="payment_type_id" name="payment_type_id" class="w-full rounded border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500 h-[38px]">
                                <option value="">- Select -</option>
                                <?php foreach ($payment_types as $pt): ?>
                                    <option value="<?php echo esc_attr($pt->id); ?>"><?php echo esc_html($pt->payment_type); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Paid Amount</label>
                            <input type="number" step="0.01" name="payment_amount" id="payment_amount" value="" placeholder="0.00" class="w-full rounded border-2 border-blue-300 text-sm focus:ring-blue-500 focus:border-blue-500 h-[38px] font-bold text-blue-700">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Account</label>
                             <select id="account_id" name="account_id" class="w-full rounded border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">- Select -</option>
                                <?php foreach ($accounts as $a): ?>
                                    <option value="<?php echo esc_attr($a->id); ?>"><?php echo esc_html($a->account_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Payment Note</label>
                            <input type="text" name="payment_note" id="payment_note" class="w-full rounded border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500 h-[38px]" placeholder="Note...">
                        </div>
                    </div>
                </div>

                <button type="button" id="save-purchase" class="w-full py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all font-bold text-lg shadow-md flex justify-center items-center">
                    <i class="fa-solid fa-check-circle mr-2"></i> Save Purchase
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Template for Row (Hidden) -->
<template id="row-template">
    <tr class="bg-white border-b hover:bg-gray-50 transition-colors" data-item-id="">
        <td class="p-3">
            <input type="hidden" name="items[][item_id]" class="row-item-id">
            <div class="relative group">
                <input type="text" class="w-full border-gray-300 rounded-md text-sm row-item-search" placeholder="Search item...">
                <div class="flex items-center gap-2">
                    <div class="flex-1">
                        <div class="font-medium text-gray-800 row-name hidden"></div>
                        <div class="text-xs text-gray-500 row-code hidden"></div>
                    </div>
                    <button type="button" class="change-item hidden text-blue-500 hover:text-blue-700 text-xs font-bold uppercase tracking-tighter" title="Change Item">
                        <i class="fa-solid fa-sync"></i>
                    </button>
                </div>
            </div>
        </td>
        <td class="p-3 text-center">
            <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-medium row-stock">0</span>
        </td>
        <td class="p-3">
            <div class="flex items-center">
                <button type="button" class="qty-dec w-6 h-8 bg-gray-200 hover:bg-gray-300 rounded-l flex items-center justify-center text-gray-600">-</button>
                <input type="number" min="0.01" step="0.01" class="w-16 h-8 border-y border-gray-300 text-center text-sm row-qty focus:ring-0 focus:outline-none" value="1">
                <button type="button" class="qty-inc w-6 h-8 bg-gray-200 hover:bg-gray-300 rounded-r flex items-center justify-center text-gray-600">+</button>
            </div>
        </td>
        <td class="p-3">
             <input type="number" step="0.01" class="w-24 rounded border-gray-300 text-sm row-price" value="0.00">
        </td>
        <td class="p-3">
            <input type="number" step="0.01" class="w-20 rounded border-gray-300 text-sm row-discount" value="0.00">
        </td>
        <td class="p-3">
            <input type="number" step="0.01" class="w-16 rounded border-gray-300 text-sm row-tax" value="0" readonly tabindex="-1">
        </td>
         <td class="p-3">
            <input type="text" class="w-20 rounded border-gray-300 bg-gray-50 text-sm row-tax-amt cursor-default" value="0.00" readonly tabindex="-1">
        </td>
        <td class="p-3 font-medium text-gray-900">
             <input type="text" class="w-24 rounded border-gray-300 bg-gray-50 text-sm font-semibold row-total cursor-default" value="0.00" readonly tabindex="-1">
        </td>
        <td class="p-3 text-center">
            <button type="button" class="text-red-500 hover:text-red-700 p-2 remove-row" title="Remove Item">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

<script>
jQuery(document).ready(function($) {
    const ajaxurl = '<?php echo admin_url("admin-ajax.php"); ?>';
    const nonce = '<?php echo esc_js($nonce); ?>';

    function fmt(v){ return parseFloat(v||0).toFixed(2); }
    function toFloat(v){ return Number((v||0).toString().replace(/,/g,'')) || 0; }

    // Init Select2
    $('#warehouse_id, #supplier_id, #payment_type_id, #account_id').select2({ width: '100%' });

    // Generate Code
    function generateCode(){
        $.post(ajaxurl, { action: 'generate_purchase_code', security: nonce }, function(res){
            if (res.success) $('#purchase_code').val(res.data.code);
        }, 'json');
    }
    generateCode();

    // Autocomplete for main search
    $('#item-autocomplete').autocomplete({
        source: function(request, response){
            $.post(ajaxurl, { action: 'search_purchase_items', term: request.term, security: nonce }, function(res){
                if (res.success) {
                    response(res.data.map(function(i){ return { label: i.item_name + ' (' + (i.item_code||i.sku||'') + ') - Stock: ' + i.stock, value: i.item_name, data: i }; }));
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

    // Add New Row Button
    $('#add-new-row').on('click', function(){
        addItemRow(null);
    });

    // Add Row
    function addItemRow(item) {
        $('#empty-row-msg').hide();
        const tpl = document.getElementById('row-template');
        const clone = tpl.content.cloneNode(true);
        const row = $(clone.children).filter('tr').first();
        if (!row.length) return;

        if (item) {
            populateRow(row, item);
        }

        $('#items-tbody').append(row);
        
        // Init row autocomplete
        row.find('.row-item-search').autocomplete({
            source: function(request, response){
                $.post(ajaxurl, { action: 'search_purchase_items', term: request.term, security: nonce }, function(res){
                    if (res.success) {
                        response(res.data.map(function(i){ return { label: i.item_name + ' (' + (i.item_code||i.sku||'') + ') - Stock: ' + i.stock, value: i.item_name, data: i }; }));
                    } else response([]);
                }, 'json');
            },
            minLength: 1,
            select: function(evt, ui){
                populateRow(row, ui.item.data);
                return false;
            }
        });

        // Change Item button logic
        row.find('.change-item').on('click', function(){
            $(this).addClass('hidden');
            row.find('.row-name, .row-code').addClass('hidden');
            row.find('.row-item-search').removeClass('hidden').val('').focus();
        });

        recalc();
        
        // Bind events
        row.find('.qty-inc').on('click', function(){
            const input = $(this).prev('input');
            input.val(parseFloat(input.val()||0) + 1).trigger('input');
        });
        row.find('.qty-dec').on('click', function(){
            const input = $(this).next('input');
            const v = parseFloat(input.val()||0);
            if(v > 1) input.val(v - 1).trigger('input');
        });
        row.find('input').on('input', recalc);
        row.find('.remove-row').on('click', function(){
            $(this).closest('tr').remove();
            if($('#items-tbody tr:not(#empty-row-msg)').length === 0) $('#empty-row-msg').show();
            recalc();
        });
    }

    function populateRow(row, item) {
        row.attr('data-item-id', item.id);
        row.find('.row-item-id').val(item.id);
        row.find('.row-name').text(item.item_name).removeClass('hidden');
        row.find('.row-code').text(item.item_code || item.sku || '').removeClass('hidden');
        row.find('.change-item').removeClass('hidden');
        row.find('.row-item-search').addClass('hidden');
        row.find('.row-stock').text(item.stock || '0');
        row.find('.row-price').val(item.purchase_price || item.cost || 0);
        row.find('.row-tax').val(item.tax_percent || 0);
        recalc();
    }

    // Calculation
    function recalc(){
        let subtotal = 0, tax_total = 0;

        $('#items-tbody tr:not(#empty-row-msg)').each(function(){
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
        });
        
        // Other charges
        const other_charges = toFloat($('#other_charges_input').val());
        let other_tax_amt = 0;
        const other_tax_sel = $('#other_charges_tax_id option:selected');
        if (other_tax_sel.val()) {
            const pct = toFloat(other_tax_sel.data('percent'));
            other_tax_amt = (other_charges * pct) / 100;
        }
        
        // Discount All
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
    }

    $('#other_charges_input, #other_charges_tax_id, #discount_to_all_input, #discount_to_all_type').on('input change', recalc);

    // Save
    $('#save-purchase').on('click', function(){
        const btn = $(this);
        if (!$('#warehouse_id').val()) { alert('Select warehouse'); return; }
        if (!$('#supplier_id').val()) { alert('Select supplier'); return; }
        if ($('#items-tbody tr:not(#empty-row-msg)').length === 0) { alert('Add at least one item'); return; }

        const items = [];
        $('#items-tbody tr:not(#empty-row-msg)').each(function(){
            const item_id = $(this).find('.row-item-id').val();
            items.push({
                 item_id: item_id,
                 name: $(this).find('.row-name').text(),
                 qty: $(this).find('.row-qty').val(),
                 unit_price: $(this).find('.row-price').val(),
                 discount: $(this).find('.row-discount').val(),
                 tax_percent: $(this).find('.row-tax').val(),
                 tax_amt: $(this).find('.row-tax-amt').val(),
                 total: $(this).find('.row-total').val()
            });
        });

        const payload = {
            action: 'insert_purchase',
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
            // tax_total not explicitly needed by backend but logic calculates it
            round_off: toFloat($('#round_off_text').text()),
            grand_total: toFloat($('#grand_total_text').text()),
            purchase_note: $('#purchase_note').val(),
            payment_type_id: $('#payment_type_id').val(),
            payment_amount: toFloat($('#payment_amount').val()),
            payment_note: $('#payment_note').val(),
            account_id: $('#account_id').val(),
            items_json: JSON.stringify(items)
        };

        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin mr-2"></i> Saving...');
        $.post(ajaxurl, payload, function(res){
            if (res.success) {
                Swal.fire({
                    title: 'Success!',
                    text: 'Purchase record has been saved.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => { 
                    const purchaseId = res.data.purchase_id;
                    window.location.href = '?view=purchase-invoice&id=' + purchaseId;
                });
            } else {
                Swal.fire('Error', res.data || 'Failed to save', 'error');
            }
        }, 'json').always(function(){
            btn.prop('disabled', false).html('<i class="fa-solid fa-check-circle mr-2"></i> Save Purchase');
        });
    });


    // Callback for New Item Modal
    window.onItemAdded = function(item) {
        addItemRow({
            id: item.item_id,
            item_name: item.item_name,
            item_code: item.item_code,
            sku: item.sku,
            stock: 0,
            purchase_price: item.price,
            tax_percent: item.tax_percent
        });
    };
});
</script>

<?php include FRONTEND_INVENTORY_TEMPLATE_PATH . 'modals/modal_supplier.php'; ?>
<?php include FRONTEND_INVENTORY_TEMPLATE_PATH . 'modals/modal_item.php'; ?>
