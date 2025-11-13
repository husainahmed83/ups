			<div class="page-header">
			    <ol class="breadcrumb">
			        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
			        <li class="breadcrumb-item active"><?php echo $this->lang->line('customers'); ?></li>
			        <li class="breadcrumb-item active"><?php echo $this->lang->line('orders'); ?></li>
			        <li class="breadcrumb-item active"><?php echo $this->lang->line('new_customer_order'); ?></li>
			    </ol>

			</div>
			<div class="main-container">

			    <div class="card">
			        <div class="card-body">

			            <?php $loggedUserData  =  $this->global_model->RetreiveRow('users', ['id' => $this->session->userdata('userid')]);

						// if ($loggedUserData->user_type == 10) {
						if (in_array($loggedUserData->user_type, getCustomerTypeIds()) ) {
							$form_url  = base_url('customers/orders/request');
							$order_url = base_url('customers/orders/request-list');
						} else {
							$form_url = base_url('customers/orders/save');
							$order_url = base_url('customers/orders');
						}
						?>

			            <form method="post" action="<?php echo $form_url ?>" autocomplete="on">

			                <div class="row">
			                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			                        <ul class="top-icons pull-right text-info">
			                            <?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 60)) { ?>
			                            <li>
			                                <a href="<?php echo $order_url; ?>" data-toggle="tooltip" data-placement="top"
			                                    title=""
			                                    data-original-title="<?php echo $this->lang->line('customer_orders'); ?>">
			                                    <span class="range-text"> <i class="fa fa-forward"></i>
			                                        <?php echo $this->lang->line('customer_orders'); ?> </span>
			                                </a>
			                            </li>
			                            <?php } ?>
			                        </ul>
			                        <?php
									echo $this->session->flashdata('addCustOrderSuccess');
									echo $this->session->flashdata('addCustOrderWarning');
									echo $this->session->flashdata('addCustOrderError');
									?>
			                    </div>

			                    <?php $cpoCode = 'CPO-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('clientorders', 'order_id')) + 1), -4) . '-' . date('y'); ?>

			                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">

			                        <div class="card">
			                            <div class="card-body border border-gray">
			                                <h6 class="card-title mb-0"> Address Details </h6> <br>
			                                <div class="row">

			                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('fullname'); ?></label>
			                                            <input type="text" class="form-control" name="full_name" id="full_name"
			                                                placeholder="Full Name" REQUIRED>
			                                        </div>
			                                    </div>

			                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('email'); ?></label>
			                                            <input type="email" class="form-control" name="email" id="email"
			                                                placeholder="Email" REQUIRED>
			                                        </div>
			                                    </div>

			                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('phone'); ?></label>
			                                            <input type="number" class="form-control" name="phone" id="phone"
			                                                placeholder="Phone" REQUIRED>
			                                        </div>
			                                    </div>

			                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('address'); ?></label>
			                                            <textarea type="text" class="form-control" name="address" id="address"
			                                                placeholder="Address" REQUIRED></textarea>
			                                        </div>
			                                    </div>

			                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('pincode'); ?></label>
			                                            <input type="number" class="form-control" name="pincode" id="pincode"
			                                                placeholder="Pincode" REQUIRED>
			                                        </div>
			                                    </div>

			                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('city'); ?></label>
			                                            <input type="text" class="form-control" name="city" id="city"
			                                                placeholder="City" REQUIRED>
			                                        </div>
			                                    </div>

			                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('state'); ?></label>
			                                            <input type="text" class="form-control" name="state" id="state"
			                                                placeholder="State" REQUIRED>
			                                        </div>
			                                    </div>

			                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('country'); ?></label>
			                                            <input type="text" class="form-control" name="country" id="country"
			                                                placeholder="Country" REQUIRED>
			                                        </div>
			                                    </div>


			                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			                                        <div class="form-group">
			                                            <label><?php echo $this->lang->line('remarks'); ?></label>
			                                            <textarea type="text" class="form-control" name="description"
			                                                id="description" placeholder="Remarks" REQUIRED></textarea>
			                                        </div>
			                                    </div>


			                                    <div class="card-body border border-gray">
			                                        <h6 class="card-title mb-0"> Additional Fields </h6> <br>
			                                        <div id="inputContainer">
			                                            <div class="form-group row justify-content-center">
			                                                <div class="col-xl-4">
			                                                    <input type="text" name="label[]" placeholder="Label"
			                                                        class="form-control form-control-sm" />
			                                                </div>
			                                                <div class="col-xl-4">
			                                                    <input type="text" name="input[]" placeholder="Value"
			                                                        class="form-control form-control-sm" />
			                                                </div>

			                                                <div class="col-xl-4 col-12 mb-3">
			                                                    <button type="button" id="addButton"
			                                                        class="btn btn-primary mr-3">
			                                                        <i class="fa fa-plus"></i>
			                                                    </button>

			                                                    <button type="button" id="lessButton" class="btn btn-danger">
			                                                        <i class="fa fa-minus"></i>
			                                                    </button>

			                                                </div>

			                                            </div>
			                                        </div>

			                                    </div>

			                                </div>
			                            </div>
			                        </div>
			                    </div>

			                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
			                        <div class="">
			                            <div class="card">
			                                <div class="card-body border border-gray">
			                                    <div class="row">
			                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
			                                            <div class="form-group">
			                                                <label><?php echo $this->lang->line('cpo_code'); ?></label>
			                                                <input type="text" class="form-control" name="custOrderCode"
			                                                    id="custOrderCode" value="<?= $cpoCode ?>" REQUIRED>
			                                            </div>
			                                        </div>
			                                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
			                                            <div class="form-group">
			                                                <label><?php echo $this->lang->line('cpo_date'); ?></label>
			                                                <input type="date" class="form-control min-today"
			                                                    name="custOrderDate" id="custOrderDate"
			                                                    value="<?php echo date('Y-m-d'); ?>" REQUIRED>
			                                            </div>
			                                        </div>

			                                        <?php $loggedUserData = $this->global_model->RetreiveRow('users', ['id' => $this->session->userdata('userid')]); 
 
														// if ($loggedUserData->user_type > 11) { 
														    if ( in_array($loggedUserData->user_type, getCustomRoleIds()) ) { 
															  $user_id = $loggedUserData->created_by;
															} else if (in_array($loggedUserData->user_type,getCustomerTypeIds())) {  
															    $user_id = $this->session->userdata('userid');
															} else {
														    	$user_id = $this->session->userdata('userid');
															}
													?>
			                                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
			                                            <div class="form-group">
			                                                <label><?php echo $this->lang->line('customer'); ?></label>
			                                                <select class="form-control select2" name="custCustomer"
			                                                    id="custCustomer" required>
			                                                    <option value="">
			                                                        <?php echo $this->lang->line('select_customer'); ?> </option>
			                                                    <?php
 
																	$matched = false;

																	if ($customers) {
																		foreach ($customers as $customer) {
																			if ($user_id == $customer->id) {
																				echo '<option value="' . $customer->id . '" selected>' . $customer->fullName . ' (' . $customer->username . ') - Selected</option>';
																				$matched = true;
																				break;
																			}
																		}

																		if (!$matched) {
																			foreach ($customers as $customer) {
																				echo '<option value="' . $customer->id . '">' . $customer->fullName . ' (' . $customer->username . ')</option>';
																			}
																		}
																	}
																	?>
			                                                </select>

			                                            </div>
			                                        </div>

			                                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">
			                                            <div class="form-group">
			                                                <label><?php echo $this->lang->line('delivery_before'); ?></label>
			                                                <input type="date" class="form-control min-today"
			                                                    name="custDeliveryLimit" id="custDeliveryLimit" value="<?php echo date('Y-m-d'); ?>">
			                                            </div>
			                                        </div>
			                                    </div>
			                                </div>
			                            </div>
			                        </div>

			                        <div class="disabled-bloc disabled-div" id="cpoProductDiv">
			                            <div class="card">
			                                <div class="card-body border border-gray">
			                                    <div class="row">
			                                        <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12 col-12">
			                                            <!-- Select Products to add to the current order -->
                                            <div class="form-group">
			                                                <label><?php echo $this->lang->line('select_product'); ?></label>
			                                                <select class="form-control select2" name="custOrderProducts"
			                                                    id="custOrderProducts">
			                                                    <option value="">
			                                                        <?php echo $this->lang->line('select_product'); ?> </option>
													<?php foreach ($products as $product) { ?>
													<option value="<?php echo $product->product_id; ?>">
														<?php 
														$sku = !empty(trim($product->sku_part_number)) ? trim($product->sku_part_number) : '';
														$description = !empty(trim($product->description)) ? ' - ' . substr(strip_tags(trim($product->description)), 0, 80) : '';
														if (!empty($sku)) {
															echo $sku . $description;
														} else if (!empty(trim($product->product_name))) {
															echo trim($product->product_name) . $description;
														}
														?>
													</option>
													<?php } ?>
			                                                </select>
			                                            </div>
			                                        </div>
			                                        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
			                                            <div class="form-group">
			                                                <label><?php echo $this->lang->line('qty'); ?></label>
			                                                <input type="number" min="1" step="1" name="custOrderQty"
			                                                    id="custOrderQty" value="" class="form-control control-sm">
			                                            </div>
			                                        </div>
                                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12 mt-3">

			                                            <button style="margin-top: 13px;" type="button"
			                                                name="addProductToCustOrderTable" id="addProductToCustOrderTable"
			                                                class="btn btn-primary"><?php echo $this->lang->line('add'); ?></button>
			                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <div class="text-muted mt-2">
                                                <a href="<?php echo base_url('customers/orders/download-sample'); ?>" id="orderBulkSampleLink">Download order bulk sample (CSV)</a>
                                                &nbsp;|&nbsp;
                                                <a href="javascript:void(0);" id="orderBulkUploadLink">Bulk upload CSV</a>
                                                <input type="file" id="orderBulkFile" accept=".csv" style="display:none;">
                                            </div>
                                        </div>
			                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
			                                            <div class="table-responsive">
			                                                <table class="table custom-table small" id="custOrderProductList"
			                                                    width="100%">
			                                                    <thead>
			                                                        <th><?php echo $this->lang->line('sku_part_number'); ?></th>
			                                                        <th><?php echo $this->lang->line('name'); ?></th>
			                                                        <th><?php echo $this->lang->line('qty'); ?></th>
			                                                        <th></th>
			                                                    </thead>
			                                                    <tbody>
			                                                    </tbody>
			                                                </table>

			                                            </div>
			                                        </div>

			                                        <div
			                                            class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
			                                            <button type="submit" name="saveCustOrder" id="saveCustOrder"
			                                                class="btn btn-primary col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12"
			                                                DISABLED><i class="fa fa-save"></i>
			                                                <?php echo $this->lang->line('save_customer_order'); ?></button>
			                                        </div>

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

			<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
			<script>
