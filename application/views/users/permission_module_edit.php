<style>
	.new-back-btn:hover {
		color: #000 !important;
	}
</style>

<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('module'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('permission_module'); ?></li>
	</ol>
</div>

<div class="">
	<div class="main-container">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body">
					<!-- Employee Info Start -->
					<div class="row mb-4">
						<div class="col-lg-12">
							<div>
								<ul class="top-icons pull-right text-info">
									<li>
										<a class="btn btn-secondary btn-sm text-white new-back-btn" href="<?php echo base_url(); ?>permission/module" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('back_to_permission_module'); ?>">
											<span class="range-text"> <?php echo $this->lang->line('back_to_permission_module'); ?></span>
										</a>
									</li>
								</ul>
							</div>
						</div>
						<!-- <div class="row"> -->
							<div class="col-4 grid-module-item" >
								<?php
								if ($this->session->flashdata('errors')) {
									echo $this->session->flashdata('errors');
								}
								$data = '';
								if ($this->session->flashdata('data')) {
									$data = $this->session->flashdata('data');
								}
								?>
								<form action="<?= base_url('permission/module/update'); ?>" method="post">

									<div class="col-md-12">
										<label><?php echo $this->lang->line('module_name'); ?></label>
										<input type="text" class="form-control" name="module_name" value="<?php echo $module->module_name; ?>" readonly>
									</div>
									<input type="hidden" name="module_id" id="module_id" value="<?php echo $module->id; ?>">
									
									<div class="col-md-12">
										<label><?php echo $this->lang->line('status'); ?></label>
										<select class="form-control" name="module_status">
											<option value="1" <?= ($module->status == '1') ? 'selected' : ''; ?>>Active</option>
											<option value="0" <?= ($module->status == '0') ? 'selected' : ''; ?>>Inactive</option>
										</select>
									</div>

									<div class="col-md-12">
										<label><?php echo $this->lang->line('customer_visiblilty'); ?></label>
										<select class="form-control" name="for_customer">
											<option value="0" <?= ($module->for_customer == '0') ? 'selected' : ''; ?>>No</option>
											<option value="1" <?= ($module->for_customer == '1') ? 'selected' : ''; ?>>Yes</option>
										</select>
									</div>

									<div class="col-md-3 m-1">
										<button type="submit" class="btn btn-primary "> <?php echo $this->lang->line('update'); ?></button>
									</div>
								</form>
							</div>
						</div>
					<!-- </div> -->
					<!-- Employee Info End -->

					<div class="table-responsive">
						<table id="customerOrders" class="table custom-table issuedTransferTable txtTable">
							<thead>
								<tr>
									<th class="text-primary text-center"><?php echo $this->lang->line('task_name'); ?></th>
									<th class="text-primary text-center"><?php echo $this->lang->line('status'); ?></th>
									<th class="text-primary text-center"><?php echo $this->lang->line('action'); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($module_tasks)) {
									foreach ($module_tasks as $task) { ?>

										<tr>
											<td class="text-center"> <?php echo $task->task_name; ?> </td>
											<td class="text-center"> <?php echo ($task->status == '1') ? 'Active' : 'Inactive'; ?> </td>
											<td class="text-center"> <button type="button" class="btn btn-primary btn-sm edit-btn" data-toggle="modal"
													data-target="#editTaskModal<?= $task->id; ?>"> Edit </button> </td>
										</tr>

										<!-- Edit Task Modal -->
										<div class="modal fade" id="editTaskModal<?= $task->id; ?>" tabindex="-1" role="dialog" aria-labelledby="editTaskModalLabel" aria-hidden="true">
											<div class="modal-dialog" role="document">
												<form action="<?= base_url('permission/task/update'); ?>" method="post">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title" id="editTaskModalLabel">Edit Task</h5>
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
														</div>
														<div class="modal-body">
															<input type="hidden" name="module_id" id="module_id" value="<?php echo $module->id; ?>">
															<input type="hidden" name="task_id" id="task_id" value="<?php echo $task->id; ?>">
															<div class="form-group">
																<label for="taskName"> Task Name </label>
																<input type="text" class="form-control" id="editTaskName" name="task_name" value="<?php echo $task->task_name; ?>">
															</div>
															<div class="form-group">
																<label for="taskName"> Task Status </label>
																<select class="form-control" name="task_status" id="editTaskStatus">
																	<option value="1" <?= ($task->status == '1') ? 'selected' : ''; ?>>Active</option>
																	<option value="0" <?= ($task->status == '0') ? 'selected' : ''; ?>>Inactive</option>
																</select>
															</div>
														</div>

														<div class="modal-footer">
															<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
															<button type="submit" class="btn btn-primary">Update Task</button>
														</div>
													</div>
												</form>
											</div>
										</div>

								<?php }
								} ?>

							</tbody>
						</table>
					</div> <!-- table-responsive -->
				</div> <!-- card-body -->
			</div> <!-- card -->
		</div> <!-- col -->
	</div> <!-- main-container -->
</div>