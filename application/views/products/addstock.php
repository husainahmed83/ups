	<div class="page-header">
	    <ol class="breadcrumb">
	        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
	        <li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
	        <li class="breadcrumb-item active"><?php echo $this->lang->line('add_stock'); ?></li>
	    </ol>

	</div>
	<div class="main-container">
	    <div class="card">
	        <div class="row card-body">
	            <div class="col-lg-12 text-right mb-3">
	                <a href="javascript:void(0);" data-toggle="modal" data-target="#uploadStockCSVModal" class="btn btn-primary mb-1">
	                    <i class="fa fa-upload"></i> Bulk Upload Stock
	                </a>
	                <a href="<?php echo base_url('ProductController/download_stock_sample_csv'); ?>" class="btn btn-secondary mb-1 ml-2" title="Download sample CSV for bulk stock upload">
	                    <i class="fa fa-download"></i> Sample CSV
	                </a>
	            </div>

	            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
	                <?php
					if ($this->session->flashdata('addStockSuccess')) {
						echo $this->session->flashdata('addStockSuccess');
					}
					if ($this->session->flashdata('addStockWarning')) {
						echo $this->session->flashdata('addStockWarning');
					}
					if ($this->session->flashdata('addStockError')) {
						echo $this->session->flashdata('addStockError');
					}
					$data = '';
					if ($this->session->flashdata('data')) {
						$data = $this->session->flashdata('data');
					}
					?>

	                <div class="card m-2">
	                    <div class="card-header bg-dark opacity-3">
	                        <span class="card-title text-white"><?php echo $this->lang->line('select_product'); ?></span>
	                    </div>
	                    <div class="card-body border border-gray">
	                        <div class="row">

	                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
	                                <div class="form-group">
	                                    <label>Users</label>
	                                    <div class="d-flex">
	                                        <select class="form-control select2" name="custCustomerstock" id="custCustomerstock"
	                                            required>
	                                            <option value=""><?php echo $this->lang->line('select_customer'); ?>
	                                            </option>
	                                            <?php
												$user_id = $this->session->userdata('userid');
												$matched = false;

												if ($customers) {
													foreach ($customers as $customer) {
														if ($user_id == $customer->id) {

															echo '<option value="' . $customer->id . '" selected>' . decodeHtmlEntity(trim($customer->fullName)) . ' (' . $customer->username . ') - Selected</option>';
															$matched = true;
															break;
														}
													}

													if (!$matched) {
														foreach ($customers as $customer) {
															echo '<option value="' . $customer->id . '">' . decodeHtmlEntity(trim($customer->fullName)) . ' (' . $customer->username . ')</option>';
														}
													}
												}
												?>

	                                        <!-- Debug button to test AJAX call -->
	                                        <button type="button" id="testProductsBtn" class="btn btn-sm btn-info ml-2 mt-2" style="display: none;">Test Products</button>
	                                        </select>
	                                    </div>
	                                </div>
	                            </div>

	                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
	                                <div class="form-group">
	                                    <label><?php echo $this->lang->line('product'); ?></label>
	                                    <div class="d-flex">

	                                        <select class="form-control select2" name="addStockProduct"
	                                            id="addStockProduct" required>
	                                            <option value=""><?php echo $this->lang->line('select_product'); ?>
	                                            </option>
	                                            <?php if (!empty($products)) {
	                                                foreach ($products as $product): ?>
	                                                <option value="<?= $product->product_id ?>">
	                                                    <?php 
	                                                    $sku = !empty(trim($product->sku_part_number)) ? trim($product->sku_part_number) : '';
	                                                    $description = !empty(trim($product->description)) ? ' - ' . substr(strip_tags(trim($product->description)), 0, 80) : '';
	                                                    if (!empty($sku)) {
	                                                        echo $sku . $description;
	                                                    } else if (!empty(trim($product->product_name))) {
	                                                        echo trim($product->product_name) . $description;
	                                                    }
	                                                    ?>
	                                                </option>
	                                            <?php endforeach;
	                                            } else {
	                                                echo '<option value="">No products available for current user</option>';
	                                            } ?>
	                                        </select>
	                                    </div>
	                                </div>
	                            </div>

	                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
	                                <div class="form-group">
	                                    <label><?php echo $this->lang->line('warehouse'); ?></label>
	                                    <select class="form-control select2" name="addStockWarehouse"
	                                        id="addStockWarehouse" READONLY>
	                                        <?php foreach ($destinations as $destination) { ?>
	                                        <option value="<?php echo $destination->id; ?>">
	                                            <?php echo decodeHtmlEntity($destination->warehouseName); ?></option>
	                                        <?php  } ?>
	                                    </select>
	                                </div>
	                            </div>

	                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
	                                <div class="form-group">
	                                    <label><?php echo $this->lang->line('sku_part_number'); ?></label>
	                                    <input type="text" name="sku_part_number" id="addStockSKU" value="<?php if ($data) {
																												echo $data['addStockBarcode'];
																											} ?>" class="form-control form-control-sm"
	                                        placeholder="<?php echo $this->lang->line('sku_part_number'); ?>" DISABLED>
	                                </div>
	                            </div>

	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>

	        <form method="post" action="<?php echo base_url('product/saveStock'); ?>">

	            <!-- <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 disabled-div disabled-bloc" id="addStockBloc"> -->
	            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" id="addStockBloc1">
	                <div class="card m-2">
	                    <div class="card-header bg-dark opacity-3">
	                        <h6 class="card-title text-white"><?php echo $this->lang->line('add_stock'); ?></h6>
	                    </div>
	                    <div class="card-body border border-gray">
	                        <div class="row">
	                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
	                                <div class="form-group">
	                                    <label><?php echo $this->lang->line('date'); ?></label>
	                                    <input type="date" class="form-control min-today" name="addStockDate"
	                                        id="addStockDate" value="<?php echo (new DateTime())->format('Y-m-d'); ?>"
	                                        REQUIRED>
	                                </div>
	                            </div>
	                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">

	                                <div class="form-group">
	                                    <label><?php echo $this->lang->line('serial_number'); ?></label>
	                                    <input type="text" name="addStockBarcode" id="addStockBarcode" value="<?php if ($data) { echo $data['addStockBarcode'];
																												} ?>" class="form-control form-control-sm"
	                                        placeholder="<?php echo $this->lang->line('serial_number'); ?>" start-id="<?php if ($data) {
																																																											echo $data['barcodeStartFrom'];
																																																										} ?>">
	                                </div>
	                            </div>

	                            <!-- Removed duplicate Product field beside Serial Number; keep hidden input for backend mapping -->
	                            <input type="hidden" id="hiddenSelectTwo" name="addStockProduct1">

	                        </div>

	                        <div class="row">
	                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
	                                <label><?php echo $this->lang->line('current_stock'); ?></label>
	                                <div class="input-group mb-2 mr-sm-2">
	                                    <input type="text" min="0" name="addStockCurrentStock" id="addStockCurrentStock"
	                                        value="" class="form-control"
	                                        placeholder="<?php echo $this->lang->line('stock'); ?>" READONLY>
	                                    <div class="input-group-prepend">
	                                        <div class="input-group-text"><?php echo $this->lang->line('units'); ?></div>
	                                    </div>
	                                </div>
	                            </div>

	                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
	                                <label><?php echo $this->lang->line('quantity'); ?></label>
	                                <div class="input-group mb-2 mr-sm-2">
	                                    <input type="number" min="0" name="addStockQty" id="addStockQty"
	                                        class="form-control" placeholder="<?php echo $this->lang->line('quantity'); ?>"
	                                        REQUIRED>
	                                    <div class="input-group-prepend">
	                                        <div class="input-group-text"><?php echo $this->lang->line('units'); ?></div>
	                                    </div>
	                                </div>
	                            </div>

	                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
	                                <label><?php echo $this->lang->line('reference'); ?></label><a tabindex="0"
	                                    role="button" data-toggle="popover" data-trigger="focus" data-placement="top"
	                                    title="<?php echo $this->lang->line('reference'); ?>"
	                                    data-content="<?php echo $this->lang->line('addstock_reference_help'); ?>"> <i
	                                        class="fa fa-question-circle text-warning"></i></a>
	                                <div class="form-group">
	                                    <input type="text" name="addStockReference" id="addStockReference" value="<?php if ($data) {
																														echo $data['reference'];
																													} ?>" class="form-control form-control-sm"
	                                        placeholder="<?php echo $this->lang->line('reference'); ?>">
	                                </div>
	                            </div>

	                        </div>
	                    </div>
	                </div>
	            </div>

	            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 disabled-div" id="barcode_div">
	                <div class="card m-2">
                    <div class="card-header bg-dark opacity-3">
                        <h6 class="card-title text-white"><?php echo $this->lang->line('serial_number'); ?>
                        </h6>
                    </div>

	                    <div class="card-body border border-gray">
	                        <div id="pagination" class="mb-4" style=" text-align: right;"></div>
	                        <div id="inputContainer" style="max-height: 400px; overflow-y: auto;"></div>
	                    </div>
	                </div>

	            </div>
	    </div>

	    <div class="row justify-content-center col-12 mb-3">
	        <button type="submit" name="saveProductStock" id="saveProductStock1"
	            class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mb-2"> <i class="fa fa-save"></i>
	            <?php echo $this->lang->line('save_stock'); ?> </button>
	    </div>

	    </form>

	</div>
	</div>
	</div>

	<div class="modal fade" id="uploadCSVModal" tabindex="-1" role="dialog" aria-labelledby="uploadCSVModalLabel"
	    aria-hidden="true">
	    <div class="modal-dialog" role="document">
	        <div class="modal-content">
	            <div class="modal-header">
	                <h5 class="modal-title" id="uploadCSVModalLabel"> <?php echo $this->lang->line('upload_csv'); ?> </h5>
	                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                    <span aria-hidden="true">&times;</span>
	                </button>
	            </div>

	            <!-- <form method="post" enctype="multipart/form-data" action="<?php echo base_url('ProductController/uploadcsvproduct'); ?>"> -->
	            <!-- <form id="uploadForm" method="post" enctype="multipart/form-data" action="<?= site_url('bulkimport/upload_csv') ?>"> -->

	            <div class="modal-body">

	                <div id="imgStatus"></div>
	                <div id="status"></div>

	                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
	                    <div class="form-group">
	                        <label><?php echo $this->lang->line('select_customer'); ?></label>
	                        <div class="d-flex">
	                            <select class="form-control select2" name="customer_id" id="custCustomerstock" required>
	                                <option value=""><?php echo $this->lang->line('select_customer'); ?>
	                                </option>
	                                <?php
									$user_id = $this->session->userdata('userid');
									$matched = false;
									echo $user_id;

									if ($customers) {
										foreach ($customers as $customer) {
											if ($user_id == $customer->id) {

												echo '<option value="' . $customer->id . '" selected>' . decodeHtmlEntity(trim($customer->fullName)) . ' (' . $customer->username . ') - Selected</option>';
												$matched = true;
												break;
											}
										}
										if (!$matched) {
											foreach ($customers as $customer) {
												echo '<option value="' . $customer->id . '">' . decodeHtmlEntity(trim($customer->fullName)) . ' (' . $customer->username . ')</option>';
											}
										}
									}
									?>
	                            </select>
	                        </div>
	                    </div>
	                </div>

	                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
	                    <div class="form-group">
	                        <label><?php echo $this->lang->line('upload_file'); ?></label>
	                        <div class="d-flex">
	                            <input type="file" name="uploadcsvpro" id="csv_file" accept=".csv" class="form-control"
	                                required>
	                        </div>
	                    </div>
	                </div>

	                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
	                    <div class="form-group">
	                        <label><?php echo $this->lang->line('product_images'); ?> <small>(Supports: JPG, PNG, JPEG (Max
	                                50 files) or Upload Images ZIP (Max 1GB))</small> </label>
	                        <label> <input type="radio" name="uploadType" value="file" checked class="uploadType"> Upload
	                            File </label> &nbsp; &nbsp;
	                        <label> <input type="radio" name="uploadType" value="zip" class="uploadType"> Upload ZIP
	                        </label>
	                        <div class="d-flex">
	                            <input type="file" class="form-control" name="productFile[]" multiple id="fileField">
	                            <input type="file" id="zip_file" accept=".zip" class="form-control" style="display:none">
	                        </div>

	                    </div>
	                </div>

	            </div>
	            <div class="modal-footer">
	                <!-- <button class="btn btn-primary" type="submit">Submit</button> -->
	                <button id="csvSubmitBtn" class="btn btn-primary" type="button">
	                    <span class="btn-text">Submit</span>
	                    <!-- hidden spinner -->
	                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
	                </button>
	                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
	            </div>
	            <!-- </form> -->
	        </div>
	    </div>
	</div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<!-- Add this to your head section -->
	<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.0/dist/browser-image-compression.min.js">
	</script>

	<script>
