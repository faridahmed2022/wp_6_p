<?php
if (!defined('ABSPATH')) exit;

class OraBooks_Inventory_Dashboard {

    public static function render() {
        if (!current_user_can('manage_options')) wp_die('Unauthorized');

        $settings = get_option('orabooks_settings', [
            'company_name' => 'OraBook.s',
            'currency' => '$',
            'theme_color' => '#2b8cff'
        ]);
        
        $currency = $settings['currency'];
        
        // Fetch Data
        $customers_count = self::get_customers_count();
        $sales_stats     = self::get_sales_stats();
        $monthly_sales   = self::get_monthly_sales_data();
        $top_items       = self::get_top_items_data();

        ?>
        <div class="wrap orabooks-wrap">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="wp-heading-inline" style="font-size: 24px; font-weight: 600;"><?php echo esc_html($settings['company_name']); ?> Dashboard</h1>
                <span class="text-muted"><?php echo date('l, F j, Y'); ?></span>
            </div>

            <!-- Top Cards -->
            <div class="orabooks-cards">
                <?php self::render_card('👥', 'Total Customers', $customers_count, 'blue', '', 0); ?>
                <?php self::render_card('💰', 'Total Sales', $sales_stats->total_sales, 'purple', $currency); ?>
                <?php self::render_card('✅', 'Total Payment', $sales_stats->total_paid, 'green', $currency); ?>
                <?php self::render_card('⚠️', 'Total Due', $sales_stats->total_due, 'red', $currency); ?>
            </div>
            <div class="row" style="display: flex; gap: 20px; margin-bottom: 20px;">
                <!-- Left: Bar Chart -->
                <div class="col-md-8" style="flex: 2; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 16px; font-weight: 600;">Monthly Sales (<?php echo date('Y'); ?>)</h3>
                    <div style="height: 300px;">
                        <canvas id="monthlySalesChart"></canvas>
                    </div>
                </div>

                <!-- Right: Pie Chart -->
                <div class="col-md-4" style="flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 16px; font-weight: 600;">Top Selling Items</h3>
                    <div style="height: 300px; position: relative;">
                        <canvas id="topItemsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Bottom Section: Reports & Features -->
            <div class="row" style="display: flex; gap: 20px;">
                <!-- Quick Reports -->
                <div class="col-md-6" style="flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 16px; font-weight: 600;">Quick Reports</h3>
                    <ul class="orabooks-links-list">
                        <li>
                            <a href="<?php echo admin_url('admin.php?page=orabooks-sales-report'); ?>">
                                <span class="dashicons dashicons-chart-line"></span> Sales Report
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo admin_url('admin.php?page=orabooks-purchase-report'); ?>">
                                <span class="dashicons dashicons-cart"></span> Purchase Report
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo admin_url('admin.php?page=orabooks-view-customers'); ?>">
                                <span class="dashicons dashicons-groups"></span> Customer List
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo admin_url('admin.php?page=orabooks-view-suppliers'); ?>">
                                <span class="dashicons dashicons-businessman"></span> Supplier List
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Quick Actions / Features -->
                <div class="col-md-6" style="flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 16px; font-weight: 600;">Quick Actions</h3>
                    <div class="orabooks-actions-grid">
                        <a href="<?php echo admin_url('admin.php?page=orabooks-add-sale'); ?>" class="action-btn">
                            <span class="dashicons dashicons-plus"></span> Add Sale
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=orabooks-add-purchase'); ?>" class="action-btn">
                            <span class="dashicons dashicons-plus"></span> Add Purchase
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=orabooks-add-customers'); ?>" class="action-btn">
                            <span class="dashicons dashicons-plus"></span> Add Customer
                        </a>
                        <a href="<?php echo admin_url('admin.php?page=orabooks-add-item'); ?>" class="action-btn">
                            <span class="dashicons dashicons-plus"></span> Add Item
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <style>
            .orabooks-wrap { padding: 20px; font-family: 'Inter', sans-serif; background:#f3f6f9; min-height: 100vh; }
            
            /* Cards */
            .orabooks-cards { display:flex; flex-wrap:wrap; gap:20px; margin-bottom:20px; }
            .orabooks-card { flex:1 1 200px; border-radius:10px; color:#fff; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,0.05); position:relative; overflow:hidden; transition: transform 0.2s; }
            .orabooks-card:hover { transform: translateY(-2px); }
            .card-title { font-size:13px; text-transform:uppercase; opacity:0.9; margin-top:5px; letter-spacing: 0.5px; }
            .card-value { font-size:28px; font-weight:700; margin-top: 5px; }
            .card-icon { position:absolute; right:15px; top:15px; opacity:0.2; font-size:40px; }
            
            .card-purple { background:linear-gradient(135deg,#a75bd4,#d46ccf);}
            .card-red { background:linear-gradient(135deg,#ff6b6b,#ff4b4b);}
            .card-green { background:linear-gradient(135deg,#00c6a7,#5cc6a6);}
            .card-blue { background:linear-gradient(135deg,#2b8cff,#1d6ef1);}

            /* Links List */
            .orabooks-links-list { list-style: none; padding: 0; margin: 0; }
            .orabooks-links-list li { margin-bottom: 10px; border-bottom: 1px solid #f0f0f0; padding-bottom: 10px; }
            .orabooks-links-list li:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
            .orabooks-links-list a { text-decoration: none; color: #333; font-weight: 500; display: flex; align-items: center; gap: 10px; transition: color 0.2s; }
            .orabooks-links-list a:hover { color: #2b8cff; }
            .orabooks-links-list .dashicons { color: #888; }

            /* Actions Grid */
            .orabooks-actions-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
            .action-btn { display: flex; align-items: center; justify-content: center; gap: 8px; background: #f8f9fa; border: 1px solid #e2e6ea; padding: 10px; border-radius: 6px; text-decoration: none; color: #495057; font-weight: 500; transition: all 0.2s; }
            .action-btn:hover { background: #e9ecef; color: #2b8cff; border-color: #dee2e6; }
        </style>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Monthly Sales Chart
            const ctxSales = document.getElementById('monthlySalesChart').getContext('2d');
            new Chart(ctxSales, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($monthly_sales['labels']); ?>,
                    datasets: [{
                        label: 'Sales',
                        data: <?php echo json_encode($monthly_sales['data']); ?>,
                        backgroundColor: '#2b8cff',
                        borderRadius: 4,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [2, 2] } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // Top Items Chart
            const ctxItems = document.getElementById('topItemsChart').getContext('2d');
            new Chart(ctxItems, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($top_items['labels']); ?>,
                    datasets: [{
                        data: <?php echo json_encode($top_items['data']); ?>,
                        backgroundColor: ['#2b8cff', '#00c6a7', '#a75bd4', '#ff6b6b', '#f7c325'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right', labels: { boxWidth: 12, usePointStyle: true } }
                    }
                }
            });
        });
        </script>
        <?php
    }

    private static function render_card($icon, $label, $value, $color, $currency = '', $decimals = 2) {
        ?>
        <div class="orabooks-card card-<?php echo esc_attr($color); ?>">
            <div class="card-value">
                <?php echo esc_html($currency . number_format($value, $decimals)); ?>
            </div>
            <div class="card-title"><?php echo esc_html($label); ?></div>
            <div class="card-icon"><?php echo esc_html($icon); ?></div>
        </div>
        <?php
    }

    private static function get_customers_count() {
        global $wpdb;
        $count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1");
        return intval($count);
    }

    private static function get_sales_stats() {
        global $wpdb;
        $stats = $wpdb->get_row("
            SELECT 
                SUM(grand_total) as total_sales,
                SUM(paid_amount) as total_paid,
                SUM(grand_total - paid_amount) as total_due
            FROM {$wpdb->prefix}orabooks_db_sales
            WHERE status = 1
        ");
        
        return (object) [
            'total_sales' => floatval($stats->total_sales ?? 0),
            'total_paid'  => floatval($stats->total_paid ?? 0),
            'total_due'   => floatval($stats->total_due ?? 0)
        ];
    }

    private static function get_monthly_sales_data() {
        global $wpdb;
        $year = date('Y');
        $results = $wpdb->get_results($wpdb->prepare("
            SELECT MONTH(sales_date) as month, SUM(grand_total) as total
            FROM {$wpdb->prefix}orabooks_db_sales
            WHERE status = 1 AND YEAR(sales_date) = %d
            GROUP BY MONTH(sales_date)
            ORDER BY month ASC
        ", $year));

        $data = array_fill(1, 12, 0);
        foreach ($results as $row) {
            $data[intval($row->month)] = floatval($row->total);
        }

        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'data'   => array_values($data)
        ];
    }

    private static function get_top_items_data() {
        global $wpdb;
        $results = $wpdb->get_results("
            SELECT i.item_name, SUM(si.sales_qty) as total_qty
            FROM {$wpdb->prefix}orabooks_db_salesitems si
            JOIN {$wpdb->prefix}orabooks_db_items i ON si.item_id = i.id
            GROUP BY si.item_id
            ORDER BY total_qty DESC
            LIMIT 5
        ");

        $labels = [];
        $data = [];

        if ($results) {
            foreach ($results as $row) {
                $labels[] = $row->item_name;
                $data[] = floatval($row->total_qty);
            }
        } else {
            // Fallback if no data
            $labels = ['No Data'];
            $data = [1];
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
