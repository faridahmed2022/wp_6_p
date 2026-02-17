<?php
/**
 * Edit Item Page
 * File: edit-item.php
 * Table: wp_orabooks_db_items
 */

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Item {

    public static function render() {
        global $wpdb;

        $table = $wpdb->prefix . 'orabooks_db_items';
        $brands_table = $wpdb->prefix . 'orabooks_db_brands';
        $categories_table = $wpdb->prefix . 'orabooks_db_category';
        $units_table = $wpdb->prefix . 'orabooks_db_units';
        $tax_table = $wpdb->prefix . 'orabooks_db_tax';
        $warehouses_table = $wpdb->prefix . 'orabooks_db_warehouse';
        $warehouse_items_table = $wpdb->prefix . 'orabooks_db_warehouseitems';

        $item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$item_id) {
            echo '<div class="notice notice-error"><p>Invalid item ID.</p></div>';
            return;
        }

        $item = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $item_id));
        if (!$item) {
            echo '<div class="notice notice-error"><p>Item not found.</p></div>';
            return;
        }

        // Fetch dropdown data
        $brands = $wpdb->get_results("SELECT * FROM $brands_table WHERE status=1 ORDER BY brand_name ASC");
        $categories = $wpdb->get_results("SELECT * FROM $categories_table WHERE status=1 ORDER BY category_name ASC");
        $units = $wpdb->get_results("SELECT * FROM $units_table WHERE status=1 ORDER BY unit_name ASC");
        $taxes = $wpdb->get_results("SELECT * FROM $tax_table WHERE status=1 ORDER BY tax_name ASC");
        $warehouses = $wpdb->get_results("SELECT * FROM $warehouses_table WHERE status=1 ORDER BY warehouse_name ASC");
        $warehouse_item = $wpdb->get_row($wpdb->prepare("SELECT * FROM $warehouse_items_table WHERE item_id=%d LIMIT 1", $item_id));

        wp_enqueue_script('jquery');
        ?>
        <h1 class="wp-heading-inline">Edit Item</h1>
        <hr />

        <div class="container-fluid item-form-wrapper mt-4 mb-5">
            <form id="items-form" class="form" enctype="multipart/form-data" method="POST">
                <input type="hidden" name="item_id" value="<?php echo esc_attr($item->id); ?>">
                <input type="hidden" id="base_url" value="<?php echo esc_url(home_url('/')); ?>">
                <input type="hidden" name="store_id" id="store_id" value="<?php echo intval($item->store_id); ?>">

                <div class="row">
                    <!-- LEFT SIDE -->
                    <div class="col-md-6">
                        <div style="max-width: 100% !important;" class="card p-4 shadow-sm mb-4">
                            <h5 class="border-bottom pb-2">Item Information</h5>

                            <div class="form-group row align-items-center mb-3">
                                <label for="item_code" class="col-sm-4 col-form-label">Item Code <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="item_code" name="item_code" value="<?php echo esc_attr($item->item_code); ?>">
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="item_name" class="col-sm-4 col-form-label">Item Name <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="item_name" name="item_name" value="<?php echo esc_attr($item->item_name); ?>">
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="brand_id" class="col-sm-4 col-form-label">Brand</label>
                                <div class="col-sm-8 d-flex">
                                    <select class="form-control select2 me-2" id="brand_id" name="brand_id">
                                        <option value="">- Select -</option>
                                        <?php foreach ($brands as $brand): ?>
                                            <option value="<?php echo $brand->id; ?>" <?php selected($item->brand_id, $brand->id); ?>><?php echo esc_html($brand->brand_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#brand_modal">
                                        <i class="fa fa-plus text-primary"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="category_id" class="col-sm-4 col-form-label">Category <span class="text-danger">*</span></label>
                                <div class="col-sm-8 d-flex">
                                    <select class="form-control select2 me-2" id="category_id" name="category_id">
                                        <option value="">- Select -</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat->id; ?>" <?php selected($item->category_id, $cat->id); ?>><?php echo esc_html($cat->category_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#category_modal">
                                        <i class="fa fa-plus text-primary"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="unit_id" class="col-sm-4 col-form-label">Unit <span class="text-danger">*</span></label>
                                <div class="col-sm-8 d-flex">
                                    <select class="form-control select2 me-2" id="unit_id" name="unit_id">
                                        <option value="">- Select -</option>
                                        <?php foreach ($units as $unit): ?>
                                            <option value="<?php echo $unit->id; ?>" <?php selected($item->unit_id, $unit->id); ?>><?php echo esc_html($unit->unit_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#unit_modal">
                                        <i class="fa fa-plus text-primary"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="sku" class="col-sm-4 col-form-label">SKU</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="sku" name="sku" value="<?php echo esc_attr($item->sku); ?>">
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="hsn" class="col-sm-4 col-form-label">HSN</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="hsn" name="hsn" value="<?php echo esc_attr($item->hsn); ?>">
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="alert_qty" class="col-sm-4 col-form-label">Alert Quantity</label>
                                <div class="col-sm-8">
                                    <input type="number" class="form-control" id="alert_qty" name="alert_qty" min="0" value="<?php echo esc_attr($item->alert_qty); ?>">
                                </div>
                            </div>

							<div class="form-group row align-items-center mb-3">
								<label for="seller_points" class="col-sm-4 col-form-label">Seller Points</label>
								<div class="col-sm-8">
									<input type="text" class="form-control" id="seller_points" name="seller_points" value="<?php echo esc_attr($item->seller_points); ?>">
								</div>
							</div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="custom_barcode" class="col-sm-4 col-form-label">Barcode</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="custom_barcode" name="custom_barcode" value="<?php echo esc_attr($item->custom_barcode); ?>">
                                </div>
                            </div>

                            <div class="form-group row align-items-start mb-3">
                                <label for="description" class="col-sm-4 col-form-label">Description</label>
                                <div class="col-sm-8">
                                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo esc_textarea($item->description); ?></textarea>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="item_image" class="col-sm-4 col-form-label">Item Image</label>
                                <div class="col-sm-8">
                                    <input type="file" class="form-control" name="item_image" id="item_image" value="" onchange="previewImage(event)">
                                    <small class="text-danger">Max 1000x1000px, 1MB</small>
                                    <div class="image-preview-box">
										<input Type="hidden" name="existing_image" value="<?php echo esc_url($item->item_image); ?>">
                                        <img id="imagePreview" src="<?php echo esc_url($item->item_image); ?>" style="display:block;" alt="Preview">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="col-md-6">
                        <div style="max-width: 100% !important;" class="card p-4 shadow-sm mb-4">
                            <h5 class="border-bottom pb-2">Pricing & Stock</h5>

                            <div class="form-group row align-items-center mb-3">
                                <label for="discount_type" class="col-sm-4 col-form-label">Discount Type</label>
                                <div class="col-sm-8">
                                    <select class="form-control" id="discount_type" name="discount_type">
                                        <option value="Percentage" <?php selected($item->discount_type,'Percentage'); ?>>Percentage(%)</option>
                                        <option value="Fixed" <?php selected($item->discount_type,'Fixed'); ?>>Fixed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="discount" class="col-sm-4 col-form-label">Discount</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="discount" name="discount" value="<?php echo esc_attr($item->discount); ?>">
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="price" class="col-sm-4 col-form-label">Price <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="price" name="price" value="<?php echo esc_attr($item->price); ?>" placeholder="Without Tax">
                                </div>
                            </div>

                            <div class="form-group row align-items-center mb-3">
                                <label for="tax_id" class="col-sm-4 col-form-label">Tax <span class="text-danger">*</span></label>
                                <div class="col-sm-8 d-flex">
                                    <select class="form-control select2 me-2" id="tax_id" name="tax_id">
                                        <option value="">- Select -</option>
                                        <?php foreach ($taxes as $tax): ?>
                                            <option value="<?php echo $tax->id; ?>" <?php selected($item->tax_id, $tax->id); ?>><?php echo esc_html($tax->tax_name); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#tax_modal">
                                        <i class="fa fa-plus text-primary"></i>
                                    </button>
                                </div>
                            </div>
							
							<div class="form-group row align-items-center mb-3">
								<label for="purchase_price" class="col-sm-4 col-form-label">Purchase Price</label>
								<div class="col-sm-8">
									<input type="text" class="form-control" id="purchase_price" name="purchase_price" readonly>
								</div>
							</div>

							<div class="form-group row align-items-center mb-3">
								<label for="tax_type" class="col-sm-4 col-form-label">Tax Type</label>
								<div class="col-sm-8">
									<select class="form-control" id="tax_type" name="tax_type">
										<option value="Inclusive">Inclusive</option>
										<option value="Exclusive">Exclusive</option>
									</select>
								</div>
							</div>

							<div class="form-group row align-items-center mb-3">
								<label for="profit_margin" class="col-sm-4 col-form-label">Profit Margin (%)</label>
								<div class="col-sm-8">
									<input type="text" class="form-control" id="profit_margin" name="profit_margin" value="<?php echo esc_attr($item->profit_margin); ?>">
								</div>
							</div>

							<div class="form-group row align-items-center mb-3">
								<label for="sales_price" class="col-sm-4 col-form-label">Sales Price</label>
								<div class="col-sm-8">
									<input type="text" class="form-control" id="sales_price" name="sales_price" value="<?php echo esc_attr($item->sales_price); ?>">
								</div>
							</div>

							<div class="form-group row align-items-center mb-3">
								<label for="mrp" class="col-sm-4 col-form-label">MRP</label>
								<div class="col-sm-8">
									<input type="text" class="form-control" id="mrp" name="mrp" value="<?php echo esc_attr($item->price); ?>">
								</div>
							</div>

							<div class="form-group row align-items-center mb-3">
								<label for="warehouse_id" class="col-sm-4 col-form-label">Warehouse</label>
								<div class="col-sm-8">
									<select class="form-control" id="warehouse_id" name="warehouse_id">
										<option value="">- Select -</option>
										<?php foreach ($warehouses as $warehouse): ?>
											<option value="<?php echo $warehouse->id; ?>" <?php selected($warehouse_item ? $warehouse_item->warehouse_id : 0, $warehouse->id); ?>><?php echo esc_html($warehouse->warehouse_name); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>

							<div class="form-group row align-items-center mb-3">
								<label for="adjustment_qty" class="col-sm-4 col-form-label">Opening Stock</label>
								<div class="col-sm-8">
									<input type="text" class="form-control" id="adjustment_qty" name="adjustment_qty" value="<?php echo esc_attr($item->stock); ?>">
								</div>
							</div>

							<div class="form-group row align-items-center mb-3">
								<label for="item_group" class="col-sm-4 col-form-label">Item Type</label>
								<div class="col-sm-8">
									<select class="form-control" id="item_group" name="item_group">
										<option value="Single">Single</option>
										<option value="Variants">Variants</option>
									</select>
								</div>
							</div>
							
                            <!-- Add remaining fields: purchase_price, tax_type, profit_margin, sales_price, mrp, warehouse_id, adjustment_qty, item_group -->
                            <!-- Populate dropdowns and input values similar to above -->

                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="button" id="update" class="btn btn-success px-4">Update</button>
                    <a href="<?php echo admin_url( 'admin.php?page=orabooks-view-items' ); ?>" class="btn btn-info px-4">Back to List</a>
                </div>
                <?php wp_nonce_field('edit_item_nonce_action', 'edit_item_nonce'); ?>
            </form>
        </div>

        <!-- Include modals -->
        <?php include __DIR__ . '/../modals/modal_unit.php'; ?>
        <?php include __DIR__ . '/../modals/modal_category.php'; ?>
        <?php include __DIR__ . '/../modals/modal_brand.php'; ?>
        <?php include __DIR__ . '/../modals/modal_tax.php'; ?>
        <?php include __DIR__ . '/../modals/modal_variant.php'; ?>
		<style>
			.image-preview-box {
				margin-top: 15px;
				border: 1px solid #ccc;
				width: 200px;
				height: 200px;
				display: inline-block;
				overflow: hidden;
				background: #f9f9f9;
				border-radius: 4px;
			}
			.image-preview-box img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: none;
			}
		</style>
        <script>
        function previewImage(event) {
            const output = document.getElementById('imagePreview');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.style.display = 'block';
        }

        jQuery(document).ready(function($) {
            $('#update').on('click', function(e) {
                e.preventDefault();
                let formData = new FormData($('#items-form')[0]);
                formData.append('action','update_item');
                formData.append('security','<?php echo wp_create_nonce("ajax-nonce"); ?>');

                $('#update').prop('disabled', true).text('Updating...');

                $.ajax({
                    url:'<?php echo admin_url("admin-ajax.php"); ?>',
                    type:'POST',
                    data:formData,
                    processData:false,
                    contentType:false,
                    dataType:'json',
                    success:function(response){
                        if(response.success){
                            alert('✅ '+response.data.message);
                            // optionally redirect
                            window.location.href = '<?php echo admin_url("admin.php?page=orabooks-view-items"); ?>';
                        } else {
                            alert('❌ '+(response.data || 'Update failed.'));
                        }
                    },
                    error:function(xhr,status,error){
                        console.error('AJAX Error:',xhr.responseText);
                        alert('AJAX error: '+error);
                    },
                    complete:function(){
                        $('#update').prop('disabled', false).text('Update');
                    }
                });
            });
        });
        </script>
        <?php
    }
}
?>
