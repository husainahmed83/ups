<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('products'); ?></li>
    </ol>
</div>
<div class="">
    <div class="main-container">
        <div class="col-lg-12 text-right">
            <a class="mr-3" href="javascript:void(0);" data-toggle="modal" data-target="#uploadCSVModal"
                data-placement="top" title="" data-original-title="<?php echo $this->lang->line('products'); ?>">
                <span class="range-text"> <i class="fa fa-barcode"></i>
                    <?php echo $this->lang->line('upload_csv'); ?></span>
            </a>
            <a class="mr-3" href="<?php echo base_url('ProductController/download_sample_csv'); ?>"
                title="Sample file to upload bulk product">
                <span class="range-text"> <i class="fa fa-barcode"></i>
                    <?php echo $this->lang->line('sample_csv'); ?></span>
            </a>
        </div>
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-body">
                    <ul class="top-icons pull-right text-info small">
                        <?php
						if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 16)) {
						?>
                        <li> <a href="<?php echo base_url(); ?>products/new" data-toggle="tooltip" data-placement="top"
                                title="" data-original-title="<?php echo $this->lang->line('new_product'); ?>"> <span
                                    class="range-text"> <i class="fa fa-plus-square"></i>
                                    <?php echo $this->lang->line('new_product'); ?></span> </a> </li>

                        <?php }
						if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) {
						?>
                        <li>
                            <a href="<?php echo base_url(); ?>categories" data-toggle="tooltip" data-placement="top"
                                title="" data-original-title="<?php echo $this->lang->line('categories'); ?>">
                                <span class="range-text"> <i class="fa fa-th-list"></i>
                                    <?php echo $this->lang->line('categories'); ?></span>
                            </a>
                        </li>
                        <?php } ?>
                    </ul>

                    <div id="product-table">
                        <div class="table-responsive">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <!-- Export Buttons -->
                                <a href="<?= site_url('ProductController/download_products_csv') ?>"
                                    class="btn btn-success mb-1">Export CSV</a>

                                <!-- Search Box with Icons -->
                                <div class="search-container" style="position: relative; width: 350px;">
                                    <input type="text" id="searchInputProductNew" placeholder="Search in list"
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

                        </div>
                    </div>

                    <div class="table-responsive txtTable">
                        <?php echo $this->session->flashdata('addsuccess');
						echo $this->session->flashdata('updatesuccess');
						echo $this->session->flashdata('prodnotexist');
						echo $this->session->flashdata('productblocked');
						echo $this->session->flashdata('deletesuccess'); ?>

                        <div id="product-main-table">
                            <?php $this->load->view('products/product_list_rows', ['products' => $products]); ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- Upload CSV Modal -->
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
                                <option value=""><?php echo $this->lang->line('select_customer'); ?> </option>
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

<div class="modal fade" id="deleteproductmodal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Delete Product</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete the product?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteproduct">Delete</button>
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
<!-- Add this to your head section -->
<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.0/dist/browser-image-compression.min.js">
</script>
<script>
function doSearch() {
    let searchValue = document.getElementById('searchInputProductNew').value;
    window.location.href = '<?= site_url('products') ?>' + '?search=' + encodeURIComponent(searchValue);
}

function clearSearch() {
    document.getElementById('searchInputProductNew').value = '';
    window.location.href = '<?= site_url('products') ?>';
}

const ERROR_BARCODE = "<?= $this->lang->line('barcode_selected_not_found') ?>";

$(document).ready(function() {
    var __uploadedCSV = false; // reload page when modal closes after an upload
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
                url: '<?= base_url("bulkimport/upload_csv") ?>',
                type: 'POST',
                data: formCsv,
                processData: false,
                contentType: false,
                dataType: 'json',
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
                    console.log('Upload response:', response);
                    console.log('Response type:', typeof response);
                    
                    let data;
                    try {
                        // Handle both JSON string and object responses
                        if (typeof response === 'string') {
                            data = JSON.parse(response);
                        } else if (typeof response === 'object') {
                            data = response;
                        } else {
                            throw new Error('Unexpected response type: ' + typeof response);
                        }
                        
                        console.log('Parsed data:', data);
                        
                        var isSuccess = !!(data && data.success === true);
                        var mainMsg = data && data.message ? data.message : (isSuccess ? 'CSV uploaded successfully!' : 'CSV upload failed!');

                        var html = '<div class="alert ' + (isSuccess ? 'alert-success' : 'alert-danger') + '"><i class="fa ' + (isSuccess ? 'fa-check' : 'fa-exclamation-triangle') + '"></i> ' + mainMsg + '</div>';

                        // Display details if available
                        if (data && data.details) {
                            var detailsHtml = '<div class="alert alert-info" style="margin-top: 10px;"><strong>Upload Summary:</strong><ul style="margin-bottom: 0; margin-top: 5px;">';
                            detailsHtml += '<li>Processed: ' + (data.details.total_processed || 0) + ' products</li>';
                            if (data.details.total_skipped > 0) {
                                detailsHtml += '<li>Skipped: ' + (data.details.total_skipped || 0) + ' duplicates</li>';
                            }
                            detailsHtml += '</ul></div>';
                            html += detailsHtml;
                        }

                        if (data && data.warnings) {
                            html += '<div class="alert alert-warning" style="margin-top: 10px;"><i class="fa fa-exclamation-triangle"></i> <strong>Warnings:</strong><br>' + data.warnings + '</div>';
                        }

                        $status.html(html);
                        // Clear selected files after completion
                        $('#csv_file').val('');
                        $('#zip_file').val('');
                        $('#fileField').val('');
                        // Keep button disabled on success and allow user to read message
                        __uploadedCSV = true;
                        setButtonState(true, 'Submit', false);
                    } catch (e) {
                        console.error('Response processing error:', e, 'Response:', response);
                        $status.html('<div class="alert alert-success"><i class="fa fa-check"></i> CSV uploaded successfully!</div>');
                        setTimeout(() => {
                            window.location.href = '<?= base_url("products") ?>';
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', xhr, status, error);
                    setButtonState(false);
                    let errorMsg = 'CSV upload failed!';
                    if (xhr.status === 0) {
                        errorMsg = 'Network error. Please check your connection and try again.';
                    } else if (xhr.status === 404) {
                        errorMsg = 'Upload endpoint not found. Please contact administrator.';
                    } else if (xhr.status === 500) {
                        errorMsg = 'Server error occurred. Please try again or contact administrator.';
                    }
                    $status.html('<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' + errorMsg + '</div>');
                    // Clear CSV input on error so user can retry
                    $('#csv_file').val('');
                    setButtonState(false);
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

        // Reload page after the user closes the modal only if an upload occurred
        $('#uploadCSVModal').on('hidden.bs.modal', function(){
            if (__uploadedCSV) {
                __uploadedCSV = false;
                window.location.reload();
            }
        });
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