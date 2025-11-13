<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('view_details'); ?></li>
	</ol>
	<?php $loggedUserData = $this->global_model->RetreiveRow('users', ['id' => $this->session->userdata('userid')]); ?>
</div>
<div class="main-container">
	<div class="card">
		<div class="row card-body">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

				<form method="post" action="<?php echo base_url('product/updateStockRequest'); ?>">
					<div class="col-xl-9 col-lg-9 col-md-9 col-sm-9 col-9" id="addStockBloc">
						<div class="card m-2">
							<div class="card-header bg-dark opacity-3">
								<?php

								$heading = 'view_details';
								if ($loggedUserData->user_type == 1) {
									if ($details->inventory_tmp_id != '') {
										$heading = 'view_details';
									} else {
										$heading = 'update_status';
									}
								} else {
									$heading = 'view_details';
								}

								$assetLoc = $this->global_model->getItem('products', 'product_id', $details->product_id, 'asset_location');
								?>

								<h6 class="card-title text-white"><?php echo $this->lang->line($heading); ?></h6>
							</div>

							<div class="card-body border border-gray">
								<div class="row">

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group">
											<label><?php echo $this->lang->line('date'); ?></label>
											<?php $date = $details->date;
											if (!empty($date)) {
												$date = date('Y-m-d', strtotime($details->date));
											} else {
												$date = date('Y-m-d');
											}
											?>
											<input type="date" name="date" class="form-control min-today" value="<?php echo $date; ?>" REQUIRED>
										</div>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group">
											<label><?php echo $this->lang->line('warehouse'); ?></label>
											<input type="text" value="<?php echo $destinations->warehouseName; ?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('warehouse'); ?>" READONLY>
										</div>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group">
											<label><?php echo $this->lang->line('product'); ?></label>
											<div class="d-flex">
										<?php 
											$sku_safe = $this->global_model->getItem('products', 'product_id', $details->product_id, 'sku_part_number');
										?>
										<input type="text" value="<?php echo ($products->product_name ?? 'NA') . ' (' . ($sku_safe ?: 'NA') . ')'; ?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('product'); ?>" READONLY>
											</div>
										</div>
									</div>

								</div>

								<div class="row">

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<label><?php echo $this->lang->line('sku_part_number'); ?></label>
										<input type="text" value="<?php echo $sku_safe ?: 'NA'; ?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('sku_part_number'); ?>" READONLY>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<label><?php echo $this->lang->line('reference'); ?></label><a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="<?php echo $this->lang->line('reference'); ?>" data-content="<?php echo $this->lang->line('addstock_reference_help'); ?>"> <i class="fa fa-question-circle text-warning"></i></a>
										<div class="form-group">
											<input type="text" value="<?php if ($details) {
																			echo $details->reference;
																		} ?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('reference'); ?>" REQUIRED disabled>
										</div>
									</div>

									<div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-12">
										<label><?php echo $this->lang->line('current_stock'); ?></label>
										<div class="input-group mb-2 mr-sm-2">
											<input type="text" min="0" step="0.01" value="<?php echo $current_stock; ?>" class="form-control" placeholder="<?php echo $this->lang->line('stock'); ?>" READONLY>
											<div class="input-group-prepend">
												<div class="input-group-text"><?php echo $this->lang->line('units'); ?></div>
											</div>
										</div>
									</div>

									<div class="col-xl-2 col-lg-2 col-md-2 col-sm-6 col-12">
										<label><?php echo $this->lang->line('quantity'); ?></label>
										<div class="input-group mb-2 mr-sm-2">
										<input type="number" min="0" step="0.01" value="<?php echo $total_quantity ?? $details->quantity; ?>" class="form-control" placeholder="<?php echo $this->lang->line('quantity'); ?>" REQUIRED disabled>
											<div class="input-group-prepend">
												<div class="input-group-text"> <?php echo $this->lang->line('units'); ?> </div>
											</div>
										</div>
									</div>

								</div>

								<div class="row">
									<?php if ($loggedUserData->user_type < 10) {  ?>

										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
											<div class="form-group">
												<label><?php echo $this->lang->line('assign_to'); ?></label>
												<select class="form-control" name="assign_to" id="assign_to" required>
													<option value=""><?php echo $this->lang->line('select_user'); ?> </option>
													<?php foreach ($users as $user) { ?>
														<option value="<?php echo $user->id; ?>" <?php if (($details->assign_id == $user->id) || ($details->requested_by == $user->id)) {
																										echo 'selected';
																									} ?>> <?php echo ucfirst($user->fullName); ?> (<?php echo $user->username; ?>)</option>
													<?php } ?>
												</select>
											</div>
										</div>

										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
											<label><?php echo $this->lang->line('storage_location'); ?></label>
											<div class="form-group">
												<input type="text" name="storage_location" value="<?php if ($details) {
																										echo $details->storage_location ?? $assetLoc;
																									} ?>" class="form-control form-control-sm" placeholder="<?php echo $this->lang->line('storage_location'); ?>">
											</div>
										</div>

									<?php }

									if (
										$details->status == 'requested' ||
										$details->status == 'user-requested' ||
										$details->status == 'cancelled'
									) { ?>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
											<label><?php echo $this->lang->line('remarks'); ?></label>
											<div class="form-group">
												<textarea type="text" name="reason" class="form-control"><?php if ($details) {
																										echo $details->reason;
																									} ?></textarea>
											</div>
										</div>
									<?php } ?>

								</div>

								<div class="row col-12">

									<?php if ($_SERVER['SERVER_NAME'] != 'localhost') {

										if (!empty($images)) {
											foreach ($images as $img) {
												echo '<div class="img-zoom"> <img src="' . generateSignedUrl('uploads/products/' . $img->image) . '" class="img-fluid content-img" alt="image"> </div>&nbsp;';
											}
										}
									}
									?>

								</div>
							</div>
						</div>

						<div class="row justify-content-center col-12 m-3">
							<input type="hidden" name="request_id" value="<?php echo $details->request_id; ?>" />
						<input type="hidden" name="grouped_request_ids" value="<?php echo $grouped_request_ids ?? $details->request_id; ?>" />

							<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 82)) {

								// if ($loggedUserData->user_type < 10) {
									if (in_array($loggedUserData->user_type, getNonCustomerNonCustomRoleIds())) {

									if ($details->status == 'requested') { ?>

										<button type="submit" name="status_request[]" id="saveProductStock-1" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="accept"> <i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('accept_request'); ?>

										<button type="submit" name="status_request[]" id="rejectOrder" class="btn btn-danger col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="rejected"> <i class="fa fa-times mb-1"></i> <?php echo $this->lang->line('reject_request'); ?> </button>

										<?php } }
								
								if ($details->status != 'user-cancelled' && $details->status != 'cancelled' && $details->status != 'assigned' && $details->status != 'stocked' && $details->status != 'requested' && in_array( $loggedUserData->user_type, getCustomerAndCustomTypeIds()) ) { ?>

										<button type="submit" name="status_request[]" id="saveProductStock-1" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="requested"> <i class="fa fa-save mb-1"></i> <?php echo $this->lang->line('accept_request'); ?>

										<button type="submit" name="status_request[]" id="rejectOrder" class="btn btn-danger col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 mr-2" value="rejected"> <i class="fa fa-times mb-1"></i> <?php echo $this->lang->line('reject_request'); ?> </button>

									<?php } } ?>
									<a class="btn btn-info col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12" href="<?php echo base_url('products/stockrequestlist'); ?>"> <i class="fa fa-arrow-left mb-1"> </i> <?php echo $this->lang->line('go_back'); ?> </a>

						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
