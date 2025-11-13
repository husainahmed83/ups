<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('customers'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('orders'); ?></li>
	</ol>
</div>
<div class="">
	<div class="main-container">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body">
					<ul class="top-icons pull-right text-info">
						<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 63)) { ?>
							<li>
								<a href="<?php echo base_url(); ?>customers/orders/new" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_customer_order'); ?>">
									<span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_customer_order'); ?></span>
								</a>
							</li>
						<?php } ?>
					</ul>
					<div class="table-responsive">
						<?php
						echo $this->session->flashdata('addOrderSuccess');
						echo $this->session->flashdata('addOrderError');
						echo $this->session->flashdata('request_rejected');
						echo $this->session->flashdata('addOrderWarning'); ?>

						<table id="customerOrders" class="table custom-table lpoTable txtTable ">
							<thead>
								<tr>
									<th></th>
									<th><?php echo $this->lang->line('date'); ?></th>
									<th><?php echo $this->lang->line('code'); ?></th>
									<th><?php echo $this->lang->line('customer'); ?></th>
									<th><?php echo $this->lang->line('delivery_before'); ?></th>
									<th width="300px"><?php echo $this->lang->line('note'); ?></th>
									<th class="text-center"><?php echo $this->lang->line('added_by'); ?></th>
									<th class="text-center"><?php echo $this->lang->line('status'); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$ct = 0;
								if (!empty($orders)) {
									foreach ($orders as $order) {
										$ct++;
										$c_name  = $this->global_model->getItem('clients', 'client_id', $order->client_id, 'full_name');
										$businessTitle = $this->global_model->getItem('clients', 'client_id', $order->client_id, 'business_title');
										$customerName = ucfirst($c_name) . ' (' . ucwords($businessTitle) . ')';
										if (empty($customerNameOld)) {
											$customerName = $this->global_model->getItem('users', 'id', $order->client_id, 'fullName');
										}
										$addedBy = '-';
										if(!empty($order->created_by)){
											$addedBy = $this->global_model->getItem('users', 'id', $order->created_by, 'fullName');
										} ?>

										<tr colspan="8" data-id="<?php echo $order->order_id; ?>" data-details='<table class="table table-striped">
												<thead>
													<tr class="info ml-5">
														<th class="text-primary"><?php echo $this->lang->line('serial_number') ?? 'Serial Number'; ?></th>
														<th class="text-primary"><?php echo $this->lang->line('sku_part_number'); ?></th>
														<th class="text-primary text-left"><?php echo $this->lang->line('name'); ?></th>
														<th class="text-primary text-center"><?php echo $this->lang->line('qty'); ?></th> 	
													</tr>
												</thead>	
												<tbody>
													<?php echo $this->delivery_model->displayOrderDetails($order->order_id); ?>
												</tbody>
											</table>'>
											<td class="expand" data-toggle="collapse" data-target="<?php echo '#order' . $order->order_id . $ct; ?>" class="accordion-toggle"><i class="fa fa-caret-right"></i></td>
											<td><?php
												if (isset($order->datetime)) {
													echo date('d-m-Y', strtotime($order->datetime));
												} else {
													echo '-';
												}
												?></td>
											<td><?php echo $order->order_code; ?></td>
											<td><?php echo decodeHtmlEntity(trim($customerName)); ?></td>
											<td class="text-left">
												<!--CHECK IF ORDER IS APPROVED -> GET THE DELIVERY DATE -->
												<?php
												if (!empty($order->delivery_limit)) {

													if($order->delivery_limit == '1970-01-01'){
														echo $this->global_model->setDateFormat($order->created_datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
													} else {
														echo $this->global_model->setDateFormat($order->delivery_limit, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat'));
													}
													
												} else {
													echo 'NA';
												}
												?>
											</td>
											<td><?php echo (isset($order->reason) && trim($order->reason) !== '') ? $order->reason : 'NA'; ?></td>
											<td class="text-center"> <?php echo (isset($addedBy) && trim($addedBy) !== '') ? $addedBy : 'NA'; ?> </td>
											<td class="text-center">
												<!--CHECK IF CUSTOMER ORDER IS APPROVED -->
												<?php  
												if (isset($order->approved)) {
													if ($order->approved == 1) {
														echo '<i class="fa fa-check-circle text-success"></i>';
													} else if ($order->approved == 2) {
														echo '<button class="btn btn-danger btn-sm"><span class="small">' . $this->lang->line("rejected") . '</span></button>';
													} else {
														/* IF AUTHORIZED TO APPROVE */
														echo '<form method="post" action="' . base_url('deliveries/delivery-note') . '">';
														echo '<input type="hidden" name="orderId" value="' . $order->order_id . '" />';
														if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 64)) {
															echo '<button class="btn btn-primary btn-sm"><span class="small">' . $this->lang->line("approve") . '</span></button>';
														}
														echo '</form>';
													}
												} else {
													echo '<form method="post" action="' . base_url('deliveries/view-order-details') . '">';
													echo '<input type="hidden" name="orderId" value="' . $order->order_id . '" />';
													if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 64)) {

														if ($order->request_status == 'rejected') {
															echo '<button class="btn btn-danger btn-sm"><span class="small">' . $this->lang->line("rejected") . '</span></button>';
														} else if ($order->request_status == 'accepted') {
															echo '<button class="btn btn-success btn-sm"><span class="small">' . $this->lang->line("accepted") . '</span></button>';
														} else if ($order->request_status == 'pending') {
															echo '<button class="btn btn-info btn-sm"><span class="small">' . $this->lang->line("pending") . '</span></button>';
														}
													}
													echo '</form>';
												}

												?>
											</td>

										</tr>

								<?php }
								} ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>