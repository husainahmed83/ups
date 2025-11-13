<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('transfers'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('stock_cycle_count_list'); ?></li>
    </ol>
</div>
<div class="">
    <div class="main-container">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-body">
                    <ul class="top-icons pull-right text-info">
                        <li>
                            <a href="<?php echo base_url(); ?>inventory/physical-inventory" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('physical_inventory'); ?>"> <span class="range-text"> <?php echo $this->lang->line('physical_inventory'); ?></span> </a>
                        </li>
                    </ul>
                    <div class="table-responsive">
                        <table id="fixedHeader" class="table custom-table issuedTransferTable txtTable">
                            <thead>
                                <tr>
                                    <th><?php echo $this->lang->line('code'); ?></th>
                                    <th><?php echo $this->lang->line('date'); ?></th>
                                    <th><?php echo $this->lang->line('assign_to'); ?></th>
                                    <th class="text-center"><?php echo $this->lang->line('status'); ?></th>
                                    <th class="text-center"><?php echo $this->lang->line('action'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php  $ct = 0;
                                if ($cycles) {
                                    foreach ($cycles as $cycle) { $ct++; ?>
                                        <tr>
                                            <td><?php echo $cycle->cycle_code; ?></td>
                                            <td><?php echo $cycle->date; ?></td>
                                            <td> <?php if ($cycle->assign_id != NULL) {
                                                        $assignedName = $this->global_model->getItem('users', 'id', $cycle->assign_id, 'fullName');
                                                        echo $assignedName;
                                                    } else {
                                                        echo 'NA';
                                                    } ?> </td>
                                            <td class="text-center"> <?php if($cycle->status == 'ok'){ echo '<b>Verified</b>'; }else{ echo ucfirst($cycle->status); } ?> </td>
                                            <td class="text-center"><a class="btn btn-primary text-center btn-sm" href="<?php echo base_url('products/stockdetails/' . $cycle->id) ?>">View details</a></td>
                                        </tr>
                                <?php } } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>