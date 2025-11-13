			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('deliveries'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('returns'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('new_delivery_return'); ?></li>
				</ol>
			</div>
			<div class="main-container">
				<div class="card">
					<div class="card-body">
						<div class="row">
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 43)) { ?>
										<li>
											<a href="<?php echo base_url('deliveries/returns'); ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('delivery_returns'); ?>">
												<span class="range-text"> <i class="fa fa-forward"></i> <?php echo $this->lang->line('delivery_returns'); ?></span>
											</a>
										</li>
									<?php } ?>
								</ul>
							</div>
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12"> <?php echo $this->session->flashdata('addReturnError'); ?> </div>
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<div class="row">
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 ">
										<div class="card">
											<div class="card-body border border-gray">
												<form method="post" action="<?php echo base_url('deliveries/returns/new'); ?>">
													<div class="row">
														<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
															<div class="form-group">
																<label><?php echo $this->lang->line('enter_delivery_code'); ?></label>
																<input type="text" class="form-control form-control-sm" name="returnDeliveryCode" id="returnDeliveryCode" value="<?php if (isset($orderRow)) { echo $orderRow->order_code; } ?>" REQUIRED>
															</div>
															<span class="text-danger" id="returnDeliveryCodeError"><?php if (isset($errorDeliveryExist)) { echo $errorDeliveryExist; } ?></span>
														</div>
														<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
															<div class="form-group">
																<button type="submit" name="returnFindDelivery" id="returnFindDelivery" class="btn btn-info" style="margin-top:30px;"><i class="fa fa-search"></i> <?php echo $this->lang->line('find_delivery'); ?></button>
															</div>
															<span class="text-danger" id="returnDeliveryCodeError"></span>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>

									<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
										<div class="card">
											<div class="card-body border border-gray">
												<div class="row">
													<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('order_code'); ?></label>
															<input type="text" class="form-control form-control-sm" name="returnOrderCode" id="returnDeliveryDelivCode" value="<?php if (isset($orderRow)) {
																																													echo $orderRow->order_code;
																																												} ?>" DISABLED>
														</div>
													</div>
													<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('delivery_code'); ?></label>
															<input type="text" class="form-control form-control-sm" name="returnDeliveryDelivCode" id="returnDeliveryDelivCode" value="<?php if (isset($deliveryRow)) {
																																															echo $deliveryRow->delivery_code;
																																														} ?>" DISABLED>
														</div>
													</div>
													<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('delivery_date'); ?></label>
															<input type="text" class="form-control form-control" name="returnDeliveryDelivDate" id="returnDeliveryDelivDate" value="<?php if (isset($deliveryRow)) {
																																														echo $this->global_model->setDateFormat($deliveryRow->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
																																													} ?>" DISABLED>
														</div>
													</div>
													<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('customer'); ?></label>
															<input type="text" class="form-control form-control-sm" name="returnDeliveryCustomer" id="returnDeliveryCustomer" value="<?php if (isset($deliveryRow)) {
																																															echo $this->global_model->getItem('users', 'id', $deliveryRow->client_id, 'fullName');
																																														} ?>" DISABLED>
														</div>
													</div>
													<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
														<div class="form-group">
															<label><?php echo $this->lang->line('to_warehouse'); ?></label>
															<input type="text" class="form-control form-control-sm" name="returnDeliveryWarhouse" id="returnDeliveryWarhouse" value="<?php if (isset($deliveryRow)) {
																																															echo $this->global_model->getItem('warehouses', 'id', $deliveryRow->warehouse_id, 'warehouseName');
																																														} ?>" DISABLED>
														</div>
													</div>

												</div>
											</div>
										</div>
									</div>

								</div>
							</div>

							<div class="col-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<div class="card">
									<div class="card-body border border-gray">
										<form method="post" action="<?php echo base_url('deliveries/newreturn/save'); ?>">
											<div class="row">
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('return_code'); ?></label>
														<?php
														// SET THE RETURN CODE /** You can change it as you like **/
														$returnCode = 'RET-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('returns', 'id')) + 1), -4) . '-' . date('y');
														?>
														<input type="text" class="form-control form-control-sm" name="returnDeliveryRetCode" id="returnDeliveryRetCode" value="<?php echo $returnCode; ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('return_date'); ?></label>
														<!-- DELIVERY ID -->
														<input type="hidden" name="returnDelivId" value="<?php if (isset($deliveryRow)) {
																												echo $deliveryRow->delivery_id;
																											} ?>" />
														<!-- CUSTOMER -->
														<input type="hidden" name="retDelivCustomer" value="<?php if (isset($deliveryRow)) {
																												echo $deliveryRow->client_id;
																											} ?>">
														<!-- RETURNED TO WAREHOUSE -->
														<input type="hidden" name="retDelivWarehouse" value="<?php if (isset($deliveryRow)) {
																													echo $deliveryRow->warehouse_id;
																												} ?>">
														<!-- RETURN DATE -->
														<input type="date" class="form-control form-control min-today" name="returnDeliveryRetDate" id="returnDeliveryRetDate" value="<?php echo date('Y-m-d'); ?>" REQUIRED>
													</div>
												</div>

												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
													<div class="form-group">
														<label><?php echo $this->lang->line('return_reference'); ?></label>
														<input type="text" class="form-control form-control-sm" name="returnDeliveryRetReference" id="returnDeliveryRetReference" value="" REQUIRED>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<div class="table-responsive">
														<!-- LIST OF PRODUCTS -->
														<table class="table custom-table txtTable" id="" width="100%">
															<thead>
																<th width="15px"><?php echo $this->lang->line('product_details'); ?></th>

																<th width="15px"><?php echo $this->lang->line('category'); ?>
																	<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
																		<button type="button" class="btn btn-sm btn-outline-primary ms-2 ml-1 pb-1" title="Add Category" data-toggle="modal" data-target="#addNewCategoryModal"><i class="fa fa-plus"></i></button> <?php } ?>
																</th>

																<th width="15px"><?php echo $this->lang->line('sub_category'); ?>
																	<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 87)) { ?>
																		<button type="button" class="btn btn-sm btn-outline-primary ms-2 ml-1 pb-1" title="Add Sub Category" data-toggle="modal" data-target="#addNewsubCategoryModal"><i class="fa fa-plus"></i></button> <?php } ?>
																</th>

																<th width="15px"><?php echo $this->lang->line('department'); ?>
																	<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 87)) { ?>
																		<button type="button" class="btn btn-sm btn-outline-primary ms-2 ml-1 pb-1" title="Add Department" data-toggle="modal" data-target="#addnewdepartment"><i class="fa fa-plus"></i></button> <?php } ?>
																</th>

																<th width="9px"><?php echo $this->lang->line('deliv_qty'); ?></th>
																<th width="9px"> <?php echo $this->lang->line('ret_qty'); ?></th>
																<th width="20px"><?php echo $this->lang->line('ret_reason'); ?></th>
															</thead>
															<tbody>
																<?php
																$ct = 0;
																if (isset($deliveryDetails)) {
																	if (!empty($deliveryDetails)) {
																		foreach ($deliveryDetails as $detail) {

																			$product = $this->global_model->getSingleRow('products', ['product_id' => $detail->product_id], 'product_name, product_barcode, department_id, category_id, sub_category_id');

																			$optionsCategory = $optionsSubCategory = $optionsDepartment = NULL;
																			$deptStatus = $catStatus = $selected = '';

																			$optionsDepartment = '<select class="form-control select2 department_id" name="department_id[]" id="department_id1" ><option>Select Department</option>';

																			if (!empty($department)) {
																				foreach ($department as $dept_name) {

																					if (isset($product->department_id)) {
																						$deptStatus = ($dept_name->department_id == $product->department_id) ? 'selected' : '';
																					}
																					$optionsDepartment .= '<option value="' . $dept_name->department_id . '" ' . $deptStatus . '>' . ucfirst($dept_name->department_name) . '</option>';
																				}
																			}

																			$optionsDepartment .= '</select>';

																			$optionsCategory = '<select class="form-control select2 productCategory" name="category_id[]"><option>Select Category</option>';

																			foreach ($category as $cat_name) {
																				if (isset($product->category_id)) {
																					$catStatus = ($cat_name->category_id == $product->category_id) ? 'selected' : '';
																				}
																				$optionsCategory .= '<option value="' . $cat_name->category_id . '" ' . $catStatus . '>' . $cat_name->category_name . '</option>';
																			}

																			$optionsCategory .= '</select>';

																			$optionsSubCategory = '<select class="form-control select2 productSubCategory" name="sub_category_id[]" >';

																			$optionsSubCategory .= '<option value="">' . $this->lang->line('select_sub_category') . '</option>';

																			if (!empty($subCategory)) {
																				foreach ($subCategory as $datum) {
																					if (property_exists($product, 'sub_category_id')) {
																						$selected = ($datum->sub_category_id == $product->sub_category_id) ? 'selected' : '';
																					}
																					$optionsSubCategory .= '<option value="' . htmlspecialchars($datum->sub_category_id) . '" ' . $selected . '>' . htmlspecialchars($datum->sub_category_name) . '</option>';
																				}
																			}

																			$optionsSubCategory .= '</select>';

																			$product_name    = (is_object($product) && !empty($product->product_name)) ? $product->product_name : 'NA';
																			$product_barcode = (is_object($product) && !empty($product->product_barcode)) ? $product->product_barcode : 'NA';

																			$ct++;

																			echo '<tr>';

																			echo '<td width="15px" ><input type="hidden" class="form-control control" name="delivPrId[]" value="' . $detail->product_id . '" />' . $product_name . '<br><span class="text-muted">' . $product_barcode . '</td>';

																			echo '<td width="15px" >' . $optionsCategory . '</td>';
																			echo '<td width="15px" class="subcategories_div" >' . $optionsSubCategory . '</td>';

																			echo '<td width="15px">' . $optionsDepartment . '</td>';

																			echo '<td width="9px"><input type="number" class="form-control checkReturnQty" name="deliveredQty[]" value="' . $detail->qty . '" min="1" step="1" id="checkReturnQty' . $detail->id . '"/> </td>';

																			echo '<td width="9px"><input type="number" class="form-control checkReturnQty checkInputVal" name="returnedQty[]" min="1" step="1" data-id="' . $detail->id . '" /></td>';

																			echo '<td width="200px"><textarea class="form-control form-control" name="returnReason[]" /> </textarea> </td>';
																			echo '</tr>';
																		}
																	}
																} else {
																	echo '<tr>';
																	echo '<td colspan="7">';
																	echo '<div class="text-danger text-center"><h6><i class="fa fa-exclamation-triangle"></i>' . $this->lang->line('delivery_not_delivered_yet') . '</h6></div>';
																	echo '</td>';
																	echo '</tr>';
																}
																?>
															</tbody>
														</table>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
													<button type="submit" name="saveDeliveryReturn" id="saveDeliveryReturn" class="btn btn-primary col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" <?php if ($ct == 0) { echo 'DISABLED'; } ?>><i class="fa fa-save"></i> <?php echo $this->lang->line('save_returned_qty'); ?></button>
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