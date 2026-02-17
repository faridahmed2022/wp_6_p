<?php
if (!defined('ABSPATH')) exit;

class Inventory_Frontend_Dashboard {

    public static function render() {
        if (!is_user_logged_in()) {
            wp_redirect(wp_login_url(home_url('/inventory')));
            exit;
        }

        global $wpdb;
        $current_user = wp_get_current_user();
        
        // Enqueue FontAwesome for frontend
        wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [], null);
        
        // Get statistics
        $total_items = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_items WHERE status = 1");
        $total_customers = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1");
        $total_suppliers = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_suppliers WHERE status = 1");
        $total_warehouses = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_warehouses WHERE status = 1");
        
        ob_start();
        ?>
        <!-- FontAwesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
        
        <!-- Left Sidebar Menu -->
        <div class="inventory-sidebar" id="inventorySidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-warehouse"></i>
                    <span class="sidebar-title">Inventory</span>
                </div>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <nav class="sidebar-nav">
                <a href="<?php echo site_url('/inventory/'); ?>" class="nav-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Settings -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="settings">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="settings-group">
                        <a href="<?php echo site_url('/inventory/store-profile/'); ?>"><i class="fas fa-store"></i><span>Store Profile</span></a>
                        <a href="<?php echo site_url('/inventory/warehouse/'); ?>"><i class="fas fa-warehouse"></i><span>Warehouse</span></a>
                        <a href="<?php echo site_url('/inventory/db-backup/'); ?>"><i class="fas fa-database"></i><span>DB Backup</span></a>
                    </div>
                </div>

                <!-- Items -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="items">
                        <i class="fas fa-box"></i>
                        <span>Items</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="items-group">
                        <a href="<?php echo site_url('/inventory/items/'); ?>"><i class="fas fa-boxes-stacked"></i><span>View Items</span></a>
                        <a href="<?php echo site_url('/inventory/items/add-item/'); ?>"><i class="fas fa-plus-circle"></i><span>Add Item</span></a>
                        <a href="<?php echo site_url('/inventory/items/add-service/'); ?>"><i class="fas fa-concierge-bell"></i><span>Add Service</span></a>
                        <a href="<?php echo site_url('/inventory/items/categories/'); ?>"><i class="fas fa-tags"></i><span>Categories</span></a>
                        <a href="<?php echo site_url('/inventory/items/brands/'); ?>"><i class="fas fa-trademark"></i><span>Brands</span></a>
                        <a href="<?php echo site_url('/inventory/items/units/'); ?>"><i class="fas fa-ruler-combined"></i><span>Units</span></a>
                        <a href="<?php echo site_url('/inventory/items/variants/'); ?>"><i class="fas fa-layer-group"></i><span>Variants</span></a>
                        <a href="<?php echo site_url('/inventory/items/print-label/'); ?>"><i class="fas fa-print"></i><span>Print Label</span></a>
                    </div>
                </div>

                <!-- Contact -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="contact">
                        <i class="fas fa-user-group"></i>
                        <span>Contact</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="contact-group">
                        <a href="<?php echo site_url('/inventory/customers/'); ?>"><i class="fas fa-users"></i><span>Customers</span></a>
                        <a href="<?php echo site_url('/inventory/customers/add/'); ?>"><i class="fas fa-user-plus"></i><span>Add Customer</span></a>
                        <a href="<?php echo site_url('/inventory/suppliers/'); ?>"><i class="fas fa-truck"></i><span>Suppliers</span></a>
                        <a href="<?php echo site_url('/inventory/suppliers/add/'); ?>"><i class="fas fa-truck-loading"></i><span>Add Supplier</span></a>
                    </div>
                </div>

                <!-- Sales -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="sales">
                        <i class="fas fa-cart-shopping"></i>
                        <span>Sales</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="sales-group">
                        <a href="<?php echo site_url('/inventory/sales/add-sale/'); ?>"><i class="fas fa-plus-circle"></i><span>Add Sale</span></a>
                        <a href="<?php echo site_url('/inventory/sales/pos-sale/'); ?>"><i class="fas fa-cash-register"></i><span>POS Sale</span></a>
                    </div>
                </div>

                <!-- Purchase -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="purchase">
                        <i class="fas fa-bag-shopping"></i>
                        <span>Purchase</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="purchase-group">
                        <a href="<?php echo site_url('/inventory/purchase/add-purchase/'); ?>"><i class="fas fa-plus-circle"></i><span>Add Purchase</span></a>
                    </div>
                </div>

                <!-- Stock -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="stock">
                        <i class="fas fa-boxes-stacked"></i>
                        <span>Stock</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="stock-group">
                        <a href="<?php echo site_url('/inventory/stock/adjustment-list/'); ?>"><i class="fas fa-list"></i><span>Adjustment List</span></a>
                        <a href="<?php echo site_url('/inventory/stock/add-adjustment/'); ?>"><i class="fas fa-plus-circle"></i><span>Add Adjustment</span></a>
                        <a href="<?php echo site_url('/inventory/stock/transfer-list/'); ?>"><i class="fas fa-exchange-alt"></i><span>Transfer List</span></a>
                        <a href="<?php echo site_url('/inventory/stock/add-transfer/'); ?>"><i class="fas fa-truck-moving"></i><span>Add Transfer</span></a>
                    </div>
                </div>

