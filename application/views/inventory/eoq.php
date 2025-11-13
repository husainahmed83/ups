			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('inventory_control'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('economic_order_qty'); ?></li>
				</ol>

			</div>
			<div class="">
				<div class="main-container">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">

								<div class="table-responsive">

									<!-- <table id="fixedHeader" class="table custom-table eoqTable" width="100%"> -->
									<table id="fixedHeaderAjaxTable" class="table custom-table eoqTable" width="100%" baseUrl="inventory/getEOQAjax">
										<thead>
											<tr>
												<th rowspan="2"><?php echo $this->lang->line('product'); ?></th>
												<th colspan="3" scope='colgroup' class="text-center"><?php echo $this->lang->line('monthly_eoq'); ?></th>
												<th colspan="3" scope='colgroup' class="text-center"><?php echo $this->lang->line('quarterly_eoq'); ?></th>
												<th colspan="3" scope='colgroup' class="text-center"><?php echo $this->lang->line('halfyearly_eoq'); ?></th>
												<th colspan="3" scope='colgroup' class="text-center"><?php echo $this->lang->line('annual_eoq'); ?></th>
											</tr>
											<tr>
												<th scope="col"><?php echo $this->lang->line('sales'); ?></th>
												<th scope="col"><?php echo $this->lang->line('eoq'); ?></th>
												<th scope="col"><?php echo $this->lang->line('st'); ?></th>
												<th scope="col"><?php echo $this->lang->line('sales'); ?></th>
												<th scope="col"><?php echo $this->lang->line('eoq'); ?></th>
												<th scope="col"><?php echo $this->lang->line('st'); ?></th>
												<th scope="col"><?php echo $this->lang->line('sales'); ?></th>
												<th scope="col"><?php echo $this->lang->line('eoq'); ?></th>
												<th scope="col"><?php echo $this->lang->line('st'); ?></th>
												<th scope="col"><?php echo $this->lang->line('sales'); ?></th>
												<th scope="col"><?php echo $this->lang->line('eoq'); ?></th>
												<th scope="col"><?php echo $this->lang->line('st'); ?></th>
											</tr>
										</thead>
										<tbody>
											<tr id="customLoaderRow">
												<td colspan="12" style="text-align: center; padding: 40px;">
													<i class="fa fa-spinner fa-spin fa-3x text-primary"></i>
												</td>
											</tr>
											<?php /*
											$ct = 0;
											$currentDate = date('m/d/Y');
											$monthBeginDate = date('m/d/Y', strtotime('-1 month'));
											$threeMonthBeginDate = date('m/d/Y', strtotime('-3 months'));
											$sixMonthBeginDate = date('m/d/Y', strtotime('-6 months'));
											$yearBeginDate = date('m/d/Y', strtotime('-1 year'));

											if ($products) {
												foreach ($products as $product) {
													$ct++;

													$alert = '';

											?>
													<tr>
														<td>
															<b class="mt-0 mb-1"><?php echo $product->product_name; ?></b>
															<p class="m-0 font-size-11"><i><?php echo $product->product_barcode; ?></i></p>
														</td>
														<td><?php echo $this->global_model->setNumberFormat(floatval($this->product_model->periodicSoldQty($product->product_id, $monthBeginDate, $currentDate))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>
														<td><?php echo $this->global_model->setNumberFormat(ceil(floatval($this->inventory_model->calculateEOQ($product->product_id, $monthBeginDate, $currentDate, 1)))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>
														<td>
															<?php
															echo !empty($alert) ? $alert : '-';
															?>
														</td>

														<td><?php echo $this->global_model->setNumberFormat(floatval($this->product_model->periodicSoldQty($product->product_id, $threeMonthBeginDate, $currentDate))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>

														<td><?php echo $this->global_model->setNumberFormat(ceil(floatval($this->inventory_model->calculateEOQ($product->product_id, $threeMonthBeginDate, $currentDate, 3)))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>

														<td>
															<?php
															echo !empty($alert) ? $alert : '-';
															?>
														</td>
														<td><?php echo $this->global_model->setNumberFormat(floatval($this->product_model->periodicSoldQty($product->product_id, $sixMonthBeginDate, $currentDate))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>
														<td><?php echo $this->global_model->setNumberFormat(ceil(floatval($this->inventory_model->calculateEOQ($product->product_id, $threeMonthBeginDate, $currentDate, 6)))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>
														<td>
															<?php
															echo !empty($alert) ? $alert : '-';
															?>
														</td>
														<td><?php echo $this->global_model->setNumberFormat(floatval($this->product_model->periodicSoldQty($product->product_id, $yearBeginDate, $currentDate))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>
														<td><?php echo $this->global_model->setNumberFormat(ceil(floatval($this->inventory_model->calculateEOQ($product->product_id, $threeMonthBeginDate, $currentDate, 12)))) . ' ' . $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code'); ?></td>
														<td>
															<?php
															echo !empty($alert) ? $alert : '-';
															?>
														</td>
													</tr>
											<?php }
											} */
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>