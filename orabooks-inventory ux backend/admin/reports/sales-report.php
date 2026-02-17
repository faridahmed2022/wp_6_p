<?php
// Prevent direct access
if (!defined('ABSPATH')) { exit; }

class OraBooks_Sales_Report {

    public static function render() {
        global $wpdb;

        // Fetch dropdown data
        $customers  = $wpdb->get_results("SELECT id, customer_name FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1 ORDER BY customer_name ASC");
        $warehouses = $wpdb->get_results("SELECT id, warehouse_name FROM {$wpdb->prefix}orabooks_db_warehouse WHERE status = 1 ORDER BY warehouse_name ASC");
        $users      = get_users(['orderby'=>'display_name']);

        // Get summary statistics (all sales)
        $stats = $wpdb->get_row("
            SELECT 
                SUM(grand_total) as total_sales_amount,
                SUM(paid_amount) as total_paid_amount,
                SUM(grand_total - paid_amount) as total_due_amount
            FROM {$wpdb->prefix}orabooks_db_sales
            WHERE status = 1
        ");

        // Get total quantity from sales items
        $total_qty = $wpdb->get_var("SELECT SUM(sales_qty) FROM {$wpdb->prefix}orabooks_db_salesitems");

        // Currency symbol
        $currency_symbol = '৳';

        // Enqueue jQuery
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_style('jquery-ui-css', 'https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css');

        // Export libraries
        wp_enqueue_script('xlsx', 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js');
        wp_enqueue_script('jspdf', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
        wp_enqueue_script('autoTable', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js');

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
    @media print {
        .no-print, .filter-section, .btn, .stats-card { display: none !important; }
        .table { font-size: 10px; }
    }
</style>

<div class="wrap">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="wp-heading-inline">Sales Report</h1>
        <a href="<?php echo admin_url('admin.php?page=orabooks-add-sale'); ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add New Sale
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
                <h3>Total Sales Amount</h3>
                <p class="amount"><?php echo $currency_symbol . ' ' . number_format($stats->total_sales_amount ?? 0, 2); ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card red">
                <h3>Total Due Amount</h3>
                <p class="amount"><?php echo $currency_symbol . ' ' . number_format($stats->total_due_amount ?? 0, 2); ?></p>
            </div>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="filter-section">
        <div class="row">
            <div class="col-md-2">
                <label>Start Date</label>
                <input type="text" id="start_date" class="form-control datepicker" placeholder="YYYY-MM-DD">
            </div>
            <div class="col-md-2">
                <label>End Date</label>
                <input type="text" id="end_date" class="form-control datepicker" placeholder="YYYY-MM-DD">
            </div>
            <div class="col-md-3">
                <label>Customer</label>
                <select id="customer_id" class="form-control">
                    <option value="">All Customers</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c->id ?>"><?= esc_html($c->customer_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label>Warehouse</label>
                <select id="warehouse_id" class="form-control">
                    <option value="">All Warehouses</option>
                    <?php foreach ($warehouses as $w): ?>
                        <option value="<?= $w->id ?>"><?= esc_html($w->warehouse_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label>User</label>
                <select id="user_id" class="form-control">
                    <option value="">All Users</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= $u->ID ?>"><?= esc_html($u->display_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1">
                <label>&nbsp;</label>
                <button id="searchBtn" class="btn btn-primary form-control">Search</button>
            </div>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="mb-3 text-end">
        <button id="printReport" class="btn btn-secondary">
            <i class="fa fa-print"></i> Print
        </button>
        <button id="exportPDF" class="btn btn-danger">
            <i class="fa fa-file-pdf"></i> PDF
        </button>
        <button id="exportExcel" class="btn btn-success">
            <i class="fa fa-file-excel"></i> Excel
        </button>
        <button id="exportCSV" class="btn btn-info">
            <i class="fa fa-file-csv"></i> CSV
        </button>
    </div>

    <!-- Sales Table -->
    <div id="reportTable" class="table-responsive">
        <table id="salesReportTable" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Warehouse Name</th>
                    <th>Invoice No.</th>
                    <th>Sales Date</th>
                    <th>Customer Code</th>
                    <th>Customer Name</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Due</th>
                    <th>User</th>
                    <th>Action</th>
                </tr>
            </thead>
            
            <tbody id="sales-table-body">
                <tr><td colspan="11" style="text-align:center;">Click Search to load data</td></tr>
            </tbody>
            
            <tfoot id="report-summary" class="table-secondary">
                <tr>
                    <th colspan="6" style="text-align:center; font-weight: bold;">Summary:</th>
                    <th id="sum-grand"></th>
                    <th id="sum-paid"></th>
                    <th id="sum-due"></th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<script>
jQuery(function($){

    $(".datepicker").datepicker({ dateFormat: "yy-mm-dd" });

    function calculateSummary() {
        let grand = 0, paid = 0, due = 0;

        $("#sales-table-body tr").each(function() {
            let gt = parseFloat($(this).find("td:eq(6)").text().replace(/,/g,'')) || 0;
            let pd = parseFloat($(this).find("td:eq(7)").text().replace(/,/g,'')) || 0;
            let du = parseFloat($(this).find("td:eq(8)").text().replace(/,/g,'')) || 0;

            grand += gt;
            paid += pd;
            due += du;
        });

        $("#sum-grand").text(grand.toLocaleString(undefined,{minimumFractionDigits:2}));
        $("#sum-paid").text(paid.toLocaleString(undefined,{minimumFractionDigits:2}));
        $("#sum-due").text(due.toLocaleString(undefined,{minimumFractionDigits:2}));
    }

    // Search functionality
    $('#searchBtn').on('click', function (e) {
        e.preventDefault();
        let ajaxurl = "<?php echo admin_url('admin-ajax.php'); ?>";
        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: {
                action: "orabooks_search_sales_report",
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val(),
                customer_id: $('#customer_id').val(),
                user_id: $('#user_id').val(),
                warehouse_id: $('#warehouse_id').val()
            },
            beforeSend: function () {
                $("#sales-table-body").html(
                    '<tr><td colspan="11" style="text-align:center;">Searching...</td></tr>'
                );
            },
            success: function (res) {
                $("#sales-table-body").html(res);
                calculateSummary();
            },
            error: function (xhr) {
                alert("AJAX Error: " + xhr.statusText);
            }
        });
    });

    // Print functionality
    $("#printReport").click(function () {
        window.print();
    });

    // Export PDF
    $("#exportPDF").click(function(){
        const { jsPDF } = window.jspdf;
        let doc = new jsPDF('l', 'mm', 'a4');
        
        doc.setFontSize(18);
        doc.text("Sales Report", 14, 15);
        
        doc.autoTable({ 
            html: '#salesReportTable', 
            startY: 25,
            theme: 'grid',
            styles: { fontSize: 8 },
            headStyles: { fillColor: [52, 152, 219] }
        });
        
        doc.save('Sales_Report_' + new Date().toISOString().slice(0,10) + '.pdf');
    });

    // Export Excel
    $("#exportExcel").click(function(){
        const data = [];
        
        // Add headers
        data.push(['#', 'Warehouse', 'Invoice No.', 'Sales Date', 'Customer Code', 'Customer Name', 'Total', 'Paid', 'Due', 'User']);
        
        // Add data rows
        $("#sales-table-body tr").each(function() {
            const row = [];
            $(this).find('td').each(function(index) {
                if (index < 10) { // Exclude action column
                    row.push($(this).text().trim());
                }
            });
            if (row.length > 0) data.push(row);
        });
        
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        ws['!cols'] = [
            {wch: 5}, {wch: 20}, {wch: 15}, {wch: 12}, 
            {wch: 15}, {wch: 25}, {wch: 12}, {wch: 12}, {wch: 12}, {wch: 20}
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Sales Report');
        XLSX.writeFile(wb, 'Sales_Report_' + new Date().toISOString().slice(0,10) + '.xlsx');
    });

    // Export CSV
    $("#exportCSV").click(function(){
        let csv = '#,Warehouse,Invoice No.,Sales Date,Customer Code,Customer Name,Total,Paid,Due,User\n';
        
        $("#sales-table-body tr").each(function() {
            const row = [];
            $(this).find('td').each(function(index) {
                if (index < 10) { // Exclude action column
                    row.push($(this).text().trim());
                }
            });
            if (row.length > 0) csv += row.join(',') + '\n';
        });
        
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', 'Sales_Report_' + new Date().toISOString().slice(0,10) + '.csv');
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });

});
</script>

<?php
    }
}

// AJAX handler for search
add_action("wp_ajax_orabooks_search_sales_report", "orabooks_search_sales_report");
function orabooks_search_sales_report() {
    global $wpdb;

    $start     = $_POST['start_date'] ?? '';
    $end       = $_POST['end_date'] ?? '';
    $customer  = $_POST['customer_id'] ?? '';
    $user      = $_POST['user_id'] ?? '';
    $warehouse = $_POST['warehouse_id'] ?? '';

    $sql = "SELECT s.*, 
                   c.customer_name, 
                   c.customer_code,
                   w.warehouse_name, 
                   u.display_name
            FROM {$wpdb->prefix}orabooks_db_sales s
            LEFT JOIN {$wpdb->prefix}orabooks_db_customers c ON s.customer_id = c.id
            LEFT JOIN {$wpdb->prefix}orabooks_db_warehouse w ON s.warehouse_id = w.id
            LEFT JOIN {$wpdb->users} u ON s.created_by = u.ID
            WHERE s.status = 1";

    if ($start !== '')     
        $sql .= $wpdb->prepare(" AND DATE(s.sales_date) >= %s", $start);

    if ($end !== '')       
        $sql .= $wpdb->prepare(" AND DATE(s.sales_date) <= %s", $end);

    if ($customer !== '')  
        $sql .= $wpdb->prepare(" AND s.customer_id = %d", $customer);

    if ($user !== '')      
        $sql .= $wpdb->prepare(" AND s.created_by = %d", $user);

    if ($warehouse !== '') 
        $sql .= $wpdb->prepare(" AND s.warehouse_id = %d", $warehouse);
    
    $sql .= " ORDER BY s.sales_date DESC";
    
    $rows = $wpdb->get_results($sql);
    $i = 1;
    
    if ($rows) {
        foreach ($rows as $r) {
            $due = floatval($r->grand_total) - floatval($r->paid_amount);
        
            echo "<tr>
                <td>{$i}</td>
                <td>" . esc_html($r->warehouse_name ?? '-') . "</td>
                <td>" . esc_html($r->sales_code) . "</td>
                <td>" . esc_html(date('d-m-Y', strtotime($r->sales_date))) . "</td>
                <td>" . esc_html($r->customer_code ?? '-') . "</td>
                <td>" . esc_html($r->customer_name ?? '-') . "</td>
                <td>" . number_format($r->grand_total, 2) . "</td>
                <td>" . number_format($r->paid_amount, 2) . "</td>
                <td>" . number_format($due, 2) . "</td>
                <td>" . esc_html($r->display_name ?? '-') . "</td>
                <td>
                    <a href='" . admin_url("admin.php?page=orabooks-edit-sale&sale_id={$r->id}") . "' 
                       class='btn btn-sm btn-primary me-1' title='Edit Sale'>
                       <i class='fa fa-edit'></i>
                    </a>
                    <a href='" . admin_url("admin.php?page=orabooks-sales-invoice&sales_code={$r->sales_code}&sales_id={$r->id}") . "' 
                       class='btn btn-sm btn-info' title='View Invoice'>
                       <i class='fa fa-eye'></i>
                    </a>
                </td>
            </tr>";
            $i++;
        }
    } else {
        echo "<tr><td colspan='11' style='text-align:center;color:#999;'>No records found</td></tr>";
    }

    wp_die();
}
