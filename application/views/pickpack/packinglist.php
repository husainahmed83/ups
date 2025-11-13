<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Packing Slip</title>

	<!-- jQuery CDN (Latest Version) -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<style>
		table tr td {
			padding: 20px;
			width: 30%;
		}
	</style>
</head>

<body style="font-family: Arial, sans-serif; font-size: 14px; margin: 10px;">

	<?php
	$delivDate = $deliveryRow->datetime;

	$packingListCode = idate('Y', strtotime($delivDate)) . idate('d', strtotime($delivDate)) . idate('m', strtotime($delivDate)) . idate('z', strtotime($delivDate)) . substr(str_repeat(0, 3) . (intval($this->global_model->getLastId('deliveries', 'delivery_id')) + 1), -3);

	$warhId = $this->session->userdata('warehouseid');
	$deliveryDate = $this->global_model->setDateFormat($delivDate, $this->global_model->getItem('settings', 'warehouseId', $warhId, 'dateFormat'));

	$barcodeUrl    = base_url() . "assets/barcode/barcode.php?codetype=Code128&size=50&text=" . urlencode($packingListCode) . "&print=true";
	$barcodeData   = file_get_contents($barcodeUrl); // Get the image contents
	$barcodeBase64 = "data:image/png;base64," . base64_encode($barcodeData);

	?>

	<!-- Packing Slip Container -->
	<table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
		<tr>
			<td>
				<img alt="<?php echo $this->lang->line('packing_slip'); ?>" src="<?php echo $barcodeBase64; ?>" />
			</td>

			<td style="text-align: center;">
				<?php if (isset($is_pdf)) {
					if ($is_pdf == false) { ?>
						<button class="export-btn" style="background: #007bff; color: white; padding: 8px 12px; border: none; cursor: pointer;border-radius:5px" id="exportPDF" data-order-id="<?php echo $deliveryRow->client_order; ?>">
							<?php echo $this->lang->line('export_pdf'); ?>
						</button>
						<a href="#" onClick="printPackingList()" class="btn btn-dark export-btn">
							<i class="icon-printer"></i> <?php echo $this->lang->line('print'); ?>
						</a>
				<?php }
				} ?>
			</td>

			<td style="text-align: right; padding-bottom: 0;">
				<a href="<?php echo base_url("warehouse"); ?>" class="logo mb-2">
					<img style="height: 120px;" src="<?php echo base_url(); ?>assets/img/Ups logo.svg" alt="MWH-WMS">
				</a>
			</td>

		</tr>

		<tr>
			<td colspan="3" style="text-align: right; padding: 10px;">
				<strong><b><?php echo $companyRow->companyName; ?></b></strong><br>
				<?php echo $companyRow->companyAddress; ?><br>
				<?php echo $companyRow->companyPhone; ?><br>
				<?php echo $companyRow->companyEmail; ?>
			</td>
		</tr>
		<tr>
			<td style="background: #cce7f0; padding: 10px; vertical-align: top;">

				<strong><b><?php echo $this->lang->line('customer_details')  . '</b> </strong><br>';
							echo $addressRow->full_name . '<br>' . format_multiline_address($addressRow->address, 'text') . '-' . $addressRow->pincode . '<br>' . $addressRow->city . ', ' . $addressRow->state . ' - ' . $addressRow->country . '<br>' . $addressRow->description . '<br>' . $addressRow->phone . ', ' . $addressRow->email . '<br>'; ?><br>
			</td>


			<td style="background: #cce7f0; padding: 10px; vertical-align: top;">
				<strong><b><?php echo $this->lang->line('driver_details'); ?></b></strong>
				<br>
				<?php echo $this->lang->line('driver_name'); ?>: <?php echo $driverDetails->driver_name; ?><br>
				<?php echo $this->lang->line('driver_id_number'); ?>: <?php echo $driverDetails->driver_id_number; ?> <br>
				<?php echo $this->lang->line('driver_vehicle'); ?>: <?php echo $driverDetails->vehicle_registration; ?>
			</td>


			<td style="background: #cce7f0; padding: 10px; vertical-align: top;">
				<strong><b><?php echo $this->lang->line('packing_slip_details'); ?></b></strong>
				<br>
				<?php echo $this->lang->line('packing_slip'); ?>: <?php echo $packingListCode; ?><br>
				<?php echo $this->lang->line('delivery_note'); ?>: <?php echo $deliveryRow->delivery_code; ?><br>
				<?php echo $this->lang->line('order_code'); ?>: <?php echo $orderCode; ?>
				<hr />
				<?php echo $this->lang->line('printing_date'); ?>: <?php echo date('d-m-y h:i:s'); ?>
			</td>

		</tr>

	</table>
	<!-- Product Table -->
	<!-- Product Table -->
	<table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
		<tr style="background: #f1f1f1;">
			<th style="border: 1px solid #ddd; padding: 8px;"> <?php echo $this->lang->line('product'); ?></th>
			<th style="border: 1px solid #ddd; padding: 8px;"> <?php echo $this->lang->line('qty'); ?></th>
			<th style="border: 1px solid #ddd; padding: 8px;"> <?php echo $this->lang->line('nb_boxes'); ?> </th>

		</tr>
		<tr>

			<?php foreach ($deliveryDetails as $detail) { ?>
		<tr>
			<td style="border: 1px solid #ddd; padding: 8px;">
				<?php echo $this->global_model->getItem('products', 'product_id', $detail->product_id, 'product_name'); ?>
				<p class="m-0 text-muted">
					<?php echo $this->global_model->getItem('products', 'product_id', $detail->product_id, 'product_barcode'); ?>
				</p>
			</td>

			<td style="border: 1px solid #ddd; padding: 8px;"> <?php echo $this->global_model->setNumberFormat($detail->qty); ?> </td>

			<td style="border: 1px solid #ddd; padding: 8px;"> <?php echo $this->global_model->setNumberFormat($this->delivery_model->getProductPackBoxes($detail->product_id, $deliveryRow->delivery_id)) . ' ' . $this->lang->line('box'); ?> </td>
		</tr>
	<?php } ?>
	</tr>
	</table>

	<p style="text-align: center; font-size: 12px; margin-top: 15px;">
		<?php echo $this->lang->line('this'); ?><?php echo $this->lang->line('packing_slip'); ?><?php echo $this->lang->line('generated_automatically'); ?>
	</p>
	<script>
		$(document).on('click', '#exportPDF', function() {
			var orderId = $(this).data('order-id'); // Get order ID from button attribute
			var url = "<?php echo base_url("API/CommonController/generate_pdf/"); ?>" + orderId;

			$.ajax({
				url: url, // Route to your function
				type: "GET",
				xhrFields: {
					responseType: 'blob' // Important to handle binary data (PDF)
				},
				success: function(response) {
					var blob = new Blob([response], {
						type: 'application/pdf'
					});
					var link = document.createElement('a');
					link.href = window.URL.createObjectURL(blob);
					link.download = "Order_" + orderId + ".pdf";
					link.click();
				},
				error: function(xhr, status, error) {
					alert("Error generating PDF: " + error);
				}
			});
		});

		//FUNCTION TO PRINT A SPECIFIC CONTENT
		function printPackingList() {
			$("#noPrintPackingList").hide();
			$(".export-btn").hide();
			window.print();
			$("#noPrintPackingList").show();
		}
	</script>
</body>

</html>