<?php
/**
 * Quotation Invoice Page
 * File: quotation-invoice.php
 *
 * Usage:
 *  admin.php?page=orabooks-quotation-invoice&id=123
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Quotation_Invoice {

    public static function render() {
        if (!current_user_can('read')) {
            echo '<div class="notice notice-error"><p>Unauthorized.</p></div>';
            return;
        }
        
        global $wpdb;
        
        $quotation_table = $wpdb->prefix . 'orabooks_db_quotation';
        $quotation_items_table = $wpdb->prefix . 'orabooks_db_quotationitems';
        $customers_table = $wpdb->prefix . 'orabooks_db_customers';
        $company_table = $wpdb->prefix . 'orabooks_db_company';
        $currency_table = $wpdb->prefix . 'orabooks_db_currency';
        
        // get id
        $quotation_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if (!$quotation_id) {
            echo '<div class="notice notice-warning"><p>No quotation specified.</p></div>';
            return;
        }
        
        // fetch quotation
        $quotation = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$quotation_table} WHERE id = %d LIMIT 1", $quotation_id));
        
        if (!$quotation) {
            echo '<div class="notice notice-error"><p>Quotation not found.</p></div>';
            return;
        }
        
        // currency symbol
        $currency_symbol = '৳';
        $currency_row = $wpdb->get_row("SELECT symbol FROM {$currency_table} LIMIT 1");
        if ($currency_row && !empty($currency_row->symbol)) {
            $currency_symbol = $currency_row->symbol;
        }
        
        // fetch company info
        $company = $wpdb->get_row("SELECT * FROM {$company_table} LIMIT 1");
        
        // fetch customer
        $customer = null;
        if (!empty($quotation->customer_id)) {
            $customer = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$customers_table} WHERE id = %d LIMIT 1", intval($quotation->customer_id)));
        }
        
        // fetch quotation items
        $items = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$quotation_items_table} WHERE quotation_id = %d", $quotation_id), ARRAY_A);
        
        // prepare display-friendly helpers
        $fmt = function($v) use ($currency_symbol) { return $currency_symbol . ' ' . number_format((float)$v, 2); };
        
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
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Quotation Invoice</h1>
                <div>
                    <button id="print-invoice" class="btn btn-success btn-sm"><i class="fa-solid fa-print"></i> Print</button>
                    <button id="export-pdf" class="btn btn-secondary btn-sm"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                    <a href="<?php echo admin_url('admin.php?page=orabooks-view-quotations'); ?>" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>

            <div id="ob-invoice-print-area" class="orabooks-box" style="max-width: 1000px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 0 15px rgba(0,0,0,0.05);">
                <!-- Header Section -->
                <div class="row mb-5" style="border-bottom: 2px solid #2b8cff; padding-bottom: 20px;">
                    <div class="col-6">
                        <h2 style="margin: 0; color: #2b8cff; font-size: 28px; font-weight: 700;">QUOTATION</h2>
                        <p style="margin: 5px 0 0 0; color: #666; font-size: 16px;"># <?php echo esc_html($quotation->quotation_code); ?></p>
                    </div>
                    <div class="col-6 text-end">
                        <div style="margin-bottom: 5px;">
                            <strong>Date:</strong> <?php echo esc_html(date('d M Y', strtotime($quotation->quotation_date))); ?>
                        </div>
                        <div style="margin-bottom: 5px;">
                            <strong>Valid Until:</strong> <?php echo esc_html(date('d M Y', strtotime($quotation->expire_date))); ?>
                        </div>
                        <div>
                            <strong>Status:</strong> 
                            <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600; 
                                <?php 
                                $status = $quotation->quotation_status;
                                if ($status === 'Accepted') echo 'background: #00c6a7; color: white;';
                                elseif ($status === 'Draft') echo 'background: #6c757d; color: white;';
                                elseif ($status === 'Declined') echo 'background: #ff6b6b; color: white;';
                                else echo 'background: #2b8cff; color: white;';
                                ?>">
                                <?php echo esc_html($status); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Company & Customer Info -->
                <div class="row mb-5">
                    <div class="col-6">
                        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 5px solid #2b8cff; height: 100%;">
                            <h5 style="margin: 0 0 15px 0; font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 1px;">From</h5>
                            <strong style="font-size: 18px; display: block; margin-bottom: 10px;"><?php echo esc_html($company->company_name ?? get_bloginfo('name')); ?></strong>
                            <div style="font-size: 14px; line-height: 1.6; color: #555;">
                                <?php if ($company): ?>
                                    <?php if (!empty($company->address)) echo esc_html($company->address) . '<br>'; ?>
                                    <?php if (!empty($company->city)) echo esc_html($company->city) . ', '; ?>
                                    <?php if (!empty($company->country)) echo esc_html($company->country) . '<br>'; ?>
                                    <?php if (!empty($company->phone)) echo '<i class="fa-solid fa-phone" style="width: 20px;"></i> ' . esc_html($company->phone) . '<br>'; ?>
                                    <?php if (!empty($company->email)) echo '<i class="fa-solid fa-envelope" style="width: 20px;"></i> ' . esc_html($company->email); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 5px solid #00c6a7; height: 100%;">
                            <h5 style="margin: 0 0 15px 0; font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 1px;">To</h5>
                            <?php if ($customer): ?>
                                <strong style="font-size: 18px; display: block; margin-bottom: 10px;"><?php echo esc_html($customer->customer_name); ?></strong>
                                <div style="font-size: 14px; line-height: 1.6; color: #555;">
                                    <?php if (!empty($customer->address)) echo nl2br(esc_html($customer->address)) . '<br>'; ?>
                                    <?php if (!empty($customer->mobile)) echo '<i class="fa-solid fa-phone" style="width: 20px;"></i> ' . esc_html($customer->mobile) . '<br>'; ?>
                                    <?php if (!empty($customer->email)) echo '<i class="fa-solid fa-envelope" style="width: 20px;"></i> ' . esc_html($customer->email); ?>
                                </div>
                            <?php else: ?>
                                <em style="color: #999;">No customer information</em>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Items Table -->
                <div class="mb-5">
                    <table class="orabooks-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background-color: #2b8cff; color: white;">
                                <th style="padding: 12px; border: none; border-radius: 6px 0 0 6px;">#</th>
                                <th style="padding: 12px; border: none;">Item Description</th>
                                <th style="padding: 12px; border: none; text-align: right;">Price</th>
                                <th style="padding: 12px; border: none; text-align: center;">Qty</th>
                                <th style="padding: 12px; border: none; text-align: right;">Tax</th>
                                <th style="padding: 12px; border: none; text-align: right;">Discount</th>
                                <th style="padding: 12px; border: none; border-radius: 0 6px 6px 0; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items) && is_array($items)) : ?>
                                <?php 
                                foreach ($items as $i => $item) : 
                                    $qty = floatval($item['quotation_qty'] ?? 0);
                                    $price = floatval($item['price_per_unit'] ?? 0);
                                    $tax_amt = floatval($item['tax_amt'] ?? 0);
                                    $discount = floatval($item['discount_amt'] ?? 0);
                                    $total = floatval($item['total_cost'] ?? 0);
                                ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px;"><?php echo $i + 1; ?></td>
                                        <td style="padding: 12px;">
                                            <strong><?php echo esc_html($item['description'] ?? ''); ?></strong>
                                        </td>
                                        <td style="padding: 12px; text-align: right;"><?php echo number_format($price, 2); ?></td>
                                        <td style="padding: 12px; text-align: center;"><?php echo number_format($qty, 2); ?></td>
                                        <td style="padding: 12px; text-align: right;"><?php echo number_format($tax_amt, 2); ?></td>
                                        <td style="padding: 12px; text-align: right;"><?php echo number_format($discount, 2); ?></td>
                                        <td style="padding: 12px; text-align: right;"><strong><?php echo number_format($total, 2); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr><td colspan="7" class="text-center" style="padding: 20px; color: #999;">No items found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Bottom Section: Notes & Totals -->
                <div class="row">
                    <div class="col-7">
                        <?php if (!empty($quotation->quotation_note)): ?>
                        <div style="background: #fff3cd; padding: 15px; border-radius: 6px; border: 1px solid #ffeeba;">
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; color: #856404;">Note:</h6>
                            <p style="margin: 0; font-size: 14px; color: #856404;"><?php echo nl2br(esc_html($quotation->quotation_note)); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <div style="margin-top: 30px; font-size: 13px; color: #777;">
                            <p><strong>Terms & Conditions:</strong></p>
                            <ul style="padding-left: 20px; margin-top: 5px;">
                                <li>This quotation is valid until the expiry date.</li>
                                <li>Prices are subject to change without prior notice.</li>
                                <li>Payment terms as agreed upon acceptance.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-5">
                        <table class="table table-borderless" style="font-size: 14px;">
                            <tbody>
                                <tr>
                                    <td class="text-end" style="padding: 5px 10px; color: #666;">Subtotal:</td>
                                    <td class="text-end" style="padding: 5px 0;"><strong><?php echo $fmt($quotation->subtotal); ?></strong></td>
                                </tr>
                                <?php 
                                // Calculate Tax Total
                                $tax_total = 0;
                                if (!empty($items)) {
                                    foreach ($items as $item) {
                                        $tax_total += floatval($item['tax_amt'] ?? 0);
                                    }
                                }
                                if ($tax_total > 0): 
                                ?>
                                <tr>
                                    <td class="text-end" style="padding: 5px 10px; color: #666;">Tax Total:</td>
                                    <td class="text-end" style="padding: 5px 0;"><?php echo $fmt($tax_total); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($quotation->other_charges_amt > 0): ?>
                                <tr>
                                    <td class="text-end" style="padding: 5px 10px; color: #666;">Other Charges:</td>
                                    <td class="text-end" style="padding: 5px 0;"><?php echo $fmt($quotation->other_charges_amt); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($quotation->tot_discount_to_all_amt > 0): ?>
                                <tr>
                                    <td class="text-end" style="padding: 5px 10px; color: #666;">Discount on All:</td>
                                    <td class="text-end text-danger" style="padding: 5px 0;">- <?php echo $fmt($quotation->tot_discount_to_all_amt); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($quotation->round_off != 0): ?>
                                <tr>
                                    <td class="text-end" style="padding: 5px 10px; color: #666;">Round Off:</td>
                                    <td class="text-end" style="padding: 5px 0;"><?php echo $fmt($quotation->round_off); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr style="border-top: 2px solid #eee;">
                                    <td class="text-end" style="padding: 15px 10px; font-size: 18px; font-weight: 700; color: #2b8cff;">Grand Total:</td>
                                    <td class="text-end" style="padding: 15px 0; font-size: 18px; font-weight: 700; color: #2b8cff;"><?php echo $fmt($quotation->grand_total); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="text-center mt-5" style="padding-top: 30px; border-top: 1px solid #eee; color: #999;">
                    <p style="margin: 0; font-weight: 600; color: #555;">Thank you for your business!</p>
                    <small>If you have any questions about this quotation, please contact us.</small>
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
                
                const element = document.querySelector('#ob-invoice-print-area');
                
                html2canvas(element, {
                    scale: 2,
                    useCORS: true,
                    logging: false,
                    backgroundColor: '#ffffff'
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

                    const code = '<?php echo esc_js($quotation->quotation_code); ?>';
                    pdf.save('Quotation_' + code + '.pdf');
                });
            });
        })(jQuery);
        </script>

        <?php
    }
}
