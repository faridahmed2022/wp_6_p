<?php
/**
 * Add Service Page - TailwindCSS Design
 * File: add-service.php
 * Inserts into: wp_orabooks_db_items with service_bit = 1
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Add_Service {

    public static function render() {
        global $wpdb;

        $table = $wpdb->prefix . 'orabooks_db_items';
        $categories_table = $wpdb->prefix . 'orabooks_db_category';
        $tax_table = $wpdb->prefix . 'orabooks_db_tax';

        // Fetch dropdown data
        $categories = $wpdb->get_results("SELECT * FROM $categories_table WHERE status=1 ORDER BY category_name ASC");
        $taxes = $wpdb->get_results("SELECT * FROM $tax_table WHERE status=1 ORDER BY tax_name ASC");

        // ✅ Auto-Generate Item Code for Services
        $last_service = $wpdb->get_row("SELECT count_id FROM $table WHERE service_bit=1 ORDER BY id DESC LIMIT 1");
        $count_id = ($last_service && $last_service->count_id) ? $last_service->count_id + 1 : 1;
        $item_code = 'SRV-' . str_pad($count_id, 6, '0', STR_PAD_LEFT);

        wp_enqueue_script('jquery');
        ?>
        <!-- TailwindCSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: {
                                50: '#f0f9ff',
                                100: '#e0f2fe',
                                200: '#bae6fd',
                                300: '#7dd3fc',
                                400: '#38bdf8',
                                500: '#0ea5e9',
                                600: '#0284c7',
                                700: '#0369a1',
                                800: '#075985',
                                900: '#0c4a6e',
                            },
                            accent: {
                                50: '#fdf4ff',
                                100: '#fae8ff',
                                200: '#f5d0fe',
                                300: '#f0abfc',
                                400: '#e879f9',
                                500: '#d946ef',
                                600: '#c026d3',
                                700: '#a21caf',
                                800: '#86198f',
                                900: '#701a75',
                            }
                        },
                        animation: {
                            'gradient': 'gradient 8s linear infinite',
                            'float': 'float 3s ease-in-out infinite',
                        },
                        keyframes: {
                            gradient: {
                                '0%, 100%': { backgroundPosition: '0% 50%' },
                                '50%': { backgroundPosition: '100% 50%' },
                            },
                            float: {
                                '0%, 100%': { transform: 'translateY(0)' },
                                '50%': { transform: 'translateY(-10px)' },
                            },
                        },
                    }
                }
            }
        </script>

        <style>
            .glass-card {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            .gradient-bg {
                background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c);
                background-size: 400% 400%;
                animation: gradient 15s ease infinite;
            }
            .input-glow:focus {
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
            }
            .btn-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .btn-gradient:hover {
                background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            }
            .success-toast {
                animation: slideIn 0.5s ease-out;
            }
            @keyframes slideIn {
                from { transform: translateY(-100%); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
            .image-upload-zone {
                border: 2px dashed #d1d5db;
                transition: all 0.3s ease;
            }
            .image-upload-zone:hover {
                border-color: #667eea;
                background: rgba(102, 126, 234, 0.05);
            }
            .image-upload-zone.dragover {
                border-color: #667eea;
                background: rgba(102, 126, 234, 0.1);
            }
        </style>

        <div class="min-h-screen bg-gradient-to-br from-slate-100 via-purple-50 to-pink-50 py-6 px-4" style="margin-left: -20px; margin-top: -10px; width: calc(100% + 20px);">
            
            <!-- Success Toast Notification -->
            <div id="success-toast" class="fixed top-4 right-4 z-50 hidden">
                <div class="success-toast bg-gradient-to-r from-emerald-500 to-teal-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold">Success!</p>
                        <p id="success-message-text" class="text-sm text-white/90">Service has been added successfully.</p>
                    </div>
                    <button onclick="document.getElementById('success-toast').classList.add('hidden')" class="ml-4 text-white/70 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Header -->
            <div class="max-w-6xl mx-auto mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Add New Service</h1>
                        <p class="text-gray-500 mt-1">Create a new service entry for your business</p>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <form id="services-form" class="max-w-6xl mx-auto" enctype="multipart/form-data" method="POST">
                <input type="hidden" id="base_url" value="<?php echo esc_url(home_url('/')); ?>">
                <input type="hidden" name="store_id" id="store_id" value="1">
                <input type="hidden" name="count_id" value="<?php echo esc_attr($count_id); ?>">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    
                    <!-- Left Card - Service Information -->
                    <div class="glass-card rounded-2xl p-6 shadow-xl">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-800">Service Information</h2>
                        </div>

                        <div class="space-y-5">
                            <!-- Item Code -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="item_code" class="text-sm font-medium text-gray-700">Service Code <span class="text-red-500">*</span></label>
                                <div class="col-span-2">
                                    <input type="text" id="item_code" name="item_code" 
                                           value="<?php echo esc_attr($item_code); ?>" readonly
                                           class="w-full px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-gray-600 font-mono cursor-not-allowed">
                                </div>
                            </div>

                            <!-- Item Name -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="item_name" class="text-sm font-medium text-gray-700">Service Name <span class="text-red-500">*</span></label>
                                <div class="col-span-2">
                                    <input type="text" id="item_name" name="item_name" required
                                           placeholder="Enter service name"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                    <span id="item_name_msg" class="text-xs text-red-500 mt-1 hidden"></span>
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="category_id" class="text-sm font-medium text-gray-700">Category <span class="text-red-500">*</span></label>
                                <div class="col-span-2 flex gap-2">
                                    <select id="category_id" name="category_id" required
                                            class="flex-1 px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300 appearance-none">
                                        <option value="">— Select Category —</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat->id; ?>"><?php echo esc_html($cat->category_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#category_modal"
                                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 text-white rounded-xl flex items-center justify-center hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- SAC -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="sac" class="text-sm font-medium text-gray-700">SAC</label>
                                <div class="col-span-2">
                                    <input type="text" id="sac" name="sac"
                                           placeholder="Service Accounting Code"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                </div>
                            </div>

                            <!-- HSN -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="hsn" class="text-sm font-medium text-gray-700">HSN</label>
                                <div class="col-span-2">
                                    <input type="text" id="hsn" name="hsn"
                                           placeholder="HSN Code"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                </div>
                            </div>

                            <!-- Barcode -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="custom_barcode" class="text-sm font-medium text-gray-700">Barcode</label>
                                <div class="col-span-2">
                                    <input type="text" id="custom_barcode" name="custom_barcode"
                                           placeholder="Custom barcode"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                </div>
                            </div>

                            <!-- Seller Points -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="seller_points" class="text-sm font-medium text-gray-700">Seller Points</label>
                                <div class="col-span-2">
                                    <input type="number" id="seller_points" name="seller_points" step="0.01"
                                           placeholder="0.00"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="grid grid-cols-3 gap-4 items-start">
                                <label for="description" class="text-sm font-medium text-gray-700 pt-2">Description</label>
                                <div class="col-span-2">
                                    <textarea id="description" name="description" rows="3"
                                              placeholder="Enter service description..."
                                              class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300 resize-none"></textarea>
                                </div>
                            </div>

                            <!-- Image Upload -->
                            <div class="grid grid-cols-3 gap-4 items-start">
                                <label class="text-sm font-medium text-gray-700 pt-2">Service Image</label>
                                <div class="col-span-2">
                                    <div id="image-drop-zone" class="image-upload-zone rounded-xl p-6 text-center cursor-pointer">
                                        <input type="file" name="service_image" id="service_image" 
                                               class="hidden" accept="image/*" onchange="previewImage(event)">
                                        <div id="upload-placeholder">
                                            <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-gray-100 flex items-center justify-center">
                                                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <p class="text-sm font-medium text-gray-600">Click to upload or drag and drop</p>
                                            <p class="text-xs text-gray-400 mt-1">Max 1000x1000px, 1MB</p>
                                        </div>
                                        <div id="image-preview-container" class="hidden">
                                            <img id="imagePreview" src="" alt="Preview" class="max-h-40 mx-auto rounded-lg shadow-md">
                                            <button type="button" onclick="clearImage()" class="mt-3 text-sm text-red-500 hover:text-red-700 font-medium">Remove Image</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Card - Pricing & Tax -->
                    <div class="glass-card rounded-2xl p-6 shadow-xl">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gray-800">Pricing & Tax</h2>
                        </div>

                        <div class="space-y-5">
                            <!-- Discount Type -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="discount_type" class="text-sm font-medium text-gray-700">Discount Type</label>
                                <div class="col-span-2">
                                    <select id="discount_type" name="discount_type"
                                            class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300 appearance-none">
                                        <option value="Percentage">Percentage (%)</option>
                                        <option value="Fixed">Fixed Amount</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Discount -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="discount" class="text-sm font-medium text-gray-700">Discount</label>
                                <div class="col-span-2">
                                    <input type="number" id="discount" name="discount" step="0.01"
                                           placeholder="0.00"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                </div>
                            </div>

                            <!-- Price (Expense) -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="price" class="text-sm font-medium text-gray-700">Price (Expense) <span class="text-red-500">*</span></label>
                                <div class="col-span-2">
                                    <input type="number" id="price" name="price" step="0.01" required
                                           placeholder="Without Tax"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                </div>
                            </div>

                            <!-- Tax -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="tax_id" class="text-sm font-medium text-gray-700">Tax <span class="text-red-500">*</span></label>
                                <div class="col-span-2 flex gap-2">
                                    <select id="tax_id" name="tax_id" required
                                            class="flex-1 px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300 appearance-none">
                                        <option value="">— Select Tax —</option>
                                        <?php foreach ($taxes as $tax): ?>
                                            <option value="<?php echo $tax->id; ?>"><?php echo esc_html($tax->tax_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#tax_modal"
                                            class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-500 text-white rounded-xl flex items-center justify-center hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Tax Type -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="tax_type" class="text-sm font-medium text-gray-700">Sales Tax Type <span class="text-red-500">*</span></label>
                                <div class="col-span-2">
                                    <select id="tax_type" name="tax_type" required
                                            class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300 appearance-none">
                                        <option value="Inclusive">Inclusive</option>
                                        <option value="Exclusive">Exclusive</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Sales Price -->
                            <div class="grid grid-cols-3 gap-4 items-center">
                                <label for="sales_price" class="text-sm font-medium text-gray-700">Sales Price <span class="text-red-500">*</span></label>
                                <div class="col-span-2">
                                    <input type="number" id="sales_price" name="sales_price" step="0.01" required
                                           placeholder="Enter sales price"
                                           class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 input-glow transition-all duration-300">
                                </div>
                            </div>

                            <!-- Info Card -->
                            <div class="mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-blue-800">Service Entry</h4>
                                        <p class="text-xs text-blue-600 mt-1">Services are automatically marked and can be managed separately from inventory items.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex justify-center gap-4">
                    <button type="button" id="save" 
                            class="group relative px-8 py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span id="save-text">Save Service</span>
                    </button>
                    <button type="button" id="save_close" 
                            class="group relative px-8 py-3 rounded-xl font-semibold text-white bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <span>Save & Close</span>
                    </button>
                </div>
                <?php wp_nonce_field('add_service_nonce_action', 'add_service_nonce'); ?>
            </form>
        </div>

        <!-- Include modals -->
        <?php include __DIR__ . '/../modals/modal_category.php'; ?>
        <?php include __DIR__ . '/../modals/modal_tax.php'; ?>

        <script>
            // Image Preview Functions
            function previewImage(event) {
                const file = event.target.files[0];
                if (file) {
                    const output = document.getElementById('imagePreview');
                    output.src = URL.createObjectURL(file);
                    document.getElementById('upload-placeholder').classList.add('hidden');
                    document.getElementById('image-preview-container').classList.remove('hidden');
                }
            }

            function clearImage() {
                document.getElementById('service_image').value = '';
                document.getElementById('imagePreview').src = '';
                document.getElementById('upload-placeholder').classList.remove('hidden');
                document.getElementById('image-preview-container').classList.add('hidden');
            }

            // Drag and drop
            const dropZone = document.getElementById('image-drop-zone');
            dropZone.addEventListener('click', () => document.getElementById('service_image').click());
            
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.classList.add('dragover');
            });
            
            dropZone.addEventListener('dragleave', () => {
                dropZone.classList.remove('dragover');
            });
            
            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('dragover');
                const file = e.dataTransfer.files[0];
                if (file && file.type.startsWith('image/')) {
                    const input = document.getElementById('service_image');
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    input.files = dataTransfer.files;
                    previewImage({ target: input });
                }
            });
        </script>

        <script>
            jQuery(document).ready(function ($) {

                function showSuccessToast(message) {
                    $('#success-message-text').text(message);
                    $('#success-toast').removeClass('hidden');
                    setTimeout(() => {
                        $('#success-toast').addClass('hidden');
                    }, 5000);
                }

                function saveService(closeAfter = false) {
                    // Validate required fields
                    let itemName = $('#item_name').val().trim();
                    let categoryId = $('#category_id').val();
                    let price = $('#price').val();
                    let taxId = $('#tax_id').val();
                    let salesPrice = $('#sales_price').val();

                    if (!itemName) {
                        alert('Please enter Service Name');
                        $('#item_name').focus();
                        return;
                    }
                    if (!categoryId) {
                        alert('Please select a Category');
                        $('#category_id').focus();
                        return;
                    }
                    if (!price) {
                        alert('Please enter Price (Expense)');
                        $('#price').focus();
                        return;
                    }
                    if (!taxId) {
                        alert('Please select Tax');
                        $('#tax_id').focus();
                        return;
                    }
                    if (!salesPrice) {
                        alert('Please enter Sales Price');
                        $('#sales_price').focus();
                        return;
                    }

                    // Collect all form data (including image)
                    let formData = new FormData($('#services-form')[0]);
                    formData.append('action', 'insert_service');
                    formData.append('security', '<?php echo wp_create_nonce("ajax-nonce"); ?>');

                    $('#save, #save_close').prop('disabled', true);
                    $('#save-text').text('Saving...');

                    $.ajax({
                        url: '<?php echo admin_url("admin-ajax.php"); ?>',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',

                        success: function (response) {
                            if (response.success) {
                                showSuccessToast(response.data.message);
                                
                                if (closeAfter) {
                                    setTimeout(function() {
                                        window.location.href = '<?php echo admin_url("admin.php?page=orabooks-view-items"); ?>';
                                    }, 1000);
                                } else {
                                    // Reset form
                                    $('#services-form')[0].reset();
                                    clearImage();
                                    
                                    // Reload to get new service code
                                    setTimeout(function() {
                                        location.reload();
                                    }, 2000);
                                }
                            } else {
                                alert('❌ ' + (response.data || 'Insert failed.'));
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('AJAX Error:', xhr.responseText);
                            alert('AJAX error: ' + error);
                        },
                        complete: function () {
                            $('#save, #save_close').prop('disabled', false);
                            $('#save-text').text('Save Service');
                        }
                    });
                }

                $('#save').on('click', function (e) {
                    e.preventDefault();
                    saveService(false);
                });

                $('#save_close').on('click', function (e) {
                    e.preventDefault();
                    saveService(true);
                });

            });
        </script>
        <?php
    }
}
