<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
        <li class="breadcrumb-item active">Product Details</li>
    </ol>
</div>
<div class="">
    <div class="main-container">
        <div class="card">
            <div class="row card-body">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <ul class="top-icons pull-right text-info">
                        <li> <a href="<?php echo base_url(). 'products' ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('products'); ?>"> <span class="range-text"> <i class="fa fa-barcode"></i> <?php echo $this->lang->line('products'); ?></span> </a> </li>
                        <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 17)) { ?>
                            <li> <a href="<?php echo base_url(); ?>products/edit/<?php echo $product->product_id; ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit Products"> <span class="range-text"> <i class="fa fa-barcode"></i> Edit Products</span> </a> </li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <?php $data = '';
                    if ($this->session->flashdata('errors')) {
                        echo $this->session->flashdata('errors');
                    }
                    if ($this->session->flashdata('data')) {
                        $data = $this->session->flashdata('data');
                    }
                    ?>
                    <form method="post" enctype="multipart/form-data" action="<?php echo base_url('product/update/' . $product->product_id); ?>">
                        <div class="row card">
                            <div class="card-header bg-dark opacity-3">
                                <h6 class="card-title text-white"> <?php echo $this->lang->line('general_information'); ?> </h6>
                            </div>
                            <div class="card-body border border-gray">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="productFile"><?php echo $this->lang->line('product_picture'); ?></label>
                                            <div class="img-zoom">
                                                <?php 
                                                    $image = '<img src="' . base_url() . 'assets/application/avatar.png" class="img-fluid content-img" alt="' . $product->product_name . '">';
                                                    if ($product->product_picture && $_SERVER['SERVER_NAME'] != 'localhost') {

                                                        $image_url = generateSignedUrl('uploads/products/' . $product->product_picture);
                                                        $image = '<img src="' . $image_url . '" class="img-fluid content-img" alt="' . $product->product_name . '">';
                                                    }
                                                    echo $image;
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="productBarcode"><?php echo $this->lang->line('sku_part_number'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->sku_part_number) ? $product->sku_part_number : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('customers'); ?></label>
                                            <?php $users = $this->db->where('id', $product->client_id)->get('users')->row_array();  ?>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($users['fullName']) ? $users['fullName'] : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <!-- Item Barcode field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="productBarcode"><?php echo $this->lang->line('item_barcode'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->product_barcode) ? $product->product_barcode : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="productName"><?php echo $this->lang->line('name'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->product_name) ? $product->product_name : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <!-- Department field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('department'); ?></label>
                                            <?php $department = $this->db->where('department_id', $product->department_id)->get('department')->row_array(); ?>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($department['department_name']) ? $department['department_name'] : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="Description"><?php echo $this->lang->line('description'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->description) ? $product->description : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('category'); ?></label>
                                            <?php $product_categories = $this->db->where('category_id', $product->category_id)->get('product_categories')->row_array(); ?>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product_categories['category_name']) ? $product_categories['category_name'] : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('sub_category'); ?></label>
                                            <?php $product_sub_categories = $this->db->where('sub_category_id', $product->sub_category_id)->get('product_sub_categories')->row_array(); ?>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product_sub_categories['sub_category_name']) ? $product_sub_categories['sub_category_name'] : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <!-- Project Name field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="projectName"><?php echo $this->lang->line('project_name'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->project_name) ? $product->project_name : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <!-- Pallet field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="pallet"><?php echo $this->lang->line('pallet'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->pallet) ? $product->pallet : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <!-- Asset Location field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="asset_location"><?php echo $this->lang->line('asset_location'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->asset_location) ? $product->asset_location : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="asset_own_by"><?php echo $this->lang->line('asset_own_by'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->asset_own_by) ? $product->asset_own_by : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <!-- Shipper field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="shipper"><?php echo $this->lang->line('shipper'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->shipper) ? $product->shipper : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <!-- Inbound WH UPS Date field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="inbound_wh_ups_date"><?php echo $this->lang->line('inbound_date'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->inbound_wh_ups_date) ? $product->inbound_wh_ups_date : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <!-- AWB No field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="awb_no"><?php echo $this->lang->line('awb_no'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->awb_no) ? $product->awb_no : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('unit'); ?> (UOM)</label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->product_unit_text) ? $product->product_unit_text : (!empty($product->product_unit) ? $product->product_unit : 'NA'); ?>" readonly>
                                        </div>
                                    </div>
                                    <!-- Condition field commented out - now handled at stock level -->
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="condition"><?php echo $this->lang->line('condition'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->item_condition) ? $product->item_condition : 'NA'; ?>" readonly>
                                        </div>
                                    </div> -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('ups_cost_estimation_sar'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->ups_cost_estimation_sar) ? $product->ups_cost_estimation_sar : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('package_length'); ?></label>
                                            <?php $dimensions = $this->db->where('product_id', $product->product_id)->get('dimensions')->row_array(); ?>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($dimensions['length_pr']) ? $dimensions['length_pr'] : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('package_width'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($dimensions['width_pr']) ? $dimensions['width_pr'] : 'NA'; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('sqm'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->sqm) ? $product->sqm : 'NA'; ?>" readonly>
                                        </div>
                                    </div>

                                    <!-- UNSPSC CODE field -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('unspsc_code'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->unspsc_code) ? $product->unspsc_code : 'NA'; ?>" readonly>
                                        </div>
                                    </div>

                                    <!-- ASSET CLASSIFICATION field -->
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('asset_classification'); ?></label>
                                            <input type="text" class="form-control form-control-sm" value="<?php echo !empty($product->asset_classification) ? $product->asset_classification : 'NA'; ?>" readonly>
                                        </div>
                                    </div>

                                    <?php $custom_inputs = json_decode($product->custom_inputs, true); ?>
                                    <?php if (!empty($custom_inputs)) {
                                        foreach ($custom_inputs as $label => $value) {
                                            $safeValue = htmlspecialchars($value);
                                            // Check if value is a valid URL
                                            $isUrl = filter_var($value, FILTER_VALIDATE_URL); ?>
                                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                                <div class="form-group">
                                                    <label> <?= htmlspecialchars($label) ?> </label>
                                                    <?php if ($isUrl): ?>
                                                        <p>
                                                            <a href="<?= $safeValue ?>" target="_blank" rel="noopener noreferrer">
                                                                <?= $safeValue ?>
                                                            </a>
                                                        </p>
                                                    <?php else: ?>
                                                    <input type="text" class="form-control form-control-sm"
                                                        value="<?= !empty($safeValue) ? $safeValue : 'NA'; ?>" readonly>
                                                    <?php  endif; 
                                                    ?>
                                                </div>
                                            </div>
                                    <?php }
                                    } ?>
                                </div>
                                <!-- images -->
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
                                <!-- images -->
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--##### MODALS -->