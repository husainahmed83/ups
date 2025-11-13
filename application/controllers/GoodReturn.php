<?php
defined('BASEPATH') or exit('No direct script access allowed');
#[AllowDynamicProperties]
class GoodReturn extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->database();
		$this->load->library(['form_validation', 'session']);
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model', 'order_model', 'delivery_model', 'return_model']);
		$this->lang->load('info', 'english');
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	//LIST OF TRANSFER RETURNS
	public function transferReturns()
	{
		$data['title'] = $this->lang->line('transfer_returns');
		$data['activedrop'] = 'trret';
		$data['activemenu'] = 'alltrret';

		// Check if current user is super admin
		$currentUser = $this->global_model->getSingleRow('users', ['id' => $this->session->userdata('userid')], ['user_type']);

		$conditions = ['transfer_id <>' => 0];

		// Super admin can see all transfer returns, others only see returns from their warehouse
		if (!($currentUser && $currentUser->user_type == 1)) {
			$conditions['from_warehouse'] = $this->session->userdata('warehouseid');
		}

		$data['returns'] = $this->global_model->RetreiveOrderedData('returns', $conditions, 'id', 'desc');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/transferreturns', $data);
		$this->load->view('inc/footer');
	}

	//LIST OF TRANSFER RETURN REQUESTS
	public function transferReturnRequests()
	{
		$data['title'] = $this->lang->line('transfer_returns_request');
		$data['activedrop'] = 'trret';
		$data['activemenu'] = 'trretreq';

		// Check if current user is super admin
		$currentUser = $this->global_model->getSingleRow('users', ['id' => $this->session->userdata('userid')], ['user_type']);

		$conditions = ['transfer_id <>' => 0];

		// Super admin can see all transfer return requests, others only see requests for their warehouse
		if (!($currentUser && $currentUser->user_type == 1)) {
			$conditions['to_warehouse'] = $this->session->userdata('warehouseid');
		}

		$data['returns'] = $this->global_model->RetreiveOrderedData('returns', $conditions, 'id', 'desc');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/transferreturnrequest', $data);
		$this->load->view('inc/footer');
	}

	//LIST OF DELIVERY RETURNS
	public function deliveryReturns()
	{
		$data['title'] = $this->lang->line('delivery_returns');
		$data['activedrop'] = 'delret';
		$data['activemenu'] = 'alldelret';

		// Check if current user is super admin
		$currentUser = $this->global_model->getSingleRow('users', ['id' => $this->session->userdata('userid')], ['user_type']);

		$conditions = ['delivery_id <>' => 0];

		// Super admin can see all delivery returns, others only see returns from their warehouse
		if (!($currentUser && $currentUser->user_type == 1)) {
			$conditions['from_warehouse'] = $this->session->userdata('warehouseid');
		}

		$data['returns'] = $this->global_model->RetreiveOrderedData('returns', $conditions, 'id', 'desc');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/deliveryreturns', $data);
		$this->load->view('inc/footer');
	}

	//CREATE NEW TRANSFER RETURN
	public function createTransferReturn_new()
	{
		$data['title'] = $this->lang->line('new_transfer_return');
		$data['activedrop'] = 'trret';
		$data['activemenu'] = 'newtrret';

		if ($this->input->post()) {
			$transferCode = $this->global_model->sanitizeString($this->input->post('returnTransferCode'));

			// Check if user has transfer return creation permission
			$hasTransferReturnPermission = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 40);

			// If user has permission, they can create returns for transfers from any warehouse
			$warehouseCondition = $hasTransferReturnPermission ? '' : 'destination_id = ' . $this->session->userdata('warehouseid');

			$transferConditions = ['transfer_code' => $transferCode];
			if ($warehouseCondition) {
				$transferConditions['destination_id'] = $this->session->userdata('warehouseid');
			}

			$transferId = $this->global_model->getItemMultiConditions('transfers', $transferConditions, 'transfer_id');

			if ($transferId) {
				// check transfer's status

				// $this->db->from('returns');
				$this->db->from('return_details');
				$this->db->where(['transfer_id' => $transferId]);
				$this->db->where_in('status', [2]);
				$this->db->order_by('id', 'desc');
				$returns = $this->db->get()->row();

				if (!empty($returns)) {
					if ($returns->status == 3) {
						$data['errorTransferExist'] = '<i class="fa fa-exclamation-triangle"></i>' . $this->lang->line('return_request_already_completed');
						$data['transferDetails'] = NULL;
					} else if ($returns->status == 1) {
						$data['errorTransferExist'] = '<i class="fa fa-exclamation-triangle"></i>' . $this->lang->line('return_request_already_created');
						$data['transferDetails'] = NULL;
					}
				}

				// First, get product_ids already in return_details
				$this->db->select('product_id');
				$this->db->from('return_details');
				$this->db->where([
					'transfer_id' => $transferId,
					'status' => 1
				]);
				$returnedProducts = $this->db->get()->result_array();
				$returnedIds = array_column($returnedProducts, 'product_id');

				// Now get transfer_details excluding those products
				$this->db->from('transfer_received');
				$this->db->where('transfer_id', $transferId);

				if (!empty($returnedIds)) {
					$this->db->where_not_in('product_id', $returnedIds);
				}

				$data['transferDetails'] = $transferDetails = $this->db->get()->result();

				if ($this->global_model->getItem('transfers', 'transfer_id', $transferId, 'received_endside') == 1) {

					$data['transferRow'] = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
					$data['transferDetails'] = $transferDetails;
					$data['category'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');
					$data['subCategory'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
					$data['department'] = $this->global_model->RetreiveData('department', '');
				} else {
					$data['transferDetails'] = NULL;
				}
			} else {
				$data['transferDetails'] = NULL;
				$data['errorTransferExist'] = '<i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('code_entered_not_exist');
			}
		}
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/createTransferReturn');
		$this->load->view('inc/footer');
	}

	//CREATE NEW TRANSFER RETURN
	public function createTransferReturn()
	{
		$data['title'] = $this->lang->line('new_transfer_return');
		$data['activedrop'] = 'trret';
		$data['activemenu'] = 'newtrret';

		if ($this->input->post()) {
			$transferCode = $this->global_model->sanitizeString($this->input->post('returnTransferCode'));
			$transferId = $this->global_model->getItemMultiConditions('transfers', ['transfer_code' => $transferCode, 'destination_id' => $this->session->userdata('warehouseid')], 'transfer_id');

			if ($transferId) {
				// First, get product_ids already in return_details with status 1 or 3 (requested or stocked)
$this->db->select('product_id, status');
$this->db->from('return_details');
$this->db->where('transfer_id', $transferId);
$this->db->where_in('status', [1, 3]);  // exclude these
$returnedProducts = $this->db->get()->result_array();

$returnedIds = array_column($returnedProducts, 'product_id');

// Now get transfer_details excluding those products
$this->db->from('transfer_received');
$this->db->where('transfer_id', $transferId);

if (!empty($returnedIds)) {
    $this->db->where_not_in('product_id', $returnedIds);
}

$transferDetails = $this->db->get()->result();

// Final check: if only rejected (2) exists, allow it
if (empty($transferDetails)) {
    $this->db->select('rd.product_id, rd.status');
    $this->db->from('return_details rd');
    $this->db->where('rd.transfer_id', $transferId);
    $this->db->where('rd.status', 2); // rejected
    $rejectedProducts = $this->db->get()->result();

    if (!empty($rejectedProducts)) {
        // fetch those rejected product details from transfer_received
        $this->db->from('transfer_received');
        $this->db->where('transfer_id', $transferId);
        $this->db->where_in('product_id', array_column($rejectedProducts, 'product_id'));
        $transferDetails = $this->db->get()->result();
    }
}

// Assign to data
if (empty($transferDetails)) {
    $data['errorTransferExist'] = '<i class="fa fa-exclamation-triangle"></i>' . $this->lang->line('return_request_already_created');
    $data['transferDetails'] = NULL;
} else {
    if ($this->global_model->getItem('transfers', 'transfer_id', $transferId, 'received_endside') == 1) {
        $data['transferRow'] = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
        $data['transferDetails'] = $transferDetails;
        $data['category'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');
        $data['subCategory'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
        $data['department'] = $this->global_model->RetreiveData('department', '');
    } else {
        $data['transferDetails'] = NULL;
    }
}

			} else {
				$data['transferDetails'] = NULL;
				$data['errorTransferExist'] = '<i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('code_entered_not_exist');
			}
		}
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/createTransferReturn');
		$this->load->view('inc/footer');
	}

	//CREATE NEW DELIVERY RETURN
	public function createDeliveryReturn()
	{
		$data['title'] = $this->lang->line('new_delivery_return');
		$data['activedrop'] = 'delret';
		$data['activemenu'] = 'newdelret';
		if ($this->input->post()) {

			$deliveryCode = $this->global_model->sanitizeString($this->input->post('returnDeliveryCode'));

			// Check if user has delivery return creation permission
			$hasDeliveryReturnPermission = $this->global_model->hasTaskAccess($this->session->userdata('userid'), 41);

			// If user has permission, they can create returns for deliveries from any warehouse
			$warehouseCondition = $hasDeliveryReturnPermission ? '' : 'warehouse_id = ' . $this->session->userdata('warehouseid');

			$orderConditions = ['order_code' => $deliveryCode];
			if ($warehouseCondition) {
				$orderConditions['warehouse_id'] = $this->session->userdata('warehouseid');
			}

			$getOrderId = $this->global_model->getItemMultiConditions('clientorders', $orderConditions, 'order_id');

			$deliveryConditions = ['client_order' => $getOrderId];
			if ($warehouseCondition) {
				$deliveryConditions['warehouse_id'] = $this->session->userdata('warehouseid');
			}

			$deliveryId   = $this->global_model->getItemMultiConditions('deliveries', $deliveryConditions, 'delivery_id');

			if ($this->global_model->itemExist('deliveries', 'delivery_id', $deliveryId)) {

				$data['orderRow'] = $this->global_model->RetreiveRow('clientorders', ['order_id' => $getOrderId]);
				$data['deliveryRow'] = $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $deliveryId]);
				$data['category'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');
				$data['subCategory'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
				$data['department'] = $this->global_model->RetreiveData('department', '', 'department_id');

				//=====
				// First, get product_ids already in return_details
				$this->db->select('product_id');
				$this->db->from('return_details');
				$this->db->where(['delivery_id' => $deliveryId, 'status' => 1]);
				$returnedProducts = $this->db->get()->result_array();
				$returnedIds = array_column($returnedProducts, 'product_id');

				// Now get transfer_details excluding those products
				$this->db->from('delivery_details');
				$this->db->where('delivery_id', $deliveryId);

				if (!empty($returnedIds)) {
					$this->db->where_not_in('product_id', $returnedIds);
				}

				$data['deliveryDetails'] = $deliveryDetails = $this->db->get()->result();

				// check if return request already made 
				if (empty($deliveryDetails)) {
					$data['errorDeliveryExist'] = '<i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('return_request_already_created');
					$data['deliveryDetails'] = NULL;
				} else {

					// check if order is delivered
					if ($this->global_model->getItem('deliveries', 'delivery_id', $deliveryId, 'delivered') == 1) {
						$data['deliveryDetails'] = $deliveryDetails;
					} else {
						$data['deliveryDetails'] = NULL;
					}
				}
			} else {
				$data['errorDeliveryExist'] = '<i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('code_entered_not_exist');
			}
		}
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/createDeliveryReturn');
		$this->load->view('inc/footer');
	}

	//SAVE TRANSFER RETURN 
	public function saveTransferReturn()
	{
		$transfer_id = $this->global_model->sanitizeString($this->input->post('returnTransferTrId'));
		$transferDetails = $this->global_model->RetreiveRow('transfer_received', ['transfer_id' => $transfer_id]);

		// validation to check if transferred product has qty or not
		if (!empty($transferDetails)) {

			foreach ($this->input->post("trPrId") as $key => $val) {

				$returnQty = (int)$this->input->post('returnedQty')[$key];

				if ($returnQty > 0) {

					// fetch transfer details for this product
					$getData = $this->global_model->RetreiveRow('transfer_received', [
						'transfer_id' => $transfer_id,
						'product_id'  => $val
					]);

					if ($getData) {
						$newPrId = $getData->new_product_id;

						// check current stock in warehouse
						$getProductCurrentQty = productInventory($newPrId, $this->session->userdata('warehouseid'));

						// ✅ Validation: returned qty should not exceed current stock
						if ($returnQty > $getProductCurrentQty) {
							$this->session->set_flashdata(
								'addReturnError',
								'<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' .
									$this->lang->line("return_not_added_due_to_insufficient_qty") .
									'</div>'
							);
							redirect('transfers/returns/new');
						}
					}
				}
			}
		}

		// Check if a transfer Id is already provided
		if ($transfer_id) {
			//insert return
			$return = array(
				'delivery_id' => 0,
				'transfer_id' => $transfer_id,
				'return_code' => $this->global_model->sanitizeString($this->input->post('returnTransferRetCode')),
				'return_date' => $this->global_model->sanitizeString($this->input->post('returnTransferRetDate')),
				'return_reference' => $this->global_model->sanitizeString($this->input->post('returnTransferRetReference')),
				'from_warehouse' => $this->global_model->sanitizeString($this->input->post('retTransferWarhFrom')),
				'from_client' => 0,
				'to_warehouse' => $this->global_model->sanitizeString($this->input->post('retTransferWarhTo')),
				'agent_id' => $this->session->userdata('userid')
			);

			$this->db->insert('returns', $return);
			$return_id = $this->db->insert_id();

			if ($return_id) {
				//after adding return, we have to add its details
				$result = array();
				foreach ($this->input->post("trPrId") as $key => $val) {
					if (($this->input->post('returnedQty')[$key]) > 0) {
						$result[] = array(
							'return_id' => $return_id,
							'warehouse_id'  => $this->global_model->sanitizeString($this->input->post('retTransferWarhTo')),
							'product_id' => $oldPid = $this->input->post('trPrId')[$key],
							'category_id' => $this->input->post('category_id')[$key],
							'sub_category_id' => $this->input->post('sub_category_id')[$key],
							'qty_returned' => $this->input->post('returnedQty')[$key],
							'return_reason' => $this->input->post('returnReason')[$key],
							'total_qty' => $this->input->post('transferredQty')[$key],
							'department_id' => $this->input->post('department_id')[$key],
							'transfer_id' => $transfer_id,
						);

						// Build the update array for category, sub-category, and department
						$action = [
							'category_id'     => $this->input->post('category_id')[$key],
							'sub_category_id' => $this->input->post('sub_category_id')[$key],
							'department_id'   => $this->input->post('department_id')[$key],
						];

						// Sanitize product ID
						$transferResult = $this->global_model->RetreiveRow('transfer_received', ['transfer_id' => $transfer_id, 'product_id' => $oldPid]);
						$product_id = $transferResult->new_product_id;

						// Update the product record
						$this->db->where('product_id', $product_id)->update('products', $action);

						// insert in inventory temp
						$tmp_inv[] = array(
							'dateinventory' => date("Y-m-d"),
							'out_inv' => $this->input->post('returnedQty')[$key],
							'product_id' => $product_id,
							'warehouse_id' => $transferResult->to_warehouse,
							'return_id' => $return_id,
							'lot' => $this->global_model->sanitizeString($this->input->post('returnTransferRetCode')),
							'user_id' => $this->session->userdata('userid')
						);
					}
				}

				if (!empty($tmp_inv)) {
					$this->db->insert_batch('inventory_tmp', $tmp_inv);
				}

				$this->db->insert_batch('return_details', $result);
				$filledIn = TRUE;

				if ($filledIn == TRUE) {
					//if all data , return + return details are provided ==> add success
					$this->session->set_flashdata('addReturnSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("return_added_success") . '</div>');
					redirect('transfers/returns');
				} else {
					//if return return added but details (products & qties) are not added ==> add warning
					$this->session->set_flashdata('addReturnWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_added_without_details") . '</div>');
					redirect('transfers/returns');
				}
			} else {
				//if nothing was provided ==> add error
				$this->session->set_flashdata('addReturnError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_not_added") . '</div>');
				redirect('transfers/returns/new');
			}
		} else {
			//if, for any reason, transfer id was provided ==> alert message
			$this->session->set_flashdata('addReturnError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_not_added") . '</div>');
			redirect('transfers/returns/new');
		}
	}

	//SAVE DELIVERY RETURN 
	public function saveDeliveryReturn()
	{
		// Check if a delivery Id is already provided
		if ($this->global_model->sanitizeString($this->input->post('returnDelivId'))) {
			// insert return
			$return = array(
				'delivery_id'      => $this->global_model->sanitizeString($this->input->post('returnDelivId')),
				'transfer_id'      => 0,
				'return_code'      => $this->global_model->sanitizeString($this->input->post('returnDeliveryRetCode')),
				'return_date' 	   => $this->global_model->sanitizeString($this->input->post('returnDeliveryRetDate')),
				'return_reference' => $this->global_model->sanitizeString($this->input->post('returnDeliveryRetReference')),
				'from_warehouse'   => 0,
				'from_client'      => $this->global_model->sanitizeString($this->input->post('retDelivCustomer')),
				'to_warehouse'     => $this->global_model->sanitizeString($this->input->post('retDelivWarehouse')),
				'agent_id' 		   => $this->session->userdata('userid')
			);

			$this->db->insert('returns', $return);
			$return_id = $this->db->insert_id();
			if ($return_id) {
				// after adding return, we have to add its details
				$result = array();
				foreach ($this->input->post("delivPrId") as $key => $val) {

					if ($this->input->post('returnedQty')[$key] > 0) {
						$result[] = array(
							'return_id' => $return_id,
							'warehouse_id' => $this->global_model->sanitizeString($this->input->post('retDelivWarehouse')),
							'product_id' => $this->input->post('delivPrId')[$key],
							'qty_returned' => $this->input->post('returnedQty')[$key],
							'return_reason' => $this->input->post('returnReason')[$key],
							'category_id' => $this->input->post('category_id')[$key],
							'sub_category_id' => $this->input->post('sub_category_id')[$key],
							'department_id' => $this->input->post('department_id')[$key],
							'total_qty' => $this->input->post('deliveredQty')[$key],
							'delivery_id' => $this->global_model->sanitizeString($this->input->post('returnDelivId')),
						);

						// Build the update array for category, sub-category, and department
						$action = [
							'category_id'     => $this->input->post('category_id')[$key],
							'sub_category_id' => $this->input->post('sub_category_id')[$key],
							'department_id'   => $this->input->post('department_id')[$key],
						];

						// Sanitize product ID
						$product_id = $this->global_model->sanitizeString($this->input->post('delivPrId')[$key]);

						// Update the product record
						$this->db->where('product_id', $product_id)->update('products', $action);
					}
				}

				$this->db->insert_batch('return_details', $result);

				$filledIn = TRUE;

				if ($filledIn == TRUE) {
					//if all data , return + return details are provided ==> add success
					$this->session->set_flashdata('addReturnSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("return_added_success") . '</div>');
					redirect('deliveries/returns/requests');
				} else {
					//if return return added but details (products & qties) are not added ==> add warning
					$this->session->set_flashdata('addReturnWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_added_without_details") . '</div>');
					redirect('deliveries/returns/requests');
				}
			} else {
				//if nothing was provided ==> add error
				$this->session->set_flashdata('addReturnError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_not_added") . '</div>');
				redirect('deliveries/returns/new');
			}
		} else {
			//if, for any reason, transfer id was provided ==> alert message
			$this->session->set_flashdata('addReturnError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_not_added") . '</div>');
			redirect('deliveries/returns/new');
		}
	}

	//LIST OF DELIVERY RETURN REQUESTS
	public function deliveryReturnRequests()
	{
		$data['title'] = $this->lang->line('delivery_returns_request');
		$data['activedrop'] = 'delret';
		$data['activemenu'] = 'delretreq';

		// Check if current user is super admin
		$currentUser = $this->global_model->getSingleRow('users', ['id' => $this->session->userdata('userid')], ['user_type']);

		$this->db->select('r.*,
                   u.fullName AS clientName,
                   d.delivery_code,
                   d.client_order,
                   co.order_code');
		$this->db->from('returns r');
		$this->db->join('users u', 'u.id = r.from_client', 'left');
		$this->db->join('deliveries d', 'd.delivery_id = r.delivery_id', 'left');
		$this->db->join('clientorders co', 'co.order_id = d.client_order', 'left');
		$this->db->where('r.delivery_id <>', 0);

		// Super admin can see all delivery return requests, others only see requests for their warehouse
		if (!($currentUser && $currentUser->user_type == 1)) {
			$this->db->where('r.to_warehouse', $this->session->userdata('warehouseid'));
		}

		$this->db->order_by('r.id', 'DESC');

		$data['returns'] = $this->db->get()->result();

		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/deliveryreturnrequest', $data);
		$this->load->view('inc/footer');
	}

	public function transferViewReturnRequests()
	{
		$data['title']      = $this->lang->line('transfer_return_request-details');
		$data['activedrop'] = 'trret';
		$data['activemenu'] = 'trretreq';

		$returnId = $this->global_model->sanitizeString($this->input->post('requestId'));
		$transferId = $this->global_model->getItemMultiConditions('returns', ['id' => $returnId], 'transfer_id');

		$data['transferRow'] = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
		$data['transferDetails'] = $this->global_model->RetreiveData('return_details', ['return_id' => $returnId]);
		$data['returnDetails'] = $this->global_model->RetreiveRow('returns', ['id' => $returnId]);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/transferViewReturnRequests', $data);
		$this->load->view('inc/footer');
	}

	public function deliveryViewReturnRequests()
	{
		$returnId = $this->global_model->sanitizeString($this->input->post('requestId'));
		$deliveryId = $this->global_model->getItemMultiConditions('returns', ['id' => $returnId], 'delivery_id');

		$data['title'] = $this->lang->line('transfer_return_request-details');
		$data['activedrop'] = 'delret';
		$data['activemenu'] = 'delretreq';
		$data['deliveryRow'] =  $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $deliveryId]);
		$data['returnDetails'] =  $this->global_model->RetreiveRow('returns', ['id' => $returnId]);
		$data['deliveryDetails'] =  $this->global_model->RetreiveData('return_details', ['return_id' => $returnId]);
		$data['applicationRow'] =  $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('returns/deliveryViewReturnRequests', $data);
		$this->load->view('inc/footer');
	}

	public function request_update()
	{
		$returnId = $this->global_model->sanitizeString($this->input->post('requestId'));
		$delivery_id = $this->global_model->sanitizeString($this->input->post('returnDelivId'));
		$status_request = $this->input->post('status_request'); // array type value will come

		if ($status_request[0] == 'accept') {
			$result = $this->global_model->RetreiveData('return_details', ['return_id' => $returnId]);

			// Process the query results for deliveries  // reverse entry for inventory
			if (!empty($result)) {
				foreach ($result as $val) {

					if ($val->qty_returned != 0) {

						$inv[] = array(
							'dateinventory' => date("Y-m-d"),
							'inn' => $val->qty_returned,
							'product_id' => $val->product_id,
							'warehouse_id' => $val->warehouse_id,
							'delivery_id' => $delivery_id,
							'lot' => $this->input->post('returnDeliveryRetReference'),
							'return_id' => $returnId,
							'user_id' => $this->session->userdata('userid')
						);
					}
					if (!empty($inv)) {
						$this->db->insert_batch('inventory', $inv);
					}
				}
			}

			// if accepted =====
			$action = array('status' => '3');
			$this->db->where(['id' => $returnId])->update('returns', $action);
			$this->db->where(['return_id' => $returnId])->update('return_details', $action);
		} else {

			// if rejected =====
			$reason = $this->global_model->sanitizeString($this->input->post('reason'));

			$action = array('status' => '2', 'reason' => $reason);
			$this->db->where(['id' => $returnId])->update('returns', $action);

			$action1 = array('status' => '2', 'return_reason' => $reason);
			$this->db->where(['return_id' => $returnId])->update('return_details', $action1);

			$this->session->set_flashdata('request_rejected', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_request_rejected") . '</div>');
			redirect('deliveries/returns/requests');
		}

		$filledIn = TRUE;
		if ($filledIn == TRUE) {
			// if all data, return + return details are provided ==> add success
			$this->session->set_flashdata('addReturnSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("restocked_successfully") . '</div>');
			redirect('deliveries/returns/requests');
		} else {

			// if return return added but details (products & qties) are not added ==> add warning
			$this->session->set_flashdata('addReturnWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_added_without_details") . '</div>');
			redirect('deliveries/returns/requests');
		}
	}

	public function transfer_request_update()
	{
		$returnId = $this->global_model->sanitizeString($this->input->post('requestId'));
		$transfer_id = $this->global_model->sanitizeString($this->input->post('returnTransferTrId'));
		$status_request = $this->input->post('status_request'); // array type value will come

		// if got accepted or rejected need to be removed from temp inv
		$this->db->delete('inventory_tmp', array('return_id' => $returnId));

		if ($status_request[0] == 'accept') {
			$result = $this->global_model->RetreiveData('return_details', ['return_id' => $returnId, 'status' => 1]);

			// Process the query results for deliveries  // reverse entry for inventory
			if (!empty($result)) {
				foreach ($result as $val) {

					// get stock transfer data
					$transferResult = $this->global_model->RetreiveRow('transfer_received', ['transfer_id' => $val->transfer_id, 'product_id' => $val->product_id]);
 
					// if all the stock is returned we delete the inventory
					if ($val->qty_returned == $transferResult->qty_appr) {

						// remove from inventory
						$this->db->delete('inventory', ['transfer_id' => $transfer_id, 'product_id' => $transferResult->new_product_id]);
						$this->db->delete('inventory', ['transfer_id' => $transfer_id, 'product_id' => $val->product_id]);

					} else {
						if ($transferResult->qty_appr > $val->qty_returned) {

							// update the qty for new product & old product
							$this->db->where(['transfer_id' => $transfer_id, 'product_id' => $transferResult->new_product_id])->update('inventory', ['out_inv' => ($val->qty_returned)]);

							$this->db->where(['transfer_id' => $transfer_id, 'product_id' => $val->product_id])->update('inventory', ['inn' => ($val->qty_returned)]);
						}
					}
				}

				if (!empty($inv)) {
					$this->db->insert_batch('inventory', $inv);
				}
			}
			// if accepted =====
			$action = array('status' => '3');
			$this->db->where(['id' => $returnId])->update('returns', $action);
			$this->db->where(['return_id' => $returnId])->update('return_details', $action);
		} else {
			// if rejected =====
			$reason = $this->global_model->sanitizeString($this->input->post('reason'));
			$action = array('status' => '2', 'reason' => $reason);
			$this->db->where(['id' => $returnId])->update('returns', $action);

			$action1 = array('status' => '2', 'return_reason' => $reason);
			$this->db->where(['return_id' => $returnId])->update('return_details', $action1);

			$this->session->set_flashdata('request_rejected', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_request_rejected") . '</div>');
			redirect('transfers/returns/requests');
		}

		$filledIn = TRUE;

		if ($filledIn == TRUE) {

			// if all data, return + return details are provided ==> add success
			$this->session->set_flashdata('addReturnSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("restocked_successfully") . '</div>');
			redirect('transfers/returns/requests');
		} else {

			// if return return added but details (products & qties) are not added ==> add warning
			$this->session->set_flashdata('addReturnWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("return_added_without_details") . '</div>');
			redirect('transfers/returns/requests');
		}
	}

	// View all departments
	public function department_view()
	{
		$departments = $this->db->get('department')->result();

		echo "<ul>";
		foreach ($departments as $dept) {
			echo "<li>";
			echo $dept->department_id . " - " . $dept->department_name;
			echo ' <a href="' . site_url('goodReturn/delete_department/' . $dept->department_id) . '" onclick="return confirm(\'Delete this department?\')">Delete</a>';
			echo "</li>";
		}
		echo "</ul>";
	}

	// Delete department
	public function delete_department($id)
	{
		$this->db->delete('department', ['department_id' => $id]);
		redirect('goodReturn/department_view');
	}
}
