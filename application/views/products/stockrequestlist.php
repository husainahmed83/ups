			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('request_stock_list'); ?></li>
				</ol>
				
			</div>
			<div class="">
				<div class="main-container">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">

							        <?php 
										if ($this->session->flashdata('stock_request_accepted_success')){
											echo $this->session->flashdata('stock_request_accepted_success');
										}
										if ($this->session->flashdata('stock_request_not_updated')){
											echo $this->session->flashdata('stock_request_not_updated');
										}
										if ($this->session->flashdata('request_rejected')){
											echo $this->session->flashdata('stock_request_rejected');
										}
										$data='';
										if($this->session->flashdata('data')) {
											$data = $this->session->flashdata('data');
										}

										$loggedUserData = $this->global_model->RetreiveRow('users', ['id' => $this->session->userdata('userid')]); 
										
									?>

									<!-- Simple SKU Search -->
									<div class="row mb-3">
										<div class="col-12">
											<div class="card">
												<div class="card-body">
													<form method="GET" action="<?php echo base_url('product/stockrequestlist'); ?>" class="row">
														<div class="col-md-6">
															<div class="form-group">
																<label>SKU</label>
																<div class="input-group">
													<input type="text" class="form-control" name="sku" id="skuSearchInput" value="<?php echo isset($_GET['sku']) ? htmlspecialchars($_GET['sku']) : ''; ?>" placeholder="Search SKU">
																	<div class="input-group-append">
																		<button type="button" class="btn btn-outline-secondary" id="clearSkuBtn" title="Clear">
																			<i class="fa fa-times"></i>
																		</button>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-md-2">
															<div class="form-group">
																<label>&nbsp;</label>
																<button type="submit" class="btn btn-primary form-control">
																	<i class="fa fa-search"></i>
																</button>
															</div>
														</div>
													</form>
												</div>
											</div>
										</div>
									</div>


								
								<div class="table-responsive">
									
									<table id="fixedHeader" class="table custom-table productTable txtTable">
										<thead>
											<tr>
												<th class="text-center">SKU</th>
												<th><?php echo $this->lang->line('product'); ?></th>
												<th class="text-center"><?php echo $this->lang->line('date'); ?></th>
												<th class="text-center"><?php echo $this->lang->line('reference'); ?></th>  
												<th class="text-center"><?php echo $this->lang->line('qty'); ?></th>
												<th class="text-center"><?php echo $this->lang->line('notes'); ?></th>
												<th class="text-center"><?php echo $this->lang->line('status'); ?></th>
												<?php if (!in_array($loggedUserData->user_type, getCustomerTypeIds()) ) { ?>
												  <th class="text-center"><?php echo $this->lang->line('assign_to'); ?></th>
												<?php } ?>
												<th class="text-center"><?php echo $this->lang->line('added_by'); ?></th>
												<th class="text-center"><?php echo $this->lang->line('action'); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php 
												$ct=0;
												  if($stockrequestlist) {
													foreach ($stockrequestlist as $stock) { 
													$ct++; 
													
													$addedBy = '-';
										if(!empty($stock->requested_by)){
											$addedBy = $this->global_model->getItem('users', 'id', $stock->requested_by, 'fullName');
										}
										?>
											<tr>
												<td class="text-center" > <?php echo $this->global_model->getItem('products', 'product_id', $stock->product_id, 'sku_part_number') ?? '-';?> </td>
												<td>
													
													<?php
														$productName = $this->global_model->getItem('products', 'product_id', $stock->product_id, 'product_name');
														$productBarcode = $this->global_model->getItem('products', 'product_id', $stock->product_id, 'product_barcode');

														if (empty($productName) && empty($productBarcode)) {
															echo '<span>-</span>';
														} else {
															echo '<span class="mt-0 mb-1"><b>' . (!empty($productName) ? ucfirst($productName) : '') . '</b></span>';
															echo '<p class="m-0 font-size-14"><i>' . (!empty($productBarcode) ? $productBarcode : '') . '</i></p>';
														}
													?>

												</td>
												<td class="text-center"> <?php echo date('d-m-Y',strtotime($stock->date));?> </td>
												<td class="text-center"> <?php echo $stock->reference ;?> </td>
												<td class="text-center"> <?php echo $stock->quantity ;?> </td>
												<td class="text-center"> <?php echo $stock->reason??'NA';?> </td>
												<td class="text-center"> <b> <?php  

													  if ($loggedUserData->user_type >= 10) {  
														if($stock->status == 'cancelled' || $stock->status == 'user-cancelled'){
															echo '<span style="color: red;">REJECTED</span>';
														} else if($stock->status == 'requested'){
															echo strtoupper('requested to superadmin');
														} else if($stock->status == 'user-requested'){
															echo strtoupper('requested by user');
														} else if($stock->status == ''){
															echo strtoupper('requested');
														} else {
															echo strtoupper($stock->status); 
														} 
													  } else {

														if($stock->status == 'cancelled'){
															echo '<span style="color: red;">REJECTED</span>';
														} else {
															echo strtoupper($stock->status); 
														} 

													  }
												?> 
												</b> </td>
												
												<?php if (!in_array($loggedUserData->user_type, getCustomerTypeIds()) ) { ?>
												<td class="text-center"> <?php if ($stock->assign_id != NULL) {
														$assignedName = $this->global_model->getItem('users', 'id', $stock->assign_id, 'fullName');
														echo $assignedName;
													} else {
														echo '-';
													} ?> </td>
												 <?php } ?>
												<td class="text-center"> <?php echo $addedBy; ?>  </td>
												<td class="text-center">
													<form method="post" action="<?php echo base_url('products/viewrequestdetails'); ?>">
													<div class="row">
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
															<input type="hidden" name="requestId" value="<?php echo $stock->request_id;?>" />
															<button type="submit" name="viewDetails" class="btn btn-primary btn-sm"><i class="fa fa-save mb-1"></i> &nbsp; <?php echo $this->lang->line('view_details'); ?> </button>
														</div>
													</div>
													</form>
												</td>
											</tr>
												<?php } } ?>
										</tbody>
									</table>
								</div>		
							</div>
						</div>
					</div>
				</div>
			</div>
	
<script>
(function(){
	var clearBtn = document.getElementById('clearSkuBtn');
	if (clearBtn) {
		clearBtn.addEventListener('click', function(){
			var input = document.getElementById('skuSearchInput');
			if (input) { input.value = ''; }
			// submit the closest form to remove filter
			var form = this.closest('form');
			if (form) { form.submit(); }
		});
	}
})();
</script>
	
