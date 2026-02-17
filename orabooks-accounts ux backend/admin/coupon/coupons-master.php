<?php
// Prevent direct access
if (!defined('ABSPATH')) { exit; }

class OraBooks_Coupons_Master {

    public static function render() {
        global $wpdb;

        // Handle Delete Action
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $delete_id = intval($_GET['id']);
            
            if (isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_coupon_' . $delete_id)) {
                $table_name = $wpdb->prefix . 'orabooks_db_coupons';
                $deleted = $wpdb->delete($table_name, ['id' => $delete_id], ['%d']);
                
                if ($deleted !== false) {
                    echo '<div class="notice notice-success is-dismissible"><p>Coupon deleted successfully.</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>Failed to delete coupon.</p></div>';
                }
            } else {
                echo '<div class="notice notice-error"><p>Security check failed.</p></div>';
            }
        }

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
                        <i class="fa-solid fa-tags text-purple-600"></i>
                        Coupons Master
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Manage all master discount coupons</p>
                </div>
                <a href="<?php echo admin_url('admin.php?page=orabooks-create-coupon'); ?>" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-plus"></i> Create Coupon
                </a>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-xl shadow-md p-4 mb-4 filter-section">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" id="search_term" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" placeholder="Search coupons...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Coupon Type</label>
                        <select id="filter_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Types</option>
                            <option value="Percentage">Percentage</option>
                            <option value="Fixed">Fixed</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="filter_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="">All Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button id="searchBtn" class="w-full px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all">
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
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="0" checked> ID</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="1" checked> Occasion Name</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="2" checked> Expire Date</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="3" checked> Value</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="4" checked> Type</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="5" checked> Status</label>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" class="column-toggle rounded" data-column="6" checked> Action</label>
                </div>
            </div>

