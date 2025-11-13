			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('deliveries'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('returns'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('delivery_returns_request'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				
						<div class="card">
							<div class="card-body">
								
								<div class="row">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
									<ul class="top-icons pull-right text-info">
										<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 43)) { ?>
										<li>
											<a href="<?php echo base_url('deliveries/returns');?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('delivery_returns'); ?>">
												<span class="range-text"> <i class="fa fa-forward"></i> <?php echo $this->lang->line('delivery_returns'); ?></span>
											</a>
										</li>
										<?php }?>
									</ul>
								</div>
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
									<?php echo $this->session->flashdata('addReturnError'); ?>
								</div>
								 
								<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('delivery_code'); ?></label>
														<input type="text" class="form-control form-control-sm" name="returnDeliveryDelivCode" id="returnDeliveryDelivCode" value="<?php if(isset($deliveryRow)){ echo $deliveryRow->delivery_code; } ?>"  DISABLED>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('delivery_date'); ?></label>
														<input type="text" class="form-control form-control-sm" name="returnDeliveryDelivDate" id="returnDeliveryDelivDate" value="<?php if(isset($deliveryRow)){ echo $this->global_model->setDateFormat($deliveryRow->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));} ?>"  DISABLED>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('customer'); ?></label>
														<input type="text" class="form-control form-control-sm" name="returnDeliveryCustomer" id="returnDeliveryCustomer" value="<?php if(isset($deliveryRow)){ echo $this->global_model->getItem('users', 'id', $deliveryRow->client_id, 'fullName'); }?>" DISABLED>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('to_warehouse'); ?></label>
														<input type="text" class="form-control form-control-sm" name="returnDeliveryWarhouse" id="returnDeliveryWarhouse" value="<?php if(isset($deliveryRow)){ echo decodeHtmlEntity($this->global_model->getItem('warehouses', 'id', $deliveryRow->warehouse_id, 'warehouseName')); }?>" DISABLED>
													</div>
												</div>
												
											</div>
										</div>
									</div>
								</div>
								<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12" >
									<div class="card">
										<div class="card-body border border-gray">
										<form method="post" action="<?php echo base_url('deliveries/return/request_update');?>">
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('return_code'); ?></label>
														 
														<input type="text" class="form-control form-control-sm" name="returnDeliveryRetCode" id="returnDeliveryRetCode" value="<?php echo $returnDetails->return_code; ?>" READONLY >
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('return_date'); ?></label>
														<!-- DELIVERY ID -->
														<input type="hidden" name="returnDelivId" value="<?php if(isset($deliveryRow)){ echo $deliveryRow->delivery_id; } ?>" />
														<!-- CUSTOMER -->
														<input type="hidden" name="retDelivCustomer" value="<?php if(isset($deliveryRow)){ echo $deliveryRow->client_id; } ?>"  >
														<!-- RETURNED TO WAREHOUSE -->
														<input type="hidden" name="retDelivWarehouse" value="<?php if(isset($deliveryRow)){ echo $deliveryRow->warehouse_id; } ?>"  >
														<!-- RETURN DATE -->
														<input type="date" class="form-control form-control-sm min-today" name="returnDeliveryRetDate" id="returnDeliveryRetDate" value="<?php echo (isset($returnDetails))?$returnDetails->return_date:'';?>" READONLY >
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('return_reference'); ?></label>
														<input type="text" class="form-control form-control-sm" name="returnDeliveryRetReference" id="returnDeliveryRetReference" value="<?php echo (isset($returnDetails))?$returnDetails->return_reference:'';?>" READONLY >
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="table-responsive">
														<!-- LIST OF PRODUCTS -->
														<table class="table custom-table txtTable" id="" width="100%">
															<thead>
																 
																<th width="15%"><?php echo $this->lang->line('name'); ?></th>
																<th width="15%"><?php echo $this->lang->line('category'); ?></th>
																<th width="15%"><?php echo $this->lang->line('sub_category'); ?></th>
																<th><?php echo $this->lang->line('department'); ?></th>
																<th><?php echo $this->lang->line('deliv_qty'); ?></th>
																<th width="7%"><?php echo $this->lang->line('ret_qty'); ?></th>
																<th width="25%"><?php echo $this->lang->line('ret_reason'); ?></th>
															</thead>
															<tbody>
																<?php 
																$ct=0; $content='';
																if(isset($deliveryDetails) ) {
																  if(!empty($deliveryDetails) ) { $count = 0;
																	foreach ($deliveryDetails as $record) { 
																	  
																		$product = $this->global_model->getSingleRow('products', ['product_id'=>$record->product_id], 'product_name, product_barcode, department_id, category_id, sub_category_id');

					if(isset($record->department_id)){
						$department_name   = $this->global_model->getItem('department', 'department_id', $record->department_id, 'department_name');
					} else if(isset($product->department_id)){
						$department_name   = $this->global_model->getItem('department', 'department_id', $product->department_id, 'department_name');
					} else {
						$department_name   = 'NA';
					}
 					
					if(isset($record->category_id)){
					    $category_name   = $this->global_model->getItem('product_categories', 'category_id', $record->category_id, 'category_name');
					} else if(isset($product->category_id)){
					    $category_name   = $this->global_model->getItem('product_categories', 'category_id', $product->category_id, 'category_name');
					} else {
						$category_name   = 'NA';
					}

					if(isset($record->department_id)){
					    $sub_category_name = $this->global_model->getItem('product_sub_categories', 'sub_category_id', $record->sub_category_id, 'sub_category_name');
				    } else if(isset($product->department_id)){
					    $sub_category_name = $this->global_model->getItem('product_sub_categories', 'sub_category_id', $product->sub_category_id, 'sub_category_name');
					} else {
						$sub_category_name   = 'NA';
					}
					
					$product_name    = (is_object($product) && !empty($product->product_name)) ? $product->product_name : 'NA';
					$product_barcode = (is_object($product) && !empty($product->product_barcode)) ? $product->product_barcode : 'NA';
 
					$count ++;
					echo '<tr>'; 
					echo '<td>'.(ucfirst($product_name) ?? 'NA').'<br><span class="text-muted">'.$product_barcode.'</span></td>';
					echo '<td>'.$category_name.'</td>';
					echo '<td>'.$sub_category_name.'</td>'; 
					echo '<td>'.$department_name.'</td>';
					echo '<td>'.(isset($record->total_qty) ? $record->total_qty : 'total_qty not set').'</td>';
					echo '<td>'.(isset($record->qty_returned) ? $record->qty_returned : 'qty_returned not set').'</td>';
					echo '<td>'.(isset($record->return_reason) ? $record->return_reason : 'return_reason not set').'</td>';
 
																		echo '</tr>';
					 
 
																	}
																  }
																} else {
																	echo '<tr>';
																	echo '<td colspan="4">';
																	echo '<div class="text-danger text-center"><h6><i class="fa fa-exclamation-triangle"></i>'.$this->lang->line('delivery_not_delivered_yet').'</h6></div>';
																	echo '</td>';
																	echo '</tr>';
																}
															?>
															</tbody>
														</table>
													</div>

													<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('reason'); ?></label>
															<textarea type="text" class="form-control" name="reason" id="reason"> </textarea>
														</div>
													</div>
													
												</div>

												<div class="row justify-content-center col-12 m-3">
													<input type="hidden" name="requestId" value="<?php echo $returnDetails->id; ?>" />
													<?php $loggedUserData = $this->global_model->RetreiveRow('users', ['id' => $this->session->userdata('userid')]); ?>
													<?php // if ($loggedUserData->user_type == 1) {

														if ($returnDetails->status == '1') { ?>

															<button type="submit" name="status_request[]" id="saveProductStock-1" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="accept"> <i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('accept_request'); ?>

																<button type="submit" name="status_request[]" id="rejectOrder" class="btn btn-danger col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" value="rejected"> <i class="fa fa-times mb-1"></i> <?php echo $this->lang->line('reject_request'); ?> </button>

															<?php } else if ($returnDetails->status == '2' || $returnDetails->status == '3') { ?>

																<a class="btn btn-info col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" href="<?php echo base_url('deliveries/returns/requests'); ?>"> <i class="fa fa-arrow-left mb-1"> </i> <?php echo $this->lang->line('go_back'); ?> </a>

														<?php }
													//} ?>

												</div>

											</div>
										</form>
										</div>
									</div>
								</div>
								</div>
							</div>		
						</div>
			</div>
				
	