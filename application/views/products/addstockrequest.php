			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('add_stock_request'); ?></li>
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
										if ($this->session->flashdata('addStockSuccess')){
											echo $this->session->flashdata('addStockSuccess');
										}
										if ($this->session->flashdata('addStockWarning')){
											echo $this->session->flashdata('addStockWarning');
										}
										if ($this->session->flashdata('addStockError')){
											echo $this->session->flashdata('addStockError');
										}
										$data='';
										if($this->session->flashdata('data')) {
											$data = $this->session->flashdata('data');
										}
									?>
									
									<div class="card m-2">
										<div class="card-header bg-dark opacity-3">
											<span class="card-title text-white"><?php echo $this->lang->line('select_product'); ?></span>
										</div>
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12" style="display:none;">
													<div class="form-group">
                                                <label ><?php echo $this->lang->line('serial_number'); ?></label>
                                                <input type="text"  name="addStockBarcode" id="addStockBarcode" value="<?php if ($data){ echo $data['addStockBarcode']; }?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('serial_number'); ?>" REQUIRED>
													</div>
												</div>
												<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('product'); ?></label>
														<div class="d-flex">
															<select class="form-control select2"  name="addStockProduct" id="addStockProduct" REQUIRED>
																<option value=""><?php echo $this->lang->line('select_product'); ?> </option>
																<?php foreach ($products as $product) { 
																
																$product_name = (isset($product->product_name) && trim($product->product_name) !== '') ? $product->product_name : 'NA';
															        $product_barcode = (!empty(trim($product->product_barcode))) ? $product->product_barcode : 'NA';
																$sku = (!empty(trim($product->sku_part_number))) ? $product->sku_part_number : 'NA';

																	
																	$display_sku = !empty(trim($product->sku_part_number)) ? trim($product->sku_part_number) : '';
																	$display_description = !empty(trim($product->description)) ? ' - ' . substr(strip_tags(trim($product->description)), 0, 80) : '';
																	$display_text = '';
																	if (!empty($display_sku)) {
																		$display_text = $display_sku . $display_description;
																	} else if (!empty(trim($product->product_name))) {
																		$display_text = trim($product->product_name) . $display_description;
																	}
																	
																	if (!empty($display_text)) {
																		if ($data && $data['product_id']==$product->product_id) {
																			echo '<option value="'.$product->product_id.'" selected>'.$display_text.'</option>';
																		} else {
																			echo '<option value="'.$product->product_id.'">'.$display_text.'</option>';
																		}
																	}
																} ?>
															</select>
														</div>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center text-danger" id="errorBarcode">
												</div>
											</div>
										</div>
									</div>
								 
								<form method="post" action="<?php echo base_url('product/saveStockRequest');?>">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 disabled-div disabled-bloc" id="addStockBloc">
									<div class="card m-2">
										<div class="card-header bg-dark opacity-3">
											<h6 class="card-title text-white"><?php echo $this->lang->line('add_stock'); ?></h6>
										</div>
										<div class="card-body border border-gray">
											<div class="row">
												<input type="hidden" class="form-control" name="addStockDate" id="addStockDate" value="<?php echo (new DateTime())->format('Y-m-d'); ?>">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12" style="display:none;">
													<div class="form-group">
														<label ><?php echo $this->lang->line('warehouse'); ?></label>
														<select class="form-control select2" name="addStockWarehouse" id="addStockWarehouse" REQUIRED>
														   <?php foreach ($destinations as $destination) { ?>
															<option value="<?php echo $destination->id;?>"><?php echo decodeHtmlEntity($destination->warehouseName);?></option>
														   <?php  } ?>
														</select>
													</div>
												</div>
											</div>
											
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
                                                <label ><?php echo $this->lang->line('serial_number'); ?></label>
                                                <input type="text"  name="addStockBarcode1" id="addStockBarcode1" value="<?php if ($data){ echo $data['addStockBarcode']; }?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('serial_number'); ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('product'); ?></label>
														<div class="d-flex">
															<select class="form-control" id="addStockProduct1" tabindex="-1" aria-hidden="true" disabled>
																<option value=""><?php echo $this->lang->line('select_product'); ?> </option>
																<?php foreach ($products as $product) { 
																	
																	$display_sku = !empty(trim($product->sku_part_number)) ? trim($product->sku_part_number) : '';
																	$display_description = !empty(trim($product->description)) ? ' - ' . substr(strip_tags(trim($product->description)), 0, 80) : '';
																	$display_text = '';
																	if (!empty($display_sku)) {
																		$display_text = $display_sku . $display_description;
																	} else if (!empty(trim($product->product_name))) {
																		$display_text = trim($product->product_name) . $display_description;
																	}
																	
																	if (!empty($display_text)) {
																		if ($data && $data['product_id']==$product->product_id) {
																			echo '<option value="'.$product->product_id.'" selected>'.$display_text.'</option>';
																		} else {
																			echo '<option value="'.$product->product_id.'">'.$display_text.'</option>';
																		}
																	}
																} ?>
															</select>

															<input type="hidden" id="hiddenSelectTwo" name="addStockProduct1" >
														</div>
													</div>
												</div>
												<div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-12">
													<label ><?php echo $this->lang->line('current_stock'); ?></label>
													<div class="input-group mb-2 mr-sm-2">
														<input type="text" min="0" step="1" name="addStockCurrentStock" id="addStockCurrentStock" value="" class="form-control" placeholder="<?php echo $this->lang->line('stock'); ?>" READONLY >
														<div class="input-group-prepend">
															<div class="input-group-text"><?php echo $this->lang->line('units'); ?></div>
														</div>
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
													<label ><?php echo $this->lang->line('reference'); ?></label><a tabindex="0"  role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="<?php echo $this->lang->line('reference'); ?>" data-content="<?php echo $this->lang->line('addstock_reference_help'); ?>"> <i class="fa fa-question-circle text-warning" ></i></a>
													<div class="form-group">
														<input type="text"  name="addStockReference" id="addStockReference" value="<?php if ($data){ echo $data['reference']; }?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('reference'); ?>" REQUIRED>
													</div>
												</div>
												<div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-12">
													<label ><?php echo $this->lang->line('quantity'); ?></label>
													<div class="input-group mb-2 mr-sm-2">
														<input type="number" min="0" step="1" name="addStockQty" id="addStockQty" value="<?php if ($data){ echo $data['qty']; }?>" class="form-control" placeholder="<?php echo $this->lang->line('quantity'); ?>" REQUIRED>
														<div class="input-group-prepend">
															<div class="input-group-text"><?php echo $this->lang->line('units'); ?></div>
														</div>
													</div>
												</div>
												 
												</div>
											</div>
											 
										</div>
									</div> 
									<div class="row justify-content-center col-12">
										<button type="submit" name="saveProductStock" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12"> <i class="fa fa-save"></i> <?php echo $this->lang->line('save_stock_request'); ?> </button>
									</div>
								</div>	
								</form>
							   </div>
							</div>
						</div>
					</div>
				
 <script> 
     const ERROR_BARCODE = "<?=$this->lang->line('barcode_selected_not_found')?>";
 </script>

