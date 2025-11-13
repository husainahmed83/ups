<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class TransferController extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library(['form_validation', 'session']);
		$this->load->database();
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model', 'transfer_model']);
		$this->lang->load('info', 'english');
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	//LIST OF TRANSFERS ISSUED
	public function transferOrders()
	{
		$data['title']          = $this->lang->line('transfers_orders');
		$data['activedrop']     = 'trans';
		$data['activemenu']     = 'sent';
		$data['transfers']      = $this->global_model->RetreiveOrderedData('transfers', ['warehouse_id' => $this->session->userdata('warehouseid')], 'transfer_id', 'desc'); 
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('transfers/transferOrders');
		$this->load->view('inc/footer');
	}

	//CREATE NEW TRANSFER ORDER
	public function create()
	{
		$warehouse_id 			  = $this->session->userdata('warehouseid');
		$data['title']            = $this->lang->line('new_transfer_order');
		$data['activedrop']       = 'trans';
		$data['activemenu']       = 'newtrans';
		$data['dest_warehouses']  = $this->global_model->retrieveSelectedData('warehouses', 'warehouseName, address, manager, contact, id', ['id !=' => $warehouse_id]);
		// Provide products list for selector
		$data['products']         = $this->product_model->get_products_by_user($this->session->userdata('userid'), $warehouse_id);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('transfers/create_order');
		$this->load->view('inc/footer');
	}

	//SAVE NEW TRANSFER 
	public function store()
	{
		// insert transfer
		$warehouseid = $this->session->userdata('warehouseid');
		$transfer = array(
			'transfer_code' => $this->global_model->sanitizeString($this->input->post('transferCode')),
			'datetime' => date("Y-m-d"),
			'warehouse_id' => $warehouseid,
			'destination_id' => $this->global_model->sanitizeString($this->input->post('destinationWarehouse')),
			'agent_id' => $this->session->userdata('userid')
		);
		$this->db->insert('transfers', $transfer);

		$transfer_id = $this->db->insert_id();
		if ($transfer_id) {
			$result = array();
			
			// Collect unique product IDs for batch barcode checking
			$uniqueProductIds = array_unique($this->input->post("transferPrId"));
			
			// Batch check barcodes for all products at once (outside the loop)
			foreach ($uniqueProductIds as $productId) {
				$this->product_model->checkBarcodeData($productId, $warehouseid);
			}
			
			foreach ($this->input->post("transferPrId") as $key => $val) {

				$productId = $this->input->post('transferPrId')[$key];
				$prodQty   = $this->input->post('transferPrQty')[$key];

				$result[]  = array(
					'transferId'  => $transfer_id,
					'origin'      => $warehouseid,
					'destination' => $this->global_model->sanitizeString($this->input->post('destinationWarehouse')),
					'productId'   => $productId,
					'qty'         => $prodQty
				);
				// book barcodes for order
				// $this->product_model->update_barcode_usage($productId, $prodQty, 'transfer', $transfer_id);
				// add approved quantity to temporary inventory ==> Reserved out
				$tmp_inv[] = array(
					'dateinventory'	=> date("Y-m-d"),
					'out_inv' => $prodQty,
					'product_id' => $productId,
					'warehouse_id' => $warehouseid,
					'transfer_id' => $transfer_id,
					'lot' => $this->global_model->sanitizeString($this->input->post('transferCode')),
					'user_id' => $this->session->userdata('userid')
				);
			}
			if (!empty($tmp_inv)) {
				$this->db->insert_batch('inventory_tmp', $tmp_inv);
			}

			$this->db->insert_batch('transfer_details', $result);
			$filledIn = TRUE;

			if ($filledIn == TRUE) {
				$this->session->set_flashdata('addTransferSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("transfer_order_added_success") . '</div>');
				redirect('transfers/new');
			} else {
				$this->session->set_flashdata('addTransferWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("transfer_added_without_details") . '</div>');
				redirect('transfers/new');
			}
		} else {
			$this->session->set_flashdata('addTransferError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("transfer_not_added") . '</div>');
			redirect('transfers/new');
		}
	}

	//SAVE  TRANSFER Approval
	public function storeApproval()
	{
		//insert approval
		$result      = array();
		$tmp_inv     = array();
		$transfer_id = $this->global_model->sanitizeString($this->input->post('ApprTransferId'));

		foreach ($this->input->post("transferPrId") as $key => $val) {
			$result[] = array(
				'transfer_id'     => $transfer_id,
				'date_approve' 	  => date("Y-m-d"),
				'warehouse_id' 	  => $this->global_model->sanitizeString($this->input->post('ApprWarehouseId')),
				'destination_id'  => $this->global_model->sanitizeString($this->input->post('ApprDestinationId')),
				'product_id' 	  => $this->input->post('transferPrId')[$key],
				'qty' 	   		  => $this->input->post('transferNormalQty')[$key],
				'qty_appr' 	   	  => $this->input->post('transferApprovedQty')[$key],
				'agent_id' 		  => $this->session->userdata('userid')
			);
		}
		if (!empty($result)) {
			//save approval details
			$this->db->insert_batch('transfer_approved', $result);

			//update approval status to 1 in transfers table
			$action = array('approved' => 1);
			$this->db->where(['transfer_id' => $transfer_id])->update('transfers', $action);

			// Movement now occurs on reception approval to match tester flow

			redirect('transfers/loading-order?loadingTrId=' . $transfer_id);
		} else {
			$this->session->set_flashdata('apprveTransferError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("transfer_not_approved") . '</div>');
			redirect('transfers/issued');
		}
	}

	//LOAD TRANSFER
	public function loadTransfer()
	{
		$data['title'] = $this->lang->line('loading_transfer');
		$transferId    = $this->global_model->sanitizeString($this->input->post('loadingTrId'));
		$data['transferRow']     = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
		$data['transferDetails'] = $this->global_model->RetreiveData('transfer_approved', ['transfer_id' => $transferId]);
		$data['applicationRow']  = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['pickupStatus']    = $this->transfer_model->checkProductPickup($transferId);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('pickpack/loadTransfer');
		$this->load->view('inc/footer');
	}

	//LOAD TRANSFER
	public function loadTransferOrder()
	{
		$data['title']           = $this->lang->line('loading_transfer');
		$transferId              = $this->global_model->sanitizeString($this->input->get('loadingTrId'));
		$data['transferRow']     = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
		$data['transferDetails'] = $this->global_model->RetreiveData('transfer_approved', ['transfer_id' => $transferId]);
		$data['applicationRow']  = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['pickupStatus']    = $this->transfer_model->checkProductPickup($transferId);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('pickpack/loadTransfer');
		$this->load->view('inc/footer');
	}

	//APPROVE TRANSFER LOADING
	public function approveloading()
	{

		$transferId = $this->global_model->sanitizeString($this->input->post('LoadingTransferId'));
		$result     = $this->transfer_model->checkProductPickup($transferId);
		if ($result  == TRUE) {
			// update the loading status of the transfer
			$data = array('loaded' => 1);

			$this->db->where(['transfer_id' => $transferId]);
			$this->db->update('transfer_approved', $data);

			redirect('transfers/add-loading-details?loadDelivId=' . $transferId);
		}

		//insert approval
		$result = array();
		$tmp_inv = array();
		foreach ($this->input->post("transferPrId") as $key => $val) {
			$result[] = array(
				'transfer_id'     => $transferId,
				'date_approve'    => date("Y-m-d"),
				'warehouse_id'    => $this->global_model->sanitizeString($this->input->post('ApprWarehouseId')),
				'destination_id'  => $this->global_model->sanitizeString($this->input->post('ApprDestinationId')),
				'product_id' 	  => $this->input->post('transferPrId')[$key],
				'qty' 	   		  => $this->input->post('transferNormalQty')[$key],
				'qty_appr'        => $this->input->post('transferApprovedQty')[$key],
				'pickup_location' => $this->input->post('pickup_location')[$key],
				'agent_id'        => $this->session->userdata('userid')
			);
		}
		if (!empty($result)) {
			//save approval details
			$this->db->insert_batch('transfer_approved', $result);
			//update approval status to 1 in transfers table
			$action = array('approved' => 1);
			$this->db->where(['transfer_id' => $this->global_model->sanitizeString($this->input->post('ApprTransferId'))])->update('transfers', $action);

			$this->session->set_flashdata('approveTransferSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("transfer_approved_success") . '</div>');

			redirect('transfers/issued');
		} else {
			$this->session->set_flashdata('apprveTransferError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("transfer_not_approved") . '</div>');
			redirect('transfers/issued');
		}
	}

	//LOAD DELIVERY details (last step)
	public function loadTransferDelivery()
	{
		$data['title'] 			 = $this->lang->line('load_transfer_stock');
		$loadDelivId             = $this->input->post('loadDelivId') ?: $this->input->get('loadDelivId');
		$transferId              = $this->global_model->sanitizeString($loadDelivId);
		$data['deliveryRow']     = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
		$data['deliveryDetails'] = $this->global_model->RetreiveData('transfer_details', ['transferId' => $transferId]);
		$data['applicationRow']  = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['users']           = $this->users_model->get_store_n_pickPack_agents_of_warehouse();

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('transfers/loadDelivery');
		$this->load->view('inc/footer');
	}

	// APPROVE DELIVERY LOADING
	public function approveDeliveryLoading()
	{
		//== insert order
		$loading  =  array(
			'reference'            => 'Transfer',
			'transfer_id'          => $this->global_model->sanitizeString($this->input->post('loadingDeliveryId')),
			'warehouse_id'         => $this->global_model->sanitizeString($this->input->post('loadingWarehouse')),
			'transport_date' 	   => $this->global_model->sanitizeString($this->input->post('loadingDeliveryDate')),
			'vehicle_registration' => $this->global_model->sanitizeString($this->input->post('loadingVehicleRegistration')),
			'driver_name'          => $this->global_model->sanitizeString($this->input->post('loadingDriverName')),
			'driver_id_number' 	   => $this->global_model->sanitizeString($this->input->post('loadingDriverIdNumber')),
			'agent_id' 		       => $this->session->userdata('userid')
		);

		$this->db->insert('loadings', $loading);
		$loading_id = $this->db->insert_id();
		if ($loading_id) {

			$assignTo  =  $this->global_model->sanitizeString($this->input->post('assign_to'));

			$data = array('assign_id' => $assignTo);

			$this->db->where(['transfer_id' => $this->global_model->sanitizeString($this->input->post('loadingDeliveryId'))]);
			$this->db->update('transfers', $data);

			//display success message
			$this->session->set_flashdata('addLoadingSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i>' . $this->lang->line("loading_approved_success") . '</div>');
			redirect('transfers/issued');
		} else {
			//display error message
			$this->session->set_flashdata('addDeliveryError', '<div class="alert alert-error"><i class="fa fa-exclamation-triangle"></i>' . $this->lang->line("loading_approved_error") . '</div>');
			redirect('transfers/issued');
		}
	}

	// ---- Tranfer In-bound Section // LIST OF TRANSFERS ISSUED
	public function transfersReceived()
	{
		$data['title'] = $this->lang->line('transfers_received');
		$data['activedrop'] = 'trans';
		$data['activemenu'] = 'rcv';
		$data['transfers'] = $this->global_model->RetreiveOrderedData('transfers', ['destination_id' => $this->session->userdata('warehouseid'), 'approved' => 1], 'transfer_id', 'desc');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('transfers/receivedtransfers');
		$this->load->view('inc/footer');
	}

	//APPROVE TRANSFER RECEPTION
	public function approveTransferReception()
	{
		// insert approval
		$result = array();

		$transfer_id = $this->global_model->sanitizeString($this->input->post('RecTransferId'));
		$getStatus = $this->input->post('approveReception');

		if ($getStatus[0] === 'rejected') {

			$action1 = array('approval_endside' => 2, 'reason_endside' => $this->input->post('reason_endside'));
			$this->db->where(['transfer_id' => $transfer_id])->update('transfers', $action1);

			// remove from temporary inv
			$this->db->delete('inventory_tmp', ['transfer_id' => $transfer_id]);

			$this->session->set_flashdata('approveReceptionError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("reception_not_approved") . '</div>');
			redirect('transfers/received');
		}

		$warehouseId   = (int)$this->global_model->sanitizeString($this->input->post('RecWarehouseId'));
		$destinationId = (int)$this->session->userdata('warehouseid');
		$userId        = (int)$this->session->userdata('userid');

		foreach ($this->input->post("RecTransferPrId") as $key => $val) {
			$productId = $this->input->post('RecTransferPrId')[$key];
			$prodQty = (float)$this->input->post('RecReceivedQty')[$key];
			
			// Check if product exists in destination warehouse, create if not
			$checkProduct = $this->global_model->getSingleRow('products', [
				'product_id' => $productId, 
				'warehouse_id' => $destinationId
			], 'product_id');
			
			$finalProductId = $productId; // Use original product_id by default
			if (empty($checkProduct)) {
				// Product doesn't exist in destination warehouse, create it
				$sourceProduct = $this->global_model->getSingleRow('products', [
					'product_id' => $productId, 
					'warehouse_id' => $warehouseId
				], '*');
				
				if (!empty($sourceProduct)) {
					// Get client_id for destination warehouse
					$client_id = $this->global_model->getSingleRow('warehouse_access', [
						'user_id' => $sourceProduct->client_id, 
						'warehouse_id' => $destinationId
					], 'user_id')->user_id ?? NULL;
					
					// Create new product in destination warehouse
					$newProductData = array(
						'product_name' => $sourceProduct->product_name,
						'product_picture' => $sourceProduct->product_picture,
						'product_unit' => $sourceProduct->product_unit,
						'product_unit_text' => $sourceProduct->product_unit_text,
						'sku_part_number' => $sourceProduct->sku_part_number,
						'product_barcode' => $sourceProduct->product_barcode,
						'department_id' => $sourceProduct->department_id,
						'description' => $sourceProduct->description,
						'qty' => 0, // qty is computed via inventories
						'category_id' => $sourceProduct->category_id,
						'sub_category_id' => $sourceProduct->sub_category_id,
						'project_name' => $sourceProduct->project_name,
						'pallet' => $sourceProduct->pallet,
						'asset_location' => $this->input->post('destination_location')[$key] ?: $sourceProduct->asset_location,
						'asset_own_by' => $sourceProduct->asset_own_by,
						'ownership_current_custodian' => $sourceProduct->ownership_current_custodian,
						'shipper' => $sourceProduct->shipper,
						'inbound_wh_ups_date' => $sourceProduct->inbound_wh_ups_date,
						'inbound_trailer_trip_no' => $sourceProduct->inbound_trailer_trip_no,
						'trip_day' => $sourceProduct->trip_day,
						'awb_no' => $sourceProduct->awb_no,
						'item_condition' => $sourceProduct->item_condition,
						'po_no' => $sourceProduct->po_no,
						'original_delivery_date' => $sourceProduct->original_delivery_date,
						'ups_cost_estimation_sar' => $sourceProduct->ups_cost_estimation_sar,
						'client_cost_estimation_sar' => $sourceProduct->client_cost_estimation_sar,
						'base_price' => $sourceProduct->base_price,
						'unspsc_code' => $sourceProduct->unspsc_code,
						'asset_classification' => $sourceProduct->asset_classification,
						'sqm' => $sourceProduct->sqm,
						'warehouse_id' => $destinationId,
						'status' => $sourceProduct->status,
						'created_at' => date('Y-m-d H:i:s'),
						'client_id' => $client_id,
						'custom_inputs' => $sourceProduct->custom_inputs,
						'remark' => $sourceProduct->remark,
						'created_by' => $sourceProduct->created_by,
						'length_m' => $sourceProduct->length_m,
						'width_cm' => $sourceProduct->width_cm,
						'is_latest' => $sourceProduct->is_latest
					);
					
					$this->db->insert('products', $newProductData);
					$finalProductId = $this->db->insert_id();
				}
			}
			
			$result[] = array(
				'transfer_id'    => $transfer_id,
				'date_reception' => date("Y-m-d"),
				'from_warehouse' => $warehouseId,
				'to_warehouse' 	 => $destinationId,
				'product_id'	 => $productId,
				'qty'			 => $this->input->post('RecTransferredQty')[$key],
				'qty_appr'		 => $prodQty,
				'destination_location' => $this->input->post('destination_location')[$key],
				'agent_id' 		 => $this->session->userdata('userid'),
				'new_product_id' => $finalProductId // Store the final product_id (new or original)
			);

			// add approved quantity to temporary inventory ==> Reserved out
			$tmp_inv = array(
				'product_id' => $this->input->post('RecTransferPrId')[$key],
				'warehouse_id' => $this->input->post('RecWarehouseId'),
				'transfer_id' => $transfer_id
			);
			$this->db->where($tmp_inv)->update('inventory_tmp', ['out_inv' => $this->input->post('RecReceivedQty')[$key]]);

			// Move serials on reception: select source available barcodes, mark used at source, clone at destination
			if ($prodQty > 0) {
				$this->db->select('id, barcode, asset_location')
					->from('barcode_manage')
					->where(['product_id' => $productId, 'warehouse_id' => $warehouseId, 'is_used' => 0, 'scan_status' => 0])
					->order_by('id', 'DESC')
					->limit((int)$prodQty);
				$sourceBarcodes = $this->db->get()->result();

				if (!empty($sourceBarcodes)) {
					$ids = array_map(function($r){ return (int)$r->id; }, $sourceBarcodes);
					$this->db->where_in('id', $ids)->update('barcode_manage', ['is_used' => 1]);

					$destRows = [];
					foreach ($sourceBarcodes as $b) {
						// Check if this barcode already exists in destination warehouse
						$existingBarcode = $this->db->from('barcode_manage')
							->where([
								'product_id' => $productId,
								'warehouse_id' => $destinationId,
								'barcode' => $b->barcode
							])
							->count_all_results();

						// Only add if barcode doesn't already exist in destination
						if ($existingBarcode == 0) {
							$destRows[] = [
								'product_id'       => $finalProductId, // Use the final product_id (new or original)
								'warehouse_id'     => $destinationId,
								'barcode'          => $b->barcode,
								'is_used'          => 0,
								'scan_status'      => 0,
								'transfer_id'      => $transfer_id,
								'asset_location'   => $this->input->post('destination_location')[$key] ?: $b->asset_location,
								'created_datetime' => date('Y-m-d H:i:s')
							];
						}

						// CRITICAL: Update addstock_request table to reflect the new warehouse
						// This prevents duplicate entries by updating existing ones instead of creating new ones
						$this->db->where('barcode', $b->barcode);
						$this->db->where('product_id', $productId);
						$this->db->where('warehouse_id', $warehouseId); // Only update from source warehouse
						$this->db->update('addstock_request', [
							'warehouse_id' => $destinationId,
							'product_id' => $finalProductId, // Use the final product_id (new or original)
							'status' => 'stocked' // Ensure it's marked as stocked in new warehouse
						]);
					}
					if (!empty($destRows)) {
						$this->db->insert_batch('barcode_manage', $destRows);
					}
				}
			}

			// Inventory movement: OUT from source, IN to destination
			if ($prodQty > 0) {
				// Idempotency guard: check OUT and IN independently
				$existingOut = $this->db->from('inventory')
					->where([
						'transfer_id'  => $transfer_id,
						'product_id'   => $productId,
						'warehouse_id' => $warehouseId
					])
					->where('out_inv >', 0)
					->count_all_results();

				if ($existingOut == 0) {
					$invOut = array(
						'dateinventory' => date('Y-m-d'),
						'inn'           => 0,
						'out_inv'       => $prodQty,
						'product_id'    => $productId,
						'warehouse_id'  => $warehouseId,
						'transfer_id'   => $transfer_id,
						'lot'           => 'Transfer #'.$transfer_id,
						'user_id'       => $userId
					);
					$this->db->insert('inventory', $invOut);
				}

				$existingIn = $this->db->from('inventory')
					->where([
						'transfer_id'  => $transfer_id,
						'product_id'   => $productId,
						'warehouse_id' => $destinationId
					])
					->where('inn >', 0)
					->count_all_results();

				if ($existingIn == 0) {
					$invIn = array(
						'dateinventory' => date('Y-m-d'),
						'inn'           => $prodQty,
						'out_inv'       => 0,
						'product_id'    => $finalProductId, // Use the final product_id (new or original)
						'warehouse_id'  => $destinationId,
						'transfer_id'   => $transfer_id,
						'lot'           => 'Transfer #'.$transfer_id,
						'user_id'       => $userId
					);
					$this->db->insert('inventory', $invIn);
				}
			}
		}
		  
		if (!empty($result)) {
			//save approval details
			$this->db->insert_batch('transfer_received', $result);

			//update reception status to 1 in transfers table
			$assignTo = $this->global_model->sanitizeString($this->input->post('assign_to'));

			$action = array('assign_id_endside' => $assignTo, 'approval_endside' => 1);
			$this->db->where(['transfer_id' => $transfer_id])->update('transfers', $action);

			redirect('transfers/received');
		} else {
			$this->session->set_flashdata('approveReceptionError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("reception_not_approved") . '</div>');
			redirect('transfers/received');
		}
	}

	//CREATE DELIVERY NOTE FROM A CUSTOMER ORDER
	public function viewAllDetails()
	{
		$transferId = $this->global_model->sanitizeString($this->input->post('transferId'));
		$data['title'] = $this->lang->line('view_all_transfer_details');
		$data['activedrop'] = 'trans';
		$data['activemenu'] = 'sent';
		$data['transferRow'] = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
		// $data['transferDetails'] = $this->global_model->RetreiveData('transfer_details', ['transferId' => $transferId]);
		$data['transferDetails'] = $this->global_model->RetreiveData('transfer_approved', ['transfer_id' => $transferId]);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['driverDetails'] = $this->global_model->getSingleRow('loadings', ['reference_id' => 0, 'transfer_id' => $transferId], 'vehicle_registration, driver_name, driver_id_number, drive_image, vehicle_image');

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('transfers/viewtransfernote');
		$this->load->view('inc/footer');
	}

	//Transfer PACKINGSLIP
	public function packingList($transferId)
	{
		$data['is_pdf']          = false;
		$data['title']           = $this->lang->line('packing_slip');
		$data['companyRow']      = $this->global_model->getSingleRow('companysettings', ['id' => 1]);
		$data['deliveryRow']     = $delivery = $this->global_model->getSingleRow('deliveries', ['delivery_id' => $id]);
		$data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $id]);
		$data['orderCode']       = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'order_code');
		$data['addressRow']      = $this->global_model->getSingleRow('clientorder_address', ['order_id' => $delivery->client_order]);
		$data['driverDetails']   = $this->global_model->getSingleRow('loadings', ['reference_id' => $id], 'vehicle_registration, driver_name, driver_id_number');
		// ==========
		$result = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);

		if (!$result) {
			show_error('No delivery data found for this order', 404);
			return;
		}
		$data['title']           = $this->lang->line('packing_slip');
		$data['companyRow']      = $this->db->where(['id' => 1])->get('companysettings')->row();
		$data['deliveryRow']     = $transfer = $this->db->where(['transfer_id' => $transferId])->get('transfers')->row();
		$data['deliveryDetails'] = $this->global_model->RetreiveData('transfer_details', ['transferId' => $transferId]);
		$data['addressRow']      = $this->db->where(['id' => $transfer->destination_id])->get('warehouses')->row();
		$data['driverDetails']   = $this->global_model->getSingleRow('loadings', ['reference_id' => $id], 'vehicle_registration, driver_name, driver_id_number');

		$deliveryCode   =   $transfer->transfer_code;
		// Load the view file and get the HTML content
		$html = $this->load->view('pickpack/transferPackingSlip', $data, true);

		$this->load->view('inc/header', $data);
		$this->load->view('pickpack/packinglist', $data);
	}
}
