	<div class="page-header">
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
			<li class="breadcrumb-item"><?php echo $this->lang->line('users'); ?></li>
			<li class="breadcrumb-item active"><?php echo $this->lang->line('user_permission'); ?></li>
 		 
		</ol>
		<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 91)){ ?>
		  <a href="<?php echo base_url(); ?>permission/module" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('permission_module'); ?>"> <span class="range-text"> <i class="fa fa-forward"></i> <?php echo $this->lang->line('permission_module'); ?></span> </a>
        <?php } ?>
	</div>
	<div class="main-container">
		<?php echo $this->session->flashdata('userpermission'); ?>
		<div class="card">

			<div class="card-body">
				 
				<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
					<form action="<?php echo base_url(); ?>users/roles" method="post">
					<div class="form-group">

						<select class="form-control select2" name="roles_users" id="roles_users" onchange="this.form.submit()" required>
							<option value=""><?php echo $this->lang->line('select_user'); ?></option>
							<?php foreach ($users as $user) {

								if ($this->input->post('roles_users') !== NULL) {
									$selected = ($this->input->post('roles_users') == $user->id) ? 'selected' : '';
								} else {
									$selected = ($users_id_roles == $user->id) ? 'selected' : '';
								}
								echo '<option value="' . $user->id . '" ' . $selected . '>' . ucfirst($user->fullName) .'-('. $user->role_name . ')</option>';
							} ?>
						</select>

					</div>
					</form>
				</div>
			</div>
		</div>
		
		<?php if ($this->input->post('roles_users')) { ?>
			<div class="card">
				
			    <div class="  grid-module-container card-body">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<span><i class="fa fa-toggle-off text-default"></i> - Never enabled</span> &nbsp;

						<span><i class="fa fa-toggle-off text-primary"></i> - Enabled</span> &nbsp;

						<span><i class="fa fa-toggle-off text-danger"></i> - Disabled</span>
					</div>
					  
				</div>

				<div class="grid-module-container card-body mb-3">
					<?php
					if ($modules) {
						foreach ($modules as $module) { ?>
							<div class="grid-module-item">
								<strong><?php echo $this->lang->line('module') . ': ' . $module->module_name; ?></strong>
								<div class="table-responsive">
									<table class="table">
										<?php
										$tasks = $this->global_model->RetreiveData('module_tasks', ['module_id' => $module->id, 'status' => 1]);
										 if(!empty($tasks)){
										foreach ($tasks as $task) {

											$userId = $this->input->post('roles_users');
											$taskId = $task->id;

											$permissionExist = $this->global_model->itemExistMultiConditions('user_permissions', ['user_id' => $userId, 'task_id' => $taskId]);

											echo '<tr style="vertical-align: top;"><td>';
											echo '<input type="hidden" name="tasks_userId" id="tasks_userId' . $task->id . '" value="' . $this->input->post('roles_users') . '">';
											echo '<span class="ml-3"> - ' . $task->task_name . '</span></td>';
											if ($permissionExist) {
												$currentStatus = $this->global_model->getItemMultiConditions('user_permissions', ['user_id' => $userId, 'task_id' => $taskId], 'status');
												if ($currentStatus == 1) {
													echo '<td><button type="button" data-task-id="' . $task->id . '"  class="btn btn-sm btn-default task_action" title="' . $this->lang->line('user_task_permission') . '"><h5><i class="fa fa-toggle-on text-primary"></i></h5></button></td></tr>';
												} else {
													echo '<td><button type="button" data-task-id="' . $task->id . '"  class="btn btn-sm btn-default task_action" title="' . $this->lang->line('user_task_permission') . '"><h5><i class="fa fa-toggle-on text-danger"></i></h5></button></td></tr>';
												}
											} else {
												echo '<td><button type="button" data-task-id="' . $task->id . '"  class="btn btn-sm btn-default task_action" title="' . $this->lang->line('user_task_permission') . '"><h5><i class="fa fa-toggle-off text-default"></i></h5></button></td></tr>';
											}
										} }
										?>
									</table>
								</div>
							</div>
					<?php }
					} ?>
				</div>
			</div>
		<?php } ?>
	</div>

	<script>
		// Function to get URL parameters
		function getUrlParam(param) {
			const urlParams = new URLSearchParams(window.location.search);
			return urlParams.get(param);
		}

		// Client ID ko check karna
		document.addEventListener("DOMContentLoaded", function() {
			let clientId = getUrlParam('users_id_roles'); // URL se client_id lena
			let dropdown = document.getElementById('roles_users');

			if (clientId) {
				dropdown.value = clientId; // Dropdown me value set karna

				// Agar value set ho gayi hai toh form ko submit karna
				if (dropdown.value == clientId) {
					dropdown.form.submit();
				}
			}
		});
	</script>