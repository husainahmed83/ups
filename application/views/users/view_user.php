			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('users'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('edit_user'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="row m-2">
						<div class="card">
							<div class="row card-body">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<li>
										<a href="<?php echo base_url();?>users/list" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('users'); ?>">
											<span class="range-text"> <i class="fa fa-users"></i> <?php echo $this->lang->line('users'); ?></span>
										</a>
									</li>
									<li>
										<a href="<?php echo base_url();?>users/banned" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('banned_users'); ?>">
											<span class="range-text"> <i class="fa fa-user-times"></i> <?php echo $this->lang->line('banned_users'); ?></span>
										</a>
									</li>
									 
									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 12)) {	?>
										<li>
											<a href="<?php echo base_url(); ?>users/roles" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('user_permission'); ?>"> <span class="range-text"> <i class="fa fa-vcard-o"></i> <?php echo $this->lang->line('user_permission'); ?></span> </a>
										</li>
									<?php } ?>
								</ul>
								</div>
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
									 
									<form method="post" enctype="multipart/form-data" action="#">
									
									<div class="row card">
										<div class="card-header bg-dark opacity-3">
											<h6 class="card-title text-white"><?php echo $this->lang->line('general_information'); ?></h6>
										</div>
										<div class="card-body border border-gray">
											<div class="row">

												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label for="userFullname"><?php echo $this->lang->line('full_name'); ?></label>
														<input type="text" class="form-control" name="edituserFullname" id="edituserFullname" value="<?php echo $user->fullName; ?>" placeholder="<?php echo $this->lang->line('full_name'); ?>" READONLY>
													</div>
												</div>

												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('user_type'); ?></label>
														<div class="d-flex">
															<select class="form-control select2" name="edit_user_user_type" id="new_user_user_type" READONLY>
																<option value="" disabled><?php echo $this->lang->line('select_user_type'); ?></option>
																<?php foreach ($user_types as $type) { 
																	if ($user){ 
																		if ($user->user_type==$type->id) {
																			echo '<option value="'.$type->id.'" selected>'.$type->user_type.'</option>';
																		} else {
																			echo '<option value="'.$type->id.'">'.$type->user_type.'</option>';
																		}																			
																	} else {
																	?>
																<option value="<?php echo $type->id;?>"><?php echo $type->user_type;?></option>
																<?php } 
																	} 
																?>
															</select>
															 
														</div>
													</div>
												</div>
											
												<div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('select_warehouse'); ?></label>
														<div class="d-flex">
														  <select class="select2" name="edit_user_warehouse[]" multiple id="edit_user_warehouse" READONLY disabled>
															<option ><?php echo $this->lang->line('select_warehouse'); ?></option>
															<?php foreach ($warehouses as $warehouse) { $selected = in_array($warehouse->id, $warehouse_ids) ? 'selected' : ''; echo '<option value="'.$warehouse->id.'" '.$selected.'>'.$warehouse->warehouseName.'</option>'; } ?>
												          </select>
														</div>
													</div>
												</div>

												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('username'); ?></label>
														<input type="text"  name="edituser_username" id="edituser_username" value="<?php  echo $user->username; ?>" class="form-control"  placeholder="<?php echo $this->lang->line('username'); ?>" DISABLED>
													</div>
												</div>

												<div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
													<div class="form-group">
														<label ><?php echo $this->lang->line('email'); ?></label>
														<input type="email" name="edituser_email" id="edituser_email" value="<?php  echo $user->email; ?>" class="form-control" placeholder="<?php echo $this->lang->line('email'); ?>" DISABLED>
													</div>
												</div>
  
												<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 text-right">
													<div class="form-group">
														<div id="productPictureViewuser">
															<?php $imagePath =  base_url() . 'assets/application/avatar.png';

																  if(!empty($user->profileImage)){ 
																	if ($_SERVER['SERVER_NAME'] != 'localhost') {
																		
																		$imagePath = generateSignedUrl('uploads/users/' . $user->profileImage);
																		
																	} else {
																		$imagePath =  base_url() . 'assets/application/avatar.png';
																	}
																  }
														
															?>
															<img style="display: inline-block;" src="<?php echo $imagePath; ?>" class="content-img" id="editUserImage" height="50px" width="50px"/>
														</div>
													</div>
												</div>
 
											</div>
										</div>
									</div>
									<!-- USER CONNECTION DETAILS -->

									<div class="table-responsive txtTable">
									  <table id="fixedHeaderAjaxTable" class="table custom-table userTable" baseUrl="user/getCustomUsersAjax/<?=$user->id?>" style="width: max-content !important; min-width: 100% !important;" >

										<thead>
											<tr>
												<th width="80px"><?php echo $this->lang->line('user_picture'); ?></th>
												<th ><?php echo $this->lang->line('fullname'); ?></th>
												<th ><?php echo $this->lang->line('username'); ?></th>
												<th><?php echo $this->lang->line('email'); ?></th>
												<th width="80px"><?php echo $this->lang->line('status'); ?></th>
												<th><?php echo $this->lang->line('user_type'); ?></th>
												<th><?php echo $this->lang->line('registration_date'); ?></th>
												<!-- <th width="150px"><?php echo $this->lang->line('action'); ?></th> -->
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
								  
									<div class="row justify-content-center col-12">
										<a type="button" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" href="<?php echo base_url('users/list'); ?>"><i class="fa fa-arrow-left mb-1"></i> <?php echo $this->lang->line('go_back'); ?></a>
									</div>
									</form>
								</div>		
							</div>
						</div>
					</div>
				</div>
 