<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('categories'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('edit_sub_category'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="row  d-flex justify-content-center">
						<div class="card">
							<div class="row card-body">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<li>
										<a href="<?php echo base_url();?>subcategoriesList" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('categories'); ?>">
											<span class="range-text"> <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('sub_categories'); ?></span>
										</a>
									</li>
									
								</ul>
								</div>
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
									<?php 
										if ($this->session->flashdata('errors')){
											echo $this->session->flashdata('errors');
										}
										$data='';
										if($this->session->flashdata('data')) {
											$data = $this->session->flashdata('data');
										}
									?>
									<form method="post" action="<?php echo base_url('product/updateSubCategory');?>">
									<div class="row card">
										<div class="card-header bg-dark opacity-3">
											<h6 class="card-title text-white"><?php echo $this->lang->line('edit_sub_category'); ?></h6>
										</div>
										<div class="card-body border border-gray">
											<div class="row justify-content-center">
                                            <input type="hidden" name="catId" value="<?php echo $category->sub_category_id; ?>" />
                                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label for="categoryName"><?php echo $this->lang->line('category_name'); ?></label>
                                                        <select class="form-control select2" name="productCategory" id="productCategory" required>
                                                        <option value="">Select Category</option>
                                                        <?php foreach ($product_categories as $all_ategory) { ?>
                                                            <option value="<?= $all_ategory->category_id; ?>" 
                                                                <?= ($all_ategory->category_id == $category->category_id) ? 'selected' : ''; ?>>
                                                                <?= $all_ategory->category_name; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>

													</div>
												</div>



												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label for="categoryName"><?php echo $this->lang->line('sub_category_name'); ?></label>
														
														<input type="text" class="form-control form-control-sm" name="categoryName" id="categoryName" value="<?php echo $category->sub_category_name;?>" placeholder="<?php echo $this->lang->line('sub_category_name'); ?>" REQUIRED>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('sub_category_description'); ?></label>
														<textarea class="form-control  form-control-sm" name="categoryDescription" id="categoryDescription" placeholder="<?php echo $this->lang->line('sub_category_description'); ?>" ><?php echo $category->category_description;?></textarea>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="row justify-content-center col-12">
										<button type="submit" name="updateProductCategory" id="updateProductCategory" class="btn btn-primary col-xl-6 col-lg-6 col-md-6 col-sm-12"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('update_sub_category'); ?></button>
									</div>
									</form>
								</div>		
							</div>
						</div>
					</div>
				</div>
				
	
	