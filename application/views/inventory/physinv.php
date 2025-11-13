<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('inventory_control'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('physical_inventory'); ?></li>
    </ol>
</div>

<div class="">
    <div class="main-container">
        <?php
        echo $this->session->flashdata('addCycleSuccess');
        echo $this->session->flashdata('notAddedCycleWarning');
        echo $this->session->flashdata('errorCycleWarning');
        ?>
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-body">
                    <ul class="top-icons pull-right text-info">
                        <li>
                            <a href="<?php echo base_url(); ?>inventory/stock-cycle-count" 
                               data-toggle="tooltip" 
                               data-placement="top" 
                               title="" 
                               data-original-title="<?php echo $this->lang->line('stock_cycle_count_list'); ?>">
                                <span class="range-text"> 
                                    <i class="fa fa-calculator fa-fw"></i> 
                                    <?php echo $this->lang->line('stock_cycle_count_list'); ?>
                                </span>
                            </a>
                        </li>
                    </ul>

                    <div id="product-table">
                        <div class="table-responsive">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div></div>
                                <!-- Search Box with Icons -->
                                <div class="search-container" style="position: relative; width: 350px;">
                                    <input type="text" id="searchInputProductNew"
                                           placeholder="Search in list"
                                           value="<?= $this->input->get('search') ?>"
                                           style="width: 100%; padding-right: 70px;"
                                           onkeydown="if(event.key === 'Enter'){ doSearch(); }">
                                    
                                    <!-- Search icon -->
                                    <span onclick="doSearch()" title="Search"
                                          style="position: absolute; right: 40px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #007bff;">
                                        <i class="fa fa-search"></i>
                                    </span>
                                    
                                    <!-- Reset icon -->
                                    <span onclick="clearSearch()" title="Clear search"
                                          style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: red;">
                                        <i class="fa fa-times"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive txtTable">
                        <table id="fixedHeader1" class="table custom-table physInvTable txtTable">
                            <thead>
                                <tr>
                                    <th class="text-left">SKU</th>
                                    <th>Description</th>
                                    <th><?php echo $this->lang->line('category'); ?></th>
                                    <th><?php echo $this->lang->line('sub_categories'); ?></th>
                                    <th><?php echo $this->lang->line('qty'); ?></th>
                                    <th><?php echo $this->lang->line('status'); ?></th>
                                    <?php if( $this->global_model->hasTaskAccess($this->session->userdata('userid'), 90)) { ?>
                                    <th><?php echo $this->lang->line('action'); ?></th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ct = 0;
                                if ($products) {
                                    foreach ($products as $product) { $ct++; ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                    $sku = $product->sku_part_number ?? '';
                                                    if (empty($sku)) { $sku = $product->product_barcode ?? ''; }
                                                    echo !empty($sku) ? htmlspecialchars($sku) : '-';
                                                ?>
                                            </td>
                                            <td>
                                                <?php echo !empty($product->product_name) ? htmlspecialchars($product->product_name) : '-'; ?>
                                            </td>
                                            <td><?php echo $product->category_name??'-'; ?></td>
                                            <td><?php echo $product->sub_category_name??'-'; ?></td>
                                            <td><?php echo isset($product->qty) && $product->qty !== '' ? $product->qty : '-'; ?></td>
                                            <td>
                                                <?php 
                                                    $st = $product->status ?? '';
                                                    $label = '-';
                                                    if ($st === '1' || $st === 1) { $label = 'Active'; }
                                                    elseif ($st === '0' || $st === 0) { $label = 'Inactive'; }
                                                    elseif (is_string($st) && strtolower($st) === 'ok') { $label = 'Verified'; }
                                                    elseif (!empty($st)) { $label = ucfirst($st); }
                                                    echo $label;
                                                ?>
                                            </td>
                                            <?php if($this->global_model->hasTaskAccess($this->session->userdata('userid'), 90)){ ?>
                                            <td>
                                                <form method="post" action="<?php echo base_url('inventory/view-details'); ?>">
                                                    <input type="hidden" name="productId" value="<?= $product->product_id ?>" />
                                                    <button type="submit" class="btn btn-sm btn-info mr-1 ml-1" title="View details"> Verify </button>
                                                </form>
                                            </td>
                                            <?php } ?>
                                        </tr>
                                <?php }
                                } ?>
                            </tbody>
                        </table>
                        <div id="pagination-links"><?= $pagination_links ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pagination {
    align-items: center;
    justify-content: right;
    font-size: 15px;
}

.new-pag-sta .page-link {
    padding: 0 3px;
}

.new-pag-sta .pagination .page-item .page-link:hover {
    background: transparent;
}

.new-pag-sta .pagination .page-item .page-link:hover a {
    text-decoration: none;
}

.new-pag-sta .page-link {
    padding-top: 0;
    padding-bottom: 0;
}

.new-pag-sta .page-item.active .page-link {
    padding: 5px 7px;
}

.new-pag-sta a:last-child,
.pagination a:first-child { 
    color: #2e323c;
    padding: 7px 9px;
    text-decoration: none;
}
</style>

<script>
function doSearch() {
    let searchValue = document.getElementById('searchInputProductNew').value;
    window.location.href = '<?= site_url('inventory/physical-inventory') ?>' + '?search=' + encodeURIComponent(searchValue);
}

function clearSearch() {
    document.getElementById('searchInputProductNew').value = '';
    window.location.href = '<?= site_url('inventory/physical-inventory') ?>';
}
</script>
