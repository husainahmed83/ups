			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('transfers'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('approve_transfer'); ?></li>
				</ol>

			</div>
			<div class="main-container">
				<?php
				/*** TRANSFER DATE FORMAT **/
				$trDate = $transferRow->datetime;
				$transferDate = $this->global_model->setDateFormat($trDate, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
				?>
				<div class="card">
					<div class="card-body">
						<form method="post" action="<?php echo base_url('transfers/saveapproval'); ?>">
							<div class="row">

								<div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('code'); ?></label>
														<input type="hidden" name="ApprTransferId" value="<?php echo $transferRow->transfer_id; ?>" />
														<input type="text" class="form-control" name="ApprovaltransferCode" id="ApprovaltransferCode" value="<?php echo $transferRow->transfer_code; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('date'); ?></label>
														<input type="hidden" name="ApprTransferCode" value="<?php echo $transferRow->transfer_code; ?>" />
														<input type="text" class="form-control" name="ApprovaltransferDate" id="ApprovaltransferDate" value="<?php echo $transferDate ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
													<div class="form-group">
														<label><?php echo $this->lang->line('from_warehouse'); ?></label>
														<input type="hidden" name="ApprWarehouseId" value="<?php echo $transferRow->warehouse_id; ?>" />
														<input type="text" class="form-control" name="ApprovalOrginWarehouse" id="ApprovalOrginWarehouse" value="<?php echo $this->global_model->getItem('warehouses', 'id', $transferRow->warehouse_id, 'warehouseName');  ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
													<div class="form-group">
														<label><?php echo $this->lang->line('to_warehouse'); ?></label>
														<input type="hidden" name="ApprDestinationId" value="<?php echo $transferRow->destination_id; ?>" />
														<input type="text" class="form-control" name="ApprovalDestinationWarehouse" id="ApprovalDestinationWarehouse" value="<?php echo $this->global_model->getItem('warehouses', 'id', $transferRow->destination_id, 'warehouseName');  ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('address'); ?></label>
														<?php $address = $this->global_model->getItem('warehouses', 'id', $transferRow->destination_id, 'address'); ?>
														<textarea class="form-control" name="ApprovaldestinationAddress" id="ApprovaldestinationAddress" value="" READONLY><?php echo ($address) ? format_multiline_address($address, 'text') : ''; ?>
															 </textarea>
													</div>
												</div>

												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('contact_name'); ?></label>
														<input type="text" class="form-control" name="ApprovaldestinationManager" id="ApprovaldestinationManager" value="<?php echo $this->global_model->getItem('warehouses', 'id', $transferRow->destination_id, 'manager')  ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('phone'); ?></label>
														<input type="text" class="form-control" name="ApprovaldestinationPhone" id="ApprovaldestinationPhone" value="<?php echo $this->global_model->getItem('warehouses', 'id', $transferRow->destination_id, 'contact')  ?>" READONLY>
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
														<table class="table custom-table small" id="transferProductList" width="100%">
                                                            <thead>
                                                                <th width="20%">SKU</th>
																<th width="20%"><?php echo $this->lang->line('name'); ?></th>
																<th width="15%"><?php echo $this->lang->line('qty_transferred'); ?></th>
																<th width="15%"><?php echo $this->lang->line('qty_approved'); ?></th>
																<th width="15%"><?php echo $this->lang->line('qty_approved_by_receiver'); ?></th>
																<th width="30%"><?php echo $this->lang->line('storage_location'); ?></th>
															</thead>
															<tbody>
                                                                <?php
                                                                $ct = 0;
                                                                if (!empty($transferDetails) && is_iterable($transferDetails)) {
                                                                    foreach ($transferDetails as $detail) { $productId = $detail->product_id;
                                                                        $getProduct = $this->global_model->getSingleRow('products', ['product_id' => $productId], 'product_name, sku_part_number, asset_location');
                                                                        $ct++;
                                                                        echo '<tr>';
                                                                        $sku = !empty($getProduct->sku_part_number) ? $getProduct->sku_part_number : 'NA';
                                                                        echo '<td><input type="hidden" class="form-control control-sm " name="transferPrId[]" value="' . $productId . '" />' . $sku . '</td>';
                                                                        echo '<td>' . ($getProduct->product_name ?? 'NA') . '</td>';
                                                                        $qtyPlanned = (int)floor($detail->qty);
                                                                        $qtyAppr    = (int)floor($detail->qty_appr);
                                                                        $qtyRecv    = (int)floor($this->global_model->getItemMultiConditions('transfer_received', ['transfer_id' => $detail->transfer_id, 'product_id' => $productId], 'qty_appr'));
                                                                        echo '<td>' . $qtyPlanned . '</td>';
                                                                        echo '<td>' . $qtyAppr . '</td>';
                                                                        echo '<td>' . $qtyRecv . '</td>';
                                                                        echo '<td>'. ($getProduct->asset_location??'NA') .'</td>';
                                                                        echo '</tr>';
                                                                    }
                                                                } else {
                                                                    echo '<tr><td colspan="6"><div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> No transfer details found.</div></td></tr>';
                                                                }
                                                                ?>
															</tbody>
														</table>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('notes'); ?></label>
														<textarea type="text" class="form-control" name="reason" id="reason" disabled> <?php echo $transferRow->reason ?: ($transferRow->reason_endside ?: 'NA'); ?> </textarea>
													</div>
												</div>
												 <div class="row justify-content-center col-12 m-3">
													<a class="btn btn-info col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" href="<?php echo base_url('transfers/issued'); ?>"> <i class="fa fa-arrow-left mb-1"> </i> <?php echo $this->lang->line('go_back'); ?> </a>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_name'); ?></label>
														<input type="text" class="form-control control-sm" value="<?php echo isset($driverDetails->driver_name)?$driverDetails->driver_name:'NA' ; ?>" >
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('vehicle_registration'); ?></label>
														<input type="text" class="form-control control-sm" value="<?php echo isset($driverDetails->vehicle_registration) ? $driverDetails->vehicle_registration : 'NA'; ?>" >
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_id_number'); ?></label>
														<input type="text" class="form-control control-sm" value="<?php echo isset($driverDetails->driver_id_number)?$driverDetails->driver_id_number:'NA' ; ?>" >
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_picture'); ?></label>
														 <?php if(!empty($driverDetails->drive_image) && ($_SERVER['SERVER_NAME'] != 'localhost')) {
																$image_url = generateSignedUrl('uploads/driver/' . $driverDetails->drive_image);
																echo '<div class=" img-zoom"><img src="' .$image_url. '"   loading="lazy" alt="' . $driverDetails->driver_name . '" class="img-fluid content-img"></div>';
															  }  else { echo ':NA'; }
														 ?>
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('vehicle_image'); ?></label>
														 <?php if(!empty($driverDetails->vehicle_image) && ($_SERVER['SERVER_NAME'] != 'localhost')) {
														         $vehicle_url = generateSignedUrl('uploads/vehicle/' . $driverDetails->vehicle_image);
																 echo '<div class=" img-zoom"><img src="' .$vehicle_url. '"  loading="lazy" alt="' . $driverDetails->driver_name . '" class="img-fluid content-img"></div>';
															} else { echo ':NA'; }
														 ?>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- Driver details -->

							</div>
						</form>
					</div>
				</div>
			</div>