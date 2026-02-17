<?php
// Prevent direct access
if (!defined('ABSPATH')) { exit; }

class OraBooks_Advance_List {

    public static function render() {
        global $wpdb;

        // Handle Delete Action
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $delete_id = intval($_GET['id']);
            
            // Verify Nonce
            if (isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_advance_' . $delete_id)) {
                $table_name = $wpdb->prefix . 'orabooks_db_custadvance';
                $deleted = $wpdb->delete($table_name, ['id' => $delete_id], ['%d']);
                
                if ($deleted !== false) {
                    echo '<div class="notice notice-success is-dismissible"><p>Advance record deleted successfully.</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>Failed to delete record.</p></div>';
                }
            } else {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            }
        }

        // Fetch dropdown data
        $customers  = $wpdb->get_results("SELECT id, customer_name FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1 ORDER BY customer_name ASC");
        $payment_types = $wpdb->get_results("SELECT id, payment_type FROM {$wpdb->prefix}orabooks_db_paymenttypes WHERE status = 1 ORDER BY payment_type ASC");
        $users      = get_users(['orderby'=>'display_name']);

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
    .filter-section { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
    @media print {
        .no-print, .filter-section, .btn { display: none !important; }
        .table { font-size: 10px; }
    }
    /* ✅ Sliding Toggle Switch */
    .status-toggle {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }
    .status-toggle input { opacity: 0; width: 0; height: 0; }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .slider { background-color: #46b450; }
    input:checked + .slider:before { transform: translateX(26px); }
    .slider.round { border-radius: 24px; }
    .slider.round:before { border-radius: 50%; }
</style>

<div class="wrap">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="wp-heading-inline">Advance List</h1>
        <a href="<?php echo admin_url('admin.php?page=orabooks-add-advance'); ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Advance
        </a>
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
                <label>Payment Type</label>
                <select id="payment_type" class="form-control">
                    <option value="">All Types</option>
                    <?php foreach ($payment_types as $pt): ?>
                        <option value="<?= esc_attr($pt->payment_type) ?>"><?= esc_html($pt->payment_type) ?></option>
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
        <button id="toggleColumns" class="btn btn-warning">
            <i class="fa fa-columns"></i> Column
        </button>
    </div>

    <!-- Column Visibility Panel -->
    <div id="columnPanel" class="card mb-3" style="display:none; padding: 15px;">
        <h5>Show/Hide Columns</h5>
        <div class="row">
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="0" checked> ID</label></div>
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="1" checked> Date</label></div>
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="2" checked> Customer Name</label></div>
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="3" checked> Amount</label></div>
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="4" checked> Payment Type</label></div>
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="5" checked> Created by</label></div>
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="6" checked> Status</label></div>
            <div class="col-md-2"><label><input type="checkbox" class="column-toggle" data-column="7" checked> Action</label></div>
        </div>
    </div>

    <!-- Advance Table -->
    <div id="reportTable" class="table-responsive">
        <table id="advanceListTable" class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th data-col="0">ID</th>
                    <th data-col="1">Date</th>
                    <th data-col="2">Customer Name</th>
                    <th data-col="3">Amount</th>
                    <th data-col="4">Payment Type</th>
                    <th data-col="5">Created by</th>
                    <th data-col="6">Status</th>
                    <th data-col="7" class="no-export">Action</th>
                </tr>
            </thead>
            
            <tbody id="advance-table-body">
                <tr><td colspan="7" style="text-align:center;">Click Search to load data</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
jQuery(function($){

    $(".datepicker").datepicker({ dateFormat: "yy-mm-dd" });

    // Toggle column visibility panel
    $('#toggleColumns').on('click', function() {
        $('#columnPanel').slideToggle();
    });

    // Column visibility toggle
    $('.column-toggle').on('change', function() {
        var column = $(this).data('column');
        var isChecked = $(this).is(':checked');
        
        if (isChecked) {
            $('th[data-col="' + column + '"]').show();
            $('td[data-col="' + column + '"]').show();
        } else {
            $('th[data-col="' + column + '"]').hide();
            $('td[data-col="' + column + '"]').hide();
        }
    });

    // Search functionality
    $('#searchBtn').on('click', function (e) {
        e.preventDefault();
        let ajaxurl = "<?php echo admin_url('admin-ajax.php'); ?>";
        // alert($('#start_date').val());
        $.ajax({
            url: ajaxurl,
            type: "POST",
            data: {
                action: "orabooks_search_advance_list",
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val(),
                customer_id: $('#customer_id').val(),
                payment_type: $('#payment_type').val(),
                user_id: $('#user_id').val()
            },
            beforeSend: function () {
                $("#advance-table-body").html(
                    '<tr><td colspan="7" style="text-align:center;">Searching...</td></tr>'
                );
            },
            success: function (res) {
                $("#advance-table-body").html(res);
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
        doc.text("Advance List", 14, 15);
        
        doc.autoTable({ 
            html: '#advanceListTable', 
            startY: 25,
            theme: 'grid',
            styles: { fontSize: 8 },
            headStyles: { fillColor: [52, 152, 219] },
            didParseCell: function (data) {
                // Skip Action column
                if (data.column.index === 7) {
                    data.cell.text = [];
                }
            }
        });
        
        doc.save('Advance_List_' + new Date().toISOString().slice(0,10) + '.pdf');
    });

    // Export Excel
    $("#exportExcel").click(function(){
        const data = [];
        
        // Add headers
        data.push(['ID', 'Date', 'Customer Name', 'Amount', 'Payment Type', 'Created by']);
        
        // Add data rows
        $("#advance-table-body tr").each(function() {
            const row = [];
            $(this).find('td').each(function(index) {
                if (index < 7) { // Exclude action column
                    row.push($(this).text().trim());
                }
            });
            if (row.length > 0) data.push(row);
        });
        
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        
        ws['!cols'] = [
            {wch: 8}, {wch: 12}, {wch: 25}, {wch: 15}, {wch: 15}, {wch: 20}
        ];
        
        XLSX.utils.book_append_sheet(wb, ws, 'Advance List');
        XLSX.writeFile(wb, 'Advance_List_' + new Date().toISOString().slice(0,10) + '.xlsx');
    });

    // Export CSV
    $("#exportCSV").click(function(){
        let csv = 'ID,Date,Customer Name,Amount,Payment Type,Created by\n';
        
        $("#advance-table-body tr").each(function() {
            const row = [];
            $(this).find('td').each(function(index) {
                if (index < 7) { // Exclude action column
                    row.push('"' + $(this).text().trim().replace(/"/g, '""') + '"');
                }
            });
            if (row.length > 0) csv += row.join(',') + '\n';
        });
        
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', 'Advance_List_' + new Date().toISOString().slice(0,10) + '.csv');
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });

    // Trigger search on page load
    $('#searchBtn').trigger('click');

    // ✅ AJAX: Toggle Status
    $(document).on('change', '.toggle-status', function() {
        let id = $(this).data('id');
        let status = $(this).is(':checked') ? 1 : 0;
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'orabooks_toggle_advance_status',
                id: id,
                status: status,
                security: '<?php echo wp_create_nonce("advance_action_nonce"); ?>'
            },
            success: function(response) {
                if (!response.success) {
                    alert('❌ Failed to update status.');
                }
            },
            error: function() {
                alert('⚠️ AJAX error while updating status.');
            }
        });
    });

});
</script>

<?php
    }
}

// AJAX handler for search
add_action("wp_ajax_orabooks_search_advance_list", "orabooks_search_advance_list");
function orabooks_search_advance_list() {
    global $wpdb;
    
    $start     = $_POST['start_date'] ?? '';
    $end       = $_POST['end_date'] ?? '';
    $customer  = $_POST['customer_id'] ?? '';
    $payment_type = $_POST['payment_type'] ?? '';
    $user      = $_POST['user_id'] ?? '';
    
    $sql = "SELECT ad.*, 
                   cu.customer_name,
                   us.display_name
            FROM {$wpdb->prefix}orabooks_db_custadvance ad
            LEFT JOIN {$wpdb->prefix}orabooks_db_customers cu ON ad.customer_id = cu.id
            LEFT JOIN {$wpdb->users} us ON ad.created_by COLLATE utf8mb4_unicode_520_ci = us.user_login
            WHERE 1=1";

    if ($start !== '')
        $sql .= $wpdb->prepare(" AND DATE(ad.payment_date) >= %s", $start);

    if ($end !== '')
        $sql .= $wpdb->prepare(" AND DATE(ad.payment_date) <= %s", $end);

    if ($customer !== '')
        $sql .= $wpdb->prepare(" AND ad.customer_id = %d", $customer);

    if ($payment_type !== '')
        $sql .= $wpdb->prepare(" AND ad.payment_type = %s", $payment_type);

    if ($user !== '')
        $sql .= $wpdb->prepare(" AND us.ID = %d", $user);
    
    $sql .= " ORDER BY ad.id DESC, ad.payment_type DESC";
    
    $rows = $wpdb->get_results($sql);
    $nonce = wp_create_nonce('advance_action_nonce');

    if ($rows) {
        foreach ($rows as $row) {
            $delete_url = wp_nonce_url(
                admin_url('admin.php?page=orabooks-advance-list&action=delete&id=' . $row->id),
                'delete_advance_' . $row->id
            );
        
            $status_checked = ($row->status == 1) ? 'checked' : '';
            $status_toggle = '
                <label class="status-toggle">
                    <input type="checkbox" class="toggle-status" data-id="' . esc_attr($row->id) . '" ' . $status_checked . '>
                    <span class="slider round"></span>
                </label>';

            echo "<tr>
                <td data-col='0'>{$row->id}</td>
                <td data-col='1'>" . esc_html(date('d-m-Y', strtotime($row->payment_date))) . "</td>
                <td data-col='2'>" . esc_html($row->customer_name ?? '-') . "</td>
                <td data-col='3'>" . number_format($row->amount, 2) . "</td>
                <td data-col='4'>" . esc_html($row->payment_type) . "</td>
                <td data-col='5'>" . esc_html($row->display_name ?? $row->created_by ?? '-') . "</td>
                <td data-col='6'>{$status_toggle}</td>
                <td data-col='7' class='no-export'>
                    <a href='admin.php?page=orabooks-edit-advance&id={$row->id}' class='btn btn-sm btn-primary' title='Edit'>
                        <i class='fa fa-edit'></i>
                    </a>
                    <a href='" . esc_url($delete_url) . "' 
                       class='btn btn-sm btn-danger' 
                       onclick='return confirm(\"Are you sure you want to delete this advance?\");'
                       title='Delete'>
                       <i class='fa fa-trash'></i>
                    </a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7' style='text-align:center;color:#999;'>No records found</td></tr>";
    }

    wp_die();
}

// ✅ AJAX: Toggle Status Handler
add_action('wp_ajax_orabooks_toggle_advance_status', function() {
    check_ajax_referer('advance_action_nonce', 'security');
    if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized access.');

    global $wpdb;
    $table = $wpdb->prefix . 'orabooks_db_custadvance';

    $id = intval($_POST['id']);
    $status = intval($_POST['status']);

    $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
    $updated !== false ? wp_send_json_success() : wp_send_json_error();
});
