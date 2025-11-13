			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('users'); ?></li>
				</ol>

			</div>
			<div class="">
				<div class="main-container">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">
								<ul class="top-icons pull-right text-info small">
									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 9)) {	?>
										<li>
											<a href="<?php echo base_url(); ?>users/new" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_user'); ?>">
												<span class="range-text"> <i class="fa fa-user-plus"></i> <?php echo $this->lang->line('new_user'); ?></span>
											</a>
										</li>
									<?php } ?>
									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 8)) {	?>
										<li>
											<a href="<?php echo base_url(); ?>users/banned" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('banned_users'); ?>">
												<span class="range-text"> <i class="fa fa-user-times"></i> <?php echo $this->lang->line('banned_users'); ?></span>
											</a>
										</li>
									<?php } ?>
									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 12)) { 
										
									$loggedUserData = $this->global_model->RetreiveRow('users', ['id' => $this->session->userdata('userid')]);
 
										if (in_array($loggedUserData->user_type, getNonCustomerAndSuperRoleIds())) {	?>
									<li>
										<a href="<?php echo base_url(); ?>users/roles" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('user_permission'); ?>"> <span class="range-text"> <i class="fa fa-vcard-o"></i> <?php echo $this->lang->line('user_permission'); ?></span> </a>
									</li>
								    <?php } if (in_array($loggedUserData->user_type, getCustomerTypeIds())) { ?>
									<li>
										<a href="<?php echo base_url(); ?>users/types" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('user_roles'); ?>"> <span class="range-text"> <i class="fa fa-users"></i> <?php echo $this->lang->line('user_roles'); ?></span> </a>
									</li>
									<?php } } ?>
								</ul>
								<div class="table-responsive txtTable">
									<?php echo $this->session->flashdata('addsuccess'); ?>
									<?php echo $this->session->flashdata('updatesuccess'); ?>
									<?php echo $this->session->flashdata('usernotexist'); ?>
									<?php echo $this->session->flashdata('userbanned'); ?>
									<?php echo $this->session->flashdata('editsuccess'); ?>
 
									<table id="fixedHeaderAjaxTable" class="table custom-table userTable" baseUrl="user/getUsersAjax" style="width: max-content !important; min-width: 100% !important;" >
										<thead>
											<tr>
												<th width="80px"><?php echo $this->lang->line('user_picture'); ?></th>
												<th ><?php echo $this->lang->line('fullname'); ?></th>
												<th ><?php echo $this->lang->line('username'); ?></th>
												<th><?php echo $this->lang->line('email'); ?></th>
												<th width="80px"><?php echo $this->lang->line('status'); ?></th>
												<th><?php echo $this->lang->line('user_type'); ?></th>
												<th><?php echo $this->lang->line('registration_date'); ?></th>
												<th width="150px"><?php echo $this->lang->line('action'); ?></th>
											</tr>
										</thead>
										<tbody>

										<tr id="customLoaderRow">
											<td colspan="8" style="text-align: center; padding: 40px;">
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

			<div class="modal fade" id="deleteusers" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="deleteModalLabel">Delete Users</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							Are you sure you want to delete the users?
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-danger" id="confirmdeleteusers">Delete</button>
						</div>
					</div>
				</div>
			</div>
 
			<style>
			/* For Chrome, Safari and Edge */
::-webkit-scrollbar {
    height: 4px;  /* horizontal scrollbar height */
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>