const ERROR_BARCODE = "<?= $this->lang->line('barcode_selected_not_found') ?>";

$(document).ready(function() {
    $('#csvSubmitBtn').on('click', async function(e) {
        e.preventDefault();

        // DOM elements and values
        const $btn = $(this);
        const $status = $('#status');
        const $imgStatus = $('#imgStatus');
        const $csvProgressBar = $('#csvProgressBar');
        const $imageProgressBar = $('#imageProgressBar');

        // Form data
        const zipFile = $('#zip_file').prop('files')[0];
        const csvFile = $('#csv_file').prop('files')[0];
        const customerId = $('#custCustomerstock').select2('val');
        const uploadType = $('input[name="uploadType"]:checked').val();
        const productFiles = $('#fileField').prop('files');

        // Helper functions
        const resetProgressBars = () => {
            $csvProgressBar.hide().find('.progress-bar').css('width', '0%');
            $imageProgressBar.hide().find('.progress-bar').css('width', '0%');
        };

        const setButtonState = (disabled, text = 'Submit', showSpinner = false) => {
            $btn.prop('disabled', disabled);
            $btn.find('.btn-text').text(text);
            showSpinner ? $btn.find('.spinner-border').removeClass('d-none') :
                $btn.find('.spinner-border').addClass('d-none');
        };

        const validateCSV = () => {
            if (!csvFile) {
                $status.html('<p style="color:red;">Please select a CSV file.</p>');
                return false;
            } else {
                $status.html('');
            }

            const ext = csvFile.name.split('.').pop().toLowerCase();
            if (ext !== 'csv') {
                alert("Only CSV files are allowed.");
                $('#csv_file').val('');
                return false;
            }

            return true;
        };

        // Main upload function
        const uploadCSV = () => {
            const formCsv = new FormData();
            formCsv.append('uploadcsvpro', csvFile);
            formCsv.append('customer_id', customerId);

            $csvProgressBar.show();

            $.ajax({
                url: '<?= base_url("ProductController/uploadStockCsv") ?>',
                type: 'POST',
                data: (function(){ const fd = new FormData(); fd.append('stock_csv_file', csvFile); fd.append('customer_id', customerId); return fd; })(),
                processData: false,
                contentType: false,
                xhr: function() {
                    const xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percent = Math.round((e.loaded / e
                                .total) * 100);
                            $('#csvProgressBar .progress-bar').css('width',
                                percent + '%').text(percent + '%');
                        }
                    }, false);
                    return xhr;
                },
                beforeSend: function() {
                    $status.html('<p style="color:blue;">Uploading CSV...</p>');
                    setButtonState(true, 'Uploading...', true);
                },
                success: function(response) {
                    try {
                        const data = JSON.parse(response);
                        // Mirror stock page UI strictly
                        if (data.success) {
                            $status.html('<div class="alert alert-success">' + (data.message||'Upload completed') + '</div>');
                        } else {
                            $status.html('<div class="alert alert-danger">' + (data.message||'Upload failed') + '</div>');
                        }
                        if (data.warnings) { $('#stockWarnings').removeClass('d-none').text(String(data.warnings)); } else { $('#stockWarnings').addClass('d-none').text(''); }
                    } catch (e) {
                        // Do not override existing status; only append raw warnings if no success already shown
                        ensureResultsContainer();
                        if (!$('#stockUploadStatus .alert-success').length) {
                            $status.html('<div class="alert alert-danger">Error processing response. Showing raw details below.</div>');
                        }
                        $('#stockWarnings').removeClass('d-none').text(String(response));
                    }
                },
                error: function() {
                    setButtonState(false);
                    $status.html('<p style="color:red;">CSV upload failed!</p>');
                }
            });
        };

        const uploadZip = () => {
            const formZip = new FormData();
            formZip.append('zip_file', zipFile);
            formZip.append('customer_id', customerId);

            $imageProgressBar.show();

            $.ajax({
                url: '<?= base_url("bulkimport/ajaxProductImgUploadZip") ?>',
                type: 'POST',
                data: formZip,
                processData: false,
                contentType: false,
                xhr: function() {
                    const xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percent = Math.round((e.loaded / e
                                .total) * 100);
                            $('#imageProgressBar .progress-bar').css(
                                'width', percent + '%').text(percent +
                                '%');
                        }
                    }, false);
                    return xhr;
                },
                beforeSend: function() {
                    $imgStatus.html(
                        '<p style="color:blue;">Uploading images...</p>');
                    setButtonState(true, 'Uploading...', true);
                },
                success: function() {
                    $imgStatus.html(
                        '<p style="color:green;">Images uploaded successfully!</p>'
                    );
                    uploadCSV();
                },
                error: function() {
                    $imgStatus.html(
                        '<p style="color:red;">Image upload failed. Skipping image upload...</p>'
                    );
                    uploadCSV();
                }
            });
        };

        const uploadMultipleFiles = () => {
            // Validation
            if (productFiles.length > 50) {
                $imgStatus.html(
                    '<p style="color:red;">You can upload a maximum of 50 images at a time.</p>'
                );
                return;
            }

            const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'PNG', 'JPEG', 'JPG',
                'WEBP', 'GIF', 'gif'
            ];
            for (const file of productFiles) {
                const ext = file.name.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(ext)) {
                    alert(
                        "Only image files (JPG, JPEG, PNG, WEBP) are allowed. ZIP files are not allowed."
                    );
                    $('input[name="uploadType"]:checked').val('');
                    return;
                }
            }

            try {
                $imageProgressBar.show();

                const formFiles = new FormData();
                Array.from(productFiles).forEach(file => {
                    formFiles.append('productFile[]', file);
                });
                formFiles.append('customer_id', customerId);

                $.ajax({
                    url: '<?= base_url("bulkimport/ajaxProductImgUpload") ?>',
                    type: 'POST',
                    data: formFiles,
                    processData: false,
                    contentType: false,
                    xhr: function() {
                        const xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function(e) {
                            if (e.lengthComputable) {
                                const percent = Math.round((e.loaded / e
                                    .total) * 100);
                                $('#imageProgressBar .progress-bar').css(
                                    'width', percent + '%').text(
                                    percent + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    beforeSend: function() {
                        $imgStatus.html(
                            `<p style="color:blue;">Uploading images (${productFiles.length} files)...</p>`
                        );
                        setButtonState(true, 'Uploading...', true);
                    },
                    success: function() {
                        $imgStatus.html(
                            '<p style="color:green;">Images uploaded successfully!</p>'
                        );
                        uploadCSV();
                    },
                    error: function() {
                        $imgStatus.html(
                            '<p style="color:red;">Image upload failed. Skipping image upload...</p>'
                        );
                        uploadCSV();
                    }
                });
            } catch (error) {
                $imgStatus.html(
                    `<p style="color:red;">Error preparing files: ${error.message}</p>`);
                uploadCSV();
            }
        };

        // Main execution
        if (!validateCSV()) return;

        resetProgressBars();

        if (uploadType === 'zip' && zipFile) {
            uploadZip();
        } else if (uploadType === 'file' && productFiles && productFiles.length > 0) {
            uploadMultipleFiles();
        } else {
            uploadCSV();
        }
    });
});

