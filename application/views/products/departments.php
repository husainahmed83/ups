<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('department'); ?></li>
	</ol>
</div>
<div class="">
	<div class="main-container">
		<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			<div class="card">
				<div class="card-body">
					<ul class="top-icons pull-right text-info small">
						<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 14)) { ?>
							<li>
								<a href="<?php echo base_url(); ?>products/new" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_product'); ?>"> <span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_product'); ?></span> </a>
							</li>
						<?php } if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
							<li>
								<a href="<?php echo base_url(); ?>categories" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('categories'); ?>"> <span class="range-text"> <i class="fa fa-th-list"></i> <?php echo $this->lang->line('categories'); ?></span> </a>
							</li>
						<?php } ?>
					</ul>
					<div class="table-responsive">
						<?php echo $this->session->flashdata('addsuccess'); echo $this->session->flashdata('updatesuccess'); ?>
					 
						<table id="fixedHeadersubcategory" class="table custom-table txtTable">
							<thead>
								<tr>
									<th><?php echo $this->lang->line('name'); ?></th>
									<th><?php echo $this->lang->line('action'); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$ct = 0;
								if ($department) {
									foreach ($department as $depart) {
										$ct++;
										$products = $this->db->where('department_id', $depart->department_id)->get('products')->row_array(); ?>
										<tr>
											<td> <?php echo  $depart->department_name ?></td>
											<td>
												<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
													<a href="<?php echo base_url(); ?>department/edit/<?php echo $depart->department_id; ?>" class="btn btn-sm btn-primary" title="<?php echo $this->lang->line('edit_department'); ?>"><i class="fa fa-edit"></i> <?php echo $this->lang->line('edit_department'); ?></a>
												<?php }  
												  if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23) && empty($products)) { ?>
													<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deletedepartmentModal" data-id="<?php echo $depart->department_id; ?>">
														<i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?>
													</button>
												<?php } ?>
											</td>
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
  
<div class="modal fade" id="deletedepartmentModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="deleteModalLabel">Delete Department</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				Are you sure you want to delete the department?
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-danger" id="confirmDeletedepartment">Delete</button>
			</div>
		</div>
	</div>
</div>