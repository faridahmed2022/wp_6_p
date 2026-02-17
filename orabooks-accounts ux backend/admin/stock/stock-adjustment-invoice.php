<?php
/**
 * Stock Adjustment Invoice Page
 * File: stock-adjustment-invoice.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Stock_Adjustment_Invoice {

    public static function render() {
        if (!current_user_can('read')) { // Adjust capability as needed
            echo '<div class="notice notice-error"><p>Unauthorized.</p></div>';
            return;
        }
        
        global $wpdb;
        
        $adj_table = $wpdb->prefix . 'orabooks_db_stockadjustment';
        $adj_items_table = $wpdb->prefix . 'orabooks_db_stockadjustmentitems';
        $warehouse_table = $wpdb->prefix . 'orabooks_db_warehouse';
        $company_table = $wpdb->prefix . 'orabooks_db_company';
        $item_table = $wpdb->prefix . 'orabooks_db_items';
        
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if (!$id) {
            echo '<div class="notice notice-warning"><p>No adjustment specified.</p></div>';
            return;
        }
        
        // Fetch Adjustment
        $adjustment = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$adj_table} WHERE id = %d LIMIT 1", $id));
        
        if (!$adjustment) {
            echo '<div class="notice notice-error"><p>Adjustment not found.</p></div>';
            return;
        }
        
        // Fetch Warehouse
        $warehouse = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$warehouse_table} WHERE id = %d LIMIT 1", $adjustment->warehouse_id));
        
        // Fetch Company Info
        $company = $wpdb->get_row("SELECT * FROM {$company_table} LIMIT 1");
        
        // Fetch Items
        $items = $wpdb->get_results($wpdb->prepare("
            SELECT ai.*, i.item_name, i.item_code 
            FROM {$adj_items_table} ai 
            LEFT JOIN {$item_table} i ON ai.item_id = i.id 
            WHERE ai.adjustment_id = %d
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
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;">Stock Adjustment Details</h1>
                <div>
                    <button id="print-invoice" class="btn btn-success btn-sm"><i class="fa-solid fa-print"></i> Print</button>
                    <button id="export-pdf" class="btn btn-secondary btn-sm"><i class="fa-solid fa-file-pdf"></i> PDF</button>
                    <a href="<?php echo admin_url('admin.php?page=orabooks-adjustment-list'); ?>" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>

            <div id="ob-invoice-print-area" class="orabooks-box" style="max-width: 1000px; margin: 0 auto; background: #fff; padding: 40px; box-shadow: 0 0 15px rgba(0,0,0,0.05);">
                <!-- Header Section -->
                <div class="row mb-5" style="border-bottom: 2px solid #2b8cff; padding-bottom: 20px;">
                    <div class="col-6">
                        <h2 style="margin: 0; color: #2b8cff; font-size: 28px; font-weight: 700;">ADJUSTMENT</h2>
                        <p style="margin: 5px 0 0 0; color: #666; font-size: 16px;"># <?php echo esc_html($adjustment->reference_no); ?></p>
                    </div>
                    <div class="col-6 text-end">
                        <div style="margin-bottom: 5px;">
                            <strong>Date:</strong> <?php echo esc_html(date('d M Y', strtotime($adjustment->adjustment_date))); ?>
                        </div>
                        <?php if ($warehouse): ?>
                        <div>
                            <strong>Warehouse:</strong> <?php echo esc_html($warehouse->warehouse_name); ?>
                        </div>
                        <?php endif; ?>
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
                                <th style="padding: 12px; border: none; text-align: center;">Adjustment Qty</th>
                                <th style="padding: 12px; border: none; text-align: center; border-radius: 0 6px 6px 0;">Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items) && is_array($items)) : ?>
                                <?php 
                                $total_qty = 0;
                                foreach ($items as $i => $item) : 
                                    $qty = floatval($item['adjustment_qty']);
                                    $total_qty += $qty;
                                    $type = ($qty >= 0) ? 'Addition (+)' : 'Subtraction (-)';
                                    $color = ($qty >= 0) ? 'text-success' : 'text-danger';
                                ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px;"><?php echo $i + 1; ?></td>
                                        <td style="padding: 12px;"><strong><?php echo esc_html($item['item_name']); ?></strong></td>
                                        <td style="padding: 12px;"><?php echo esc_html($item['item_code']); ?></td>
                                        <td style="padding: 12px; text-align: center;" class="<?php echo $color; ?>">
                                            <strong><?php echo ($qty > 0 ? '+' : '') . $qty; ?></strong>
                                        </td>
                                        <td style="padding: 12px; text-align: center;">
                                            <span class="badge <?php echo ($qty >= 0) ? 'bg-success' : 'bg-danger'; ?> text-white" style="padding: 5px 10px; border-radius: 10px; font-size: 12px;">
                                                <?php echo $type; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <!-- Total Row -->
                                <tr style="border-top: 2px solid #ddd; background-color: #f9f9f9;">
                                    <td colspan="3" style="padding: 12px; text-align: right;"><strong>Total Quantity:</strong></td>
                                    <td style="padding: 12px; text-align: center;"><strong><?php echo $total_qty; ?></strong></td>
                                    <td></td>
                                </tr>
                            <?php else : ?>
                                <tr><td colspan="5" class="text-center" style="padding: 20px; color: #999;">No items found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Footer / Notes -->
                <div class="row">
                    <div class="col-12">
                        <?php if (!empty($adjustment->adjustment_note)): ?>
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #6c757d;">
                            <h6 style="margin: 0 0 5px 0; font-weight: 700; color: #333;">Note:</h6>
                            <p style="margin: 0; font-size: 14px; color: #555;"><?php echo nl2br(esc_html($adjustment->adjustment_note)); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <div style="margin-top: 20px; font-size: 12px; color: #999; text-align: right;">
                            Created By: <?php echo esc_html(get_the_author_meta('display_name', $adjustment->created_by)); ?> | 
                            Created On: <?php echo esc_html($adjustment->created_date); ?>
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

                    const ref = '<?php echo esc_js($adjustment->reference_no); ?>';
                    pdf.save('Adjustment_' + ref + '.pdf');
                });
            });
        })(jQuery);
        </script>

        <?php
    }
}
