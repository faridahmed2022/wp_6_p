<div class="modal fade" id="tax_modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Tax</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="tax_form">
        <div class="modal-body">
          <div class="mb-3">
            <label for="unit_name" class="form-label">Tax Name *</label>
            <input type="text" class="form-control" id="tax_name" name="tax_name" required>
            <span id="tax_name_msg" class="text-danger small"></span>
          </div>
          <div class="mb-3">
            <label for="unit_description" class="form-label">Tax Percentage*</label>
            <input type="text" class="form-control only_currency" id="tax_percent" name="tax_percent" placeholder="0.00" >
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="save_tax">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
              <!-- /.modal -->
<script>
  jQuery(document).ready(function($){

    $('#save_tax').on('click', function(e){
        e.preventDefault();
      
        var tax_name = $('#tax_name').val();
        var tax_percent = $('#tax_percent').val();

        if(tax_name.trim() === ''){
            $('#tax_name_msg').text('Tax Name is required').show();
            return;
        }
        
        var data = {
            action: 'save_tax', // WordPress AJAX hook
            tax_name: tax_name,
            tax_percent: tax_percent,
            security: '<?php echo wp_create_nonce("tax_nonce"); ?>'
        };

        $.post('<?php echo admin_url("admin-ajax.php"); ?>', data, function(response){
            if(response.success){
                // Close the modal
                var modalEl = document.getElementById('tax_modal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                alert('Tax inserted seccessfully.');
                modal.hide();

                // Clear form
                $('#tax_form')[0].reset();
                $('#tax_name_msg').hide();

                // Append new unit to select box
                $('#tax_id').append(`<option value="${response.data.id}" selected>${response.data.tax_name}</option>`);
            } else {
                $('#tax_name_msg').text(response.data).show();
            }
        }, 'json');
    });

  });

</script>