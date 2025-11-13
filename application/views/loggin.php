<?php if ($this->session->userdata('site_lang') == "arabic") { ?>

	<body class="authentication" dir="rtl">
	<?php } else { ?>

		<body class="authentication" dir="ltr">
		<?php } ?>
		<div class="container">
			<form class="form-horizontal" action="<?php echo base_url(); ?>login" method="post" id="">
				<div class="row justify-content-md-center">
					<div class="col-xl-4 col-lg-5 col-md-6 col-sm-12 login-screen-parent">
						<div class="login-screen">
							<div class="login-box">

								<?php
								$image_file = trim($applicationRow->logo, "\""); // Remove extra quotes if present
								$image_path = base_url() . 'uploads/application/' . $image_file;
								?>

								<!-- <a href="#" class="login-logo">
									<img class="mw-100" src="<?= htmlspecialchars($image_path, ENT_QUOTES, 'UTF-8') ?>" alt="AWMS logo">
								</a> -->
								<a href="#" class="login-logo">
									<img class="mw-100" src="<?php echo base_url(); ?>uploads/application/e529fb4c35d4295a.png" alt="AWMS logo" logo-url="<?= htmlspecialchars($image_path, ENT_QUOTES, 'UTF-8') ?>">
								</a>

								<h6 class="text-center"><?php echo $applicationRow->long_name; ?> - <?php echo $applicationRow->short_name; ?></h6>
								<hr />
								<h5 class="text-center"><?php echo $this->lang->line('login_title'); ?></h5>
								<?php if (isset($loginError)) {
									echo $loginError;
								} ?>
								<?php echo $this->session->flashdata('confirmation_msg'); ?>
								<?php echo $this->session->flashdata('emailExist'); ?>

								<div class="form-group d-flex ml-5">
									<label class="mt-2"><?php echo $this->lang->line('select_language'); ?> </label>
									<div class="dropdown d-none d-md-block me-2">
										<button type="button" class="btn header-item waves-effect" data-toggle="dropdown"
											aria-haspopup="true" aria-expanded="false">
											<?php if ($this->session->userdata('site_lang') == "arabic") { ?>
												<span class="font-size-16"> العربية </span> <img class="ms-2"
													src="<?php echo base_url(); ?>assets/img/flags/ksa_flag.jpg" alt="اللغة العربية" height="16px" width="16px">
											<?php } elseif ($this->session->userdata('site_lang') == "french") { ?>
												<span class="font-size-16"> Fran&ccedil;ais </span> <img class="ms-2"
													src="<?php echo base_url(); ?>assets/img/flags/french_flag.jpg" alt="Langue Francaise" height="16px" width="16px">
											<?php } else { ?>
												<span class="font-size-16"> English </span> <img class="ms-2"
													src="<?php echo base_url(); ?>assets/img/flags/us_flag.jpg" alt="English Language" height="16px" width="16px">
											<?php } ?>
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
									</div>
								</div>

								<div class="form-group">
									<input type="email" name="email" id="userEmail" class="form-control" placeholder="<?php echo $this->lang->line('email'); ?>" value="<?php echo get_cookie("loginId"); ?>" REQUIRED>
								</div>

								<div class="form-group position-relative">
									<input type="password" name="password" id="userPassword" class="form-control" placeholder="<?php echo $this->lang->line('password'); ?>" value="<?php echo get_cookie("loginPass"); ?>" REQUIRED>
									<div class="eye" style="top:8px; right:12px; position:absolute;">
										<i class="fa fa-eye-slash" id="passwordToggle"></i>
									</div>
								</div>

								<div class="form-group">
									<button type="submit" name="submitLogin" class="btn btn-primary btn-block"><?php echo $this->lang->line('login'); ?></button>
								</div>

								<hr>
								<div class="text-center position-relative">
									<small class="text-muted"><?php echo $this->lang->line('copyrights'); ?> &copy; <?php echo date('Y'); ?> <a href="#">UPS - Warehouse Management System</a></strong>. <?php echo $this->lang->line('all_rights_reserved'); ?></small>
								</div>


							</div>
						</div>
					</div>
				</div>
			</form>

		</div>
		<!-- Container end -->
		<!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
		<script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
		<script>
			$(document).ready(function() {

				$('#passwordToggle').click(function() { console.log('hgellloo');
					const passwordField = $('#userPassword');
					const fieldType     = passwordField.attr('type') === 'password' ? 'text' : 'password';

					passwordField.attr('type', fieldType);

					$(this).toggleClass('fa-eye fa-eye-slash'); // Ensure consistent styling

				});
			});
		</script>
		</body>

		</html>