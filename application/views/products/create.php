<style>
	.select2-selection__rendered {
		white-space: break-spaces !important;
		height: 43px;
	}
</style>
 
<div class="page-header">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
		<li class="breadcrumb-item active"><?php echo $this->lang->line('products'); ?></li>
	</ol>
</div>
<div class="main-container">
	<div class="row m-2">
		<div class="card">
			<div class="row card-body">
				<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
					<ul class="top-icons pull-right text-info">
						<li>
							<a href="<?php echo base_url(); ?>products" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('products'); ?>">
								<span class="range-text"> <i class="fa fa-barcode"></i> <?php echo $this->lang->line('products'); ?></span>
							</a>
						</li>
						<li>
							<a href="<?php echo base_url(); ?>products/departments" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('department'); ?>">
								<span class="range-text"> <i class="fa fa-minus-square"></i> <?php echo $this->lang->line('department'); ?></span>
							</a>
						</li>
						<li>
							<a href="<?php echo base_url(); ?>categories" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('categories'); ?>">
								<span class="range-text"> <i class="fa fa-th-list"></i> <?php echo $this->lang->line('categories'); ?></span>
							</a>
						</li>
					</ul>
				</div>
				<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
					<?php
					$data = '';
					if ($this->session->flashdata('data')) {
						$data = $this->session->flashdata('data');
					}
					if ($this->session->flashdata('errors')) {
						echo '<div class="alert alert-error"><i class="fa fa-exclamation-triangle"></i> ' . $this->session->flashdata('errors') . '</div>';
					}

					?>
					<form method="post" enctype="multipart/form-data" id="productaddform" action="<?php echo base_url('product/store'); ?>">
						<input type="hidden" name="insertedId" id="insertedId">
						<div class="row card">
							<div class="card-header bg-dark opacity-3">
								<h6 class="card-title text-white"><?php echo $this->lang->line('general_information'); ?></h6>
							</div>
							<div class="card-body border border-gray">

								<div class="row align-items-center">

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group mb-0">
											<label for="productFile"><?php echo $this->lang->line('product_picture'); ?></label>
											<input style="height: auto;" type="file" class="form-control  addProductPicture" name="productFile" id="productFile">
											<div class="mt-2 text-center" id="productPictureDiv"><?php echo '<img src="' . base_url() . 'assets/application/avatar.png" class="content-img" id="addProductImage" />'; ?></div>
										</div>
										<span class="productFile_error" id="productFile_error"> </span>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="productBarcode"><?php echo $this->lang->line('sku_part_number'); ?></label>
											<input type="text" class="form-control " name="sku_part_number" id="sku_part_number" value="<?php if ($data) { echo $data['sku_part_number']; } ?>" placeholder="<?php echo $this->lang->line('sku_part_number'); ?>">
										</div>
										<span class="sku_part_number_error" id="sku_part_number_error"> </span>
									</div>
 
									<!-- Quantity field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="productBarcode">Quantity</label>
											<input type="number" class="form-control " min="0" name="qty" id="qty" value="<?php if ($data) { echo $data['qty']; } ?>" placeholder="<?php echo $this->lang->line('qty'); ?>" required>
										</div>
										<span class="qty_error" id="qty_error"> </span>
									</div> -->

									<?php
									$loginusers = $this->db->where('id', $this->session->userdata('userid'))->get('users')->row_array();

									if ( in_array($loginusers['user_type'],getCustomerAndCustomTypeIds()) ) { ?>
										
										<input type="text" name="prclient" id="prclient" value="<?php echo $loginusers['id']; ?>" hidden>

									<?php
									} else {
									?>
										<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
											<div class="form-group mb-0">
												<label><?php echo $this->lang->line('customers'); ?></label>
												<select class="form-control select2" name="prclient" id="prclient">
													<option value=""><?php echo $this->lang->line('customers'); ?></option>
													<?php foreach ($users as $user): ?>
														<option value="<?php echo $user['id']; ?>"><?php echo decodeHtmlEntity(trim($user['fullName'])); ?></option>
													<?php endforeach; ?>
												</select>

											</div>
											<span class="client_name_error" id="client_name_error"> </span>
										</div>
									<?php } ?>

