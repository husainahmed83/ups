<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('transfers'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('transfers_received'); ?></li>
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
									<span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_transfer'); ?></span>
								</a>
							</li>
						<?php }  

						  if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 35)) { ?>
							<li>
								<a href="<?php echo base_url(); ?>transfers/issued" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('transfers_issued_help'); ?>">
									<span class="range-text"> <i class="fa fa-backward"></i> <?php echo $this->lang->line('transfers_issued'); ?></span>
								</a>
							</li>
						<?php } ?>
 
					</ul>

					<div class="table-responsive">
						<?php echo $this->session->flashdata('receptionStorageSuccess'); ?>
						<?php echo $this->session->flashdata('receptionStorageError'); ?>
						<?php echo $this->session->flashdata('reception_not_approved'); ?>

						<table id="customerOrders" class="table custom-table issuedTransferTable txtTable ">
							<thead>
								<tr>
									<th></th>
									<th><?php echo $this->lang->line('date'); ?></th>
									<th><?php echo $this->lang->line('code'); ?></th>
									<th><?php echo $this->lang->line('from_warehouse'); ?></th>
									<th><?php echo $this->lang->line('to_warehouse'); ?></th>
									<th><?php echo $this->lang->line('qty'); ?></th>
									<th> <?php echo $this->lang->line('reason'); ?></th>
									<th> <?php echo $this->lang->line('assign_to'); ?></th>
									<th class="text-center"><?php echo $this->lang->line('status'); ?></th>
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
										<tr colspan="10" data-id="<?php echo $transfer->transfer_id; ?>" data-details='<table class="table table-striped">
														<thead>
                                                            <tr class="info ml-5">
                                                                <th class="text-primary">SKU</th>
																<th class="text-primary  text-left"><?php echo $this->lang->line('name'); ?></th>
																<th class="text-primary  text-right"><?php echo $this->lang->line('qty_transferred'); ?></th>
																<th class="text-primary  text-right"><?php echo $this->lang->line('qty_approved'); ?></th>
																<th class="text-primary  text-right"><?php echo $this->lang->line('qty_received'); ?></th>
															</tr>
														</thead>
														<tbody>
															<?php echo $this->transfer_model->displayTransferApproveDetails($transfer->transfer_id); ?>
														</tbody>
													</table>'>
											<td class="expand" data-toggle="collapse" data-target="<?php echo '#tr' . $transfer->transfer_id . $ct; ?>" class="accordion-toggle "><i class="fa fa-caret-right"></i></td>
											<td><?php echo $this->global_model->setDateFormat($transfer->datetime, $this->global_model->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'dateFormat')); ?></td>
											<td><?php echo $transfer->transfer_code; ?></td>
											<td><?php echo stripcslashes($originWarehouse); ?></td>
											<td><?php echo stripcslashes($destinationWarehouse); ?></td>

											<td> <?php echo $this->global_model->setNumberFormat($this->transfer_model->getTotalApproveQuantity($transfer->transfer_id)); ?></td>

											<td><?php echo $transfer->reason_endside??'NA'; ?></td>

											<td> <?php
														$assignedName = $this->global_model->getItem('users', 'id', $transfer->assign_id_endside, 'fullName');
										 
											 if ($assignedName) {
														echo $assignedName;
													} else {
														echo '-';
													} ?> </td>

											<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 39)) { ?>
												<td class="text-center">
													<?php $transfer_rec = $this->global_model->RetreiveRow('transfer_received', ['transfer_id' => $transfer->transfer_id]);

													if ($transfer->approval_endside == 1) {

														if ($transfer->assign_id_endside > 0) {

															if ($transfer->received_endside == 1) {
																$status = 'completed';
															} elseif ($transfer->unloaded == 1) {
																$status = 'unloaded';
															} elseif ($transfer->loaded == 1) {
																$status = 'In-Transit';
															} elseif ($transfer->assign_id_endside > 0) {
																$status = 'assigned';
															} else {
																$status = 'pending';
															}

															echo '<span class="text-success"><i class="fa fa-check-circle text-success"></i> ' . $this->lang->line($status) . '</span>';
														} else {
															echo '<form method="post" action="' . base_url('transfers/reception') . '">';
															echo '<input type="hidden" name="receivedTrId" value="' . $transfer->transfer_id . '" />';
															echo '<button class="btn btn-primary btn-sm"><span class="small">' . $this->lang->line("not_assigned") . '</span></button>';
															echo '</form>';
														}

													  } else if ($transfer->approval_endside == 2 ) {  
														 
														echo '<span class="text-danger"><i class="fa fa-times mb-1"></i> <b>' . $this->lang->line("rejected") . '</b></span>';
													} else {
														/* IF AUTHORIZED TO RECEIVE */
														echo '<form method="post" action="' . base_url('transfers/reception') . '">';
														echo '<input type="hidden" name="receivedTrId" value="' . $transfer->transfer_id . '" />';
														echo '<button class="btn btn-primary btn-sm"><span class="small">' . $this->lang->line("view_details") . '</span></button>';
														echo '</form>';
													 }
													?>
												</td>

											<?php } ?>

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