            <!-- Data Table -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table id="couponsMasterTable" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-indigo-600 to-purple-600">
                            <tr>
                                <th data-col="0" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">ID</th>
                                <th data-col="1" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Occasion Name</th>
                                <th data-col="2" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Expire Date</th>
                                <th data-col="3" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Value</th>
                                <th data-col="4" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Type</th>
                                <th data-col="5" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Status</th>
                                <th data-col="6" class="px-4 py-3 text-left text-xs font-medium text-white uppercase tracking-wider no-export">Action</th>
                            </tr>
                        </thead>
                        <tbody id="coupons-table-body" class="bg-white divide-y divide-gray-200">
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Click Search to load data</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary -->
            <div id="coupons-summary" class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-3"></div>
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
                loadCoupons();
            });
            
            function loadCoupons() {
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'search_coupons_master',
                        security: nonce,
                        search_term: $('#search_term').val(),
                        filter_type: $('#filter_type').val(),
                        filter_status: $('#filter_status').val()
                    },
                    beforeSend: function() {
                        $('#coupons-table-body').html('<tr><td colspan="7" class="px-4 py-8 text-center"><i class="fa-solid fa-spinner fa-spin mr-2"></i>Loading...</td></tr>');
                    },
                    success: function(res) {
                        $('#coupons-table-body').html(res);
                        updateSummary();
                    },
                    error: function() {
                        $('#coupons-table-body').html('<tr><td colspan="7" class="px-4 py-8 text-center text-red-500">Error loading data</td></tr>');
                        $('#coupons-summary').html('');
                    }
                });
            }
            
            // Load on page load
            loadCoupons();
            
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
                        table_type: 'master'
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
                $('#couponsMasterTable thead tr th:visible').each(function() {
                    if (!$(this).hasClass('no-export')) text += $(this).text().trim() + '\t';
                });
                text += '\n';
                $('#coupons-table-body tr').each(function() {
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
                doc.text('Coupons Master', 14, 15);
                doc.autoTable({
                    html: '#couponsMasterTable',
                    startY: 25,
                    theme: 'grid',
                    styles: { fontSize: 8 },
                    headStyles: { fillColor: [99, 102, 241] },
                    didParseCell: function(data) {
                        if (data.column.index === 6) data.cell.text = [];
                    }
                });
                doc.save('Coupons_Master_' + new Date().toISOString().slice(0,10) + '.pdf');
            });
            
            // Export Excel
            $('#exportExcel').on('click', function() {
                const data = [['ID', 'Occasion Name', 'Expire Date', 'Value', 'Type', 'Status']];
                $('#coupons-table-body tr').each(function() {
                    const row = [];
                    $(this).find('td').each(function(idx) {
                        if (idx < 6) row.push($(this).text().trim());
                    });
                    if (row.length > 0) data.push(row);
                });
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.aoa_to_sheet(data);
                XLSX.utils.book_append_sheet(wb, ws, 'Coupons Master');
                XLSX.writeFile(wb, 'Coupons_Master_' + new Date().toISOString().slice(0,10) + '.xlsx');
            });
            
            // Export CSV
            $('#exportCSV').on('click', function() {
                let csv = 'ID,Occasion Name,Expire Date,Value,Type,Status\n';
                $('#coupons-table-body tr').each(function() {
                    const row = [];
                    $(this).find('td').each(function(idx) {
                        if (idx < 6) row.push('"' + $(this).text().trim().replace(/"/g, '""') + '"');
                    });
                    if (row.length > 0) csv += row.join(',') + '\n';
                });
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'Coupons_Master_' + new Date().toISOString().slice(0,10) + '.csv';
                link.click();
            });

            function updateSummary() {
                const rows = $('#coupons-table-body tr');
                if (!rows.length || rows.first().find('td').length === 1) {
                    $('#coupons-summary').html('');
                    return;
                }

                let total = 0, active = 0, inactive = 0, expired = 0, totalValue = 0;
                const today = new Date();

                rows.each(function() {
                    const tds = $(this).find('td');
                    if (tds.length < 6) return;
                    total++;
                    const expireText = $(tds[2]).text().trim();
                    const statusChecked = $(this).find('.toggle-status').is(':checked');
                    if (statusChecked) active++; else inactive++;

                    if (expireText) {
                        const parts = expireText.split('-');
                        if (parts.length === 3) {
                            const d = new Date(parts[2], parts[1]-1, parts[0]);
                            if (d < today) expired++;
                        }
                    }

                    const valText = $(tds[3]).text().replace(/[,]/g,'').trim();
                    const val = parseFloat(valText);
                    if (!isNaN(val)) totalValue += val;
                });

                $('#coupons-summary').html(`
                    <div class="p-3 rounded-lg bg-indigo-50 border border-indigo-100">
                        <div class="text-xs text-indigo-700">Total Coupons</div>
                        <div class="text-xl font-semibold text-indigo-900">${total}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-green-50 border border-green-100">
                        <div class="text-xs text-green-700">Active</div>
                        <div class="text-xl font-semibold text-green-900">${active}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-amber-50 border border-amber-100">
                        <div class="text-xs text-amber-700">Expired</div>
                        <div class="text-xl font-semibold text-amber-900">${expired}</div>
                    </div>
                    <div class="p-3 rounded-lg bg-purple-50 border border-purple-100">
                        <div class="text-xs text-purple-700">Total Value</div>
                        <div class="text-xl font-semibold text-purple-900">${totalValue.toFixed(2)}</div>
                    </div>
                `);
            }
        });
        </script>
        
        <?php
    }
}

