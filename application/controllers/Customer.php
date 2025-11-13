<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
#[AllowDynamicProperties]
class Customer extends CI_Controller {
 
	function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->library(['form_validation', 'session']);
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model']);
		$this->lang->load('info','english');
		$this->load->database();

		// Fetch orders for the authenticated user  == $user->id
        $this->user_id      =  $user = $this->session->userdata('userid');
        $this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user, 'warehouse_id');
	}
	
	public function switchLang($language = "") {
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}
	
	public function index(){
		
		$data['title'] = $this->lang->line('customers');
		$data['activedrop'] = 'cust';
		$data['activemenu'] = 'allcust';
		$data['customers'] = $this->global_model->RetreiveData('clients','');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header',$data);
		$this->load->view('inc/topheader',$data);
		$this->load->view('inc/sidebar');
		$this->load->view('customers/index');
		$this->load->view('inc/footer');
	}
	
	//DISPLAY NEW CUSTOMER PAGE
	public function create(){
		
		$data['title'] = $this->lang->line('new_customer');
		$data['activedrop'] = 'cust';
		$data['activemenu'] = 'newcust';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header',$data);
		$this->load->view('inc/topheader',$data);
		$this->load->view('inc/sidebar');
		$this->load->view('customers/create');
		$this->load->view('inc/footer');
	}
	
	//EDIT CUSTOMER PAGE
	public function edit(){
		
		$data['title'] = $this->lang->line('edit_customer');
		$customerId = $this->global_model->sanitizeString($this->input->post('customers_custId'));
		$data['customerRow'] = $this->global_model->RetreiveRow('clients', ['client_id' => $customerId]);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header',$data);
		$this->load->view('inc/topheader',$data);
		$this->load->view('inc/sidebar');
		$this->load->view('customers/edit');
		$this->load->view('inc/footer');
	}
	
	//SAVE NEW CUSTOMER 
	public function saveCustomer()
	{
        $cust = array (
			'client_code'     	=> $this->global_model->sanitizeString($this->input->post('customerCode')),
			'full_name'      	=> $this->global_model->sanitizeString($this->input->post('customerName')),
			'business_title'   	=> $this->global_model->sanitizeString($this->input->post('customerBusiness')),
			'tax'      			=> $this->global_model->sanitizeString($this->input->post('customerTax')),
			'phone'      		=> $this->global_model->sanitizeString($this->input->post('customerPhone')),
			'mobile'     		=> $this->global_model->sanitizeString($this->input->post('customerMobile')),
			'address'    		=> $this->global_model->sanitizeString($this->input->post('customerAddress')),
			'city'       		=> $this->global_model->sanitizeString($this->input->post('customerCity')),
			'country'    		=> $this->global_model->sanitizeString($this->input->post('customerCountry')),
			'email'      		=> $this->global_model->sanitizeString($this->input->post('customerEmail')),
			'price_level'     	=> $this->global_model->sanitizeString($this->input->post('customerPriceLevel')),
			'status'     		=> $this->global_model->sanitizeString($this->input->post('customerStatus'))
        );
		//inseert
        $this->db->insert('clients', $cust);
		$custId = $this->db->insert_id();

		if($custId) {
			$this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> '.$this->lang->line('customer_added_success').'</div>');
			redirect('customers');
		} else {
			$this->session->set_flashdata('adderror', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> '.$this->lang->line('customer_not_added_success').'</div>');
			// to memorize the data already posted
			$this->session->set_flashdata('data',$cust);
			//redirect to the create form
			redirect('customers/new');
		}
	}
	 
	//UPDATE EDITED CUSTOMER
	public function update()
	{
		$custId = $this->global_model->sanitizeString($this->input->post('editCustomer_customerId'));
		$cust = array (
				'client_code'     	=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerCode')),
				'full_name'      	=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerName')),
				'business_title'   	=> $this->global_model->sanitizeString($this->input->post('editCustomer_businessTitle')),
				'tax'      			=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerTax')),
				'phone'      		=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerPhone')),
				'mobile'     		=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerMobile')),
				'address'    		=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerAddress')),
				'city'       		=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerCity')),
				'country'    		=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerCountry')),
				'email'      		=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerEmail')),
				'price_level'      	=> $this->global_model->sanitizeString($this->input->post('editCustomer_priceLevel')),
				'status'     		=> $this->global_model->sanitizeString($this->input->post('editCustomer_customerStatus'))
		);
	  
		//update supplier 
		$this->db->where(['client_id' => $custId])->update('clients', $cust);
		$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> '.$this->lang->line('customer_updated_success').'</div>'); 
      redirect('customers');
	}
	
	//ACTIVATE/DEACTIVATE CUSTOMER
	public function activationAction() {
		$custId = $this->global_model->sanitizeString($this->input->post('custId'));
		$currentStatus = $this->global_model->getItem('clients', 'client_id', $custId, 'status');
		if($currentStatus==0){
			//if current status=0 ( deactivated ) => activate the customer by changing status to 1
			$status = 1; 
			$newaction = $this->lang->line('activated');
		} else {
			//if current status=1 ( active ) => deactivate the customer by changing status to 0
			$status = 0;
			$newaction = $this->lang->line('deactivated');
		}
		$action = array (
			'status' => $status
		);
		$this->db->where(['client_id' => $custId])->update('clients', $action);	
		$this->session->set_flashdata('customerblocked', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> '.$this->lang->line('customer_successfully').$newaction.'</div>'); 
		$result = 'action';
		echo json_encode($result);
	}
	 
	public function getClientShippingAddress() {
		$custId = $this->global_model->sanitizeString($this->input->post('custId'));
	
		$this->db->select('product_id, product_name, product_barcode');
		$this->db->from('products');
		$this->db->order_by('product_id', 'DESC');
		$this->db->where('client_id', $custId);
		$query = $this->db->get();
		$products = $query->result();

		echo json_encode($products);
	}
	 
	public function customerNewRole()
	{
		$data['activedrop'] = 'users';
		$data['activemenu'] = 'roles';
		$data['title'] = $this->lang->line('user_roles');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]); 
		$data['modules'] = $this->global_model->RetreiveData('application_modules',['status' => 1, 'for_customer'=>1]); 
		
		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/new_customer_roles', $data);
		$this->load->view('inc/footer');
	}
	
    // ADD Customer PERMISSION
	public function saveCustomerNewRole()
	{
		// Fetch and sanitize inputs
		$userTypeName = trim($this->input->post('newUserTypeName'));
		$userTypeDescription = trim($this->input->post('newUserTypeDescription'));
		$taskIds = $this->input->post('task_id'); // Should be an array

		// Log the raw POST data (for debugging)
		log_message('debug', 'saveCustomerNewRole POST: ' . print_r($_POST, true));

		// Strict validation
		if (
			empty($userTypeName) ||
			!is_array($taskIds) ||
			count(array_filter($taskIds)) === 0
		) {
			$this->session->set_flashdata('error', 'Role name and at least one permission are required.');
			redirect('customer/type/new');
			exit;
		}

		// Convert task_id array to comma-separated string
		$taskIdString = implode(',', array_unique(array_filter($taskIds)));

		// Prepare insert data
		$userTypeData = [
			'user_type'        => $userTypeName,
			'type_description' => $userTypeDescription,
			'is_custom_role'   => 1,
			'status'           => 1,
			'role_permissions' => $taskIdString,
			'created_at'       => date('Y-m-d H:i:s'),
			'created_by' => $this->user_id
		];

		// Log the insert data
		log_message('debug', 'Prepared user type data: ' . print_r($userTypeData, true));

		// Insert into database
		if ($this->db->insert('user_types', $userTypeData)) {
			$this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('new_customer_role_added_success') . '</div>');
		} else {
			log_message('error', 'Insert failed. Query: ' . $this->db->last_query());
			$this->session->set_flashdata('error', 'Error while saving the new role. Please try again.');
		}

		redirect('users/types');
		exit;
	}
 
	public function isRoleNameExists($roleName)
    {
        $this->db->from('user_types');
        $this->db->where('user_type', $roleName);
        $this->db->where('is_custom_role', 1); 
        $exists =  $this->db->count_all_results() > 0;
        echo json_encode(['exists' => $exists]);
    }
 
	public function editcustomerRole($id)
	{
		$data['activedrop'] = 'users';
		$data['activemenu'] = 'roles';
		$data['title'] = $this->lang->line('user_roles');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]); 
		$data['modules'] = $this->global_model->RetreiveData('application_modules',['status' => 1, 'for_customer'=>1]); 
		$data['role_details'] = $this->global_model->RetreiveRow('user_types',['id' => $id]); 
		   
		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/edit_customer_roles', $data);
		$this->load->view('inc/footer');
	}
   
	public function updateCustomerRole($id = null)
	{
		// Validate role ID
		if (empty($id) || !is_numeric($id)) {
			show_error('Invalid role ID provided', 400);
		}

		// Fetch and sanitize inputs
		$userTypeName        = trim($this->input->post('newUserTypeName'));
		$userTypeDescription = trim($this->input->post('newUserTypeDescription'));
		$taskIds             = $this->input->post('task_id'); // Should be an array
 
		// Strict validation
		if (
			empty($userTypeName) ||
			!is_array($taskIds) ||
			count(array_filter($taskIds)) === 0
		) {
			$this->session->set_flashdata('error', 'Role name and at least one permission are required.');
			redirect('customer/type/edit/' . $id);
			exit;
		}

		// Convert task_id array to comma-separated string
		$taskIdString = implode(',', array_unique(array_filter($taskIds)));

		// Prepare update data
		$userTypeData = [
			'user_type'        => $userTypeName,
			'type_description' => $userTypeDescription,
			'role_permissions' => $taskIdString, 
		];
  
		// Update in the database
		$this->db->where('id', $id);
		if ($this->db->update('user_types', $userTypeData)) {
			$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Role updated successfully.</div>');
		} else {
			log_message('error', 'Update failed. Query: ' . $this->db->last_query());
			$this->session->set_flashdata('error', 'Error while updating the role. Please try again.');
		}

		redirect('users/types');
		exit;
	}

}