                <!-- Reports -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="reports">
                        <i class="fas fa-chart-pie"></i>
                        <span>Reports</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="reports-group">
                        <a href="<?php echo site_url('/inventory/reports/sales-report/'); ?>"><i class="fas fa-chart-line"></i><span>Sales Report</span></a>
                        <a href="<?php echo site_url('/inventory/reports/purchase-report/'); ?>"><i class="fas fa-chart-bar"></i><span>Purchase Report</span></a>
                    </div>
                </div>

                <!-- Users -->
                <div class="nav-group">
                    <div class="nav-group-header" data-group="users">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                        <i class="fas fa-chevron-down group-arrow"></i>
                    </div>
                    <div class="nav-group-items" id="users-group">
                        <a href="<?php echo site_url('/inventory/users/'); ?>"><i class="fas fa-users-cog"></i><span>View Users</span></a>
                        <a href="<?php echo site_url('/inventory/users/add/'); ?>"><i class="fas fa-user-plus"></i><span>Add User</span></a>
                        <a href="<?php echo site_url('/inventory/users/roles/'); ?>"><i class="fas fa-user-tag"></i><span>Roles</span></a>
                    </div>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo esc_html($current_user->display_name); ?></span>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="inventory-main-content" id="mainContent">
            <div class="orabooks-wrap">
                <h1 style="margin-bottom: 20px; color: #333;">
                    <i class="fas fa-chart-line"></i> Inventory Dashboard
                </h1>

                <!-- Statistics Cards -->
                <div class="orabooks-cards">
                    <div class="orabooks-card card-purple">
                        <i class="fas fa-box card-icon"></i>
                        <div class="card-value"><?php echo number_format($total_items); ?></div>
                        <div class="card-title">Total Items</div>
                    </div>
                    <div class="orabooks-card card-blue">
                        <i class="fas fa-users card-icon"></i>
                        <div class="card-value"><?php echo number_format($total_customers); ?></div>
                        <div class="card-title">Total Customers</div>
                    </div>
                    <div class="orabooks-card card-green">
                        <i class="fas fa-truck card-icon"></i>
                        <div class="card-value"><?php echo number_format($total_suppliers); ?></div>
                        <div class="card-title">Total Suppliers</div>
                    </div>
                    <div class="orabooks-card card-orange">
                        <i class="fas fa-warehouse card-icon"></i>
                        <div class="card-value"><?php echo number_format($total_warehouses); ?></div>
                        <div class="card-title">Total Warehouses</div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="orabooks-box" style="margin-top: 30px;">
                    <h2 style="margin-bottom: 20px; color: #333;">
                        <i class="fas fa-bolt"></i> Quick Actions
                    </h2>
                    <div class="quick-actions-grid">
                        <a href="<?php echo site_url('/inventory/items/add-item/'); ?>" class="quick-action-btn">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add New Item</span>
                        </a>
                        <a href="<?php echo site_url('/inventory/sales/add-sale/'); ?>" class="quick-action-btn">
                            <i class="fas fa-cart-plus"></i>
                            <span>Create Sale</span>
                        </a>
                        <a href="<?php echo site_url('/inventory/purchase/add-purchase/'); ?>" class="quick-action-btn">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Add Purchase</span>
                        </a>
                        <a href="<?php echo site_url('/inventory/stock/add-adjustment/'); ?>" class="quick-action-btn">
                            <i class="fas fa-sliders-h"></i>
                            <span>Stock Adjustment</span>
                        </a>
                    </div>
                </div>

                <!-- Welcome Section -->
                <div class="orabooks-box" style="margin-top: 30px;">
                    <h2 style="margin-bottom: 15px; color: #333;">
                        <i class="fas fa-info-circle"></i> Welcome to Inventory Management
                    </h2>
                    <p style="color: #666; line-height: 1.6;">
                        Use the sidebar menu to navigate through different sections of the inventory system. 
                        You can manage items, track stock, process sales and purchases, and generate comprehensive reports.
                    </p>
                </div>
            </div>
        </div>

