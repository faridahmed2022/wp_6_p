<?php
/**
 * Sales Invoice Page
 * File: sales-invoice.php
 *
 * Usage:
 *  admin.php?page=orabooks-sales-invoice&sales_id=123
 *  admin.php?page=orabooks-sales-invoice&sales_code=SL-00001
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Sales_Invoice {

    public static function render() {
        if (!current_user_can('read')) {
            echo '<div class="notice notice-error"><p>Unauthorized.</p></div>';
            return;
        }
        
        global $wpdb;
        
        $sales_table = $wpdb->prefix . 'orabooks_db_sales';
        $sales_items_table = $wpdb->prefix . 'orabooks_db_salesitems';
        $customers_table = $wpdb->prefix . 'orabooks_db_customers';
        $payments_table = $wpdb->prefix . 'orabooks_db_salespayments';
        $accounts_table = $wpdb->prefix . 'orabooks_ac_accounts';
        $paymenttypes_table = $wpdb->prefix . 'orabooks_db_paymenttypes';
        $currency_table = $wpdb->prefix . 'orabooks_db_currency';
        $company_table = $wpdb->prefix . 'orabooks_db_company';
		
        // get id or code
        $sales_id = isset($_GET['sales_id']) ? intval($_GET['sales_id']) : 0;
        $sales_code = isset($_GET['sales_code']) ? sanitize_text_field($_GET['sales_code']) : '';
		
        if (!$sales_id && empty($sales_code)) {
            echo '<div class="notice notice-warning"><p>No sale specified. Provide <code>?sales_id=123</code> or <code>?sales_code=SL-00001</code>.</p></div>';
            return;
        }
		
        // fetch sale
        if ($sales_id) {
            $sale = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$sales_table} WHERE id = %d LIMIT 1", $sales_id));
        } else {
            $sale = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$sales_table} WHERE sales_code = %s LIMIT 1", $sales_code));
            if ($sale) $sales_id = intval($sale->id);
        }
		
        if (!$sale) {
            echo '<div class="notice notice-error"><p>Sale not found.</p></div>';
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
        
        // fetch customer
        $customer = null;
        if (!empty($sale->customer_id)) {
            $customer = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$customers_table} WHERE id = %d LIMIT 1", intval($sale->customer_id)));
        }
        
        // fetch sale items from invoice_terms JSON
        $items = [];
        $invoice_terms = $sale->invoice_terms ?? '';
        if (!empty($invoice_terms)) {
            $json_clean = wp_unslash($invoice_terms);
            $decoded = json_decode($json_clean, true);
            if (is_array($decoded)) {
                $items = $decoded;
            }
        }
        
        // fetch payments for this sale from salespayments table
        $payments = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$payments_table} WHERE sales_id = %d ORDER BY id ASC", $sales_id));
        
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
            'subtotal' => floatval($sale->subtotal ?? 0),
            'total_discount' => floatval($sale->tot_discount_to_all_amt ?? 0),
            'total_tax' => 0.0,
            'other_charges' => floatval($sale->other_charges_input ?? 0),
            'round_off' => floatval($sale->round_off ?? 0),
            'grand_total' => floatval($sale->grand_total ?? 0),
            'paid_total' => 0.0,
            'due' => 0.0,
        ];
        
        // calculate paid total from payments
        $paid_total = 0;
        if (!empty($payments)) {
            foreach ($payments as $p) { $paid_total += floatval($p->payment); }
        }
        $calc->paid_total = $paid_total;
        
        $diff = round($calc->grand_total - $calc->paid_total, 2);
        $calc->due = max(0, $diff);
        
        // prepare display-friendly helpers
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
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Sales Invoice</h1>
                <div>
                    <button id="print-invoice" class="btn btn-success btn-sm"><i class="fa-solid fa-print"></i> Print</button>
                    <button id="export-pdf" class="btn btn-secondary btn-sm"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                    <a href="<?php echo admin_url('admin.php?page=orabooks-sales-report'); ?>" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>

            <div id="ob-invoice-print-area" class="orabooks-box" style="max-width: 1000px; margin: 0 auto;">
                <!-- Header Section -->
                <div class="row mb-4" style="border-bottom: 2px solid #2b8cff; padding-bottom: 15px;">
                    <div class="col-6">
                        <h2 style="margin: 0; color: #2b8cff;">Sales Invoice</h2>
                        <p style="margin: 5px 0 0 0; color: #666;">Invoice #: <strong><?php echo esc_html($sale->sales_code ?: ('SL-' . $sale->id)); ?></strong></p>
                    </div>
                    <div class="col-6 text-end">
                        <div style="margin-bottom: 10px;">
                            <strong>Sales Date:</strong> <?php echo esc_html(date('d-m-Y', strtotime($sale->sales_date ?? $sale->created_date ?? current_time('mysql')))); ?>
                        </div>
                        <div>
                            <strong>Status:</strong> 
                            <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600; 
                                <?php 
                                $status_lower = strtolower($sale->sales_status ?? 'pending');
                                if ($status_lower === 'received' || $status_lower === 'paid') echo 'background: #00c6a7; color: white;';
                                elseif ($status_lower === 'partial') echo 'background: #f39c12; color: white;';
                                else echo 'background: #ff6b6b; color: white;';
                                ?>">
                                <?php echo esc_html($sale->sales_status ?? 'Pending'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Company & Customer Info -->
                <div class="row mb-4">
                    <div class="col-6">
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #2b8cff;">
                            <h5 style="margin: 0 0 10px 0; font-size: 14px; color: #666; text-transform: uppercase;">From</h5>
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
                            <h5 style="margin: 0 0 10px 0; font-size: 14px; color: #666; text-transform: uppercase;">Bill To</h5>
                            <?php if ($customer): ?>
                                <strong style="font-size: 16px;"><?php echo esc_html($customer->customer_name ?? '-'); ?></strong><br>
                                <?php if (!empty($customer->address)) echo nl2br(esc_html($customer->address)) . '<br>'; ?>
                                <?php if (!empty($customer->mobile)) echo 'Mobile: ' . esc_html($customer->mobile) . '<br>'; ?>
                                <?php if (!empty($customer->email)) echo 'Email: ' . esc_html($customer->email); ?>
                            <?php else: ?>
                                <em style="color: #999;">No customer information</em>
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
                                <th width="25%">Item Name</th>
                                <th width="10%">Sales Price</th>
                                <th width="10%">Quantity</th>
                                <th width="8%">Tax (%)</th>
                                <th width="10%">Tax Amount</th>
                                <th width="10%">Discount</th>
                                <th width="13%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items) && is_array($items)) : ?>
                                <?php 
                                $total_qty = 0;
                                $total_amount = 0;
                                foreach ($items as $i => $item) : 
                                    $qty = floatval($item['qty'] ?? 0);
                                    $price = floatval($item['unit_price'] ?? 0);
                                    $tax_pct = floatval($item['tax_percent'] ?? 0);
                                    $tax_amt = floatval($item['tax_amt'] ?? 0);
                                    $discount = floatval($item['discount'] ?? 0);
                                    $total = floatval($item['total'] ?? 0);
                                    $total_qty += $qty;
                                    $total_amount += $total;
                                ?>
                                    <tr>
                                        <td><?php echo $i + 1; ?></td>
                                        <td><?php echo esc_html($item['name'] ?? ''); ?></td>
                                        <td><?php echo number_format($price, 2); ?></td>
                                        <td><?php echo number_format($qty, 2); ?></td>
                                        <td><?php echo number_format($tax_pct, 2); ?></td>
                                        <td><?php echo number_format($tax_amt, 2); ?></td>
                                        <td><?php echo number_format($discount, 2); ?></td>
                                        <td><strong><?php echo number_format($total, 2); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f8f9fa; font-weight: 600;">
                                    <td colspan="3" class="text-end">Summary:</td>
                                    <td><?php echo number_format($total_qty, 2); ?></td>
                                    <td colspan="3"></td>
                                    <td><?php echo number_format($total_amount, 2); ?></td>
                                </tr>
                            <?php else : ?>
                                <tr><td colspan="8" class="text-center" style="color: #999;">No items found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Bottom Section: Totals & Payments -->
                <div class="row mt-4">
                    <div class="col-6">
                        <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;">Additional Information</h3>
                        <div style="margin-bottom: 15px;">
                            <strong>Discount on All:</strong> <?php echo number_format(floatval($sale->discount_to_all_input ?? 0), 2); ?> 
                            (<?php echo esc_html($sale->discount_to_all_type ?? '%'); ?>)
                        </div>
                        <?php if (!empty($sale->sales_note)): ?>
                        <div style="margin-bottom: 15px;">
                            <strong>Note:</strong> <?php echo esc_html($sale->sales_note); ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($payments)): ?>
                        <h3 style="font-size: 16px; font-weight: 600; margin: 25px 0 15px 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">Payment History</h3>
                        <table class="orabooks-table">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="20%">Date</th>
                                    <th width="25%">Payment Type</th>
                                    <th width="25%">Account</th>
                                    <th width="25%">Amount</th>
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
                                        <td><?php echo esc_html ($pt_map[intval($p->payment_type)] ?? $p->payment_type ?? ''); ?></td>
                                        <td><?php echo esc_html($accounts_map[intval($p->account_id ?? 0)] ?? ''); ?></td>
                                        <td><strong><?php echo $fmt(floatval($p->payment)); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="background-color: #f8f9fa; font-weight: 600;">
                                    <td colspan="4" class="text-end">Total Paid:</td>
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
                                <tr><td>Discount</td><td class="text-end text-danger"><strong>- <?php echo $fmt($calc->total_discount); ?></strong></td></tr>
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
            // Print functionality
            $('#print-invoice').on('click', function(e){
                e.preventDefault();
                window.print();
                return false;
            });
            
            // PDF Export functionality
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
                    const imgWidth = 210; // A4 width in mm
                    const pageHeight = 297; // A4 height in mm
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

                    const invoiceNumber = '<?php echo esc_js($sale->sales_code ?: ("SL-" . $sale->id)); ?>';
                    pdf.save('Sales_Invoice_' + invoiceNumber + '.pdf');
                });
            });
        })(jQuery);
        </script>

        <?php
    }
}
