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
							<a href="<?php echo base_url(); ?>suppliers/productlist" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('supplier_product_list'); ?>">
								<span class="range-text"> <i class="fa fa-th-list"></i> <?php echo $this->lang->line('supplier_product_list'); ?></span>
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
					<form method="post" enctype="multipart/form-data" id="productaddformsupplier" action="<?php echo base_url('supplier/storenew'); ?>">
						<input type="hidden" name="insertedId" id="insertedId">
						<div class="row card">
							<div class="card-header bg-dark opacity-3">
								<h6 class="card-title text-white"><?php echo $this->lang->line('general_information'); ?></h6>
							</div>
							<div class="card-body border border-gray">

								<div class="row">

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="productBarcode"><?php echo $this->lang->line('sku_part_number'); ?></label>
											<input type="text" class="form-control form-control-sm" name="sku_part_number" id="sku_part_number" value="<?php if ($data) {
																																							echo $data['sku_part_number'];
																																						} ?>" placeholder="<?php echo $this->lang->line('sku_part_number'); ?>">
										</div>
										<span class="sku_part_number_error" id="sku_part_number_error"> </span>
									</div>


									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="productBarcode">Description</label>
											<input type="text" class="form-control form-control-sm" name="description" id="description" placeholder="Description">
										</div>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="productBarcode"><?php echo $this->lang->line('qty'); ?></label>
											<input type="number" class="form-control form-control-sm" min="0" name="qty" id="qty" value="<?php if ($data) { echo $data['qty']; } ?>" placeholder="<?php echo $this->lang->line('qty'); ?>">
										</div>
										<span class="qty_error" id="qty_error"> </span>
									</div>
 
									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="productBarcode">Asset location</label>
											<input type="text" class="form-control form-control-sm" name="storagelocation" id="storagelocation" value="" placeholder="Asset location">
										</div>
										<span class="storagelocation_error" id="storagelocation_error"> </span>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label><?php echo $this->lang->line('suppliers'); ?></label>
											<select class="form-control select2" name="supplierid" id="supplierid">
												<option value=""><?php echo $this->lang->line('suppliers'); ?></option>
												<?php foreach ($suppliers as $supply):

												?>
													<option value="<?php echo $supply->supplier_id; ?>"><?php echo htmlspecialchars($supply->supplier_code, ENT_QUOTES, 'UTF-8'); ?></option>
												<?php endforeach; ?>
											</select>

										</div>
										<span class="supplier_id_error" id="supplier_id_error"> </span>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label for="productBarcode"><?php echo $this->lang->line('item_serial_number') ?? 'Item Serial Number'; ?></label>
											<input type="text" class="form-control form-control-sm" name="productBarcode" id="productBarcode" value="<?php if ($data) {echo $data['productBarcode']; } ?>" placeholder="<?php echo $this->lang->line('item_serial_number') ?? 'Item Serial Number'; ?>">
										</div>
										<span class="productBarcode_error" id="productBarcode_error"> </span>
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
												<button type="button" id="addNewCategory" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewCategoryModal"> <?php echo $this->lang->line('new'); ?> </button>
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
												<button type="button" id="addNewsubCategory" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewsubCategoryModal"> <?php echo $this->lang->line('new'); ?> </button>
											</div>
										</div>
										<span class="productSubCategory_error" id="productSubCategory_error"> </span>
									</div>

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
										<div class="form-group mb-0">
											<label><?php echo $this->lang->line('unit'); ?> (UOM)</label>
											<div class="d-flex">
												<select class="form-control select2" name="productUnit" id="productUnit" REQUIRED>
													<option value=""><?php echo $this->lang->line('select_unit'); ?> </option>
													<?php foreach ($units as $unit) {
														if ($data) {
															if ($data['productUnit'] == $unit->id) {
																echo '<option value="' . $unit->id . '" selected>' . $unit->designation . ' <small>(' . $unit->code . ')</small></option>';
															} else {
																echo '<option value="' . $unit->id . '">' . $unit->designation . ' <small>(' . $unit->code . ')</small></option>';
															}
														} else {
													?>
															<option value="<?php echo $unit->id; ?>"><?php echo $unit->designation . ' <small>(' . $unit->code . ')</small>'; ?></option>
													<?php }
													} ?>
												</select>
												<button type="button" id="addNewUnit" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewUnitModal"> <?php echo $this->lang->line('new'); ?> </button>
											</div>
											<span class="product_unit_error" id="product_unit_error"> </span>
										</div>
									</div>
								</div>
								<!-- prices & image -->
								<div class="row mt-3">

									<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
										<div class="form-group mb-0">
											<label for="productName"><?php echo $this->lang->line('name'); ?></label>
											<input type="text" class="form-control form-control-sm" name="productName" id="productName" value="<?php if ($data) { echo $data['productName']; } ?>" placeholder="<?php echo $this->lang->line('name'); ?>">
										</div>
										<span class="productname_errror" id="productname_errror"> </span>
									</div>

									<div class="col-xl-4 col-lg-3 col-md-4 col-sm-12 col-12">
										<div class="form-group mb-0">
											<label for="productFile"><?php echo $this->lang->line('product_picture'); ?></label>
											<input style="height: auto;" type="file" class="form-control form-control-sm addProductPicture" name="productFile" id="productFile">
										</div>
										<span class="productFile_error" id="productFile_error"> </span>
									</div>
									<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12">
										<div class="form-group mb-0">
											<div id="productPictureDiv"><?php echo '<img src="' . base_url() . 'assets/application/avatar.png" class="content-img" id="addProductImage" />'; ?></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row justify-content-center col-12">
							<button type="submit" name="saveProductsupplier" id="saveProductsupplier" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12"><i class="fa fa-save"></i><?php echo $this->lang->line('save_product'); ?></button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!--##### MODALS -->
	<!-- ADD NEW CATEGORY -->
	<div class="modal fade" id="addNewCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addNewCategoryModal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalCenterTitle"><?php echo $this->lang->line('add_new_category'); ?></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="row ">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<div class="form-group form-group-sm">
								<label> <?php echo $this->lang->line('category_name'); ?></label>
								<input type="text" name="newProduct_categoryName" id="newProduct_categoryName" Placeholder="<?php echo $this->lang->line('category_name'); ?>" class="form-control form-control-sm" value="" Required>
							</div>
						</div>
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
							<div class="form-group">
								<label><?php echo $this->lang->line('category_description'); ?></label>
								<input type="text" name="newProduct_categoryDescription" id="newProduct_categoryDescription" Placeholder="<?php echo $this->lang->line('category_description'); ?>" class="form-control form-control-sm" value="">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary  btn-sm" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
					<button type="button" id="newProduct_saveCategory" class="btn btn-info btn-sm"><?php echo $this->lang->line('save_category'); ?></button>
				</div>
			</div>
		</div>
	</div>
	<!-- ADD NEW sub CATEGORY -->
	<div class="modal fade" id="addNewsubCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addNewsubCategoryModal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalCenterTitle"><?php echo $this->lang->line('add_new_subcategory'); ?></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<form id="addSubCategoryForm">
					<div class="modal-body">
						<input type="hidden" id="category_id_append_data">
						<div class="row">
							<div class="col-12">
								<div class="form-group">
									<label>Category Name</label>
									<select class="form-control select2" name="productCategory" id="modalProductCategory" required>
										<option value="">Select Category</option>
										<?php foreach ($categories as $category) { ?>
											<option value="<?= $category->category_id; ?>"><?= $category->category_name; ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-12">
								<div class="form-group">
									<label>Sub Category Name</label>
									<input type="text" name="new_sub_category" id="new_sub_category" class="form-control" placeholder="Enter subcategory name">
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
						<button type="submit" id="newProduct_savesubCategory" class="btn btn-info btn-sm">Save Category</button>
					</div>
				</form>
			</div>
		</div>
	</div>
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
									<input type="text" name="newProduct_unitCode" id="newProduct_unitCode" Placeholder="<?php echo $this->lang->line('unit_code'); ?>" class="form-control form-control-sm" value="">
								</div>
							</div>
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<div class="form-group form-group-sm">
									<label> <?php echo $this->lang->line('unit_name'); ?></label>
									<input type="text" name="newProduct_unitName" id="newProduct_unitName" Placeholder="<?php echo $this->lang->line('unit_name'); ?>" class="form-control form-control-sm" value="" Required>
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
		var ALERT_CODE_NOT_FILLED = "<?php echo $this->lang->line('code_not_filled'); ?>";
	</script>