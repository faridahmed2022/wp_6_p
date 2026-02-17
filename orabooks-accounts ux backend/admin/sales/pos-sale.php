<?php
/**
 * POS Sale Page for OraBooks
 * File: pos-sale.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_POS_Sale {

    public static function render() {
        // Enqueue scripts/styles
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-autocomplete');
        wp_enqueue_script('select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], null, true);
        wp_enqueue_style('select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
        
        global $wpdb;
        $nonce = wp_create_nonce('sales_action_nonce');
        
        // Fetch data for dropdowns
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status=1 ORDER BY id ASC");
        $customers  = $wpdb->get_results("SELECT id, customer_name FROM {$wpdb->prefix}orabooks_db_customers ORDER BY id ASC");
        $payment_types = $wpdb->get_results("SELECT id, payment_type FROM {$wpdb->prefix}orabooks_db_paymenttypes ORDER BY id ASC");
        $accounts = $wpdb->get_results("SELECT id, account_name FROM {$wpdb->prefix}orabooks_ac_accounts ORDER BY id ASC");
        $categories = $wpdb->get_results("SELECT id, category_name FROM {$wpdb->prefix}orabooks_db_category WHERE status=1 ORDER BY category_name ASC");
        $brands = $wpdb->get_results("SELECT id, brand_name FROM {$wpdb->prefix}orabooks_db_brands WHERE status=1 ORDER BY brand_name ASC");
        
        // Default values
        $default_warehouse = $warehouses[0]->id ?? '';
        $default_customer = $customers[0]->id ?? '';
        
        ?>
        <div class="wrap orabooks-wrap pos-container">
            <div class="pos-layout">
                <!-- LEFT COLUMN: Cart & Checkout -->
                <div class="pos-left">
                    <!-- Header: Warehouse, Invoice, Customer, Search -->
                    <div class="pos-header">
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="small text-muted fw-bold">Warehouse</label>
                                <select class="form-select form-select-sm" id="pos-warehouse">
                                    <?php foreach ($warehouses as $w): ?>
                                        <option value="<?php echo esc_attr($w->id); ?>" <?php selected($default_warehouse, $w->id); ?>><?php echo esc_html($w->warehouse_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small text-muted fw-bold">Invoice No</label>
                                <input type="text" class="form-control form-control-sm" id="pos-invoice-no" readonly style="background-color: #e9ecef;">
                            </div>
                        </div>
                        <div class="row g-2 mb-0">
                            <div class="col-6">
                                <label class="small text-muted fw-bold">Customer</label>
                                <select class="form-select form-select-sm" id="pos-customer">
                                    <option value="">Select Customer</option>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?php echo esc_attr($c->id); ?>" <?php selected($default_customer, $c->id); ?>><?php echo esc_html($c->customer_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small text-muted fw-bold">Search Item</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i class="fa-solid fa-barcode"></i></span>
                                    <input type="text" id="pos-cart-search" class="form-control" placeholder="Scan/Search...">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cart Items Table -->
                    <div class="pos-content">
                        <table class="table table-hover table-sm mb-0" id="pos-cart-table">
                            <thead>
                                <tr>
                                    <th class="ps-2">Item Name</th>
                                    <th class="text-center">Stock</th>
                                    <th class="text-center" style="width: 100px;">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Disc</th>
                                    <th class="text-end">Tax</th>
                                    <th class="text-end pe-2">Subtotal</th>
                                    <th style="width: 20px;"></th>
                                </tr>
                            </thead>
                            <tbody id="pos-cart-tbody">
                                <!-- Cart items go here -->
                                <tr id="empty-cart-msg">
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-cart-shopping fa-2x mb-2 text-light-gray"></i><br>Cart is empty
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Bottom: Totals & Payment -->
                    <div class="pos-footer">
                        <div class="row mb-2" style="font-size: 13px;">
                            <div class="col-6">Quantity: <span class="fw-bold" id="pos-total-qty">0</span></div>
                            <div class="col-6 text-end">Total Amount: <span class="fw-bold" id="pos-subtotal">0.00</span></div>
                            <div class="col-6">Total Discount: <span class="fw-bold text-danger" id="pos-discount">0.00</span></div>
                            <div class="col-6 text-end">Grand Total: <span class="fw-bold text-success" style="font-size: 15px;" id="pos-grand-total">৳ 0.00</span></div>
                        </div>
                        
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <select class="form-select form-select-sm" id="pos-payment-type">
                                    <option value="">Payment Type</option>
                                    <?php foreach ($payment_types as $pt): ?>
                                        <option value="<?php echo esc_attr($pt->id); ?>"><?php echo esc_html($pt->payment_type); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <select class="form-select form-select-sm" id="pos-account">
                                    <option value="">Account</option>
                                    <?php foreach ($accounts as $a): ?>
                                        <option value="<?php echo esc_attr($a->id); ?>"><?php echo esc_html($a->account_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-flex">
                            <button class="btn btn-danger flex-fill btn-sm" id="pos-cancel-btn">Reset</button>
                            <button class="btn btn-success flex-fill fw-bold py-2 btn-sm" id="pos-pay-btn">
                                <i class="fa-solid fa-money-bill-wave"></i> Pay Now
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- RIGHT COLUMN: Product Grid -->
                <div class="pos-right">
                    <!-- Filters -->
                    <div class="pos-header">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <select class="form-select form-select-sm" id="filter-category">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo esc_attr($cat->id); ?>"><?php echo esc_html($cat->category_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select form-select-sm" id="filter-brand">
                                    <option value="">All Brands</option>
                                    <?php foreach ($brands as $b): ?>
                                        <option value="<?php echo esc_attr($b->id); ?>"><?php echo esc_html($b->brand_name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i class="fa-solid fa-search"></i></span>
                                    <input type="text" id="filter-search" class="form-control" placeholder="Search item...">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product Grid -->
                    <div class="pos-content p-3" id="product-grid-container">
                        <div class="row g-2" id="product-grid">
                            <!-- Products will be loaded here via AJAX -->
                            <div class="col-12 text-center py-5 text-muted">
                                <i class="fa-solid fa-spinner fa-spin fa-2x mb-2"></i><br>Loading products...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Reset & Base */
            .pos-container {
                height: calc(100vh - 45px); /* Adjusted height */
                margin: 0; /* Reset margins */
                width: 100%;
                padding: 15px;
                overflow: hidden;
                overflow-x: hidden; /* Force hide horizontal */
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
            }
            #wpcontent { padding-left: 0; }
            #wpfooter { display: none; }
            
            /* Layout */
            .pos-layout {
                display: flex;
                flex: 1;
                overflow: hidden;
                gap: 20px; /* Space between columns */
            }
            
            /* Left Column (Cart) */
            .pos-left {
                width: calc(58.333333% - 10px); /* 7 cols minus half gap */
                display: flex;
                flex-direction: column;
                background: #fff;
                border-right: 1px solid #ddd;
                border-top: 3px solid #007cba; /* Thin top border */
                box-shadow: 0 0 15px rgba(0,0,0,0.1); /* Shadow */
                margin-top: 20px;
                z-index: 10;
            }
            
            /* Right Column (Products) */
            .pos-right {
                width: calc(41.666667% - 10px); /* 5 cols minus half gap */
                display: flex;
                flex-direction: column;
                background: #f4f5f7;
                border-top: 3px solid #007cba; /* Thin top border */
                box-shadow: 0 0 15px rgba(0,0,0,0.1); /* Shadow */
                margin-top: 20px;
                z-index: 5;
            }

            /* Content Areas */
            .pos-header { padding: 10px 15px; background: #f8f9fa; border-bottom: 1px solid #ddd; }
            .pos-content { flex: 1; overflow-y: auto; padding: 0; }
            .pos-footer { padding: 10px 15px; background: #fff; border-top: 1px solid #ddd; }
            
            /* Product Grid */
            .product-card {
                cursor: pointer;
                transition: transform 0.1s, box-shadow 0.1s;
                height: 100%;
                border: 1px solid #e0e0e0;
                background: #fff;
                border-radius: 8px;
                overflow: hidden;
                position: relative;
            }
            .product-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                border-color: #007cba;
            }
            .product-img {
                height: 100px;
                background: #f0f0f1;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #aaa;
                font-size: 2rem;
                overflow: hidden;
            }
            .product-img img { width: 100%; height: 100%; object-fit: cover; }
            .product-info { padding: 8px; text-align: center; }
            .product-title {
                font-size: 12px;
                font-weight: 600;
                margin-bottom: 4px;
                line-height: 1.2;
                height: 28px;
                overflow: hidden;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
            }
            .product-price { color: #007cba; font-weight: bold; font-size: 13px; }
            .product-stock {
                font-size: 10px;
                color: #666;
                position: absolute;
                top: 4px;
                right: 4px;
                background: rgba(255,255,255,0.9);
                padding: 1px 4px;
                border-radius: 3px;
                box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            }
            
            /* Cart Table */
            #pos-cart-table { font-size: 12px; }
            #pos-cart-table th { position: sticky; top: 0; background: #f8f9fa; z-index: 1; }
            .cart-qty-input {
                width: 70px;
                text-align: center;
                border: 1px solid #ddd;
                border-radius: 3px;
                padding: 4px;
                font-size: 13px;
            }
            .cart-remove-btn { color: #dc3545; cursor: pointer; opacity: 0.6; font-size: 12px; }
            .cart-remove-btn:hover { opacity: 1; }
            
            /* Select2 Overrides */
            .select2-container .select2-selection--single { height: 31px !important; }
            .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 31px !important; }
            .select2-container--default .select2-selection--single .select2-selection__arrow { height: 30px !important; }

            /* Responsive */
            @media (max-width: 991px) {
                .pos-container { height: auto; overflow: auto; margin: -10px -10px 0 -10px; }
                .pos-layout { flex-direction: column-reverse; /* Products on top, Cart below? Or standard stacking */ display: block; }
                .pos-left, .pos-right { width: 100%; height: auto; border: none; }
                .pos-left { border-top: 2px solid #ddd; order: 2; } /* Cart at bottom/second */
                .pos-right { order: 1; } /* Products first */
                
                /* Sticky Cart Header on Mobile? */
                .pos-left .pos-header { position: sticky; top: 0; z-index: 100; }
                
                /* Adjust grid */
                .product-img { height: 80px; }
            }
            
            @media (max-width: 767px) {
                /* On very small screens, maybe stack differently */
                .pos-layout { flex-direction: column; } /* Cart first, then products */
                .pos-left { order: 1; border-bottom: 2px solid #ddd; border-top: none; max-height: 50vh; overflow-y: auto; }
                .pos-right { order: 2; }
            }
        </style>

        <script>
        (function($){
            const ajaxurl = '<?php echo admin_url("admin-ajax.php"); ?>';
            const nonce = '<?php echo esc_js($nonce); ?>';
            
            let cart = [];
            let allProducts = []; // Cache products
            
            // --- INIT ---
            $(document).ready(function(){
                $('#pos-customer').select2({ width: '100%' });
                
                // Generate Invoice No
                generateSalesCode();
                
                // Load Products
                loadProducts();
                
                // Filters
                $('#filter-search').on('keyup', function(){ filterProducts(); });
                $('#filter-category, #filter-brand').on('change', function(){ filterProducts(); });
                
                // Add to cart from grid
                $(document).on('click', '.product-card', function(){
                    const product = $(this).data('product');
                    addToCart(product);
                });
                
                // Cart Search (Autocomplete)
                $('#pos-cart-search').autocomplete({
                    source: function(request, response){
                        $.post(ajaxurl, { 
                            action: 'search_sales_items', 
                            term: request.term, 
                            security: nonce 
                        }, function(res){
                            if(res.success){
                                response(res.data.map(p => ({ 
                                    label: p.item_name + ' (' + (p.item_code || '') + ') - ৳' + p.price, 
                                    value: p.item_name, 
                                    data: p 
                                })));
                            } else {
                                response([]);
                            }
                        }, 'json');
                    },
                    minLength: 1,
                    select: function(evt, ui){
                        addToCart(ui.item.data);
                        $(this).val('');
                        return false;
                    }
                });
                
                // Cart interactions
                $(document).on('change', '.cart-qty-input', function(){
                    const idx = $(this).closest('tr').data('idx');
                    const newQty = parseFloat($(this).val()) || 1;
                    updateCartQty(idx, newQty);
                });
                
                $(document).on('click', '.cart-remove-btn', function(){
                    const idx = $(this).closest('tr').data('idx');
                    removeFromCart(idx);
                });

                // Right Side Filter Search (Autocomplete)
                $('#filter-search').autocomplete({
                    source: function(request, response){
                        $.post(ajaxurl, { 
                            action: 'search_sales_items', 
                            term: request.term, 
                            security: nonce 
                        }, function(res){
                            if(res.success){
                                response(res.data.map(p => ({ 
                                    label: p.item_name, 
                                    value: p.item_name, 
                                    data: p 
                                })));
                            } else {
                                response([]);
                            }
                        }, 'json');
                    },
                    minLength: 1,
                    select: function(evt, ui){
                        // When selected, show ONLY this item in the grid
                        renderProducts([ui.item.data]);
                        return false; // Prevent value from being inserted (optional, or let it insert)
                    }
                });
                
                // Pay & Cancel
                $('#pos-pay-btn').on('click', processSale);
                $('#pos-cancel-btn').on('click', function(){
                    if(confirm('Reset POS?')){
                        cart = [];
                        renderCart();
                        generateSalesCode();
                    }
                });
            });
            
            // --- FUNCTIONS ---
            
            function generateSalesCode(){
                $.post(ajaxurl, { action: 'generate_sales_code', security: nonce }, function(res){
                    if (res.success) $('#pos-invoice-no').val(res.data.code);
                }, 'json');
            }
            
            function loadProducts() {
                $.post(ajaxurl, { action: 'search_sales_items', term: '', security: nonce }, function(res){
                    if(res.success) {
                        allProducts = res.data;
                        renderProducts(allProducts);
                    } else {
                        $('#product-grid').html('<div class="col-12 text-center text-danger">Failed to load products.</div>');
                    }
                }, 'json');
            }
            
            function renderProducts(products) {
                const grid = $('#product-grid');
                grid.empty();
                
                if(products.length === 0) {
                    grid.html('<div class="col-12 text-center text-muted">No products found.</div>');
                    return;
                }
                
                products.forEach(p => {
                    let imgHtml = '';
                    if(p.item_image) {
                        imgHtml = `<div class="product-img"><img src="${p.item_image}" alt="${p.item_name}"></div>`;
                    } else {
                        imgHtml = '<div class="product-img"><i class="fa-solid fa-box-open"></i></div>';
                    }
                    
                    const html = `
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="product-card" data-product='${JSON.stringify(p)}'>
                                <div class="product-stock">Qty: ${p.stock || 0}</div>
                                ${imgHtml}
                                <div class="product-info">
                                    <div class="product-title" title="${p.item_name}">${p.item_name}</div>
                                    <div class="product-price">৳ ${parseFloat(p.price).toFixed(2)}</div>
                                </div>
                            </div>
                        </div>
                    `;
                    grid.append(html);
                });
            }
            
            function filterProducts() {
                const term = $('#filter-search').val().toLowerCase();
                const catId = $('#filter-category').val();
                const brandId = $('#filter-brand').val();
                
                const filtered = allProducts.filter(p => {
                    const matchTerm = !term || 
                        p.item_name.toLowerCase().includes(term) || 
                        (p.item_code && p.item_code.toLowerCase().includes(term));
                    
                    const matchCat = !catId || p.category_id == catId;
                    const matchBrand = !brandId || p.brand_id == brandId;
                    
                    return matchTerm && matchCat && matchBrand;
                });
                
                renderProducts(filtered);
            }
            
            function addToCart(product) {
                const existingIdx = cart.findIndex(item => item.id === product.id);
                if(existingIdx >= 0) {
                    cart[existingIdx].qty++;
                } else {
                    cart.push({
                        ...product,
                        qty: 1,
                        discount: 0 // Default discount
                    });
                }
                renderCart();
            }
            
            function updateCartQty(idx, qty) {
                if(qty <= 0) {
                    removeFromCart(idx);
                    return;
                }
                cart[idx].qty = qty;
                renderCart();
            }
            
            function removeFromCart(idx) {
                cart.splice(idx, 1);
                renderCart();
            }
            
            function renderCart() {
                const tbody = $('#pos-cart-tbody');
                tbody.empty();
                
                if(cart.length === 0) {
                    tbody.html(`
                        <tr id="empty-cart-msg">
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-cart-shopping fa-2x mb-2 text-light-gray"></i><br>Cart is empty
                            </td>
                        </tr>
                    `);
                    updateTotals();
                    return;
                }
                
                cart.forEach((item, idx) => {
                    const linePrice = item.qty * item.price;
                    const taxAmt = (linePrice * (item.tax_percent || 0)) / 100;
                    const lineTotal = linePrice + taxAmt - (item.discount || 0);
                    
                    const html = `
                        <tr data-idx="${idx}">
                            <td class="ps-2">
                                <div class="fw-bold text-truncate" style="max-width: 120px;" title="${item.item_name}">${item.item_name}</div>
                            </td>
                            <td class="text-center small text-muted">${item.stock || 0}</td>
                            <td class="text-center">
                                <input type="number" class="cart-qty-input" value="${item.qty}" min="1">
                            </td>
                            <td class="text-end">${parseFloat(item.price).toFixed(2)}</td>
                            <td class="text-end text-muted">0.00</td>
                            <td class="text-end text-muted">${taxAmt.toFixed(2)}</td>
                            <td class="text-end pe-2 fw-bold">${lineTotal.toFixed(2)}</td>
                            <td class="text-center">
                                <i class="fa-solid fa-times cart-remove-btn"></i>
                            </td>
                        </tr>
                    `;
                    tbody.append(html);
                });
                
                updateTotals();
            }
            
            function updateTotals() {
                let subtotal = 0;
                let taxTotal = 0;
                let totalQty = 0;
                let discountTotal = 0;
                
                cart.forEach(item => {
                    const linePrice = item.qty * item.price;
                    const taxAmt = (linePrice * (item.tax_percent || 0)) / 100;
                    
                    subtotal += linePrice;
                    taxTotal += taxAmt;
                    totalQty += item.qty;
                    discountTotal += (item.discount || 0);
                });
                
                const grandTotal = subtotal + taxTotal - discountTotal;
                
                $('#pos-total-qty').text(totalQty);
                $('#pos-subtotal').text(subtotal.toFixed(2));
                $('#pos-discount').text(discountTotal.toFixed(2));
                $('#pos-grand-total').text('৳ ' + grandTotal.toFixed(2));
            }
            
            function processSale() {
                if(cart.length === 0) {
                    alert('Cart is empty!');
                    return;
                }
                
                const customerId = $('#pos-customer').val();
                if(!customerId) {
                    alert('Please select a customer.');
                    return;
                }
                
                const warehouseId = $('#pos-warehouse').val();
                const paymentType = $('#pos-payment-type').val();
                const accountId = $('#pos-account').val();
                const salesCode = $('#pos-invoice-no').val();
                
                // Calculate totals again for payload
                let subtotal = 0;
                let taxTotal = 0;
                let discountTotal = 0;
                
                const itemsPayload = cart.map(item => {
                    const linePrice = item.qty * item.price;
                    const taxAmt = (linePrice * (item.tax_percent || 0)) / 100;
                    const lineTotal = linePrice + taxAmt - (item.discount || 0);
                    
                    subtotal += linePrice;
                    taxTotal += taxAmt;
                    discountTotal += (item.discount || 0);
                    
                    return {
                        item_id: item.id,
                        name: item.item_name,
                        qty: item.qty,
                        unit_price: item.price,
                        discount: item.discount,
                        tax_percent: item.tax_percent,
                        tax_amt: taxAmt,
                        total: lineTotal
                    };
                });
                
                const grandTotal = subtotal + taxTotal - discountTotal;
                
                const payload = {
                    action: 'insert_sale',
                    security: nonce,
                    store_id: 1,
                    warehouse_id: warehouseId,
                    sales_code: salesCode,
                    reference_no: '',
                    sales_date: new Date().toISOString().slice(0, 10),
                    due_date: new Date().toISOString().slice(0, 10),
                    customer_id: customerId,
                    other_charges_input: 0,
                    other_charges_tax_id: 0,
                    discount_to_all_input: discountTotal,
                    discount_to_all_type: 'Fixed',
                    subtotal: subtotal,
                    tax_total: taxTotal,
                    round_off: 0,
                    grand_total: grandTotal,
                    sales_note: 'POS Sale',
                    payment_type_id: paymentType,
                    payment_amount: grandTotal,
                    payment_note: 'POS Payment',
                    account_id: accountId,
                    items_json: JSON.stringify(itemsPayload),
                    pos: 1
                };
                
                $('#pos-pay-btn').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Processing...');
                
                $.post(ajaxurl, payload, function(res){
                    if(res.success) {
                        alert('Sale completed successfully!');
                        // Reset
                        cart = [];
                        renderCart();
                        generateSalesCode();
                        // Redirect to invoice?
                         window.location.href = '<?php echo admin_url("admin.php?page=orabooks-sales-invoice"); ?>'
                        + '&sales_code=' + encodeURIComponent(salesCode)
                        + '&sale_id=' + res.data.sale_id;
                    } else {
                        alert('Error: ' + (res.data || 'Unknown error'));
                    }
                }, 'json')
                .fail(function(){ alert('Server error'); })
                .always(function(){
                    $('#pos-pay-btn').prop('disabled', false).html('<i class="fa-solid fa-money-bill-wave"></i> Pay Now');
                });
            }
            
        })(jQuery);
        </script>
        <?php
    }
}
