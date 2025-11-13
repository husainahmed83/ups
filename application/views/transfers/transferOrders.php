<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('transfers'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('transfers_orders'); ?></li>
	</ol>
</div>
<div class="">
	<div class="main-container">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body">
					<ul class="top-icons pull-right text-info">
						<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 34)) { ?>
							<li>
								<a href="<?php echo base_url(); ?>transfers/new" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_transfer'); ?>">
									<span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_transfer_order'); ?></span>
								</a>
							</li>
						<?php } ?>
						<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 36)) { ?>
							<li>
								<a href="<?php echo base_url(); ?>transfers/received" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('transfers_received_help'); ?>">
									<span class="range-text"> <i class="fa fa-backward"></i> <?php echo $this->lang->line('transfers_received'); ?></span>
								</a>
							</li>
						<?php } ?>
					</ul>
					<div class="table-responsive">
						<?php echo $this->session->flashdata('approveTransferSuccess'); ?>
						<?php echo $this->session->flashdata('apprveTransferError'); ?>
						<?php echo $this->session->flashdata('reservedInvWarning'); ?>
						<?php echo $this->session->flashdata('transferLoadingSuccess'); ?>
						<?php echo $this->session->flashdata('transferLoadingError'); ?>

						<table id="customerOrders" class="table custom-table issuedTransferTable txtTable">
							<thead>
								<tr>
									<th></th>
									<th><?php echo $this->lang->line('date'); ?></th>
									<th><?php echo $this->lang->line('code'); ?></th>
									<th><?php echo $this->lang->line('from_warehouse'); ?></th>
									<th><?php echo $this->lang->line('to_warehouse'); ?></th>
									<th><?php echo $this->lang->line('qty'); ?></th>
									<th class="text-center"> <?php echo $this->lang->line('assign_to'); ?></th>
									<th width="300px"><?php echo $this->lang->line('reason'); ?></th>
									<th class="text-center"><?php echo $this->lang->line('status'); ?></th>
									<th class="text-center"><?php echo $this->lang->line('received'); ?></th>
									<th><?php echo $this->lang->line('action'); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$ct = 0;
								if ($transfers) {
									foreach ($transfers as $transfer) {
										$ct++;
										$originWarehouse = $this->global_model->getItem('warehouses', 'id', $transfer->warehouse_id, 'warehouseName');
										$destinationWarehouse = $this->global_model->getItem('warehouses', 'id', $transfer->destination_id, 'warehouseName');
								?>
										<tr data-id="<?php echo $transfer->transfer_id; ?>" data-details='<table class="table table-striped">
														<thead>
                                                            <tr class="info ml-5">
                                                                <th class="text-primary"><?php echo $this->lang->line('serial_number') ?? 'Serial Number'; ?></th>
																<th class="text-primary  text-left"><?php echo $this->lang->line('name'); ?></th>
																<th class="text-primary  text-right"><?php echo $this->lang->line('qty_transferred'); ?></th>
																<th class="text-primary  text-right"><?php echo $this->lang->line('qty_approved'); ?></th>
																<th class="text-primary  text-right"><?php echo $this->lang->line('qty_approved_by_receiver'); ?></th>
																<th class="text-primary  text-right"><?php echo $this->lang->line('qty_received'); ?></th>
															</tr>
														</thead>
														<tbody>
															<?php echo $this->transfer_model->displayTransferDetails($transfer->transfer_id); ?>
														</tbody>
													</table>'>
											<td class="expand" data-toggle="collapse" data-target="<?php echo '#tr' . $transfer->transfer_id . $ct; ?>" class="accordion-toggle"><i class="fa fa-caret-right"></i></td>
											<td><?php echo $this->global_model->setDateFormat($transfer->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat')); ?></td>
											<td> <?php echo $transfer->transfer_code; ?> </td>
											<td> <?php echo decodeHtmlEntity($originWarehouse); ?> </td>
											<td> <?php echo decodeHtmlEntity($destinationWarehouse); ?> </td>
											<td> <?php echo $this->global_model->setNumberFormat($this->transfer_model->getTotalQuantity($transfer->transfer_id)); ?></td>
											<td class="text-center"> <?php
																		echo !empty($transfer->assign_id)
																			? $this->global_model->getItem('users', 'id', $transfer->assign_id, 'fullName')
																			: 'NA';
																		?></td>

											<td><?php echo $transfer->reason ?: ($transfer->reason_endside ?: 'NA'); ?></td>

											<td class="text-center">
												<!--CHECK IF TRANSFER IS APPROVED -->
												<?php if ($transfer->approved != 1) {
													if ($transfer->approved == 2) {
														echo '<span class="text-danger"><i class="fa fa-times mb-1"></i> <b>' . $this->lang->line("rejected") . '</b></span>';
													} else {
														echo '<form method="post" action="' . base_url('transfers/approve') . '">';
														echo '<input type="hidden" name="issuedTrId" value="' . $transfer->transfer_id . '" />';
														echo '<button class="btn btn-primary btn-sm"><span class="small">' . $this->lang->line("approve") . '</span></button></form>';
													}
												}
												if (($transfer->approved == 1) && ($transfer->picked == 0) && ($transfer->packed == 0) && ($transfer->loaded == 0) &&   $transfer->assign_id == NULL) {
													$status1 = [
														'form_action' => base_url('transfers/add-loading-details'),
														'input_name'  => 'loadDelivId',
														'button_icon' => 'fa-truck fa-flip-horizontal',
														'button_text' => $this->lang->line("not_assigned"),
													];
													echo '<form method="post" action="' . $status1['form_action'] . '">';
													echo '<input type="hidden" name="' . $status1['input_name'] . '" value="' . $transfer->transfer_id . '" />';
													echo '<button type="submit" class="btn btn-primary btn-sm">';
													echo '<span class="small"><i class="fa ' . $status1['button_icon'] . '" aria-hidden="true"></i> ' . $status1['button_text'] . '</span>';
													echo '</button>';
													echo '</form>';
												}

												if ($transfer->assign_id > 0) {

													$statusKey = null;

													if (
														empty($transfer->picked) &&
														empty($transfer->packed) &&
														empty($transfer->loaded) &&
														empty($transfer->received)
													) {
														$statusKey = 'assigned';
													} elseif ($transfer->received_endside == 1 && $transfer->approval_endside == 1) {
														$statusKey = 'completed';
													} elseif ($transfer->unloaded == 1) {
														$statusKey = 'unloaded';
													} elseif ($transfer->picked == 1 && $transfer->packed == 1 && $transfer->loaded == 1) {
														$statusKey = 'In-Transit';
													} elseif ($transfer->loaded == 1) {
														$statusKey = 'loaded';
													} elseif ($transfer->slip_scan_status == 1) {
														$statusKey = 'scanned';
													} elseif ($transfer->packed == 1) {
														$statusKey = 'packed';
													} elseif ($transfer->picked == 1) {
														$statusKey = 'picked';
													} else {
														$statusKey = 'assigned';
													}

													// Status to icon/text mapping
													$statusIcons = [
														'assigned'    => 'fa-check-circle text-success',
														'completed'   => 'fa-check-circle',
														'unloaded'    => 'fa-check-circle text-success',
														'In-Transit'  => 'fa-check-circle text-success',
														'loaded'      => 'fa-check-circle text-success',
														'scanned'     => 'fa-check-circle text-success',
														'packed'      => 'fa-check-circle text-success',
														'picked'      => 'fa-check-circle'
													];

													// Output button
													$btn = sprintf(
														'<span class="text-success"><i class="fa %s"></i> %s</span>',
														$statusIcons[$statusKey],
														$this->lang->line($statusKey)
													);

													echo $btn;
												}

												?>
											</td>

											<td class="text-center">
												<!--CHECK IF TRANSFER IS RECEIVED -->
												<?php
												if ($transfer->received == 1) {
													echo '<i class="fa fa-check-circle text-success"></i>';
												} else if ($transfer->approval_endside == 2) {
													echo '<span class="text-danger"><i class="fa fa-times mb-1"></i> <b>' . $this->lang->line("rejected") . '</b></span>';
												} else {
													echo '<i class="fa fa-times-circle text-danger"></i>';
												} ?>
											</td>
											<td> <?php echo '<form method="post" action="' . base_url('transfers/view-transfer-note') . '">';
													echo '<input type="hidden" name="transferId" value="' . $transfer->transfer_id . '" />';
													echo '<button class="btn btn-primary btn-sm"><span class="small">' . $this->lang->line("view_details") . '</span></button></form>'; ?> </td>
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