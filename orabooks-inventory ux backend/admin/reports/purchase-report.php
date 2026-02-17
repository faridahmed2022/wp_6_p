<?php
/**
 * Purchase Report Page
 * File: purchase-report.php
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Purchase_Report {

    public static function render() {
        if (!current_user_can('read')) {
            echo '<div class="notice notice-error"><p>Unauthorized.</p></div>';
            return;
        }
        
        global $wpdb;
        
        $purchase_table = $wpdb->prefix . 'orabooks_db_purchase';
        $suppliers_table = $wpdb->prefix . 'orabooks_db_suppliers';
        $warehouse_table = $wpdb->prefix . 'orabooks_db_warehouse';
        $users_table = $wpdb->prefix . 'users';
        
        // Pagination
        $per_page = 20;
        $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $offset = ($current_page - 1) * $per_page;
        
        // Filters
        $warehouse_filter = isset($_GET['warehouse']) ? intval($_GET['warehouse']) : 0;
        $supplier_filter = isset($_GET['supplier']) ? intval($_GET['supplier']) : 0;
        $date_from = isset($_GET['date_from']) ? sanitize_text_field($_GET['date_from']) : '';
        $date_to = isset($_GET['date_to']) ? sanitize_text_field($_GET['date_to']) : '';
        
        // Build query
        $where = ["p.status = 1"];
        if ($warehouse_filter > 0) {
            $where[] = $wpdb->prepare("p.warehouse_id = %d", $warehouse_filter);
        }
        if ($supplier_filter > 0) {
            $where[] = $wpdb->prepare("p.supplier_id = %d", $supplier_filter);
        }
        if (!empty($date_from)) {
            $where[] = $wpdb->prepare("p.purchase_date >= %s", $date_from);
        }
        if (!empty($date_to)) {
            $where[] = $wpdb->prepare("p.purchase_date <= %s", $date_to);
        }
        
        $where_clause = implode(' AND ', $where);
        
        // Get total count
        $total_items = $wpdb->get_var("SELECT COUNT(*) FROM {$purchase_table} p WHERE {$where_clause}");
        $total_pages = ceil($total_items / $per_page);
        
        // Get purchases
        $purchases = $wpdb->get_results("
            SELECT p.*, s.supplier_name, u.display_name as created_by_name
            FROM {$purchase_table} p
            LEFT JOIN {$suppliers_table} s ON p.supplier_id = s.id
            LEFT JOIN {$users_table} u ON p.created_by = u.ID
            WHERE {$where_clause}
            ORDER BY p.id DESC
            LIMIT {$per_page} OFFSET {$offset}
        ");
        
        // Get summary statistics
        $stats = $wpdb->get_row("
            SELECT 
                SUM(p.grand_total) as total_purchase_amount,
                SUM(p.paid_amount) as total_paid_amount,
                SUM(p.grand_total - p.paid_amount) as total_due_amount
            FROM {$purchase_table} p
            WHERE {$where_clause}
        ");
        
        // Get total quantity from purchase items
        $purchase_items_table = $wpdb->prefix . 'orabooks_db_purchaseitems';
        $purchase_ids = array_column($purchases, 'id');
        $total_qty = 0;
        if (!empty($purchase_ids)) {
            $ids_placeholder = implode(',', array_fill(0, count($purchase_ids), '%d'));
            $total_qty = $wpdb->get_var($wpdb->prepare(
                "SELECT SUM(purchase_qty) FROM {$purchase_items_table} WHERE purchase_id IN ({$ids_placeholder})",
                ...$purchase_ids
            ));
        }
        
        // Get warehouses for filter
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$warehouse_table} WHERE status = 1 ORDER BY warehouse_name ASC");
        
        // Get suppliers for filter
        $suppliers = $wpdb->get_results("SELECT id, supplier_name FROM {$suppliers_table} WHERE status = 1 ORDER BY supplier_name ASC");
        
        // Currency symbol
        $currency_symbol = '৳';
        
        ?>
        <style>
            .stats-card {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                margin-bottom: 20px;
            }
            .stats-card.blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            .stats-card.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
            .stats-card.orange { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
            .stats-card.red { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
            .stats-card h3 { margin: 0 0 10px 0; font-size: 16px; opacity: 0.9; }
            .stats-card .amount { font-size: 28px; font-weight: bold; margin: 0; }
            .filter-section { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
            .table-actions a { margin-right: 8px; text-decoration: none; }
            .badge { padding: 5px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
            .badge-received { background: #28a745; color: white; }
            .badge-pending { background: #ffc107; color: #000; }
            .badge-ordered { background: #17a2b8; color: white; }
            .badge-paid { background: #28a745; color: white; }
            .badge-partial { background: #ffc107; color: #000; }
            .badge-due { background: #dc3545; color: white; }
            .pagination { display: flex; justify-content: center; gap: 5px; margin-top: 20px; }
            .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; }
            .pagination .current { background: #007bff; color: white; border-color: #007bff; }
        </style>

        <div class="wrap">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="wp-heading-inline">Purchase List</h1>
                <a href="<?php echo admin_url('admin.php?page=orabooks-add-purchase'); ?>" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Create Purchase
                </a>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card blue">
                        <h3>Total Qty</h3>
                        <p class="amount"><?php echo number_format($total_qty ?? 0, 2); ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card green">
                        <h3>Total Paid Amount</h3>
                        <p class="amount"><?php echo $currency_symbol . ' ' . number_format($stats->total_paid_amount ?? 0, 2); ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card orange">
                        <h3>Total Purchase Amount</h3>
                        <p class="amount"><?php echo $currency_symbol . ' ' . number_format($stats->total_purchase_amount ?? 0, 2); ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card red">
                        <h3>Total Due Amount</h3>
                        <p class="amount"><?php echo $currency_symbol . ' ' . number_format($stats->total_due_amount ?? 0, 2); ?></p>
                        <!-- <small style="opacity: 0.8;">Daily Basis</small> -->
                    </div>
                </div>
            </div>

            <!-- Search Filters -->
            <div class="filter-section">
                <form method="get" action="">
                    <input type="hidden" name="page" value="orabooks-purchase-report">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Warehouse</label>
                            <select name="warehouse" class="form-control">
                                <option value="">All Warehouses</option>
                                <?php foreach ($warehouses as $wh): ?>
                                    <option value="<?php echo $wh->id; ?>" <?php selected($warehouse_filter, $wh->id); ?>>
                                        <?php echo esc_html($wh->warehouse_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Supplier</label>
                            <select name="supplier" class="form-control">
                                <option value="">All Suppliers</option>
                                <?php foreach ($suppliers as $sup): ?>
                                    <option value="<?php echo $sup->id; ?>" <?php selected($supplier_filter, $sup->id); ?>>
                                        <?php echo esc_html($sup->supplier_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Date From</label>
                            <input type="date" name="date_from" class="form-control" value="<?php echo esc_attr($date_from); ?>">
                        </div>
                        <div class="col-md-2">
                            <label>Date To</label>
                            <input type="date" name="date_to" class="form-control" value="<?php echo esc_attr($date_to); ?>">
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary form-control">Search</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Export Buttons -->
            <div class="mb-3 text-end">
                <button id="print-report" class="btn btn-secondary">
                    <i class="fa fa-print"></i> Print
                </button>
                <button id="export-pdf" class="btn btn-danger">
                    <i class="fa fa-file-pdf"></i> PDF
                </button>
                <button id="export-excel" class="btn btn-success">
                    <i class="fa fa-file-excel"></i> Excel
                </button>
                <button id="export-csv" class="btn btn-info">
                    <i class="fa fa-file-csv"></i> CSV
                </button>
            </div>

            <!-- Purchase Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Purchase Date</th>
                            <th>Purchase Code</th>
                            <th>Purchase Status</th>
                            <th>Reference No.</th>
                            <th>Supplier Name</th>
                            <th>Total</th>
                            <th>Paid Payment</th>
                            <th>Payment Status</th>
                            <th>Created by</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($purchases)): ?>
                            <?php 
                            $summary_total = 0;
                            $summary_paid = 0;
                            foreach ($purchases as $purchase): 
                                $summary_total += floatval($purchase->grand_total);
                                $summary_paid += floatval($purchase->paid_amount);
                            ?>
                                <tr>
                                    <td><?php echo esc_html(date('d-m-Y', strtotime($purchase->purchase_date ?? $purchase->created_date))); ?></td>
                                    <td><?php echo esc_html($purchase->purchase_code); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($purchase->purchase_status ?? 'pending'); ?>">
                                            <?php echo esc_html($purchase->purchase_status ?? 'Pending'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo esc_html($purchase->reference_no ?? '-'); ?></td>
                                    <td><?php echo esc_html($purchase->supplier_name ?? '-'); ?></td>
                                    <td><?php echo $currency_symbol . ' ' . number_format($purchase->grand_total, 2); ?></td>
                                    <td><?php echo $currency_symbol . ' ' . number_format($purchase->paid_amount, 2); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($purchase->payment_status ?? 'due'); ?>">
                                            <?php echo esc_html($purchase->payment_status ?? 'Due'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo esc_html($purchase->created_by_name ?? '-'); ?></td>
                                    <td class="table-actions">
                                        <a href="<?php echo admin_url('admin.php?page=orabooks-purchase-invoice&purchase_id=' . $purchase->id); ?>" 
                                           class="btn btn-sm btn-info" title="View Invoice">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="<?php echo admin_url('admin.php?page=orabooks-edit-purchase&purchase_id=' . $purchase->id); ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-danger" title="Delete" 
                                           onclick="return confirm('Are you sure you want to delete this purchase?');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <!-- Summary Row -->
                            <tr class="table-secondary font-weight-bold">
                                <td colspan="5" class="text-end"><strong>Summary:</strong></td>
                                <td><strong><?php echo $currency_symbol . ' ' . number_format($summary_total, 2); ?></strong></td>
                                <td><strong><?php echo $currency_symbol . ' ' . number_format($summary_paid, 2); ?></strong></td>
                                <td colspan="3"></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center">No purchases found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php
                    $base_url = admin_url('admin.php?page=orabooks-purchase-report');
                    if ($warehouse_filter) $base_url .= '&warehouse=' . $warehouse_filter;
                    if ($supplier_filter) $base_url .= '&supplier=' . $supplier_filter;
                    if ($date_from) $base_url .= '&date_from=' . $date_from;
                    if ($date_to) $base_url .= '&date_to=' . $date_to;
                    
                    // Previous
                    if ($current_page > 1): ?>
                        <a href="<?php echo $base_url . '&paged=' . ($current_page - 1); ?>">« Previous</a>
                    <?php endif; ?>
                    
                    <!-- Page numbers -->
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $current_page): ?>
                            <span class="current"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="<?php echo $base_url . '&paged=' . $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <!-- Next -->
                    <?php if ($current_page < $total_pages): ?>
                        <a href="<?php echo $base_url . '&paged=' . ($current_page + 1); ?>">Next »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Include export libraries -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

        <script>
        (function($){
            // Print functionality
            $('#print-report').on('click', function(e){
                e.preventDefault();
                window.print();
            });

            // PDF Export
            $('#export-pdf').on('click', function(e){
                e.preventDefault();
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('l', 'mm', 'a4'); // landscape orientation
                
                // Add title
                doc.setFontSize(18);
                doc.text('Purchase Report', 14, 15);
                
                // Get table data
                const tableData = [];
                const headers = ['Purchase Date', 'Purchase Code', 'Status', 'Ref No.', 'Supplier', 'Total', 'Paid', 'Payment Status', 'Created By'];
                
                <?php if (!empty($purchases)): ?>
                    <?php foreach ($purchases as $purchase): ?>
                        tableData.push([
                            '<?php echo esc_js(date('d-m-Y', strtotime($purchase->purchase_date ?? $purchase->created_date))); ?>',
                            '<?php echo esc_js($purchase->purchase_code); ?>',
                            '<?php echo esc_js($purchase->purchase_status ?? 'Pending'); ?>',
                            '<?php echo esc_js($purchase->reference_no ?? '-'); ?>',
                            '<?php echo esc_js($purchase->supplier_name ?? '-'); ?>',
                            '<?php echo esc_js($currency_symbol . ' ' . number_format($purchase->grand_total, 2)); ?>',
                            '<?php echo esc_js($currency_symbol . ' ' . number_format($purchase->paid_amount, 2)); ?>',
                            '<?php echo esc_js($purchase->payment_status ?? 'Due'); ?>',
                            '<?php echo esc_js($purchase->created_by_name ?? '-'); ?>'
                        ]);
                    <?php endforeach; ?>
                <?php endif; ?>
                
                // Add table
                doc.autoTable({
                    head: [headers],
                    body: tableData,
                    startY: 25,
                    theme: 'grid',
                    styles: { fontSize: 8 },
                    headStyles: { fillColor: [52, 152, 219] }
                });
                
                // Save PDF
                doc.save('Purchase_Report_' + new Date().toISOString().slice(0,10) + '.pdf');
            });

            // Excel Export
            $('#export-excel').on('click', function(e){
                e.preventDefault();
                
                const data = [];
                // Add headers
                data.push(['Purchase Date', 'Purchase Code', 'Purchase Status', 'Reference No.', 'Supplier Name', 'Total', 'Paid Payment', 'Payment Status', 'Created by']);
                
                <?php if (!empty($purchases)): ?>
                    <?php foreach ($purchases as $purchase): ?>
                        data.push([
                            '<?php echo esc_js(date('d-m-Y', strtotime($purchase->purchase_date ?? $purchase->created_date))); ?>',
                            '<?php echo esc_js($purchase->purchase_code); ?>',
                            '<?php echo esc_js($purchase->purchase_status ?? 'Pending'); ?>',
                            '<?php echo esc_js($purchase->reference_no ?? '-'); ?>',
                            '<?php echo esc_js($purchase->supplier_name ?? '-'); ?>',
                            <?php echo floatval($purchase->grand_total); ?>,
                            <?php echo floatval($purchase->paid_amount); ?>,
                            '<?php echo esc_js($purchase->payment_status ?? 'Due'); ?>',
                            '<?php echo esc_js($purchase->created_by_name ?? '-'); ?>'
                        ]);
                    <?php endforeach; ?>
                <?php endif; ?>
                
                // Create workbook
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.aoa_to_sheet(data);
                
                // Set column widths
                ws['!cols'] = [
                    {wch: 15}, {wch: 15}, {wch: 15}, {wch: 15}, 
                    {wch: 20}, {wch: 15}, {wch: 15}, {wch: 15}, {wch: 20}
                ];
                
                XLSX.utils.book_append_sheet(wb, ws, 'Purchase Report');
                XLSX.writeFile(wb, 'Purchase_Report_' + new Date().toISOString().slice(0,10) + '.xlsx');
            });

            // CSV Export
            $('#export-csv').on('click', function(e){
                e.preventDefault();
                
                let csv = 'Purchase Date,Purchase Code,Purchase Status,Reference No.,Supplier Name,Total,Paid Payment,Payment Status,Created by\n';
                
                <?php if (!empty($purchases)): ?>
                    <?php foreach ($purchases as $purchase): ?>
                        csv += '<?php echo esc_js(date('d-m-Y', strtotime($purchase->purchase_date ?? $purchase->created_date))); ?>,';
                        csv += '<?php echo esc_js($purchase->purchase_code); ?>,';
                        csv += '<?php echo esc_js($purchase->purchase_status ?? 'Pending'); ?>,';
                        csv += '<?php echo esc_js($purchase->reference_no ?? '-'); ?>,';
                        csv += '<?php echo esc_js($purchase->supplier_name ?? '-'); ?>,';
                        csv += '<?php echo floatval($purchase->grand_total); ?>,';
                        csv += '<?php echo floatval($purchase->paid_amount); ?>,';
                        csv += '<?php echo esc_js($purchase->payment_status ?? 'Due'); ?>,';
                        csv += '<?php echo esc_js($purchase->created_by_name ?? '-'); ?>\n';
                    <?php endforeach; ?>
                <?php endif; ?>
                
                // Create download link
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                const url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                link.setAttribute('download', 'Purchase_Report_' + new Date().toISOString().slice(0,10) + '.csv');
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
        })(jQuery);
        </script>

        <style>
            @media print {
                .no-print, .filter-section, .btn, .pagination, .stats-card { display: none !important; }
                .table { font-size: 10px; }
            }
        </style>

        <?php
    }
}
