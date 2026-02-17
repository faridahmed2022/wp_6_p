<?php
/**
 * Purchase Invoice Page
 * File: purchase-invoice.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Purchase_Invoice {

    public static function render() {
        if (!current_user_can('read')) {
            echo '<div class="notice notice-error"><p>Unauthorized.</p></div>';
            return;
        }
        
        global $wpdb;
        
        $purchase_table = $wpdb->prefix . 'orabooks_db_purchase';
        $purchase_items_table = $wpdb->prefix . 'orabooks_db_purchaseitems';
        $suppliers_table = $wpdb->prefix . 'orabooks_db_suppliers';
        $payments_table = $wpdb->prefix . 'orabooks_db_purchasepayments';
        $accounts_table = $wpdb->prefix . 'orabooks_ac_accounts';
        $paymenttypes_table = $wpdb->prefix . 'orabooks_db_paymenttypes';
        $currency_table = $wpdb->prefix . 'orabooks_db_currency';
        $company_table = $wpdb->prefix . 'orabooks_db_company';
		
        // get id or code
        $purchase_id = isset($_GET['purchase_id']) ? intval($_GET['purchase_id']) : 0;
        $purchase_code = isset($_GET['purchase_code']) ? sanitize_text_field($_GET['purchase_code']) : '';
		
        if (!$purchase_id && empty($purchase_code)) {
            echo '<div class="notice notice-warning"><p>No purchase specified. Provide <code>?purchase_id=123</code> or <code>?purchase_code=PU-00001</code>.</p></div>';
            return;
        }
		
        // fetch purchase
        if ($purchase_id) {
            $purchase = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$purchase_table} WHERE id = %d LIMIT 1", $purchase_id));
        } else {
            $purchase = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$purchase_table} WHERE purchase_code = %s LIMIT 1", $purchase_code));
            if ($purchase) $purchase_id = intval($purchase->id);
        }
		
        if (!$purchase) {
            echo '<div class="notice notice-error"><p>Purchase not found.</p></div>';
            return;
        }
		
        // currency symbol
        $currency_symbol = '৳';
        $currency_row = $wpdb->get_row("SELECT currency_name, currency_code, symbol FROM {$currency_table} LIMIT 1");
        if ($currency_row && !empty($currency_row->symbol)) {
            $currency_symbol = $currency_row->symbol;
        }
        
        // fetch company info
        $company = $wpdb->get_row("SELECT * FROM {$company_table} LIMIT 1");
        
        // fetch supplier
        $supplier = null;
        if (!empty($purchase->supplier_id)) {
            $supplier = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$suppliers_table} WHERE id = %d LIMIT 1", intval($purchase->supplier_id)));
        }
        
        // fetch purchase items
        $items = [];
        $table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $wpdb->esc_like($purchase_items_table)));
        if ($table_exists) {
            $items = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$purchase_items_table} WHERE purchase_id = %d ORDER BY id ASC", $purchase_id));
        }
        
        // fetch payments
        $payments = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$payments_table} WHERE purchase_id = %d ORDER BY id ASC", $purchase_id));
        
        // fetch accounts map
        $accounts_map = [];
        $rows = $wpdb->get_results("SELECT id, account_name FROM {$accounts_table}");
        if ($rows) {
            foreach ($rows as $r) $accounts_map[intval($r->id)] = $r->account_name;
        }
        
        // fetch payment types map
        $pt_map = [];
        $pt_rows = $wpdb->get_results("SELECT id, payment_type FROM {$paymenttypes_table}");
        if ($pt_rows) foreach ($pt_rows as $p) $pt_map[intval($p->id)] = $p->payment_type;
        
        // basic calculations
        $calc = (object) [
            'subtotal' => floatval($purchase->subtotal ?? 0),
            'other_charges' => floatval($purchase->other_charges_input ?? 0),
            'discount_on_all' => floatval($purchase->tot_discount_to_all_amt ?? 0),
            'round_off' => floatval($purchase->round_off ?? 0),
            'grand_total' => floatval($purchase->grand_total ?? 0),
            'paid_total' => 0.0,
            'due' => 0.0,
        ];
        
        // calculate paid total
        $paid_total = 0;
        if (!empty($payments)) {
            foreach ($payments as $p) { $paid_total += floatval($p->payment); }
        }
        $calc->paid_total = $paid_total;
        
        $diff = round($calc->grand_total - $calc->paid_total, 2);
        $calc->due = max(0, $diff);
        
        // helper
        $fmt = function($v) use ($currency_symbol) { return $currency_symbol . ' ' . number_format((float)$v, 2); };
        
        // Now render invoice
        ?>
        <style media="print">
            @media print {
                body * { visibility: hidden; }
                #ob-invoice-print-area, #ob-invoice-print-area * { visibility: visible; }
                #ob-invoice-print-area { 
                    position: absolute; 
                    left: 0; 
                    top: 0; 
                    width: 100%;
                    margin: 0;
                    padding: 20px;
                }
                .no-print { display: none !important; }
            }
        </style>

        <div class="wrap orabooks-wrap">
            <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Purchase Invoice</h1>
                <div>
                    <button id="print-invoice" class="btn btn-success btn-sm"><i class="fa-solid fa-print"></i> Print</button>
                    <button id="export-pdf" class="btn btn-secondary btn-sm"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                    <a href="<?php echo admin_url('admin.php?page=orabooks-purchase-report'); ?>" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>

            <div id="ob-invoice-print-area" class="orabooks-box" style="max-width: 1000px; margin: 0 auto;">
                <!-- Header Section -->
                <div class="row mb-4" style="border-bottom: 2px solid #2b8cff; padding-bottom: 15px;">
                    <div class="col-6">
                        <h2 style="margin: 0; color: #2b8cff;">Purchase Invoice</h2>
                        <p style="margin: 5px 0 0 0; color: #666;">Invoice #: <strong><?php echo esc_html($purchase->purchase_code ?: ('PU-' . $purchase->id)); ?></strong></p>
                    </div>
                    <div class="col-6 text-end">
                        <div style="margin-bottom: 10px;">
                            <strong>Purchase Date:</strong> <?php echo esc_html(date('d-m-Y', strtotime($purchase->purchase_date ?? $purchase->created_date ?? current_time('mysql')))); ?>
                        </div>
                        <div>
                            <strong>Status:</strong> 
                            <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600; 
                                <?php 
                                $status_lower = strtolower($purchase->purchase_status ?? 'pending');
                                if ($status_lower === 'received') echo 'background: #00c6a7; color: white;';
                                else echo 'background: #f39c12; color: white;';
                                ?>">
                                <?php echo esc_html($purchase->purchase_status ?? 'Pending'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Company & Supplier Info -->
                <div class="row mb-4">
                    <div class="col-6">
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #2b8cff;">
                            <h5 style="margin: 0 0 10px 0; font-size: 14px; color: #666; text-transform: uppercase;">To</h5>
                            <strong style="font-size: 16px;"><?php echo esc_html($company->company_name ?? get_bloginfo('name')); ?></strong><br>
                            <?php if ($company): ?>
                                <?php if (!empty($company->address)) echo esc_html($company->address) . '<br>'; ?>
                                <?php if (!empty($company->city)) echo 'City: ' . esc_html($company->city) . '<br>'; ?>
                                <?php if (!empty($company->phone)) echo 'Phone: ' . esc_html($company->phone); ?>
                                <?php if (!empty($company->mobile)) echo ', Mobile: ' . esc_html($company->mobile) . '<br>'; ?>
                                <?php if (!empty($company->email)) echo 'Email: ' . esc_html($company->email); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #00c6a7;">
                            <h5 style="margin: 0 0 10px 0; font-size: 14px; color: #666; text-transform: uppercase;">From (Supplier)</h5>
                            <?php if ($supplier): ?>
                                <strong style="font-size: 16px;"><?php echo esc_html($supplier->supplier_name ?? '-'); ?></strong><br>
                                <?php if (!empty($supplier->address)) echo nl2br(esc_html($supplier->address)) . '<br>'; ?>
                                <?php if (!empty($supplier->mobile)) echo 'Mobile: ' . esc_html($supplier->mobile) . '<br>'; ?>
                                <?php if (!empty($supplier->email)) echo 'Email: ' . esc_html($supplier->email); ?>
                            <?php else: ?>
                                <em style="color: #999;">No supplier information</em>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Items Table -->
                <h3 style="font-size: 16px; font-weight: 600; margin: 25px 0 15px 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">Item Details</h3>
                <div class="table-responsive">
                    <table class="orabooks-table">
                        <thead>
                            <tr>
                                <th width="4%">#</th>
                                <th width="30%">Item</th>
                                <th width="12%">Price</th>
                                <th width="10%">Qty</th>
                                <th width="12%">Tax</th>
                                <th width="12%">Discount</th>
                                <th width="20%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items) && is_array($items)) : ?>
                                <?php 
                                $total_qty = 0;
                                $total_amount = 0;
                                foreach ($items as $i => $item) : 
                                    $qty = floatval($item->purchase_qty ?? 0);
                                    $price = floatval($item->price_per_unit ?? 0);
                                    $tax_amt = floatval($item->tax_amt ?? 0);
                                    $discount = floatval($item->discount_input ?? 0);
                                    $total = floatval($item->total_cost ?? 0);
                                    $total_qty += $qty;
                                    $total_amount += $total;
                                ?>
                                    <tr>
                                        <td><?php echo $i + 1; ?></td>
                                        <td><?php echo esc_html($item->item_id ?? ''); ?></td>
                                        <td><?php echo number_format($price, 2); ?></td>
                                        <td><?php echo number_format($qty, 2); ?></td>
                                        <td><?php echo number_format($tax_amt, 2); ?></td>
                                        <td><?php echo number_format($discount, 2); ?></td>
                                        <td><strong><?php echo number_format($total, 2); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f8f9fa; font-weight: 600;">
                                    <td colspan="3" class="text-end">Summary:</td>
                                    <td><?php echo number_format($total_qty, 2); ?></td>
                                    <td colspan="2"></td>
                                    <td><?php echo number_format($total_amount, 2); ?></td>
                                </tr>
                            <?php else : ?>
                                <tr><td colspan="7" class="text-center" style="color: #999;">No items found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Bottom Section -->
                <div class="row mt-4">
                    <div class="col-6">
                        <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Additional Information</h3>
                        <?php if (!empty($purchase->discount_to_all_input)): ?>
                        <div style="margin-bottom: 15px;">
                            <strong>Discount on All:</strong> <?php echo number_format(floatval($purchase->discount_to_all_input ?? 0), 2); ?> 
                            (<?php echo esc_html($purchase->discount_to_all_type ?? '%'); ?>)
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($purchase->purchase_note)): ?>
                        <div style="margin-bottom: 15px;">
                            <strong>Note:</strong> <?php echo esc_html($purchase->purchase_note); ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($payments)): ?>
                        <h3 style="font-size: 16px; font-weight: 600; margin: 25px 0 15px 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">Payment History</h3>
                        <table class="orabooks-table">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="25%">Date</th>
                                    <th width="35%">Type</th>
                                    <th width="35%">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $payment_total = 0;
                                foreach ($payments as $idx => $p): 
                                    $payment_total += floatval($p->payment);
                                ?>
                                    <tr>
                                        <td><?php echo $idx + 1; ?></td>
                                        <td><?php echo esc_html(date('d-m-Y', strtotime($p->payment_date ?? $p->created_date))); ?></td>
                                        <td><?php echo esc_html($pt_map[intval($p->payment_type)] ?? $p->payment_type ?? ''); ?></td>
                                        <td><strong><?php echo $fmt(floatval($p->payment)); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f8f9fa; font-weight: 600;">
                                    <td colspan="3" class="text-end">Total Paid:</td>
                                    <td><strong><?php echo $fmt($payment_total); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                        <?php else: ?>
                            <p style="color: #999; margin-top: 20px;">No payments recorded.</p>
                        <?php endif; ?>
                    </div>

                    <div class="col-6">
                        <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Summary</h3>
                        <table class="table table-borderless" style="font-size: 14px;">
                            <tbody>
                                <tr><td>Subtotal</td><td class="text-end"><strong><?php echo $fmt($calc->subtotal); ?></strong></td></tr>
                                <tr><td>Other Charges</td><td class="text-end"><strong><?php echo $fmt($calc->other_charges); ?></strong></td></tr>
                                <tr><td>Discount</td><td class="text-end text-danger"><strong>- <?php echo $fmt($calc->discount_on_all); ?></strong></td></tr>
                                <tr><td>Round Off</td><td class="text-end"><strong><?php echo $fmt($calc->round_off); ?></strong></td></tr>
                                <tr style="border-top: 2px solid #eee; font-size: 16px;">
                                    <td style="padding-top: 15px;"><strong>Grand Total</strong></td>
                                    <td class="text-end text-success" style="padding-top: 15px;"><strong><?php echo $fmt($calc->grand_total); ?></strong></td>
                                </tr>
                                <tr><td>Paid Amount</td><td class="text-end"><strong><?php echo $fmt($calc->paid_total); ?></strong></td></tr>
                                <tr style="border-top: 1px solid #eee;">
                                    <td><strong>Amount Due</strong></td>
                                    <td class="text-end text-danger"><strong><?php echo $fmt($calc->due); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="text-center mt-5" style="padding-top: 20px; border-top: 1px solid #eee; color: #999;">
                    <p style="margin: 0;">Thank you for your business!</p>
                    <small>Generated on <?php echo date('Y-m-d H:i:s'); ?></small>
                </div>
            </div> <!-- .orabooks-box -->
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
        
        <script>
        (function($){
            $('#print-invoice').on('click', function(e){
                e.preventDefault();
                window.print();
                return false;
            });
            
            $('#export-pdf').on('click', function(e){
                e.preventDefault();
                const { jsPDF } = window.jspdf;
                
                html2canvas(document.querySelector('#ob-invoice-print-area'), {
                    scale: 2,
                    useCORS: true,
                    logging: false
                }).then(canvas => {
                    const imgData = canvas.toDataURL('image/png');
                    const pdf = new jsPDF('p', 'mm', 'a4');
                    const imgWidth = 210;
                    const pageHeight = 297;
                    const imgHeight = (canvas.height * imgWidth) / canvas.width;
                    let heightLeft = imgHeight;
                    let position = 0;

                    pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;

                    while (heightLeft >= 0) {
                        position = heightLeft - imgHeight;
                        pdf.addPage();
                        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
                        heightLeft -= pageHeight;
                    }

                    const invoiceNumber = '<?php echo esc_js($purchase->purchase_code ?: ("PU-" . $purchase->id)); ?>';
                    pdf.save('Purchase_Invoice_' + invoiceNumber + '.pdf');
                });
            });
        })(jQuery);
        </script>

        <?php
    }
}
