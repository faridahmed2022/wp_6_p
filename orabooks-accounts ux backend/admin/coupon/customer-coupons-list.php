<?php
// Prevent direct access
if (!defined('ABSPATH')) { exit; }

class OraBooks_Customer_Coupons_List {

    public static function render() {
        global $wpdb;

        // Handle Delete Action
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $delete_id = intval($_GET['id']);
            
            if (isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_customer_coupon_' . $delete_id)) {
                $table_name = $wpdb->prefix . 'orabooks_db_customer_coupons';
                $deleted = $wpdb->delete($table_name, ['id' => $delete_id], ['%d']);
                
                if ($deleted !== false) {
                    echo '<div class="notice notice-success is-dismissible"><p>Customer coupon deleted successfully.</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>Failed to delete customer coupon.</p></div>';
                }
            } else {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            }
        }

        // Fetch customers for filter
        $customers = $wpdb->get_results("SELECT id, customer_name FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1 ORDER BY customer_name ASC");

        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-datepicker');
        wp_enqueue_style('jquery-ui-css', 'https://code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css');

        // Export libraries
        wp_enqueue_script('xlsx', 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js');
        wp_enqueue_script('jspdf', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
        wp_enqueue_script('autoTable', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js');

        $nonce = wp_create_nonce('coupon_action_nonce');
        ?>
        
        <style>
            .status-toggle { position: relative; display: inline-block; width: 50px; height: 24px; }
            .status-toggle input { opacity: 0; width: 0; height: 0; }
            .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 24px; }
            .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
            input:checked + .slider { background-color: #10b981; }
            input:checked + .slider:before { transform: translateX(26px); }
            @media print { .no-print, .filter-section, .export-buttons { display: none !important; } }
        </style>

        <div class="wrap">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-teal-600"></i>
                        Customer Coupons List
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">View and manage customer-assigned coupons</p>
                </div>
                <a href="<?php echo admin_url('admin.php?page=orabooks-create-customer-coupon'); ?>" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-plus"></i> Create Customer Coupon
                </a>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-xl shadow-md p-4 mb-4 filter-section">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" id="search_term" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500" placeholder="Search...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
                        <select id="filter_customer" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                            <option value="">All Customers</option>
                            <?php foreach ($customers as $c): ?>
                                <option value="<?php echo esc_attr($c->id); ?>"><?php echo esc_html($c->customer_name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Coupon Type</label>
                        <select id="filter_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                            <option value="">All Types</option>
                            <option value="Percentage">Percentage</option>
                            <option value="Fixed">Fixed</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="filter_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button id="searchBtn" class="w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-all">
                            <i class="fa-solid fa-search mr-1"></i> Search
                        </button>
                    </div>
                </div>
            </div>

            <!-- Export Buttons -->
            <div class="flex flex-wrap gap-2 mb-4 export-buttons">
                <button id="copyData" class="px-3 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg text-sm transition-all">
                    <i class="fa-solid fa-copy mr-1"></i> Copy
                </button>
                <button id="exportExcel" class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm transition-all">
                    <i class="fa-solid fa-file-excel mr-1"></i> Excel
                </button>
                <button id="exportPDF" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm transition-all">
                    <i class="fa-solid fa-file-pdf mr-1"></i> PDF
                </button>
                <button id="printReport" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm transition-all">
                    <i class="fa-solid fa-print mr-1"></i> Print
                </button>
                <button id="exportCSV" class="px-3 py-2 bg-cyan-600 hover:bg-cyan-700 text-white rounded-lg text-sm transition-all">
                    <i class="fa-solid fa-file-csv mr-1"></i> CSV
                </button>
                <button id="toggleColumns" class="px-3 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm transition-all">
                    <i class="fa-solid fa-columns mr-1"></i> Columns
                </button>
            </div>

            <!-- Column Visibility Panel -->
            <div id="columnPanel" class="bg-white rounded-lg shadow p-4 mb-4 hidden">
                <h5 class="font-medium text-gray-800 mb-3">Show/Hide Columns</h5>
                <div class="flex flex-wrap gap-4">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="0" checked> Customer Name</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="1" checked> Occasion Name</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="2" checked> Coupon Code</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="3" checked> Expire Date</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="4" checked> Value</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="5" checked> Type</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="6" checked> Description</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="7" checked> Status</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="8" checked> Action</label>
                </div>
            </div>

            <!-- Data Table -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="customerCouponsTable" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-teal-600 to-emerald-600">
                            <tr>
                                <th data-col="0" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Customer Name</th>
                                <th data-col="1" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Occasion Name</th>
                                <th data-col="2" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Coupon Code</th>
                                <th data-col="3" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Expire Date</th>
                                <th data-col="4" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Value</th>
                                <th data-col="5" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Type</th>
                                <th data-col="6" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Description</th>
                                <th data-col="7" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Status</th>
                                <th data-col="8" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider no-export">Action</th>
                            </tr>
                        </thead>
                        <tbody id="customer-coupons-table-body" class="bg-white divide-y divide-gray-200">
                            <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">Click Search to load data</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Summary -->
            <div id="customer-coupons-summary" class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-3"></div>
        </div>

        <script>
        jQuery(function($) {
            const ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
            const nonce = '<?php echo $nonce; ?>';
            
            // Toggle Columns Panel
            $('#toggleColumns').on('click', function() {
                $('#columnPanel').slideToggle();
            });
            
            // Column visibility
            $('.column-toggle').on('change', function() {
                var col = $(this).data('column');
                var visible = $(this).is(':checked');
                $('th[data-col="' + col + '"], td[data-col="' + col + '"]').toggle(visible);
            });
            
            // Search
            $('#searchBtn').on('click', function() {
                loadCustomerCoupons();
            });
            
            function loadCustomerCoupons() {
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'search_customer_coupons',
                        security: nonce,
                        search_term: $('#search_term').val(),
                        filter_customer: $('#filter_customer').val(),
                        filter_type: $('#filter_type').val(),
                        filter_status: $('#filter_status').val()
                    },
                    beforeSend: function() {
                        $('#customer-coupons-table-body').html('<tr><td colspan="9" class="px-4 py-8 text-center"><i class="fa-solid fa-spinner fa-spin mr-2"></i>Loading...</td></tr>');
                    },
                    success: function(res) {
                        $('#customer-coupons-table-body').html(res);
                        updateSummary();
                    },
                    error: function() {
                        $('#customer-coupons-table-body').html('<tr><td colspan="9" class="px-4 py-8 text-center text-red-500">Error loading data</td></tr>');
                        $('#customer-coupons-summary').html('');
                    }
                });
            }
            
            // Load on page load
            loadCustomerCoupons();
            
            // Status toggle
            $(document).on('change', '.toggle-status', function() {
                var id = $(this).data('id');
                var status = $(this).is(':checked') ? 1 : 0;
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'toggle_coupon_status',
                        security: nonce,
                        id: id,
                        status: status,
                        table_type: 'customer'
                    },
                    success: function(res) {
                        if (!res.success) {
                            alert('Failed to update status');
                        }
                    }
                });
            });
            
