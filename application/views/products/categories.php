			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('categories'); ?></li>
				</ol>
				
			</div>
			<div class="">
				<div class="main-container">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">
								<ul class="top-icons pull-right text-info">
									<li>
										<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
										<a href="<?php echo base_url();?>categories/new" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_category'); ?>">
											<span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_category'); ?></span>
										</a>
										<?php } ?>
									</li>


									<li>
										<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 87)) { ?>
										<a href="<?php echo base_url();?>subcategories" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_subcategory'); ?>">
											<span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_subcategory'); ?></span>
										</a>
										<?php } ?>
									</li>

									<li>
										<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 86)) { ?>
										<a href="<?php echo base_url();?>subcategoriesList" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('sub_category_list'); ?>">
											<span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('sub_category_list'); ?></span>
										</a>
										<?php } ?>
									</li>
 
								</ul>
								<div class="table-responsive">
									<?php echo $this->session->flashdata('addsuccess'); ?>
									<?php echo $this->session->flashdata('updatesuccess'); ?>
									<?php echo $this->session->flashdata('catnotexist'); ?>
									<table id="fixedHeadersubcategory" class="table custom-table txtTable">
										<thead>
											<tr>
												<th>#</th>
												<th><?php echo $this->lang->line('name'); ?></th>
												<th><?php echo $this->lang->line('description'); ?></th>
												<th width="20%"><?php echo $this->lang->line('action'); ?></th>
											</tr>
										</thead>
										<tbody>
											<?php 
											$count = 0;
											if($categories) {
												foreach ($categories as $category) { 
													$products = $this->db->where('category_id',$category->category_id)->get('products')->row_array();
												$count++;
												?>
												<tr>
													<td><?php echo $count;?></td>
													<td><?php echo $category->category_name;?></td>
													<td><?php echo $category->category_description;?></td>
													<td>
														<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
														<a href="<?php echo base_url();?>categories/edit/<?php echo $category->category_id;?>" class="btn btn-sm btn-primary" title="<?php echo $this->lang->line('edit_category'); ?>"><i class="fa fa-edit"></i> <?php echo $this->lang->line('edit_category'); ?></a>
														<?php }?>

														<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 89)) { ?>
															<?php if (empty($products)) { ?>
															
																<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteCategoryModal" data-id="<?php echo $category->category_id; ?>">
																	<i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?>
																</button>

															<?php } else { ?>

																<button type="button" class="btn btn-sm btn-danger" disabled title="Category can't be deleted. Products are assigned.">
																	<i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?>
																</button>
															<?php } ?>

														<?php } ?>
 
													</td>
												</tr>
												<?php }
											}												
											?>
										</tbody>
									</table>
								</div>		
							</div>
						</div>
					</div>
				</div>
			</div>
	

			<div class="modal fade" id="deleteCategoryModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Delete Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
          Are you sure you want to delete the category?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>


