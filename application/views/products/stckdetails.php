<style>
	.new-back-btn:hover{
		color: #000 !important;
	}
</style>

<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('transfers'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('stock_cycle_count_details'); ?></li>
    </ol>
</div>

<div class="">
    <div class="main-container">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Employee Info Start -->
                    <div class="row mb-4">
						<div class="col-lg-12">
							<div>
							<ul class="top-icons pull-right text-info">                         
                        <li>
                            <a class="btn btn-secondary btn-sm text-white new-back-btn" href="<?php echo base_url(); ?>inventory/stock-cycle-count" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('back_to_stock_cycle_count'); ?>">
                                <span class="range-text"> <?php echo $this->lang->line('back_to_stock_cycle_count'); ?></span>
                            </a>
                        </li>
                    </ul>
							</div>
						</div>
                        <div class="col-md-3">
                            <label><?php echo $this->lang->line('code'); ?></label>
							<input type="text" class="form-control" name="cycle_id" id="cycle_id" value="<?php echo $cycles['cycle_code'] ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label><?php echo $this->lang->line('date'); ?></label>
							<input type="text" class="form-control" name="cycle_id" id="cycle_id" value="<?php echo $cycles['date'] ?>" readonly>
                        </div>
						<div class="col-md-3">
                            <label><?php echo $this->lang->line('assign_to'); ?></label>
							<input type="text" class="form-control" name="cycle_id" id="cycle_id" value="<?php if ($cycles['assign_id'] != NULL) {

                                $assignedName = $this->global_model->getItem('users', 'id', $cycles['assign_id'], 'fullName');

                                echo $assignedName;

                                } else {

                                echo 'NA';

                                } ?>" readonly>
                        </div>

						<div class="col-md-3">
                            <label><?php echo $this->lang->line('status'); ?> </label>
                            <input type="text" class="form-control" name="cycle_id" id="cycle_id" value="<?php echo ($cycles['status']=='ok')?'Verified':'Pending' ?>" readonly>
                        </div>

                    </div>
                    <!-- Employee Info End -->

                    <div class="table-responsive">
                        <table id="customerOrders" class="table custom-table issuedTransferTable txtTable">
                            <thead>
                                <tr>
                                    <th class="text-primary text-center"><?php echo $this->lang->line('name'); ?></th>
                                    <th class="text-primary text-center"><?php echo $this->lang->line('sku_part_number'); ?></th>
                                    <th class="text-primary text-center"><?php echo $this->lang->line('barcode'); ?></th>
                                    <th class="text-primary text-center"><?php echo $this->lang->line('qty'); ?></th>
                                    <th class="text-primary text-center"><?php echo $this->lang->line('status'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php echo $this->inventory_model->displayStockCycleDetails(); ?>
                            </tbody>
                        </table>
                    </div> <!-- table-responsive -->
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- col -->
    </div> <!-- main-container -->
</div>
