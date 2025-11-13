			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('inventory_control'); ?></li>
				</ol>

			</div>
			<div class="">
				<div class="main-container">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">
								<ul class="top-icons pull-right text-info">
									<li class="m-2">
										<form method="post" action="<?php echo base_url('inventory/index'); ?>">
											<input type="hidden" name="lastMonth" value="1" />
											<button type="submit"> <span class="range-text m-2"> <i class="fa fa-calendar"></i> <?php echo $this->lang->line('last_month'); ?></span></button>
										</form>
									</li>
									<li class="m-2">
										<form method="post" action="<?php echo base_url('inventory/index'); ?>">
											<input type="hidden" name="lastThreeMonths" value="1" />
											<button type="submit"> <span class="range-text m-2"> <i class="fa fa-calendar"></i> <?php echo $this->lang->line('last_3_months'); ?></span></button>
										</form>
									</li>
									<li class="m-2">
										<form method="post" action="<?php echo base_url('inventory/index'); ?>">
											<input type="hidden" name="lastSixMonths" value="1" />
											<button type="submit"> <span class="range-text m-2"> <i class="fa fa-calendar"></i> <?php echo $this->lang->line('last_6_months'); ?></span></button>
										</form>
									</li>
									<li class="m-2">
										<form method="post" action="<?php echo base_url('inventory/index'); ?>">
											<input type="hidden" name="lastYear" value="1" />
											<button type="submit"> <span class="range-text m-2"> <i class="fa fa-calendar"></i> <?php echo $this->lang->line('last_year'); ?></span></button>
										</form>
									</li>
 
								</ul>
								<div class="table-responsive">
 
									<table id="fixedHeaderAjaxTable" class="table custom-table inventoryTable txtTable" baseUrl="inventory/getInvProductsAjax">
										<thead>
											<tr>
												<th>SKU</th>
												<th><?php echo $this->lang->line('start'); ?><a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="<?php echo $this->lang->line('start_inventory'); ?>" data-content="<?php echo $this->lang->line('start_inventory_help'); ?>"> <i class="fa fa-question-circle text-warning"></i></a></th>

												<th><?php echo $this->lang->line('end'); ?><a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="<?php echo $this->lang->line('end_inventory'); ?>" data-content="<?php echo $this->lang->line('end_inventory_help'); ?>"> <i class="fa fa-question-circle text-warning"></i></a></th>

												<th class="text-right"><?php echo $this->lang->line('qty_sold'); ?></th>
												<th class="text-right"><?php echo $this->lang->line('stock'); ?></th>

												<th class="text-center"><?php echo $this->lang->line('inventory_turnover1'); ?><a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="<?php echo $this->lang->line('inventory_turnover'); ?>" data-content="<?php echo $this->lang->line('inventory_turnover_help'); ?>"> <i class="fa fa-question-circle text-warning"></i></a></th>

												<th class="text-center"><?php echo $this->lang->line('storage_period1'); ?><a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="<?php echo $this->lang->line('storage_period'); ?>" data-content="<?php echo $this->lang->line('storage_period_help'); ?>"> <i class="fa fa-question-circle text-warning"></i></a></th>
  
											</tr>
										</thead>
										<tbody>

										<tr id="customLoaderRow">
											<td colspan="7" style="text-align: center; padding: 40px;">
												<i class="fa fa-spinner fa-spin fa-3x text-primary"></i>
											</td>
										</tr>
											 
										</tbody>

									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>