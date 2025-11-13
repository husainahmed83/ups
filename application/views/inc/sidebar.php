<!-- Sidebar wrapper start -->
<nav id="sidebar" class="sidebar-wrapper shadow <?php if ((!$this->session->userdata('warehouseid')) or ($this->session->userdata('oldemail') == 'admin@mywarehouse.com')) { echo 'disable-sidebar'; } ?>" <?php if (!$this->session->userdata('warehouseid')) { echo 'title="Please choose a warehouse to enable the sidebar !!"'; } ?>>

	<!-- Sidebar brand start  -->
	<div class="sidebar-brand">
		<a href="<?php echo base_url("warehouse"); ?>" class="logo mb-2">
			<img class="sidebar-logo" src="<?php echo base_url(); ?>assets/img/Ups logo.svg" alt="MWH-WMS">
		</a>
		<a href="<?php echo base_url("warehouse"); ?>" class="logo-sm mb-2">
			<img src="<?php echo base_url(); ?>assets/img/logo2.png" alt="MWH-WMS">
		</a>
	</div>
	<!-- Sidebar brand end  -->

	<!-- Sidebar content start -->
	<div class="sidebar-content overflow-auto <?php if ((!$this->session->userdata('warehouseid')) or ($this->session->userdata('oldemail') == 'admin@mywarehouse.com')) { echo 'disabled-div'; } ?>">

		<!-- sidebar menu start -->
		<div class="sidebar-menu">
			<ul>
				<!-- GENERAL SECTION -->

				<li class="header-menu"><?php echo $this->lang->line('general'); ?></li>
				<li <?php if (isset($activemenu) && $activemenu == 'dash') {
						echo 'class="active-page-link"';
					} ?>>
					<a href="<?php echo base_url(); ?>warehouse">
						<i class="icon-home2"></i>
						<span class="menu-text"><?php echo $this->lang->line('dashboard'); ?></span>
					</a>
				</li>

				<!--   APPLICATION SETTINGS -->
				<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 1)) { ?>
					<li <?php if (isset($activemenu) && $activemenu == 'genset') {
							echo 'class="active-page-link"';
						} ?>>
						<a href="<?php echo base_url(); ?>general_settings">
							<i class="icon-settings1"></i>
							<span class="menu-text"><?php echo $this->lang->line('general_settings'); ?></span>
						</a>
					</li>
				<?php } ?>

				<!-- SWITCH WAREHOUSE -->

				<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 5)) { ?>
					<li <?php if (isset($activemenu) && $activemenu == 'warh') {
							echo 'class="active-page-link"';
						} ?>>
						<a href="<?php echo base_url(); ?>home">
							<i class="icon-settings1"></i>
							<span class="menu-text"><?php echo $this->lang->line('switch_warehouse'); ?></span>
						</a>
					</li>
				<?php } ?>

				<!--   USER WAREHOUSE -->

				<li class="header-menu"><?php echo $this->lang->line('user_management'); ?></li>
				<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 8)) { ?>
					<li <?php if (isset($activemenu) && $activemenu == 'allusers') {
							echo 'class="active-page-link"';
						} ?>>
						<a href="<?php echo base_url(); ?>users/list">
							<i class="fa fa-users"></i>
							<span class="menu-text"><?php echo $this->lang->line('users'); ?></span>
						</a>
					</li>
				<?php } if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 9)) { ?>
					<li <?php if (isset($activemenu) && $activemenu == 'newuser') {
							echo 'class="active-page-link"';
						} ?>>
						<a href="<?php echo base_url(); ?>users/new">
							<i class="fa fa-user-plus"></i>
							<span class="menu-text"><?php echo $this->lang->line('new_user'); ?></span>
						</a>
					</li>

				<?php } 

				$loggedUserData = $this->global_model->RetreiveRow('users', ['id' => $this->session->userdata('userid')]);
				$checkCustomRole = $this->global_model->isCustomUser($this->session->userdata('userid'));
  
				if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 12)) {
					if (in_array($loggedUserData->user_type, getNonCustomerAndSuperRoleIds())) {
				?>
					<li <?php if (isset($activemenu) && $activemenu == 'roles') {
							echo 'class="active-page-link"';
						} ?>>
						<a href="<?php echo base_url(); ?>users/roles">
							<i class="fa fa-vcard-o"></i>
							<span class="menu-text"><?php echo $this->lang->line('user_permission'); ?></span>
						</a>
					</li>
				<?php } } ?>

				<!-- WAREHOUSE SECTION -->
				<?php
				$warhSettingsAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 7);
				$storageManagementAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 14);
				$warhLayoutAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 13);
				?>
				<?php if ($warhSettingsAccess && $storageManagementAccess && $warhLayoutAccess) { ?>
					<!-- ***** If the user is authorized to manage the warehouse settings ***** -->
					<?php if ($this->session->userdata('warehouseid') && $warhSettingsAccess) { ?>
						<li class="header-menu"><?php echo $this->lang->line('warehouse'); ?></li>
						<li <?php if (isset($activemenu) && $activemenu == 'warset') {
								echo 'class="active-page-link"';
							} ?>>
							<a href="<?php echo base_url(); ?>warehouse/settings">
								<i class="icon-settings1"></i>
								<span class="menu-text"><?php echo $this->lang->line('warehouse_settings'); ?></span>
							</a>
						</li>
					<?php }
					// ***** If the user is authorized to manage the storage ***** -->
					/* if ($storageManagementAccess) { ?>
						<li <?php if (isset($activemenu) && $activemenu == 'warman') {
								echo 'class="active-page-link"';
							} ?>>
							<a href="<?php echo base_url(); ?>storage/overview">
								<i class="icon-package"></i>
								<span class="menu-text"><?php echo $this->lang->line('storage_management'); ?></span>
							</a>
						</li>
				<?php } */
				} ?>

				<!-- PRODUCTS SECTION -->

				<?php
				$displayProductAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 18);
				$editProductAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 17);
				$productCategoryAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 23);
				?>

				    <?php if ($displayProductAccess || $editProductAccess) { ?>
					<li class="header-menu"><?php echo $this->lang->line('products'); ?></li>
					<!-- ***** If the user is authorized to display products ***** -->
					<?php if ($displayProductAccess) { ?>
						<li <?php if (isset($activemenu) && $activemenu == 'prod') {
								echo 'class="active-page-link"';
							} ?>>
							<a href="<?php echo base_url(); ?>products">
								<i class="icon-package"></i>
								<span class="menu-text"><?php echo $this->lang->line('products'); ?></span>
							</a>
						</li>
					<?php } } if($productCategoryAccess){ ?>

						<li <?php if (isset($activemenu) && $activemenu == 'cat') {
								echo 'class="active-page-link"';
							} ?>>
							<a href="<?php echo base_url(); ?>categories">
								<i class="icon-list2"></i>
								<span class="menu-text"><?php echo $this->lang->line('categories'); ?></span>
							</a>
						</li>
				<?php } ?>
				 
				<!-- STOCK & INVENTORY -->

			<?php
				$currentStockAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 26);
				$stockMvtAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 27);
				$newStockAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 28);
				$inventoryControlAceess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 29);
				$eoqAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 30);
				$storagePositionAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 31);
				$physicalInventoryAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 32);
				$newTransferAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 34);
				$transferReceivedAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 36);
				$transferIssuedAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 35);
				$customerOrdersAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 60);
				$addStockRequest  = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 79);
				$stockRequestList = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 78);
			?>

				<?php if ($addStockRequest || $stockRequestList || $currentStockAccess || $stockMvtAccess || $newStockAccess) {  ?>

					<li class="header-menu"><?php echo $this->lang->line('stock_inventory'); ?></li>

					<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'stkctrl') {
													echo 'active';
												} ?>">
						<a href="#">
							<i class="icon-grid"></i>
							<span class="menu-text"><?php echo $this->lang->line('stock_control'); ?></span>
						</a>
						<div class="sidebar-submenu">
							<ul>

								<?php if ($currentStockAccess) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'currstock') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>products/stock"><?php echo $this->lang->line('current_stock'); ?> </a>
									</li>
								<?php } ?>
								<?php if ($stockMvtAccess) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'stkmvt') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>stock/mvts"><?php echo $this->lang->line('stock_mvt'); ?> </a>
									</li>
								<?php } ?>

								<?php

								if ($stockRequestList) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'reqstock') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>products/stockrequestlist"><?php echo $this->lang->line('request_stock_list'); ?> </a>
									</li>

									<?php }
								if (!$this->global_model->isAdmin($this->session->userdata('userid'))) {
									if ($addStockRequest) { ?>

										<li <?php if (isset($activemenu) && $activemenu == 'addstk') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>products/addstockrequest"><?php echo $this->lang->line('add_stock_request'); ?></a>
										</li>

									<?php }
								}
								if ($newStockAccess) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'addstk') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>products/addstock"><?php echo $this->lang->line('add_stock'); ?></a>
									</li>
								<?php }  ?>

							</ul>
						</div>
					</li>
					<?php }


				if (!$this->global_model->isAdmin($this->session->userdata('userid'))) {
					
					if (($customerOrdersAccess && $checkCustomRole) || $this->global_model->hasTaskAccess($this->session->userdata('userid'), 63) || $this->global_model->hasTaskAccess($this->session->userdata('userid'), 81)) {

					?>
						<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'orders') { echo 'active'; } ?>">
							<a href="#">
								<i class="icon-grid"></i>
								<span class="menu-text"><?php echo $this->lang->line('orders'); ?></span>
							</a>
							<div class="sidebar-submenu">
								<ul>
									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 63)) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'custordcreate') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>customers/orders/new"><?php echo $this->lang->line('order_outbound'); ?></a>
										</li>
									<?php } ?>

									<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 81)) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'addstk') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>products/addstockrequest"><?php echo $this->lang->line('order_inbound'); ?></a>
										</li>
									<?php } ?>
									<?php 
									 if (($customerOrdersAccess && $checkCustomRole) || in_array($loggedUserData->user_type, getCustomerTypeIds())) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'custordreq') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>customers/orders/request-list"><?php echo $this->lang->line('orders_list'); ?> </a>
										</li>
									<?php } ?>
								</ul>
							</div>
						</li>

					<?php } }

				if ($inventoryControlAceess || $eoqAccess || $storagePositionAccess || $physicalInventoryAccess) { ?>
					<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'inv') {
													echo 'active';
												} ?>">
						<a href="#">
							<i class="icon-server"></i>
							<span class="menu-text"><?php echo $this->lang->line('inventory_control'); ?></span>
						</a>
						<div class="sidebar-submenu">
							<ul>
								<?php if ($inventoryControlAceess) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'invctrl') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>stock/inventory"><?php echo $this->lang->line('inventory_control'); ?></a>
									</li>
								<?php } ?>
								<?php if ($eoqAccess) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'eoq') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>inventory/economic-order-qty"><?php echo $this->lang->line('eoq'); ?></a>
									</li>
								<?php } ?>
								<?php if ($storagePositionAccess) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'strpos') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>inventory/storage-positions"><?php echo $this->lang->line('storage_positions'); ?></a>
									</li>
								<?php } ?>
								<?php if ($physicalInventoryAccess) { ?>
									<li <?php if (isset($activemenu) && $activemenu == 'phyinv') {
											echo 'class="active-page-link"';
										} ?>>
										<a href="<?php echo base_url(); ?>inventory/physical-inventory"><?php echo $this->lang->line('physical_inventory'); ?></a>
									</li>
								<?php } ?>
							</ul>
						</div>
					</li>
				<?php } ?>

				<?php if ($this->global_model->isAdmin($this->session->userdata('userid')) || $this->global_model->isManager($this->session->userdata('userid'))) {
					if ($newTransferAccess || $transferReceivedAccess || $transferIssuedAccess) { ?>
						<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'trans') {
														echo 'active';
													} ?>">
							<a href="#">
								<i class="icon-corner-up-right"></i>
								<span class="menu-text"><?php echo $this->lang->line('transfers'); ?></span>
							</a>
							<div class="sidebar-submenu">
								<ul>
									<?php if ($newTransferAccess) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'newtrans') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>transfers/new"><?php echo $this->lang->line('new_transfer'); ?></a>
										</li>
									<?php } ?>
									<?php if ($transferReceivedAccess) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'rcv') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>transfers/received"><?php echo $this->lang->line('transfers_received'); ?></a>
										</li>
									<?php } ?>
									<?php if ($transferIssuedAccess) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'sent') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>transfers/issued"><?php echo $this->lang->line('transfers_issued'); ?></a>
										</li>
									<?php } ?>
								</ul>
							</div>
						</li>
				<?php }
				} ?>
  
				<!-- PURCHASING MANAGEMENT -->

				<?php
				$newSupplierAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 44);
				$suppliersDisplayAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 45);
				$newlpoAccess = $this->global_model->hasTaskAccessWithDetails($this->session->userdata('userid'), 51);
				$lpoDisplayAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 52);
				$poDisplayAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 55);
				$receivingsAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 56)
				?>
				<?php if ($newSupplierAccess || $suppliersDisplayAccess || $newlpoAccess || $lpoDisplayAccess || $poDisplayAccess || $receivingsAccess) { ?>
					<li class="header-menu"><?php echo $this->lang->line('purchasing_management'); ?></li>
					<?php if ($newSupplierAccess || $suppliersDisplayAccess) { ?>
						<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'supp') {
														echo 'active';
													} ?>">
							<a href="#">
								<i class="icon-users"></i>
								<span class="menu-text"><?php echo $this->lang->line('suppliers'); ?></span>
							</a>
							<div class="sidebar-submenu">
								<ul>
									<?php if ($newSupplierAccess) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'newsupp') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>suppliers/new"><?php echo $this->lang->line('new_supplier'); ?></a>
										</li>

										<li <?php if (isset($activemenu) && $activemenu == 'supplierproductlist') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>suppliers/productlist">Supplier Product List</a>
										</li>

									<?php } ?>
									<?php if ($suppliersDisplayAccess) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'allsupp') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>suppliers"><?php echo $this->lang->line('suppliers'); ?></a>
										</li>
									<?php } ?>
								</ul>
							</div>
						</li>
					<?php }
					if ($newlpoAccess || $lpoDisplayAccess || $poDisplayAccess || $receivingsAccess) { ?>
						<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'prsh') {
														echo 'active';
													} ?>">
							<a href="#">
								<i class="icon-credit-card"></i>
								<span class="menu-text"><?php echo $this->lang->line('purchasings'); ?></span>
							</a>
							<div class="sidebar-submenu">
								<ul>
									<?php if ($newlpoAccess) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'newlpo') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>purchases/lpo/new"><?php echo $this->lang->line('newlpo'); ?></a>
										</li>
									<?php } ?>
									<?php if ($lpoDisplayAccess) { ?>
										<li <?php if (isset($activemenu) && $activemenu == 'lpo') {
												echo 'class="active-page-link"';
											} ?>>
											<a href="<?php echo base_url(); ?>purchases/lpo"><?php echo $this->lang->line('lpo'); ?></a>
										</li>
									<?php } ?>

								</ul>
							</div>
						</li>
				<?php }
				} ?>

				<!-- DELIVERY MANAGEMENT -->
				<?php if (!in_array($loggedUserData->user_type,getCustomerTypeIds()) && !$checkCustomRole) {
					  $deliveriesAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 61);
				?>
					<?php if ( $customerOrdersAccess || $deliveriesAccess) { ?>
						<li class="header-menu"><?php echo $this->lang->line('delivery_management'); ?></li>
 
							<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'del') {
															echo 'active';
														} ?>">
								<a href="#">
									<i class="icon-truck"></i>
									<span class="menu-text"><?php echo $this->lang->line('deliveries'); ?></span>
								</a>
								<div class="sidebar-submenu">
									<ul>
										<?php if ($customerOrdersAccess) { ?>
											<li <?php if (isset($activemenu) && $activemenu == 'custord') {
													echo 'class="active-page-link"';
												} ?>>
												<a href="<?php echo base_url(); ?>customers/orders"><?php echo $this->lang->line('customer_orders'); ?></a>
											</li>
										<?php } ?>
										<?php if ($deliveriesAccess) { ?>
											<li <?php if (isset($activemenu) && $activemenu == 'custdel') {
													echo 'class="active-page-link"';
												} ?>>
												<a href="<?php echo base_url(); ?>customers/deliveries"><?php echo $this->lang->line('deliveries'); ?></a>
											</li>
										<?php } ?>

									</ul>
								</div>
							 
							</li>
					<?php }
				} else {  } ?>


					<!-- RETURN MANAGEMENT -->
					<?php
					$addTransferReturnAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 40);
					$TransferReturnListAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 42);
					$addDeliveryReturnAccessAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 41);
					$deliveryReturnListAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 43);
					?>

					<?php
					// Show Return Management section to admins OR users with return permissions
					$showReturnManagement = $this->global_model->isAdmin($this->session->userdata('userid')) ||
					                        ($addTransferReturnAccess || $TransferReturnListAccess ||
					                         $addDeliveryReturnAccessAccess || $deliveryReturnListAccess);

					if ($showReturnManagement) {
					?>
							<li class="header-menu"><?php echo $this->lang->line('return_management'); ?></li>
							<?php if ($addTransferReturnAccess || $TransferReturnListAccess) {

							?>
								<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'trret') {
																echo 'active';
															} ?>">
									<a href="#">
										<i class="icon-corner-up-left"></i>
										<span class="menu-text"><?php echo $this->lang->line('transfer_returns'); ?></span>
									</a>
									<div class="sidebar-submenu">
										<ul>
											<?php if ($addTransferReturnAccess) { ?>
												<li <?php if (isset($activemenu) && $activemenu == 'newtrret') {
														echo 'class="active-page-link"';
													} ?>>
													<a href="<?php echo base_url(); ?>transfers/returns/new"><?php echo $this->lang->line('new_transfer_return'); ?></a>
												</li>
											<?php } ?>
											<?php if ($TransferReturnListAccess) { ?>
												<li <?php if (isset($activemenu) && $activemenu == 'alltrret') {
														echo 'class="active-page-link"';
													} ?>>
													<a href="<?php echo base_url(); ?>transfers/returns"><?php echo $this->lang->line('transfer_returns'); ?></a>
												</li>
											<?php } ?>
											<li <?php if (isset($activemenu) && $activemenu == 'trretreq') {
													echo 'class="active-page-link"';
												} ?>>
												<a href="<?php echo base_url(); ?>transfers/returns/requests"><?php echo $this->lang->line('transfer_returns_request'); ?></a>
											</li>
										</ul>
									</div>
								</li>
						<?php }
						} ?>

						<?php if ($addDeliveryReturnAccessAccess || $deliveryReturnListAccess) { ?>
							<li class="sidebar-dropdown <?php if (isset($activedrop) && $activedrop == 'delret') {
															echo 'active';
														} ?>">
								<a href="#">
									<i class="icon-corner-up-left"></i>
									<span class="menu-text"><?php echo $this->lang->line('delivery_returns'); ?></span>
								</a>
								<div class="sidebar-submenu">
									<ul>
										<?php if ($addDeliveryReturnAccessAccess) { ?>
											<li <?php if (isset($activemenu) && $activemenu == 'newdelret') {
													echo 'class="active-page-link"';
												} ?>>
												<a href="<?php echo base_url(); ?>deliveries/returns/new"><?php echo $this->lang->line('new_delivery_return'); ?></a>
											</li>
										<?php }
										if ($deliveryReturnListAccess) { ?>
											<li <?php if (isset($activemenu) && $activemenu == 'alldelret') {
													echo 'class="active-page-link"';
												} ?>>
												<a href="<?php echo base_url(); ?>deliveries/returns"><?php echo $this->lang->line('delivery_returns'); ?></a>
											</li>
										<?php }
										if ($deliveryReturnListAccess) { ?>
											<li <?php if (isset($activemenu) && $activemenu == 'delretreq') {
													echo 'class="active-page-link"';
												} ?>>
												<a href="<?php echo base_url(); ?>deliveries/returns/requests"><?php echo $this->lang->line('delivery_returns_request'); ?></a>
											</li>
										<?php } ?>
									</ul>
								</div>
							</li>
						<?php } ?>

					<!-- BARCODING -->

					<?php
					$productBarcodingAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 70);
					$packageBarcodingAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 71);
					$productQrCodeAccess = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 72);
					?>

					<?php if ($productBarcodingAccess || $packageBarcodingAccess || $productQrCodeAccess) { ?>
						<li class="header-menu"><?php echo $this->lang->line('barcoding'); ?></li>
						<?php if ($productBarcodingAccess) { ?>
							<li <?php if (isset($activemenu) && $activemenu == 'prodbar') {
									echo 'class="active-page-link"';
								} ?>>
								<a href="<?php echo base_url(); ?>products/barcoding">
									<i class="fa fa-barcode"></i>
									<span class="menu-text"><?php echo $this->lang->line('product_barcoding'); ?></span>
								</a>
							</li>
						<?php } ?>
						<?php if ($packageBarcodingAccess) { ?>
							<li <?php if (isset($activemenu) && $activemenu == 'packbar') {
									echo 'class="active-page-link"';
								} ?>>
								<a href="<?php echo base_url(); ?>packages/barcoding">
									<i class="fa fa-barcode"></i>
									<span class="menu-text"><?php echo $this->lang->line('package_barcoding'); ?></span>
								</a>
							</li>
						<?php } ?>
						<?php if ($productQrCodeAccess) { ?>
							<li class="header-menu"><?php echo $this->lang->line('qrcodes'); ?></li>
							<li <?php if (isset($activemenu) && $activemenu == 'prodqr') {
									echo 'class="active-page-link"';
								} ?>>
								<a href="<?php echo base_url(); ?>products/qrcodes">
									<i class="fa fa-qrcode"></i>
									<span class="menu-text"><?php echo $this->lang->line('product_qrcodes'); ?></span>
								</a>
							</li>
						<?php } ?>
					<?php } ?>

			</ul>
			<br><br>
		</div>
		<!-- sidebar menu end -->

	</div>
	<!-- Sidebar content end -->
</nav>
<!-- Sidebar wrapper end -->