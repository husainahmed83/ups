<?php
defined('BASEPATH') OR exit('No direct script access allowed');

 /*********************** ABOUT *****************************/
 /* This controller includes general functions used in all the script */
 
#[AllowDynamicProperties]
class Global_controller extends CI_Controller {
 
	function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->database();
		$this->load->model('users_model');
		$this->load->model('global_model');
		$this->load->model('product_model');
		$this->load->model('warehouse_model');
		$this->load->model('storage_model');
		$this->load->model('inventory_model');
		$this->lang->load('info','english');
	  
	}
	
	public function switchLang($language = "") {
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}
	
	//Load the options of a defined dropdown select
	public function loadSelect() {
		$tableName = $this->input->post('tableName');
		$data = $this->global_model->RetreiveData(strtolower($tableName), '');
		echo json_encode($data);
	 }
	  
	 //Load the options with conditions of a defined dropdown select
	public function loadSelectWithCondition() {
		$tableName = $this->input->post('tableName');
		$condition = $this->input->post('condition');
		$data = $this->global_model->RetreiveData(strtolower($tableName), $condition);
		echo json_encode($data);
	 }
	 
	 public function clearOldData() {
		$this->global_model->emptyTable('barcoding_packs');
		$this->global_model->emptyTable('barcoding_products');
		$this->global_model->emptyTable('barcoding_racks');
		$this->global_model->emptyTable('clientorders');
		$this->global_model->emptyTable('clientorder_details');
		$this->global_model->emptyTable('clients');
		$this->global_model->emptyTable('companysettings');
		$this->global_model->emptyTable('currencies');
		$this->global_model->emptyTable('deliveries');
		$this->global_model->emptyTable('delivery_details');
		$this->global_model->emptyTable('dimensions');
		$this->global_model->emptyTable('email_settings');
		$this->global_model->emptyTable('eoq_settings');
		$this->global_model->emptyTable('inventory');
		$this->global_model->emptyTable('inventory_adjustments');
		$this->global_model->emptyTable('inventory_settings');
		$this->global_model->emptyTable('inventory_tmp');
		$this->global_model->emptyTable('loadings');
		$this->global_model->emptyTable('loading_approve');
		$this->global_model->emptyTable('login_sessions');
		$this->global_model->emptyTable('measuring_units');
		$this->global_model->emptyTable('occupancy');
		$this->global_model->emptyTable('occupancy_tmp');
		$this->global_model->emptyTable('orders');
		$this->global_model->emptyTable('order_details');
		$this->global_model->emptyTable('packages');
		$this->global_model->emptyTable('package_details');
		$this->global_model->emptyTable('physical_inventories');
		$this->global_model->emptyTable('phys_inv_details');
		$this->global_model->emptyTable('po');
		$this->global_model->emptyTable('po_details');
		$this->global_model->emptyTable('price');
		$this->global_model->emptyTable('products');
		$this->global_model->emptyTable('product_categories');
		$this->global_model->emptyTable('product_qrcodes');   /*******/
		$this->global_model->emptyTable('product_qr_settings'); /*******/
		$this->global_model->emptyTable('product_rates');   
		$this->global_model->emptyTable('product_taxes'); // not using
		$this->global_model->emptyTable('receivings');
		$this->global_model->emptyTable('receiving_details');
		$this->global_model->emptyTable('returns');
		$this->global_model->emptyTable('return_details');
		$this->global_model->emptyTable('settings');
		$this->global_model->emptyTable('storage_area');
		$this->global_model->emptyTable('storage_racking');
		$this->global_model->emptyTable('storage_reallines');
		$this->global_model->emptyTable('suppliers');
		$this->global_model->emptyTable('transfers');
		$this->global_model->emptyTable('transfer_approved');
		$this->global_model->emptyTable('transfer_details');
		$this->global_model->emptyTable('transfer_received');
		$this->global_model->emptyTable('user_permissions');  /*******/
		$this->global_model->emptyTable('user_types');  /*******/
		$this->global_model->emptyTable('warehouses');
		$this->global_model->emptyTable('warehouse_access');  /*******/
		$this->global_model->emptyTable('warh_dimensions');
		$msg = 'dataempty';
		echo json_encode($msg);
		//echo $msg;
	 }
	  
	
 
}