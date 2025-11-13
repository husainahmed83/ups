			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('inventory'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('storage_positions'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="card">
					<div class="card-body">
						<div class="form-group">
							<label ><?php echo $this->lang->line('select_product');?>:</label>
							<form method="post" action="<?php echo base_url('inventory/storage-positions');?>">
							<select class="form-control select2 " name="storagePos_items" onchange="this.form.submit()" id="storagePos_items" Required>
								<option value=""><?php echo $this->lang->line('select');?></option>
								<?php foreach($products as $product) {
									$sku = !empty(trim($product->sku_part_number)) ? trim($product->sku_part_number) : '';
									$description = !empty(trim($product->description)) ? ' - ' . substr(strip_tags(trim($product->description)), 0, 80) : '';
									$display_text = '';
									if (!empty($sku)) {
										$display_text = $sku . $description;
									} else if (!empty(trim($product->product_name))) {
										$display_text = trim($product->product_name) . $description;
									}
									
									if (!empty($display_text)) {
										if (($_SERVER["REQUEST_METHOD"] == "POST") && ($this->input->post('storagePos_items') == $product->product_id))  {
											echo '<option value="'.$product->product_id.'" selected>'.$display_text.'</option>';
										} else {
											echo '<option value="'.$product->product_id.'">'.$display_text.'</option>';
										}
									}
								}	
								?>
							</select>
							</form>
						</div>
						<div class="table-responsive">
							<table id="prStorPoss" class="table custom-table productStoragePosTable txtTable">
								<thead>
									<tr>							
										<th width="25%"><?php echo $this->lang->line('barcode');?></th>
										<th width="25%"><?php echo $this->lang->line('name');?></th>
										<th width="25%"><?php echo $this->lang->line('sku_part_number');?></th>
										<th width="25%"><?php echo $this->lang->line('asset_location');?></th>
								
									</tr>
								</thead>
								<tbody>
									<?php 
										if ($_SERVER["REQUEST_METHOD"] == "POST") {
										  $prId = $this->input->post('storagePos_items');
										  echo $this->inventory_model->displayProductStoragePos($prId);
										}
									?>
								</tbody>
							</table>
						</div>						
					</div>
				</div>
			</div>
		