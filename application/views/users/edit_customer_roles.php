<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('customer'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('customer_role'); ?></li>
	</ol>
	<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 91)) { ?>
		<a href="<?php echo base_url(); ?>permission/module" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('permission_module'); ?>"> 
			<span class="range-text"> <i class="fa fa-forward"></i> <?php echo $this->lang->line('permission_module'); ?></span> 
		</a>
	<?php } ?>
</div>

<div class="main-container">
	<?php echo $this->session->flashdata('userpermission'); ?>
	<form action="<?php echo base_url('customer/updateCustomerRole/') . $role_details->id; ?>" method="post">
		<div class="card">

			<div class="card-body">
				<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
					<div class="row ">
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
							<div class="form-group form-group-sm">
								<label> <?php echo $this->lang->line('user_type'); ?></label>
								<input type="text" name="newUserTypeName" id="newCustomerTypeName" Placeholder="<?php echo $this->lang->line('user_type'); ?>" class="form-control form-control-sm" Required value="<?php echo $role_details->user_type; ?>">
							</div>
						</div>
						<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
							<div class="form-group">
								<label><?php echo $this->lang->line('user_type_description'); ?></label>
								<input type="text" name="newUserTypeDescription" id="newUserTypeDescription" Placeholder="<?php echo $this->lang->line('user_type_description'); ?>" class="form-control form-control-sm" value="<?php echo $role_details->type_description; ?>">
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="grid-module-container card-body">
				<?php
				if ($modules) {
					foreach ($modules as $module) {

						// Fetch tasks for this module (include tasks available for customer roles)
						$tasks = $this->global_model->RetreiveData('module_tasks', [
							'module_id' => $module->id,
							'status'    => 1
						]);
						// Convert role_permissions string to array
						$taskJson = !empty($role_details->role_permissions)
							? explode(',', $role_details->role_permissions)
							: [];
						// Count checked tasks
						$totalTasks   = count($tasks);
						$checkedTasks = 0;
						foreach ($tasks as $task) {
							if (in_array($task->id, $taskJson)) {
								$checkedTasks++;
							}
						}

						$allChecked = ($totalTasks > 0 && $checkedTasks === $totalTasks);
				?>
						<div class="grid-module-item">
							<strong>
								<?php echo $this->lang->line('module') . ': ' . $module->module_name; ?>
								<!-- Module Toggle -->
								<label class="switch ml-3">
									<input type="checkbox" class="toggle-module-permission" 
										data-module-id="<?php echo $module->id; ?>" 
										style="cursor:pointer;" <?= $allChecked ? 'checked' : '' ?>>
								</label>
							</strong>

							<div class="table-responsive">
								<table class="table">
									<?php
									if (!empty($tasks)) {
										foreach ($tasks as $task) {
											$isChecked = in_array($task->id, $taskJson) ? 'checked' : '';

											echo '<tr style="vertical-align: top;"><td>';
											echo '<input type="hidden" id="tasks_userId' . $task->id . '" value="' . $this->input->post('roles_users') . '">';
											echo '<span class="ml-3"> - ' . $task->task_name . '</span></td>';
											echo '<td> 
													<label class="switch"> 
														<input type="checkbox" class="toggle-task-permission" 
															data-module-id="' . $module->id . '" 
															data-task-id="' . $task->id . '" 
															name="task_id[]" value="' . $task->id . '" ' . $isChecked . ' style="cursor:pointer;"> 
													</label> 
												</td></tr>';
										}
									}
									?>
								</table>
							</div>
						</div>
				<?php }
				} ?>
			</div>

			<div class="row justify-content-center col-12 mb-2">
				<button type="submit" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-12"> 
					<?php echo $this->lang->line('save_user_type'); ?> 
				</button>
			</div>
		</div>
	</form>
</div>
