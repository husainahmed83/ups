<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('inventory_control'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('physical_inventory'); ?></li>
    </ol>
</div>
<div class="main-container">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <form method="post" action="<?php echo base_url('inventory/add-cycle-count'); ?>" id="myForm">
                    <?php if (!empty($products)) { foreach ($products as $product_once) { ?>
                        <input type="hidden" name="productId" value="<?=$product_once->product_id?>" />
                    <?php break; } } ?>
                    <table id="fixedHeader11" class="table custom-table physInvTable txtTable">
                        <thead>
                            <tr>
                                <th style="width: 100px;"><input type="checkbox" value="all" style="cursor:pointer;" id="checkAll" /> &nbsp; <?php echo $this->lang->line('select'); ?> </th>
                                <th class="text-left">Serial</th>
                                <th><?php echo $this->lang->line('category'); ?></th>
                                <th><?php echo $this->lang->line('sub_categories'); ?></th>
                                
                                <th><?php echo $this->lang->line('storage_location'); ?></th>
                                <th class="text-center"><?php echo $this->lang->line('status'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ct = 0;
                            if (!empty($products)) {
                                foreach ($products as $product) {
                                    // Prefer per-serial listing if serials exist
                                    if (!empty($serials)) {
                                        foreach ($serials as $row) {
                                            $ct++;
                                            ?>
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="checkItem" name="barcode[]" value="<?php echo isset($row->barcode) ? $row->barcode : '';?>" style="cursor:pointer;">
                                                </td>
                                                <td>
                                                    <p class="m-0 font-size-14"><i><?php echo isset($row->barcode) ? $row->barcode : 'NA'; ?></i></p>
                                                </td>
                                                <td>
                                                    <?php
                                                        $categoryName = $this->global_model->getItem('product_categories', 'category_id', $product->category_id, 'category_name');
                                                        echo !empty($categoryName) ? $categoryName : '-';
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                        $subCategoryName = $this->global_model->getItem('product_sub_categories', 'sub_category_id', $product->sub_category_id, 'sub_category_name');
                                                        echo !empty($subCategoryName) ? $subCategoryName : '-';
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php echo ucwords($product->asset_location); ?>
                                                </td>
                                                <td class="text-center">-</td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        // Fallback to single aggregated row
                                        $inventory = productInventory($product->product_id, $this->session->userdata('warehouseid'));
                                        ?>
                                        <tr>
                                            <td> <?php  if($inventory>0){ ?>
                                                <input type="checkbox" class="checkItem" name="barcode[]" value="<?php echo $product->product_barcode??''; ?>" style="cursor:pointer;"> 
                                                <?php } else { echo '-'; } ?>
                                           </td>
                                            <td>
                                                <p class="m-0 font-size-14"><i><?php echo $product->product_barcode??'NA'; ?></i></p>
                                            </td>
                                            <td>
                                                <?php
                                                    $categoryName = $this->global_model->getItem('product_categories', 'category_id', $product->category_id, 'category_name');
                                                    echo !empty($categoryName) ? $categoryName : '-';
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $subCategoryName = $this->global_model->getItem('product_sub_categories', 'sub_category_id', $product->sub_category_id, 'sub_category_name');
                                                    echo !empty($subCategoryName) ? $subCategoryName : '-';
                                                ?>
                                            </td>
                                            <td> <?php echo ucwords($product->asset_location); ?> </td>
                                            <td class="text-center">-</td>
                                        </tr>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </tbody>
                    </table>

                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-body border border-gray">

                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('assign_to'); ?></label>

                                            <select class="form-control select2" name="assign_to" id="assign_to" required>
                                                <option value=""><?php echo $this->lang->line('select_user'); ?> </option>
                                                <?php foreach ($users as $user) { ?>
                                                    <option value="<?php echo $user->id; ?>"><?php echo $user->fullName; ?> (<?php echo $user->username; ?>)</option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('date'); ?></label>
                                            <input class="form-control min-today" type="date" name="custCreateDate" required value="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" title="View details"> Assign </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>