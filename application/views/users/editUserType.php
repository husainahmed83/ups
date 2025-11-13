			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('users'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('user_types'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('edit_user_type'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="row  d-flex justify-content-center">
						<div class="card">
							<div class="row card-body">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<li>
										<a href="<?php echo base_url();?>users/types" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('user_types'); ?>">
											<span class="range-text"> <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('user_types'); ?></span>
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
									<form method="post" action="<?php echo base_url('user/updateUserType');?>">
									<div class="row card">
										
									    <div class="card-header bg-dark opacity-3">
											<h6 class="card-title text-white"><?php echo $this->lang->line('edit_user_type'); ?></h6>
										</div>

										<div class="card-body border border-gray">
											<div class="row justify-content-center">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label for="user_type"><?php echo $this->lang->line('name'); ?></label>
														<input type="hidden" name="catId" value="<?php echo $user_type->id; ?>" />
														<input type="text" class="form-control form-control-sm" name="user_type" id="user_type" value="<?php echo $user_type->user_type;?>" placeholder="<?php echo $this->lang->line('user_type'); ?>" REQUIRED>
													</div>
												</div>

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('status'); ?></label>
														<select name="status" id="" class="form-control select2" Required >
															<option value=""> <?php echo $this->lang->line('select'); ?> </option> 
															<option value="1" <?=($user_type->status==1)?'selected':''?>> <?php echo $this->lang->line('active'); ?> </option> 
															<option value="0" <?=($user_type->status==0)?'selected':''?>> <?php echo $this->lang->line('inactive'); ?> </option> 
														</select>
													</div>
												</div>
 
											</div>
										</div>
									</div>
									<div class="row justify-content-center col-12">
										<button type="submit" name="updateUserType" id="updateUserType" class="btn btn-primary col-xl-6 col-lg-6 col-md-6 col-sm-12"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('update_user_type'); ?></button>
									</div>
									</form>
								</div>		
							</div>
						</div>
					</div>
				</div>
				
	
	