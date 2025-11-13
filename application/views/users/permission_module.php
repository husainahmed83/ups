			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('users'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('permission_module'); ?></li>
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
									<table id="fixedHeadersubcategory" class="table custom-table txtTable">
										<thead>
											<tr>
												<th>#</th>
												<th><?php echo $this->lang->line('name'); ?></th>
												<th><?php echo $this->lang->line('status'); ?></th>
												<th><?php echo $this->lang->line('customer_visiblilty'); ?></th>
												<th width="20%"><?php echo $this->lang->line('action'); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php
											  $count = 0;
											    if ($modules) {
												  foreach ($modules as $module) {
													 
													$count++;
											?>
													<tr>
														<td><?php echo $count; ?></td>
														<td><?php echo $module->module_name; ?></td>
														<td><?php echo ($module->status=='1')?'Active':'<b>Inactive</b>'; ?></td>
														<td><?php echo ($module->for_customer=='0')?'No':'<b>Yes</b>'; ?></td>
														<td>
															<a href="<?php echo base_url(); ?>permission/module/edit/<?php echo $module->id; ?>" class="btn btn-sm btn-primary" title="<?php echo $this->lang->line('edit_permission'); ?>"><i class="fa fa-edit"></i> <?php echo $this->lang->line('edit'); ?></a>
															  
															<?php /* if (empty($users)) { ?>

																<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteUserTypeModal" data-id="<?php echo $module->id; ?>"> <i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?> </button>

															 <?php } else { ?>

																<button type="button" class="btn btn-sm btn-danger" disabled title="User type can't be deleted. It is currently in use."> <i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?>
																</button>

															<?php } */ ?>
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