            // Print
            $('#printReport').on('click', function() {
                window.print();
            });
            
            // Copy
            $('#copyData').on('click', function() {
                var text = '';
                $('#customerCouponsTable thead tr th:visible').each(function() {
                    if (!$(this).hasClass('no-export')) text += $(this).text().trim() + '\t';
                });
                text += '\n';
                $('#customer-coupons-table-body tr').each(function() {
                    $(this).find('td:visible').each(function(idx) {
                        if (!$(this).hasClass('no-export')) text += $(this).text().trim() + '\t';
                    });
                    text += '\n';
                });
                navigator.clipboard.writeText(text).then(function() {
                    alert('Data copied to clipboard!');
                });
            });
            
            // Export PDF
            $('#exportPDF').on('click', function() {
                const { jsPDF } = window.jspdf;
                let doc = new jsPDF('l', 'mm', 'a4');
                doc.setFontSize(18);
                doc.text('Customer Coupons List', 14, 15);
                doc.autoTable({
                    html: '#customerCouponsTable',
                    startY: 25,
                    theme: 'grid',
                    styles: { fontSize: 7 },
                    headStyles: { fillColor: [13, 148, 136] },
                    didParseCell: function(data) {
                        if (data.column.index === 8) data.cell.text = [];
                    }
                });
                doc.save('Customer_Coupons_' + new Date().toISOString().slice(0,10) + '.pdf');
            });
            