<!--									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">-->
<!--										<div class="form-group mb-0">-->
<!--											<label for="productBarcode">--><?php //echo $this->lang->line('item_serial_number') ?? 'Item Serial Number'; ?><!--</label>-->
<!--											<input type="text" class="form-control" name="productBarcode" id="productBarcode" value="--><?php //if ($data) { echo $data['productBarcode']; } ?><!--" placeholder="--><?php //echo $this->lang->line('item_serial_number') ?? 'Item Serial Number'; ?><!--">-->
<!--										</div>-->
<!--										<span class="productBarcode_error" id="productBarcode_error"> </span>-->
<!--									</div>-->

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group mb-0">
											<label for="productName"><?php echo $this->lang->line('product').' '.$this->lang->line('name'); ?></label>
											<input type="text" class="form-control " name="productName" id="productName" value="<?php if ($data) { echo $data['productName']; } ?>" placeholder="<?php echo $this->lang->line('name'); ?>">
										</div>
									</div>
									<!-- Department field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="">
											<div class="form-group mb-0">
												<label><?php echo $this->lang->line('department'); ?></label>
												<div class="d-flex">
													<select class="form-control select2" name="department_id" id="department_id">
														<option value=""><?php echo $this->lang->line('select_department'); ?> </option>
														<?php foreach ($departments as $department) {
															if ($data) {
																if ($data['department_id'] == $department->department_id) {
																	echo '<option value="' . $department->department_id . '" selected>' . $department->department_name . '</option>';
																} else {
																	echo '<option value="' . $department->department_id . '">' . $department->department_name . '</option>';
																}
															} else {
														?>
																	<option value="<?php echo $department->department_id; ?>"><?php echo $department->department_name; ?></option>
														<?php }
														} ?>
													</select>


													<button type="button" id="addNewUnit" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addnewdepartment"> <?php echo $this->lang->line('new'); ?> </button>
												</div>
												<span class="department_id_error" id="department_id_error"> </span>

											</div>
										</div>
									</div> -->
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="Description"><?php echo $this->lang->line('description'); ?></label>
											<textarea type="text" class="form-control " name="description" id="description" placeholder="<?php echo $this->lang->line('description'); ?>"><?php if ($data) {
																																																				echo $data['description'];
																																																			} ?> </textarea>
										</div>
										<span class="description_error" id="description_error"> </span>
									</div>
								</div>

								<div class="row">
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label><?php echo $this->lang->line('category'); ?></label>
											<div class="d-flex">
												<select class="form-control select2" name="productCategory" id="productCategory">
													<option value=""><?php echo $this->lang->line('select_category'); ?></option>
													<?php foreach ($categories as $category) {
														$selected = ($data && $data['productCategory'] == $category->category_id) ? 'selected' : '';
														echo '<option value="' . $category->category_id . '" ' . $selected . '>' . $category->category_name . '</option>';
													} ?>
												</select>
												<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
													<button type="button" id="addNewCategory" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewCategoryModal"> <?php echo $this->lang->line('new'); ?> </button>
												<?php } ?>
											</div>
										</div>
										<span class="productCategory_error" id="productCategory_error"> </span>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12 subcategories_div">
										<div class="form-group mb-0">
											<label><?php echo $this->lang->line('sub_category'); ?></label>
											<div class="d-flex">
												<select class="form-control select2" name="productSubCategory" id="productSubCategory">
													<option value=""><?php echo $this->lang->line('select_sub_category'); ?></option>
												</select>
												<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 87)) { ?>
													<button type="button" id="addNewsubCategory" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewsubCategoryModal"> <?php echo $this->lang->line('new'); ?> </button>
												<?php } ?>
											</div>
										</div>
										<span class="productSubCategory_error" id="productSubCategory_error"> </span>
									</div>

									<!-- Project Name field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="projectName"><?php echo $this->lang->line('project_name'); ?></label>
											<input type="text" class="form-control " name="project_name" id="project_name" placeholder="<?php echo $this->lang->line('project_name'); ?>" value="<?php if ($data) {
																																																					echo $data['project_name'];
																																																				} ?>">
										</div>
									</div> -->

								</div>

								<div class="row">

									<!-- Pallet field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="pallet"><?php echo $this->lang->line('pallet'); ?></label>
											<input type="text" class="form-control " name="pallet" id="pallet" value="<?php if ($data) {
																																			echo $data['pallet'];
																																		} ?>" placeholder="<?php echo $this->lang->line('pallet'); ?>">
										</div>
									</div> -->

									<!-- Asset Location field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="asset_location"><?php echo $this->lang->line('asset_location'); ?></label>
											<input type="text" class="form-control " name="asset_location" id="asset_location" value="<?php if ($data) {
																																							echo $data['asset_location'];
																																						} ?>" placeholder="<?php echo $this->lang->line('asset_location'); ?>">
										</div>
										<span class="assset_location_error" id="assset_location_error"> </span>
									</div> -->
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group mb-0">
											<label for="asset_own_by"><?php echo $this->lang->line('asset_own_by'); ?></label>
											<input type="text" class="form-control " name="asset_own_by" id="asset_own_by" value="<?php if ($data) {
																																						echo $data['asset_own_by'];
																																					} ?>" placeholder="<?php echo $this->lang->line('asset_own_by'); ?>">
										</div>
									</div>

									<!-- UNSPSC CODE field -->
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="unspsc_code"><?php echo $this->lang->line('unspsc_code'); ?></label>
											<input type="text" class="form-control " name="unspsc_code" id="unspsc_code" value="<?php if ($data) { echo $data['unspsc_code']; } ?>" placeholder="<?php echo $this->lang->line('unspsc_code'); ?>">
										</div>
									</div>

									<!-- ASSET CLASSIFICATION field -->
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="asset_classification"><?php echo $this->lang->line('asset_classification'); ?></label>
											<input type="text" class="form-control " name="asset_classification" id="asset_classification" value="<?php if ($data) { echo $data['asset_classification']; } ?>" placeholder="<?php echo $this->lang->line('asset_classification'); ?>">
										</div>
									</div>
								</div>

								<div class="row">


									<!-- Shipper field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="shipper"><?php echo $this->lang->line('shipper'); ?></label>
											<input type="text" class="form-control " name="shipper" id="shipper" value="<?php if ($data) { echo $data['shipper']; } ?>" placeholder="<?php echo  $this->lang->line('shipper'); ?>">
										</div>
									</div> -->
									<!-- Inbound WH UPS Date field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group mb-0">
											<label for="inbound_wh_ups_date"><?php echo $this->lang->line('inbound_date'); ?></label>
											<input type="date" class="form-control " name="inbound_wh_ups_date" id="inbound_wh_ups_date" value="<?php if ($data) { echo $data['inbound_wh_ups_date']; } ?>" placeholder="<?php echo $this->lang->line('inbound_wh_ups_date'); ?>">
										</div>
									</div> -->
								</div>

								<div class="row">

									<!-- AWB No field commented out - now handled at stock level -->
									<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group mb-0">
											<label for="awb_no"><?php echo $this->lang->line('awb_no'); ?></label>
											<input type="text" class="form-control " name="awb_no" id="awb_no" value="<?php if ($data) { echo $data['awb_no']; } ?>" placeholder="<?php echo $this->lang->line('awb_no'); ?>">
										</div>
									</div> -->
								</div>

								<div class="row">
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label><?php echo $this->lang->line('unit'); ?> (UOM)</label>
											<div class="d-flex" style="gap:8px; align-items:center;">
												<select class="form-control select2" name="productUnit" id="productUnit" REQUIRED>
													<option value=""><?php echo $this->lang->line('select_unit'); ?> </option>
													<?php foreach ($units as $unit) {
														if ($data) {
															if ($data['productUnit'] == $unit->id) {
																echo '<option value="' . $unit->id . '" selected>' . $unit->designation . ' <small>(' . $unit->code . ')</small></option>';
															} else {
																echo '<option value="' . $unit->id . '">' . $unit->designation . ' <small>(' . $unit->code . ')</small></option>';
															}
														} else { ?>
													<option value="<?php echo $unit->id; ?>"><?php echo $unit->designation . ' <small>(' . $unit->code . ')</small>'; ?></option>
												<?php } } ?>
											</select>
											<input type="text" class="form-control" name="product_unit_text" id="product_unit_text" placeholder="Enter UOM text (e.g., PCS, M, KG)" value="<?php if ($data && isset($data['product_unit_text'])) { echo htmlspecialchars($data['product_unit_text']); } ?>">
											<button type="button" id="addNewUnit" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#addNewUnitModal"> <?php echo $this->lang->line('new'); ?> </button>
										</div>
									</div>
								</div>

								<!-- Condition field commented out - now handled at stock level -->
								<!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
									<div class="form-group mb-0">
										<label for="condition"><?php echo $this->lang->line('condition'); ?></label>
										<input type="text" class="form-control " name="condition" id="condition" value="<?php if ($data) { echo $data['condition']; } ?>" placeholder="<?php echo $this->lang->line('condition'); ?>">
									</div>
								</div> -->
							</div>

							<!-- prices & image -->
							<div class="row">

								<div class="col-xl-4 col-lg-4 col-md-2 col-sm-6 col-12">
									<label><?php echo $this->lang->line('ups_cost_estimation_sar'); ?></label>
									<div class="input-group input-group-sm mr-sm-2">
										<input type="number" min="0" step="0.01" name="ups_cost_estimation_sar" id="ups_cost_estimation_sar" value="<?php if ($data) { echo $data['ups_cost_estimation_sar']; } ?>" class="form-control" placeholder="<?php echo $this->lang->line('ups_cost_estimation_sar'); ?>">
										<div class="input-group-prepend">
											<div class="input-group-text">$</div>
										</div>
									</div>
								</div>



										
							</div>
						</div>

						<!-- STORAGE INFORMATION -- DIMENSIONS -->
						<div class="row card">
							<div class="card-header bg-dark opacity-3">
								<h6 class="card-title text-white"><?php echo $this->lang->line('storage_information'); ?></h6>
							</div>
							<div class="card-body border border-gray">
								<div class="row">
									<div class="col-xl-4 col-lg-3 col-md-3 col-sm-6 col-12">
										<label><?php echo $this->lang->line('package_length'); ?></label>
										<div class="input-group input-group-sm mr-sm-2">
											<input type="number" min="0" step="0.01" name="productLength" id="productLength" value="<?php if (isset($data['productLength'])) { echo $data['productLength']; } ?>" class="form-control " placeholder="<?php echo $this->lang->line('package_length'); ?>">
											<div class="input-group-prepend">
												<div class="input-group-text"><?php echo $this->lang->line('m'); ?></div>
											</div>
										</div>
										<span class="productLength_error" id="productLength_error"> </span>
									</div>

									<div class="col-xl-4 col-lg-3 col-md-3 col-sm-6 col-12">
										<label><?php echo $this->lang->line('package_width'); ?></label>
										<div class="input-group input-group-sm mr-sm-2">
											<input type="number" min="0" step="0.01" name="productWidth" id="productWidth" value="<?php if (isset($data['productWidth'])) { echo $data['productWidth']; } ?>" class="form-control " placeholder="<?php echo $this->lang->line('package_width'); ?>">
											<div class="input-group-prepend">
												<div class="input-group-text"><?php echo $this->lang->line('m'); ?></div>
											</div>
										</div>
										<span class="productWidth_error" id="productWidth_error"> </span>
									</div>

									<div class="col-xl-4 col-lg-3 col-md-3 col-sm-6 col-12">
										<label><?php echo $this->lang->line('sqm'); ?></label>
										<div class="input-group input-group-sm mr-sm-2">
											<input type="number" min="0" step="0.01" name="sqm" id="sqm" value="<?php if (isset($data['sqm'])) { echo $data['sqm']; } ?>" class="form-control " placeholder="<?php echo $this->lang->line('sqm'); ?>" readonly>
											<div class="input-group-prepend">
												<div class="input-group-text"><?php echo $this->lang->line('m'); ?></div>
											</div>
										</div>
										<span class="sqm_error" id="sqm_error"> </span>
									</div>

								</div>
							</div>
						</div>
						<div class="row card">
							<div class="card-header bg-dark opacity-3">
								<h6 class="card-title text-white mb-0">Custom Fields</h6>
							</div>
							<div class="card-body border border-gray">
								<div id="inputContainer">
									<div class="form-group row justify-content-center">
										<div class="col-xl-4">
											<input type="text" name="label[]" placeholder="Label name" class="form-control " />
										</div>
										<div class="col-xl-4">
											<input type="text" name="input[]" placeholder="Input value" class="form-control " />
										</div>
									</div>
								</div>

								<div class="row justify-content-center col-12 mb-3">
									<button type="button" id="addButton" class="btn btn-primary mr-3">
										<i class="fa fa-plus"></i>
									</button>

									<button type="button" id="lessButton" class="btn btn-danger">
										<i class="fa fa-minus"></i>
									</button>

								</div>
							</div>
							<div class="row justify-content-center col-12">
								<button type="submit" name="saveProduct" id="saveProduct" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12"><i class="fa fa-save"></i><?php echo $this->lang->line('save_product'); ?></button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!--##### MODALS -->
	<!-- ADD NEW UNIT -->
	<div class="modal fade" id="addNewUnitModal" tabindex="-1" role="dialog" aria-labelledby="addNewUnitModal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalCenterTitle"><?php echo $this->lang->line('add_new_unit'); ?></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<form>
					<div class="modal-body">
						<div class="row ">
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<div class="form-group form-group-sm">
									<label> <?php echo $this->lang->line('unit_code'); ?></label>
									<input type="text" name="newProduct_unitCode" id="newProduct_unitCode" Placeholder="<?php echo $this->lang->line('unit_code'); ?>" class="form-control " value="">
								</div>
							</div>
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<div class="form-group form-group-sm">
									<label> <?php echo $this->lang->line('unit_name'); ?></label>
									<input type="text" name="newProduct_unitName" id="newProduct_unitName" Placeholder="<?php echo $this->lang->line('unit_name'); ?>" class="form-control " value="" Required>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary  btn-sm" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
						<button type="button" id="newProduct_saveUnit" class="btn btn-info btn-sm"><?php echo $this->lang->line('save_unit'); ?></button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			function calculateSQM() {
				let length = parseFloat(document.getElementById("productLength").value) || 0;
				let width = parseFloat(document.getElementById("productWidth").value) || 0;
				let sqm = length * width;
				document.getElementById("sqm").value = sqm.toFixed(2); // Decimal ke liye
			}
			document.getElementById("productLength").addEventListener("input", calculateSQM);
			document.getElementById("productWidth").addEventListener("input", calculateSQM);
		});
	</script>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script>
		var ALERT_CODE_NOT_FILLED = "<?php echo $this->lang->line('code_not_filled'); ?>";
		let count = 2;

		$('#addButton').on('click', function() {
			if (count <= 5) {
				let newField = `
      <div class="form-group row align-items-center justify-content-center  added-field mb-2">
        <div class="col-xl-4">
          <input type="text" name="label[]" placeholder="Label value" class="form-control " />
        </div>
        <div class="col-xl-4">
          <input type="text" name="input[]" placeholder="Input value" class="form-control " />
        </div>
      </div>
    `;
				$('#inputContainer').append(newField);
				count++;
			} else {
				Swal.fire({
					title: "Alert",
					text: "Only 5 fields can be added.",
					icon: "warning",
					confirmButtonText: "OK",
				});
			}
		});

		$('#lessButton').on('click', function() {
			if (count > 2) {
				$('#inputContainer .added-field').last().remove();
				count--;
			} else {
				Swal.fire({
					title: "Alert",
					text: "At least one field should be there.",
					icon: "info",
					confirmButtonText: "OK",
				});
			}
		});
	</script>
