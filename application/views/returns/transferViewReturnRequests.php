			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('transfers'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('returns'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('transfer_returns_request'); ?></li>
				</ol>
			</div>

			<div class="main-container">

				<div class="card">
					<div class="card-body">

						<div class="row">
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 42)) {  ?>
										<li>
											<a href="<?php echo base_url('transfers/returns'); ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('transfer_returns'); ?>">
												<span class="range-text"> <i class="fa fa-forward"></i> <?php echo $this->lang->line('transfer_returns'); ?></span>
											</a>
										</li>
									<?php } ?>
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
													<label><?php echo $this->lang->line('transfer_code'); ?></label>
													<input type="text" class="form-control form-control-sm" name="returnTransferTrCode" id="returnTransferTrCode" value="<?php if (isset($transferRow)) {
																																												echo $transferRow->transfer_code;
																																											} ?>" DISABLED>
												</div>
											</div>
											<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
												<div class="form-group">
													<label><?php echo $this->lang->line('transfer_date'); ?></label>
													<input type="text" class="form-control form-control-sm" name="returnTransferTrDate" id="returnTransferTrDate" value="<?php if (isset($transferRow)) { echo $this->global_model->setDateFormat($transferRow->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat')); } ?>" DISABLED>
												</div>
											</div>
											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
												<div class="form-group">
													<label><?php echo $this->lang->line('from_warehouse'); ?></label>
													<input type="text" class="form-control form-control-sm" name="returnTransferTrWarhOrigin" id="returnTransferTrWarhOrigin" value="<?php if (isset($transferRow)) { echo $this->global_model->getItem('warehouses', 'id', $transferRow->warehouse_id, 'warehouseName'); } ?>" DISABLED>
												</div>
											</div>
											<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
												<div class="form-group">
													<label><?php echo $this->lang->line('to_warehouse'); ?></label>
													<input type="text" class="form-control form-control-sm" name="returnTransferTrWarhDestination" id="returnTransferTrWarhDestination" value="<?php if (isset($transferRow)) { echo $this->global_model->getItem('warehouses', 'id', $transferRow->destination_id, 'warehouseName'); } ?>" DISABLED>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
								<div class="card">
									<div class="card-body border border-gray">
										<form method="post" action="<?php echo base_url('transfers/return/transfer_request_update'); ?>">
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('return_code'); ?></label>
														<input type="text" class="form-control form-control-sm" name="returnTransferRetCode" id="returnTransferRetCode" value="<?php echo $returnDetails->return_code ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('return_date'); ?></label>

														<!-- TRANSFER ID -->
														<input type="hidden" name="returnTransferTrId" value="<?php echo $transferRow->transfer_id ?? ''; ?>" />

														<!-- RETURNED FROM WAREHOUSE -->
														<input type="hidden" name="retTransferWarhFrom" value="<?php echo $transferRow->destination_id ?? ''; ?>">

														<!-- RETURNED TO WAREHOUSE -->
														<input type="hidden" name="retTransferWarhTo" value="<?php echo $transferRow->warehouse_id ?? ''; ?>">

														<!-- RETURN DATE -->
														<input type="date" class="form-control form-control min-today" name="returnTransferRetDate" id="returnTransferRetDate" value="<?php echo $returnDetails->return_date; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('return_reference'); ?></label>
														<input type="text" class="form-control  form-control-sm" name="returnTransferRetReference" id="returnTransferRetReference" value="<?php echo $returnDetails->return_reference; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="table-responsive">
														<!-- LIST OF PRODUCTS -->
														<table class="table custom-table txtTable" id="receptionProductList" width="100%">
															<thead>
																<th width="15%"><?php echo $this->lang->line('name'); ?></th>
																<th width="15%"><?php echo $this->lang->line('category'); ?></th>
																<th width="15%"><?php echo $this->lang->line('sub_category'); ?></th>
																<th><?php echo $this->lang->line('department'); ?></th>
																<th><?php echo $this->lang->line('tr_qty'); ?></th>
																<th width="7%"><?php echo $this->lang->line('ret_qty'); ?></th>
																<th width="25%"><?php echo $this->lang->line('ret_reason'); ?></th>
															</thead>
															<tbody>
																<?php
																$ct = 0;
																if (isset($transferDetails)) {
																	if (!empty($transferDetails)) {
																		foreach ($transferDetails as $detail) {

																			// ====
																			$product           = $this->global_model->getSingleRow('products', ['product_id' => $detail->product_id], 'product_name, product_barcode, department_id, category_id, sub_category_id');

																			if (isset($product->department_id)) {
																				$department_name   = $this->global_model->getItem('department', 'department_id', $product->department_id, 'department_name');
																			} else {
																				$department_name   = 'NA';
																			}
																			if (isset($product->category_id)) {
																				$category_name     = $this->global_model->getItem('product_categories', 'category_id', $product->category_id, 'category_name');
																			} else {
																				$category_name   = 'NA';
																			}
																			if (isset($product->sub_category_id)) {
																				$sub_category_name = $this->global_model->getItem('product_sub_categories', 'sub_category_id', $product->sub_category_id, 'sub_category_name');
																			} else {
																				$sub_category_name   = 'NA';
																			}

																			$product_name    = (is_object($product) && !empty($product->product_name)) ? $product->product_name : 'NA';
																			$product_barcode = (is_object($product) && !empty($product->product_barcode)) ? $product->product_barcode : 'NA';
																			// ====

																			$returnQty = $this->global_model->RetreiveRow('return_details', ['return_id' => $returnDetails->id, 'product_id' => $detail->product_id]);

																			$ct++;
																			echo '<tr>';

																			echo '<td>' . ucfirst($product_name) . '<br><span class="text-muted">' . $product_barcode . '</td>';

																			echo '<td>' . $category_name . '</td>';
																			echo '<td>' . $sub_category_name . '</td>';
																			echo '<td>' . $department_name . '</td>';

																			echo '<td>' . (isset($detail->total_qty) ? $detail->total_qty : 'total_qty not set') . '</td>';
																			echo '<td>' . (isset($detail->qty_returned) ? $detail->qty_returned : 'qty_returned not set') . '</td>';
																			echo '<td>' . (isset($detail->return_reason) ? $detail->return_reason : 'return_reason not set') . '</td>';

																			echo '</tr>';
																		}
																	}
																} else {
																	echo '<tr>';
																	echo '<td colspan="4">';
																	echo '<div class="text-danger text-center"><h6><i class="fa fa-exclamation-triangle"></i>' . $this->lang->line('transfer_not_received_yet') . '</h6></div>';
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
													<?php

													if ($returnDetails->status == '1') { ?>

														<button type="submit" name="status_request[]" id="saveProductStock-1" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="accept"> <i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('accept_request'); ?>

															<button type="submit" name="status_request[]" id="rejectOrder" class="btn btn-danger col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" value="rejected"> <i class="fa fa-times mb-1"></i> <?php echo $this->lang->line('reject_request'); ?> </button>

														<?php } else if ($returnDetails->status == '2' || $returnDetails->status == '3') { ?>

															<a class="btn btn-info col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" href="<?php echo base_url('transfers/returns/requests'); ?>"> <i class="fa fa-arrow-left mb-1"> </i> <?php echo $this->lang->line('go_back'); ?> </a>

														<?php }
														?>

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