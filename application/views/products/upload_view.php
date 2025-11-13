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

							<form method="post" enctype="multipart/form-data" action="<?php echo base_url('ProductController/do_upload'); ?>" class="dropzone" id="imageDropzone">
	 
							</form>

								<div class="row">
								<div class="table-responsive">
									<table id="fixedHeader" class="table custom-table productMvtTable txtTable">
										<thead>
											<tr>							
												<th><?php echo $this->lang->line('id');?></th>
												<th><?php echo $this->lang->line('image');?></th>
											</tr>
										</thead>
										<tbody>
											<?php if(!empty($images)) { foreach($images as $image){

												$url = is_remote_file_exists(generateSignedUrl('uploads/tmp_images/' . $image->image));
                       							$image_url = generateSignedUrl('uploads/tmp_images/' . $image->image);

												echo '<tr><td>'.$image->id.'</td>';
												echo '<td>'.$image->image.'</td> <td>'.$image_url.'</td> </tr>';

											}
 
											} ?>
																		
										</tbody>
									</table>
								</div>
								</div>								
							</div>
						</div>
					</div>
				</div>
			</div>

<!-- Dropzone CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" />

<!-- Dropzone JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>


	<script>
Dropzone.autoDiscover = false;

const myDropzone = new Dropzone("#imageDropzone", {
    paramName: "file", // The name that will be used to transfer the file
    maxFilesize: 5, // MB
    acceptedFiles: "image/*",
    uploadMultiple: false,
    parallelUploads: 10, // Send up to 10 files in parallel (small batch)
    timeout: 180000, // 3 minutes
    init: function () {
        this.on("success", function (file, response) {
            console.log("Uploaded:", response);
        });
        this.on("error", function (file, errorMessage) {
            console.error("Upload error:", errorMessage);
        });
    }
});
</script>