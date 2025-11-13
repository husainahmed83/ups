<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('products'); ?></li>
    </ol>

</div>
<div class="">
    <div class="main-container">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-body">
                    <ul class="top-icons pull-right text-info small">


                        <?php
                        if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 23)) {
                        ?>
                            <li>
                                <a href="<?php echo base_url(); ?>categories" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('categories'); ?>">
                                    <span class="range-text"> <i class="fa fa-th-list"></i> <?php echo $this->lang->line('categories'); ?></span>
                                </a>
                            </li>


                            <li>
                                <a href="<?php echo base_url(); ?>suppliers/product/create" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('new_product'); ?>">
                                    <span class="range-text"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new_product'); ?></span>
                                </a>
                            </li>

                        <?php } ?>


                    </ul>
                    <div class="table-responsive txtTable">
                        <?php echo $this->session->flashdata('addsuccess'); ?>
                        <?php echo $this->session->flashdata('updatesuccess'); ?>
                        <?php echo $this->session->flashdata('prodnotexist'); ?>
                        <?php echo $this->session->flashdata('productblocked'); ?>
                        <table id="fixedHeader" class="table custom-table supplierproducttable">
                            <thead>
                                <tr>
                                    <th><?php echo $this->lang->line('picture'); ?></th>
                                    <th><?php echo $this->lang->line('name'); ?></th>
                                    <th><?php echo $this->lang->line('category'); ?></th>
                                    <th><?php echo $this->lang->line('sub_categories'); ?></th>
                                    <th><?php echo $this->lang->line('supplier_code'); ?></th>
                                    <th><?php echo $this->lang->line('suppliers_fullname'); ?></th>
                                    <th><?php echo $this->lang->line('action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ct = 0;
                                if ($products) {
                                    foreach ($products as $product) {
                                        $suppliers = $this->db->where('supplier_id', $product->supplier_id)->get('suppliers')->row_array();
                                        $ct++;
                                ?>
                                        <tr>
                                            <td>
                                                <?php
                                                if ($product->product_picture) {
                                                    if ($_SERVER['SERVER_NAME'] != 'localhost') {
                                                        echo '<div class="row-img img-zoom"><img src="' . generateSignedUrl('uploads/pictures/products/' . $product->product_picture) . '" class="img-fluid" alt="' . $product->product_name . '"></div>';
                                                    } else {
                                                        echo '<div class="row-img"><img src="' . base_url() . 'uploads/pictures/products/' . $product->product_picture . '" class="img-fluid" alt="' . $product->product_name . '"></div>';
                                                    }
                                                } else {
                                                    echo '<div class="row-img"><img src="' . base_url() . 'assets/application/avatar.png" class="img-fluid" alt="' . $product->product_name . '"></div>';
                                                }
                                                ?>
                                            </td>

                                            <td> <span class="mt-0 mb-1"><b><?php echo $product->product_name; ?></b></span>
                                                <p class="m-0 font-size-14"><i><?php echo $product->barcode; ?></i></p>
                                            </td>

                                            <td> <?php echo $this->global_model->getItem('product_categories', 'category_id', $product->category_id, 'category_name'); ?>
                                            </td>

                                            <td> <?php echo $this->global_model->getItem('product_sub_categories', 'sub_category_id', $product->sub_category_id, 'sub_category_name'); ?> </td>

                                            <td><?php echo $suppliers['supplier_code']; ?></td>

                                            <td><?php echo $suppliers['full_name']; ?></td>

                                            <td class="btn-group">
                                                <!-- Delete Button -->
                                                <button type="button" class="btn btn-sm btn-danger mr-1" data-toggle="modal" data-target="#deletesupplierporduct" data-id="<?php echo $product->id; ?>"> <i class="fa fa-trash" style="margin-top: -3px;"></i> </button>
                                                
                                                <!-- Edit Link -->
                                                <a href="<?php echo base_url(); ?>supplier/productedit/<?php echo $product->id; ?>" class="btn btn-sm btn-primary mr-1" title="<?php echo $this->lang->line('edit_product'); ?>">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <!-- Hidden Input for Supplier/Product ID -->
                                                <input type="hidden" class="supplier_hidden_id" value="<?php echo $product->id; ?>">
                                                <!-- Activate/Deactivate Button -->
                                                <?php if ($product->status == 1) { ?>
                                                    <button type="button" name="deactivateProduct" class="btn btn-sm btn-success pr_supplier_action" title="<?php echo $this->lang->line('deactivate_product'); ?>">
                                                        <i class="fa fa-toggle-on"></i>
                                                    </button>
                                                <?php } else { ?>
                                                    <button type="button" name="deactivateProduct" class="btn btn-sm btn-danger pr_supplier_action" title="<?php echo $this->lang->line('activate_product'); ?>">
                                                        <i class="fa fa-toggle-off"></i>
                                                    </button>
                                                <?php } ?>
                                            </td>

                                        </tr>
                                <?php
                                    } // foreach end
                                } // if products
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="deletesupplierporduct" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Delete Supplier</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete the supplier?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeletesupplierpr">Delete</button>
            </div>
        </div>
    </div>
</div>