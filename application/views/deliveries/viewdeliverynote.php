			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('deliveries'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('view_order_delivery_details'); ?></li>
				</ol>
			</div>
			<div class="main-container">
				<?php
				/*** DELIVERY DATA **/
				$custOrderDate = $this->global_model->setDateFormat($orderRow->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
				if (!empty($orderRow->delivery_limit)) {
					$deliveryBeforeDate = '-'; $deliveryLimitVal = $orderRow->delivery_limit;
					if (!empty($deliveryLimitVal)) {
						if ($deliveryLimitVal != '0000-00-00' && $deliveryLimitVal != '1970-01-01') {
							$deliveryBeforeDate = date('d-m-Y', strtotime($deliveryLimitVal));
						}
					}
				} else {
					$deliveryBeforeDate = 'NA';
				}
				?>
				<div class="card">
					<div class="card-body">
						<form method="post" action="#">
							<div class="row">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">

												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('cpo_code'); ?></label>
														<input type="hidden" name="copId" value="<?php echo $orderRow->order_id; ?>" />
														<input type="text" class="form-control" value="<?php echo $orderRow->order_code; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('delivery_code'); ?></label>
														<input type="hidden" name="copId" value="<?php echo $orderRow->order_id; ?>" />
														<input type="text" class="form-control" name="deliveryCode" id="deliveryCode" value="<?php echo $deliveryDetails->delivery_code; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('date'); ?></label>
														<input type="text" class="form-control min-today" name="deliveryDate" id="deliveryDate" value="<?php echo $deliveryDetails->datetime; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('from_warehouse'); ?></label>
														<input type="hidden" name="deliveryWarehouseId" value="<?php echo $orderRow->warehouse_id; ?>" />
														<input type="text" class="form-control" name="deliveryWarehouseName" id="deliveryWarehouseName" value="<?php echo $this->global_model->getItem('warehouses', 'id', $orderRow->warehouse_id, 'warehouseName');?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('customer'); ?></label>
														<input type="hidden" name="deliverySupplierId" value="<?php echo $orderRow->client_id; ?>" />
														<input type="text" class="form-control" name="deliverySupplierName" id="deliverySupplierName" value="<?php echo $this->global_model->getItem('users', 'id', $orderRow->client_id, 'fullName');?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('customer_order'); ?></label>
														<input type="hidden" name="deliveryCustOrderId" value="<?php echo $orderRow->order_id; ?>" />
														<input type="text" class="form-control" name="deliveryCustOrderCode" id="deliveryCustOrderCode" value="<?php echo $orderRow->order_code; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('order_date'); ?></label>
														<input type="text" class="form-control min-today" name="customerOrderDate" id="customerOrderDate" value="<?php echo $custOrderDate; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('delivery_before'); ?></label>
														<input type="text" class="form-control min-today" name="deliveryDeliveryDate" id="deliveryDeliveryDate" value="<?php echo $deliveryBeforeDate; ?>" READONLY>
													</div>
												</div>
												<!-- Adreess details -->
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('fullname'); ?></label>
														<input type="text" class="form-control" name="full_name" id="full_name" value="<?php echo $orderAddressDetails->full_name ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('email'); ?></label>
														<input type="email" class="form-control" name="email" id="email" value="<?php echo $orderAddressDetails->email ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('phone'); ?></label>
														<input type="text" class="form-control" name="phone" id="phone" value="<?php echo $orderAddressDetails->phone ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('pincode'); ?></label>
														<input type="text" class="form-control" name="pincode" id="pincode" value="<?php echo $orderAddressDetails->pincode ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('city'); ?></label>
														<input type="text" class="form-control" name="city" id="city" value="<?php echo $orderAddressDetails->city ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('state'); ?></label>
														<input type="text" class="form-control" name="state" id="state" value="<?php echo $orderAddressDetails->state ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('country'); ?></label>
														<input type="text" class="form-control" name="country" id="country" value="<?php echo $orderAddressDetails->country ?? ''; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('address'); ?></label>
														<textarea type="text" class="form-control" name="address" id="address" READONLY><?php echo ($orderAddressDetails->address) ? format_multiline_address($orderAddressDetails->address, 'text') : ''; ?></textarea>
													</div>
												</div>
												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('description'); ?></label>
														<textarea type="text" class="form-control" name="description" id="description" READONLY><?php echo ($orderAddressDetails->description) ? format_multiline_address($orderAddressDetails->description, 'text') : ''; ?> </textarea>
													</div>
												</div>
												<!-- Custom Inputs -->
												<?php $custom_inputs = json_decode($orderRow->custom_inputs, true); ?>
												<?php if (!empty($custom_inputs)) {
													foreach ($custom_inputs as $label => $value) { ?>
														<div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
															<div class="form-group">
																<label> <?= htmlspecialchars($label) ?> </label>
																<input type="text" class="form-control form-control-sm" value="<?php echo !empty(htmlspecialchars($value)) ? htmlspecialchars($value) : 'NA'; ?>" readonly>
															</div>
														</div>
												<?php } } ?>
											</div>
										</div>
									</div>
								</div>
								<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_name'); ?></label>
														<input type="text" class="form-control control-sm" value="<?php echo isset($driverDetails->driver_name) ? $driverDetails->driver_name : 'NA'; ?>">
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('vehicle_registration'); ?></label>
														<input type="text" class="form-control control-sm" value="<?php echo isset($driverDetails->vehicle_registration) ? $driverDetails->vehicle_registration : 'NA'; ?>">
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_id_number'); ?></label>
														<input type="text" class="form-control control-sm" value="<?php echo isset($driverDetails->driver_id_number) ? $driverDetails->driver_id_number : 'NA'; ?>">
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('driver_picture'); ?></label>
														<?php
														if (!empty($driverDetails->drive_image) && ($_SERVER['SERVER_NAME'] != 'localhost')) {
															$image_url = generateSignedUrl('uploads/driver/' . $driverDetails->drive_image);
															echo '<div class=" img-zoom"><img src="' . $image_url . '"   loading="lazy" alt="' . $driverDetails->driver_name . '" class="img-fluid content-img"></div>';
														} else { echo ':NA'; }
														?>
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('vehicle_image'); ?></label>
														<?php if (!empty($driverDetails->vehicle_image) && ($_SERVER['SERVER_NAME'] != 'localhost')) {
															$vehicle_url = generateSignedUrl('uploads/vehicle/' . $driverDetails->vehicle_image);
															echo '<div class=" img-zoom"><img src="' . $vehicle_url . '"  loading="lazy" alt="' . $driverDetails->driver_name . '" class="img-fluid content-img"></div>';
														} else { echo ':NA'; }
														?>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="table-responsive">
														<table class="table custom-table small" id="orderProductList" width="100%">
															<thead>
																<th width="25%">SKU</th>
																<th width="32%">Description</th>
																<th width="18%"><?php echo $this->lang->line('qty'); ?></th>
															</thead>
															<tbody>
																<?php
																$ct = 0;
																foreach ($orderDetails as $detail) {
																	$ct++;
																	$product = $this->global_model->getSingleRow('products', ['product_id' => $detail->product_id], 'product_name, product_barcode, sku_part_number, description, department_id, category_id, sub_category_id');
																	if(!empty($product)) {
																		echo '<tr>';
																		// Show SKU instead of barcode
																		$sku = !empty($product->sku_part_number) ? $product->sku_part_number : $product->product_barcode;
																		echo '<td>' . htmlspecialchars($sku) . '</td>';
																		// Show description instead of product name
																		$description = !empty($product->description) ? $product->description : $product->product_name;
																		echo '<td>' . htmlspecialchars($description) . '</td>';
																		echo '<td>' . $detail->qty . ' </td>';
																		echo '</tr>';
																	} else {
																		echo '<tr class="order-row"><td colspan="3"><div class="danger"><i class="fa fa-exclamation-triangle"></i> '.$this->lang->line("no_items_found").'</div></td></tr>';
																	}
																}
																?>
															</tbody>
														</table>
													</div>
													<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('note'); ?></label>
															<textarea type="text" class="form-control" readonly> <?php echo $orderRow->reason??'NA'; ?> </textarea>
														</div>
													</div>
												</div>
												<div class="row justify-content-center col-12 m-3">
													<a class="btn btn-info col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" href="<?php echo base_url('customers/deliveries'); ?>"> <i class="fa fa-arrow-left mb-1"> </i> <?php echo $this->lang->line('go_back'); ?> </a>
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