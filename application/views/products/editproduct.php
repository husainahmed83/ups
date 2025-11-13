<style>
    .select2-selection__rendered {
        white-space: break-spaces !important;
        height: 43px;
    }
</style>

<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('edit_product'); ?></li>
    </ol>
</div>
<div class="">
    <div class="main-container">
        <div class="card">
            <div class="row card-body">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <ul class="top-icons pull-right text-info">
                        <li>
                            <a href="<?php echo base_url() . 'products' ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('products'); ?>">
                                <span class="range-text"> <i class="fa fa-barcode"></i> <?php echo $this->lang->line('products'); ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <?php
                    if ($this->session->flashdata('errors')) {
                        echo $this->session->flashdata('errors');
                    }
                    $data = '';
                    if ($this->session->flashdata('data')) {
                        $data = $this->session->flashdata('data');
                    }
                    ?>
                    <form id="myFormeditproduct" method="post" enctype="multipart/form-data" action="<?php echo base_url('product/update/' . $product->product_id); ?>">
                        <?php
                        $CI = &get_instance();
                        if ($CI->uri->segment(4) === 'stock') {
                        ?>
                            <input type="hidden" name="condition_based_redirect" value="stock">
                        <?php
                        } else {
                        ?>
                            <input type="hidden" name="condition_based_redirect" value="product">
                        <?php
                        }

                        ?>

                        <div class="row card">
                            <div class="card-header bg-dark opacity-3">
                                <h6 class="card-title text-white"><?php echo $this->lang->line('general_information'); ?></h6>
                            </div>
                            <div class="card-body border border-gray">
                                <div class="row">


                                <div class="col-xl-4 col-lg-2 col-md-2 col-sm-12 col-12">
                                        <div class="form-group">
                                            <div id="productPictureView" class="img-zoom">

                                                <?php
                                                
                                                $image = '<img src="' . base_url() . 'assets/application/avatar.png" class="img-fluid content-img" alt="' . $product->product_name . '"  id="editProductImage">';
                                                    if ($product->product_picture && $_SERVER['SERVER_NAME'] != 'localhost') {

                                                        $image_url = generateSignedUrl('uploads/products/' . $product->product_picture);
                                                        $image = '<img src="' . $image_url . '" class="img-fluid content-img" alt="' . $product->product_name . '"  id="editProductImage">';
                                                    }
                                                    echo $image;
 
                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-4 col-lg-3 col-md-4 col-sm-12 col-12">
                                        <div class="form-group mb-0">
                                            <label for="productFile"><?php echo $this->lang->line('product_picture'); ?></label>
                                            <input style="height: auto;" type="file" class="form-control form-control-sm editProductPicture" name="productFileEdit" id="productFile">
                                            <input type="hidden" name="old_image" value="<?php echo $product->product_picture; ?>">
                                        </div>
                                        <span class="productFile_error" id="productFile_error"></span>
                                    </div>

                                    <div class="col-xl-4 col-lg-3 col-md-4 col-sm-12 col-12">
                                    </div>
 
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="productBarcode"><?php echo $this->lang->line('sku_part_number'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="sku_part_number" id="sku_part_number" value="<?php echo $product->sku_part_number; ?>" placeholder="<?php echo $this->lang->line('sku_part_number'); ?>">
                                        </div>
                                    </div>

                                    <?php
                                    $login_member = $this->session->userdata('userid');
                                    $loginusers = $this->db->where('id', $login_member)->get('users')->row_array();

                                    if ( in_array($loginusers['user_type'], getCustomerTypeIds())) { ?>
                                        <input type="text" name="prclient" id="prclient" value="<?php echo $loginusers['id']; ?>" hidden>

                                    <?php } else { ?>

                                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                            <div class="form-group mb-0">
                                                <label><?php echo $this->lang->line('customers'); ?></label>
                                                <select class="form-control" name="prclient" id="prclient" required>
                                                    <option value=""><?php echo $this->lang->line('select_customer'); ?></option>
                                                    <?php foreach ($users as $user): ?>
                                                        <option value="<?php echo $user['id']; ?>" <?php echo ($user['id'] == $product->client_id) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($user['fullName'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <span class="client_name_error" id="client_name_error"> </span>
                                        </div>
                                    <?php } ?>

                                    <!-- Barcode field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="productBarcode"><?php echo $this->lang->line('barcode'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="productBarcode" id="productBarcode" value="<?php echo $product->product_barcode; ?>" placeholder="<?php echo $this->lang->line('barcode'); ?>" >
                                        </div>
                                    </div> -->
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        <div class="form-group">
                                            <label for="productName"><?php echo $this->lang->line('name'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="productName" id="productName" value="<?php echo $product->product_name; ?>" placeholder="<?php echo $this->lang->line('name'); ?>" >
                                        </div>
                                    </div>
                                    <!-- Department field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label><?php echo $this->lang->line('department'); ?></label>
                                            <div class="d-flex">
                                                <select class="form-control select2" name="department_id" id="department_id">
                                                    <option value=""><?php echo $this->lang->line('select_department'); ?> </option>
                                                    <?php foreach ($departments as $department) {
                                                        if ($product) {
                                                            if ($product->department_id == $department->department_id) {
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
                                        </div>
                                    </div> -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="Description"><?php echo $this->lang->line('description'); ?></label>
                                            <textarea type="text" class="form-control form-control-sm" value="<?php echo   $product->description; ?>" name="description" id="description" placeholder="<?php echo $this->lang->line('description'); ?>"><?php echo   $product->description; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label><?php echo $this->lang->line('category'); ?></label>
                                            <div class="d-flex">
                                                <select class="form-control select2" name="productCategory" id="productCategory">
                                                    <option value=""><?php echo $this->lang->line('select_category'); ?></option>
                                                    <?php foreach ($categories as $category) {
                                                        if ($product) {
                                                            if ($product->category_id == $category->category_id) {
                                                                echo '<option value="' . $category->category_id . '" selected>' . $category->category_name . '</option>';
                                                            } else {
                                                                echo '<option value="' . $category->category_id . '">' . $category->category_name . '</option>';
                                                            }
                                                        } else {
                                                    ?>
                                                            <option value="<?php echo $category->category_id; ?>"><?php echo $category->category_name; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                                <?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) { ?>
                                                  <button type="button" id="addNewCategory" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewCategoryModal"> <?php echo $this->lang->line('new'); ?> </button> <?php } ?>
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

                                                    <?php
                                                    $product_sub_categories = $this->db->where('category_id', $product->category_id)->get('product_sub_categories')->result_array();
                                                    foreach ($product_sub_categories as $sub_category) {
                                                        if ($product) {
                                                            if ($product->sub_category_id == $sub_category['sub_category_id']) {
                                                                echo '<option value="' . $sub_category['sub_category_id'] . '" selected>' . $sub_category['sub_category_name'] . '</option>';
                                                            } else {
                                                                echo '<option value="' . $sub_category['sub_category_id'] . '">' . $sub_category['sub_category_name'] . '</option>';
                                                            }
                                                        } else {
                                                    ?>
                                                            <option value="<?php echo $sub_category['sub_category_id']; ?>"><?php echo $sub_category['sub_category_name']; ?></option>
                                                    <?php }
                                                    } ?>


                                                </select>
                                                <?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 87)) { ?>
                                                 <button type="button" id="addNewsubCategoryEdit" class="btn btn-primary btn-xs  ml-2" data-toggle="modal" data-target="#addNewsubCategoryModal"> <?php echo $this->lang->line('new'); ?> </button>
                                                 <?php } ?>
                                            </div>
                                        </div>
                                        <span class="productSubCategory_error" id="productSubCategory_error"> </span>
                                    </div>

                                    <!-- UNSPSC CODE field -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="unspsc_code"><?php echo $this->lang->line('unspsc_code'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="unspsc_code" id="unspsc_code" value="<?php echo $product->unspsc_code ?>" placeholder="<?php echo $this->lang->line('unspsc_code'); ?>">
                                        </div>
                                    </div>

                                    <!-- ASSET CLASSIFICATION field -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="asset_classification"><?php echo $this->lang->line('asset_classification'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="asset_classification" id="asset_classification" value="<?php echo $product->asset_classification ?>" placeholder="<?php echo $this->lang->line('asset_classification'); ?>">
                                        </div>
                                    </div>
                                    <!-- Project Name field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="projectName"><?php echo $this->lang->line('project_name'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="project_name" id="project_name" placeholder="<?php echo $this->lang->line('project_name'); ?>" value="<?php echo $product->project_name ?>">
                                        </div>
                                    </div> -->
                                    <!-- Pallet field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="pallet"><?php echo $this->lang->line('pallet'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="pallet" id="pallet" value="<?php echo $product->pallet ?>">
                                        </div>
                                    </div> -->
                                    <!-- Asset Location field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="asset_location"><?php echo $this->lang->line('asset_location'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="asset_location" id="asset_location" value="<?php echo $product->asset_location ?>" placeholder="<?php echo $this->lang->line('asset_location'); ?>">
                                        </div>
                                        <span class="assset_location_error" id="assset_location_error"> </span>
                                    </div> -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                                        <div class="form-group mb-0">
                                            <label for="asset_own_by"><?php echo $this->lang->line('asset_own_by'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="asset_own_by" id="asset_own_by" value="<?php echo $product->asset_own_by ?>" placeholder="<?php echo $this->lang->line('asset_own_by'); ?>">
                                        </div>
                                    </div>




                                    <!-- AWB No field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                                        <div class="form-group mb-0">
                                            <label for="awb_no"><?php echo $this->lang->line('awb_no'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="awb_no" id="awb_no" value="<?php echo $product->awb_no ?>" placeholder="<?php echo $this->lang->line('awb_no'); ?>">
                                        </div>
                                    </div> -->
                                    
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label><?php echo $this->lang->line('unit'); ?> (UOM)</label>
                                            <div class="d-flex" style="gap:8px; align-items:center;">
												<select class="form-control select2" name="productUnit" id="productUnit">
													<option value=""><?php echo $this->lang->line('select_unit'); ?> </option>
													<?php foreach ($units as $unit) {
														if ($product) {
															if ($product->product_unit == $unit->id) {
																echo '<option value="' . $unit->id . '" selected>' . $unit->designation . ' <small>(' . $unit->code . ')</small></option>';
															} else {
																echo '<option value="' . $unit->id . '">' . $unit->designation . ' <small>(' . $unit->code . ')</small></option>';
															}
														} else { ?>
													<option value="<?php echo $unit->id; ?>"><?php echo $unit->designation . ' <small>(' . $unit->code . ')</small>'; ?></option>
													<?php } } ?>
												</select>
												<input type="text" class="form-control" name="product_unit_text" id="product_unit_text" placeholder="Enter UOM text (e.g., PCS, M, KG)" value="<?php echo htmlspecialchars($product->product_unit_text ?? ''); ?>">
												<button type="button" id="addNewUnit" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#addNewUnitModal"> <?php echo $this->lang->line('new'); ?> </button>
											</div>
										</div>
                                    </div>
                                    <!-- Condition field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="condition"><?php echo $this->lang->line('condition'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="condition" id="condition" value="<?php echo $product->item_condition  ?>" placeholder="<?php echo $this->lang->line('condition'); ?>">
                                        </div>
                                    </div> -->





                                    <!-- Shipper field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="shipper"><?php echo $this->lang->line('shipper'); ?></label>
                                            <input type="text" class="form-control form-control-sm" name="shipper" id="shipper" value="<?php echo $product->shipper ?>" placeholder="<?php echo $this->lang->line('shipper'); ?>">
                                        </div>
                                    </div> -->
                                    <!-- Inbound WH UPS Date field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
                                        <div class="form-group mb-0">
                                            <label for="inbound_wh_ups_date"><?php echo $this->lang->line('inbound_date'); ?></label>
                                            <input type="date" class="form-control form-control-sm" name="inbound_wh_ups_date" id="inbound_wh_ups_date" value="<?php echo $product->inbound_wh_ups_date ?>" placeholder="<?php echo $this->lang->line('inbound_wh_ups_date'); ?>">
                                        </div>
                                    </div> -->




                                    <div class="col-xl-4 col-lg-4 col-md-2 col-sm-6 col-12">
                                        <label><?php echo $this->lang->line('ups_cost_estimation_sar'); ?></label>
                                        <div class="input-group input-group-sm mr-sm-2">
                                            <input type="number" min="0" step="0.01" name="ups_cost_estimation_sar" id="ups_cost_estimation_sar" value="<?php echo $product->ups_cost_estimation_sar ?>" class="form-control" placeholder="<?php echo $this->lang->line('ups_cost_estimation_sar'); ?>">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">$</div>
                                            </div>
                                        </div>
                                    </div>

                                    
 
                                </div>
                            </div>
                        </div>
                        <div class="row card">
                            <div class="card-header bg-dark opacity-3">
                                <h6 class="card-title text-white">Storage Information</h6>
                            </div>
                            <div class="card-body border border-gray">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-3 col-md-3 col-sm-6 col-12">
                                        <label>Package Length</label>
                                        <div class="input-group input-group-sm mr-sm-2">
                                            <input type="number" min="0" step="0.01" name="productLength" id="productLength" value="<?php echo $dimensions->length_pr ?? '0' ?>" class="form-control form-control-sm" placeholder="Package Length">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">m</div>
                                            </div>
                                        </div>
                                        <span class="productLength_error" id="productLength_error" style="color: red; font-size: 12px;"></span>
                                    </div>

                                    <div class="col-xl-4 col-lg-3 col-md-3 col-sm-6 col-12">
                                        <label>Package Width</label>
                                        <div class="input-group input-group-sm mr-sm-2">
                                            <input type="number" min="0" step="0.01" name="productWidth" id="productWidth" value="<?php echo $dimensions->width_pr ?? '0' ?>" class="form-control form-control-sm" placeholder="Package Width">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">m</div>
                                            </div>
                                        </div>
                                        <span class="productWidth_error" id="productWidth_error" style="color: red; font-size: 12px;"></span>
                                    </div>

                                    <div class="col-xl-4 col-lg-3 col-md-3 col-sm-6 col-12">
                                        <label>SQM (M)</label>
                                        <div class="input-group input-group-sm mr-sm-2">
                                            <input type="number" min="0" step="0.01" name="sqm" id="sqm" value="<?php echo $product->sqm ?? '0' ?>" class="form-control form-control-sm" placeholder="SQM (M)" readonly="">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">m</div>
                                            </div>
                                        </div>
                                        <span class="sqm_error" id="sqm_error" style="color: red; font-size: 12px;"></span>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <?php
                        $custom_inputs = json_decode($product->custom_inputs, true);
                        ?>
                        <div class="row card">
                            <!-- <div class="card-header bg-dark opacity-3">
                                <h6 class="card-title text-white mb-0">Custom Fields</h6>
                            </div> -->
                            <div class="card-body border border-gray">
                                <div id="inputContainer">
                                    <?php if (!empty($custom_inputs)) : ?>
                                        <?php foreach ($custom_inputs as $label => $value) : ?>
                                            <div class="form-group row justify-content-center">
                                                <div class="col-xl-4">
                                                    <input type="text" name="label[]" value="<?= htmlspecialchars($label) ?>" placeholder="Label name" class="form-control form-control-sm" />
                                                </div>
                                                <div class="col-xl-4">
                                                    <input type="text" name="input[]" value="<?= htmlspecialchars($value) ?>" placeholder="Input value" class="form-control form-control-sm" />
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else : ?>

                                        <div class="form-group row justify-content-center ">
                                            <div class="col-xl-4">
                                                <input type="text" name="label[]" placeholder="Label name 1" class="form-control form-control-sm" />
                                            </div>
                                            <div class="col-xl-4">
                                                <input type="text" name="input[]" placeholder="Input value 1" class="form-control form-control-sm" />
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
                        <?php endif; ?>
                        <div class="row justify-content-center col-12">
                            <div class="col-12 text-center">
                                <button type="submit" name="updateProduct" id="updateProduct" class="btn btn-primary col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12 m-2"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('update_product'); ?></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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

<div class="modal fade" id="addnewdepartment" tabindex="-1" role="dialog" aria-labelledby="addnewdepartment" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle"><?php echo $this->lang->line('add_department'); ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form>
                <div class="modal-body">
                    <div class="row ">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="form-group form-group-sm">
                                <label> <?php echo $this->lang->line('department_name'); ?></label>
                                <input type="text" name="department_name" id="department_name" Placeholder="<?php echo $this->lang->line('department_name'); ?>" class="form-control form-control-sm" value="">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary  btn-sm" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
                    <button type="button" id="newdepartment_add" class="btn btn-info btn-sm"><?php echo $this->lang->line('save_department'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    var ALERT_CODE_NOT_FILLED = "<?php echo $this->lang->line('code_not_filled');?>"; 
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

    document.getElementById('myFormeditproduct').addEventListener('submit', function(event) {
        let qtyField = document.getElementById('qty');
        let qtyValue = parseFloat(qtyField.value.trim());

        let skupartnumber = document.getElementById('sku_part_number').value.trim();
        let description = document.getElementById('description').value.trim();

        if (isNaN(qtyValue) || qtyValue < 0) {
            Swal.fire({
                title: "Alert",
                text: "Quantity cannot be negative!",
                icon: "warning",
                confirmButtonText: "OK",
                allowEscapeKey: false,
                allowEnterKey: false,
                allowOutsideClick: false,
            });
            event.preventDefault();
            return;
        }

        if (skupartnumber === "" && description === "") {
            Swal.fire({
                title: "Alert",
                text: "Please select at least one field between SKU Part Number and Description.",
                icon: "warning",
                confirmButtonText: "OK",
                allowEscapeKey: false,
                allowEnterKey: false,
                allowOutsideClick: false,
            });
            event.preventDefault();
        }
    });

    // Handle category change to update subcategories
    $('#productCategory').on('change', function() {
        var categoryId = $(this).val();
        if (categoryId) {
            $.ajax({
                url: '<?php echo base_url("product/subCategoryFetch"); ?>',
                type: 'POST',
                data: { category_id: categoryId },
                success: function(response) {
                    var subCategorySelect = $('#productSubCategory');
                    subCategorySelect.empty();
                    subCategorySelect.append('<option value=""><?php echo $this->lang->line("select_sub_category"); ?></option>');

                    if (response.status === 'success' && response.data) {
                        $.each(response.data, function(index, subCategory) {
                            subCategorySelect.append('<option value="' + subCategory.sub_category_id + '">' + subCategory.sub_category_name + '</option>');
                        });
                    }

                    // Trigger select2 update if using select2
                    subCategorySelect.trigger('change.select2');
                },
                error: function() {
                    console.log('Error loading subcategories');
                }
            });
        } else {
            // Clear subcategories if no category selected
            $('#productSubCategory').empty().append('<option value=""><?php echo $this->lang->line("select_sub_category"); ?></option>');
        }
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    let count = $('#inputContainer .form-group').length + 1;

    $('#addButton').on('click', function() {
        if (count <= 5) {
            let newField = `
      <div class="form-group row justify-content-center  added-field mb-2">
        <div class="col-xl-4">
          <input type="text" name="label[]" placeholder="Label name ${count}" class="form-control form-control-sm" />
        </div>
        <div class="col-xl-4">
          <input type="text" name="input[]" placeholder="Input value ${count}" class="form-control form-control-sm" />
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
                allowEscapeKey: false,
                allowEnterKey: false,
                allowOutsideClick: false,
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