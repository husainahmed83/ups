<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class Supplier extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library(['form_validation', 'session']);
		$this->load->database();
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model']);
		$this->lang->load('info', 'english');
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	public function index()
	{
		$data['title'] 			= $this->lang->line('suppliers');
		$data['activedrop'] 	= 'supp';
		$data['activemenu'] 	= 'allsupp';
		$data['suppliers'] 		= $this->global_model->RetreiveData('suppliers', ['warehouse_id' => $this->session->userdata('warehouseid')], 'supplier_id');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('suppliers/index');
		$this->load->view('inc/footer');
	}

	//DISPLAY NEW SUPPLIER PAGE
	public function create()
	{
		$data['title'] 		= $this->lang->line('new_supplier');
		$data['activedrop'] = 'supp';
		$data['activemenu'] = 'newsupp';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('suppliers/create');
		$this->load->view('inc/footer');
	}
 
	public function productcreate()
	{
		$data['title']          = $this->lang->line('new_product');
		$data['categories']     = $this->global_model->RetreiveData('product_categories', '', 'category_id');
		$data['sub_categories'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
		$data['units']          = $this->global_model->RetreiveData('measuring_units', '');
		$data['departments']    = $this->global_model->RetreiveData('department', '');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['clients']    	= $this->global_model->RetreiveData('clients', '');
		$data['suppliers']      = $this->global_model->RetreiveData('suppliers', ['warehouse_id' => $this->session->userdata('warehouseid'), 'status' => 1]); 
		$data['users'] 		    = $this->db->where('status', '1')->where_in('user_type', getCustomerTypeIds())->get('users')->result_array();
		$data['activedrop'] = 'supp';
		$data['activemenu'] = 'supplierproductlist';

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('suppliers/productcreate');
		$this->load->view('inc/footer');
	}
 
	public function storenew()
	{
 
		$barcode = $this->input->post('productBarcode');
		$existingBarcode = $this->db->get_where('supplier_product', ['barcode' => $barcode])->row();

		if ($existingBarcode) {
			echo json_encode(['success' => false, 'message' => 'Product barcode already exists!', 'field' => 'productBarcode']);
			return;
		}
 
		// Check if file upload is required
		$productFile = null;
		if (!empty($_FILES['productFile']['name'])) {
			 
				$fileName0   = $_FILES['productFile']['name'];
				$phrase      = substr(md5(uniqid(rand(), true)), 16, 16);
				$ext         = '.' . pathinfo($fileName0, PATHINFO_EXTENSION);
				$productFile = $phrase . $ext;
				$destination = 'uploads/products/' . $productFile;
				$filePath    = $_FILES['productFile']['tmp_name']; // Image file from form upload
				upload_to_gcp($filePath, $destination);
		}
		$description = trim($this->input->post('description'));
        if (empty($this->input->post('sku_part_number'))) {
            $sku_code = generateShortCode($description, $this->input->post('productName'));
		} else {
			$sku_code = $this->input->post('sku_part_number');
		}
		$data = [
			'barcode'          => $this->input->post('productBarcode'),
			'product_name'     => $this->input->post('productName'),
			'supplier_id'      => $this->input->post('supplierid'),
			'product_picture'  => $productFile,
			'category_id'      => $this->input->post('productCategory'),
			'sub_category_id'  => $this->input->post('productSubCategory'),
			'unit_id'          => $this->input->post('productUnit'),
			'warehouse_id'     => $this->session->userdata('warehouseid'),
			'description'      => $description,
			'sku_partnumber'   => $sku_code, 
			'quantity'         => $this->input->post('qty'),
			'storage_location' => $this->input->post('storagelocation'),
		];
		$insert = $this->db->insert('supplier_product', $data);
		if ($insert) {
			$response = ['success' => true, 'message' => 'Product added successfully', 'product_id' => $this->db->insert_id()];
		} else {
			$response = ['success' => false, 'message' => 'Failed to add product'];
		}
		echo json_encode($response);
	}
 
	//EDIT SUPPLIER PAGE
	public function edit()
	{
		$data['title'] = $this->lang->line('edit_supplier');
		$data['activedrop'] = 'supp';
		$data['activemenu'] = 'allsupp';
		$supplierId = $this->global_model->sanitizeString($this->input->post('suppliers_suppId'));
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['supplierRow'] = $this->global_model->RetreiveRow('suppliers', ['supplier_id' => $supplierId]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('suppliers/edit');
		$this->load->view('inc/footer');
	}

	//SAVE NEW SUPPLIER 
	public function saveSupplier()
	{
		$supp = array(
			'supplier_code'     => $this->global_model->sanitizeString($this->input->post('supplierCode')),
			'full_name'      	=> $this->global_model->sanitizeString($this->input->post('supplierName')),
			'register_number'   => $this->global_model->sanitizeString($this->input->post('supplierRegister')),
			'phone'      		=> $this->global_model->sanitizeString($this->input->post('supplierPhone')),
			'mobile'     		=> $this->global_model->sanitizeString($this->input->post('supplierMobile')),
			'address'    		=> $this->global_model->sanitizeString($this->input->post('supplierAddress')),
			'city'       		=> $this->global_model->sanitizeString($this->input->post('supplierCity')),
			'country'    		=> $this->global_model->sanitizeString($this->input->post('supplierCountry')),
			'email'      		=> $this->global_model->sanitizeString($this->input->post('supplierEmail')),
			'status'     		=> $this->global_model->sanitizeString($this->input->post('supplierStatus')),
			'warehouse_id'      => $this->session->userdata('warehouseid'),
			'created_datetime'  => date("Y-m-d h:i:s")
		);
		//inseert
		$this->db->insert('suppliers', $supp);
		$suppId = $this->db->insert_id();

		if ($suppId) {
			$this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('supplier_added_success') . '</div>');
			redirect('suppliers');
		} else {
			$this->session->set_flashdata('adderror', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('supplier_not_added_success') . '</div>');
			// to memorize the data already posted
			$this->session->set_flashdata('data', $supp);
			//redirect to the create form
			redirect('suppliers/new');
		}
	}

	//SAVE NEW SUPPLIER FROM NEW PRODUCT PAGE 
	public function saveNewSupplier()
	{
		$supp = array(
			'supplier_code'       => $this->global_model->sanitizeString($this->input->post('supplierCode')),
			'full_name'       => $this->global_model->sanitizeString($this->input->post('supplierName')),
			'register_number'   => $this->global_model->sanitizeString($this->input->post('supplierRegister')),
			'phone'      => $this->global_model->sanitizeString($this->input->post('supplierPhone')),
			'mobile'     => $this->global_model->sanitizeString($this->input->post('supplierMobile')),
			'address'    => $this->global_model->sanitizeString($this->input->post('supplierAddress')),
			'city'       => $this->global_model->sanitizeString($this->input->post('supplierCity')),
			'country'    => $this->global_model->sanitizeString($this->input->post('supplierCountry')),
			'email'      => $this->global_model->sanitizeString($this->input->post('supplierEmail')),
			'status'     => $this->global_model->sanitizeString($this->input->post('supplierStatus')),
			'warehouse_id' => $this->session->userdata('warehouseid'),
			'created_datetime'  => date("Y-m-d h:i:s")
		);
		//inseert
		$this->db->insert('suppliers', $supp);
		$result['rowId'] = $this->db->insert_id();

		echo json_encode($result);
	}

	//UPDATE EDITED SUPPLIER
	public function update()
	{
		$suppId = $this->global_model->sanitizeString($this->input->post('editSupplier_supplierId'));
		$supp = array(
			'supplier_code'     => $this->global_model->sanitizeString($this->input->post('editSupplier_supplierCode')),
			'full_name'      	=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierName')),
			'register_number'   => $this->global_model->sanitizeString($this->input->post('editSupplier_supplierRegister')),
			'phone'      		=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierPhone')),
			'mobile'     		=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierMobile')),
			'address'    		=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierAddress')),
			'city'       		=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierCity')),
			'country'    		=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierCountry')),
			'email'      		=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierEmail')),
			'status'     		=> $this->global_model->sanitizeString($this->input->post('editSupplier_supplierStatus'))
		);
		//update supplier 
		$this->db->where(['supplier_id' => $suppId])->update('suppliers', $supp);
		$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('supplier_updated_success') . '</div>');
		redirect('suppliers');
	}

	//ACTIVATE/DEACTIVATE SUPPLIER
	public function activationAction()
	{
		$supplierId = $this->global_model->sanitizeString($this->input->post('supplierId'));
		$currentStatus = $this->global_model->getItem('suppliers', 'supplier_id', $supplierId, 'status');
		if ($currentStatus == 0) {
			//if current status=0 ( deactivated ) => activate the supplier by changing status to 1
			$status = 1;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('activated');
		} else {
			//if current status=1 ( active ) => deactivate the supplier by changing status to 0
			$status = 0;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('deactivated');
		}
		$action = array(
			'status' => $status
		);
		$this->db->where(['supplier_id' => $supplierId])->update('suppliers', $action);

		$this->session->set_flashdata('supplierblocked', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('supplier_successfully') . $newaction . '</div>');
		$result = 'action';
		echo json_encode($result);
	}

	public function activationActionproduct()
	{
		$supplierId = $this->global_model->sanitizeString($this->input->post('supplierId'));
		$currentStatus = $this->global_model->getItem('supplier_product', 'id', $supplierId, 'status');
		if ($currentStatus == 0) {
			//if current status=0 ( deactivated ) => activate the supplier by changing status to 1
			$status = 1;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('activated');
		} else {
			//if current status=1 ( active ) => deactivate the supplier by changing status to 0
			$status = 0;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('deactivated');
		}
		$action = array(
			'status' => $status
		);
		$this->db->where(['id' => $supplierId])->update('supplier_product', $action);

		$this->session->set_flashdata('supplierblocked', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('supplier_successfully') . $newaction . '</div>');
		$result = 'action';
		echo json_encode($result);
	}

	public function productlist()
	{
		$data['title'] = $this->lang->line('products');
		$data['activedrop'] = 'supp';
		$data['activemenu'] = 'supplierproductlist';
		$data['products']       = $this->global_model->RetreiveData('supplier_product', 'warehouse_id = ' . $this->session->userdata('warehouseid'), 'id');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('suppliers/productlist');
		$this->load->view('inc/footer');
	}

	public function productedit($id)
	{
		if (!$this->global_model->itemExist('supplier_product', 'id', $id)) {
			$this->session->set_flashdata('prodnotexist', '<div class="alert alert-danger"> ' . $this->lang->line('product_not_exist') . '</div>');
			redirect('suppliers/productlist');
		} else {
			$data['activedrop'] = 'supp';
			$data['activemenu'] = 'supplierproductlist';
			$data['sub_categories'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
			$data['departments']    = $this->global_model->RetreiveData('department', '');
			$data['clients']    = $this->global_model->RetreiveData('clients', '');
			$data['users'] = $this->db->where('status', '1')->where_in('user_type', getCustomerTypeIds())->get('users')->result_array();
			$data['product'] = $this->db->where(['id' => $id])->get('supplier_product')->row();
			$data['title'] = $this->lang->line('edit_product');
			$data['categories'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');
			$data['units'] = $this->global_model->RetreiveData('measuring_units', '');
			$data['suppliers'] = $this->global_model->RetreiveData('suppliers', '');
			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('suppliers/editproduct');
			$this->load->view('inc/footer');
		}
	}

	public function updateproduct()
	{
		$response = ['success' => false, 'message' => ''];

        $sku_code = trim($this->input->post('description'))
            ? generateShortCode(trim($this->input->post('description')), $this->input->post('productName'))
			: $this->input->post('sku_part_number');
 
		$fileName = $this->input->post('edituserImageFile');
		$barcode = $this->input->post('productBarcode');
		$existingBarcode = $this->db
			->where('barcode', $barcode)
			->where('id !=', $this->input->post('insertedId'))
			->get('supplier_product')
			->row();

		if ($existingBarcode) {
			$response['message'] = 'Barcode already exists!';
			echo json_encode($response);
			return;
		}

		// File upload logic
		if (!empty($_FILES['edituserImageFile']['name'])) {
			// upload image in GCP
			$fileName0	 = $_FILES['edituserImageFile']['name'];
			$phrase      = substr(md5(uniqid(rand(), true)), 16, 16);
			$ext         = '.' . pathinfo($fileName0, PATHINFO_EXTENSION);
			$fileName    =  $phrase . $ext;
			$destination =  'uploads/pictures/products/' . $fileName;
			$filePath    = $_FILES['edituserImageFile']['tmp_name']; // Image file from form upload
			upload_to_gcp($filePath, $destination);
		}
 
		if (empty($fileName)) {
			$fileName = $this->input->post('old_image');
		}

		$data = array(
			'sku_partnumber' => $sku_code,
			'description' => $this->global_model->sanitizeString($this->input->post('description')),
			'quantity' => $this->global_model->sanitizeString($this->input->post('qty')),
			'storage_location' => $this->global_model->sanitizeString($this->input->post('storagelocation')), 
			'supplier_id' => $this->global_model->sanitizeString($this->input->post('supplierid')),
			'barcode' => $this->global_model->sanitizeString($this->input->post('productBarcode')),
			'product_name' => $this->global_model->sanitizeString($this->input->post('productName')),
			'category_id' => $this->global_model->sanitizeString($this->input->post('productCategory')),
			'sub_category_id' => $this->global_model->sanitizeString($this->input->post('productSubCategory')), 
			'unit_id' => $this->global_model->sanitizeString($this->input->post('productUnit')),
			'product_picture' => $fileName
		);
 
		$this->db->where('id', $this->input->post('insertedId'));
		$this->db->update('supplier_product', $data);

		if ($this->db->affected_rows() > 0) {
			$response['success'] = true;
			$response['message'] = 'Product updated successfully!';
		} else {
			$response['message'] = 'No changes made.';
		}

		echo json_encode($response);
	}
}