            // Export Excel
            $('#exportExcel').on('click', function() {
                const data = [['Customer Name', 'Occasion Name', 'Coupon Code', 'Expire Date', 'Value', 'Type', 'Description', 'Status']];
                $('#customer-coupons-table-body tr').each(function() {
                    const row = [];
                    $(this).find('td').each(function(idx) {
                        if (idx < 8) row.push($(this).text().trim());
                    });
                    if (row.length > 0) data.push(row);
                });
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.aoa_to_sheet(data);
                XLSX.utils.book_append_sheet(wb, ws, 'Customer Coupons');
                XLSX.writeFile(wb, 'Customer_Coupons_' + new Date().toISOString().slice(0,10) + '.xlsx');
            });
            
            // Export CSV
            $('#exportCSV').on('click', function() {
                let csv = 'Customer Name,Occasion Name,Coupon Code,Expire Date,Value,Type,Description,Status\n';
                $('#customer-coupons-table-body tr').each(function() {
                    const row = [];
                    $(this).find('td').each(function(idx) {
                        if (idx < 8) row.push('"' + $(this).text().trim().replace(/"/g, '""') + '"');
                    });
                    if (row.length > 0) csv += row.join(',') + '\n';
                });
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'Customer_Coupons_' + new Date().toISOString().slice(0,10) + '.csv';
                link.click();
            });

            function updateSummary() {
                const rows = $('#customer-coupons-table-body tr');
                if (!rows.length || rows.first().find('td').length === 1) {
                    $('#customer-coupons-summary').html('');
                    return;
                }

                let total = 0, active = 0, inactive = 0, expired = 0, totalValue = 0;
                const today = new Date();

                rows.each(function() {
                    const tds = $(this).find('td');
                    if (tds.length < 8) return;
                    total++;
                    const expireText = $(tds[3]).text().trim();
                    const statusChecked = $(this).find('.toggle-status').is(':checked');
                    if (statusChecked) active++; else inactive++;

                    if (expireText) {
                        const parts = expireText.split('-');
                        if (parts.length === 3) {
                            const d = new Date(parts[2], parts[1]-1, parts[0]);
                            if (d < today) expired++;
                        }
                    }

                    const valText = $(tds[4]).text().replace(/[,]/g,'').trim();
                    const val = parseFloat(valText);
                    if (!isNaN(val)) totalValue += val;
                });

                $('#customer-coupons-summary').html(`
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-100">
                        <div class="text-xs text-emerald-700">Total Assigned</div>
                        <div class="text-xl font-semibold text-emerald-900">${total}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-green-50 border border-green-100">
                        <div class="text-xs text-green-700">Active</div>
                        <div class="text-xl font-semibold text-green-900">${active}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-amber-50 border border-amber-100">
                        <div class="text-xs text-amber-700">Expired</div>
                        <div class="text-xl font-semibold text-amber-900">${expired}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-indigo-50 border border-indigo-100">
                        <div class="text-xs text-indigo-700">Total Value</div>
                        <div class="text-xl font-semibold text-indigo-900">${totalValue.toFixed(2)}</div>
                    </div>
                `);
            }
        });
        </script>
        
        <?php
    }
}

