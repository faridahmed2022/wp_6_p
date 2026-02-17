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
        
        <!-- Sidebar -->
        <div id="inv-sidebar" class="inv-sidebar">
            <div class="inv-sidebar-header">
                <div class="inv-sidebar-logo">
                    <i class="fas fa-warehouse"></i>
                    <span class="inv-menu-text">OraBook.s Inventory</span>
                </div>
            </div>
            
            <nav class="inv-sidebar-nav">
                <ul>
                    <li>
                        <a href="<?php echo site_url('/inventory/'); ?>" class="inv-menu-item active">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="inv-menu-text">Dashboard</span>
                        </a>
                    </li>
                    
                    <!-- Settings -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="settings-menu">
                            <i class="fas fa-cog"></i>
                            <span class="inv-menu-text">Settings</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="settings-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/store-profile/'); ?>">Store Profile</a></li>
                            <li><a href="<?php echo site_url('/inventory/warehouse/'); ?>">Warehouse</a></li>
                            <li><a href="<?php echo site_url('/inventory/db-backup/'); ?>">DB Backup</a></li>
                        </ul>
                    </li>
                    
                    <!-- Items -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="items-menu">
                            <i class="fas fa-box"></i>
                            <span class="inv-menu-text">Items</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="items-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/items/'); ?>">View Items</a></li>
                            <li><a href="<?php echo site_url('/inventory/items/add-item/'); ?>">Add Item</a></li>
                            <li><a href="<?php echo site_url('/inventory/items/add-service/'); ?>">Add Service</a></li>
                            <li><a href="<?php echo site_url('/inventory/items/categories/'); ?>">Categories</a></li>
                            <li><a href="<?php echo site_url('/inventory/items/brands/'); ?>">Brands</a></li>
                            <li><a href="<?php echo site_url('/inventory/items/units/'); ?>">Units</a></li>
                            <li><a href="<?php echo site_url('/inventory/items/variants/'); ?>">Variants</a></li>
                            <li><a href="<?php echo site_url('/inventory/items/print-label/'); ?>">Print Label</a></li>
                        </ul>
                    </li>
                    
                    <!-- Contact -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="contact-menu">
                            <i class="fas fa-user-group"></i>
                            <span class="inv-menu-text">Contact</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="contact-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/customers/'); ?>">Customers</a></li>
                            <li><a href="<?php echo site_url('/inventory/customers/add/'); ?>">Add Customer</a></li>
                            <li><a href="<?php echo site_url('/inventory/suppliers/'); ?>">Suppliers</a></li>
                            <li><a href="<?php echo site_url('/inventory/suppliers/add/'); ?>">Add Supplier</a></li>
                        </ul>
                    </li>
                    
                    <!-- Sales -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="sales-menu">
                            <i class="fas fa-cart-shopping"></i>
                            <span class="inv-menu-text">Sales</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="sales-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/sales/add-sale/'); ?>">Add Sale</a></li>
                            <li><a href="<?php echo site_url('/inventory/sales/pos-sale/'); ?>">POS Sale</a></li>
                        </ul>
                    </li>
                    
                    <!-- Purchase -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="purchase-menu">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="inv-menu-text">Purchase</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="purchase-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/purchase/add-purchase/'); ?>">Add Purchase</a></li>
                        </ul>
                    </li>
                    
                    <!-- Stock -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="stock-menu">
                            <i class="fas fa-boxes-stacked"></i>
                            <span class="inv-menu-text">Stock</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="stock-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/stock/adjustment-list/'); ?>">Adjustment List</a></li>
                            <li><a href="<?php echo site_url('/inventory/stock/add-adjustment/'); ?>">Add Adjustment</a></li>
                            <li><a href="<?php echo site_url('/inventory/stock/transfer-list/'); ?>">Transfer List</a></li>
                            <li><a href="<?php echo site_url('/inventory/stock/add-transfer/'); ?>">Add Transfer</a></li>
                        </ul>
                    </li>
                    
                    <!-- Reports -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="reports-menu">
                            <i class="fas fa-chart-pie"></i>
                            <span class="inv-menu-text">Reports</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="reports-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/reports/sales-report/'); ?>">Sales Report</a></li>
                            <li><a href="<?php echo site_url('/inventory/reports/purchase-report/'); ?>">Purchase Report</a></li>
                        </ul>
                    </li>
                    
                    <!-- Users -->
                    <li>
                        <a href="#" class="inv-menu-item inv-has-submenu" data-target="users-menu">
                            <i class="fas fa-users"></i>
                            <span class="inv-menu-text">Users</span>
                            <i class="fas fa-chevron-down inv-menu-arrow"></i>
                        </a>
                        <ul id="users-menu" class="inv-submenu">
                            <li><a href="<?php echo site_url('/inventory/users/'); ?>">View Users</a></li>
                            <li><a href="<?php echo site_url('/inventory/users/add/'); ?>">Add User</a></li>
                            <li><a href="<?php echo site_url('/inventory/users/roles/'); ?>">Roles</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div id="inv-main-content" class="inv-main-content">
            <!-- Top Navigation -->
            <nav class="inv-top-nav">
                <div class="inv-top-nav-left">
                    <button id="inv-sidebar-toggle" class="inv-sidebar-toggle-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>Inventory Dashboard</h1>
                </div>
                
                <div class="inv-top-nav-right">
                    <div class="inv-search-box">
                        <input type="text" placeholder="Search...">
                        <i class="fas fa-search"></i>
                    </div>
                    
                    <button class="inv-notification-btn">
                        <i class="fas fa-bell"></i>
                        <span class="inv-badge">3</span>
                    </button>
                    
                    <div class="inv-user-info">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($current_user->display_name); ?>&background=667eea&color=fff" alt="User">
                        <span><?php echo esc_html($current_user->display_name); ?></span>
                    </div>
                </div>
            </nav>
            
            <!-- Dashboard Content -->
            <div class="inv-dashboard-content">
                <!-- Stats Cards -->
                <div class="inv-stats-grid">
                    <div class="inv-stat-card inv-gradient-pink">
                        <div class="inv-stat-content">
                            <div class="inv-stat-text">
                                <p class="inv-stat-label">Total Items</p>
                                <p class="inv-stat-value"><?php echo number_format($total_items); ?></p>
                                <p class="inv-stat-change"><i class="fas fa-arrow-up"></i> Active items</p>
                            </div>
                            <i class="fas fa-box inv-stat-icon"></i>
                        </div>
                    </div>
                    
                    <div class="inv-stat-card inv-gradient-blue">
                        <div class="inv-stat-content">
                            <div class="inv-stat-text">
                                <p class="inv-stat-label">Total Customers</p>
                                <p class="inv-stat-value"><?php echo number_format($total_customers); ?></p>
                                <p class="inv-stat-change"><i class="fas fa-arrow-up"></i> Active customers</p>
                            </div>
                            <i class="fas fa-users inv-stat-icon"></i>
                        </div>
                    </div>
                    
                    <div class="inv-stat-card inv-gradient-purple">
                        <div class="inv-stat-content">
                            <div class="inv-stat-text">
                                <p class="inv-stat-label">Total Suppliers</p>
                                <p class="inv-stat-value"><?php echo number_format($total_suppliers); ?></p>
                                <p class="inv-stat-change"><i class="fas fa-arrow-up"></i> Active suppliers</p>
                            </div>
                            <i class="fas fa-truck inv-stat-icon"></i>
                        </div>
                    </div>
                    
                    <div class="inv-stat-card inv-gradient-orange">
                        <div class="inv-stat-content">
                            <div class="inv-stat-text">
                                <p class="inv-stat-label">Total Warehouses</p>
                                <p class="inv-stat-value"><?php echo number_format($total_warehouses); ?></p>
                                <p class="inv-stat-change"><i class="fas fa-arrow-up"></i> Active warehouses</p>
                            </div>
                            <i class="fas fa-warehouse inv-stat-icon"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="inv-quick-actions">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                    <div class="inv-action-grid">
                        <a href="<?php echo site_url('/inventory/items/add-item/'); ?>" class="inv-action-btn">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add New Item</span>
                        </a>
                        <a href="<?php echo site_url('/inventory/sales/add-sale/'); ?>" class="inv-action-btn">
                            <i class="fas fa-cart-plus"></i>
                            <span>Create Sale</span>
                        </a>
                        <a href="<?php echo site_url('/inventory/purchase/add-purchase/'); ?>" class="inv-action-btn">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Add Purchase</span>
                        </a>
                        <a href="<?php echo site_url('/inventory/stock/add-adjustment/'); ?>" class="inv-action-btn">
                            <i class="fas fa-sliders-h"></i>
                            <span>Stock Adjustment</span>
                        </a>
                    </div>
                </div>
                
                <!-- Welcome Section -->
                <div class="inv-welcome-section">
                    <h2><i class="fas fa-info-circle"></i> Welcome to Inventory Management</h2>
                    <p>Use the sidebar menu to navigate through different sections of the inventory system. You can manage items, track stock, process sales and purchases, and generate comprehensive reports.</p>
                </div>
            </div>
        </div>

        <style>
            :root {
                --inv-sidebar-width: 280px;
                --inv-sidebar-collapsed-width: 80px;
            }
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            /* Sidebar */
            .inv-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                width: var(--inv-sidebar-width);
                height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                transition: all 0.3s ease;
                z-index: 1000;
                overflow-y: auto;
                overflow-x: hidden;
            }
            
            .inv-sidebar.collapsed {
                width: var(--inv-sidebar-collapsed-width);
            }
            
            .inv-sidebar.collapsed .inv-menu-text {
                display: none;
            }
            
            .inv-sidebar.collapsed .inv-menu-arrow {
                display: none;
            }
            
            .inv-sidebar.collapsed .inv-submenu {
                display: none !important;
            }
            
            .inv-sidebar-header {
                padding: 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            }
            
            .inv-sidebar-logo {
                display: flex;
                align-items: center;
                color: white;
                font-size: 20px;
                font-weight: 700;
            }
            
            .inv-sidebar-logo i {
                font-size: 24px;
                margin-right: 12px;
            }
            
            .inv-sidebar-nav {
                margin-top: 24px;
            }
            
            .inv-sidebar-nav ul {
                list-style: none;
                padding: 0;
            }
            
            .inv-sidebar-nav > ul > li {
                margin-bottom: 8px;
            }
            
            .inv-menu-item {
                display: flex;
                align-items: center;
                padding: 12px 20px;
                color: white;
                text-decoration: none;
                transition: all 0.2s ease;
                cursor: pointer;
            }
            
            .inv-menu-item:hover,
            .inv-menu-item.active {
                background-color: rgba(255, 255, 255, 0.1);
                transform: translateX(5px);
            }
            
            .inv-menu-item i:first-child {
                width: 24px;
                margin-right: 12px;
                text-align: center;
            }
            
            .inv-menu-arrow {
                margin-left: auto;
                font-size: 12px;
                transition: transform 0.3s;
            }
            
            .inv-has-submenu.active .inv-menu-arrow {
                transform: rotate(180deg);
            }
            
            .inv-submenu {
                list-style: none;
                padding: 0;
                margin: 0 0 0 40px;
                background-color: rgba(0, 0, 0, 0.1);
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }
            
            .inv-submenu.show {
                max-height: 500px;
            }
            
            .inv-submenu li {
                margin: 0;
            }
            
            .inv-submenu a {
                display: block;
                padding: 10px 20px;
                color: rgba(255, 255, 255, 0.9);
                text-decoration: none;
                font-size: 14px;
                transition: all 0.2s;
            }
            
            .inv-submenu a:hover {
                background-color: rgba(255, 255, 255, 0.1);
                padding-left: 25px;
            }
            
            /* Main Content */
            .inv-main-content {
                margin-left: var(--inv-sidebar-width);
                min-height: 100vh;
                background: #f3f6f9;
                transition: margin-left 0.3s ease;
            }
            
            .inv-main-content.expanded {
                margin-left: var(--inv-sidebar-collapsed-width);
            }
            
            /* Top Navigation */
            .inv-top-nav {
                background: white;
                padding: 16px 24px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .inv-top-nav-left {
                display: flex;
                align-items: center;
                gap: 16px;
            }
            
            .inv-sidebar-toggle-btn {
                background: none;
                border: none;
                font-size: 20px;
                color: #666;
                cursor: pointer;
                padding: 8px;
                transition: color 0.2s;
            }
            
            .inv-sidebar-toggle-btn:hover {
                color: #333;
            }
            
            .inv-top-nav h1 {
                font-size: 24px;
                font-weight: 600;
                color: #333;
                margin: 0;
            }
            
            .inv-top-nav-right {
                display: flex;
                align-items: center;
                gap: 16px;
            }
            
            .inv-search-box {
                position: relative;
            }
            
            .inv-search-box input {
                padding: 8px 40px 8px 16px;
                border: 1px solid #ddd;
                border-radius: 8px;
                outline: none;
                width: 250px;
                transition: border-color 0.2s;
            }
            
            .inv-search-box input:focus {
                border-color: #667eea;
            }
            
            .inv-search-box i {
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: #999;
            }
            
            .inv-notification-btn {
                position: relative;
                background: none;
                border: none;
                font-size: 20px;
                color: #666;
                cursor: pointer;
                padding: 8px;
            }
            
            .inv-badge {
                position: absolute;
                top: 0;
                right: 0;
                background: #ff4444;
                color: white;
                font-size: 10px;
                padding: 2px 6px;
                border-radius: 10px;
            }
            
            .inv-user-info {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .inv-user-info img {
                width: 40px;
                height: 40px;
                border-radius: 50%;
            }
            
            .inv-user-info span {
                color: #333;
                font-weight: 500;
            }
            
            /* Dashboard Content */
            .inv-dashboard-content {
                padding: 24px;
            }
            
            /* Stats Grid */
            .inv-stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 24px;
                margin-bottom: 32px;
            }
            
            .inv-stat-card {
                padding: 24px;
                border-radius: 12px;
                color: white;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease;
            }
            
            .inv-stat-card:hover {
                transform: translateY(-5px);
            }
            
            .inv-gradient-pink {
                background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            }
            
            .inv-gradient-blue {
                background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
            }
            
            .inv-gradient-purple {
                background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            }
            
            .inv-gradient-orange {
                background: linear-gradient(135deg, #fddb92 0%, #d1fdff 100%);
            }
            
            .inv-stat-content {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .inv-stat-label {
                font-size: 14px;
                opacity: 0.9;
                margin-bottom: 8px;
            }
            
            .inv-stat-value {
                font-size: 36px;
                font-weight: 700;
                margin-bottom: 8px;
            }
            
            .inv-stat-change {
                font-size: 13px;
                opacity: 0.9;
            }
            
            .inv-stat-icon {
                font-size: 48px;
                opacity: 0.3;
            }
            
            /* Quick Actions */
            .inv-quick-actions {
                background: white;
                padding: 24px;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                margin-bottom: 24px;
            }
            
            .inv-quick-actions h2 {
                font-size: 20px;
                color: #333;
                margin-bottom: 16px;
            }
            
            .inv-action-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 16px;
            }
            
            .inv-action-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 16px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-weight: 500;
                transition: all 0.3s;
                box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            }
            
            .inv-action-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
            }
            
            /* Welcome Section */
            .inv-welcome-section {
                background: white;
                padding: 24px;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }
            
            .inv-welcome-section h2 {
                font-size: 20px;
                color: #333;
                margin-bottom: 12px;
            }
            
            .inv-welcome-section p {
                color: #666;
                line-height: 1.6;
            }
            
            /* Responsive */
            @media (max-width: 768px) {
                .inv-sidebar {
                    width: var(--inv-sidebar-collapsed-width);
                }
                
                .inv-sidebar .inv-menu-text,
                .inv-sidebar .inv-menu-arrow {
                    display: none;
                }
                
                .inv-sidebar .inv-submenu {
                    display: none !important;
                }
                
                .inv-main-content {
                    margin-left: var(--inv-sidebar-collapsed-width);
                }
                
                .inv-top-nav h1 {
                    font-size: 18px;
                }
                
                .inv-search-box {
                    display: none;
                }
                
                .inv-user-info span {
                    display: none;
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Sidebar Toggle
                const sidebar = document.getElementById('inv-sidebar');
                const mainContent = document.getElementById('inv-main-content');
                const toggleBtn = document.getElementById('inv-sidebar-toggle');
                
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                });
                
                // Submenu Toggle
                const menuItems = document.querySelectorAll('.inv-has-submenu');
                menuItems.forEach(item => {
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        const targetId = this.getAttribute('data-target');
                        const submenu = document.getElementById(targetId);
                        
                        // Close other submenus
                        document.querySelectorAll('.inv-submenu').forEach(sub => {
                            if (sub.id !== targetId) {
                                sub.classList.remove('show');
                                sub.previousElementSibling.classList.remove('active');
                            }
                        });
                        
                        // Toggle current submenu
                        submenu.classList.toggle('show');
                        this.classList.toggle('active');
                    });
                });
                
                // Auto-open active group
                const currentPath = window.location.pathname;
                document.querySelectorAll('.inv-submenu a').forEach(link => {
                    if (link.getAttribute('href').includes(currentPath)) {
                        const submenu = link.closest('.inv-submenu');
                        if (submenu) {
                            submenu.classList.add('show');
                            submenu.previousElementSibling.classList.add('active');
                        }
                    }
                });
            });
        </script>
        <?php
        return ob_get_clean();
