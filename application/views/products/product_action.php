<?php
$productWarehouse = $this->global_model->getItem('products', 'product_id', $product->product_id, 'warehouse_id');

if ($productWarehouse == $this->session->userdata('warehouseid')) { ?>
    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 21)) { ?>
        <a href="<?php echo base_url(); ?>products/dimensions" class="btn btn-sm btn-info mr-1" title="<?php echo $this->lang->line('product_dimensions'); ?>"><i class="fa fa-cube"></i></a>
    <?php } ?>
 
    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 17)) { ?>
        <a href="<?php echo base_url('products/edit/' . $product->product_id); ?>" class="btn btn-sm btn-primary mr-1" title="<?php echo $this->lang->line('edit_product'); ?>">
            <i class="fa fa-edit"></i>
        </a>
    <?php } ?>

    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 17)) { ?>
        <a href="<?php echo base_url(); ?>products/details/<?php echo $product->product_id; ?>" class="btn btn-sm btn-primary mr-1" title="<?php echo $this->lang->line('product_details'); ?>"><i class="fa fa-500px"></i></a>
    <?php } ?>

    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 85)) { ?>

        <a class="btn btn-sm btn-danger mr-1" href="<?php echo base_url('product/delete_product?productid=' . $product->product_id); ?>" onclick="return confirm('Are you sure you want to delete the product?')"> <i class="fa fa-trash" style="margin-top: -3px;"></i> </a>

    <?php } ?>

    <input type="hidden" name="action_productId" class="action_productId" id="action_productId<?php echo $ct; ?>" class="praction" value="<?php echo $product->product_id; ?>" />

    <!-- IF PRODUCT STATUS =1 => DISPLAY BUTTON TO ACTIVATE -->
    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 22)) { ?>
        <?php if ($product->status == 1) { ?>
            <button type="button" name="deactivateProduct" id="deactivateProduct" class="btn btn-sm btn-success pr_action" title="<?php echo $this->lang->line('deactivate_product'); ?>"><i class="fa fa-toggle-on"></i></button>
        <?php } else { ?>
            <button type="button" name="deactivateProduct" id="deactivateProduct" class="btn btn-sm btn-danger pr_action" title="<?php echo $this->lang->line('activate_product'); ?>"><i class="fa fa-toggle-off"></i></button>
        <?php } ?>
    <?php } ?>

<?php } else { ?>

    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 21)) { ?>
        <a href="<?php echo base_url(); ?>products/proddimensions" class="btn btn-sm btn-info mr-1" title="<?php echo $this->lang->line('product_dimensions'); ?>"><i class="fa fa-cube"></i></a>
    <?php } ?>

    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 17)) { ?>
        <a href="" class="btn btn-sm btn-primary mr-1 disabled" title="<?php echo $this->lang->line('edit_product'); ?>"><i class="fa fa-edit"></i></a>
    <?php } ?>

    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 17)) { ?>
        <a href="" class="btn btn-sm btn-primary mr-1 disabled" title="<?php echo $this->lang->line('product_details'); ?>"><i class="fa fa-500px"></i></a>
    <?php } ?>

    <input type="hidden" name="action_productId" id="action_productId<?php echo $ct; ?>" class="praction" value="<?php echo $product->product_id; ?>" />
    <!-- IF PRODUCT STATUS =1 => DISPLAY BUTTON TO ACTIVATE -->
    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 17)) { ?>
        <?php if ($product->status == 1) { ?>
            <button type="button" disabled name="deactivateProduct" id="deactivateProduct" class="btn btn-sm btn-success pr_action " title="<?php echo $this->lang->line('deactivate_product'); ?>"><i class="fa fa-toggle-on"></i></button>
        <?php } else { ?>
            <button type="button" disabled name="deactivateProduct" id="deactivateProduct" class="btn btn-sm btn-danger pr_action disabled" title="<?php echo $this->lang->line('activate_product'); ?>"><i class="fa fa-toggle-off"></i></button>
<?php }
    }
} ?>