<?php
/**
 * Stock Transfer Invoice Page
 * File: admin/stock/transfer-invoice.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Transfer_Invoice {

    public static function render() {
        if (!current_user_can('read')) {
            echo '<div class="notice notice-error"><p>Unauthorized.</p></div>';
            return;
        }
        
        global $wpdb;
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if (!$id) {
            echo '<div class="notice notice-warning"><p>No transfer specified.</p></div>';
            return;
        }
        
        // Fetch Transfer
        $transfer = $wpdb->get_row($wpdb->prepare("
            SELECT t.*, 
                w1.warehouse_name as from_wh, 
                w2.warehouse_name as to_wh,
                u.display_name as created_by_name
            FROM {$wpdb->prefix}orabooks_db_stocktransfer t
            LEFT JOIN {$wpdb->prefix}orabooks_db_warehouse w1 ON t.warehouse_from = w1.id
            LEFT JOIN {$wpdb->prefix}orabooks_db_warehouse w2 ON t.warehouse_to = w2.id
            LEFT JOIN {$wpdb->users} u ON t.created_by = u.ID
            WHERE t.id = %d LIMIT 1
        ", $id));
        
        if (!$transfer) {
            echo '<div class="notice notice-error"><p>Transfer not found.</p></div>';
            return;
        }
        
         // Fetch Company Info
        $company = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}orabooks_db_company LIMIT 1");
        
        // Fetch Items
        $items = $wpdb->get_results($wpdb->prepare("
            SELECT ti.*, i.item_name, i.item_code 
            FROM {$wpdb->prefix}orabooks_db_stocktransferitems ti
            LEFT JOIN {$wpdb->prefix}orabooks_db_items i ON ti.item_id = i.id
            WHERE ti.stocktransfer_id = %d
        ", $id), ARRAY_A);
        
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
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Stock Transfer Details</h1>
                <div>
                    <button id="print-invoice" class="btn btn-success btn-sm"><i class="fa-solid fa-print"></i> Print</button>
                    <button id="export-pdf" class="btn btn-secondary btn-sm"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                    <a href="<?php echo admin_url('admin.php?page=orabooks-transfer-list'); ?>" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>

            <div id="ob-invoice-print-area" class="orabooks-box" style="max-width: 1000px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 0 15px rgba(0,0,0,0.05);">
                <!-- Header Section -->
                <div class="row mb-5" style="border-bottom: 2px solid #2b8cff; padding-bottom: 20px;">
                    <div class="col-6">
                        <h2 style="margin: 0; color: #2b8cff; font-size: 28px; font-weight: 700;">TRANSFER</h2>
                        <p style="margin: 5px 0 0 0; color: #666; font-size: 16px;"># <?php echo $transfer->id; ?></p>
                    </div>
                    <div class="col-6 text-end">
                        <div style="margin-bottom: 5px;">
                            <strong>Date:</strong> <?php echo esc_html(date('d M Y', strtotime($transfer->transfer_date))); ?>
                        </div>
                        <div>
                            <strong>From:</strong> <?php echo esc_html($transfer->from_wh); ?> <br>
                            <strong>To:</strong> <?php echo esc_html($transfer->to_wh); ?>
                        </div>
                    </div>
                </div>
                
                <!-- Company Info (Optional) -->
                <?php if ($company): ?>
                <div class="row mb-4">
                    <div class="col-12">
                         <h5 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700;"><?php echo esc_html($company->company_name); ?></h5>
                         <p style="font-size: 14px; color: #555;">
                             <?php if (!empty($company->address)) echo esc_html($company->address) . ', '; ?>
                             <?php if (!empty($company->city)) echo esc_html($company->city); ?>
                         </p>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Items Table -->
                <div class="mb-5">
                    <table class="orabooks-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background-color: #2b8cff; color: white;">
                                <th style="padding: 12px; border: none; border-radius: 6px 0 0 6px;">#</th>
                                <th style="padding: 12px; border: none;">Item Name</th>
                                <th style="padding: 12px; border: none;">Code</th>
                                <th style="padding: 12px; border: none; text-align: center; border-radius: 0 6px 6px 0;">Transfer Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_qty = 0;
                            if (!empty($items) && is_array($items)) : ?>
                                <?php foreach ($items as $i => $item) : 
                                    $qty = floatval($item['transfer_qty']);
                                    $total_qty += $qty;
                                ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px;"><?php echo $i + 1; ?></td>
                                        <td style="padding: 12px;"><strong><?php echo esc_html($item['item_name']); ?></strong></td>
                                        <td style="padding: 12px;"><?php echo esc_html($item['item_code']); ?></td>
                                        <td style="padding: 12px; text-align: center;">
                                            <strong><?php echo $qty; ?></strong>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr style="border-top: 2px solid #ddd; background-color: #f9f9f9;">
                                    <td colspan="3" style="padding: 12px; text-align: right;"><strong>Total Quantity:</strong></td>
                                    <td style="padding: 12px; text-align: center;"><strong><?php echo $total_qty; ?></strong></td>
                                </tr>
                            <?php else : ?>
                                <tr><td colspan="4" class="text-center" style="padding: 20px; color: #999;">No items found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Footer / Notes -->
                <div class="row">
                    <div class="col-12">
                        <?php if (!empty($transfer->note)): ?>
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #6c757d;">
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; color: #333;">Note:</h6>
                            <p style="margin: 0; font-size: 14px; color: #555;"><?php echo nl2br(esc_html($transfer->note)); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <div style="margin-top: 20px; font-size: 12px; color: #999; text-align: right;">
                            Created By: <?php echo esc_html($transfer->created_by_name); ?> | 
                            Created On: <?php echo esc_html($transfer->created_date); ?>
                        </div>
                    </div>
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
                    
                    pdf.save('Transfer_<?php echo $id; ?>.pdf');
                });
            });
        })(jQuery);
        </script>
        <?php
    }
}
