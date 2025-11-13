<?php //CHECK IF COMPANY SETTINGS ARE ALREADY EXIST
if (intval($this->global_model->countItems('companysettings')) == 0) {
	// if no settings  -> redirect to company settings page 
	redirect('company/settings');
} ?>

<div class="main-container mt-5">
	<div class="row gutters ml-2 mt-5 mb-5">
		<div class="col-lg-6 col-sm-6 mb-3">
			<div class="card-dash radius-10 border-start border-0 border-3 border-warning">
				<div class="card-body">
					<div class="d-flex align-items-center m-3">
						<div>
							<h4 class="mb-0 text-secondary"><?php echo $this->lang->line('warehouses'); ?>
								<hr>
							</h4>
							<h4 class="my-1 text-widget-shelves"> </h4>
							<p class="mb-0 small"></p>
						</div>
						<div class="widgets-icons-2 rounded-circle bg-linkedin text-white ms-auto"><span class="fa fa-industry"></span>
						</div>
					</div>
					<div class="text-center mb-3 ">
						<a href="<?php echo base_url(); ?>home" class="btn btn-linkedin">
							<span class="btn-gradient text-white">
								<?php if ($this->session->userdata('site_lang') == "arabic") { ?>
									<i class="fa fa-arrow-left"></i>
								<?php } else { ?>
									<i class="fa fa-arrow-right"></i>
								<?php } ?>
							</span>
							<span class="btn-text text-white"><?php echo $this->lang->line('more_details'); ?></span>
						</a>
					</div>
				</div>
			</div>
		</div>

		<div class="col-lg-6 col-sm-6 mb-3">
			<div class="card-dash radius-10 border-start border-0 border-3 border-warning">
				<div class="card-body">
					<div class="d-flex align-items-center m-3">
						<div>
							<h4 class="mb-0 text-secondary"><?php echo $this->lang->line('general_settings'); ?>
								<hr>
							</h4>
							<h4 class="my-1 text-widget-shelves"></h4>
							<p class="mb-0 small"></p>
						</div>
						<div class="widgets-icons-2 rounded-circle bg-linkedin text-white ms-auto"><span class="fa fa-cogs"></span>
						</div>
					</div>
					<div class="text-center mb-3">
						<a href="<?php echo base_url(); ?>general_settings" class="btn btn-linkedin">
							<span class="btn-gradient text-white">
								<?php if ($this->session->userdata('site_lang') == "arabic") { ?>
									<i class="fa fa-arrow-left"></i>
								<?php } else { ?>
									<i class="fa fa-arrow-right"></i>
								<?php } ?>

							</span>
							<span class="btn-text text-white"><?php echo $this->lang->line('more_details'); ?></span>
						</a>
					</div>
				</div>
			</div>
		</div>
		<?php /*
		<div class="col-lg-4 col-sm-6 mb-3">
			<div class="card-dash radius-10 border-start border-0 border-3 border-warning">
				<div class="card-body">
					<div class="d-flex align-items-center m-3">
						<div>
							<h4 class="mb-0 text-secondary"><?php echo $this->lang->line('users'); ?>
								<hr>
							</h4>
							<h4 class="my-1 text-widget-shelves"></h4>
							<p class="mb-0 small"></p>
						</div>
						<div class="widgets-icons-2 rounded-circle bg-linkedin text-white ms-auto"><span class="fa fa-users"></span>
						</div>
					</div>
					<div class="text-center mb-3">
						<a href="<?php echo base_url(); ?>users/list" class="btn btn-linkedin">
							<span class="btn-gradient text-white">
								<?php if ($this->session->userdata('site_lang') == "arabic") { ?>
									<i class="fa fa-arrow-left"></i>
								<?php } else { ?>
									<i class="fa fa-arrow-right"></i>
								<?php } ?>
							</span>
							<span class="btn-text text-white"><?php echo $this->lang->line('more_details'); ?></span>
						</a>
					</div>
				</div>
			</div>
		</div> */ ?>
	</div>