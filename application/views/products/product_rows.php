<table class="table custom-table txtTable">
    <thead>
        <tr> 
            <th><?php echo $this->lang->line('product_picture'); ?></th>
            <th>Product Name</th>
            <th><?php echo $this->lang->line('sku_part_number'); ?></th>
            <th><?php echo $this->lang->line('description'); ?></th>
            <th><?php echo $this->lang->line('category'); ?></th>
            <th><?php echo $this->lang->line('sub_categories'); ?></th>
            <!-- Project Name column hidden on stock page -->
            <!-- <th><?php echo $this->lang->line('project_name'); ?></th> -->

            <?php $user_id = $this->session->userdata('userid');
            $user = $this->db->where('id', $user_id)->get('users')->row_array();
            if ($user['user_type'] < '10') { ?>
                <th><?php echo $this->lang->line('customer'); ?></th>
            <?php } else if ($user['user_type'] >= 10) { ?>
                <th><?php echo $this->lang->line('warehouse'); ?></th>
            <?php } ?>

            <th><?php echo $this->lang->line('qty'); ?></th>
            <th><?php echo $this->lang->line('date'); ?></th>
            <th><?php echo $this->lang->line('action'); ?></th>
        </tr>
    </thead>
    <tbody>

        <?php if (sizeof($products)>0):  
  
            foreach ($products as $product):

                $image = '<div class="row-img"><img src="' . base_url() . 'assets/application/avatar.png" class="img-fluid" alt="' . $product->product_name . '"></div>';
                if ($product->product_picture && $_SERVER['SERVER_NAME'] != 'localhost') {

                    $image_url = generateSignedUrl('uploads/products/' . $product->product_picture);
                    $image = '<div class="row-img img-zoom"><img src="' . $image_url . '" class="img-fluid" loading="lazy" alt="' . $product->product_name . '"></div>';
                } ?>
                <tr>
                     
                    <td> <?php echo $image; ?> </td>
                    <td>
                        <span class="mt-0 mb-1"><b><?php echo $product->product_name; ?></b></span>
                        <p class="m-0 font-size-14"><i><?php echo $product->product_barcode; ?></i></p>
                    </td>
                    <td><?= htmlspecialchars($product->sku_part_number ?? 'NA') ?></td>
                    <td><?= htmlspecialchars($product->description ?? 'NA') ?></td>
                    <td><?= htmlspecialchars($product->category_name ?? 'NA') ?></td>
                    <td><?= htmlspecialchars($product->sub_category_name ?? 'NA') ?></td>
                    <!-- <td><?= htmlspecialchars($product->project_name ?? 'NA') ?></td> -->
                    <?php if ($user['user_type'] < '10') { ?>
                        <td><?= htmlspecialchars($product->fullName ?? 'NA') ?></td>
                    <?php } else if ($user['user_type'] >= 10) { ?>
                        <td><?= htmlspecialchars($product->warehouseName ?? 'NA') ?></td>
                    <?php } ?>

                    <?php 
                        $computedQty = 0;
                        $warehouseIdCtx = isset($product->warehouse_id) && !empty($product->warehouse_id) 
                            ? $product->warehouse_id 
                            : ($this->session->userdata('warehouseid') ?? 0);
                        if (function_exists('productInventoryWithMobileSync') && !empty($product->product_id)) {
                            // Hybrid inventory counts destination serials and non-serialized quantities
                            $computedQty = (int) productInventoryWithMobileSync($product->product_id, (int)$warehouseIdCtx);
                        } else {
                            $computedQty = (int) ($product->qty ?? 0);
                        }
                    ?>
                    <td><?= htmlspecialchars((string)$computedQty) ?></td>
                    <td><?php echo $product->created_at ? date('d-m-Y', strtotime($product->created_at)) : '' ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 83)) { ?>
                                <a href="<?php echo base_url(); ?>products/currentstockdetails/<?php echo $product->product_id; ?>" class="btn btn-sm btn-success mr-1" title="<?php echo $this->lang->line('view_product'); ?>"><i class="fa fa-eye" style="margin-bottom: 3px;"></i></a>
                            <?php }
                            if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 85)) { ?>
                                <button type="button" class="btn btn-sm btn-danger mr-1" data-toggle="modal" data-target="#deleteproductmodal" data-id="<?php echo $product->product_id; ?>"> <i class="fa fa-trash" style="margin-top: -3px;"></i> </button>
                            <?php } ?>

                        </div>
                    </td>

                </tr>
            <?php 
            endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="11" class="text-center">No data available</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Pagination with count display -->
<div class="d-flex justify-content-end align-items-center mt-3 new-pag-sta">
	<?php 
		// Calculate display counts similar to product_list_rows.php
		if (isset($total_rows) && $total_rows > 0 && isset($products) && count($products) > 0) {
			$per_page = 25; // Same as controller
			$current_page = (int)$this->input->get('per_page', TRUE);
			$offset = $current_page > 0 ? $current_page : 0;
			$currentCount = count($products);
			$start = $total_rows > 0 ? ($offset + 1) : 0;
			$end = min($offset + $currentCount, (int)$total_rows);
	?>
		<span class="mr-3" style="font-weight: 400;">
			<?php echo $start . '-' . $end . ' out of ' . (int)$total_rows; ?>
		</span>
	<?php } else { ?>
		<span class="mr-3" style="font-weight: 400;">No data available</span>
	<?php } ?>
	<div><?= isset($pagination_links) ? $pagination_links : '' ?></div>
</div>