$('body').on('change', '.uploadType', function() {
    var getVal = $(this).val(); // fileField, zip_file
    if (getVal == 'zip') {
        $('#fileField').hide();
        $('#zip_file').show();
    } else {
        $('#fileField').show();
        $('#zip_file').hide();
    }
});
	</script>

<script>
// Prevent race conditions between multiple fast customer changes
var latestCustomerReqId = 0;
// Ensure hidden product field used by backend is always set
$(function(){
	function syncHiddenProduct(){
		var val = $('#addStockProduct').val();
		$('#hiddenSelectTwo').val(val || '');
	}

	// Sync on product change and on customer-driven dropdown refresh
	$('#addStockProduct').on('change', syncHiddenProduct);

	// Also sync shortly after AJAX populates dropdowns
	$(document).on('products:updated', function(){
		syncHiddenProduct();
	});

	// Final guard: on form submit make sure hidden is set
	$('form[action$="product/saveStock"]').on('submit', function(){
		syncHiddenProduct();
		// also push SKU and current stock via AJAX if needed
		var prId = $('#hiddenSelectTwo').val();
		if (prId) {
			try {
				$.post('<?php echo base_url('product/getProductBarcode'); ?>', {productId: prId}, function(res){
					if (res) {
						try { var data = (typeof res === 'string') ? JSON.parse(res) : res; } catch(e){ data = {}; }
						if (data.productItemCode) { $('#addStockSKU').val(data.productItemCode); }
						if (data.productStock !== undefined) { $('#addStockCurrentStock').val(data.productStock); }
					}
				});
			} catch(e) {}
		}
		// basic validation to avoid empty product_id
		if (!$('#hiddenSelectTwo').val()) {
			alert('Please select a product before saving stock.');
			return false;
		}
		return true;
	});
});
</script>

