<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('current_stock'); ?></li>
	</ol>
</div>
<div class="">
	<div class="main-container">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body">
					<div id="product-table">
						<div class="table-responsive">
							  <div class="d-flex justify-content-between align-items-center mb-3">
								<!-- Export and Upload Buttons -->
								<div>
                                    <a href="<?= site_url('ProductController/download_stock_csv') ?>" class="btn btn-success mb-1">Export CSV</a>
									<a href="javascript:void(0);" data-toggle="modal" data-target="#uploadStockCSVModal" class="btn btn-primary mb-1 ml-2">
										<i class="fa fa-upload"></i> Bulk Upload Stock
									</a>
									<a href="<?php echo base_url('ProductController/download_stock_sample_csv'); ?>" class="btn btn-secondary mb-1 ml-2" title="Download sample CSV for bulk stock upload">
										<i class="fa fa-download"></i> Sample CSV
									</a>
								</div>
								<!-- Search Box with Icons -->
                                <div class="search-container" style="position: relative; width: 350px;">
                                    <input type="text" id="searchInputProductNew"
                                           placeholder="Search in list"
                                           value="<?= $this->input->get('search') ?>"
                                           style="width: 100%; padding-right: 70px;"
                                           onkeydown="if(event.key === 'Enter'){ doSearch(); }">
                                    <!-- Search icon -->
                                    <span onclick="doSearch()" title="Search"
                                          style="position: absolute; right: 40px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #007bff;">
                                        <i class="fa fa-search"></i>
                                    </span>
                                    <!-- Reset icon -->
                                    <span onclick="clearSearch()" title="Clear search"
                                          style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: red;">
                                        <i class="fa fa-times"></i>
                                    </span>
                                </div>
							  </div> 
							  <div id="stock-container11">
								<?php $this->load->view('products/product_rows', [
									'products' => $products, 
									'pagination_links' => isset($pagination_links) ? $pagination_links : '',
									'total_rows' => isset($total_rows) ? $total_rows : 0
								]); ?>
							  </div>
						</div>
					</div>

					<div class="modal fade" id="deleteproductmodal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title" id="deleteModalLabel">Delete Product</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span>
									</button>
								</div>
                                <div class="modal-body">
                                    <div class="alert alert-danger mb-3">
                                        <i class="fa fa-exclamation-triangle"></i> This will permanently delete the product and related data. This action cannot be undone.
                                    </div>
                                    <ul class="mb-3 pl-3">
                                        <li>Product information</li>
                                        <li>Stock records</li>
                                        <li>Barcode data</li>
                                        <li>Stock requests</li>
                                    </ul>
                                    <p class="mb-0 font-weight-bold">Are you sure you want to delete this product?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-danger" id="confirmDeleteproduct">Yes, Delete Product</button>
                                </div>
							</div>
						</div>
					</div>

					<!-- Bulk Upload Stock Modal -->
					<div class="modal fade" id="uploadStockCSVModal" tabindex="-1" role="dialog" aria-labelledby="uploadStockCSVModalLabel" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title" id="uploadStockCSVModalLabel">
										<i class="fa fa-upload"></i> Bulk Upload Stock
									</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<div id="stockUploadStatus"></div>

									<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
										<div class="form-group">
								<?php $isCustomerUser = (method_exists($this->users_model, 'isCustomUser') ? $this->users_model->isCustomUser($this->session->userdata('userid')) : false); ?>
								<?php if (!$isCustomerUser) { ?>
									<label><?php echo $this->lang->line('select_customer'); ?></label>
									<div class="d-flex">
										<select class="form-control select2" name="stock_customer_id" id="stockCustomerSelect" required>
											<option value=""><?php echo $this->lang->line('select_customer'); ?></option>
											<?php if ($customers) { foreach ($customers as $customer) { echo '<option value="' . $customer->id . '">' . decodeHtmlEntity(trim($customer->fullName)) . ' (' . $customer->username . ')</option>'; } } ?>
										</select>
									</div>
								<?php } else { ?>
									<input type="hidden" id="stockCustomerSelectHidden" value="<?php echo (int)$this->session->userdata('userid'); ?>">
								<?php } ?>
										</div>
									</div>

									<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
										<div class="form-group">
											<label for="stock_csv_file">Select CSV File</label>
											<input type="file" name="stock_csv_file" id="stock_csv_file" accept=".csv" class="form-control" required>
											<small class="form-text text-muted">Upload a CSV file with stock data to update inventory</small>
										</div>
									</div>

								</div>
								<div class="modal-footer">
									<button id="stockCsvSubmitBtn" class="btn btn-primary" type="button">
										<span class="btn-text">Upload Stock</span>
										<span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
									</button>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
								</div>
							</div>
						</div>
					</div>

					<!-- Edit Product Modal -->
					<div class="modal fade" id="editProductModal" tabindex="-1" role="dialog" aria-labelledby="editProductModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-lg" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title" id="editProductModalLabel">
										<i class="fa fa-edit"></i> Edit Product Details
									</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<form id="editProductForm">
										<input type="hidden" id="editProductId" name="product_id">
										<div class="row">
											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
												<div class="form-group">
													<label for="editDescription"><?php echo $this->lang->line('description'); ?></label>
													<textarea class="form-control" id="editDescription" name="description" rows="3" placeholder="<?php echo $this->lang->line('description'); ?>"></textarea>
												</div>
											</div>
											<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
												<div class="form-group">
													<label for="editCategory"><?php echo $this->lang->line('category'); ?></label>
													<input type="text" class="form-control" id="editCategory" name="category" placeholder="<?php echo $this->lang->line('category'); ?>">
													<small class="form-text text-muted">Type to search or select from existing categories</small>
													<div id="categorySuggestions" class="dropdown-menu" style="display: none; width: 100%; max-height: 200px; overflow-y: auto;"></div>
												</div>
											</div>
											<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
												<div class="form-group">
													<label for="editSubCategory"><?php echo $this->lang->line('sub_category'); ?></label>
													<input type="text" class="form-control" id="editSubCategory" name="sub_category" placeholder="<?php echo $this->lang->line('sub_category'); ?>">
													<small class="form-text text-muted">Type to search or select from existing sub-categories</small>
													<div id="subCategorySuggestions" class="dropdown-menu" style="display: none; width: 100%; max-height: 200px; overflow-y: auto;"></div>
												</div>
											</div>
										</div>
									</form>
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
									<button type="button" class="btn btn-primary" id="saveProductEdit">
										<span class="btn-text">Save Changes</span>
										<span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
	.pagination {
		align-items: center;
		justify-content: right;
		font-size: 15px;
	}

	.new-pag-sta .page-link {
		padding: 0 3px;
	}

	.new-pag-sta .pagination .page-item .page-link:hover {
		background: transparent;
	}

	.new-pag-sta .pagination .page-item .page-link:hover a {
		text-decoration: none;
	}

	.new-pag-sta .page-link {
		padding-top: 0;
		padding-bottom: 0;
	}

	.new-pag-sta .page-item.active .page-link {
		padding: 5px 7px;
	}

	.new-pag-sta a:last-child,
	.pagination a:first-child { 
		color: #2e323c;
		padding: 7px 9px;
		text-decoration: none;
	}
  
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function doSearch() {
    let searchValue = document.getElementById('searchInputProductNew').value;
    window.location.href = '<?= site_url('products/stock') ?>' + '?search=' + encodeURIComponent(searchValue);
}

