<div class="modal fade" id="brand_modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Brand</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="brand_form">
        <div class="modal-body">
          <div class="mb-3">
            <label for="unit_name" class="form-label">Brand Name *</label>
            <input type="text" class="form-control" id="brand_name" name="brand_name" required>
            <span id="brand_name_msg" class="text-danger small"></span>
          </div>
          <div class="mb-3">
            <label for="unit_description" class="form-label">Description</label>
            <textarea class="form-control" id="brand_description" name="description"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="save_brand">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
              <!-- /.modal -->
<script>
  jQuery(document).ready(function($){

    $('#save_brand').on('click', function(e){
        e.preventDefault();
      
        var brand_name = $('#brand_name').val();
        var description = $('#brand_description').val();

        if(brand_name.trim() === ''){
            $('#brand_name_msg').text('Brand Name is required').show();
            return;
        }

        var data = {
            action: 'save_brand', // WordPress AJAX hook
            brand_name: brand_name,
            description: description,
            security: '<?php echo wp_create_nonce("brand_nonce"); ?>'
        };

        $.post('<?php echo admin_url("admin-ajax.php"); ?>', data, function(response){
            if(response.success){
                // Close the modal
                var modalEl = document.getElementById('brand_modal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                alert('Brand inserted seccessfully.');
                modal.hide();

                // Clear form
                $('#brand_form')[0].reset();
                $('#brand_name_msg').hide();

                // Append new unit to select box
                $('#brand_id').append(`<option value="${response.data.id}" selected>${response.data.brand_name}</option>`);
            } else {
                $('#brand_name_msg').text(response.data).show();
            }
        }, 'json');
    });

  });

</script>