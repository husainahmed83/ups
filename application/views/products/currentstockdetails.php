<style>
    #prevPage:focus,
    #nextPage:focus {
        outline: none;
    }

    #pageIndicator {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bar-page {
        border-top-left-radius: .2rem;
        border-bottom-left-radius: .2rem;
        background: #f2f4f9;
        color: #8796af;
        border-color: #dee2e6;
        padding: 2px 10px;
    }

    .first-page {
        /* cursor: pointer; */
        padding: 2px 10px;
        background: #2596be;
        color: #ffffff;
        pointer-events: none;
        box-shadow: 0 0 0 0.2rem rgba(26, 142, 95, 0.2);
    }

    .second-page {
        /* cursor: pointer; */
        padding: 2px 10px;
        background: transparent;
        color: #2e323c;
        margin: 0;
        border: 0;
        -webkit-border-radius: 2px;
        -moz-border-radius: 2px;
        border-radius: 2px;
        min-width: 28px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .next-page {
        background: transparent;
        color: #2e323c;
        margin: 0;
        border: 0;
        -webkit-border-radius: 2px;
        -moz-border-radius: 2px;
        border-radius: 2px;
        min-width: 28px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>


<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('product_details'); ?></li>
        <!-- <a href="<?php echo base_url('products/stock');  ?>">Back Current Stock</a> -->
    </ol>

</div>
<div class="">
    <div class="main-container">
        <div class="card">
            <div class="row card-body">

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <?php
                    if ($this->session->flashdata('errors')) {
                        echo $this->session->flashdata('errors');
                    }
                    $data = '';
                    if ($this->session->flashdata('data')) {
                        $data = $this->session->flashdata('data');
                    }

                    // Use hybrid inventory that counts destination serials (barcode_manage) and non-serialized addstock
                    $inventory = productInventoryWithMobileSync($product->product_id, $this->session->userdata('warehouseid'));
                    ?>

                    <div class="row card">

                        <div class="card-body border border-gray">
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="productBarcode"><?php echo $this->lang->line('sku_part_number'); ?></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="<?php echo !empty($product->sku_part_number) ? $product->sku_part_number : 'NA'; ?>"
                                            readonly>

                                    </div>
                                </div>

                                <!-- Item Barcode / TAG removed per request -->
                                <!--
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="productBarcode"><?php echo $this->lang->line('item_barcode'); ?></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="<?php echo !empty($product->product_barcode) ? $product->product_barcode : 'NA'; ?>"
                                            readonly>

                                    </div>
                                </div>
                                -->

                                <!-- Department field commented out - now handled at stock level -->
                                <!-- <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="productBarcode"><?php echo $this->lang->line('department'); ?></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="<?php echo $this->global_model->getItem('department', 'department_id', $product->department_id, 'department_name'); ?>"
                                            readonly>

                                    </div>
                                </div> -->

                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="productBarcode"><?php echo $this->lang->line('description'); ?></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="<?php echo !empty($product->description) ? $product->description : 'NA'; ?>"
                                            readonly>

                                    </div>
                                </div>


                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="productBarcode"><?php echo $this->lang->line('qty'); ?></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="<?php echo is_numeric($inventory) ? $inventory : 0; ?>"
                                            readonly>

                                    </div>
                                </div>

                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="productBarcode"><?php echo $this->lang->line('category'); ?></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="<?php echo $this->global_model->getItem('product_categories', 'category_id', $product->category_id, 'category_name'); ?>"
                                            readonly>

                                    </div>
                                </div>

                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
                                    <div class="form-group">
                                        <label for="productBarcode"><?php echo $this->lang->line('sub_category'); ?></label>
                                        <input type="text" class="form-control form-control-sm"
                                            value="<?php echo $this->global_model->getItem('product_sub_categories', 'sub_category_id', $product->sub_category_id, 'sub_category_name'); ?>"
                                            readonly>

                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
 
                    <!-- Stock Request History Section -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="mb-0">Stock Request History</h5>
                        </div>
                        <div class="card-body border border-gray">
                            <div class="table-responsive" style="overflow-x: auto !important; min-width: 100%;">
                            <table class="table custom-table productTable txtTable" style="min-width: 2500px;">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Serial Number</th>
                                        <th>Status</th>
                                        <th>State</th>
                                        <th>PO No.</th>
                                        <th>Quantity</th>
                                        <th>Project</th>
                                        <th>Department</th>
                                        <th>Delivery Date</th>
                                        <th>Ownership</th>
                                        <th>Inbound Date</th>
                                        <th>Shipper</th>
                                        <th>Plan Code</th>
                                        <th>Condition</th>
                                        <th>Asset Barcode</th>
                                        <th>Storage Location</th>
                                        <th>Asset Aisle</th>
                                        <th>Original Asset Age</th>
                                        <th>Variable Asset Age</th>
                                        <th>Container Part</th>
                                        <th>Check By</th>
                                        <th>Remarks</th>
                                        <th>Remarks 02</th>
                                        <th>Trip No</th>
                                        <th>AWB No</th>
                                        <th>Pallet</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $ct=0; if(!empty($stockRequestHistory)) { 
                                        foreach($stockRequestHistory as $request) { $ct++; ?>
                                        <tr>
                                            <td><?php echo $ct; ?></td>
                                            <td><?php echo $request->barcode; ?></td>
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $request->status == 'requested' ? 'warning' : 
                                                        ($request->status == 'assigned' ? 'info' : 
                                                        ($request->status == 'stocked' ? 'success' : 'danger')); 
                                                ?>">
                                                    <?php echo ucfirst($request->status); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                    $state = isset($request->oper_state) ? $request->oper_state : 'stocked';
                                                    $stateClass = 'secondary';
                                                    if ($state === 'stocked') $stateClass = 'success';
                                                    elseif ($state === 'delivered') $stateClass = 'dark';
                                                    elseif ($state === 'transfer-out') $stateClass = 'warning';
                                                    elseif ($state === 'transfer-in') $stateClass = 'info';
                                                    elseif ($state === 'cycle') $stateClass = 'primary';
                                                ?>
                                                <span class="badge badge-<?php echo $stateClass; ?>">
                                                    <?php echo ucwords(str_replace('-', ' ', $state)); ?>
                                                </span>
                                            </td>
                                            <td><?php echo $request->reference ?? '-'; ?></td>
                                            <td><?php echo $request->quantity ?? '-'; ?></td>
                                            <td><?php echo $request->project_name ?? '-'; ?></td>
                                            <td><?php echo $request->department ?? '-'; ?></td>
                                            <td><?php echo $request->original_delivery_date ?? '-'; ?></td>
                                            <td><?php echo $request->reason ?? '-'; ?></td>
                                            <td><?php echo $request->inbound_wh_ups_date ?? '-'; ?></td>
                                            <td><?php echo $request->shipper ?? '-'; ?></td>
                                            <td><?php echo $request->plan_code ?? '-'; ?></td>
                                            <td><?php echo $request->item_condition ?? '-'; ?></td>
                                            <td><?php echo $request->asset_barcode ?? '-'; ?></td>
                                            <td><?php echo $request->storage_location ?? '-'; ?></td>
                                            <td><?php echo $request->asset_aisle ?? '-'; ?></td>
                                            <td><?php echo $request->original_asset_age ?? '-'; ?></td>
                                            <td><?php echo $request->variable_asset_age ?? '-'; ?></td>
                                            <td><?php echo $request->container_part_no ?? '-'; ?></td>
                                            <td><?php echo $request->check_by ?? '-'; ?></td>
                                            <td><?php echo $request->remarks ?? '-'; ?></td>
                                            <td><?php echo $request->remarks_02 ?? '-'; ?></td>
                                            <td><?php echo $request->trip_no ?? '-'; ?></td>
                                            <td><?php echo $request->awb_no ?? '-'; ?></td>
                                            <td><?php echo $request->pallet ?? '-'; ?></td>
                                            <td><?php echo date('Y-m-d H:i', strtotime($request->created_datetime)); ?></td>
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 17)) { ?>
                                                        <button type="button" class="btn btn-sm btn-warning mr-1" 
                                                                data-toggle="modal" data-target="#editStockRequestModal" 
                                                                data-request-id="<?php echo $request->request_id; ?>"
                                                                data-barcode="<?php echo htmlspecialchars($request->barcode ?? ''); ?>"
                                                                data-reference="<?php echo htmlspecialchars($request->reference ?? ''); ?>"
                                                                data-project-name="<?php echo htmlspecialchars($request->project_name ?? ''); ?>"
                                                                data-department="<?php echo htmlspecialchars($request->department ?? ''); ?>"
                                                                data-original-delivery-date="<?php echo $request->original_delivery_date ?? ''; ?>"
                                                                data-reason="<?php echo htmlspecialchars($request->reason ?? ''); ?>"
                                                                data-inbound-wh-ups-date="<?php echo $request->inbound_wh_ups_date ?? ''; ?>"
                                                                data-shipper="<?php echo htmlspecialchars($request->shipper ?? ''); ?>"
                                                                data-plan-code="<?php echo htmlspecialchars($request->plan_code ?? ''); ?>"
                                                                data-item-condition="<?php echo htmlspecialchars($request->item_condition ?? ''); ?>"
                                                                data-asset-barcode="<?php echo htmlspecialchars($request->asset_barcode ?? ''); ?>"
                                                                data-storage-location="<?php echo htmlspecialchars($request->storage_location ?? ''); ?>"
                                                                data-asset-aisle="<?php echo htmlspecialchars($request->asset_aisle ?? ''); ?>"
                                                                data-original-asset-age="<?php echo htmlspecialchars($request->original_asset_age ?? ''); ?>"
                                                                data-variable-asset-age="<?php echo htmlspecialchars($request->variable_asset_age ?? ''); ?>"
                                                                data-container-part-no="<?php echo htmlspecialchars($request->container_part_no ?? ''); ?>"
                                                                data-check-by="<?php echo htmlspecialchars($request->check_by ?? ''); ?>"
                                                                data-remarks="<?php echo htmlspecialchars($request->remarks ?? ''); ?>"
                                                                data-remarks-02="<?php echo htmlspecialchars($request->remarks_02 ?? ''); ?>"
                                                                data-trip-no="<?php echo htmlspecialchars($request->trip_no ?? ''); ?>"
                                                                data-awb-no="<?php echo htmlspecialchars($request->awb_no ?? ''); ?>"
                                                                data-pallet="<?php echo htmlspecialchars($request->pallet ?? ''); ?>"
                                                                title="Edit Stock Request">
                                                            <i class="fa fa-edit" style="margin-bottom: 3px;"></i>
                                                        </button>
                                                    <?php }
                                                    if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 85)) { ?>
                                                        <button type="button" class="btn btn-sm btn-danger mr-1" 
                                                                data-toggle="modal" data-target="#deleteStockRequestModal" 
                                                                data-request-id="<?php echo $request->request_id; ?>"
                                                                data-barcode="<?php echo htmlspecialchars($request->barcode ?? ''); ?>"
                                                                title="Delete Stock Request">
                                                            <i class="fa fa-trash" style="margin-top: -3px;"></i>
                                                        </button>
                                                    <?php } ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } } else { ?>
                                        <tr>
                                            <td colspan="26" class="text-center">No stock request history found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>

                    <!-- Barcode Management Section - COMMENTED OUT -->
                    <!-- 
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="mb-0">Barcode Management</h5>
                        </div>
                        <div class="card-body border border-gray">
                            <table id="fixedHeader" class="table custom-table productTable txtTable">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->lang->line('s_no'); ?></th>
                                        <th><?php echo $this->lang->line('barcode'); ?></th>
                                        <th><?php echo $this->lang->line('asset_location'); ?></th>
                                        <th><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody id="productTable">
                                     <?php $ct=0; if(!empty($barcodingRow)) { 
                                       foreach($barcodingRow as $barcode) { $ct++; ?>

                                       <tr>
                                        <td> <?php echo $ct;?>. </td>
                                        <td> <?php echo $barcode->barcode; ?> </td>
                                        <td> <?php echo $barcode->asset_location??'-'; ?> </td>
                                        <td> <button type="button" 
                                                class="btn btn-sm btn-primary open-modal" 
                                                data-id="<?= $barcode->id ?>" 
                                                data-barcode="<?= htmlspecialchars($barcode->barcode) ?>" 
                                                data-location="<?= htmlspecialchars($barcode->asset_location ?? '') ?>">
                                            Edit
                                        </button> </td>
                                       </tr>

                                      <?php }  
                                      } else { ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No barcode records found</td>
                                        </tr>
                                      <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Barcode Management Modal - COMMENTED OUT -->
<!-- 
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
         <h5 class="modal-title">Edit Barcode Info</h5>
         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="$('#editModal').modal('hide');"> <span aria-hidden="true">&times;</span> </button> 
      </div>
      <div class="modal-body">
        <input type="hidden" id="edit-id">
        <div class="mb-3">
          <label for="edit-barcode" class="form-label">Barcode</label>
          <input type="text" class="form-control" id="edit-barcode">
        </div>
        <div class="mb-3">
          <label for="edit-location" class="form-label">Asset Location</label>
          <input type="text" class="form-control" id="edit-location">
        </div>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="$('#editModal').modal('hide');" >Close</button>
        <button type="button" class="btn btn-primary" id="saveChanges" >Save changes</button>
      </div>

    </div>
  </div>
</div>
-->

<!-- Edit Stock Request Modal -->
<div class="modal fade" id="editStockRequestModal" tabindex="-1" role="dialog" aria-labelledby="editStockRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStockRequestModalLabel">
                    <i class="fa fa-edit"></i> Edit Stock Request Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editStockRequestForm">
                    <input type="hidden" id="editRequestId" name="request_id">
                    
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editBarcode">Barcode/Serial</label>
                                <input type="text" class="form-control" id="editBarcode" name="barcode" readonly>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editReference">PO No./Reference</label>
                                <input type="text" class="form-control" id="editReference" name="reference" placeholder="PO Number or Reference">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editProjectName">Project Name</label>
                                <input type="text" class="form-control" id="editProjectName" name="project_name" placeholder="Project Name">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editDepartment">Department</label>
                                <input type="text" class="form-control" id="editDepartment" name="department" placeholder="Department">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editOriginalDeliveryDate">Original Delivery Date</label>
                                <input type="date" class="form-control" id="editOriginalDeliveryDate" name="original_delivery_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editReason">Ownership/Current Custodian</label>
                                <input type="text" class="form-control" id="editReason" name="reason" placeholder="Ownership/Current Custodian">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editInboundWhUpsDate">Inbound WH UPS Date</label>
                                <input type="date" class="form-control" id="editInboundWhUpsDate" name="inbound_wh_ups_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editShipper">Shipper</label>
                                <input type="text" class="form-control" id="editShipper" name="shipper" placeholder="Shipper">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editPlanCode">Plan Code</label>
                                <input type="text" class="form-control" id="editPlanCode" name="plan_code" placeholder="Plan Code">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editItemCondition">Condition</label>
                                <input type="text" class="form-control" id="editItemCondition" name="item_condition" placeholder="Item Condition">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editAssetBarcode">Asset Barcode</label>
                                <input type="text" class="form-control" id="editAssetBarcode" name="asset_barcode" placeholder="Asset Barcode">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editStorageLocation">Storage Location</label>
                                <input type="text" class="form-control" id="editStorageLocation" name="storage_location" placeholder="Storage Location">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editAssetAisle">Asset Aisle</label>
                                <input type="text" class="form-control" id="editAssetAisle" name="asset_aisle" placeholder="Asset Aisle">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editOriginalAssetAge">Original Asset Age</label>
                                <input type="text" class="form-control" id="editOriginalAssetAge" name="original_asset_age" placeholder="Original Asset Age">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editVariableAssetAge">Variable Asset Age</label>
                                <input type="text" class="form-control" id="editVariableAssetAge" name="variable_asset_age" placeholder="Variable Asset Age">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editContainerPartNo">Container Part No.</label>
                                <input type="text" class="form-control" id="editContainerPartNo" name="container_part_no" placeholder="Container Part Number">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editCheckBy">Check By</label>
                                <input type="text" class="form-control" id="editCheckBy" name="check_by" placeholder="Check By">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editTripNo">Trip No</label>
                                <input type="text" class="form-control" id="editTripNo" name="trip_no" placeholder="Trip Number">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editAwbNo">AWB No</label>
                                <input type="text" class="form-control" id="editAwbNo" name="awb_no" placeholder="AWB Number">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editPallet">Pallet</label>
                                <input type="text" class="form-control" id="editPallet" name="pallet" placeholder="Pallet">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editRemarks">Remarks</label>
                                <textarea class="form-control" id="editRemarks" name="remarks" rows="3" placeholder="Remarks"></textarea>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            <div class="form-group">
                                <label for="editRemarks02">Remarks 02</label>
                                <textarea class="form-control" id="editRemarks02" name="remarks_02" rows="3" placeholder="Additional Remarks"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveStockRequestEdit">
                    <span class="btn-text">Save Changes</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Stock Request Modal -->
<div class="modal fade" id="deleteStockRequestModal" tabindex="-1" role="dialog" aria-labelledby="deleteStockRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteStockRequestModalLabel">Delete Stock Request</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this stock request?</p>
                <p><strong>Barcode:</strong> <span id="deleteBarcode"></span></p>
                <input type="hidden" id="deleteRequestId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteStockRequest">
                    <span class="btn-text">Delete</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Edit Stock Request Modal functionality
    $('#editStockRequestModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        
        $('#editRequestId').val(button.data('request-id'));
        $('#editBarcode').val(button.data('barcode'));
        $('#editReference').val(button.data('reference'));
        $('#editProjectName').val(button.data('project-name'));
        $('#editDepartment').val(button.data('department'));
        $('#editOriginalDeliveryDate').val(button.data('original-delivery-date'));
        $('#editReason').val(button.data('reason'));
        $('#editInboundWhUpsDate').val(button.data('inbound-wh-ups-date'));
        $('#editShipper').val(button.data('shipper'));
        $('#editPlanCode').val(button.data('plan-code'));
        $('#editItemCondition').val(button.data('item-condition'));
        $('#editAssetBarcode').val(button.data('asset-barcode'));
        $('#editStorageLocation').val(button.data('storage-location'));
        $('#editAssetAisle').val(button.data('asset-aisle'));
        $('#editOriginalAssetAge').val(button.data('original-asset-age'));
        $('#editVariableAssetAge').val(button.data('variable-asset-age'));
        $('#editContainerPartNo').val(button.data('container-part-no'));
        $('#editCheckBy').val(button.data('check-by'));
        $('#editRemarks').val(button.data('remarks'));
        $('#editRemarks02').val(button.data('remarks-02'));
        $('#editTripNo').val(button.data('trip-no'));
        $('#editAwbNo').val(button.data('awb-no'));
        $('#editPallet').val(button.data('pallet'));
    });

    // Delete Stock Request Modal functionality
    $('#deleteStockRequestModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        $('#deleteRequestId').val(button.data('request-id'));
        $('#deleteBarcode').text(button.data('barcode'));
    });

    // Save stock request edit
    $('#saveStockRequestEdit').on('click', function() {
        const $btn = $(this);
        const $btnText = $btn.find('.btn-text');
        const $spinner = $btn.find('.spinner-border');
        
        const formData = $('#editStockRequestForm').serialize();

        $btn.prop('disabled', true);
        $btnText.addClass('d-none');
        $spinner.removeClass('d-none');

        $.ajax({
            url: '<?php echo base_url('product/updateStockRequestFields'); ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#editStockRequestModal').modal('hide');
                    alert('Stock request updated successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + (response.message || 'Failed to update stock request'));
                }
            },
            error: function(xhr, status, error) {
                alert('Error updating stock request: ' + error);
            },
            complete: function() {
                $btn.prop('disabled', false);
                $btnText.removeClass('d-none');
                $spinner.addClass('d-none');
            }
        });
    });

    // Confirm delete stock request
    $('#confirmDeleteStockRequest').on('click', function() {
        const $btn = $(this);
        const $btnText = $btn.find('.btn-text');
        const $spinner = $btn.find('.spinner-border');
        
        const requestId = $('#deleteRequestId').val();

        $btn.prop('disabled', true);
        $btnText.addClass('d-none');
        $spinner.removeClass('d-none');

        $.ajax({
            url: '<?php echo base_url('product/deleteStockRequestEntry'); ?>',
            type: 'POST',
            data: { request_id: requestId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#deleteStockRequestModal').modal('hide');
                    // Remove the alert dialog as requested
                    window.location.reload();
                } else {
                    alert('Error: ' + (response.message || 'Failed to delete stock request'));
                }
            },
            error: function(xhr, status, error) {
                alert('Error deleting stock request: ' + error);
            },
            complete: function() {
                $btn.prop('disabled', false);
                $btnText.removeClass('d-none');
                $spinner.addClass('d-none');
            }
        });
    });
});
</script>
