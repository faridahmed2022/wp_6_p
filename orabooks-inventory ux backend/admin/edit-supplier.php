<?php
// edit-supplier.php

if (!defined('ABSPATH')) exit;

class OraBooks_Edit_Supplier {

    public static function render() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_db_suppliers';
        $supplier_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if (!$supplier_id) {
            echo '<div class="notice notice-error"><p>Invalid Supplier ID.</p></div>';
            return;
        }

        // Fetch existing supplier data
        $supplier = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $supplier_id));

        if (!$supplier) {
            echo '<div class="notice notice-error"><p>Supplier not found.</p></div>';
            return;
        }

        // Enqueue jQuery
        wp_enqueue_script('jquery');
?>
<style>
.supplier-form-container {
    background: #fff;
    border: 1px solid #ddd;
    padding: 20px;
    margin-top: 15px;
    border-radius: 4px;
}

.supplier-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin-bottom: 10px;
}

.supplier-col {
    width: 48%;
}

.supplier-field {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
}

.supplier-field label {
    width: 40%;
    font-weight: 600;
    color: #333;
}

.supplier-field input,
.supplier-field select,
.supplier-field textarea {
    width: 60%;
    padding: 4px 6px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-size: 13px;
}

textarea {
    resize: vertical;
}

.form-buttons {
    text-align: center;
    margin-top: 5px;
}

.button-green {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: #fff !important;
}

.button-orange {
    background-color: #f0ad4e !important;
    border-color: #f0ad4e !important;
    color: #fff !important;
}
</style>

<div class="wrap">
    <h1>Edit Supplier</h1>
    <hr />
    <form id="edit-supplier-form" method="post">
        <input type="hidden" name="supplier_id" value="<?php echo esc_attr($supplier->id); ?>">
        <div class="supplier-form-container">
            <div class="supplier-row">
                <!-- Left -->
                <div class="supplier-col">

                    <div class="supplier-field">
                        <label>Supplier Name<span style="color:red">*</span></label>
                        <input type="text" name="supplier_name" value="<?php echo esc_attr($supplier->supplier_name); ?>" required>
                    </div>

                    <div class="supplier-field">
                        <label>Mobile</label>
                        <input type="tel" name="mobile" value="<?php echo esc_attr($supplier->mobile); ?>">
                    </div>

                    <div class="supplier-field">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo esc_attr($supplier->email); ?>">
                    </div>

                    <div class="supplier-field">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?php echo esc_attr($supplier->phone); ?>">
                    </div>

                    <div class="supplier-field">
                        <label>GST Number</label>
                        <input type="text" name="gst_number" value="<?php echo esc_attr($supplier->gstin); ?>">
                    </div>

                    <div class="supplier-field">
                        <label>Tax Number</label>
                        <input type="text" name="tax_number" value="<?php echo esc_attr($supplier->tax_number); ?>">
                    </div>

                </div>

                <!-- Right -->
                <div class="supplier-col">

                    <div class="supplier-field">
                        <label>Opening Balance</label>
                        <input type="number" step="0.01" name="opening_balance" value="<?php echo esc_attr($supplier->opening_balance); ?>">
                    </div>

                    <div class="supplier-field">
                        <label>Country</label>
                        <select name="country" id="country" required>
                            <option value="">Select</option>
                        </select>
                    </div>

                    <div class="supplier-field">
                        <label>State</label>
                        <select name="state" id="state" required>
                            <option value="">Select</option>
                        </select>
                    </div>

                    <div class="supplier-field">
                        <label>City</label>
                        <input type="text" name="city" value="<?php echo esc_attr($supplier->city); ?>">
                    </div>

                    <div class="supplier-field">
                        <label>Postcode</label>
                        <input type="text" name="postcode" value="<?php echo esc_attr($supplier->postcode); ?>">
                    </div>

                    <div class="supplier-field">
                        <label>Address</label>
                        <textarea name="address" rows="2"><?php echo esc_textarea($supplier->address); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <hr />
        <div class="form-buttons">
            <button type="submit" class="button button-green">Update Supplier</button>
            <a href="<?php echo admin_url('admin.php?page=orabooks-view-suppliers'); ?>" class="button">Back to List</a>
            <button type="button" id="close-btn" class="button button-orange">Close</button>
        </div>

        <?php wp_nonce_field('edit_supplier_nonce_action', 'edit_supplier_nonce'); ?>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    var ajaxurl = ajax_object.ajax_url;
    var existingCountry = "<?php echo esc_js($supplier->country_id); ?>";
    var existingState = "<?php echo esc_js($supplier->state_id); ?>";

    // Load countries
    fetch('https://restcountries.com/v3.1/all?fields=name')
        .then(res => res.json())
        .then(data => {
            const sorted = data.sort((a,b)=>a.name.common.localeCompare(b.name.common));
            const countrySelect = document.getElementById('country');
            sorted.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.name.common;
                opt.textContent = c.name.common;
                if (c.name.common === existingCountry) opt.selected = true;
                countrySelect.appendChild(opt);
            });
        });

    // Load states after country selection
    document.getElementById('country').addEventListener('change', loadStates);

    function loadStates() {
        const country = document.getElementById('country').value;
        const stateSelect = document.getElementById('state');
        if (!country) return;
        stateSelect.innerHTML = '<option>Loading...</option>';

        fetch('https://countriesnow.space/api/v0.1/countries/states', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ country })
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.data && data.data.states) {
                stateSelect.innerHTML = '<option value="">Select State</option>';
                data.data.states.forEach(st => {
                    const opt = document.createElement('option');
                    opt.value = st.name;
                    opt.textContent = st.name;
                    if (st.name === existingState) opt.selected = true;
                    stateSelect.appendChild(opt);
                });
            }
        });
    }

    // Auto-load states for existing supplier
    if (existingCountry) {
        setTimeout(loadStates, 1000);
    }

    // Submit form via AJAX
    $('#edit-supplier-form').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        $.post(ajaxurl, formData + '&action=update_supplier', function(response) {
            if (response.success) {
                alert('✅ Supplier updated successfully!');
                window.location.href = '<?php echo admin_url('admin.php?page=orabooks-view-suppliers'); ?>';
            } else {
                alert(response.data || '❌ Update failed.');
            }
        }, 'json').fail(function(xhr) {
            alert('AJAX error: ' + xhr.statusText);
        });
    });
});
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_API_KEY&libraries=places" async defer></script>
<?php
    }
}
?>
