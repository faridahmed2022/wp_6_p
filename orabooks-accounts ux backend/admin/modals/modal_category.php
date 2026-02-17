<div class="modal fade" id="category_modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="category_form">
        <div class="modal-body">
          <div class="mb-3">
            <label for="unit_name" class="form-label">Category Name *</label>
            <input type="text" class="form-control" id="category_name" name="category_name" required>
            <span id="category_name_msg" class="text-danger small"></span>
          </div>
          <div class="mb-3">
            <label for="unit_description" class="form-label">Description</label>
            <textarea class="form-control" id="catdescription" name="description"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="save_category">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
              <!-- /.modal -->
<script>
  jQuery(document).ready(function($){

    $('#save_category').on('click', function(e){
        e.preventDefault();
      
        var category_name = $('#category_name').val();
        var catdescription = $('#catdescription').val();

        if(category_name.trim() === ''){
            $('#category_name_msg').text('Category Name is required').show();
            return;
        }
        
        var data = {
            action: 'save_category', // WordPress AJAX hook
            category_name: category_name,
            catdescription: catdescription,
            security: '<?php echo wp_create_nonce("category_nonce"); ?>'
        };

        $.post('<?php echo admin_url("admin-ajax.php"); ?>', data, function(response){
            if(response.success){
                // Close the modal
                var modalEl = document.getElementById('category_modal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                alert('Category inserted seccessfully.');
                modal.hide();

                // Clear form
                $('#category_form')[0].reset();
                $('#category_name_msg').hide();

                // Append new unit to select box
                $('#category_id').append(`<option value="${response.data.id}" selected>${response.data.category_name}</option>`);
            } else {
                $('#category_name_msg').text(response.data).show();
            }
        }, 'json');
    });

  });

</script>