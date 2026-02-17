<?php
/**
 * View Item Details Page
 * File: view-item-details.php
 * Table: wp_orabooks_db_items
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Item_Details {

    public static function render() {
        global $wpdb;

        $item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$item_id) {
            echo '<div class="notice notice-error"><p>Invalid item ID.</p></div>';
            return;
        }

        $table = $wpdb->prefix . 'orabooks_db_items';
        $item = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id=%d", $item_id));

        if (!$item) {
            echo '<div class="notice notice-error"><p>Item not found.</p></div>';
            return;
        }
		
        // Fetch related names
        $brand = $wpdb->get_var($wpdb->prepare("SELECT brand_name FROM {$wpdb->prefix}orabooks_db_brands WHERE id=%d", $item->brand_id));
        $category = $wpdb->get_var($wpdb->prepare("SELECT category_name FROM {$wpdb->prefix}orabooks_db_category WHERE id=%d", $item->category_id));
        $unit = $wpdb->get_var($wpdb->prepare("SELECT unit_name FROM {$wpdb->prefix}orabooks_db_units WHERE id=%d", $item->unit_id));
        $tax = $wpdb->get_var($wpdb->prepare("SELECT tax_name FROM {$wpdb->prefix}orabooks_db_tax WHERE id=%d", $item->tax_id));
		
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Item Details</h1>
            <a href="<?php echo admin_url('admin.php?page=orabooks-view-items'); ?>" class="page-title-action button button-primary">Back to List</a>
            <hr>
			
            <div class="container-fluid item-details-wrapper mt-4 mb-5">
                <div class="row">
                    <div class="col-md-6">
                        <div style="max-width: 100% !important;" class="card p-4 shadow-sm mb-4">
                            <h5 class="border-bottom pb-2">Item Information</h5>
							
                            <p><strong>Item Code:</strong> <?php echo esc_html($item->item_code); ?></p>
                            <p><strong>Item Name:</strong> <?php echo esc_html($item->item_name); ?></p>
                            <p><strong>Brand:</strong> <?php echo esc_html($brand); ?></p>
                            <p><strong>Category:</strong> <?php echo esc_html($category); ?></p>
                            <p><strong>Unit:</strong> <?php echo esc_html($unit); ?></p>
                            <p><strong>SKU:</strong> <?php echo esc_html($item->sku); ?></p>
                            <p><strong>HSN:</strong> <?php echo esc_html($item->hsn); ?></p>
                            <p><strong>Alert Quantity:</strong> <?php echo esc_html($item->alert_qty); ?></p>
                            <p><strong>Seller Points:</strong> <?php echo esc_html($item->seller_points); ?></p>
                            <p><strong>Barcode:</strong> <?php echo esc_html($item->custom_barcode); ?></p>
                            <p><strong>Description:</strong> <?php echo esc_html($item->description); ?></p>
							
                            <p><strong>Item Image:</strong></p>
                            <?php if ($item->item_image): ?>
                                <img src="<?php echo esc_url($item->item_image); ?>" alt="Item Image" style="max-width: 200px; max-height: 200px; border:1px solid #ccc; padding:5px;">
                            <?php else: ?>
                                <p>No image uploaded.</p>
                            <?php endif; ?>
                        </div>
                    </div>
					
                    <div class="col-md-6">
                        <div style="max-width: 100% !important;" class="card p-4 shadow-sm mb-4">
                            <h5 class="border-bottom pb-2">Pricing & Stock</h5>
							
                            <p><strong>Discount Type:</strong> <?php echo esc_html($item->discount_type); ?></p>
                            <p><strong>Discount:</strong> <?php echo esc_html($item->discount); ?></p>
                            <p><strong>Price:</strong> <?php echo esc_html($item->price); ?></p>
                            <p><strong>Tax:</strong> <?php echo esc_html($tax); ?></p>
                            <p><strong>Purchase Price:</strong> <?php echo esc_html($item->purchase_price); ?></p>
                            <p><strong>Tax Type:</strong> <?php echo esc_html($item->tax_type); ?></p>
                            <p><strong>Profit Margin (%):</strong> <?php echo esc_html($item->profit_margin); ?></p>
                            <p><strong>Sales Price:</strong> <?php echo esc_html($item->sales_price); ?></p>
                            <p><strong>MRP:</strong> <?php echo esc_html($item->mrp); ?></p>
                            <p><strong>Opening Stock:</strong> <?php echo esc_html($item->stock); ?></p>
                            <p><strong>Item Type:</strong> <?php echo esc_html($item->item_group); ?></p>
                            <p><strong>Status:</strong> <?php echo $item->status ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
