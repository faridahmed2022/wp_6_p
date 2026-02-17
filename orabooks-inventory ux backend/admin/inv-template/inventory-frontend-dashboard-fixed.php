<?php
if (!defined('ABSPATH')) exit;

// This is a template file - it gets included by OraBooks_Inventory_Frontend_Dashboard::render()
// Variables available: $wpdb, $current_user
// Updated: Fixed Dashboard Template (Inventory Slug)

global $wpdb;
$current_user = wp_get_current_user();

// Define Base URL for Portal Pages
// IMPORTANT: Ensure this matches the parent page slug in create-inv-portal-pages.php
$base_url = site_url('/inventory/');

// Enqueue FontAwesome for frontend
wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', [], null);

// Get statistics
$total_items = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_items WHERE status = 1");
$total_customers = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_customers WHERE status = 1");
$total_suppliers = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_suppliers WHERE status = 1");
$total_warehouses = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}orabooks_db_warehouses WHERE status = 1");
?>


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
                <a href="<?php echo $base_url; ?>" class="nav-item active spa-link">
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
                        <!-- Settings pages like Warehouse are direct children of Portal based on creator script -->
                        <a href="<?php echo $base_url . 'store-profile/'; ?>" class="spa-link"><i class="fas fa-store"></i><span>Store Profile</span></a>
                        <a href="<?php echo $base_url . 'warehouse/'; ?>" class="spa-link"><i class="fas fa-warehouse"></i><span>Warehouse</span></a>
                        <a href="<?php echo $base_url . 'db-backup/'; ?>" class="spa-link"><i class="fas fa-database"></i><span>DB Backup</span></a>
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
                        <!-- Item pages are nested under 'items' parent -->
                        <a href="<?php echo $base_url . 'items/'; ?>" class="spa-link"><i class="fas fa-boxes-stacked"></i><span>View Items</span></a>
                        <a href="<?php echo $base_url . 'items/item-add/'; ?>" class="spa-link"><i class="fas fa-plus-circle"></i><span>Add Item</span></a>
                        <a href="<?php echo $base_url . 'items/service-add/'; ?>" class="spa-link"><i class="fas fa-concierge-bell"></i><span>Add Service</span></a>
                        <a href="<?php echo $base_url . 'items/categories/'; ?>" class="spa-link"><i class="fas fa-tags"></i><span>Categories</span></a>
                        <a href="<?php echo $base_url . 'items/brands/'; ?>" class="spa-link"><i class="fas fa-trademark"></i><span>Brands</span></a>
                        <a href="<?php echo $base_url . 'items/units/'; ?>" class="spa-link"><i class="fas fa-ruler-combined"></i><span>Units</span></a>
                        <a href="<?php echo $base_url . 'items/variants/'; ?>" class="spa-link"><i class="fas fa-layer-group"></i><span>Variants</span></a>
                        <a href="<?php echo $base_url . 'items/print-label/'; ?>" class="spa-link"><i class="fas fa-print"></i><span>Print Label</span></a>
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
                        <!-- Customers/Suppliers are parents -->
                        <a href="<?php echo $base_url . 'customers/'; ?>" class="spa-link"><i class="fas fa-users"></i><span>Customers</span></a>
                        <a href="<?php echo $base_url . 'customers/customer-add/'; ?>" class="spa-link"><i class="fas fa-user-plus"></i><span>Add Customer</span></a>
                        <a href="<?php echo $base_url . 'suppliers/'; ?>" class="spa-link"><i class="fas fa-truck"></i><span>Suppliers</span></a>
                        <a href="<?php echo $base_url . 'suppliers/supplier-add/'; ?>" class="spa-link"><i class="fas fa-truck-loading"></i><span>Add Supplier</span></a>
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
                        <a href="<?php echo $base_url . 'sales/sale-add/'; ?>" class="spa-link"><i class="fas fa-plus-circle"></i><span>Add Sale</span></a>
                        <a href="<?php echo $base_url . 'sales/pos-sale/'; ?>" class="spa-link"><i class="fas fa-cash-register"></i><span>POS Sale</span></a>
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
                        <a href="<?php echo $base_url . 'purchase/purchase-add/'; ?>" class="spa-link"><i class="fas fa-plus-circle"></i><span>Add Purchase</span></a>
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
                        <!-- Assuming Stock structure similar to others if pages exist -->
                        <a href="<?php echo $base_url . 'stock/adjustment-list/'; ?>" class="spa-link"><i class="fas fa-list"></i><span>Adjustment List</span></a>
                        <a href="<?php echo $base_url . 'stock/adjustment-add/'; ?>" class="spa-link"><i class="fas fa-plus-circle"></i><span>Add Adjustment</span></a>
                        <a href="<?php echo $base_url . 'stock/transfer-list/'; ?>" class="spa-link"><i class="fas fa-exchange-alt"></i><span>Transfer List</span></a>
                        <a href="<?php echo $base_url . 'stock/transfer-add/'; ?>" class="spa-link"><i class="fas fa-truck-moving"></i><span>Add Transfer</span></a>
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
                        <a href="<?php echo $base_url . 'reports/sales-report/'; ?>" class="spa-link"><i class="fas fa-chart-line"></i><span>Sales Report</span></a>
                        <a href="<?php echo $base_url . 'reports/purchase-report/'; ?>" class="spa-link"><i class="fas fa-chart-bar"></i><span>Purchase Report</span></a>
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
                        <a href="<?php echo $base_url . 'users/'; ?>" class="spa-link"><i class="fas fa-users-cog"></i><span>View Users</span></a>
                        <a href="<?php echo $base_url . 'users/user-add/'; ?>" class="spa-link"><i class="fas fa-user-plus"></i><span>Add User</span></a>
                        <a href="<?php echo $base_url . 'users/roles/'; ?>" class="spa-link"><i class="fas fa-user-tag"></i><span>Roles</span></a>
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
                        <a href="<?php echo $base_url . 'items/item-add/'; ?>" class="quick-action-btn spa-link">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add New Item</span>
                        </a>
                        <a href="<?php echo $base_url . 'sales/sale-add/'; ?>" class="quick-action-btn spa-link">
                            <i class="fas fa-cart-plus"></i>
                            <span>Create Sale</span>
                        </a>
                        <a href="<?php echo $base_url . 'purchase/purchase-add/'; ?>" class="quick-action-btn spa-link">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Add Purchase</span>
                        </a>
                        <a href="<?php echo $base_url . 'stock/adjustment-add/'; ?>" class="quick-action-btn spa-link">
                            <i class="fas fa-sliders-h"></i>
                            <span>Stock Adjustment</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <style>
            /* Sidebar Styles */
            /* Sidebar Styles - Force Visibility */
            #inventorySidebar.inventory-sidebar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 280px !important;
                height: 100vh !important;
                background: #667eea !important; /* Fallback color */
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                color: white !important;
                overflow-y: auto !important;
                z-index: 2147483647 !important; /* Max Z-Index possible */
                transition: width 0.3s ease !important;
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                box-shadow: 2px 0 10px rgba(0,0,0,0.2) !important;
            }

            /* Admin Bar Support */
            body.admin-bar #inventorySidebar.inventory-sidebar {
                top: 32px !important;
                height: calc(100vh - 32px) !important;
            }

            @media screen and (max-width: 782px) {
                body.admin-bar .inventory-sidebar {
                    top: 46px;
                    height: calc(100vh - 46px);
                }
            }

            #inventorySidebar.inventory-sidebar.collapsed {
                width: 70px !important;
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
                /*margin-left: 280px;*/
                padding: 10px;
                min-height: 100vh;
                background: #f5f7fa;
                transition: margin-left 0.3s ease;
            }

            .inventory-main-content.expanded {
                /*margin-left: 70px;*/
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
                #inventorySidebar.inventory-sidebar {
                    width: 70px !important;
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
                // Move sidebar to body to prevent theme clipping
                const sidebar = document.getElementById('inventorySidebar');
                if (sidebar && sidebar.parentElement !== document.body) {
                    document.body.appendChild(sidebar);
                }

                // Sidebar Toggle
                const toggleBtn = document.getElementById('sidebarToggle');
                
                if (toggleBtn) {
                    toggleBtn.addEventListener('click', function() {
                        sidebar.classList.toggle('collapsed');
                        const mainContent = document.getElementById('mainContent');
                        if (mainContent) {
                            mainContent.classList.toggle('expanded');
                        }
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

                // SPA Content Loading for .spa-link
                document.querySelectorAll('.spa-link').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const url = this.getAttribute('href');
                        
                        // Skip if url is invalid or current page
                        if (!url || url === '#' || url === '<?php echo $base_url; ?>' && window.location.href === url) return;
                        
                        // Special handling for dashboard link: reload or reset
                        if (url === '<?php echo $base_url; ?>') {
                             window.location.href = url; // Actually reload for dashboard reset
                             return;
                        }

                        const mainContent = document.getElementById('mainContent');
                        mainContent.innerHTML = '<div style="display:flex; justify-content:center; align-items:center; height:300px;"><i class="fas fa-spinner fa-spin fa-3x" style="color:#667eea;"></i></div>';

                        fetch(url)
                            .then(response => {
                                if (!response.ok) throw new Error('Page not found');
                                return response.text();
                            })
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');
                                
                                // Try to find the best content container
                                // Priorities:
                                // 1. .orabooks-wrap inside .inventory-main-content (nested dashboard case)
                                // 2. .orabooks-wrap (typical plugin wrapper)
                                // 3. .entry-content (typical theme content)
                                // 4. #main, main, etc.
                                
                                let newContent = doc.querySelector('.inventory-main-content .orabooks-wrap') || 
                                                 doc.querySelector('.orabooks-wrap') || 
                                                 doc.querySelector('.entry-content') ||
                                                 doc.querySelector('#main') ||
                                                 doc.querySelector('main');
                                                 
                                if (newContent) {
                                    if (newContent.classList.contains('inventory-main-content')) {
                                         // It's the dashboard wrapper, take its inner content
                                         mainContent.innerHTML = newContent.innerHTML;
                                    } else {
                                         // It's a fragment or theme content container
                                         mainContent.innerHTML = '';
                                         // Check if it's already wrapped in orabooks-wrap
                                         if (!newContent.classList.contains('orabooks-wrap')) {
                                             const wrap = document.createElement('div');
                                             wrap.className = 'orabooks-wrap';
                                             wrap.innerHTML = newContent.innerHTML;
                                             mainContent.appendChild(wrap);
                                         } else {
                                             mainContent.appendChild(newContent);
                                         }
                                    }
                                    
                                    // Update URL in browser
                                    window.history.pushState({path: url}, '', url);
                                    
                                    // Re-run any necessary inline scripts from the fetched content (simplified)
                                    const scripts = mainContent.getElementsByTagName('script');
                                    for(let script of scripts) {
                                        if (script.src) {
                                           // external
                                        } else {
                                           try {
                                              eval(script.innerText);
                                           } catch(e) { console.error('Script eval error', e); }
                                        }
                                    }
                                    
                                } else {
                                    // Fallback: dump body content but warn
                                    console.warn('Could not find specific content wrapper, dumping body.');
                                    mainContent.innerHTML = '<div class="orabooks-wrap">' + doc.body.innerHTML + '</div>';
                                }
                            })
                            .catch(err => {
                                mainContent.innerHTML = '<div class="orabooks-wrap"><h2>Error Loading Page</h2><p>' + err.message + '</p></div>';
                            });
                    });
                });

                // Handle Back/Forward browser buttons
                window.addEventListener('popstate', function(e) {
                     location.reload(); // Simplest way to handle history navigation
                });
            });
        </script>
