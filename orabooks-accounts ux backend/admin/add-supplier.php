<?php
	// add-supplier.php

	// Ensure this file is accessed within WordPress
	if (!defined('ABSPATH')) {
		exit;
	}
	class OraBooks_Add_Supplier {

		public static function render() {
			
			
			
			// Enqueue jQuery
			wp_enqueue_script('jquery');

?>
<style>
/* ====== Compact two-column layout like customer form ====== */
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
    <h1>Add Supplier</h1>
	<hr />
	
	<!-- Success Message Container -->
	<div id="success-message" class="notice notice-success is-dismissible" style="display: none; padding: 12px; margin: 15px 0;">
		<strong>Success!</strong> <span id="success-text"></span>
	</div>
    <form id="add-supplier-form" method="post">
        <div class="supplier-form-container">
            <div class="supplier-row">
                <!-- Left Side -->
                <div class="supplier-col">

                    <div class="supplier-field">
                        <label>Supplier Name<span style="color:red">*</span></label>
                        <input type="text" name="supplier_name" id="supplier_name" required>
                    </div>

                    <div class="supplier-field">
                        <label>Mobile</label>
                        <input type="tel" name="mobile" placeholder="+1234567890">
                    </div>

                    <div class="supplier-field">
                        <label>Email</label>
                        <input type="email" name="email">
                    </div>

                    <div class="supplier-field">
                        <label>Phone</label>
                        <input type="text" name="phone">
                    </div>

                    <div class="supplier-field">
                        <label>GST Number</label>
                        <input type="text" name="gst_number">
                    </div>

                    <div class="supplier-field">
                        <label>Tax Number</label>
                        <input type="text" name="tax_number">
                    </div>
                </div>

                <!-- Right Side -->
                <div class="supplier-col">

                    <div class="supplier-field">
                        <label>Opening Balance</label>
                        <input type="number" step="0.01" name="opening_balance">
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
                        <input type="text" name="city">
                    </div>

                    <div class="supplier-field">
                        <label>Postcode</label>
                        <input type="text" name="postcode">
                    </div>

                    <div class="supplier-field">
                        <label>Address</label>
                        <textarea name="address" rows="2"></textarea>
                    </div>
                </div>
            </div>
			
        </div>
		<hr />
		<div class="form-buttons">
			<button type="submit" class="button button-green">Save</button>
			<a href="<?php echo admin_url( 'admin.php?page=orabooks-view-suppliers' ); ?>" class="button">Back to List</a>
			<button type="button" id="close-btn" class="button button-orange">Close</button>
		</div>
        <?php wp_nonce_field('add_supplier_nonce_action', 'add_supplier_nonce'); ?>
    </form>
</div>
<!-- Load Country + Google API -->
<script>
jQuery(document).ready(function($) {
	var ajaxurl = ajax_object.ajax_url; // ✅ Add this line at the top
    // ajax_object.ajax_url will be set from PHP (see step 2)
    $('#add-supplier-form').on('submit', function(e) {
        e.preventDefault();
        let formData = $(this).serialize();
        $.post(ajax_object.ajax_url, formData + '&action=insert_supplier', function(response) {
            // console.log('Response:', response);
            if (response.success){
                // Show success message
                $('#success-text').text('Supplier added successfully!');
                $('#success-message').show();
                
                // Reset form
                $('#add-supplier-form')[0].reset();
                
                // Scroll to top to show message
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                
                // Reload page after 2 seconds
                setTimeout(function() {
                    location.reload();
                }, 2000);
            }else{
                alert(response.data || 'Insert failed.');
            }
        },'json').fail(function(xhr) {
            alert('AJAX error: ' + xhr.statusText);
            // console.log('AJAX failed:', xhr.responseText);
        });
    });
});
</script>
<script>
	
	document.addEventListener('DOMContentLoaded', function() {
		const countrySelect = document.getElementById('country');
		const stateSelect   = document.getElementById('state');
		
		// 1️⃣ Load all countries
		fetch('https://restcountries.com/v3.1/all?fields=name')
			.then(res => res.json())
			.then(data => {
				const sorted = data.sort((a,b)=>a.name.common.localeCompare(b.name.common));
				countrySelect.innerHTML = '<option value="">Select Country</option>';
				sorted.forEach(c => {
					const opt = document.createElement('option');
					opt.value = c.name.common;
					opt.textContent = c.name.common;
					countrySelect.appendChild(opt);
				});
			})
			.catch(err => {
				console.error(err);
				countrySelect.innerHTML = '<option value="">Error loading countries</option>';
			});
		
		// 2️⃣ When country changes → Load states
		countrySelect.addEventListener('change', function() {
			const selectedCountry = this.value;
			// console.log(stateSelect);
			stateSelect.innerHTML = '<option>Loading states...</option>';
			
			if (!selectedCountry) {
				stateSelect.innerHTML = '<option value="">Select a country first</option>';
				return;
			}
			
			fetch('https://countriesnow.space/api/v0.1/countries/states', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({ country: selectedCountry })
			})
			.then(res => res.json())
			.then(data => {
				if (data && data.data && data.data.states && data.data.states.length) {
					stateSelect.innerHTML = '<option value="">Select State</option>';
					data.data.states.forEach(st => {
						const opt = document.createElement('option');
						opt.value = st.name;
						opt.textContent = st.name;
						stateSelect.appendChild(opt);
					});
				} else {
					stateSelect.innerHTML = '<option value="">No states found</option>';
				}
			})
			.catch(err => {
				console.error(err);
				stateSelect.innerHTML = '<option value="">Failed to load states</option>';
			});
		});
	});
	
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_API_KEY&libraries=places&callback=initAutocomplete" async defer></script>
<?php
      }
  }
