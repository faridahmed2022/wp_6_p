<?php
/**
 * File: view-supplier-details.php
 * Description: Shows full details of a supplier.
 * Table: wp_orabooks_db_suppliers
 */

if (!defined('ABSPATH')) exit;

class OraBooks_View_Supplier_Details {

	public static function render() {
		global $wpdb;

		$table = $wpdb->prefix . 'orabooks_db_suppliers';

		// Get Supplier ID
		$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
		if (!$id) {
			echo '<div class="notice notice-error"><p>Invalid Supplier ID.</p></div>';
			return;
		}

		// Fetch Supplier
		$supplier = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table} WHERE id = %d", $id));

		if (!$supplier) {
			echo '<div class="notice notice-error"><p>Supplier not found.</p></div>';
			return;
		}
?>
		<style>
			/* ====== Supplier Details Styling ====== */
			.supplier-details-wrap {
				background: #fff;
				border: 1px solid #ccc;
				border-radius: 6px;
				padding: 20px;
				margin-top: 20px;
				font-size: 14px;
			}

			.supplier-details-header {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 10px;
			}

			.supplier-details-header h1 {
				font-size: 22px;
				margin: 0;
			}

			.supplier-info-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
				gap: 15px;
				margin-top: 15px;
			}

			.supplier-info-box {
				background: #f9f9f9;
				border: 1px solid #e0e0e0;
				border-radius: 4px;
				padding: 12px 15px;
			}

			.supplier-info-box strong {
				display: inline-block;
				width: 160px;
				color: #333;
			}

			.back-btn {
				background: #0073aa !important;
				color: #fff !important;
				border: none;
				padding: 6px 12px;
				border-radius: 3px;
				text-decoration: none;
			}

			.back-btn:hover {
				background: #005d8f !important;
			}

			.supplier-section-title {
				font-size: 16px;
				font-weight: bold;
				margin-top: 20px;
				color: #222;
				border-bottom: 1px solid #ddd;
				padding-bottom: 4px;
			}

			@media (max-width: 600px) {
				.supplier-info-box strong {
					width: 120px;
				}
			}
		</style>

		<div class="wrap">
			<div class="supplier-details-header">
				<h1>Supplier Details</h1>
				<a href="<?php echo admin_url('admin.php?page=orabooks-view-suppliers'); ?>" class="back-btn">← Back to List</a>
			</div>

			<div class="supplier-details-wrap">
				<div class="supplier-section-title">Basic Information</div>
				<div class="supplier-info-grid">
					<div class="supplier-info-box"><strong>Supplier ID:</strong> <?php echo esc_html($supplier->id); ?></div>
					<div class="supplier-info-box"><strong>Supplier Code:</strong> <?php echo esc_html($supplier->supplier_code ?? '—'); ?></div>
					<div class="supplier-info-box"><strong>Supplier Name:</strong> <?php echo esc_html($supplier->supplier_name); ?></div>
					<div class="supplier-info-box"><strong>Mobile:</strong> <?php echo esc_html($supplier->mobile); ?></div>
					<div class="supplier-info-box"><strong>Phone:</strong> <?php echo esc_html($supplier->phone); ?></div>
					<div class="supplier-info-box"><strong>Email:</strong> <?php echo esc_html($supplier->email); ?></div>
				</div>

				<div class="supplier-section-title">Financial Information</div>
				<div class="supplier-info-grid">
					<div class="supplier-info-box"><strong>Opening Balance:</strong> <?php echo number_format_i18n($supplier->opening_balance, 2); ?></div>
					<div class="supplier-info-box"><strong>Purchase Due:</strong> <?php echo number_format_i18n($supplier->purchase_due, 2); ?></div>
					<div class="supplier-info-box"><strong>Purchase Return Due:</strong> <?php echo number_format_i18n($supplier->purchase_return_due, 2); ?></div>
					<div class="supplier-info-box"><strong>Total(+):</strong> <?php echo number_format_i18n(($supplier->opening_balance + $supplier->purchase_due + $supplier->purchase_return_due), 2); ?></div>
					<div class="supplier-info-box"><strong>Status:</strong>
						<?php if ($supplier->status == 1) : ?>
							<span style="color:green;font-weight:600;">Active</span>
						<?php else : ?>
							<span style="color:red;font-weight:600;">Inactive</span>
						<?php endif; ?>
					</div>
				</div>

				<div class="supplier-section-title">Address Information</div>
				<div class="supplier-info-grid">
					<div class="supplier-info-box"><strong>Country:</strong> <?php echo esc_html($supplier->country_id); ?></div>
					<div class="supplier-info-box"><strong>State:</strong> <?php echo esc_html($supplier->state_id); ?></div>
					<div class="supplier-info-box"><strong>City:</strong> <?php echo esc_html($supplier->city); ?></div>
					<div class="supplier-info-box"><strong>Postcode:</strong> <?php echo esc_html($supplier->postcode); ?></div>
					<div class="supplier-info-box"><strong>Address:</strong> <?php echo nl2br(esc_html($supplier->address)); ?></div>
				</div>

				<div class="supplier-section-title">System Information</div>
				<div class="supplier-info-grid">
					<div class="supplier-info-box"><strong>System IP:</strong> <?php echo esc_html($supplier->system_ip); ?></div>
					<div class="supplier-info-box"><strong>System Name:</strong> <?php echo esc_html($supplier->system_name); ?></div>
					<div class="supplier-info-box"><strong>Created Date:</strong> <?php echo esc_html($supplier->created_date); ?></div>
					<div class="supplier-info-box"><strong>Created Time:</strong> <?php echo esc_html($supplier->created_time); ?></div>
					<div class="supplier-info-box"><strong>Created By (User ID):</strong> <?php echo esc_html($supplier->created_by); ?></div>
				</div>
			</div>
		</div>
<?php
	}
}
?>
