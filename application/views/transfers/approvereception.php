			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('transfers'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('receive_transfer'); ?></li>
				</ol>
			</div>
			<div class="main-container">
				<?php
				/*** TRANSFER DATE FORMAT **/
				$trDate = $transferRow->datetime;
				$transferDate = $this->global_model->setDateFormat($trDate, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat')); ?>

				<div class="card">
					<div class="card-body">
						<form method="post" action="<?php echo base_url('transferController/approveTransferReception'); ?>">
							<div class="row">
								<div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('assign_to'); ?></label>
														<select class="form-control select2" name="assign_to" id="assign_to" required>
															<option value=""><?php echo $this->lang->line('select_user'); ?> </option>
															<?php foreach ($users as $user) { ?>
																<option value="<?php echo $user->id; ?>"><?php echo $user->fullName; ?> (<?php echo $user->username; ?>)</option>
															<?php } ?>
														</select>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('code'); ?></label>
														<input type="hidden" name="RecTransferId" value="<?php echo $transferRow->transfer_id; ?>" />
														<input type="text" class="form-control" name="RectransferCode" id="RectransferCode" value="<?php echo $transferRow->transfer_code; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('date'); ?></label>
														<input type="hidden" name="RecTransferCode" value="<?php echo $transferRow->transfer_code; ?>" />
														<input type="text" class="form-control" name="RectransferDate" id="RectransferDate" value="<?php echo $transferDate ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('from_warehouse'); ?></label>
														<input type="hidden" name="RecWarehouseId" value="<?php echo $transferRow->warehouse_id; ?>" />
														<input type="text" class="form-control" name="RecOrginWarehouse" id="RecOrginWarehouse" value="<?php echo $this->global_model->getItem('warehouses', 'id', $transferRow->warehouse_id, 'warehouseName'); ?>" READONLY>
													</div>
												</div>

											</div>
										</div>
									</div>
								</div>
								<div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="table-responsive">
														<table class="table custom-table small" id="receptionProductList" width="100%">
                                                            <thead>
                                                                <th width="20%"><?php echo $this->lang->line('serial_number') ?? 'Serial Number'; ?></th>
																<th width="20%"><?php echo $this->lang->line('name'); ?></th>
																<th width="15%"><?php echo $this->lang->line('qty_transferred'); ?></th>
																<th width="15%"><?php echo $this->lang->line('qty_received'); ?></th>
																<th width="30%"><?php echo $this->lang->line('destination_location'); ?></th>
															</thead>
															<tbody>
																<?php
																	// echo '<br>';
																	// print_R($transferDetails);
																	// echo '</br>';

																$ct = 0;
																  foreach ($transferDetails as $detail) {
																	$ct++;

																	$getProduct = $this->global_model->getSingleRow('products', ['product_id' => $detail->product_id], 'product_name, product_barcode,sku_part_number');

																	echo '<tr>';
																	echo '<td><input type="hidden" class="form-control control-sm " name="RecTransferPrId[]" value="' . $detail->product_id . '" />' . ($getProduct->sku_part_number ?? 'NA') . '</td>';

																	echo '<td>' . ($getProduct->product_name ?? 'NA') . '</td>';

                                                                    echo '<td><input type="hidden" class="form-control control-sm " name="RecTransferredQty[]" value="' . $detail->qty_appr . '" />' . $this->global_model->setNumberFormat($detail->qty_appr) . '</td>';

																	echo '<td><input type="number" class="form-control control-sm " name="RecReceivedQty[]" value="' . $detail->qty_appr . '" REQUIRED min="1" max="'.$detail->qty_appr. '" /></td>';

																	echo '<td><input type="text" class="form-control control-sm" name="destination_location[]" /></td>';
																	echo '</tr>';
																  }
																?>
															</tbody>
														</table>

													</div>
												</div>

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('notes'); ?></label>
														<textarea type="text" class="form-control" name="reason_endside" id="reason"> </textarea>
													</div>
												</div>

												<div class="row justify-content-center col-12 m-1">

													<button type="submit" name="approveReception[]" id="approveReception" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="accept"> <i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('approve_n_assign'); ?>

													<button type="submit" name="approveReception[]" id="rejectReception" class="btn btn-danger col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" value="rejected"> <i class="fa fa-times mb-1"></i> <?php echo $this->lang->line('reject_request'); ?> </button>

												</div>

											</div>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>