<script>
// Bulk Stock Upload functionality (same as stock page)
$(document).ready(function() {
    if ($('#stockCustomerSelect').length) {
        $('#stockCustomerSelect').select2({
            placeholder: '<?php echo $this->lang->line('select_customer'); ?>',
            allowClear: true
        });
    }

    function ensureResultsContainer(){
        var $body = $('#uploadStockCSVModal .modal-body');
        if (!$('#uploadResultsAddstock').length) {
            $body.append('<div id="uploadResultsAddstock" class="mt-2" style="display:none;">\
                <div id="stockWarnings" class="alert alert-warning d-none" style="white-space:pre-wrap;"></div>\
            </div>');
        }
    }

    $('#stockCsvSubmitBtn').on('click', function(e) {
        e.preventDefault();

        const $btn = $(this);
        const $btnText = $btn.find('.btn-text');
        const $spinner = $btn.find('.spinner-border');
        const customerId = ($('#stockCustomerSelect').length ? $('#stockCustomerSelect').val() : $('#stockCustomerSelectHidden').val());
        const fileInput = $('#stock_csv_file')[0];

        if (!customerId) { alert('Please select a customer first.'); return; }
        if (!fileInput.files.length) { alert('Please select a CSV file.'); return; }

        $btn.prop('disabled', true); $btnText.addClass('d-none'); $spinner.removeClass('d-none');

        const formData = new FormData();
        formData.append('stock_csv_file', fileInput.files[0]);
        formData.append('customer_id', customerId);

        function safeParseJson(maybeJson){
            if (typeof maybeJson === 'object' && maybeJson) { return maybeJson; }
            var txt = String(maybeJson || '').trim();
            // try direct
            try { return JSON.parse(txt); } catch(_) {}
            // try extract first JSON object fragment
            var start = txt.indexOf('{');
            var end = txt.lastIndexOf('}');
            if (start !== -1 && end !== -1 && end > start) {
                try { return JSON.parse(txt.substring(start, end+1)); } catch(_) {}
            }
            // try to build minimal object with message if present
            var matchMsg = txt.match(/"message"\s*:\s*"([\s\S]*?)"/);
            if (matchMsg) { return { success:false, message: matchMsg[1] }; }
            return {};
        }

        $.ajax({
            url: '<?php echo base_url('ProductController/uploadStockCsv'); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'text',
            success: function(response) {
                ensureResultsContainer();
                var data = safeParseJson(response);
                var msg = data && data.message ? data.message : 'Upload completed';
                var ok = !!(data && (data.success === true || data.success === 'true'));
                $('#stockUploadStatus').html('<div class="alert ' + (ok?'alert-success':'alert-danger') + '">' + msg + '</div>');
                if (data && data.warnings) { $('#stockWarnings').removeClass('d-none').text(String(data.warnings)); } else { $('#stockWarnings').addClass('d-none').text(''); }
                // Hide results grid per request
                $('#uploadResultsAddstock').hide();
                if (!data || (!data.message && !data.warnings)) {
                    // show raw for transparency
                    $('#stockWarnings').removeClass('d-none').text(String(response));
                }
            },
            error: function(xhr, status, error) {
                $('#stockUploadStatus').html('<div class="alert alert-danger">Upload failed: ' + error + '</div>');
            },
            complete: function(){
                $btn.prop('disabled', false); $btnText.removeClass('d-none'); $spinner.addClass('d-none');
            }
        });
    });
});
</script>