<!-- Bulk Upload Stock Modal (same as addstock page) -->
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
									<?php if ($customers) { foreach ($customers as $customer) { echo '<option value="' . $customer->id . '">' . decodeHtmlEntity(trim($customer->fullName)) . ' (' . $customer->username . ')</option>'; } } ?>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
<script>
// Bulk Stock Upload functionality for Add Stock Request page
$(document).ready(function() {
	if ($('#stockCustomerSelect').length) {
		$('#stockCustomerSelect').select2({
			placeholder: '<?php echo $this->lang->line('select_customer'); ?>',
			allowClear: true
		});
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

		$.ajax({
			url: '<?php echo base_url('ProductController/uploadStockCsv'); ?>',
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			success: function(response) {
                try {
                    // If the response is already an object, just use it
                    const data = (typeof response === 'string') ? JSON.parse(response) : response;
            
                    if (data.success) {
                        $('#stockUploadStatus').html('<div class="alert alert-success">' + (data.message || 'Upload completed') + '</div>');
                        if (data.rows) { 
                            renderResultsReq(data.rows); 
                            $('#downloadLogCsvReq').data('rows', data.rows); 
                        }
                        $('#stock_csv_file').val('');
                    } else {
                        $('#stockUploadStatus').html('<div class="alert alert-danger">' + (data.message || 'Upload failed') + '</div>');
                        if (data.rows) { 
                            renderResultsReq(data.rows); 
                            $('#downloadLogCsvReq').data('rows', data.rows); 
                        }
                    }
                } catch (e) {
                    console.error("Error parsing response:", e, response);
                    $('#stockUploadStatus').html('<div class="alert alert-danger">Error processing response. Please try again.</div>');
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
$(document).ready(function(){
	$('#addStockProduct').select2();

	$('#addStockProduct').on('change', function(){
		var product = $('#addStockProduct').val();
		// Always clear stale values first
		$('#errorBarcode').html('');
		$('#addStockQty').val('');
		$('#addStockBarcode').val('');
		$('#addStockBarcode1').val('');
		$('#addStockSKU').val('');
		$('#addStockCurrentStock').val('');
		$('#addStockBloc').addClass('disabled-div disabled-bloc');
		$('#barcode_div').addClass('disabled-div disabled-bloc');

		if (!product) { return; }

		$.ajax({
			data: { productId: product },
			type: 'POST', dataType: 'json',
			url: base_url + 'product/getProductBarcode',
			success: function(result){
				// Normalize stock to numeric 0 if missing
				var stock = 0;
				if (result && typeof result.productStock !== 'undefined' && result.productStock !== null && result.productStock !== '') {
					stock = parseFloat(result.productStock) || 0;
				}

				if (result && result.productId) {
					// Even if productBarcode is empty, we still show block with SKU and stock (can be 0)
					$('#addStockBloc').removeClass('disabled-div disabled-bloc');
					$('#barcode_div').removeClass('disabled-div disabled-bloc');

					$('#addStockBarcode').val(result.productBarcode || '');
					$('#addStockBarcode').attr('start-id', result.barcodeStartFrom || '');
					$('#addStockBarcode1').val(result.productBarcode || '');
					$('#addStockSKU').val(result.productItemCode || '');
					$('#addStockProduct1').val(result.productId);
					$('#hiddenSelectTwo').val(product);
					$('#addStockCurrentStock').val(stock);

					// If absolutely no identifiers came back, treat as error
					if (!result.productBarcode && !result.productItemCode) {
						$('#errorBarcode').html('<i class="fa fa-exclamation-triangle"></i> ' + ERROR_BARCODE);
					}
				} else {
					$('#errorBarcode').html('<i class="fa fa-exclamation-triangle"></i> ' + ERROR_BARCODE);
					$('#addStockProduct1').select2 && $('#addStockProduct1').select2('val', '0');
				}
			},
			error: function(xhr){
				alert('Error - ' + xhr.status + ': ' + xhr.statusText);
			}
		});
	});
});
</script>

<div id="uploadResultsReq" class="mt-2" style="display:none;">
	<h6>Upload Results</h6>
	<div class="table-responsive">
		<table class="table table-sm">
			<thead><tr><th>Row</th><th>SKU</th><th>Serial</th><th>Status</th><th>Reason</th></tr></thead>
			<tbody id="uploadResultsReqBody"></tbody>
		</table>
	</div>
	<button id="downloadLogCsvReq" class="btn btn-outline-secondary btn-sm">Download Log CSV</button>
</div>
<script>
function renderResultsReq(rows){
	const $wrap = $('#uploadResultsReq');
	const $body = $('#uploadResultsReqBody');
	$body.empty();
	(rows||[]).forEach(r=>{
		$body.append(`<tr><td>${r.row||''}</td><td>${(r.sku||'')}</td><td>${(r.serial||'')}</td><td>${r.status||''}</td><td>${r.reason||''}</td></tr>`);
	});
	$wrap.show();
}
$('#downloadLogCsvReq').on('click', function(){
	const rows = $(this).data('rows')||[];
	const header = ['row','sku','serial','status','reason'];
	const lines = [header.join(',')];
	rows.forEach(r=>{ const vals = header.map(k=>(''+(r[k]??'')).replace(/"/g,'""')); lines.push('"'+vals.join('","')+'"'); });
	const blob = new Blob([lines.join('\n')], {type:'text/csv'});
	const url = URL.createObjectURL(blob);
	const a = document.createElement('a');
	a.href = url; a.download = 'stock_upload_log_'+(new Date().toISOString().slice(0,19).replace(/[:T]/g,'-'))+'.csv'; a.click(); URL.revokeObjectURL(url);
});
</script>
