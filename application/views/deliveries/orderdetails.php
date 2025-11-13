			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('deliveries'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('view_order_details'); ?></li>
				</ol>

			</div>
			<div class="main-container">
				<?php
				/*** DELIVERY DATA **/
				//SET THE DELIVERY CODE /** You can change it as you like **/
				$deliveryCode = 'DLN-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('deliveries', 'delivery_id')) + 1), -4) . '-' . date('y');

				if (isset($orderRow->order_date)) {
					$orderDate = $orderRow->order_date;
				} else {
					$orderDate  = date("Y/m/d");
				}

				$orderDate  = $this->global_model->setDateFormat($orderDate, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));

				$custOrderDate = $this->global_model->setDateFormat($orderRow->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));

				$deliveryBeforeDate = $this->global_model->setDateFormat($orderRow->delivery_limit, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));

				?>
				<div class="card">
					<div class="card-body">
						<form method="post" action="<?php echo base_url('deliveries/updateOrderStatus'); ?>">
							<div class="row">

								<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
									<div class="card">
										<div class="card-body border border-gray">
											<div class="row">

												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('customer'); ?></label>
														<input type="hidden" name="deliveryCode" id="deliveryCode" value="<?php echo $deliveryCode; ?>">
														<input type="hidden" name="order_id" value="<?php echo $orderRow->order_id; ?>" />
														<input type="hidden" name="agent_id" value="<?php echo $orderRow->agent_id; ?>" />
														<input type="hidden" name="deliverySupplierId" value="<?php echo $orderRow->client_id; ?>" />

														<?php $clientName = $this->global_model->getItem('clients', 'client_id', $orderRow->client_id, 'full_name');
														if (empty($clientName)) {
															$clientName = $this->global_model->getItem('users', 'id', $orderRow->client_id, 'fullName');
														} ?>
														<input type="text" class="form-control" name="deliverySupplierName" id="deliverySupplierName" value="<?= $clientName ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('date'); ?></label>
														<input type="text" class="form-control" name="deliveryDate" id="deliveryDate" value="<?php echo $orderDate; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('from_warehouse'); ?></label>
														<input type="hidden" name="deliveryWarehouseId" value="<?php echo $orderRow->warehouse_id; ?>" />
														<input type="text" class="form-control" name="deliveryWarehouseName" id="deliveryWarehouseName" value="<?php echo $this->global_model->getItem('warehouses', 'id', $orderRow->warehouse_id, 'warehouseName')  ?>" READONLY>
													</div>
												</div>
 
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('customer_order'); ?></label>
														<input type="hidden" name="deliveryCustOrderId" value="<?php echo $orderRow->order_id; ?>" />
														<input type="text" class="form-control" name="custOrderCode" id="deliveryCustOrderCode" value="<?php echo $orderRow->order_code; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('order_date'); ?></label>
														<input type="text" class="form-control" name="custOrderDate" id="customerOrderDate" value="<?php echo $custOrderDate; ?>" READONLY>
													</div>
												</div>

												<?php 
												if (!empty($deliveryLimitVal)) {
													if ($deliveryLimitVal != '0000-00-00' && $deliveryLimitVal != '1970-01-01') {
														$deliveryLimit = date('d-m-Y',strtotime($deliveryLimitVal));
													}
												} ?>
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('delivery_before'); ?></label>
														<input type="text" class="form-control" name="deliveryBeforeDate" id="deliveryDeliveryDate" value="<?php echo $deliveryBeforeDate; ?>" READONLY>
													</div>
												</div>

												<!-- Address details -->
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('fullname'); ?></label>
														<input type="text" class="form-control" name="full_name" id="full_name" value="<?php echo $orderRow->full_name ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('email'); ?></label>
														<input type="email" class="form-control" name="email" id="email" value="<?php echo $orderRow->email ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('phone'); ?></label>
														<input type="text" class="form-control" name="phone" id="phone" value="<?php echo $orderRow->phone ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('pincode'); ?></label>
														<input type="text" class="form-control" name="pincode" id="pincode" value="<?php echo $orderRow->pincode ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('city'); ?></label>
														<input type="text" class="form-control" name="city" id="city" value="<?php echo $orderRow->city ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('state'); ?></label>
														<input type="text" class="form-control" name="state" id="state" value="<?php echo $orderRow->state ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('country'); ?></label>
														<input type="text" class="form-control" name="country" id="country" value="<?php echo $orderRow->country ?? ''; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('address'); ?></label>
														<textarea type="text" class="form-control" name="address" id="address" READONLY><?php echo ($orderRow->address) ? format_multiline_address($orderRow->address, 'text') : ''; ?></textarea>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('description'); ?></label>
														<textarea type="text" class="form-control" name="description" id="description" READONLY><?php echo $orderRow->description ?? ''; ?></textarea>
													</div>
												</div>

												<!-- Adreess details -->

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
																<th width="25%"><?php echo $this->lang->line('barcode'); ?></th>
																<th width="32%"><?php echo $this->lang->line('name'); ?></th>
																<th width="18%"><?php echo $this->lang->line('cpo_qty'); ?></th>
																<th width="25%"><?php echo $this->lang->line('qty_approved'); ?></th>
															</thead>
															<tbody>
																<?php
																$ct = 0;
																$orderDetails = json_decode($orderRow->products_details);
																foreach ($orderDetails as $detail) {
																	$ct++;
																	echo '<tr>';
																	echo '<td><input type="hidden" class="form-control control-sm " name="cpoPrId[]" value="' . $detail->product_id . '" />' . $this->global_model->getItem('products', 'product_id', $detail->product_id, 'product_barcode') . '</td>';
																	echo '<td>' . $this->global_model->getItem('products', 'product_id', $detail->product_id, 'product_name') . '</td>';
																	echo '<td><input type="hidden" class="form-control control-sm " name="cpoQty[]" value="' . $detail->qty . '" />' . $this->global_model->setNumberFormat($detail->qty) . '</td>';
																	echo '<td><input type="number" class="form-control control-sm " name="apprQty[]" value="' . $detail->qty . '"  READONLY /></td>';
																	echo '</tr>';
																}
																?>
															</tbody>
														</table>

													</div>
												</div>

												<?php if ($orderRow->status == 'pending') { ?>

													<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
														<button type="submit" name="accept_order" id="acceptOrder" class="btn btn-primary col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" value="accept"> <i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('accept_order'); ?> </button>
													</div>
													<br> <br>

													<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
														<button type="submit" name="reject_order" id="rejectOrder" class="btn btn-info col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" value="rejected"> <i class="fa fa-times mb-1"></i> <?php echo $this->lang->line('reject_order'); ?> </button>
													</div>

												<?php }
												if ($orderRow->status == 'rejected') { ?>
													<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
														<button type="submit" name="accept_order" id="acceptOrder" class="btn btn-primary col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" value="accept"> <i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('accept_order'); ?> </button>
													</div>
													<br> <br>
													<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
														<a type="button" class="btn btn-info col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" href="<?php echo base_url('customers/orders/request-list'); ?>"> <i class="fa fa-arrow-left mb-1"> </i> <?php echo $this->lang->line('go_back'); ?> </a>
													</div>
												<?php }  ?>

											</div>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>