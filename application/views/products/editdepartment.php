<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('department'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('edit_department'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="row  d-flex justify-content-center">
						<div class="card">
							<div class="row card-body">
								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<li>
										<a href="<?php echo base_url();?>products/departments" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('department'); ?>">
											<span class="range-text"> <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('department'); ?></span>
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
									<form method="post">
    <div class="row card">
        <div class="card-header bg-dark opacity-3">
            <h6 class="card-title text-white"><?php echo $this->lang->line('edit_department'); ?></h6>
        </div>
        <div class="card-body border border-gray">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="form-group">
                        <label for="department_name"><?php echo $this->lang->line('department_name'); ?></label>
                        <input type="hidden" name="departmentid" id="departmentid" value="<?php echo $department->department_id; ?>" />
                        <input type="text" class="form-control form-control-sm" name="department_name" id="department_name" 
                               value="<?php echo $department->department_name; ?>" 
                               placeholder="<?php echo $this->lang->line('department_name'); ?>" required>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row justify-content-center col-12">
        <button type="submit" name="updatedepartment" id="updatedepartment" 
                class="btn btn-primary col-xl-6 col-lg-6 col-md-6 col-sm-12">
            <i class="fa fa-refresh"></i> <?php echo $this->lang->line('update_department'); ?>
        </button>
    </div>
</form>

								</div>		
							</div>
						</div>
					</div>
				</div>
				
	
	