						<!--##### MODALS -->
						<!-- ADD NEW CATEGORY -->
						<div class="modal fade" id="addNewCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addNewCategoryModal"
						    aria-hidden="true">
						    <div class="modal-dialog modal-dialog-centered" role="document">
						        <div class="modal-content">
						            <div class="modal-header">
						                <h5 class="modal-title" id="exampleModalCenterTitle">
						                    <?php echo $this->lang->line('add_new_category'); ?></h5>
						                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
						                        aria-hidden="true">&times;</span></button>
						            </div>
						            <div class="modal-body">
						                <div class="row ">
						                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						                        <div class="form-group form-group-sm">
						                            <label> <?php echo $this->lang->line('category_name'); ?></label>
						                            <input type="text" name="newProduct_categoryName" id="newProduct_categoryName"
						                                Placeholder="<?php echo $this->lang->line('category_name'); ?>"
						                                class="form-control form-control-sm" value="" Required>
						                        </div>
						                    </div>
						                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						                        <div class="form-group">
						                            <label><?php echo $this->lang->line('category_description'); ?></label>
						                            <input type="text" name="newProduct_categoryDescription"
						                                id="newProduct_categoryDescription"
						                                Placeholder="<?php echo $this->lang->line('category_description'); ?>"
						                                class="form-control form-control-sm" value="">
						                        </div>
						                    </div>
						                </div>
						            </div>
						            <div class="modal-footer">
						                <button type="button" class="btn btn-secondary  btn-sm"
						                    data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
						                <button type="button" id="newProduct_saveCategory"
						                    class="btn btn-info btn-sm"><?php echo $this->lang->line('save_category'); ?></button>
						            </div>
						        </div>
						    </div>
						</div>

						<!-- ADD NEW sub CATEGORY -->
						<div class="modal fade" id="addNewsubCategoryModal" tabindex="-1" role="dialog"
						    aria-labelledby="addNewsubCategoryModal" aria-hidden="true">
						    <div class="modal-dialog modal-dialog-centered" role="document">
						        <div class="modal-content">
						            <div class="modal-header">
						                <h5 class="modal-title" id="exampleModalCenterTitle">
						                    <?php echo $this->lang->line('add_new_subcategory'); ?></h5>
						                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
						                        aria-hidden="true">&times;</span></button>
						            </div>
						            <form id="addSubCategoryForm">
						                <div class="modal-body">
						                    <input type="hidden" id="category_id_append_data">
						                    <div class="row">
						                        <div class="col-12">
						                            <div class="form-group">
						                                <label>Category Name</label>
						                                <select class="form-control select2" name="productCategory"
						                                    id="modalProductCategory" required>
						                                    <option value="">Select Category</option>
						                                    <?php $categories = $this->global_model->RetreiveData('product_categories', '', 'category_id');
															foreach ($categories as $category) { ?>
						                                    <option value="<?= $category->category_id; ?>">
						                                        <?= $category->category_name; ?></option>
						                                    <?php } ?>
						                                </select>
						                            </div>
						                        </div>
						                        <div class="col-12">
						                            <div class="form-group">
						                                <label>Sub Category Name</label>
						                                <input type="text" name="new_sub_category" id="new_sub_category"
						                                    class="form-control" placeholder="Enter subcategory name">
						                            </div>
						                        </div>
						                    </div>
						                </div>
						                <div class="modal-footer">
						                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
						                    <button type="submit" id="newProduct_savesubCategory" class="btn btn-info btn-sm">Save
						                        Category</button>
						                </div>
						            </form>
						        </div>
						    </div>
						</div>

						<div class="modal fade" id="addnewdepartment" tabindex="-1" role="dialog" aria-labelledby="addnewdepartment"
						    aria-hidden="true">
						    <div class="modal-dialog modal-dialog-centered" role="document">
						        <div class="modal-content">
						            <div class="modal-header">
						                <h5 class="modal-title" id="exampleModalCenterTitle">
						                    <?php echo $this->lang->line('add_department'); ?></h5>
						                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
						                        aria-hidden="true">&times;</span></button>
						            </div>
						            <form>
						                <div class="modal-body">
						                    <div class="row ">
						                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						                            <div class="form-group form-group-sm">
						                                <label> <?php echo $this->lang->line('department_name'); ?></label>
						                                <input type="text" name="department_name" id="department_name"
						                                    Placeholder="<?php echo $this->lang->line('department_name'); ?>"
						                                    class="form-control form-control-sm" value="">
						                            </div>
						                        </div>
						                    </div>
						                </div>
						                <div class="modal-footer">
						                    <button type="button" class="btn btn-secondary  btn-sm"
						                        data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
						                    <button type="button" id="newdepartment_add"
						                        class="btn btn-info btn-sm"><?php echo $this->lang->line('save_department'); ?></button>
						                </div>
						            </form>
						        </div>
						    </div>
						</div>

						<!-- Main Footer -->
						<div class="card bg-white footer-div small">
						    <div class="card-body" style="height: 40px; padding: 12px !important;">
						        <div class="pull-left">
						            <strong><?php echo $this->lang->line('copyrights'); ?> &copy; <?php echo date('Y'); ?> <a
						                    href="#"><?php echo $applicationRow->long_name; ?></a></strong>.
						            <?php echo $this->lang->line('all_rights_reserved'); ?>.
						        </div>
						        <div class="pull-right mr-2">
						            <b><?php echo $applicationRow->short_name; ?>
						        </div>
						    </div>
						</div>
						</div>
						</div>
						</div>
						</div>

						<!-- JQUERY & BOOTSTRAP -->
						<script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/js/bootstrap.bundle.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/js/moment.js"></script>
						<!-- JQUERY REDIRECT -->
						<script src="<?php echo base_url(); ?>assets/js/jquery.redirect.js"></script>
						<!-- Slimscroll JS -->
						<script src="<?php echo base_url(); ?>assets/plugins/slimscroll/slimscroll.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/slimscroll/custom-scrollbar.js"></script>

						<?php
						$getSeg = $this->uri->segment(1);
						$segArr = ['home', 'storage'];

						if (!in_array($getSeg, $segArr)) { ?>

						<script src="<?= base_url('lang-vars-js') ?>"></script>
						<!-- Data Tables -->
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/dataTables.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/dataTables.bootstrap.min.js"></script>

						<!-- Download / CSV / Copy / Print -->
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/buttons.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/jszip.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/pdfmake.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/vfs_fonts.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/html5.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/buttons.print.min.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/custom/custom-datatables.js"></script>
						<script src="<?php echo base_url(); ?>assets/plugins/datatables/custom/fixedHeader.js"></script>

						<?php } ?>
						<!-- Select2 -->
						<script src="<?php echo base_url(); ?>assets/plugins/select2/js/select2.full.min.js"></script>

						<!-- Sweet Alert -->
						<script src="<?php echo base_url(); ?>assets/plugins/sweetalert2/sweetalert2.min.js"></script>

						<!-- Toastr -->
						<script src="<?php echo base_url(); ?>assets/plugins/toastr/toastr.min.js"></script>
						<!-- Main JS -->
						<script src="<?php echo base_url(); ?>assets/js/scripts.js"></script>
						<!-- Stepwizard JS -->
						<script src="<?php echo base_url(); ?>assets/js/stepwizard.js"></script>
						<!-- UPLOAD -->
						<script src="<?php echo base_url(); ?>assets/js/uploadfile.js"></script>

						<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>

						<script>
