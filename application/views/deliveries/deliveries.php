<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('deliveries'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('delivery_notes'); ?></li>
	</ol>

</div>
<div class="main-container">
	<div class="row">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body">
					<ul class="top-icons pull-right text-info">
						<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 63)) { ?>
							<li>
								<a href="<?php echo base_url(); ?>customers/orders/new" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_customer_order'); ?>"> <span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_customer_order'); ?></span>
								</a>
							</li>
						<?php } ?>

					</ul>

					<div class="table-responsive">
						<?php echo $this->session->flashdata('addDeliverySuccess'); ?>
						<?php echo $this->session->flashdata('addDeliveryWarning'); ?>
						<?php echo $this->session->flashdata('addDeliveryError'); ?>
						<?php echo $this->session->flashdata('invWarning'); ?>
						<?php echo $this->session->flashdata('deliverynotexist'); ?>
						<?php echo $this->session->flashdata('addLoadingSuccess'); ?>
						<?php echo $this->session->flashdata('addDeliveryError'); ?>

						<table id="deliveriesTable" class="table custom-table lpoTable txtTable">
							<thead>
								<tr>
									<th></th>
									<!-- <th> <?php echo $this->lang->line('date'); ?></th> -->
									<th> <?php echo $this->lang->line('delivery_code'); ?></th>
									<th> <?php echo $this->lang->line('customer_order'); ?></th>
									<th> <?php echo $this->lang->line('customer'); ?></th>
									<th> <?php echo $this->lang->line('delivery_before'); ?></th>
									<th> <?php echo $this->lang->line('delivery_slip'); ?></th>
									<th width="300px"><?php echo $this->lang->line('note'); ?></th>
									<th> <?php echo $this->lang->line('assign_to'); ?></th>
									<th> <?php echo $this->lang->line('status'); ?></th>
									<th> <?php echo $this->lang->line('action'); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$ct = 0;
								if (!empty($deliveries)) {
									foreach ($deliveries as $delivery) {
										$ct++;
										$clientName = $this->global_model->getItem('clients', 'client_id', $delivery->client_id, 'full_name');
										if (empty($clientName)) {
											$clientName = $this->global_model->getItem('users', 'id', $delivery->client_id, 'fullName');
										}
										$orderCode = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'order_code');
										$note = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'reason');
										$customerDetails  = $this->global_model->RetreiveRow('clientorder_address', ['order_id' => $delivery->client_order]);
								?>
										<tr colspan="8" data-id="<?php echo $delivery->delivery_id; ?>" data-details='<table class="table table-striped"> <thead> <tr class="info ml-5"> <th class="text-primary"><?php echo $this->lang->line('fullname'); ?></th>
																<th class="text-primary text-left"><?php echo $this->lang->line('email'); ?></th>
																<th class="text-primary text-left"><?php echo $this->lang->line('phone'); ?></th>
																<th class="text-primary text-left"><?php echo $this->lang->line('address') . '-' . $this->lang->line('pincode'); ?></th> <th class="text-primary text-left"><?php echo $this->lang->line('city') . '-' . $this->lang->line('state') . '-' . $this->lang->line('country'); ?></th>
															</tr> </thead> <tbody> <tr> <td><?php echo $customerDetails->full_name ?? ''; ?></td> <td><?php echo $customerDetails->email ?? ''; ?></td> <td><?php echo $customerDetails->phone ?? ''; ?></td> <td><?php echo $customerDetails->address ?? '' . '-' . ($customerDetails->pincode ?? ''); ?></td> <td><?php echo $customerDetails->city ?? '' . '-' . ($customerDetails->state ?? '') . '-' . ($customerDetails->country ?? ''); ?></td> </tr> </tbody> </table> <table class="table table-striped">
														<thead> <tr class="info ml-5"> <th class="text-primary"><?php echo $this->lang->line('barcode'); ?></th>
																<th class="text-primary text-left"><?php echo $this->lang->line('name'); ?></th>
																<th class="text-primary text-right"><?php echo $this->lang->line('cpo_qty'); ?></th>
																<th class="text-primary text-right"><?php echo $this->lang->line('delivered_qty'); ?></th>
																<th class="text-primary text-center"><?php echo $this->lang->line('pickup_location'); ?></th> 
															</tr>
														</thead>
														<tbody>
															<?php echo $this->delivery_model->displayDeliveryDetails($delivery->delivery_id); ?>
														</tbody>
													</table>'>

											<td class="expand" data-toggle="collapse" data-target="<?php echo '#dn' . $delivery->delivery_id . $ct; ?>" class="accordion-toggle "><i class="fa fa-caret-right"></i></td>

											<td> <?php echo $delivery->delivery_code; ?></td>
											<td> <?php echo $orderCode; ?></td>
											<td> <?php echo ucfirst($clientName); ?></td>
											<?php $deliveryLimit = '-';
											$deliveryLimitVal = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'delivery_limit');
											if (!empty($deliveryLimitVal)) {
												if ($deliveryLimitVal != '0000-00-00' && $deliveryLimitVal != '1970-01-01') {
													$deliveryLimit = date('d-m-Y',strtotime($deliveryLimitVal));
												}
											}
											?>
											<td> <?php echo $deliveryLimit; ?> </td>
											<td> <?php
													if ($delivery->packed == 1) {
														echo '<i class="fa fa-check-circle text-success"></i> <a href="' . base_url() . 'customers/deliveries/packingslip/' . $delivery->delivery_id . '" target="_blank" class="text-info">' . $this->lang->line("packing_slip") . '</a>';
													} else {
														echo '-';
													} ?> </td>
											<td> <?php echo $note??'NA'; ?> </td>
											<td> <?php if ($delivery->assign_id != NULL) {
														$assignedName = $this->global_model->getItem('users', 'id', $delivery->assign_id, 'fullName');
														echo $assignedName;
													} else {
														echo '-';
													} ?> </td>
											<td> <?php if (($delivery->picked == 0) && ($delivery->packed == 0) && ($delivery->delivered == 0) && $delivery->assign_id == NULL) {
													$checkPickDelivery = $this->global_model->RetreiveRow('loadings', ['reference_id' => $delivery->client_order]);
													if (!empty($checkPickDelivery)) {
														$status1 = [
															'field' => 'delivered', // Assuming 'delivered' means 'loaded'
															'task_id' => 67,
															'form_action' => base_url('deliveries/load'),
															'input_name' => 'loadDelivId',
															'button_icon' => 'fa-truck fa-flip-horizontal',
															'button_text' => $this->lang->line("not_assigned"),
														];
													} else {
														$status1 = [
															'field' => 'picked',
															'task_id' => 65,
															'form_action' => base_url('deliveries/pick'),
															'input_name' => 'pickDelivId',
															'button_icon' => 'fa-th',
															'button_text' => $this->lang->line("not_assigned"),
														];
													}
													echo '<form method="post" action="' . $status1['form_action'] . '">';
													echo '<input type="hidden" name="' . $status1['input_name'] . '" value="' . $delivery->delivery_id . '" />';
													echo '<button type="submit" class="btn btn-primary btn-sm">';
													echo '<span class="small"><i class="fa ' . $status1['button_icon'] . '" aria-hidden="true"></i> ' . $status1['button_text'] . '</span>';
													echo '</button>';
													echo '</form>';
												}
												$statuses = [
													'picked' => [
														'field' => 'picked',
														'task_id' => 65,
														'form_action' => base_url('deliveries/pick'),
														'input_name' => 'pickDelivId',
														'button_icon' => 'fa-th',
														'button_text' => $this->lang->line("pick"),
													],
													'packed' => [
														'field' => 'packed',
														'task_id' => 66,
														'form_action' => base_url('deliveries/pack'),
														'input_name' => 'packDelivId',
														'button_icon' => 'fa-archive',
														'button_text' => $this->lang->line("pack"),
													],
													'loaded' => [
														'field' => 'delivered', // Assuming 'delivered' means 'loaded'
														'task_id' => 67,
														'form_action' => base_url('deliveries/load'),
														'input_name' => 'loadDelivId',
														'button_icon' => 'fa-truck fa-flip-horizontal',
														'button_text' => $this->lang->line("load"),
													]
												];
												if ($delivery->assign_id > 0) {
													// Determine the current pending status
													if (($delivery->picked == 1) && ($delivery->packed == 1) && ($delivery->delivered == 1)) {
														$current_status = 'loaded';
														$btn = '<span class="text-success"><i class="fa fa-check-circle text-success"></i> ' . $this->lang->line('loaded') . '</span>';
													} elseif ($delivery->delivered == 1) {
														$current_status = 'loaded';
														$btn = '<span class="text-success"><i class="fa fa-check-circle text-success"></i> ' . $this->lang->line('loaded') . '</span>';
													} elseif ($delivery->packed == 1) {
														$current_status = 'packed';
														$btn = '<span class="text-success"><i class="fa fa-check-circle text-success"></i> ' . $this->lang->line('packed') . '</span>';
													} elseif ($delivery->picked == 1) {
														$current_status = 'picked';
														$btn = '<span class="text-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('picked') . '</span>';
													} else {
														$current_status = null; // Order is fully processed
														$btn = '<span class="text-success"><i class="fa fa-check-circle text-success"></i> ' . $this->lang->line('assigned') . '</span>';
													}
													// Show only the next required action
													if ($current_status !== null) {
														$status = $statuses[$current_status];

														if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), $status['task_id'])) {
															echo $btn;
														}
													} else if (($delivery->picked == 1) && ($delivery->packed == 1) && ($delivery->delivered == 1)) {
														echo 'Completed';
													} else {
														echo $btn;
													}
												} ?>
											</td>
											<td> <?php echo '<form method="post" action="' . base_url('deliveries/view-delivery-note') . '"> <input type="hidden" name="orderId" value="' . $delivery->client_order . '" />';
													if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 64)) {
														echo '<button class="btn btn-primary btn-sm"><span class="small">' . $this->lang->line("view_details") . '</span></button>';
													}
													echo '</form>'; ?> </td>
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