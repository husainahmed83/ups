<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('categories'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('new_subcategory'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="row  d-flex justify-content-center">
						<div class="card">
							<div class="row card-body">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<li>
										<a href="<?php echo base_url();?>subcategoriesList" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('sub_categories'); ?>">
											<span class="range-text"> <i class="fa fa-barcode"></i> <?php echo $this->lang->line('sub_categories'); ?></span>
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
									<form method="post" action="<?php echo base_url('product/storesubcategory');?>">
									<div class="row card">
										<div class="card-header bg-dark opacity-3">
											<h6 class="card-title text-white"><?php echo $this->lang->line('new_subcategory'); ?></h6>
										</div>
										<div class="card-body border border-gray">
											<div class="row justify-content-center">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label for="categoryName"><?php echo $this->lang->line('category_name'); ?></label>
                                                        <select class="form-control select2" name="productCategory" id="productCategory" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category) { ?>
                            <option value="<?= $category->category_id; ?>"><?= $category->category_name; ?></option>
                        <?php } ?>
                    </select>
													</div>
												</div>
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label >Sub Category Name</label>
                                                        <input type="text" name="new_sub_category" id="new_sub_category" class="form-control" placeholder="Enter Sub Category Name" required>
													</div>
												</div>

                                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('sub_category_description'); ?></label>
                                                        <input type="text" name="new_sub_category_decription" id="new_sub_new_sub_category_decriptioncategory" class="form-control" placeholder="Enter description" required>
													</div>
												</div>

                                                
											</div>
										</div>
									</div>
									<div class="row justify-content-center col-12">
										<button type="submit" name="saveProductCategory" id="saveProductCategory" class="btn btn-primary col-xl-6 col-lg-6 col-md-6 col-sm-12"><i class="fa fa-save"></i><?php echo $this->lang->line('save_sub_category'); ?></button>
									</div>
									</form>
								</div>		
							</div>
						</div>
					</div>
				</div>
				
	
	