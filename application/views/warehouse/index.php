			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('warehouses'); ?></li>
					<li class="breadcrumb-item"><?php echo $title; ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('dashboard'); ?></li>
				</ol>
			</div>
			<div class="main-container">
				<div class="row gutters ml-2">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

						<!-- WIDGETS -->
						<div class="row">
							<?php
							$warehouseid	= $this->session->userdata('warehouseid');
							$loggedUserData	= $this->global_model->getSingleRow('users', ['id' => $this->session->userdata('userid')], 'user_type');
 							$user_type	    = $loggedUserData->user_type;
 
							?>
							<?php // if ($user_type != 10) {  
							 if (in_array($user_type, getNonCustomerNonCustomRoleIds())) { ?>
							   
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('users/list'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-warning">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('users'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-warning"><?php echo $ttl_users; ?></h4>
														<p class="mb-0 small-text">
															<?php echo $this->lang->line('including') . ' ' . $blocked_users . ' ' . $this->lang->line('blocked'); ?>
														</p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
														<i class="fa fa-users"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

							<?php }

							 // FOR CUSTOMER DASHBOARD
							 // if ($user_type == 10) {
							  if (in_array($user_type, getCustomerTypeIds())) {
								?>
 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('products'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-success">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary">
															<?php echo $this->lang->line('products'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-success">
															<?php echo $total_products; ?>
														</h4>
														<p class="mb-0 small-text">
															<?php echo $this->lang->line('including') . ' ' . $inactive_products . ' ' . $this->lang->line('blocked'); ?>
														</p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
														<i class="fa fa-barcode"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('categories'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-success">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('categories'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-info"><?php echo $ttl_product_categories; ?></h4>
														<p class="mb-0 small-text"> Total Categories
														</p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="fa fa-sitemap"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('subcategories'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"> <?php echo $this->lang->line('sub_categories'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-stock"><?php echo $ttl_product_sub_categories; ?></h4>
														<p class="mb-0 small-text"> Total SubCategories
													</p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-stock text-white ms-auto"><i class="fa fa-cubes"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('products/stock'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
												<p class="mb-0 text-secondary"><?php echo $this->lang->line('qty_stock'); ?>
															<hr>
														</p>
												<h4 class="my-1 text-widget-reserved"> <?php echo $total_stock; ?> <small> <?php echo $this->lang->line('units'); ?></small></h4>
												<p class="mb-0 small-text"><?php echo $total_stock; ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-reserved text-white ms-auto"><span class="icon-verified_user"></span>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

							<?php }

							// FOR Admin DASHBOARD
							// if ($user_type != 10) {  
							if (in_array($user_type, getNonCustomerNonCustomRoleIds())) { ?>

								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('products'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-success">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary">
															<?php echo $this->lang->line('products'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-success">
															<?php echo $total_products; ?>
														</h4>
														<p class="mb-0 small-text">
															<?php echo $this->lang->line('including') . ' ' . $inactive_products . ' ' . $this->lang->line('blocked'); ?>
														</p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
														<i class="fa fa-barcode"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('products/stock'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-primary">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('qty_stock'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-primary"><?php echo $total_stock; ?> <small> <?php echo $this->lang->line('units'); ?></small></h4>
														<p class="mb-0 small-text"><?php echo number_format($warehouse_percentage, 2); ?>% of all warehouses</p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
														<span class="icon-verified_user"></span>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('suppliers'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('suppliers'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-supplier"><?php echo $total_suppliers ?></h4>
														<p class="mb-0 small-text"><?php echo $this->lang->line('including') . $inactive_suppliers . ' ' . $this->lang->line('blocked'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-supplier text-white ms-auto"><i class="fa fa-address-book"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('purchases/po'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('purchasing_orders'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-danger"><?php echo $ttl_orders; ?></h4>
														<p class="mb-0 small-text"><?php echo $this->lang->line('po_created'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto"><i class="fa fa-file-text"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('customers/orders'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('customer_orders'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-custorders"><?php echo $client_orders; ?></h4>
														<p class="mb-0 small-text"><?php echo $inapproved_cust_orders . ' ' . $this->lang->line('waiting_approval'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-custorders text-white ms-auto"><i class="fa fa-file-text"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
								 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('customers/deliveries'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('customer_deliveries'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-delivery"><?php echo $this->global_model->countItems('deliveries', 'warehouse_id', $warehouseid); ?></h4>
														<p class="mb-0 small-text"><?php echo $undelivered_deliveries . ' ' . $this->lang->line('waiting_delivery'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-delivery text-white ms-auto"><span class="icon-truck"></span>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('transfers/issued'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('transfers'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-transfer"><?php echo $transfers_count; ?></h4>
														<p class="mb-0 small-text"><?php echo $undelivered_transfers . ' ' . $this->lang->line('waiting_transfer'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-transfer text-white ms-auto"><span class="icon-swap_vert"></span>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('purchases/receivings'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('goods_reception'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-reception"><?php echo $count_receivings; ?></h4>
														<p class="mb-0 small-text"><?php echo $unstored . ' ' . $this->lang->line('waiting_storage'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-reception text-white ms-auto"><i class="fa fa-arrow-circle-o-down"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>
 
								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('transfers/returns'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('transfer_returns'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-return"><?php echo $transfer_returns; ?></h4>
														<p class="mb-0 small-text"><?php echo number_format($tr_ret_percentage, 2) . $this->lang->line('of_all_returns'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-return text-white ms-auto"><i class="fa fa-arrow-circle-left"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

								<div class="col-lg-3 col-sm-6">
									<a href="<?php echo base_url('deliveries/returns'); ?>" class="text-decoration-none">
										<div class="card-dash radius-10 border-start border-0 border-3 border-danger">
											<div class="card-body">
												<div class="d-flex align-items-center">
													<div>
														<p class="mb-0 text-secondary"><?php echo $this->lang->line('delivery_returns'); ?>
															<hr>
														</p>
														<h4 class="my-1 text-widget-delret"><?php echo $delivery_returns; ?></h4>
														<p class="mb-0 small-text"><?php echo number_format($del_ret_percentage, 2) . $this->lang->line('of_all_returns'); ?></p>
													</div>
													<div class="widgets-icons-2 rounded-circle bg-widget-delret text-white ms-auto"><i class="fa fa-arrow-circle-left"></i>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

							<?php } ?>

						</div>
						<!-- END WIDGETS -->
						<!--</div>-->
					</div>
				</div>
			</div>
			</div>