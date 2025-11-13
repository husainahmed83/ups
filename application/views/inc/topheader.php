<!-- Page content start  -->
<div class="page-content">
	<header class="header">
		<div class="toggle-btns">
			<a id="toggle-sidebar" href="#">
				<i class="icon-align-justify"></i>
			</a>
			<a id="pin-sidebar" href="#">
				<i class="fa fa-bars" aria-hidden="true"></i>
			</a>
		</div>
		<div class="header-items">
			<div class="page-title ml-2 ">
				<!-- Page Title -->
				<h6 class="text-primary"><?php echo (($title) ? decodeHtmlEntity($title) : $this->lang->line('app_title')); ?> </h6>
			</div>
		</div>
		<div class="header-items">
			<ul class="header-actions">
				 
				<li class="dropdown">
				 
					<button type="button" class="btn header-item waves-effect" data-toggle="dropdown"
						aria-haspopup="true" aria-expanded="false">
						<a href="" id="userSettings" class="user-settings" data-toggle="dropdown" aria-haspopup="false">
							<?php if ($this->session->userdata('site_lang') == "arabic") { ?>
								<span class="user-name"> العربية </span> <img class="ms-2"
									src="<?php echo base_url(); ?>assets/img/flags/ksa_flag.jpg" alt="اللغة العربية" width="16px" height="16px">
							<?php } else { ?>
								<span class="user-name"> English <img
										src="<?php echo base_url(); ?>assets/img/flags/us_flag.jpg" alt="English Language" width="16px" height="16px"></span>
							<?php } ?>
						</a>
					</button>
					<div class="dropdown-menu dropdown-menu-end" id="langSection">

						<!-- item-->
						<a href="<?php echo base_url("dashboard/switchLang/english"); ?>" class="dropdown-item notify-item">
							<img src="<?php echo base_url(); ?>assets/img/flags/us_flag.jpg" alt="user-image" height="16px" width="16px"> <span
								class="align-middle"> English </span>
						</a>
						<!-- item-->
						<a href="<?php echo base_url("dashboard/switchLang/arabic"); ?>" class="dropdown-item notify-item">
							<img src="<?php echo base_url(); ?>assets/img/flags/ksa_flag.jpg" alt="user-image" height="16px" width="16px"> <span
								class="align-middle"> العربية </span>
						</a>
 
					</div>
					 
				</li>
 
				<!-- Current User Menu -->

				    <?php 
						$userid = $this->session->userdata('userid');

						$user = $this->global_model->getSingleRow('users', ['id'=>$userid], ['fullName', 'user_type']);  // safer to get entire row once
						$userType = $this->global_model->getItem('user_types', 'id', $user->user_type, 'user_type');
						$canChangePassword = $this->global_model->hasTaskAccess($userid, 74);
 
						$userName = isset($user->fullName) ? $user->fullName : '';
						$userTypeText = isset($userType) ? $userType : '';
					?>

					<li class="dropdown">
						<a href="#" id="userSettings" class="user-settings" data-toggle="dropdown" aria-haspopup="true">
							<span class="user-name"><?php echo $userName; ?> </span>
							<i class="icon-chevron-down1"></i>
						</a>
						<div class="dropdown-menu dropdown-menu-right" aria-labelledby="userSettings">
							<div class="header-profile-actions">
								<div class="header-user-profile">
									<h6><?php echo $userName; ?></h6>
									<p><?php echo $userTypeText; ?></p>
								</div>
								<?php if (!empty($canChangePassword)) { ?>
									<a href="<?php echo base_url(); ?>user/change-password"><i class="icon-lock2"></i> <?php echo $this->lang->line('change_password'); ?></a>
								<?php } ?>
								<a href="<?php echo base_url(); ?>logout"><i class="icon-log-out1"></i><?php echo $this->lang->line('logout'); ?></a>
							</div>
						</div>
					</li>
			</ul>
		</div>
 
	</header>