<script>
// Results grid removed per request; we only show message and warnings
</script>
</div>

	<!-- Bulk Upload Stock Modal (same behavior as stock page) -->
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
					<?php $isCustomerUser = (method_exists($this->users_model, 'isCustomUser') ? $this->users_model->isCustomUser($this->session->userdata('userid')) : false); ?>
					<?php if (!$isCustomerUser) { ?>
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<div class="form-group">
								<label><?php echo $this->lang->line('select_customer'); ?></label>
								<div class="d-flex">
									<select class="form-control select2" name="stock_customer_id" id="stockCustomerSelect" required>
										<option value=""><?php echo $this->lang->line('select_customer'); ?></option>
										<?php
										$user_id = $this->session->userdata('userid');
										if ($customers) {
											foreach ($customers as $customer) {
												echo '<option value="' . $customer->id . '">' . decodeHtmlEntity(trim($customer->fullName)) . ' (' . $customer->username . ')</option>';
											}
										}
										?>
									</select>
								</div>
							</div>
						</div>
					<?php } else { ?>
						<input type="hidden" id="stockCustomerSelectHidden" value="<?php echo (int)$this->session->userdata('userid'); ?>">
					<?php } ?>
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

	<script>
	// Bulk Stock Upload functionality for AddStock page
	$(document).ready(function() {
		// Initialize Select2 for customer dropdown only if visible (admin/staff)
		if ($('#stockCustomerSelect').length) {
	    	if ($('#stockCustomerSelect').hasClass('select2-hidden-accessible')) {
	        	$('#stockCustomerSelect').select2('destroy');
	    	}
	    	$('#stockCustomerSelect').select2({
				placeholder: '<?php echo $this->lang->line('select_customer'); ?>',
				allowClear: true
			});
		}
		
		//$('#stockCsvSubmitBtn').on('click', function(e) {
		//	e.preventDefault();
        //
		//	const $btn = $(this);
		//	const $btnText = $btn.find('.btn-text');
		//	const $spinner = $btn.find('.spinner-border');
		//	const customerId = ($('#stockCustomerSelect').length ? $('#stockCustomerSelect').val() : $('#stockCustomerSelectHidden').val());
		//	const fileInput = $('#stock_csv_file')[0];
        //
		//	// Validation
		//	if (!customerId) { alert('Please select a customer first.'); return; }
        //
		//	if (!fileInput.files.length) {
		//		alert('Please select a CSV file.');
		//		return;
		//	}
        //
		//	// Show loading state
		//	$btn.prop('disabled', true);
		//	$btnText.addClass('d-none');
		//	$spinner.removeClass('d-none');
        //
		//	// Prepare form data
		//	const formData = new FormData();
		//	formData.append('stock_csv_file', fileInput.files[0]);
		//	formData.append('customer_id', customerId);
        //
		//	// Make AJAX request
		//	$.ajax({
		//		url: '<?php //echo base_url('ProductController/uploadStockCsv'); ?>//',
		//		type: 'POST',
		//		data: formData,
		//		processData: false,
		//		contentType: false,
		//		success: function(response) {
		//			try {
		//				const data = JSON.parse(response);
		//				if (data.success) {
		//					$('#stockUploadStatus').html('<div class="alert alert-success">' + (data.message||'Upload completed') + '</div>');
        //                    // if (data.rows) { /* render suppressed */ }
		//					// Reset form
		//					$('#stock_csv_file').val('');
		//					// Close modal after a delay
		//					setTimeout(function() {
		//						// keep page to let user download log; do not auto reload immediately
		//					}, 2000);
		//				} else {
		//					$('#stockUploadStatus').html('<div class="alert alert-danger">' + (data.message||'Upload failed') + '</div>');
        //                    // if (data.rows) { /* render suppressed */ }
		//				}
        //            } catch (e) {
        //                // leave previous message intact to avoid override
        //            }
		//		},
		//		error: function(xhr, status, error) {
		//			$('#stockUploadStatus').html('<div class="alert alert-danger">Upload failed: ' + error + '</div>');
		//		},
		//		complete: function() {
		//			// Hide loading state
		//			$btn.prop('disabled', false);
		//			$btnText.removeClass('d-none');
		//			$spinner.addClass('d-none');
		//		}
		//	});
		//});

		// Reset form when modal is closed
		$('#uploadStockCSVModal').on('hidden.bs.modal', function() {
			$('#stockUploadStatus').html('');
			$('#stock_csv_file').val('');
		});
	});
	</script>

    <!-- Upload results UI removed -->

	<script>
	function renderResults(rows){
		const $wrap = $('#uploadResults');
		const $body = $('#uploadResultsBody');
		$body.empty();
		(rows||[]).forEach(r=>{
			$body.append(`<tr><td>${r.row||''}</td><td>${(r.sku||'')}</td><td>${(r.serial||'')}</td><td>${r.status||''}</td><td>${r.reason||''}</td></tr>`);
		});
		$wrap.show();
	}
	function rowsToCsv(rows){
		const header = ['row','sku','serial','status','reason'];
		const lines = [header.join(',')];
		(rows||[]).forEach(r=>{
			const vals = header.map(k=>(''+(r[k]??'')).replace(/"/g,'""'));
			lines.push('"'+vals.join('","')+'"');
		});
		return lines.join('\n');
	}
    // download log handler removed with UI

    // Function to safely populate a select with product options
    function populateProductSelect($select, products) {
        if (!$select || $select.length === 0) return;
        // Clear existing options
        $select.empty();
        // Add placeholder
        $select.append($('<option/>', { value: '', text: '<?php echo $this->lang->line('select_product'); ?>' }));
        // Append options safely to avoid HTML injection/broken markup
        (products || []).forEach(function(product){
            if (!product || !product.product_id) return;
            const rawSku  = product.sku_part_number;
            const rawDesc = product.description;
            const rawName = product.product_name;
            const sku = (rawSku && rawSku.toString().trim()) || '';
            const desc = (rawDesc && rawDesc.toString().trim()) ? (' - ' + rawDesc.toString().trim().substring(0, 80)) : '';
            const name = (rawName && rawName.toString().trim()) || '';
            let display = '';
            if (sku !== '') display = sku + desc; else if (name !== '') display = name + desc; else return;
            $select.append($('<option/>', { value: product.product_id, text: display }));
        });
    }

    // Function to update product dropdowns based on customer
    function updateProductDropdowns(customerId) {
        latestCustomerReqId++;
        const reqId = latestCustomerReqId; // capture for this call
        const $productSelect = $('#addStockProduct');
        const $productSelect1 = $('#addStockProduct1');

		console.log('updateProductDropdowns called with customerId:', customerId);

		if (!customerId) {
			// Clear product dropdowns if no customer selected
			$productSelect.html('<option value=""><?php echo $this->lang->line('select_product'); ?></option>');
			$productSelect1.html('<option value=""><?php echo $this->lang->line('select_product'); ?></option>');
			
			// Reinitialize select2
			try {
				if ($productSelect.hasClass('select2-hidden-accessible')) {
					$productSelect.select2('destroy');
				}
				$productSelect.select2();
				
				if ($productSelect1.hasClass('select2-hidden-accessible')) {
					$productSelect1.select2('destroy');
				}
				$productSelect1.select2();
			} catch (e) {
				console.error('Error reinitializing select2:', e);
			}
			return;
		}

        // Show loading state (non-breaking)
        if ($productSelect.length) {
            $productSelect.empty().append($('<option/>', { value: '', text: '<?php echo $this->lang->line('loading'); ?>...' }));
        }
        if ($productSelect1.length) {
            $productSelect1.empty().append($('<option/>', { value: '', text: '<?php echo $this->lang->line('loading'); ?>...' }));
        }

		// AJAX call to get products for selected customer
        $.ajax({
			url: '<?php echo base_url('product/getProductsByCustomer'); ?>',
			type: 'POST',
			data: { customer_id: customerId },
			dataType: 'json',
			success: function(response) {
                // Ignore stale responses from earlier customer selections
                if (reqId !== latestCustomerReqId) {
                    console.log('Stale response ignored for reqId', reqId);
                    return;
                }
				console.log('AJAX success response:', response);
				
                try {
                    if (response && response.success && Array.isArray(response.products) && response.products.length > 0) {
                        // Populate selects safely
                        populateProductSelect($productSelect, response.products);
                        populateProductSelect($productSelect1, response.products);
                        // Re-init select2 cleanly
                        try {
                            if ($productSelect.length) {
                                if ($productSelect.hasClass('select2-hidden-accessible')) $productSelect.select2('destroy');
                                $productSelect.select2({ placeholder: '<?php echo $this->lang->line('select_product'); ?>', allowClear: true });
                            }
                            if ($productSelect1.length) {
                                if ($productSelect1.hasClass('select2-hidden-accessible')) $productSelect1.select2('destroy');
                                $productSelect1.select2({ placeholder: '<?php echo $this->lang->line('select_product'); ?>', allowClear: true });
                            }
                            $(document).trigger('products:updated');
                        } catch (select2Error) {
                            console.error('Error reinitializing select2:', select2Error);
                        }
                    } else {
						console.log('No products found or response not successful:', response);
                        populateProductSelect($productSelect, []);
                        populateProductSelect($productSelect1, []);

						// Still reinitialize select2
						try {
							if ($productSelect.hasClass('select2-hidden-accessible')) {
								$productSelect.select2('destroy');
							}
							$productSelect.select2();
							
							if ($productSelect1.hasClass('select2-hidden-accessible')) {
								$productSelect1.select2('destroy');
							}
							$productSelect1.select2();
						} catch (select2Error) {
							console.error('Error reinitializing select2:', select2Error);
						}
					}
				} catch (processingError) {
					console.error('Error processing response:', processingError);
					$productSelect.html('<option value="">Error processing products</option>');
					$productSelect1.html('<option value="">Error processing products</option>');
				}
			},
			error: function(xhr, status, error) {
                if (reqId !== latestCustomerReqId) return; // ignore stale errors
				console.error('Error loading products:', error);
				console.error('XHR status:', xhr.status);
				console.error('Response text:', xhr.responseText);

				// Show error message
				$productSelect.html('<option value="">Error loading products - check console</option>');
				$productSelect1.html('<option value="">Error loading products - check console</option>');

				// Reinitialize select2 even on error
				try {
					if ($productSelect.hasClass('select2-hidden-accessible')) {
						$productSelect.select2('destroy');
					}
					$productSelect.select2();
					
					if ($productSelect1.hasClass('select2-hidden-accessible')) {
						$productSelect1.select2('destroy');
					}
					$productSelect1.select2();
				} catch (select2Error) {
					console.error('Error reinitializing select2 on error:', select2Error);
				}
			}
		});
	}

    // Handle customer selection change - update product dropdown (debounced)
    var customerChangeTimer = null;
    $('#custCustomerstock').on('change', function() {
        const customerId = $(this).val();
        // Clear current selection to avoid ghost 'Product changed to: ' logs
        if ($('#addStockProduct').length) $('#addStockProduct').val('').trigger('change.select2');
        if ($('#addStockProduct1').length) $('#addStockProduct1').val('').trigger('change.select2');
        if (customerChangeTimer) clearTimeout(customerChangeTimer);
        customerChangeTimer = setTimeout(function(){
            updateProductDropdowns(customerId);
        }, 200);
    });

	// On page load, if a customer is already selected, update products
	$(document).ready(function() {
		console.log('Page loaded, checking for initial customer selection...');
		
		// Initialize select2 for customer dropdown first
        if ($('#custCustomerstock').hasClass('select2-hidden-accessible')) {
            $('#custCustomerstock').select2('destroy');
        }
        $('#custCustomerstock').select2({
			placeholder: '<?php echo $this->lang->line('select_customer'); ?>',
			allowClear: true
		});

		// Initialize select2 for product dropdowns
        if ($('#addStockProduct').hasClass('select2-hidden-accessible')) {
            $('#addStockProduct').select2('destroy');
        }
        $('#addStockProduct').select2({
			placeholder: '<?php echo $this->lang->line('select_product'); ?>',
			allowClear: true
		});
		
        if ($('#addStockProduct1').hasClass('select2-hidden-accessible')) {
            $('#addStockProduct1').select2('destroy');
        }
        $('#addStockProduct1').select2({
			placeholder: '<?php echo $this->lang->line('select_product'); ?>',
			allowClear: true
		});

		// Small delay to ensure Select2 is fully initialized before checking values
		setTimeout(function() {
			const initialCustomerId = $('#custCustomerstock').val();
			console.log('Initial customer ID after initialization:', initialCustomerId);

			if (initialCustomerId && initialCustomerId !== '') {
				console.log('Customer already selected, updating products...');
				updateProductDropdowns(initialCustomerId);
			} else {
				console.log('No customer selected initially');
			}
		}, 100);

		// Test button functionality (for debugging)
        $('#testProductsBtn').on('click', function() {
			console.log('Test button clicked');
			const customerId = $('#custCustomerstock').val();
			console.log('Customer ID for test:', customerId);

			if (!customerId) {
				alert('Please select a customer first');
				return;
			}

			$.ajax({
				url: '<?php echo base_url('product/getProductsByCustomer'); ?>',
				type: 'POST',
				data: { customer_id: customerId },
				dataType: 'json',
				success: function(response) {
					console.log('Test AJAX response:', response);
					alert('Check console for detailed response data');
				},
				error: function(xhr, status, error) {
					console.error('Test AJAX error:', error);
					alert('Error: ' + error);
				}
			});
		});

		// Show test button in development
        $('#testProductsBtn').show();

        // When product changes, fetch SKU, current stock, and barcode
        $('#addStockProduct').off('change.addstock').on('change.addstock', function(){
            var prId = $(this).val();
            console.log('Product changed to:', prId);
            
            // Clear fields first
            $('#addStockSKU').val('');
            $('#addStockCurrentStock').val('');
            $('#addStockBarcode').val('');
            
            if (!prId) { 
                $('#hiddenSelectTwo').val('');
                return; 
            }
            
            // Sync hidden field immediately
            $('#hiddenSelectTwo').val(prId);
            
            // Fetch product details
            $.ajax({
                url: '<?php echo base_url('product/getProductBarcode'); ?>',
                type: 'POST',
                data: { productId: prId },
                dataType: 'json',
                success: function(res) {
                    console.log('Product details response:', res);
                    
                    if (res) {
                        // Handle both direct response and JSON string response
                        var data = (typeof res === 'string') ? JSON.parse(res) : res;
                        
                        if (data.productItemCode) { 
                            $('#addStockSKU').val(data.productItemCode);
                            console.log('Set SKU:', data.productItemCode);
                        }
                        if (data.productStock !== undefined) { 
                            $('#addStockCurrentStock').val(data.productStock);
                            console.log('Set current stock:', data.productStock);
                        }
                        if (data.productBarcode) {
                            $('#addStockBarcode').val(data.productBarcode);
                            $('#addStockBarcode').attr('start-id', data.nextSerialNumber || data.barcodeStartFrom || 1);
                            console.log('Set barcode/serial:', data.productBarcode);
                            console.log('Next serial number:', data.nextSerialNumber);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching product details:', error);
                    console.error('Response text:', xhr.responseText);
                }
            });
        });
	});
	</script>
