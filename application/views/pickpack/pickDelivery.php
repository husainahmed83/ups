			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('deliveries'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('pick_delivery'); ?></li>
				</ol>

			</div>
			<div class="main-container">
				<?php
				/*** DELIVERY DATE FORMAT **/
				$delivDate    = $deliveryRow->datetime ?? date('Y-m-d');
				$warhId 	  = $this->session->userdata('warehouseid');
				$deliveryDate = $this->global_model->setDateFormat($delivDate, $this->global_model->getItem('settings', 'warehouseId', $warhId, 'dateFormat'));
				?>
				<div class="card">
					<div class="card-body">
						<div class="row">
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<ul class="top-icons pull-right text-info">
									<li>
										<a href="<?php echo base_url(); ?>customers/deliveries" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo $this->lang->line('Go to the list'); ?>">
											<span class="range-text"> <i class="fa fa-backward"></i> <?php echo $this->lang->line('go_back'); ?></span>
										</a>
									</li>
								</ul>
							</div>
							<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
								<div class="card">
									<div class="card-body border border-gray">
										<div class="row">
											<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
												<div class="form-group">
													<label><?php echo $this->lang->line('code'); ?></label>
													<input type="hidden" name="pickDeliveryId" value="<?php echo $deliveryRow->delivery_id; ?>" />
													<input type="text" class="form-control control-sm" name="pickDeliveryCode" id="pickDeliveryCode" value="<?php echo $deliveryRow->delivery_code; ?>" READONLY>
												</div>
											</div>
											<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
												<div class="form-group">
													<label><?php echo $this->lang->line('date'); ?></label>
													<input type="hidden" name="pickDeliveryDate" value="<?php echo $deliveryRow->datetime; ?>" />
													<input type="text" class="form-control control-sm min-date" name="pickupDelivDate" id="pickupDelivDate" value="<?php echo $deliveryDate ?>" READONLY>
												</div>
											</div>
											<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
												<div class="form-group">
													<label><?php echo $this->lang->line('from_warehouse'); ?></label>
													<input type="hidden" name="pickDeliveryWarehouse" value="<?php echo $deliveryRow->warehouse_id; ?>" />
													<input type="text" class="form-control control-sm" name="pickupDelivWarehouse" id="pickupDelivWarehouse" value="<?php echo $this->global_model->getItem('warehouses', 'id', $deliveryRow->warehouse_id, 'warehouseName'); ?>" READONLY>
												</div>
											</div>

										</div>
										<form method="post" action="<?php echo base_url('deliveries/packOrderAndGenerateSlip'); ?>">
											<input type="hidden" name="deliveryId" value="<?php echo $deliveryRow->delivery_id; ?>">
											<div class="row">
												<div class="table-responsive col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
													<!-- Pagination Controls (only show if 20+ items) -->
													<div class="row mb-3" id="paginationControls" style="display: none;">
														<div class="col-md-6">
															<label>Items per page:</label>
															<select id="itemsPerPage" class="form-control form-control-sm" style="width: 100px; display: inline-block;">
																<option value="25">25</option>
																<option value="50" selected>50</option>
																<option value="100">100</option>
																<option value="250">250</option>
															</select>
														</div>
														<div class="col-md-6 text-right">
															<div id="paginationInfo" class="text-muted"></div>
														</div>
													</div>

													<table class="table custom-table txtTable" id="transferProductList" width="100%">
														<thead>
															<th width="5%">#</th>
															<th width="20%"><?php echo $this->lang->line('serial_number'); ?></th>
															<th width="25%">Description</th>
															<th width="15%" class="text-left">SKU</th>
															<th width="20%"><?php echo $this->lang->line('pickup_details'); ?></th>
														</thead>
														<tbody id="serialTableBody">
															<?php
															$serialIndex = 0;
															if (!empty($deliveryDetails)) {
																foreach ($deliveryDetails as $detail) {
																	// Get product details
																	$product = $this->global_model->getSingleRow('products', ['product_id' => $detail->product_id], 'product_name, description, sku_part_number');
																	
																// Get ALL available serials for this product in warehouse from addstock_request 
																// Exclude serials that are already consumed (is_used=1 in barcode_manage)
																$allAvailableSerials = $this->db->select('ar.barcode, ar.storage_location')
																		->from('addstock_request ar')
																		->where('ar.product_id', $detail->product_id)
																		->where('ar.warehouse_id', $this->session->userdata('warehouseid'))
																		->where('ar.barcode IS NOT NULL')
																		->where('ar.barcode !=', '')
																		->where('ar.status', 'stocked')
																		->where('NOT EXISTS (
																			SELECT 1 FROM barcode_manage bm 
																			WHERE bm.barcode = ar.barcode 
																			AND bm.product_id = ar.product_id 
																			AND bm.warehouse_id = ar.warehouse_id 
																			AND bm.is_used = 1
																		)', NULL, FALSE)
																		->order_by('ar.barcode', 'ASC')
																		->get()
																		->result_array();

																	// Map storage_location to asset_location for consistency
																	foreach ($allAvailableSerials as &$serial) {
																		$serial['asset_location'] = $serial['storage_location'];
																	}

                                                                    // Get reserved (assigned) serials for this delivery (not consumed, not scanned yet)
                                                                    $assignedSerials = $this->db->select('id, barcode, asset_location')
                                                                            ->from('barcode_manage')
                                                                            ->where('product_id', $detail->product_id)
                                                                            ->where('delivery_id', $deliveryRow->delivery_id)
                                                                            ->where('is_used', 0)
                                                                            ->where('scan_status', 0)
                                                                            ->order_by('id', 'ASC')
                                                                            ->get()
                                                                            ->result_array();

																	// If assigned serials don't have asset_location, try to get it from the original record
																	foreach ($assignedSerials as &$assigned) {
																		if (empty($assigned['asset_location'])) {
																			// First try barcode_manage
																			$locationData = $this->db->select('asset_location')
																					->from('barcode_manage')
																					->where('barcode', $assigned['barcode'])
																					->where('product_id', $detail->product_id)
																					->where('asset_location IS NOT NULL')
																					->where('asset_location !=', '')
																					->get()
																					->row();
																			
																			if ($locationData) {
																				$assigned['asset_location'] = $locationData->asset_location;
																			} else {
																				// Fallback to addstock_request storage_location
																				$storageData = $this->db->select('storage_location')
																						->from('addstock_request')
																						->where('barcode', $assigned['barcode'])
																						->where('product_id', $detail->product_id)
																						->where('storage_location IS NOT NULL')
																						->where('storage_location !=', '')
																						->get()
																						->row();
																				if ($storageData) {
																					$assigned['asset_location'] = $storageData->storage_location;
																				}
																			}
																		}
																	}

																	// Create one row per serial needed
																	$serialsToShow = !empty($assignedSerials) ? $assignedSerials : array_fill(0, $detail->qty, ['id' => '', 'barcode' => '', 'asset_location' => '']);
																	
																	// Track already selected serials to prevent duplicates
																	$selectedSerials = [];
																	foreach ($assignedSerials as $assigned) {
																		if (!empty($assigned['barcode'])) {
																			$selectedSerials[] = $assigned['barcode'];
																		}
																	}
																	
																	foreach ($serialsToShow as $serialRow) {
																		$serialIndex++;
																		echo '<tr class="serial-row" data-product-id="' . $detail->product_id . '">';
																		
																		// Index number
																		echo '<td class="text-center"><strong>' . $serialIndex . '</strong></td>';
																		
																		// Serial Number Dropdown
																		echo '<td>';
																		echo '<input type="hidden" name="deliveryPrId[]" value="' . $detail->product_id . '" />';
																		echo '<input type="hidden" name="serial_id[]" value="' . (int)$serialRow['id'] . '" />';
																		echo '<select class="form-control select2 serial-select" name="serial_barcode[]" data-product-id="' . $detail->product_id . '" style="width: 100%;">';
																		echo '<option value="">Select Serial (' . count($allAvailableSerials) . ' available)</option>';
																		
																		// Add assigned serial first (if exists)
																		if (!empty($serialRow['barcode'])) {
																			echo '<option value="' . htmlspecialchars($serialRow['barcode']) . '" selected data-location="' . htmlspecialchars($serialRow['asset_location'] ?? '') . '">' . htmlspecialchars($serialRow['barcode']) . '</option>';
																		}
																		
																		// Add ALL available serials for this SKU (excluding already selected ones)
																		foreach ($allAvailableSerials as $available) {
																			// Skip if this serial is already selected in this delivery
																			if (!in_array($available['barcode'], $selectedSerials) && $available['barcode'] !== $serialRow['barcode']) {
																				$locationText = !empty($available['asset_location']) ? ' (' . htmlspecialchars($available['asset_location']) . ')' : '';
																				echo '<option value="' . htmlspecialchars($available['barcode']) . '" data-location="' . htmlspecialchars($available['asset_location'] ?? '') . '">' . htmlspecialchars($available['barcode']) . $locationText . '</option>';
																			}
																		}
																		echo '</select>';
																		echo '</td>';
																		
																		// Description
																		$description = !empty($product->description) ? $product->description : $product->product_name;
																		echo '<td>' . htmlspecialchars($description) . '</td>';
																		
																		// SKU
																		echo '<td class="text-left">' . htmlspecialchars($product->sku_part_number ?? 'N/A') . '</td>';
																		
																		// Pickup Details (auto-populated from serial location)
																		$location = $serialRow['asset_location'] ?? '';
																		echo '<td><input type="text" class="form-control form-control-sm pickup-location" name="serial_location[]" placeholder="' . $this->lang->line('pickup_details') . '" value="' . htmlspecialchars($location) . '" /></td>';
																		
																		echo '</tr>';
																	}
																}
															}
															?>
														</tbody>
													</table>

													<!-- Pagination (only show if 20+ items) -->
													<div class="row mt-3" id="paginationButtons" style="display: none;">
														<div class="col-md-6">
															<nav aria-label="Serial pagination">
																<ul class="pagination pagination-sm" id="serialPagination">
																	<!-- Pagination will be generated by JavaScript -->
																</ul>
															</nav>
														</div>
														<div class="col-md-6 text-right">
															<button type="button" class="btn btn-outline-secondary btn-sm" id="prevPage">Previous</button>
															<button type="button" class="btn btn-outline-secondary btn-sm" id="nextPage">Next</button>
														</div>
													</div>
												</div>
											</div>

											<div class="row">
												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">

													<input type="hidden" name="deliveryId" value="<?php echo $deliveryRow->delivery_id; ?>" />
													<button type="submit" name="packNmovetoLoad" id="packNmovetoLoad" class="btn btn-primary col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" ?> <i class="fa fa-save mb-1"></i> &nbsp; Add loading details </button>

												</div>
											</div>
										</form>

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!--##### MODALS -->

			<!-- PICKUP LOCATIONS -->
			<div class="modal fade" id="prVolumeLocationsModal" tabindex="-1" role="dialog" aria-labelledby="prVolumeLocationsModal" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title"><?php echo $this->lang->line('manage_pickup_locations'); ?></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>
						<div class="modal-body">
							<div class="row ">
								<div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
									<div class="form-group">
										<label> <?php echo $this->lang->line('delivery_code'); ?></label>
										<input type="hidden" name="pickupDelivery_deliveryId" id="pickupDelivery_deliveryId" value="<?php echo $deliveryRow->delivery_id; ?>">
										<input type="hidden" name="pickupDelivery_InventoryId" id="pickupDelivery_InventoryId" value="">
										<input type="text" name="pickupDelivery_deliveryCode" id="pickupDelivery_deliveryCode" class="form-control form-control-sm" value="" READONLY>
									</div>
								</div>
								<div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12">
									<div class="form-group">
										<label> <?php echo $this->lang->line('date'); ?></label>
										<input type="text" name="pickupDelivery_deliveryDate" id="pickupDelivery_deliveryDate" class="form-control form-control-sm" value="" READONLY>
									</div>
								</div>
								<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 col-12">
									<div class="form-group">
										<label> <?php echo $this->lang->line('barcode'); ?></label>
										<input type="text" name="pickupDelivery_prBarcode" id="pickupDelivery_prBarcode" class="form-control form-control-sm" value="" READONLY>
									</div>
								</div>
							</div>
							<div class="row ">

								<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
									<div class="form-group">
										<label> <?php echo $this->lang->line('name'); ?></label>
										<input type="hidden" name="pickupDelivery_prId" id="pickupDelivery_prId" value="">
										<input type="hidden" name="pickupDelivery_warehouseId" id="pickupDelivery_warehouseId" value="<?php echo $this->session->userdata('warehouseid'); ?>">
										<input type="text" name="pickupDelivery_prName" id="pickupDelivery_prName" class="form-control form-control-sm" value="" READONLY>
										<input type="hidden" name="pickupdeliverybarcodename" id="pickupdeliverybarcodename" class="form-control form-control-sm" value="" READONLY>

									</div>
								</div>
								<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12">
									<div class="form-group">
										<label> <?php echo $this->lang->line('qty'); ?></label>
										<input type="text" name="pickupDelivery_prQty" id="pickupDelivery_prQty" class="form-control form-control-sm" value="" READONLY>
									</div>
								</div>
								<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12">
									<div class="form-group">
										<label> <?php echo $this->lang->line('volume'); ?></label>
										<input type="text" name="pickupDelivery_prVolume" id="pickupDelivery_prVolume" class="form-control form-control-sm" value="" READONLY>
									</div>
								</div>
								<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-12">
									<div class="form-group">
										<label> <?php echo $this->lang->line('rem_volume'); ?></label><a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="<?php echo $this->lang->line('remaining_volume'); ?>" data-content="<?php echo $this->lang->line('rem_volume_help'); ?>"> <i class="fa fa-question-circle text-warning"></i></a>
										<input type="text" name="DeliveryPrRemainingVolume" id="DeliveryPrRemainingVolume" class="form-control form-control-sm" value="" READONLY>
									</div>
								</div>
							</div>
							<div class="row">

								<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
									<div class="alert alert-information">

										<div class="icon hidden-xs">
											<i class="fa fa-info-circle"></i>
										</div>
										<strong><?php echo $this->lang->line('note'); ?></strong>
										<?php echo $this->lang->line('volume_pickup_note_help'); ?>
									</div>

								</div>
							</div>
							<div class="row">
								<div class="table-responsive">
									<table class="table txtTable" id="DeliveryProductVolumeList" width="100%">
										<thead>

											<tr>
												<th width="10%"></th>
												<th width="25%"><?php echo $this->lang->line('storage_location'); ?></th>
												<th width="15%"><?php echo $this->lang->line('volume'); ?></th>
												<th width="20%"><?php echo $this->lang->line('picked_volume'); ?></th>
												<th width="20%"><?php echo $this->lang->line('serial_number'); ?></th>
												<th><?php echo $this->lang->line('remaining_volume'); ?></th>
											</tr>
										</thead>
										<tbody>
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary  btn-sm" data-dismiss="modal"><?php echo $this->lang->line('close'); ?></button>
							<!-- this is to check if all items checked are saved -->
							<input type="hidden" name="DelSavedItems" id="DelSavedItems" value="0">
							<button type="button" id="saveDelPrPickupLocations" class="btn btn-info btn-sm"><?php echo $this->lang->line('save_pickup_locations'); ?></button>
						</div>
					</div>
				</div>
			</div>
			<!-- jQuery Library -->
			<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
			<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
			<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
			<script>
				$(document).ready(function() {
					// Pagination variables
					let currentPage = 1;
					let itemsPerPage = 50;
					let totalItems = $('.serial-row').length;
					let totalPages = Math.ceil(totalItems / itemsPerPage);

					// Initialize pagination
					function initializePagination() {
						// Only show pagination if 20+ items
						if (totalItems >= 20) {
							$('#paginationControls').show();
							$('#paginationButtons').show();
							updatePaginationInfo();
							showPage(1);
							generatePaginationButtons();
						} else {
							$('#paginationControls').hide();
							$('#paginationButtons').hide();
							// Show all items if less than 20
							$('.serial-row').show();
						}
					}

					// Show specific page
					function showPage(page) {
						$('.serial-row').hide();
						const startIndex = (page - 1) * itemsPerPage;
						const endIndex = startIndex + itemsPerPage;
						
						$('.serial-row').slice(startIndex, endIndex).show();
						currentPage = page;
						updatePaginationInfo();
					}

					// Update pagination info
					function updatePaginationInfo() {
						const startItem = (currentPage - 1) * itemsPerPage + 1;
						const endItem = Math.min(currentPage * itemsPerPage, totalItems);
						$('#paginationInfo').text(`Showing ${startItem}-${endItem} of ${totalItems} items`);
					}

					// Generate pagination buttons
					function generatePaginationButtons() {
						const $pagination = $('#serialPagination');
						$pagination.empty();

						// Previous button
						const prevDisabled = currentPage === 1 ? 'disabled' : '';
						$pagination.append(`<li class="page-item ${prevDisabled}"><a class="page-link" href="#" data-page="${currentPage - 1}">Previous</a></li>`);

						// Page numbers
						const startPage = Math.max(1, currentPage - 2);
						const endPage = Math.min(totalPages, currentPage + 2);

						if (startPage > 1) {
							$pagination.append(`<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`);
							if (startPage > 2) {
								$pagination.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
							}
						}

						for (let i = startPage; i <= endPage; i++) {
							const active = i === currentPage ? 'active' : '';
							$pagination.append(`<li class="page-item ${active}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`);
						}

						if (endPage < totalPages) {
							if (endPage < totalPages - 1) {
								$pagination.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
							}
							$pagination.append(`<li class="page-item"><a class="page-link" href="#" data-page="${totalPages}">${totalPages}</a></li>`);
						}

						// Next button
						const nextDisabled = currentPage === totalPages ? 'disabled' : '';
						$pagination.append(`<li class="page-item ${nextDisabled}"><a class="page-link" href="#" data-page="${currentPage + 1}">Next</a></li>`);
					}

					// Event handlers
					$(document).on('click', '.page-link', function(e) {
						e.preventDefault();
						const page = parseInt($(this).data('page'));
						if (page >= 1 && page <= totalPages) {
							showPage(page);
							generatePaginationButtons();
						}
					});

					$('#prevPage').on('click', function() {
						if (currentPage > 1) {
							showPage(currentPage - 1);
							generatePaginationButtons();
						}
					});

					$('#nextPage').on('click', function() {
						if (currentPage < totalPages) {
							showPage(currentPage + 1);
							generatePaginationButtons();
						}
					});

					$('#itemsPerPage').on('change', function() {
						itemsPerPage = parseInt($(this).val());
						totalPages = Math.ceil(totalItems / itemsPerPage);
						currentPage = 1;
						initializePagination();
					});

					// Auto-populate pickup details when serial is selected
					$(document).on('change', '.serial-select', function() {
						const $row = $(this).closest('tr');
						const $pickupLocation = $row.find('.pickup-location');
						const selectedOption = $(this).find('option:selected');
						const location = selectedOption.data('location');
						
						if (location && location.trim() !== '') {
							$pickupLocation.val(location);
						} else {
							$pickupLocation.val('');
						}

						// Clean the display to show only serial number (remove location from display)
						const selectedValue = $(this).val();
						if (selectedValue) {
							// Get the option text and extract just the serial number
							const optionText = selectedOption.text();
							const cleanSerial = optionText.split(' (')[0];
							
							// Update the Select2 display to show only the clean serial
							const $select2Container = $(this).next('.select2-container');
							const $select2Selection = $select2Container.find('.select2-selection__rendered');
							$select2Selection.text(cleanSerial);
						}

						// Update other dropdowns to prevent duplicate selections
						updateOtherDropdowns($(this));
					});

					// Function to update other dropdowns to prevent duplicates
					function updateOtherDropdowns($currentSelect) {
						const selectedValue = $currentSelect.val();
						const productId = $currentSelect.data('product-id');
						const previousValue = $currentSelect.data('previous-value');
						
						// Re-enable the previously selected value in all other dropdowns (if any)
						if (previousValue) {
							$('.serial-select[data-product-id="' + productId + '"]').not($currentSelect).each(function() {
								$(this).find('option[value="' + previousValue + '"]').prop('disabled', false);
							});
						}
						
						// Disable the newly selected value in all other dropdowns
						if (selectedValue) {
							$('.serial-select[data-product-id="' + productId + '"]').not($currentSelect).each(function() {
								const $otherSelect = $(this);
								const currentValue = $otherSelect.val();
								
								// Disable the selected option in other dropdowns
								$otherSelect.find('option[value="' + selectedValue + '"]').prop('disabled', true);
								
								// If the other dropdown had the same value selected, clear it
								if (currentValue === selectedValue) {
									$otherSelect.val('').trigger('change');
									$otherSelect.closest('tr').find('.pickup-location').val('');
								}
							});
						}
						
						// Store the current selection as previous for next change
						$currentSelect.data('previous-value', selectedValue);
						
						// Refresh all Select2 dropdowns for this product to show disabled state
						$('.serial-select[data-product-id="' + productId + '"]').each(function() {
							$(this).trigger('change.select2');
						});
					}

					// Initialize Select2 for serial dropdowns
					$('.serial-select').select2({
						placeholder: "Select Serial",
						allowClear: true,
						width: '100%',
						dropdownParent: $('body'), // Ensure dropdown appears above other elements
						templateResult: function(option) {
							// Show full text with location in dropdown
							if (!option.id) return option.text;
							return option.text;
						},
						templateSelection: function(option) {
							// Show only serial number (without location) in the input field
							if (!option.id) return option.text;
							// Extract just the serial number part (before any parentheses)
							var serialNumber = option.text.split(' (')[0];
							return serialNumber;
						},
						escapeMarkup: function(markup) {
							return markup; // Let our custom markup through
						}
					});

					// Initialize Select2 for elements outside modal
					$('.select2').not('.serial-select').select2({
						placeholder: "Select barcodes",
						allowClear: true
					});

					// Initialize Select2 after modal is opened
					$(document).on('shown.bs.modal', function() {
						$('.select2').not('.serial-select').select2({
							placeholder: "Select barcodes",
							allowClear: true
						});
					});

					// Clean up any existing serial selections to show only serial numbers
					// AND initialize duplicate prevention for pre-selected serials
					$('.serial-select').each(function() {
						const $select = $(this);
						const selectedValue = $select.val();
						if (selectedValue) {
							const selectedOption = $select.find('option:selected');
							const optionText = selectedOption.text();
							const cleanSerial = optionText.split(' (')[0];
							
							// Update the Select2 display to show only the clean serial
							const $select2Container = $select.next('.select2-container');
							const $select2Selection = $select2Container.find('.select2-selection__rendered');
							$select2Selection.text(cleanSerial);
							
							// Initialize duplicate prevention for this pre-selected serial
							$select.data('previous-value', selectedValue);
							const productId = $select.data('product-id');
							
							// Disable this serial in all other dropdowns for the same product
							$('.serial-select[data-product-id="' + productId + '"]').not($select).each(function() {
								$(this).find('option[value="' + selectedValue + '"]').prop('disabled', true);
							});
						}
					});
					
					// Refresh all Select2 dropdowns to reflect disabled states
					$('.serial-select').trigger('change.select2');

					// Initialize pagination on page load
					initializePagination();
				});
			</script>