// AJAX: Search Customer Coupons
add_action('wp_ajax_search_customer_coupons', 'orabooks_search_customer_coupons');
function orabooks_search_customer_coupons() {
    check_ajax_referer('coupon_action_nonce', 'security');
    global $wpdb;
    
    $cc_table = $wpdb->prefix . 'orabooks_db_customer_coupons';
    $c_table = $wpdb->prefix . 'orabooks_db_customers';
    $cp_table = $wpdb->prefix . 'orabooks_db_coupons';
    
    $search = sanitize_text_field($_POST['search_term'] ?? '');
    $customer = intval($_POST['filter_customer'] ?? 0);
    $type = sanitize_text_field($_POST['filter_type'] ?? '');
    $status = $_POST['filter_status'] ?? '';
    
    $sql = "SELECT cc.*, cu.customer_name, cp.name as occasion_name 
            FROM $cc_table cc
            LEFT JOIN $c_table cu ON cc.customer_id = cu.id
            LEFT JOIN $cp_table cp ON cc.coupon_id = cp.id
            WHERE 1=1";
    
    if ($search !== '') {
        $like = '%' . $wpdb->esc_like($search) . '%';
        $sql .= $wpdb->prepare(" AND (cc.code LIKE %s OR cc.description LIKE %s OR cu.customer_name LIKE %s OR cp.name LIKE %s)", $like, $like, $like, $like);
    }
    
    if ($customer > 0) {
        $sql .= $wpdb->prepare(" AND cc.customer_id = %d", $customer);
    }
    
    if ($type !== '') {
        $sql .= $wpdb->prepare(" AND cc.type = %s", $type);
    }
    
    if ($status !== '') {
        $sql .= $wpdb->prepare(" AND cc.status = %d", intval($status));
    }
    
    $sql .= " ORDER BY cc.id DESC";
    
    $rows = $wpdb->get_results($sql);
    
    if ($rows) {
        foreach ($rows as $row) {
            $delete_url = wp_nonce_url(
                admin_url('admin.php?page=orabooks-customer-coupons-list&action=delete&id=' . $row->id),
                'delete_customer_coupon_' . $row->id
            );
            
            $status_checked = ($row->status == 1) ? 'checked' : '';
            $expire_class = $row->expire_date && strtotime($row->expire_date) < time() ? 'text-red-500' : 'text-green-600';
            $type_badge = $row->type === 'Percentage' 
                ? '<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">' . esc_html($row->type) . '</span>'
                : '<span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">' . esc_html($row->type) . '</span>';
            
            echo "<tr class='hover:bg-gray-50 transition-colors'>
                <td data-col='0' class='px-4 py-3 text-sm font-medium text-gray-900'>" . esc_html($row->customer_name ?? '-') . "</td>
                <td data-col='1' class='px-4 py-3 text-sm text-gray-700'>" . esc_html($row->occasion_name ?? $row->name ?? '-') . "</td>
                <td data-col='2' class='px-4 py-3 text-sm font-mono text-indigo-600'>" . esc_html($row->code) . "</td>
                <td data-col='3' class='px-4 py-3 text-sm {$expire_class}'>" . ($row->expire_date ? date('d-m-Y', strtotime($row->expire_date)) : '-') . "</td>
                <td data-col='4' class='px-4 py-3 text-sm font-semibold text-gray-900'>" . number_format($row->value ?? 0, 2) . "</td>
                <td data-col='5' class='px-4 py-3 text-sm'>{$type_badge}</td>
                <td data-col='6' class='px-4 py-3 text-sm text-gray-600 max-w-xs truncate'>" . esc_html($row->description ?? '-') . "</td>
                <td data-col='7' class='px-4 py-3'>
                    <label class='status-toggle'>
                        <input type='checkbox' class='toggle-status' data-id='{$row->id}' {$status_checked}>
                        <span class='slider'></span>
                    </label>
                </td>
                <td data-col='8' class='px-4 py-3 no-export'>
                    <div class='flex gap-2'>
                        <a href='" . esc_url(admin_url('admin.php?page=orabooks-edit-customer-coupon&id=' . $row->id)) . "' class='p-2 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-all' title='Edit'>
                            <i class='fa-solid fa-pen'></i>
                        </a>
                        <a href='" . esc_url($delete_url) . "' class='p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-all' onclick='return confirm(\"Delete this customer coupon?\");' title='Delete'>
                            <i class='fa-solid fa-trash'></i>
                        </a>
                    </div>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='9' class='px-4 py-8 text-center text-gray-500'>No customer coupons found</td></tr>";
    }
    
    wp_die();
}
