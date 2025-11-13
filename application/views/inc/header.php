<?php
// Redirect if user is not logged in
if (!$this->session->userdata('userid')) { redirect('/'); }

// Store session data in variables
$userid   = $this->session->userdata('userid');
$username = $this->session->userdata('username');

// Set HTML language based on site language
$lang = ($this->session->userdata('site_lang') === 'arabic') ? 'ar' : 'en';
$dir  = ($this->session->userdata('site_lang') === 'arabic') ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">

	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="AWMS - Advanced Warehouse Management System ">
		<meta name="author" content="Monsernet - Ali Omar">
		<link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon1.ico">
		<title><?php echo $this->lang->line('app_title');?><?php echo (isset($title) ? $title : '') ; ?></title>

		<?php
			$stylePath     = 'assets/css/style.css';
			$bootstrapPath = 'assets/css/bootstrap.min.css';
			$select2Min    = 'assets/plugins/select2/css/select2.min.css';
			$select2Boot   = 'assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css';

			$version  = filemtime($stylePath);
			$version1 = filemtime($bootstrapPath);
			?>

			<link rel="stylesheet" href="<?php echo base_url($stylePath . '?v=' . $version); ?>">
			<link rel="stylesheet" href="<?php echo base_url($bootstrapPath . '?v=' . $version);?>">
			<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2/css/select2.min.css">
		    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
		 
		<!-- Main Style + Bootstrap -->
		<?php if($this->session->userdata('site_lang') == "arabic") { ?>
		<link rel="stylesheet" href="<?php echo base_url();?>assets/css/style-rtl.css">
		<!-- Bootstrap css -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/css/bootstrap-rtl.min.css">
		<!-- Custom css -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/css/custom-rtl.css">
		<?php } else { ?>
		 
		<link rel="stylesheet" href="<?php echo base_url();?>assets/css/custom.css">
		<?php } ?>
		 
		<!-- Font Style -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/fonts/style.css">
		<!-- Fontawesome -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> 
		
		<!-- Data Tables -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/datatables/dataTables.bs4.css">
		<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/datatables/dataTables.bs4-custom.css">
		<link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/datatables/buttons.bs.css" >
		
		<!-- Swettalert2 -->
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/sweetalert2/sweetalert2.min.css">
		<!-- Toastr -->
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/toastr/toastr.min.css">
		<!-- DateRange css -->
		<!-- <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/daterange/daterange.css"> -->
		<!-- Step wizard css -->
		<link rel="stylesheet" href="<?php echo base_url();?>assets/css/stepwizard.css">
		<!-- ChartJS -->
		<script src="<?php echo base_url(); ?>assets/plugins/chart.js/Chart.min.js"></script>
		 
	</head>
	 
	<body dir="<?= $dir ?>">
	  <div class="page-wrapper">
		