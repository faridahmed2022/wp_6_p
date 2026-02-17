<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OraBook.s Accounting - Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/ui-lightness/jquery-ui.css">
    
    <style>
        :root {
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 80px;
        }
        .et_right_sidebar #sidebar {
            padding-left: 0px;
            float: left;
            width: 15%;
        }
        .sidebar {
            width: var(--sidebar-width);
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        .collapse {
            visibility: visible;
        }
        .sidebar.collapsed .menu-text {
            display: none;
        }
        
        .sidebar.collapsed .submenu {
            display: none !important;
        }
        #sidebar nav ul li {
            list-style: none;
        }
        #sidebar nav ul {
            padding: 0 0 5px 0em;
        }
        
        .main-content {
            // margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
        }
        
        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        .menu-item {
            transition: all 0.2s ease;
            text-decoration: none;
        }
        
        .menu-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .submenu {
            background-color: rgba(0, 0, 0, 0.1);
        }
        
        .stat-card {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        .px-4 {
            padding-left: 0rem;
            padding-right: 0rem;
        }
        .p-4 {
            padding: 2rem !important;
        }
        .wp-admin-bar {
            display: none;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <div id="sidebar" class="sidebar fixed top-0 left-0 h-full z-50 shadow-lg">
        <div class="p-4 border-b border-white border-opacity-20">
            <div class="flex items-center">
                <i class="fas fa-calculator text-white text-2xl"></i>
                <span class="menu-text ml-3 text-white font-bold text-xl">OraBook.s</span>
            </div>
        </div>
        
        <nav class="mt-6">
            <ul class="space-y-2">
                <li>
                    <a href="#dashboard" class="menu-item flex items-center p-3 rounded-lg text-white">
                        <i class="fas fa-tachometer-alt w-6"></i>
                        <span class="menu-text ml-3">Dashboard</span>
                    </a>
                </li>
                
                <li>
                    <a href="#" class="menu-item flex items-center p-3 rounded-lg text-white has-submenu" data-toggle="collapse" data-target="#accounting-menu">
                        <i class="fas fa-cog w-6"></i>
                        <span class="menu-text ml-3">Settings</span>
                        <i class="fas fa-chevron-down ml-auto menu-text"></i>
                    </a>
                    <ul id="accounting-menu" class="submenu collapse ml-6 mt-2 space-y-1">
                        <li><a href="#chart-accounts" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Pay Types</a></li>
                        <li><a href="http://localhost/orabooks_accounting/currency-list/" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Currency</a></li>
                        <li><a href="#journal-entries" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Warehouses</a></li>
                        <li><a href="#general-ledger" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Taxes</a></li>
                    </ul>
                </li>
                
                <li>
                    <a href="#" class="menu-item flex items-center p-3 rounded-lg text-white has-submenu" data-toggle="collapse" data-target="#invoicing-menu">
                        <i class="fas fa-file-invoice w-6"></i>
                        <span class="menu-text ml-3">Contact</span>
                        <i class="fas fa-chevron-down ml-auto menu-text"></i>
                    </a>
                    <ul id="invoicing-menu" class="submenu collapse ml-6 mt-2 space-y-1">
                        <li><a href="#invoices" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Customers</a></li>
                        <li><a href="#create-invoice" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Suppliers</a></li>
                    </ul>
                </li>
                
                <li>
                    <a href="#" class="menu-item flex items-center p-3 rounded-lg text-white has-submenu" data-toggle="collapse" data-target="#item-menu">
                        <i class="fas fa-chart-bar w-6"></i>
                        <span class="menu-text ml-3">Items</span>
                        <i class="fas fa-chevron-down ml-auto menu-text"></i>
                    </a>
                    <ul id="item-menu" class="submenu collapse ml-6 mt-2 space-y-1">
                        <li><a href="#profit-loss" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Items</a></li>
                        <li><a href="#balance-sheet" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Categories</a></li>
                        <li><a href="#cash-flow" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Brands</a></li>
                        <li><a href="#cash-flow" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Units</a></li>
                    </ul>
                </li>
                
                <li>
                    <a href="#" class="menu-item flex items-center p-3 rounded-lg text-white has-submenu" data-toggle="collapse" data-target="#sales-menu">
                        <i class="fas fa-chart-bar w-6"></i>
                        <span class="menu-text ml-3">Sales</span>
                        <i class="fas fa-chevron-down ml-auto menu-text"></i>
                    </a>
                    <ul id="sales-menu" class="submenu collapse ml-6 mt-2 space-y-1">
                        <li><a href="#profit-loss" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Add Sales</a></li>
                    </ul>
                </li>
                
                <li>
                    <a href="#" class="menu-item flex items-center p-3 rounded-lg text-white has-submenu" data-toggle="collapse" data-target="#reports-menu">
                        <i class="fas fa-chart-bar w-6"></i>
                        <span class="menu-text ml-3">Reports</span>
                        <i class="fas fa-chevron-down ml-auto menu-text"></i>
                    </a>
                    <ul id="reports-menu" class="submenu collapse ml-6 mt-2 space-y-1">
                        <li><a href="#profit-loss" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Sales Report</a></li>
                    </ul>
                </li>
                
                <li>
                    <a href="#" class="menu-item flex items-center p-3 rounded-lg text-white has-submenu" data-toggle="collapse" data-target="#accounts-menu">
                        <i class="fas fa-chart-bar w-6"></i>
                        <span class="menu-text ml-3">Accounts</span>
                        <i class="fas fa-chevron-down ml-auto menu-text"></i>
                    </a>
                    <ul id="accounts-menu" class="submenu collapse ml-6 mt-2 space-y-1">
                        <li><a href="#profit-loss" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Accounts</a></li>
                    </ul>
                </li>
                
                <li>
                    <a href="#" class="menu-item flex items-center p-3 rounded-lg text-white has-submenu" data-toggle="collapse" data-target="#users-menu">
                        <i class="fas fa-chart-bar w-6"></i>
                        <span class="menu-text ml-3">Users</span>
                        <i class="fas fa-chevron-down ml-auto menu-text"></i>
                    </a>
                    <ul id="users-menu" class="submenu collapse ml-6 mt-2 space-y-1">
                        <li><a href="#profit-loss" class="block p-2 text-white text-sm hover:bg-white hover:bg-opacity-10 rounded">Users</a></li>
                    </ul>
                </li>
                
                <!--<li>
                    <a href="#customers" class="menu-item flex items-center p-3 rounded-lg text-white">
                        <i class="fas fa-users w-6"></i>
                        <span class="menu-text ml-3">Customers</span>
                    </a>
                </li>
                
                <li>
                    <a href="#vendors" class="menu-item flex items-center p-3 rounded-lg text-white">
                        <i class="fas fa-truck w-6"></i>
                        <span class="menu-text ml-3">Vendors</span>
                    </a>
                </li>
                
                <li>
                    <a href="#settings" class="menu-item flex items-center p-3 rounded-lg text-white">
                        <i class="fas fa-cog w-6"></i>
                        <span class="menu-text ml-3">Settings</span>
                    </a>
                </li>-->
            </ul>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div id="main-content" class="main-content min-h-screen">
        <!-- Top Navigation -->
        <nav class="bg-white shadow-sm border-b px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <button id="sidebar-toggle" class="text-gray-600 hover:text-gray-900 mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    
                    <button class="relative p-2 text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1">3</span>
                    </button>
                    
                    <div class="flex items-center space-x-2">
                        <img src="https://via.placeholder.com/40" alt="User" class="w-10 h-10 rounded-full">
                        <span class="text-gray-700">Admin User</span>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Dashboard Content -->
        <div class="p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stat-card p-6 rounded-lg text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Total Revenue</p>
                            <p class="text-3xl font-bold">$124,563</p>
                            <p class="text-sm mt-2"><i class="fas fa-arrow-up"></i> 12% from last month</p>
                        </div>
                        <i class="fas fa-dollar-sign text-4xl opacity-60"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-green-400 to-blue-500 stat-card p-6 rounded-lg text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Outstanding Invoices</p>
                            <p class="text-3xl font-bold">$45,231</p>
                            <p class="text-sm mt-2"><i class="fas fa-arrow-down"></i> 5% from last month</p>
                        </div>
                        <i class="fas fa-file-invoice text-4xl opacity-60"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-purple-400 to-pink-500 stat-card p-6 rounded-lg text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Total Expenses</p>
                            <p class="text-3xl font-bold">$32,145</p>
                            <p class="text-sm mt-2"><i class="fas fa-arrow-up"></i> 8% from last month</p>
                        </div>
                        <i class="fas fa-credit-card text-4xl opacity-60"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-yellow-400 to-orange-500 stat-card p-6 rounded-lg text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-80">Net Profit</p>
                            <p class="text-3xl font-bold">$92,418</p>
                            <p class="text-sm mt-2"><i class="fas fa-arrow-up"></i> 15% from last month</p>
                        </div>
                        <i class="fas fa-chart-line text-4xl opacity-60"></i>
                    </div>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Revenue Chart -->
                <div class="chart-container p-6">
                    <h3 class="text-xl font-semibold mb-4">Revenue Overview</h3>
                    <canvas id="revenueChart" width="400" height="200"></canvas>
                </div>
                
                <!-- Expense Chart -->
                <div class="chart-container p-6">
                    <h3 class="text-xl font-semibold mb-4">Expense Breakdown</h3>
                    <canvas id="expenseChart" width="400" height="200"></canvas>
                </div>
            </div>
            
            <!-- Recent Transactions Table -->
            <div class="chart-container p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold">Recent Transactions</h3>
                    <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-plus mr-2"></i>Add Transaction
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full table-auto">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-15</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">Office Supplies Purchase</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">Expenses</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-red-600">-$245.50</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-14</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">Client Payment - ABC Corp</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">Revenue</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-green-600">+$2,500.00</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">2024-01-13</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">Software Subscription</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">Expenses</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-red-600">-$99.99</td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery UI -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        $(document).ready(function() {
            // Sidebar Toggle
            $('#sidebar-toggle').click(function() {
                $('#sidebar').toggleClass('collapsed');
                $('#main-content').toggleClass('expanded');
            });
            
            // Submenu Toggle
            $('.has-submenu').click(function(e) {
                e.preventDefault();
                var target = $(this).data('target');
                $(target).collapse('toggle');
                
                // Rotate chevron icon
                $(this).find('.fa-chevron-down').toggleClass('rotate-180');
            });
            
            // Make stats cards draggable with jQuery UI
            $('.stat-card').draggable({
                revert: true,
                cursor: 'move',
                opacity: 0.8
            });
            
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
            
            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Revenue',
                        data: [12000, 19000, 15000, 25000, 22000, 30000],
                        borderColor: 'rgb(99, 102, 241)',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
            
            // Expense Chart
            const expenseCtx = document.getElementById('expenseChart').getContext('2d');
            new Chart(expenseCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Office Supplies', 'Software', 'Marketing', 'Travel', 'Utilities'],
                    datasets: [{
                        data: [30, 25, 20, 15, 10],
                        backgroundColor: [
                            '#FF6384',
                            '#36A2EB',
                            '#FFCE56',
                            '#4BC0C0',
                            '#9966FF'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
            
            // Animate stats on page load
            $('.stat-card').each(function(index) {
                $(this).delay(index * 200).animate({
                    opacity: 1
                }, 500);
            });
            
            // Add some interactive features
            $('.menu-item').hover(
                function() {
                    $(this).addClass('bg-white bg-opacity-10');
                },
                function() {
                    $(this).removeClass('bg-white bg-opacity-10');
                }
            );
            
            // Notification click handler
            $('.fa-bell').parent().click(function() {
                alert('You have 3 new notifications!');
            });
            
            // Search functionality
            $('input[placeholder="Search..."]').keypress(function(e) {
                if (e.which == 13) {
                    alert('Search functionality would be implemented here for: ' + $(this).val());
                }
            });
        });
        
        // Additional WordPress integration functions
        function wpAccountingInit() {
            // WordPress specific initialization code
            console.log('Accounting Plugin Dashboard Initialized');
            
            // Hook into WordPress admin notices
            if (typeof wp !== 'undefined' && wp.hooks) {
                wp.hooks.addAction('accountingDashboardReady', 'accounting-pro', function() {
                    console.log('Dashboard ready for WordPress integration');
                });
            }
        }
        
        // Call WordPress init when document is ready
        $(document).ready(wpAccountingInit);
    </script>
</body>
</html>