//     }
// }
     ?>       <!-- Left Sidebar Menu -->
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
                        <div class="orabooks-card card-red">
                            <i class="fas fa-warehouse card-icon"></i>
                            <div class="card-value"><?php echo number_format($total_warehouses); ?></div>
                            <div class="card-title">Total Warehouses</div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="orabooks-box" style="margin-top: 20px;">
                        <h2 style="margin: 0 0 15px 0; font-size: 18px; color: #333;">
                            <i class="fas fa-bolt"></i> Quick Actions
                        </h2>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                            <a href="<?php echo site_url('/inventory/items/add-item/'); ?>" class="quick-action-btn">
                                <i class="fas fa-plus-circle"></i> Add New Item
                            </a>
                            <a href="<?php echo site_url('/inventory/sales/add-sale/'); ?>" class="quick-action-btn">
                                <i class="fas fa-cart-plus"></i> Create Sale
                            </a>
                            <a href="<?php echo site_url('/inventory/purchase/add-purchase/'); ?>" class="quick-action-btn">
                                <i class="fas fa-shopping-cart"></i> Add Purchase
                            </a>
                            <a href="<?php echo site_url('/inventory/stock/add-adjustment/'); ?>" class="quick-action-btn">
                                <i class="fas fa-sliders-h"></i> Stock Adjustment
                            </a>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="orabooks-box" style="margin-top: 20px;">
                        <h2 style="margin: 0 0 15px 0; font-size: 18px; color: #333;">
                            <i class="fas fa-clock"></i> Welcome to Inventory Management
                        </h2>
                        <p style="color: #666; margin: 0;">
                            Use the sidebar menu to navigate through different sections of the inventory system. 
                            You can manage items, track stock, process sales and purchases, and generate reports.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .inventory-frontend-wrapper {
                display: flex !important;
                min-height: 100vh !important;
                background: #f3f6f9 !important;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            }

            /* Sidebar Styles */
            .inventory-sidebar {
                width: 260px !important;
                background: #2c3e50 !important;
                color: #ecf0f1 !important;
                position: fixed !important;
                height: 100vh !important;
                overflow-y: auto !important;
                transition: all 0.3s ease;
                z-index: 1000;
                box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            }

            .inventory-sidebar.collapsed {
                width: 70px !important;
            }

            .sidebar-header {
                padding: 20px !important;
                background: #34495e !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                border-bottom: 1px solid rgba(255,255,255,0.1) !important;
            }

            .sidebar-logo {
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                font-size: 20px !important;
                font-weight: 700 !important;
            }

            .sidebar-logo i {
                font-size: 24px !important;
                color: #3498db !important;
            }

            .sidebar-toggle {
                background: rgba(52, 152, 219, 0.2) !important;
                border: 1px solid rgba(52, 152, 219, 0.3) !important;
                color: #ecf0f1 !important;
                cursor: pointer !important;
                font-size: 18px !important;
                padding: 8px 12px !important;
                border-radius: 4px !important;
                transition: all 0.3s !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
            }

            .sidebar-toggle:hover {
                background: rgba(52, 152, 219, 0.4) !important;
                border-color: #3498db !important;
                color: #3498db !important;
                transform: scale(1.05) !important;
            }

            .sidebar-nav {
                padding: 15px 0 !important;
            }

            .nav-item {
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                padding: 12px 20px !important;
                color: #ecf0f1 !important;
                text-decoration: none !important;
                transition: all 0.3s !important;
                border-left: 3px solid transparent !important;
            }

            .nav-item:hover, .nav-item.active {
                background: rgba(52, 152, 219, 0.1) !important;
                border-left-color: #3498db !important;
                color: #3498db !important;
            }

            .nav-item i {
                width: 20px !important;
                text-align: center !important;
                font-size: 16px !important;
            }

            .nav-group {
                margin: 5px 0 !important;
            }

            .nav-group-header {
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                padding: 12px 20px !important;
                cursor: pointer !important;
                transition: all 0.3s !important;
                border-left: 3px solid transparent !important;
            }

            .nav-group-header:hover {
                background: rgba(52, 152, 219, 0.1) !important;
                color: #3498db !important;
            }

            .nav-group-header i:first-child {
                width: 20px !important;
                text-align: center !important;
                font-size: 16px !important;
            }

            .group-arrow {
                margin-left: auto !important;
                font-size: 12px !important;
                transition: transform 0.3s !important;
            }

            .nav-group-header.active .group-arrow {
                transform: rotate(180deg) !important;
            }

            .nav-group-items {
                max-height: 0 !important;
                overflow: hidden !important;
                transition: max-height 0.3s ease !important;
                background: rgba(0,0,0,0.1) !important;
            }

            .nav-group-items.show {
                max-height: 500px !important;
            }

            .nav-group-items a {
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                padding: 10px 20px 10px 45px !important;
                color: #bdc3c7 !important;
                text-decoration: none !important;
                font-size: 14px !important;
                transition: all 0.3s !important;
                border-left: 3px solid transparent !important;
            }

            .nav-group-items a:hover {
                background: rgba(52, 152, 219, 0.1) !important;
                color: #3498db !important;
                border-left-color: #3498db !important;
                padding-left: 50px !important;
            }

            .nav-group-items a i {
                width: 16px !important;
                text-align: center !important;
                font-size: 14px !important;
            }

            .sidebar-footer {
                position: absolute !important;
                bottom: 0 !important;
                width: 100% !important;
                padding: 15px 20px !important;
                background: #34495e !important;
                border-top: 1px solid rgba(255,255,255,0.1) !important;
            }

            .user-info {
                display: flex !important;
                align-items: center !important;
                gap: 10px !important;
                font-size: 14px !important;
            }

            .user-info i {
                font-size: 24px !important;
                color: #3498db !important;
            }

            /* Main Content */
            .inventory-main-content {
                margin-left: 260px !important;
                flex: 1 !important;
                transition: margin-left 0.3s ease !important;
                padding: 0 !important;
            }

            .inventory-sidebar.collapsed + .inventory-main-content {
                margin-left: 70px !important;
            }

            /* Collapsed Sidebar */
            .inventory-sidebar.collapsed .sidebar-title,
            .inventory-sidebar.collapsed .nav-item span,
            .inventory-sidebar.collapsed .nav-group-header span,
            .inventory-sidebar.collapsed .nav-group-items a span,
            .inventory-sidebar.collapsed .user-info span,
            .inventory-sidebar.collapsed .group-arrow {
                display: flex !important;
            }

            .inventory-sidebar.collapsed .nav-item,
            .inventory-sidebar.collapsed .nav-group-header {
                justify-content: center !important;
                padding: 12px 10px !important;
            }

            .inventory-sidebar.collapsed .nav-group-items a {
                justify-content: center !important;
                padding: 10px !important;
            }

            .inventory-sidebar.collapsed .sidebar-logo {
                justify-content: center !important;
            }

            .inventory-sidebar.collapsed .user-info {
                justify-content: center !important;
            }

            /* Quick Action Buttons */
            .quick-action-btn {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 8px !important;
                padding: 12px 16px !important;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                color: white !important;
                text-decoration: none !important;
                border-radius: 6px !important;
                font-weight: 500 !important;
                transition: all 0.3s !important;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
            }

            .quick-action-btn:hover {
                transform: translateY(-2px) !important;
                box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
                color: white !important;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .inventory-sidebar {
                    width: 70px !important;
                }

                .inventory-main-content {
                    margin-left: 70px !important;
                }

                .sidebar-title,
                .nav-item span,
                .nav-group-header span,
                .nav-group-items a span,
                .user-info span,
                .group-arrow {
                    display: flex !important;
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Sidebar toggle
                const sidebar = document.getElementById('inventorySidebar');
                const toggleBtn = document.getElementById('sidebarToggle');
                
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                });

                // Group toggle
                const groupHeaders = document.querySelectorAll('.nav-group-header');
                groupHeaders.forEach(header => {
                    header.addEventListener('click', function() {
                        const groupId = this.getAttribute('data-group') + '-group';
                        const groupItems = document.getElementById(groupId);
                        
                        // Close other groups
                        document.querySelectorAll('.nav-group-items').forEach(item => {
                            if (item.id !== groupId) {
                                item.classList.remove('show');
                                item.previousElementSibling.classList.remove('active');
                            }
                        });

                        // Toggle current group
                        groupItems.classList.toggle('show');
                        this.classList.toggle('active');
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
