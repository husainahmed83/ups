	<div class="page-header">
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
			<li class="breadcrumb-item"><?php echo $this->lang->line('customer'); ?></li>
			<li class="breadcrumb-item active"><?php echo $this->lang->line('customer_role'); ?></li>
		</ol>
		<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 91)) { ?>
			<a href="<?php echo base_url(); ?>permission/module" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('permission_module'); ?>"> <span class="range-text"> <i class="fa fa-forward"></i> <?php echo $this->lang->line('permission_module'); ?></span> </a>
		<?php } ?>
	</div>

	<div class="main-container">
		<?php echo $this->session->flashdata('userpermission'); ?>
		<form action="<?php echo base_url(); ?>customer/saveCustomerNewRole" method="post" id="permissionForm">
			<div class="card">
				<div class="card-body">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="row ">
							<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
								<div class="form-group form-group-sm">
									<label> <?php echo $this->lang->line('user_type'); ?></label>
									<input type="text" name="newUserTypeName" id="newCustomerTypeName1" Placeholder="<?php echo $this->lang->line('user_type'); ?>" class="form-control form-control-sm" Required>
								</div>
							</div>
							<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
								<div class="form-group">
									<label><?php echo $this->lang->line('user_type_description'); ?></label>
									<input type="text" name="newUserTypeDescription" id="newUserTypeDescription" Placeholder="<?php echo $this->lang->line('user_type_description'); ?>" class="form-control form-control-sm">
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="grid-module-container card-body">
					<?php
					if ($modules) {
						foreach ($modules as $module) {
							$tasks = $this->global_model->RetreiveData('module_tasks', ['module_id' => $module->id, 'status' => 1]);
							if (!empty($tasks)) { ?>
								<div class="grid-module-item">
									<!-- Module Toggle -->
									<strong> <?php echo $this->lang->line('module') . ': ' . $module->module_name; ?>
										<label class="switch ml-3">
										  <input type="checkbox" class="toggle-module-permission" data-module-id="<?php echo $module->id; ?>" style="cursor: pointer;">
											<span class="slider round"></span>
										</label>
									</strong>

									<div class="table-responsive">
										<table class="table">
											<?php foreach ($tasks as $task) {
												echo '<tr style="vertical-align: top;"><td>';
												echo '<input type="hidden" id="tasks_userId' . $task->id . '" value="' . $this->input->post('roles_users') . '">';
												echo '<span class="ml-3"> - ' . $task->task_name . '</span></td>';
												echo '<td> <label class="switch"> <input type="checkbox" class="toggle-task-permission" data-module-id="' . $module->id . '" data-task-id="' . $task->id . '" name="task_id[]" value="' . $task->id . '"  style="cursor: pointer;"> <span class="slider round"></span> </label> </td> </tr>';
											} ?>
										</table>
									</div>
								</div>
					<?php }
						}
					} ?>
				</div>
				<div class="row justify-content-center col-12 mb-2">
					<button type="submit" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-12"> <?php echo $this->lang->line('save_user_role'); ?> </button>
				</div>

			</div>
		</form>
	</div>