var base_url = '<?php echo base_url() ?>';

document.addEventListener("DOMContentLoaded", function() {
    let today = new Date().toISOString().split('T')[0];

    // Set default current date for empty date inputs
    document.querySelectorAll("input[type='date']").forEach(input => {
        // Only set default if the input is empty and not readonly
        if (!input.value && !input.hasAttribute('readonly') && !input.hasAttribute('disabled')) {
            input.value = today;
        }

        // Set minimum date for inputs with min-today class
        if (input.classList.contains('min-today')) {
            input.setAttribute("min", today);
        }
    });
});
						</script>

						<script>
$(function() {
    // Function to hide success alert with slow fade out and upward movement
    function hideSuccessAlert() {
        setTimeout(function() {
            $('.alert.alert-success').animate({
                opacity: 0, // Fade out
                marginTop: "-20px" // Move upwards
            }, 1000, function() {
                $(this).hide(); // Completely hide after animation
            });
        }, 3000); // 3000ms = 3 seconds before starting the fade-out
    }

    // Call the function globally whenever the success alert is shown
    if ($('.alert.alert-success').length > 0) {
        hideSuccessAlert(); // Hide the alert after 3 seconds with animation
    }

    function hideDangerAlert() {
        setTimeout(function() {
            $('.alert.alert-danger').animate({
                opacity: 0, // Fade out
                marginTop: "-20px" // Move upwards
            }, 1000, function() {
                $(this).hide(); // Completely hide after animation
            });
        }, 3000); // 3000ms = 3 seconds before starting the fade-out
    }

    // Call the function globally whenever the success alert is shown
    if ($('.alert.alert-danger').length > 0) {
        hideDangerAlert(); // Hide the alert after 3 seconds with animation
    }

    // Call the function globally whenever the success alert is shown
    if ($('.alert.alert-warning').length > 0) {
        setTimeout(function() {
            $('.alert.alert-warning').animate({
                opacity: 0, // Fade out
                marginTop: "-20px" // Move upwards
            }, 1000, function() {
                $(this).hide(); // Completely hide after animation
            });
        }, 3000); // Hide the alert after 3 seconds with animation
    }
});
						</script>
						<!-- Modal -->
						<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
						    <div class="modal-dialog modal-dialog-centered modal-lg">
						        <div class="modal-content bg-transparent border-0 d-flex justify-content-center">
						            <div class="modal-body p-0 position-relative text-center mx-auto" style="width:fit-content">
						                <button type="button" class="close position-absolute m-3" data-dismiss="modal" aria-label="Close"
						                    style="top: -46px; right: -18px;">
						                    <span aria-hidden="true">&times;</span>
						                </button>
						                <img id="modalImage" src="" class="img-fluid" alt="Preview" style="max-height: 80vh;">
						            </div>
						        </div>
						    </div>
						</div>

						<script>
$(document).ready(function() {
    $('body').on('click', '.img-zoom', function() {
        var fullSrc = $(this).find('img').attr('src'); // ✅ Only get the child image of clicked .row-img
        $('#modalImage').attr('src', fullSrc); // Set in modal
        var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
        myModal.show();
    });
});
						</script>

						</body>

						</html>