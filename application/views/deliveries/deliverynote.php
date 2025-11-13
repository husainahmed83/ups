			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('deliveries'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('delivery_note'); ?></li>
				</ol>
			</div>
			<div class="main-container">
				<?php
				/*** DELIVERY DATA **/
				//SET THE DELIVERY CODE /** You can change it as you like **/
				$deliveryCode = 'DLN-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('deliveries', 'delivery_id')) + 1), -4) . '-' . date('y');
				//SET FORMATTED date
				$todayDate = date("Y/m/d");
				$deliveryDate = $this->global_model->setDateFormat($todayDate, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
				$custOrderDate = $this->global_model->setDateFormat($orderRow->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
				if ($orderRow->limited_period == 1) {
					$deliveryBeforeDate = $this->global_model->setDateFormat($orderRow->delivery_limit, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
				} else {
					$deliveryBeforeDate = 'NA';
				}
				?>
				<div class="card">
					<div class="card-body">
						<form method="post" action="<?php echo base_url('deliveries/savedeliverynote'); ?>">
							<div class="row">

								<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('delivery_code'); ?></label>
														<input type="hidden" name="copId" value="<?php echo $orderRow->order_id; ?>" />
														<input type="text" class="form-control" name="deliveryCode" id="deliveryCode" value="<?php echo $deliveryCode; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('date'); ?></label>
														<input type="text" class="form-control min-today" name="deliveryDate" id="deliveryDate" value="<?php echo $deliveryDate ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('from_warehouse'); ?></label>
														<input type="hidden" name="deliveryWarehouseId" value="<?php echo $orderRow->warehouse_id; ?>" />
														<input type="text" class="form-control" name="deliveryWarehouseName" id="deliveryWarehouseName" value="<?php echo $this->global_model->getItem('warehouses', 'id', $orderRow->warehouse_id, 'warehouseName')  ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('customer'); ?></label>
														<input type="hidden" name="deliverySupplierId" value="<?php echo $orderRow->client_id; ?>" />
														<input type="text" class="form-control" name="deliverySupplierName" id="deliverySupplierName" value="<?php echo $this->global_model->getItem('users', 'id', $orderRow->client_id, 'fullName')  ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('customer_order'); ?></label>
														<input type="hidden" name="deliveryCustOrderId" value="<?php echo $orderRow->order_id; ?>" />
														<input type="text" class="form-control" name="deliveryCustOrderCode" id="deliveryCustOrderCode" value="<?php echo $orderRow->order_code; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('order_date'); ?></label>
														<input type="text" class="form-control min-today" name="customerOrderDate" id="customerOrderDate" value="<?php echo $custOrderDate; ?>" READONLY>
													</div>
												</div>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('delivery_before'); ?></label>
														<input type="text" class="form-control min-today" name="deliveryDeliveryDate" id="deliveryDeliveryDate" value="<?php echo $deliveryBeforeDate; ?>" READONLY>
													</div>
												</div>

												<!-- Adreess details -->
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('fullname'); ?></label>
														<input type="text" class="form-control" name="full_name" id="full_name" value="<?php echo $orderAddressDetails->full_name ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('email'); ?></label>
														<input type="email" class="form-control" name="email" id="email" value="<?php echo $orderAddressDetails->email ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('phone'); ?></label>
														<input type="text" class="form-control" name="phone" id="phone" value="<?php echo $orderAddressDetails->phone ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('pincode'); ?></label>
														<input type="text" class="form-control" name="pincode" id="pincode" value="<?php echo $orderAddressDetails->pincode ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('city'); ?></label>
														<input type="text" class="form-control" name="city" id="city" value="<?php echo $orderAddressDetails->city ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('state'); ?></label>
														<input type="text" class="form-control" name="state" id="state" value="<?php echo $orderAddressDetails->state ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('country'); ?></label>
														<input type="text" class="form-control" name="country" id="country" value="<?php echo $orderAddressDetails->country ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('address'); ?></label>
														<textarea type="text" class="form-control" name="address" id="address" READONLY> <?php
																																			if (!empty($orderAddressDetails) && !empty($orderAddressDetails->address)) {
																																				echo format_multiline_address($orderAddressDetails->address, 'text');
																																			} else {
																																				echo ''; // fallback if blank
																																			}
																																			?></textarea>

													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('description'); ?></label>
														<textarea type="text" class="form-control" name="description" id="description" READONLY><?php if (!empty($orderAddressDetails) && !empty($orderAddressDetails->description)) {
																																					echo format_multiline_address($orderAddressDetails->description, 'text');
																																				} else {
																																					echo ''; // fallback if blank
																																				} ?></textarea>
													</div>
												</div>
												<!-- Custom inputs -->
												<?php $custom_inputs = json_decode($orderRow->custom_inputs, true); ?>
												<?php if (!empty($custom_inputs)) {
													foreach ($custom_inputs as $label => $value) { ?>

														<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
															<div class="form-group">
																<label> <?= htmlspecialchars($label) ?> </label>
																<input type="text" class="form-control form-control-sm"
																	value="<?php echo !empty(htmlspecialchars($value)) ? htmlspecialchars($value) : 'NA'; ?>"
																	readonly>
															</div>
														</div>
												<?php }
												} ?>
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
																<th width="25%"><?php echo $this->lang->line('serial_number'); ?></th>
																<th width="32%"><?php echo $this->lang->line('name'); ?></th>
																<th width="18%"><?php echo $this->lang->line('cpo_qty'); ?></th>
																<th width="25%"><?php echo $this->lang->line('qty_approved'); ?></th>
															</thead>
															<tbody>
																<?php
																$ct = 0;
																if (!empty($orderDetails)) {

																	foreach ($orderDetails as $detail) {
																		$ct++;
																		echo '<tr>';
																		echo '<td><input type="hidden" class="form-control control-sm " name="cpoPrId[]" value="' . $detail->product_id . '" />' . ($this->global_model->getItem('products', 'product_id', $detail->product_id, 'sku_part_number')??'NA') . '</td>';
																		echo '<td>' . ($this->global_model->getItem('products', 'product_id', $detail->product_id, 'product_name')??'NA') . '</td>';
                                                                        echo '<td><input type="hidden" class="form-control control-sm " name="cpoQty[]" value="' . $detail->qty . '" />' . $this->global_model->setNumberFormat($detail->qty) . '</td>';
																		echo '<td><input type="number" class="form-control control-sm " name="apprQty[]" value="' . $detail->qty . '" READONLY /></td>';
																		echo '</tr>';
																	}
																} else {
																	echo '<tr class="order-row"><td colspan="4"><div class="danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("no_items_found") . '</div></td></tr>';
																}
																?>
															</tbody>
														</table>
													</div>
													<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('note'); ?></label>
															<textarea type="text" class="form-control" name="reason" id="reason"></textarea>
														</div>
													</div>
												</div>
												<?php if (!empty($orderDetails)) { ?>
													<div class="row justify-content-center col-12 m-3">
														<button type="submit" name="status_request[]" id="savedeliveryNote" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="accept"><i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('save_deliverynote'); ?></button>
														<button type="submit" name="status_request[]" id="" class="btn btn-danger col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" value="rejected"><i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('reject_request'); ?> </button> </button>
													</div>
												<?php } else { ?>
													<div class="row justify-content-center col-12 m-3">
														<a class="btn btn-info col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" href="<?php echo base_url('customers/orders'); ?>"> <i class="fa fa-arrow-left mb-1"> </i> <?php echo $this->lang->line('go_back'); ?> </a>
													</div>

												<?php } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>