			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('deliveries'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('load_delivery'); ?></li>
				</ol>
			</div>
			<div class="main-container">
				<?php
				/*** DELIVERY DATE FORMAT **/
				$delivDate = $deliveryRow->datetime;
				$warhId = $this->session->userdata('warehouseid');
				$deliveryDate = $this->global_model->setDateFormat($delivDate, $this->global_model->getItem('settings', 'warehouseId', $warhId, 'dateFormat'));
				?>
				<div class="card">
					<div class="card-body">

						<form method="post" action="<?php echo base_url('delivery/approveDeliveryLoading'); ?>">
							<div class="row">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
									<ul class="top-icons pull-right text-info">
										<li>
											<a href="<?php echo base_url(); ?>customers/deliveries" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('Go to the list'); ?>">
												<span class="range-text"> <i class="fa fa-backward"></i> <?php echo $this->lang->line('go_back'); ?></span>
											</a>
										</li>
									</ul>
								</div>

								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('assign_to'); ?></label>
														<select class="form-control select2" name="assign_to" id="assign_to" required>
															<option value=""><?php echo $this->lang->line('select_user'); ?> </option>
															<?php foreach ($users as $user) { ?>
																<option value="<?php echo $user->id; ?>" <?php if (!empty($orderRow)) {
																												if ($orderRow == $user->id) {
																													echo 'selected';
																												}
																											} ?>><?php echo $user->fullName; ?> (<?php echo $user->username; ?>)</option>
															<?php } ?>
														</select>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('code'); ?></label>
														<input type="hidden" name="loadingDeliveryId" value="<?php echo $deliveryRow->delivery_id; ?>" />
														<input type="text" class="form-control control-sm" name="loadingDeliveryCode" id="loadingDeliveryCode" value="<?php echo $deliveryRow->delivery_code; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('date'); ?></label>
														<input type="hidden" name="loadingDeliveryDate" value="<?php echo $deliveryRow->datetime; ?>" />
														<input type="text" class="form-control control-sm min-today" name="loadingDelivDate" id="loadingDelivDate" value="<?php echo $deliveryDate ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('from_warehouse'); ?></label>
														<input type="hidden" name="loadingWarehouse" value="<?php echo $deliveryRow->warehouse_id; ?>" />
														<input type="text" class="form-control control-sm" name="loadingDelivWarehouse" id="loadingDelivWarehouse" value="<?php echo $this->global_model->getItem('warehouses', 'id', $deliveryRow->warehouse_id, 'warehouseName'); ?>" READONLY>
													</div>
												</div>
											</div>
											<div class="row mt-3">
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('delivery_date'); ?></label>
														<input type="date" class="form-control control-sm min-today" name="loadingDeliveryDate" id="loadingDeliveryDate" value="<?php echo date('Y-m-d'); ?>" REQUIRED>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('vehicle_registration'); ?></label>
														<input type="text" class="form-control control-sm" name="loadingVehicleRegistration" id="loadingVehicleRegistration" value="">
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_name'); ?></label>
														<input type="text" class="form-control control-sm" name="loadingDriverName" id="loadingDriverName" value="">
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_id_number'); ?></label>
														<input type="text" class="form-control control-sm" name="loadingDriverIdNumber" id="loadingDriverIdNumber" value="">
													</div>
												</div>
											</div>
											<div class="row">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
													<button type="submit" name="deliveryPackingList" id="deliveryPackingList" class="btn btn-primary col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12"><i class="fa fa-print"></i> <?php echo $this->lang->line('approve_loading'); ?></button>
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