function clearSearch() {
    document.getElementById('searchInputProductNew').value = '';
    window.location.href = '<?= site_url('products/stock') ?>';
}

// Bulk Stock Upload functionality
$(document).ready(function() {
    // Initialize Select2 only if dropdown exists (admin/staff)
    if ($('#stockCustomerSelect').length) {
        $('#stockCustomerSelect').select2({
            placeholder: '<?php echo $this->lang->line('select_customer'); ?>',
            allowClear: true
        });
    }
    $('#stockCsvSubmitBtn').on('click', function(e) {
        e.preventDefault();

        const $btn = $(this);
        const $status = $('#stockUploadStatus');
        const csvFile = $('#stock_csv_file').prop('files')[0];
        const customerId = ($('#stockCustomerSelect').length ? $('#stockCustomerSelect').val() : $('#stockCustomerSelectHidden').val());

        // Validation
        if (!customerId) {
            $status.html('<div class="alert alert-danger">Please select a customer first.</div>');
            return false;
        }

        if (!csvFile) {
            $status.html('<div class="alert alert-danger">Please select a CSV file.</div>');
            return false;
        }

        const ext = csvFile.name.split('.').pop().toLowerCase();
        if (ext !== 'csv') {
            $status.html('<div class="alert alert-danger">Only CSV files are allowed.</div>');
            $('#stock_csv_file').val('');
            return false;
        }

        // Helper function to set button state
        const setButtonState = (disabled, text = 'Upload Stock', showSpinner = false) => {
            $btn.prop('disabled', disabled);
            $btn.find('.btn-text').text(text);
            showSpinner ? $btn.find('.spinner-border').removeClass('d-none') :
                $btn.find('.spinner-border').addClass('d-none');
        };

        // Prepare form data
        const formData = new FormData();
        formData.append('stock_csv_file', csvFile);
        formData.append('customer_id', customerId);

        // AJAX upload
        $.ajax({
            url: '<?= base_url("ProductController/uploadStockCsv") ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $status.html('<div class="alert alert-info">Uploading and processing stock data...</div>');
                setButtonState(true, 'Uploading...', true);
            },
            success: function(response) {
                try {
                    const result = (typeof response === 'string') ? JSON.parse(response) : response;
                    const isSuccess = !!(result && result.success === true);
                    const msg = result && result.message ? result.message : (isSuccess ? 'Stock updated successfully!' : 'Stock upload failed!');

                    $status.html('<div class="alert ' + (isSuccess ? 'alert-success' : 'alert-danger') + '">' + msg + '</div>');

                    if (isSuccess) {
                        setTimeout(() => { window.location.reload(); }, 1500);
                    } else {
                        setButtonState(false);
                    }
                } catch (e) {
                    $status.html('<div class="alert alert-danger">Error processing response. Please try again.</div>');
                    setButtonState(false);
                }
            },
            error: function(xhr, status, error) {
                console.error('Upload error:', error);
                $status.html('<div class="alert alert-danger">Upload failed: ' + error + '</div>');
                setButtonState(false);
            }
        });
    });

    // Edit Product Modal functionality
    let categories = [];
    let subCategories = [];

    // Load categories and subcategories on page load
    $.ajax({
        url: '<?php echo base_url('product/getCategoriesAndSubcategories'); ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                categories = response.categories || [];
                subCategories = response.subCategories || [];
            }
        }
    });

    // Handle edit button click
    $('#editProductModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const productId = button.data('product-id');
        const description = button.data('description');
        const category = button.data('category');
        const subcategory = button.data('subcategory');

        $('#editProductId').val(productId);
        $('#editDescription').val(description);
        $('#editCategory').val(category);
        $('#editSubCategory').val(subcategory);
    });

    // Category autocomplete
    $('#editCategory').on('input', function() {
        const query = $(this).val().toLowerCase();
        const suggestions = $('#categorySuggestions');
        
        if (query.length < 1) {
            suggestions.hide();
            return;
        }

        const filtered = categories.filter(cat => 
            cat.category_name.toLowerCase().includes(query)
        );

        if (filtered.length > 0) {
            let html = '';
            filtered.forEach(cat => {
                html += `<div class="dropdown-item" style="cursor: pointer;">${cat.category_name}</div>`;
            });
            suggestions.html(html).show();
        } else {
            suggestions.hide();
        }
    });

    // Sub-category autocomplete
    $('#editSubCategory').on('input', function() {
        const query = $(this).val().toLowerCase();
        const suggestions = $('#subCategorySuggestions');
        
        if (query.length < 1) {
            suggestions.hide();
            return;
        }

        const filtered = subCategories.filter(sub => 
            sub.sub_category_name.toLowerCase().includes(query)
        );

        if (filtered.length > 0) {
            let html = '';
            filtered.forEach(sub => {
                html += `<div class="dropdown-item" style="cursor: pointer;">${sub.sub_category_name}</div>`;
            });
            suggestions.html(html).show();
        } else {
            suggestions.hide();
        }
    });

    // Handle suggestion clicks
    $(document).on('click', '#categorySuggestions .dropdown-item', function() {
        $('#editCategory').val($(this).text());
        $('#categorySuggestions').hide();
    });

    $(document).on('click', '#subCategorySuggestions .dropdown-item', function() {
        $('#editSubCategory').val($(this).text());
        $('#subCategorySuggestions').hide();
    });

    // Hide suggestions when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#editCategory, #categorySuggestions').length) {
            $('#categorySuggestions').hide();
        }
        if (!$(e.target).closest('#editSubCategory, #subCategorySuggestions').length) {
            $('#subCategorySuggestions').hide();
        }
    });

    // Save product edit
    $('#saveProductEdit').on('click', function() {
        const $btn = $(this);
        const $btnText = $btn.find('.btn-text');
        const $spinner = $btn.find('.spinner-border');
        
        const formData = {
            product_id: $('#editProductId').val(),
            description: $('#editDescription').val(),
            category: $('#editCategory').val(),
            sub_category: $('#editSubCategory').val()
        };

        $btn.prop('disabled', true);
        $btnText.addClass('d-none');
        $spinner.removeClass('d-none');

        $.ajax({
            url: '<?php echo base_url('product/updateProductDetails'); ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#editProductModal').modal('hide');
                    // Show success message
                    alert('Product details updated successfully!');
                    // Reload the page to show updated data
                    window.location.reload();
                } else {
                    alert('Error: ' + (response.message || 'Failed to update product details'));
                }
            },
            error: function(xhr, status, error) {
                alert('Error updating product: ' + error);
            },
            complete: function() {
                $btn.prop('disabled', false);
                $btnText.removeClass('d-none');
                $spinner.addClass('d-none');
            }
        });
    });

    // Delete Product functionality
    let productIdToDelete = null;

    // Handle delete button click in modal
    $('#deleteproductmodal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        productIdToDelete = button.data('id');
    });

    $('#confirmDeleteproduct').on('click', function() {
        if (!productIdToDelete) {
            alert('Product ID not found');
            return;
        }

        // Show loading state
        const $btn = $(this);
        const originalText = $btn.text();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Deleting...');

        $.ajax({
            url: '<?php echo base_url("product/delete_product"); ?>',
            type: 'GET',
            data: { productid: productIdToDelete },
            success: function(response) {
                // Close modal
                $('#deleteproductmodal').modal('hide');

                // Show success message
                Swal.fire({
                    title: 'Deleted!',
                    text: 'Product has been deleted successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    // Reload the page to show updated data
                    window.location.reload();
                });
            },
            error: function(xhr, status, error) {
                console.error('Delete error:', error);
                $('#deleteproductmodal').modal('hide');

                Swal.fire({
                    title: 'Error!',
                    text: 'Failed to delete product. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
                // Reset button state
                $btn.prop('disabled', false).text(originalText);
                productIdToDelete = null;
            }
        });
    });
});
</script>