// ====== Shared pattern: populate product dropdown based on selected customer (debounced + stale-guard) ======
var co_latestCustomerReqId = 0;
function co_populateProductSelect($select, products) {
    if (!$select || $select.length === 0) return;
    $select.empty();
    $select.append($('<option/>', { value: '', text: '<?php echo $this->lang->line('select_product'); ?>' }));
    (products || []).forEach(function(product){
        if (!product || !product.product_id) return;
        const rawSku  = product.sku_part_number;
        const rawDesc = product.description;
        const rawName = product.product_name;
        const sku = (rawSku && rawSku.toString().trim()) || '';
        const desc = (rawDesc && rawDesc.toString().trim()) ? (' - ' + rawDesc.toString().trim().substring(0, 80)) : '';
        const name = (rawName && rawName.toString().trim()) || '';
        let display = '';
        if (sku !== '') display = sku + desc; else if (name !== '') display = name + desc; else return;
        $select.append($('<option/>', { value: product.product_id, text: display }));
    });
}

function co_updateProductDropdowns(customerId) {
    co_latestCustomerReqId++;
    const reqId = co_latestCustomerReqId;
    const $productSelect = $('#custOrderProducts');
    if (!$productSelect.length) return;
    $productSelect.empty().append($('<option/>', { value: '', text: '<?php echo $this->lang->line('loading'); ?>...' }));

    $.ajax({
        url: '<?php echo base_url('product/getProductsByCustomer'); ?>',
        type: 'POST',
        data: { customer_id: customerId },
        dataType: 'json',
        success: function(response){
            if (reqId !== co_latestCustomerReqId) return; // stale
            if (response && response.success && Array.isArray(response.products)) {
                co_populateProductSelect($productSelect, response.products);
                try {
                    if ($productSelect.hasClass('select2-hidden-accessible')) $productSelect.select2('destroy');
                    $productSelect.select2({ placeholder: '<?php echo $this->lang->line('select_product'); ?>', allowClear: true });
                } catch(e){ console.error('select2 reinit error', e); }
            } else {
                co_populateProductSelect($productSelect, []);
            }
        },
        error: function(xhr){ if (reqId !== co_latestCustomerReqId) return; co_populateProductSelect($productSelect, []); }
    });
}
// Initialize and bind customer change (debounced)
$(function(){
    if ($('#custCustomer').length) {
        if ($('#custCustomer').hasClass('select2-hidden-accessible')) $('#custCustomer').select2('destroy');
        $('#custCustomer').select2({ placeholder: '<?php echo $this->lang->line('select_customer'); ?>', allowClear: true });

        var co_custTimer = null;
        $('#custCustomer').on('change', function(){
            var cid = $(this).val();
            if ($('#custOrderProducts').length) $('#custOrderProducts').val('').trigger('change.select2');
            if (co_custTimer) clearTimeout(co_custTimer);
            co_custTimer = setTimeout(function(){ co_updateProductDropdowns(cid); }, 200);
        });
    }
});
const ALERT_NOT_ENOUGH_STOCK = "<?= $this->lang->line('not_enough_stock') ?>";

