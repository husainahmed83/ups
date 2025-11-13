<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Transfer Packing Slip</title>

	<!-- jQuery CDN (Latest Version) -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="font-family: Arial, sans-serif; font-size: 14px; margin: 10px;">

	<?php
	$delivDate = $deliveryRow->datetime;

	$packingListCode = idate('Y', strtotime($delivDate)) . idate('d', strtotime($delivDate)) . idate('m', strtotime($delivDate)) . idate('z', strtotime($delivDate)) . substr(str_repeat(0, 3) . (intval($this->global_model->getLastId('transfers', 'transfer_id')) + 1), -3);

	$warhId        = $this->session->userdata('warehouseid');
	$deliveryDate  = $this->global_model->setDateFormat($delivDate, $this->global_model->getItem('settings', 'warehouseId', $warhId, 'dateFormat'));

	$barcodeUrl    = base_url() . "assets/barcode/barcode.php?codetype=Code128&size=50&text=" . urlencode($packingListCode) . "&print=true";
	$barcodeData   = file_get_contents($barcodeUrl); // Get the image contents
	$barcodeBase64 = "data:image/png;base64," . base64_encode($barcodeData);

	?>

	<!-- Packing Slip Container -->
	<table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
		<tr>
			<td style="padding: 10px;">
				<img alt="<?php echo $this->lang->line('packing_slip'); ?>" src="<?php echo $barcodeBase64; ?>" />
			</td>

			<td style="text-align: center;"> </td>

			<td style="text-align: right; padding-bottom: 0; padding-top:10px;">
				<img style="height: 95px;" src="<?php echo $logo_base64; ?>" alt="MWH-WMS">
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
							echo ucfirst($addressRow->warehouseName) . ', ' . ucfirst($addressRow->manager) . '<br>' . format_multiline_address($addressRow->address, 'text') . '<br>' . $addressRow->city . ', ' . $addressRow->state . ' - ' . $addressRow->country . '<br>' . $addressRow->contact . ', ' . ($addressRow->mobile ? 0 : '') . '<br>'; ?><br>
			</td>
			<td style="background: #cce7f0; padding: 10px; vertical-align: top;"> </td>
			<td style="background: #cce7f0; padding: 10px; vertical-align: top;">
				<strong><b><?php echo $this->lang->line('packing_slip_details'); ?></b></strong>
				<br>
				<?php echo $this->lang->line('packing_slip'); ?>: <?php echo $packingListCode; ?><br>
				<?php echo $this->lang->line('delivery_note'); ?>: <?php echo $deliveryRow->transfer_code; ?>
				<hr />
				<?php echo $this->lang->line('printing_date'); ?>: <?php echo date('d-m-y h:i:s'); ?>
			</td>
		</tr>

	</table>
	<!-- Product Table -->
	<table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
		<tr style="background: #f1f1f1;">
			<th style="border: 1px solid #ddd; padding: 8px; text-align:left;"> <?php echo $this->lang->line('product'); ?></th>
			<th style="border: 1px solid #ddd; padding: 8px; text-align:left;"> <?php echo $this->lang->line('qty'); ?></th>
			<th style="border: 1px solid #ddd; padding: 8px; text-align:left;"> <?php echo $this->lang->line('nb_boxes'); ?> </th>

		</tr>
		<tr>

			<?php foreach ($deliveryDetails as $detail) { ?>
		<tr>
			<td style="border: 1px solid #ddd; padding: 8px;">
				<?php echo $this->global_model->getItem('products', 'product_id', $detail->productId, 'product_name'); ?>
				<p class="m-0 text-muted">
					<?php echo $this->global_model->getItem('products', 'product_id', $detail->productId, 'product_barcode'); ?>
				</p>
			</td>
			<td style="border: 1px solid #ddd; padding: 8px;"> <?php echo $this->global_model->setNumberFormat($detail->qty); ?> </td>
			<td style="border: 1px solid #ddd; padding: 8px;"> <?php echo $this->global_model->setNumberFormat($this->transfer_model->getProductPackBoxes($detail->productId, $deliveryRow->transfer_id)) . ' ' . $this->lang->line('box'); ?> </td>
		</tr>
	<?php } ?>

	</tr>
	</table>

	<p style="text-align: center; font-size: 12px; margin-top: 15px;">
		<?php echo $this->lang->line('this'); ?><?php echo $this->lang->line('packing_slip'); ?><?php echo $this->lang->line('generated_automatically'); ?>
	</p>

</body>

</html>