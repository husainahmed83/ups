			<div class="page-header">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
					<li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
					<li class="breadcrumb-item active"><?php echo $this->lang->line('product_qrcodes'); ?></li>
				</ol>
				
			</div>
			<div class="main-container">
				<div class="row ml-3">
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">
								<form method="post" action="<?php echo base_url('products/qrcodes');?>">
								<div class="row  mr-3">
									<div class="col-xl-10 col-lg-10 col-md-10 col-sm-12 col-12">
										<div class="form-group">
											<label ><?php echo $this->lang->line('select_product');?>:</label>
											<select class="form-control select2" name="barcoding_items" id="barcoding_items" onchange="this.form.submit()" Required>
												
											   <option value=""><?php echo $this->lang->line('select');?></option>
													 
												<?php foreach ($products as $product) { 
													$sku = !empty(trim($product->sku_part_number)) ? trim($product->sku_part_number) : '';
													$description = !empty(trim($product->description)) ? ' - ' . substr(strip_tags(trim($product->description)), 0, 80) : '';
													$display_text = '';
													if (!empty($sku)) {
														$display_text = $sku . $description;
													} else if (!empty(trim($product->product_name))) {
														$display_text = trim($product->product_name) . $description;
													}
													
													if (!empty($display_text)) {
												?>
												
												<option value="<?php echo $product->product_id;?>" <?php if (isset($productRow) &&  $productRow->product_id==$product->product_id) echo "SELECTED"; ?> ><?php echo $display_text;?></option>
											
											    <?php }
											    }	?>
													
											</select>
										</div>
									</div>					
								</div>	
								</form>								
							</div>
						</div>
					</div>
					<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="card">
							<div class="card-body">
								<div class="row  mr-3">
									<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
										<div class="form-group">
											<label ><?php echo $this->lang->line('barcode'); ?></label>
											<input type="text" class="form-control form-control-sm" name="barcoding_productBarcode" id="barcoding_productBarcode" value="<?php if(isset($productRow)) echo  $productRow->product_barcode; ?>" placeholder="<?php echo $this->lang->line('barcode'); ?>" Readonly>
										</div>
									</div>
									<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
										<div class="form-group">
											<label ><?php echo $this->lang->line('name'); ?></label>
											<input type="text" class="form-control form-control-sm" name="barcoding_productName" id="barcoding_productName" value="<?php  if(isset($productRow)) echo  $productRow->product_name; ?>" placeholder="<?php echo $this->lang->line('name'); ?>" Readonly>
										</div>
									</div>

									<div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6">
										<div class="form-group">
										<label></label>
											<button class="btn btn-primary mt-4" onclick="printProductQrCode()" style="margin-top: 30px !important;"><i class="fa fa-print"></i> Print </button>
										</div>
									</div>
  
								</div>
								<div class="row  mr-3">
									
									<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" id="productQRView">
										<?php if (isset($productRow)) {
											
											//Display Data Text
											$qr_dispaly_text=$qrSettings->display_text??'';
											//Data Text Position
											$text_position = isset($qrSettings->text_position) && $qrSettings->text_position != '' ? $qrSettings->text_position : 'right';
											//Product Name
											$product_name=$productRow->product_name;
											//Product Barcode
											$product_barcode=$productRow->product_barcode;
											//Product Category
											$product_category=$this->global_model->getItem('product_categories', 'category_id', $productRow->category_id, 'category_name');
											
											?>
											<div class="card mb-3"  >
												 
												<div class="card-body">
													<div class="row no-gutters col-md-10 d-flex justify-content-center">
														<div class="col-md-6 img-zoom">
															<!-- QR Image -->
															<img src="<?= base_url($qrRow->file) ?>" class="content-img" alt="<?= $qrRow->content ?>">
														</div>
														<div class="col-md-6 d-flex justify-content-left">
															<h5 class="card-text mt-3"><?= nl2br($qrRow->content) ?></h5>
														</div>
													</div>
												</div>
											</div>
										<?php } ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
	