// AJAX: Search Coupons Master
add_action('wp_ajax_search_coupons_master', 'orabooks_search_coupons_master');
function orabooks_search_coupons_master() {
    check_ajax_referer('coupon_action_nonce', 'security');
    global $wpdb;
    
    $table = $wpdb->prefix . 'orabooks_db_coupons';
    $search = sanitize_text_field($_POST['search_term'] ?? '');
    $type = sanitize_text_field($_POST['filter_type'] ?? '');
    $status = $_POST['filter_status'] ?? '';
    
    $sql = "SELECT * FROM $table WHERE 1=1";
    
    if ($search !== '') {
        $like = '%' . $wpdb->esc_like($search) . '%';
        $sql .= $wpdb->prepare(" AND (name LIKE %s OR code LIKE %s OR description LIKE %s)", $like, $like, $like);
    }
    
    if ($type !== '') {
        $sql .= $wpdb->prepare(" AND type = %s", $type);
    }
    
    if ($status !== '') {
        $sql .= $wpdb->prepare(" AND status = %d", intval($status));
    }
    
    $sql .= " ORDER BY id DESC";
    
    $rows = $wpdb->get_results($sql);
    
    if ($rows) {
        foreach ($rows as $row) {
            $delete_url = wp_nonce_url(
                admin_url('admin.php?page=orabooks-coupons-master&action=delete&id=' . $row->id),
                'delete_coupon_' . $row->id
            );
            
            $status_checked = ($row->status == 1) ? 'checked' : '';
            $expire_class = strtotime($row->expire_date) < time() ? 'text-red-500' : 'text-green-600';
            $type_badge = $row->type === 'Percentage' 
                ? '<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">' . esc_html($row->type) . '</span>'
                : '<span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">' . esc_html($row->type) . '</span>';
            
            echo "<tr class='hover:bg-gray-50 transition-colors'>
                <td data-col='0' class='px-4 py-3 text-sm text-gray-900'>{$row->id}</td>
                <td data-col='1' class='px-4 py-3 text-sm font-medium text-gray-900'>" . esc_html($row->name) . "</td>
                <td data-col='2' class='px-4 py-3 text-sm {$expire_class}'>" . date('d-m-Y', strtotime($row->expire_date)) . "</td>
                <td data-col='3' class='px-4 py-3 text-sm text-gray-900 font-semibold'>" . number_format($row->value, 2) . "</td>
                <td data-col='4' class='px-4 py-3 text-sm'>{$type_badge}</td>
                <td data-col='5' class='px-4 py-3'>
                    <label class='status-toggle'>
                        <input type='checkbox' class='toggle-status' data-id='{$row->id}' {$status_checked}>
                        <span class='slider'></span>
                    </label>
                </td>
                <td data-col='6' class='px-4 py-3 no-export'>
                    <div class='flex gap-2'>
                        <a href='" . esc_url(admin_url('admin.php?page=orabooks-edit-coupon&id=' . $row->id)) . "' class='p-2 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-all' title='Edit'>
                            <i class='fa-solid fa-pen'></i>
                        </a>
                        <a href='" . esc_url($delete_url) . "' class='p-2 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg transition-all' onclick='return confirm(\"Delete this coupon?\");' title='Delete'>
                            <i class='fa-solid fa-trash'></i>
                        </a>
                    </div>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='px-4 py-8 text-center text-gray-500'>No coupons found</td></tr>";
    }
    
    wp_die();
}

// AJAX: Toggle Coupon Status
add_action('wp_ajax_toggle_coupon_status', 'orabooks_toggle_coupon_status');
function orabooks_toggle_coupon_status() {
    check_ajax_referer('coupon_action_nonce', 'security');
    global $wpdb;
    
    $id = intval($_POST['id']);
    $status = intval($_POST['status']);
    $table_type = sanitize_text_field($_POST['table_type'] ?? 'master');
    
    $table = $table_type === 'customer' 
        ? $wpdb->prefix . 'orabooks_db_customer_coupons'
        : $wpdb->prefix . 'orabooks_db_coupons';
    
    $updated = $wpdb->update($table, ['status' => $status], ['id' => $id]);
    
    if ($updated !== false) {
        wp_send_json_success();
    } else {
        wp_send_json_error($wpdb->last_error);
    }
}