let count = 2;

$('#addButton').on('click', function() {
    if (count <= 5) {
        let newField = `<div class="form-group row added-field mb-2">
							<div class="col-xl-4">
							<input type="text" name="label[]" placeholder="Label" class="form-control form-control-sm" />
							</div>
							<div class="col-xl-4">
							<input type="text" name="input[]" placeholder="Value" class="form-control form-control-sm" />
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

// Bulk sample link
$('#orderBulkSampleLink').on('click', function(e){
    // normal link; nothing to do here
});

// Bulk upload trigger
$('#orderBulkUploadLink').on('click', function(){
    const custId = $('#custCustomer').val();
    if (!custId) {
        alert('Please select a customer first.');
        return;
    }
    $('#orderBulkFile').click();
});

// Handle file select and upload
$('#orderBulkFile').on('change', function(){
    const file = this.files[0];
    if (!file) return;
    const custId = $('#custCustomer').val();
    if (!custId) {
        alert('Please select a customer first.');
        return;
    }

    const formData = new FormData();
    formData.append('order_csv_file', file);
    formData.append('customer_id', custId);

    $.ajax({
        url: '<?php echo base_url('customers/orders/bulk-upload'); ?>',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(resp){
            try { var res = (typeof resp === 'string') ? JSON.parse(resp) : resp; } catch(e){ alert('Invalid response'); return; }
            if (!res || !res.items) { alert('No data found'); return; }
            let added = 0; let failed = 0;
            const errors = res.errors || [];
            const items = res.items || [];
            const addOne = function(item, done){
                // Check if product already exists in the table
                var existingRow = null;
                var existingQtyInput = null;
                $('#custOrderProductList tbody tr').each(function(){
                    var rowPrId = $(this).find('input[name="orderPrId[]"]').val();
                    if (rowPrId == item.product_id) {
                        existingRow = $(this);
                        existingQtyInput = $(this).find('input[name="orderPrQty[]"]');
                        return false; // break the loop
                    }
                });

                if (existingRow && existingQtyInput.length > 0) {
                    // Product exists, update quantity but cap at available stock
                    var existingQty = parseInt(existingQtyInput.val());
                    var newQty = parseInt(item.qty);
                    var cappedTotal = Math.min(existingQty + newQty, parseInt(item.available || 0));
                    
                    // Update the quantity (capped)
                    existingQtyInput.val(cappedTotal);
                    
                    // Update the display text
                    var qtyCell = existingQtyInput.parent();
                    var productUnit = qtyCell.find('.unit').text() || qtyCell.text().split(' ').pop();
                    qtyCell.html('<input type="hidden" name="orderPrQty[]" value="' + parseInt(cappedTotal,10) + '">' + 
                                '<span class="qty-val">' + parseInt(cappedTotal,10) + '</span> ' +
                                '<span class="unit">' + productUnit + '</span>');
                    
                    // If capping occurred, surface an error message entry for visibility
                    if (existingQty + newQty > parseInt(item.available || 0)) {
                        errors.push(item.sku + ': capped to available stock (' + (item.available || 0) + ')');
                        failed++;
                    } else {
                        added++;
                    }
                    done();
                } else {
                    // Product doesn't exist, add new row
                    $.ajax({
                        data: { prId: item.product_id, qty: item.qty },
                        type: 'POST',
                        dataType: 'json',
                        url: '<?php echo base_url('delivery/addProductToCustomerOrder'); ?>',
                        success: function(resultHtml){
                            if (resultHtml === 'notenoughstock') {
                                errors.push(item.sku + ': not enough stock (requested ' + item.qty + ', available ' + (item.available ?? '0') + ')');
                                failed++;
                            } else {
                                $('#custOrderProductList tbody').append(resultHtml);
                                added++;
                            }
                            done();
                        },
                        error: function(){ failed++; done(); }
                    });
                }
            };

            // chain requests sequentially to keep order
            let index = 0;
            const next = function(){
                if (index >= items.length) {
                    if (added > 0) { $('#saveCustOrder').prop('disabled', false).removeAttr('DISABLED'); }

                    // Build HTML summary
                    let html = '<div style="text-align:left">';
                    html += '<p><b>Summary</b></p>';
                    html += '<ul style="margin-left:16px">';
                    html += '<li>Added: ' + added + '</li>';
                    html += '<li>Failed: ' + failed + '</li>';
                    html += '</ul>';
                    if (errors.length) {
                        html += '<p style="margin-top:8px"><b>Details</b></p><ol style="margin-left:16px">';
                        errors.forEach(function(err){ html += '<li>' + $('<div>').text(err).html() + '</li>'; });
                        html += '</ol>';
                    }
                    html += '</div>';

                    if (typeof Swal !== 'undefined' && Swal.fire) {
                        Swal.fire({
                            title: 'Bulk upload completed',
                            html: html,
                            icon: (failed > 0 ? 'warning' : 'success'),
                            width: 700
                        });
                    } else {
                        alert('Bulk upload completed. Added: ' + added + (failed? (', Failed: ' + failed): ''));
                        if (errors.length) { alert('Errors:\n' + errors.join('\n')); }
                    }

                    // allow re-upload without refresh
                    $('#orderBulkFile').val('');
                    return;
                }
                addOne(items[index++], next);
            };
            if (items.length === 0) {
                if (typeof Swal !== 'undefined' && Swal.fire) {
                    Swal.fire({ title: 'No valid rows found', html: '<div style=\'text-align:left\'><ol style=\'margin-left:16px\'>' + errors.map(function(e){ return '<li>' + $('<div>').text(e).html() + '</li>'; }).join('') + '</ol></div>', icon: 'error', width: 700 });
                } else {
                    if (errors.length) { alert('Errors:\n' + errors.join('\n')); }
                }
                $('#orderBulkFile').val('');
                return;
            }
            next();
        },
        error: function(){ alert('Upload failed'); }
    });
});

// remove row handler
$(document).on('click', '.removeRow', function(){
    $(this).closest('tr').remove();
});
			</script>