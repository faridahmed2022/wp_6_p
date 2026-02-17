<div class="modal fade " id="variant-modal" tabindex='-1'>
                <form class='' id='variant-form'>
                <div class="modal-dialog modal-sm">
                  <div class="modal-content">
                    <div class="modal-header header-custom">
                      <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <label aria-hidden="true">&times;</label></button>
                      <h4 class="modal-title text-center">Add Variant</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="box-body">
                              <div class="form-group">
                                <label for="variant">Variant*</label>
                                <label id="variant_msg" class="text-danger text-right pull-right"></label>
                                <input type="text" class="form-control " id="variant" name="variant" placeholder="" >
                              </div>
                            </div>
                          </div>
                          <div class="col-md-12">
                            <div class="box-body">
                              <div class="form-group">
                                <label for="description">Description</label>
                                <label id="description_msg" class="text-danger text-right pull-right"></label>
                                <textarea type="text" class="form-control" id="description" name="description" placeholder="" ></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                      <input type="hidden" name="store_id" value="">
                      <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
                      <button type="button" class="btn btn-primary add_variant">Save</button>
                    </div>
                  </div>
                  <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
                </form>
              </div>
              <!-- /.modal -->