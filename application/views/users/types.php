			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('users'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('user_roles'); ?></li>
				</ol>
			</div>
			<div class="">
				<div class="main-container">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">

								<div class="table-responsive">
									<?php echo $this->session->flashdata('addsuccess'); ?>
									<?php echo $this->session->flashdata('updatesuccess'); ?>
									<?php echo $this->session->flashdata('catnotexist'); ?>

									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 75)) {	
  										  if($this->session->userdata('userid') != 1) { ?>
										<a href="<?php echo base_url(); ?>customer/type/new/" class="btn btn-primary" title="<?php echo $this->lang->line('new_user_type'); ?>"><i class="fa fa-plus"></i> <?php echo $this->lang->line('create_new_role'); ?>  </a>

									<?php } else { ?>
										<button type="button" id="addNewUserType" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewUserTypeModal" > <i class="fa fa-plus"></i> <?php echo $this->lang->line('new'); ?> </button>

									<?php } } ?>

									<table id="fixedHeadersubcategory" class="table custom-table txtTable">
										<thead>
											<tr>
												<th>#</th>
												<th><?php echo $this->lang->line('name'); ?></th>
												<th><?php echo $this->lang->line('status'); ?></th>
												<th width="20%"><?php echo $this->lang->line('action'); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php
											  $count = 0;
											    if ($user_types) {
												  foreach ($user_types as $types) {
													$users = $this->db->where('user_type', $types->id)->get('users')->row_array();
													$count++;
											?>
													<tr>
														<td><?php echo $count; ?></td>
														<td><?php echo $types->user_type; ?></td>
														<td><?php echo ($types->status=='1')?'Active':'Inactive'; ?></td>
														<td>
															<?php // if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
															<?php  if ($types->is_custom_role == 1) { ?>
 
																<a href="<?php echo base_url(); ?>customer/editcustomerRole/<?php echo $types->id; ?>" class="btn btn-sm btn-primary" title="<?php echo $this->lang->line('edit_customer_role'); ?>"><i class="fa fa-edit"></i> <?php echo $this->lang->line('edit'); ?></a>

															<?php } else { ?>
																<a href="<?php echo base_url(); ?>user/type/edit/<?php echo $types->id; ?>" class="btn btn-sm btn-primary" title="<?php echo $this->lang->line('edit_user_type'); ?>"><i class="fa fa-edit"></i> <?php echo $this->lang->line('edit'); ?></a>
															<?php  } ?>
 
															<?php if (empty($users)) { ?>

																<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteUserTypeModal" data-id="<?php echo $types->id; ?>"> <i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?> </button>

															 <?php } else { ?>

																<button type="button" class="btn btn-sm btn-danger" disabled title="User type can't be deleted. It is currently in use."> <i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?>
																</button>

															<?php } ?>
													</tr>
											<?php } } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="modal fade" id="deleteUserTypeModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="deleteModalLabel">Delete user type</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							Are you sure you want to delete this?
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-danger" id="confirmDeleteUserType">Delete</button>
						</div>
					</div>
				</div>
			</div>

			
<!-- ADD NEW User Type -->
<div class="modal fade" id="addNewUserTypeModal" tabindex="-1" role="dialog" aria-labelledby="addNewUserTypeModal" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalCenterTitle"><?php echo $this->lang->line('add_new_user_type'); ?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="row ">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="form-group form-group-sm">
							<label> <?php echo $this->lang->line('user_type'); ?></label>
							<input type="text" name="newUserTypeName" id="newUserTypeName" Placeholder="<?php echo $this->lang->line('user_type'); ?>" class="form-control form-control-sm" value="" Required>
						</div>
					</div>
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="form-group">
							<label><?php echo $this->lang->line('user_type_description'); ?></label>
							<textarea name="newUserTypeDescription" id="newUserTypeDescription" Placeholder="<?php echo $this->lang->line('user_type_description'); ?>" class="form-control form-control-sm"></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary  btn-sm" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
				<button type="button" id="newUserTypeSave" class="btn btn-info btn-sm"><?php echo $this->lang->line('save_user_type'); ?></button>
			</div>
		</div>
	</div>
</div>
<script> var ALERT_US_TYP_ADDED_SUCCESS = "<?php echo $this->lang->line('alert_user_type_added_success');?>"; </script>