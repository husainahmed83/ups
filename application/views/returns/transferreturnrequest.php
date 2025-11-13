			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('transfers'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('return_request'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="row gutters">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">
								  
								<div class="table-responsive">
									<?php echo $this->session->flashdata('addReturnSuccess'); ?>
									<?php echo $this->session->flashdata('addReturnWarning'); ?>
										
									<table id="fixedHeader" class="table custom-table lpoTable txtTable ">
										<thead>
											<tr>
												<th></th>
												<th><?php echo $this->lang->line('return_date'); ?></th>
												<th><?php echo $this->lang->line('return_code'); ?></th>
												<th><?php echo $this->lang->line('transfer_code'); ?></th>
												<th><?php echo $this->lang->line('returned_from'); ?></th>
												<th><?php echo $this->lang->line('return_reference'); ?></th>
												<th><?php echo $this->lang->line('status'); ?></th>
												<th class="text-center"><?php echo $this->lang->line('action'); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php 
											   $ct=0;
												if(!empty($returns)) {
												 foreach ($returns as $return) { 
												 $ct++;
												  $warehouseName = $this->global_model->getItem('warehouses', 'id', $return->from_warehouse, 'warehouseName');
												  $transferCode  = $this->global_model->getItem('transfers', 'transfer_id', $return->transfer_id, 'transfer_code');
											?>
											<tr colspan="8" data-id="<?php echo $return->id; ?>" >
												
											    <td class="expand" data-toggle="collapse" data-target="<?php echo '#ret'.$return->id.$ct;?>" class="accordion-toggle "><i class="fa fa-caret-right"></i></td>
												
												<td><?php echo $this->global_model->setDateFormat($return->return_date, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));?></td>

												<td><?php echo $return->return_code;?></td>
												<td><?php echo $transferCode;?></td>
												<td><?php echo $warehouseName;?></td>
												<td><?php echo $return->return_reference;?></td>

												<td><?php if ($return->status == 1) {
																echo '<span class="text-primary"> <i class="fa fa-info-circle text-primary"></i> Requested </span>';
															} elseif ($return->status == 3) {
																echo '<span class="text-success"> <i class="fa fa-undo text-success"></i> Returned to Stock </span>';
															} else {
																echo '<span class="text-danger"> <i class="fa fa-times-circle text-danger"></i> Rejected </span>';
															} ?> </td>
												 
												<td class="text-center">
													<form method="post" action="<?php echo base_url('transfers/return/viewrequestdetails'); ?>">
													<div class="row">
														<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
															<input type="hidden" name="requestId" value="<?php echo $return->id;?>" />
															<button type="submit" name="viewDetails" class="btn btn-primary btn-sm"><i class="fa fa-save mb-1"></i> &nbsp; <?php echo $this->lang->line('view_details'); ?> </button>
														</div>
													</div>
													</form>
												</td>
											</tr>
											<tr class="p">
												<td colspan="8" class="hiddenRow">
													<div class="accordian-body collapse p-3" id="<?php echo 'ret'.$return->id.$ct;?>">
														<table class="table table-striped">
															<thead>
																<tr class="info ml-5"> 
																	<th class="text-primary text-center"><?php echo $this->lang->line('barcode');?></th>
																	<th class="text-primary text-center"><?php echo $this->lang->line('name');?></th>		
																	<th class="text-primary text-center"><?php echo $this->lang->line('category');?></th>	
																	<th class="text-primary text-center"><?php echo $this->lang->line('sub_category');?></th>	
																	<th class="text-primary text-center"><?php echo $this->lang->line('department');?></th>	
																	<th class="text-primary text-center"><?php echo $this->lang->line('returned_qty');?></th>	
																	<th class="text-primary text-center"><?php echo $this->lang->line('return_reason');?></th>	
																</tr>
															</thead>	
															<tbody>
																<?php echo $this->return_model->displayReturnDetails($return->id); ?>
															</tbody>
														</table>
													</div>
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
	