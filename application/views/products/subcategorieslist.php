<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('sub_categories'); ?></li>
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
												<th><?php echo $this->lang->line('sub_category_name'); ?></th>
                                                <th><?php echo $this->lang->line('category_name'); ?></th>
												<th><?php echo $this->lang->line('description'); ?></th>
												<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 87) || $this->global_model->hasTaskAccess($this->session->userdata('userid'), 88)) { ?>
												<th style="width: 215px !important;"><?php echo $this->lang->line('action'); ?></th>
												<?php } ?>
											</tr>
										</thead>
										<tbody>
											<?php 
											$count = 0;
											if($categories) {
												foreach ($categories as $category) { 
                                                  $product_categories     = $this->db->where('category_id',$category->category_id)->get('product_categories')->row_array();
												  $product_sub_categories = $this->db->where('sub_category_id',$category->sub_category_id)->get('products')->row_array();
											 
												  $count++;
												?>
												<tr>
													<td><?php echo $count;?></td>
													<td><?php echo $category->sub_category_name;?></td>

                                                    <td><?php echo !empty($product_categories['category_name']) ? $product_categories['category_name'] : 'NA'; ?></td>

													<td><?php echo !empty($category->category_description) ? $category->category_description : '-'; ?></td>

													<td>
													<div class="d-flex" style="gap: 15px;">
														<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 87)) { ?>
														<a href="<?php echo base_url();?>subcategories/edit/<?php echo $category->sub_category_id;?>" class="btn btn-sm btn-primary" title="<?php echo $this->lang->line('edit_sub_category'); ?>"><i class="fa fa-edit"></i> <?php echo $this->lang->line('edit_sub_category'); ?></a>
														<?php }?>

														<?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 88)) { ?>
    
															<?php if (empty($product_sub_categories)) { ?>
															<button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deletesubCategoryModal" data-id="<?php echo $category->sub_category_id; ?>">
														<i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?>
    														</button>
															<?php } else { ?>
																<button type="button" class="btn btn-sm btn-danger" disabled title="Sub Category can't be deleted. Products are assigned.">
																	<i class="fa fa-trash" style="margin-top: -3px;"></i> <?php echo $this->lang->line('delete'); ?>
																</button>

																<?php } ?>

														</div>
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
	

			
			<div class="modal fade" id="deletesubCategoryModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Delete Sub Category</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
          Are you sure you want to delete the subcategory?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeletesub">Delete</button>
            </div>
        </div>
    </div>
</div>