        <style>
            /* Sidebar Styles */
            .inventory-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: 280px;
                height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                overflow-y: auto;
                z-index: 1000;
                transition: all 0.3s ease;
            }

            .inventory-sidebar.collapsed {
                width: 70px;
            }

            .sidebar-header {
                padding: 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.2);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .sidebar-logo {
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 20px;
                font-weight: 700;
            }

            .sidebar-logo i {
                font-size: 24px;
            }

            .sidebar-toggle {
                background: none;
                border: none;
                color: white;
                font-size: 18px;
                cursor: pointer;
                padding: 5px;
            }

            .sidebar-nav {
                padding: 20px 0;
            }

            .nav-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 20px;
                color: white;
                text-decoration: none;
                transition: all 0.3s;
            }

            .nav-item:hover,
            .nav-item.active {
                background: rgba(255, 255, 255, 0.1);
                border-left: 3px solid white;
            }

            .nav-item i {
                width: 20px;
                text-align: center;
            }

            .nav-group {
                margin-bottom: 5px;
            }

            .nav-group-header {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 20px;
                cursor: pointer;
                transition: all 0.3s;
            }

            .nav-group-header:hover {
                background: rgba(255, 255, 255, 0.1);
            }

            .nav-group-header i:first-child {
                width: 20px;
                text-align: center;
            }

            .group-arrow {
                margin-left: auto;
                font-size: 12px;
                transition: transform 0.3s;
            }

            .nav-group-header.active .group-arrow {
                transform: rotate(180deg);
            }

            .nav-group-items {
                max-height: 0;
                overflow: hidden;
                background: rgba(0, 0, 0, 0.2);
                transition: max-height 0.3s ease;
            }

            .nav-group-items.show {
                max-height: 500px;
            }

            .nav-group-items a {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 20px 10px 40px;
                color: rgba(255, 255, 255, 0.9);
                text-decoration: none;
                font-size: 14px;
                transition: all 0.3s;
            }

            .nav-group-items a:hover {
                background: rgba(255, 255, 255, 0.1);
                padding-left: 45px;
            }

            .nav-group-items a i {
                width: 16px;
                text-align: center;
                font-size: 14px;
            }

            .sidebar-footer {
                position: absolute;
                bottom: 0;
                width: 100%;
                padding: 20px;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
            }

            .user-info {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .user-info i {
                font-size: 24px;
            }

            /* Main Content */
            .inventory-main-content {
                margin-left: 280px;
                padding: 30px;
                min-height: 100vh;
                background: #f5f7fa;
                transition: margin-left 0.3s ease;
            }

            .inventory-sidebar.collapsed ~ .inventory-main-content {
                margin-left: 70px;
            }

            /* Cards */
            .orabooks-cards {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
            }

            .orabooks-card {
                background: white;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                text-align: center;
                transition: transform 0.3s;
            }

            .orabooks-card:hover {
                transform: translateY(-5px);
            }

            .card-icon {
                font-size: 48px;
                margin-bottom: 15px;
            }

            .card-value {
                font-size: 36px;
                font-weight: 700;
                margin-bottom: 10px;
            }

            .card-title {
                font-size: 16px;
                color: #666;
            }

            .card-purple { border-left: 4px solid #667eea; }
            .card-purple .card-icon { color: #667eea; }
            .card-purple .card-value { color: #667eea; }

            .card-blue { border-left: 4px solid #4299e1; }
            .card-blue .card-icon { color: #4299e1; }
            .card-blue .card-value { color: #4299e1; }

            .card-green { border-left: 4px solid #48bb78; }
            .card-green .card-icon { color: #48bb78; }
            .card-green .card-value { color: #48bb78; }

            .card-orange { border-left: 4px solid #ed8936; }
            .card-orange .card-icon { color: #ed8936; }
            .card-orange .card-value { color: #ed8936; }

            /* Quick Actions */
            .quick-actions-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 15px;
            }

            .quick-action-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 15px 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: 500;
                transition: all 0.3s;
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            }

            .quick-action-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
            }

            /* Responsive */
            @media (max-width: 768px) {
                .inventory-sidebar {
                    width: 70px;
                }

                .sidebar-title,
                .nav-item span,
                .nav-group-header span,
                .nav-group-items span,
                .user-info span {
                    display: none;
                }

                .inventory-main-content {
                    margin-left: 70px;
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Sidebar Toggle
                const sidebar = document.getElementById('inventorySidebar');
                const toggleBtn = document.getElementById('sidebarToggle');
                
                if (toggleBtn) {
                    toggleBtn.addEventListener('click', function() {
                        sidebar.classList.toggle('collapsed');
                    });
                }

                // Nav Group Toggle
                const groupHeaders = document.querySelectorAll('.nav-group-header');
                groupHeaders.forEach(header => {
                    header.addEventListener('click', function() {
                        const groupItems = this.nextElementSibling;
                        const isActive = this.classList.contains('active');
                        
                        // Close all groups
                        document.querySelectorAll('.nav-group-header').forEach(h => {
                            h.classList.remove('active');
                            h.nextElementSibling.classList.remove('show');
                        });
                        
                        // Open clicked group if it wasn't active
                        if (!isActive) {
                            this.classList.add('active');
                            groupItems.classList.add('show');
                        }
                    });
                });

                // Auto-open active group
                const currentPath = window.location.pathname;
                document.querySelectorAll('.nav-group-items a').forEach(link => {
                    if (link.getAttribute('href').includes(currentPath)) {
                        const groupItems = link.closest('.nav-group-items');
                        if (groupItems) {
                            groupItems.classList.add('show');
                            groupItems.previousElementSibling.classList.add('active');
                        }
                    }
                });
            });
        </script>
        <?php
        return ob_get_clean();
    }
}
