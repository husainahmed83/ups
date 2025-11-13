			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('stock_mvt'); ?></li>
				</ol>

			</div>
			<div class="">
				<div class="main-container">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-xs-6 col-sm-6 col-md-6 m-3">
										<div class="form-group">
											<label><?php echo $this->lang->line('select_product'); ?>:</label>
											<select class="form-control select2" name="inventory_items" id="inventory_items" required>
												<option value=""><?php echo $this->lang->line('select'); ?></option>
                                                <?php foreach ($products as $product): ?>
                                                    <?php
                                                    $sku      = isset($product->sku_part_number) && $product->sku_part_number !== '' ? $product->sku_part_number : 'NA';
                                                    $name     = isset($product->product_name) && $product->product_name !== '' ? $product->product_name : $sku;
                                                    ?>
                                                    <option value="<?= $product->product_id ?>">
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
                                                <?php endforeach; ?>
											</select>

										</div>
									</div>
								</div>
								<div class="row">
									<div class="table-responsive">
										<table id="fixedHeader" class="table custom-table productMvtTable txtTable">
											<thead>
												<tr>
													<th width="10%"><?php echo $this->lang->line('date'); ?></th>
													<th width="10%"><?php echo $this->lang->line('mvt_type'); ?></th>
													<th class="text-right" width="10%"><?php echo $this->lang->line('stock_before'); ?></th>
													<th class="text-right" width="10%"><?php echo $this->lang->line('qty_inn'); ?></th>
													<th class="text-right" width="10%"><?php echo $this->lang->line('qty_out'); ?></th>
													<th class="text-right" width="10%"><?php echo $this->lang->line('stock_after'); ?></th>
													<th width="15%"><?php echo $this->lang->line('reference'); ?></th>
													<th width="10%"><?php echo $this->lang->line('modified_by'); ?></th>
													<th width="15%"><?php echo $this->lang->line('action'); ?></th>
												</tr>
											</thead>
											<tbody>

											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>