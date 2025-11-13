<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class Delivery extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->database();
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model', 'order_model', 'delivery_model']);
		$this->lang->load('info', 'english');

		// Fetch orders for the authenticated user  == $user->id
		$this->user_id      =  $user = $this->session->userdata('userid');
		$this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user, 'warehouse_id');
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	//LIST OF ORDERS RECEIVED
	public function orders()
	{
		$data['title'] = $this->lang->line('orders');
		$data['activedrop'] = 'del';
		$data['activemenu'] = 'custord';
		$data['orders'] = $this->global_model->RetreiveOrderedData('clientorders', ['warehouse_id' => $this->session->userdata('warehouseid')], 'order_id', 'desc');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/orders');
		$this->load->view('inc/footer');
	}

	//LIST OF ORDERS REQUEST RECEIVED
	public function ordersrequest()
	{
		$data['title'] = $this->lang->line('orders');
		$data['activedrop'] = 'del';
		$data['activedrop'] = 'orders';
		$data['activemenu'] = 'custordreq';
		$data['orders'] = $this->global_model->getOrderedData('clientorders', ['warehouse_id' => $this->session->userdata('warehouseid')], 'order_id', 'desc');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/ordersrequest');
		$this->load->view('inc/footer');
	}

	public function merge_orders_ordersrequest()
	{
		$data['title']        = $this->lang->line('orders');
		$data['activedrop']   = 'del';
		$data['activemenu']   = 'custord';

		$this->db->where('warehouse_id', $this->session->userdata('warehouseid'));
		$this->db->where('approved <=', 2);

		// Condition: if admin (ID = 1) has not rejected the request
		$this->db->group_start();
		$this->db->where('approved !=', 2);
		$this->db->or_where('request_updated_by', 1);
		$this->db->group_end();

		$this->db->order_by('order_id', 'desc');
		$data['orders'] = $this->db->get('clientorders')->result();

		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/ordersListNew');
		$this->load->view('inc/footer');
	}

	//CREATE NEW CUSTOMER ORDER
	public function createorder()
	{
		$data['activedrop'] 	= 'del';
		$data['activedrop'] 	= 'orders';
		$data['activemenu'] 	= 'custordcreate';
		$data['title']      	= $this->lang->line('new_customer_order');
		$data['customers']   	= $this->users_model->get_customers_of_warehouse();
		$data['products']       = $this->product_model->get_products_by_user($this->session->userdata('userid'), $this->session->userdata('warehouseid'));

		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/createorder');
		$this->load->view('inc/footer');
	}

	// Download sample CSV for bulk adding products to order
	public function download_order_bulk_sample()
	{
		header('Content-Type: text/csv');
		header('Content-Disposition: attachment; filename="order_products_sample.csv"');
		echo "SKU/Part Number,Quantity\n";
		echo "SKU-EXAMPLE-001,2\n";
		echo "SKU-EXAMPLE-002,5\n";
		exit;
	}

    // Bulk upload order products: validates rows and returns list of product_id/qty and details
	// public function bulkUploadOrderProducts()
	// {
	// 	$this->output->set_content_type('application/json');
	// 	try {
	// 		$customer_id = intval($this->input->post('customer_id'));
	// 		$warehouse_id = intval($this->session->userdata('warehouseid'));
	// 		if ($customer_id <= 0) {
	// 			echo json_encode(['success' => false, 'message' => 'Select a customer first', 'items' => [], 'errors' => []]);
	// 			return;
	// 		}

	// 		if (empty($_FILES['order_csv_file']['tmp_name'])) {
	// 			echo json_encode(['success' => false, 'message' => 'No file uploaded', 'items' => [], 'errors' => []]);
	// 			return;
	// 		}

	// 		$file = fopen($_FILES['order_csv_file']['tmp_name'], 'r');
	// 		if (!$file) {
	// 			echo json_encode(['success' => false, 'message' => 'Unable to read the uploaded file', 'items' => [], 'errors' => []]);
	// 			return;
	// 		}

	// 		// Read header
	// 		$headers = fgetcsv($file);
    //         $items = [];
    //         $errors = [];
	// 		$lineNo = 1; // header
	// 		$aggregate = []; // sku => qty

    //         while (($row = fgetcsv($file)) !== false) {
	// 			$lineNo++;
	// 			if (count($row) < 2) {
    //                 $errors[] = "Line {$lineNo}: insufficient columns";
	// 				continue;
	// 			}
	// 			$sku = trim($row[0]);
	// 			$qty = intval(trim($row[1]));
    //             if ($sku === '') { $errors[] = "Line {$lineNo}: empty SKU"; continue; }
    //             if ($qty <= 0) { $errors[] = "Line {$lineNo}: quantity must be greater than 0"; continue; }
	// 			$aggregate[$sku] = ($aggregate[$sku] ?? 0) + $qty;
	// 		}
	// 		fclose($file);

	// 		// Validate each aggregated sku
    //         foreach ($aggregate as $sku => $qty) {
	// 			// find product by SKU first, then barcode
	// 			$this->db->group_start();
	// 			$this->db->where('sku_part_number', $sku);
	// 			$this->db->or_where('product_barcode', $sku);
	// 			$this->db->group_end();
	// 			$this->db->where('warehouse_id', $warehouse_id);
	// 			$this->db->where('client_id', $customer_id);
	// 			$product = $this->db->get('products')->row();
	// 			if (!$product) {
    //                 $errors[] = "SKU {$sku}: product not found for selected customer/warehouse";
	// 				continue;
	// 			}
	// 			// check availability
	// 			$available = productInventory($product->product_id, $warehouse_id);
	// 			if ($available < $qty) {
    //                 $errors[] = "SKU {$sku} ({$product->product_name}): requested {$qty}, available {$available}";
	// 				continue;
	// 			}
	// 			$items[] = [
	// 				'product_id' => intval($product->product_id),
	// 				'qty' => intval($qty),
	// 				'sku' => $sku,
    //                 'name' => $product->product_name ?? '',
    //                 'barcode' => $product->product_barcode ?? '',
    //                 'available' => intval($available)
	// 			];
	// 		}

    //         echo json_encode([
    //             'success' => !empty($items),
    //             'message' => !empty($items) ? 'Validated' : 'No valid rows found',
    //             'items' => $items,
    //             'errors' => $errors
    //         ]);
	// 		return;
	// 	} catch (Exception $e) {
	// 		echo json_encode(['success' => false, 'message' => $e->getMessage(), 'items' => [], 'errors' => []]);
	// 		return;
	// 	}
	// }

	public function bulkUploadOrderProducts()
{
    $this->output->set_content_type('application/json');
    try {
        $customer_id = intval($this->input->post('customer_id'));
        $warehouse_id = intval($this->session->userdata('warehouseid'));

        if ($customer_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Select a customer first', 'items' => [], 'errors' => []]);
            return;
        }

        if (empty($_FILES['order_csv_file']['tmp_name'])) {
            echo json_encode(['success' => false, 'message' => 'No file uploaded', 'items' => [], 'errors' => []]);
            return;
        }

        $file = fopen($_FILES['order_csv_file']['tmp_name'], 'r');
        if (!$file) {
            echo json_encode(['success' => false, 'message' => 'Unable to read the uploaded file', 'items' => [], 'errors' => []]);
            return;
        }

        // Read header
        $headers = fgetcsv($file);
        $items = [];
        $errors = [];
        $lineNo = 1;
        $aggregate = []; // (sku|location) => qty

        while (($row = fgetcsv($file)) !== false) {
            $lineNo++;

            // Expected columns: SKU, Quantity, Asset Location (optional)
            if (count($row) < 2) {
                $errors[] = "Line {$lineNo}: insufficient columns (expected at least SKU and Quantity)";
                continue;
            }

            $sku = trim($row[0]);
            $qty = intval(trim($row[1]));
            $asset_location = isset($row[2]) ? trim($row[2]) : '';

            if ($sku === '') {
                $errors[] = "Line {$lineNo}: empty SKU";
                continue;
            }
            if ($qty <= 0) {
                $errors[] = "Line {$lineNo}: quantity must be greater than 0";
                continue;
            }

            $key = $sku . '|' . $asset_location;
            if (!isset($aggregate[$key])) {
                $aggregate[$key] = ['sku' => $sku, 'qty' => 0, 'asset_location' => $asset_location];
            }
            $aggregate[$key]['qty'] += $qty;
        }
        fclose($file);

        // Validate aggregated items
        foreach ($aggregate as $data) {
            $sku = $data['sku'];
            $qty = $data['qty'];
            $asset_location = $data['asset_location'];

            // Find product by SKU or barcode
            $this->db->group_start();
            $this->db->where('sku_part_number', $sku);
            $this->db->or_where('product_barcode', $sku);
            $this->db->group_end();
            $this->db->where('warehouse_id', $warehouse_id);
            $this->db->where('client_id', $customer_id);
            $product = $this->db->get('products')->row();

            if (!$product) {
                $errors[] = "SKU {$sku}: product not found for selected customer/warehouse";
                continue;
            }

            // Check total available stock (old behavior)
            $available = productInventory($product->product_id, $warehouse_id);
            if ($available < $qty) {
                $errors[] = "SKU {$sku} ({$product->product_name}): requested {$qty}, available {$available}";
                continue;
            }

            // ✅ Only check asset_location if provided
            if (!empty($asset_location)) {
                $this->db->select_sum('current_stock');
                $this->db->where('storage_location', $asset_location);
                $this->db->where('product_id', $product->product_id);
                $this->db->where('warehouse_id', $warehouse_id);
                $stockRow = $this->db->get('addstock_request')->row();
                $locStock = $stockRow ? intval($stockRow->current_stock) : 0;

                if ($locStock < $qty) {
                    $errors[] = "SKU {$sku} ({$product->product_name}) at location '{$asset_location}': requested {$qty}, available {$locStock}";
                    continue;
                }
            }

            // Passed all checks
            $items[] = [
                'product_id' => intval($product->product_id),
                'qty' => intval($qty),
                'sku' => $sku,
                'asset_location' => $asset_location,
                'name' => $product->product_name ?? '',
                'barcode' => $product->product_barcode ?? '',
                'available' => intval($available)
            ];
        }

        echo json_encode([
            'success' => !empty($items),
            'message' => !empty($items) ? 'Validated successfully' : 'No valid rows found',
            'items' => $items,
            'errors' => $errors
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage(), 'items' => [], 'errors' => []]);
    }
}







	//LIST OF DELIVERY NOTES
	public function deliveryList()
	{
		$data['title'] = $this->lang->line('delivery_notes');
		$data['activedrop'] = 'del';
		$data['activemenu'] = 'custdel';
		$data['deliveries'] = $this->global_model->RetreiveOrderedData('deliveries', ['warehouse_id' => $this->session->userdata('warehouseid')], 'delivery_id', 'desc');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/deliveries');
		$this->load->view('inc/footer');
	}

	//CREATE DELIVERY NOTE FROM A CUSTOMER ORDER
	public function deliveryNote()
	{
		$data['title']               = $this->lang->line('delivery_note');
		$data['activedrop']          = 'del';
		$orderId                     = $this->global_model->sanitizeString($this->input->post('orderId'));
		$data['orderRow']            = $this->global_model->RetreiveRow('clientorders', ['order_id' => $orderId]);
		$data['orderDetails']        = $this->global_model->RetreiveData('clientorder_details', ['order_id' => $orderId]);
		$data['orderAddressDetails'] = $this->global_model->RetreiveRow('clientorder_address', ['order_id' => $orderId]);
		$data['applicationRow']      = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/deliverynote');
		$this->load->view('inc/footer');
	}

	//CREATE DELIVERY NOTE FROM A CUSTOMER ORDER
	public function customerDeliveryNote()
	{

		$data['title']               = $this->lang->line('delivery_note');
		$data['activedrop']          = 'del';
		$orderId                     = $this->global_model->sanitizeString($this->input->post('orderId'));
		$data['orderRow']            = $this->global_model->RetreiveRow('clientorders', ['order_id' => $orderId]);
		$data['orderDetails']        = $this->global_model->RetreiveData('clientorder_details', ['order_id' => $orderId]);
		$data['orderAddressDetails'] = $this->global_model->RetreiveRow('clientorder_address', ['order_id' => $orderId]);
		$data['applicationRow']      = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/customerdeliverynote');
		$this->load->view('inc/footer');
	}

	//PICK DELIVERY
	public function pickDelivery()
	{

		$data['title']			 = $this->lang->line('pick_delivery');
		$deliveryId              = $this->global_model->sanitizeString($this->input->post('pickDelivId'));
		$data['deliveryRow']     = $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $deliveryId]);
		$data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $deliveryId]);
		$data['applicationRow']  = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['checkDelivery']   = $this->global_model->countItems('occupancy', ['delivery_id' => $deliveryId]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('pickpack/pickDelivery');
		$this->load->view('inc/footer');
	}

	//PICK DELIVERY
	public function pickDeliveryRequest()
	{

		$data['title']           = $this->lang->line('pick_delivery');
		$deliveryId              = $this->global_model->sanitizeString($this->input->get('pickDelivId'));
		$data['deliveryRow']     = $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $deliveryId]);
		$data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $deliveryId]);
		$data['applicationRow']  = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['checkDelivery']   = $this->global_model->countItems('occupancy', ['delivery_id' => $deliveryId]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('pickpack/pickDelivery');
		$this->load->view('inc/footer');
	}

	//PACK DELIVERY
	public function packDelivery()
	{

		$data['title'] = $this->lang->line('pack_delivery');
		$deliveryId = $this->global_model->sanitizeString($this->input->post('packDelivId'));
		$data['deliveryRow'] = $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $deliveryId]);
		$data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $deliveryId]);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('pickpack/packDelivery');
		$this->load->view('inc/footer');
	}

	//DELIVERY PACKINGSLIP
	public function packingList($id)
	{
		if (!$this->global_model->itemExist('deliveries', 'delivery_id', $id)) {
			$this->session->set_flashdata('deliverynotexist', '<div class="alert alert-danger"> ' . $this->lang->line('product_not_exist') . '</div>');
			redirect('customers/deliveries');
		} elseif ($this->global_model->getItem('deliveries', 'delivery_id', $id, 'packed') == 0) {
			$this->session->set_flashdata('deliverynotpacked', '<div class="alert alert-danger"> ' . $this->lang->line('delivery_not_packed') . '</div>');
			redirect('customers/deliveries');
		} else {

			$data['is_pdf']          = false;
			$data['title']           = $this->lang->line('packing_slip');
			$data['companyRow']      = $this->global_model->getSingleRow('companysettings', ['id' => 1]);
			$data['deliveryRow']     = $delivery = $this->global_model->getSingleRow('deliveries', ['delivery_id' => $id]);
			$data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $id]);
			$data['orderCode']       = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'order_code');
			$data['addressRow']      = $this->global_model->getSingleRow('clientorder_address', ['order_id' => $delivery->client_order]);
			$data['driverDetails']   = $this->global_model->getSingleRow('loadings', ['reference_id' => $id], 'vehicle_registration, driver_name, driver_id_number');

			$this->load->view('inc/header', $data);
			$this->load->view('pickpack/packinglist', $data);
		}
	}

	//LOAD DELIVERY
	public function loadDelivery()
	{

		$data['title'] 			 = $this->lang->line('load_delivery');
		$deliveryId 			 = $this->global_model->sanitizeString($this->input->post('loadDelivId'));
		$data['deliveryRow']     = $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $deliveryId]);
		$data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $deliveryId]);
		$data['applicationRow']  = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['users'] 			 = $this->users_model->get_store_n_pickPack_agents_of_warehouse();

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/loadDelivery');
		$this->load->view('inc/footer');
	}

	//ADD NEW PRODUCT TO ORDER LIST
	public function addProductToCustomerOrder()
	{
		$prId  = $this->global_model->sanitizeString($this->input->post('prId'));
		$qty   = (int)$this->global_model->sanitizeString($this->input->post('qty'));

		// Use hybrid inventory to reflect real available serials and non-serialized qty
		$stock = productInventoryWithMobileSync((int)$prId, (int)$this->session->userdata('warehouseid'));

		// Client passes already-added qty for this product in the current order
		// We need to check: new qty ≤ (available stock - already added qty)
		$alreadyAddedQty = (int)$this->input->post('alreadyQtyForProduct');
		$remainingStock = $stock - $alreadyAddedQty; // Stock available after what's already in order

		if ($remainingStock < 0) {
			$remainingStock = 0; // Safety guard
		}

		// Check if the NEW quantity being added fits within remaining stock
		if ($qty <= 0 || $qty > $remainingStock) {
			$result = 'notenoughstock';
		} else {
			$result = $this->delivery_model->addProductToCustomerOrder($prId, $qty);
		}

		echo json_encode($result);
	}

	//SAVE CUSTOMER ORDER 
	public function storeorder()
	{
		if ($this->global_model->sanitizeString($this->input->post('custDeliveryLimit'))) {
			$limited_period = 1;
			$delivery_limit = $this->global_model->sanitizeString($this->input->post('custDeliveryLimit'));
		} else {
			$limited_period = 0;
			$delivery_limit = date("Y-m-d");
		}

		$labels = $this->input->post('label');
		$inputs = $this->input->post('input');
		$custom_inputs = [];

		if (!empty($labels) && is_array($labels)) {
			foreach ($labels as $index => $label) {
				$label = trim($label);
				$input = isset($inputs[$index]) ? trim($inputs[$index]) : '';
				if ($label !== '') {
					$custom_inputs[$label] = $input;
				}
			}
		}

		$custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);
		$logged_user_id =  $this->session->userdata('userid');
		$approved = 0;

		if ($this->users_model->isCustomUser($logged_user_id)) {
			$approved = 3;
		}

		$getClientId = $this->db->select('client_id')->where(['product_id' => $this->input->post("orderPrId")[0]])->get('products')->row();  
 
		// === insert order
		$custorder = array(
			'order_code'     => $this->global_model->sanitizeString($this->input->post('custOrderCode')),
			'datetime' 	     => $this->global_model->sanitizeString($this->input->post('custOrderDate')),
			// 'client_id'   => $this->global_model->sanitizeString($this->input->post('custCustomer')),
			'client_id'      => $getClientId->client_id,
			'warehouse_id'   => $this->session->userdata('warehouseid'),
			'limited_period' => $limited_period,
			'delivery_limit' => $delivery_limit,
			'agent_id' 	     => $logged_user_id,
			'custom_inputs'  => $custom_inputs_json,
			'created_datetime' => date("Y-m-d h:i:s"),
			'created_by' 	 => $logged_user_id,
			'approved'       => $approved
		);

		// echo "<pre>"; print_r($custorder); exit;

		$this->db->insert('clientorders', $custorder);
		$order_id = $this->db->insert_id();

		if ($order_id) {
			$result = array();
			$productId  = $productQty = 0;
			$warehouseid = $this->session->userdata('warehouseid');

			// Validate stock by aggregating duplicate product rows
			$orderPrIds   = (array)$this->input->post('orderPrId');
			$orderPrQtys  = (array)$this->input->post('orderPrQty');
			$aggregate    = [];
			foreach ($orderPrIds as $idx => $pid) {
				$pid = (int)$pid;
				$qty = (float)($orderPrQtys[$idx] ?? 0);
				$aggregate[$pid] = ($aggregate[$pid] ?? 0) + $qty;
			}
			foreach ($aggregate as $pid => $totalQty) {
				$available = (int)productInventoryWithMobileSync((int)$pid, (int)$warehouseid);
				if ($totalQty > $available || $available < 0) {
					$this->session->set_flashdata('addOrderError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Insufficient stock for product ID ' . (int)$pid . '. Available: ' . (int)$available . ', Requested: ' . (float)$totalQty . '</div>');
					redirect('customers/orders/new');
					return;
				}
			}
			
			// Collect unique product IDs for batch barcode checking
			$uniqueProductIds = array_unique($this->input->post("orderPrId"));
			
			// Batch check barcodes for all products at once (outside the loop)
			foreach ($uniqueProductIds as $productId) {
				$this->product_model->checkBarcodeData($productId, $warehouseid);
			}
			
			foreach ($this->input->post("orderPrId") as $key => $val) {

				$productId  = $this->input->post('orderPrId')[$key];
				$productQty = $this->input->post('orderPrQty')[$key];

				$result[] = array(
					'order_id'     => $order_id,
					'warehouse_id' => $warehouseid,
					'product_id'   => $productId,
					'qty' 	       => $productQty
				);

				// add approved quantity to temporary inventory ==> Reserved out
				$tmp_inv[] = array(
					'dateinventory'	=> date("Y-m-d"),
					'out_inv' 		=> $productQty,
					'product_id'	=> $productId,
					'warehouse_id' 	=> $warehouseid,
					'order_id' 		=> $order_id,
					'lot' 			=> $this->global_model->sanitizeString($this->input->post('custOrderCode')),
					'user_id' 		=> $this->session->userdata('userid')
				);
			}
			if (!empty($tmp_inv)) {
				$this->db->insert_batch('inventory_tmp', $tmp_inv);
			}
			$this->db->insert_batch('clientorder_details', $result);

			// == save the address
			$custOrderAddress = array(
				'order_id'    => $order_id,
				'client_id'   => $this->global_model->sanitizeString($this->input->post('custCustomer')),
				'full_name'   => $this->global_model->sanitizeString($this->input->post('full_name')),
				'address'     => $this->global_model->sanitizeString($this->input->post('address')),
				'phone'       => $this->global_model->sanitizeString($this->input->post('phone')),
				'email'       => $this->global_model->sanitizeString($this->input->post('email')),
				'pincode'	  => $this->global_model->sanitizeString($this->input->post('pincode')),
				'description' => $this->global_model->sanitizeString($this->input->post('description')),
				'city' 	      => $this->global_model->sanitizeString($this->input->post('city')),
				'state'		  => $this->global_model->sanitizeString($this->input->post('state')),
				'country'     => $this->global_model->sanitizeString($this->input->post('country')),
			);

			$this->db->insert('clientorder_address', $custOrderAddress);
			// ===================

			$filledIn = TRUE;

			if ($filledIn == TRUE) {
				$this->session->set_flashdata('addCustOrderSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("customer_order_added_success") . '</div>');
				redirect('customers/orders/new');
			} else {
				$this->session->set_flashdata('addCustOrderWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("customer_order_added_without_details") . '</div>');
				redirect('customers/orders/new');
			}
		} else {
			$this->session->set_flashdata('addCustOrderError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("customer_order_not_added") . '</div>');
			redirect('customers/orders/new');
		}
	}

	// SAVE DELIVERY 
	public function saveDelivery()
	{
		$status_request = $this->input->post('status_request');
		$userId = $this->session->userdata('userid');
		$warehouseId = $this->session->userdata('warehouseid');
		$copId = $this->global_model->sanitizeString($this->input->post('copId'));
		$reason = $this->global_model->sanitizeString($this->input->post('reason'));

		if ($status_request[0] === 'accept') {
			// 1. Insert into deliveries table
			$delivery = [
				'delivery_code' => $this->global_model->sanitizeString($this->input->post('deliveryCode')),
				'datetime' => date("Y-m-d"),
				'client_id' => $this->global_model->sanitizeString($this->input->post('deliverySupplierId')),
				'client_order' => $this->global_model->sanitizeString($this->input->post('deliveryCustOrderId')),
				'warehouse_id' => $warehouseId,
				'agent_id' => $userId
			];

			$this->db->insert('deliveries', $delivery);
			$delivery_id = $this->db->insert_id();

			if ($delivery_id) {
				$details = [];
				$cpoPrId = $this->input->post("cpoPrId");
				$cpoQty = $this->input->post('cpoQty');

				foreach ($cpoPrId as $key => $product_id) {
					$order_qty = $cpoQty[$key];
					$assetLoc = $this->global_model->getItem('products', 'product_id', $product_id, 'asset_location');

					$details[] = [
						'delivery_id' => $delivery_id,
						'warehouse_id' => $warehouseId,
						'product_id' => $product_id,
						'order_qty' => $order_qty,
						'qty' => $order_qty,
						'pick_up_location' => $assetLoc,
					];
					
					// CRITICAL: Delete old unused auto-generated barcodes for this product first
					// This ensures we don't use old synthetic barcodes instead of real serials
					$this->db->where('product_id', $product_id);
					$this->db->where('is_used', 0);
					$this->db->where('warehouse_id', $warehouseId);
					$this->db->delete('barcode_manage');
					
					// Sync real serial numbers from addstock_request, then book barcodes
					$this->product_model->syncBarcodesFromAddstock($product_id, $warehouseId, $order_qty, 'delivery', $delivery_id);
					$this->product_model->update_barcode_usage($product_id, $order_qty, 'delivery', $delivery_id);

				// Serials are now reserved (is_used=0) but NOT consumed
				// Stock deduction will happen on mobile scan via API (order-processing/pack)

					// add approved quantity to temporary inventory ==> Reserved out
					/* $tmp_inv[] = array(
						'dateinventory'	=> date("Y-m-d"),
						'out_inv' => $order_qty,
						'product_id' => $product_id,
						'warehouse_id' => $warehouseId,
						'order_id' => $copId,
						'lot' => $this->global_model->sanitizeString($this->input->post('deliveryCustOrderCode')),
						'user_id' => $this->session->userdata('userid')
					); */
				}

				// if (!empty($tmp_inv)) {
				// 	$this->db->insert_batch('inventory_tmp', $tmp_inv);
				// }

				$this->db->insert_batch('delivery_details', $details);
				// 2. Update clientorders status to approved + updated by
				$this->db->where(['order_id' => $copId])->update('clientorders', ['approved' => 1, 'reason' => $reason, 'request_updated_by' => $userId]);

				redirect('deliveries/pick-request?pickDelivId=' . $delivery_id);
			} else {
				$this->session->set_flashdata('addDeliveryError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("delivery_not_created") . '</div>');
				redirect('customers/deliveries');
			}
		} else {
			// Rejected case
			$this->db->where(['order_id' => $copId])->update('clientorders', [
				'approved' => 2,
				'reason' => $reason,
				'request_updated_by' => $userId
			]);

			// remove from temporary inv
			$this->db->delete('inventory_tmp', ['order_id' => $copId]);
			$this->session->set_flashdata('request_rejected', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("order_request_rejected") . '</div>');
			redirect('customers/orders');
		}
	}

	public function saveCustomerDeliverynote()
	{
		$status_request = $this->input->post('status_request'); // array expected
		$copId = $this->global_model->sanitizeString($this->input->post('copId'));
		$userId = (int) $this->session->userdata('userid');

		if (empty($status_request) || empty($copId)) {
			$this->session->set_flashdata('error', '<div class="alert alert-danger"><i class="fa fa-times-circle"></i> Invalid request.</div>');
			redirect('customers/orders/request-list');
		}

		// Base update fields
		$updateData = [
			'request_updated_by' => $userId
		];

		// Status: Accept
		if ($status_request[0] === 'accept') {
			$updateData['approved'] = 0;

			$this->db->where('order_id', $copId)->update('clientorders', $updateData);
			$this->session->set_flashdata(
				'addCustOrderApproved',
				'<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' .
					$this->lang->line("customer_order_added_success") . '</div>'
			);
		} else {

			// Status: Rejected
			$reason = $this->global_model->sanitizeString($this->input->post('reason'));
			$updateData['approved'] = 2;
			$updateData['reason']   = $reason;

			$this->db->where('order_id', $copId)->update('clientorders', $updateData);
			// remove from temporary inv
			$this->db->delete('inventory_tmp', ['order_id' => $copId]);

			$this->session->set_flashdata(
				'request_rejected',
				'<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' .
					$this->lang->line("order_request_rejected") . '</div>'
			);
		}

		redirect('customers/orders/request-list');
	} 

	//GET DETAILS OF DELIVERY & PRODUCT TO MANAGE THE STORAGE LOCATION -- PICKUP OPERATION
	public function getproductDetailsFromDelivery()
	{
		$deliveryId   = $this->global_model->sanitizeString($this->input->post('deliveryId'));
		$productId    = $this->global_model->sanitizeString($this->input->post('productId'));
		$deliveryDate = $this->global_model->getItem('deliveries', 'delivery_id', $deliveryId, 'datetime');
		$data['warehouseId']    = $warehouseId  =  $this->session->userdata('warehouseid');
		$data['deliveryCode']   = $this->global_model->getItem('deliveries', 'delivery_id', $deliveryId, 'delivery_code');
		$data['deliveryDate']   = $this->global_model->setDateFormat($deliveryDate, $this->global_model->getItem('settings', 'warehouseId', $warehouseId, 'dateFormat'));
		$data['productBarcode'] = $this->global_model->getItem('products', 'product_id', $productId, 'product_barcode');
		$data['productName']    = $this->global_model->getItem('products', 'product_id', $productId, 'product_name');
		$data['qty']     = $qty = $this->global_model->getItemMultiConditions('delivery_details', ['delivery_id' => $deliveryId, 'product_id' => $productId], 'qty');
		$data['productVolume']  = number_format((floatval($this->product_model->singleProductVolume($productId)) * $qty), 2);
		//List of storage positions
		$data['storagepos']     = $this->storage_model->delivery_storage_positions_by_product($productId);

		echo json_encode($data);
	}
	//update inventory when saving delivery
	public function updateInventory()
	{
		$stock = array(
			'dateinventory' => date("Y-m-d"),
			'inn' 			=> 0,
			'out_inv' 		=> $this->global_model->sanitizeString($this->input->post('outQty')),
			'product_id' 	=> $this->global_model->sanitizeString($this->input->post('productId')),
			'warehouse_id' 	=> $this->session->userdata('warehouseid'),
			'transfer_id' 	=> 0,
			'delivery_id' 	=> $this->global_model->sanitizeString($this->input->post('deliveryId')),
			'order_id' 		=> 0,
			'lot' 			=> 'Delivery #' . $this->global_model->sanitizeString($this->input->post('deliveryId')),
			'return_id'		=> 0,
			'user_id'       => $this->session->userdata('userid')
		);

		$this->db->insert('inventory', $stock);
		$inventory_id = $this->db->insert_id();
		echo json_encode($inventory_id);
	}

	//DELIVERY -- make the selected product as loaded
	public function updateProductLoading()
	{
		$product_id     = $this->global_model->sanitizeString($this->input->post('productId'));
		$delivery_id  	= $this->global_model->sanitizeString($this->input->post('deliveryId'));
		$data = array(
			'loaded' => 1
		);

		$this->db->where(['delivery_id' => $delivery_id, 'product_id' => $product_id]);
		$this->db->update('delivery_details', $data);
		$result = 'loaded';
		echo json_encode($result);
	}

	//DELIVERY -- save the storage location of the picked product 
	public function saveDeliveryPickup()
	{
		$delivery_id  	= $this->global_model->sanitizeString($this->input->post('delivery_id'));
		$occ = array(
			'date_occ'   	=> date("Y-m-d"),
			'inventory_id' 	=> $this->global_model->sanitizeString($this->input->post('inventory_id')),
			'delivery_id' 	=> $this->global_model->sanitizeString($this->input->post('delivery_id')),
			'out_occ' 		=> $this->global_model->sanitizeString($this->input->post('out_occ')),
			'product_id' 	=> $this->global_model->sanitizeString($this->input->post('product_id')),
			'warehouse_id' 	=> $this->session->userdata('warehouseid'),
			'ref_occ' 		=> 'transfer',
			'row_occ' 		=> $this->global_model->sanitizeString($this->input->post('row_occ')),
			'line_occ' 		=> $this->global_model->sanitizeString($this->input->post('line_occ')),
			'shelf_occ' 	=> $this->global_model->sanitizeString($this->input->post('shelf_occ'))
		);

		$this->db->insert('occupancy', $occ);
		$occ_id = $this->db->insert_id();

		echo json_encode($occ_id);
	}

	//APPROVE PRODUCT PACKING -- DELIVERY
	public function approveProductPack()
	{
		$deliveryId = $this->global_model->sanitizeString($this->input->post('deliveryId'));
		$result = 'action';
		//check if all products are packed ==> make the delivery as totally packed
		$this->global_model->countItemsMultiConditions('delivery_details', ['delivery_id' => $deliveryId, 'packed' => 0]);
		$result = 'packed';
		echo json_encode($result);
	}

	//APPROVE DELIVERY LOADING
	public function approveDeliveryLoading()
	{

		//insert order
		$loading  =  array(
			'reference'            => 'Delivery',
			'reference_id'         => $this->global_model->sanitizeString($this->input->post('loadingDeliveryId')),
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
			//== make the delivery as loaded
			$data = array(
				// 'delivered' => 1, 
				'assign_id' => $assignTo
			);

			$this->db->where(['delivery_id' => $this->global_model->sanitizeString($this->input->post('loadingDeliveryId'))]);
			$this->db->update('deliveries', $data);

			//display success message
			$this->session->set_flashdata('addLoadingSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("loading_approved_success") . '</div>');
			redirect('customers/deliveries');
		} else {
			//display error message
			$this->session->set_flashdata('addDeliveryError', '<div class="alert alert-error"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("loading_approved_error") . '</div>');
			redirect('customers/deliveries');
		}
	}

	// To VIEW ORDER details
	public function vieworderdetails()
	{

		$data['title']               = $this->lang->line('vieworderdetails');
		$data['activedrop']          = 'del';
		$orderId                     = $this->global_model->sanitizeString($this->input->post('orderId'));
		$data['orderRow']            = $this->global_model->RetreiveRow('clientorder_request', ['order_id' => $orderId]);
		$data['applicationRow']      = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/orderdetails');
		$this->load->view('inc/footer');
	}

	//SAVE CUSTOMER ORDER 
	public function storeorderrequest()
	{
		if ($this->global_model->sanitizeString($this->input->post('custDeliveryLimit'))) {
			$limited_period = 1;
			$delivery_limit = $this->global_model->sanitizeString($this->input->post('custDeliveryLimit'));
		} else {
			$limited_period = 0;
			$delivery_limit = date("Y-m-d");
		}

		$result  =  array();
		$volume  =  $weight = 0;

		// Ensure the required post inputs exist
		$orderPrIds   = $this->input->post("orderPrId");
		$orderPrQtys  = $this->input->post("orderPrQty");

		if (!empty($orderPrIds) && is_array($orderPrIds)) {
			$warehouseid = intval($this->session->userdata('warehouseid'));
			
			// Validate stock availability before creating order (aggregate duplicates)
			$aggregate = [];
			foreach ($orderPrIds as $key => $val) {
				$pid  = (int)$val;
				$qty  = (float)$orderPrQtys[$key];
				$aggregate[$pid] = ($aggregate[$pid] ?? 0) + $qty;
			}
			foreach ($aggregate as $pid => $totalQty) {
				$available = (int)productInventoryWithMobileSync((int)$pid, (int)$warehouseid);
				if ($totalQty > $available || $available < 0) {
					$this->session->set_flashdata('addOrderError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Insufficient stock for product ID ' . (int)$pid . '. Available: ' . (int)$available . ', Requested: ' . (float)$totalQty . '</div>');
					redirect('customers/orders/new');
					return;
				}
			}
			
			foreach ($orderPrIds as $key => $val) {
				$productId   = intval($val);
				$productQty  = floatval($orderPrQtys[$key]);

				$volume = $this->product_model->singleProductVolume($productId) * $productQty;
				$weight = $this->product_model->singleProductWeight($productId) * $productQty;

				$result[] = array(
					'product_id' => $productId,
					'qty'        => $productQty,
					'volume'     => $volume,
					'weight'     => $weight
				);
			}
		}
		$warehouseid = intval($this->session->userdata('warehouseid'));
		$custorder   = array(
			'order_code'       => $this->global_model->sanitizeString($this->input->post('custOrderCode')),
			'datetime'         => $this->global_model->sanitizeString($this->input->post('custOrderDate')),
			'client_id'        => intval($this->global_model->sanitizeString($this->input->post('custCustomer'))),
			'warehouse_id'     => $warehouseid,
			'limited_period'   => $limited_period,
			'delivery_limit'   => $delivery_limit,
			'agent_id'         => intval($this->session->userdata('userid')),
			'created_datetime' => date("Y-m-d h:i:s"),
			'created_by' => $this->session->userdata('userid')
		);

		$this->db->insert('clientorders', $custorder);
		$order_id = $this->db->insert_id();

		if ($order_id) {
			$result = array();
			$productId  = $productQty = 0;
			$warehouse_id = $this->session->userdata('warehouseid');
			
			// Collect unique product IDs for batch barcode checking
			$uniqueProductIds = array_unique($this->input->post("orderPrId"));
			
			// Batch check barcodes for all products at once (outside the loop)
			foreach ($uniqueProductIds as $productId) {
				$this->product_model->checkBarcodeData($productId, $warehouse_id);
			}
			
			foreach ($this->input->post("orderPrId") as $key => $val) {

				$productId = $this->input->post('orderPrId')[$key];
				$productQty = $this->input->post('orderPrQty')[$key];

				$result[] = array(
					'order_id' => $order_id,
					'warehouse_id' => $warehouse_id,
					'product_id' => $productId,
					'qty' => $productQty
				);
				$tmp_inv[] = array(
					'dateinventory'	=> date("Y-m-d"),
					'out_inv' => $productQty,
					'product_id' => $productId,
					'warehouse_id' => $warehouse_id,
					'order_id' => $order_id,
					'lot' => $this->global_model->sanitizeString($this->input->post('custOrderCode')),
					'user_id' => $this->session->userdata('userid')
				);
			}

			$this->db->insert_batch('clientorder_details', $result);
			if (!empty($tmp_inv)) {
				$this->db->insert_batch('inventory_tmp', $tmp_inv);
			}
			// == save the address

			$custOrderAddress = array(
				'order_id'    => $order_id,
				'client_id'   => $this->global_model->sanitizeString($this->input->post('custCustomer')),
				'full_name'   => $this->global_model->sanitizeString($this->input->post('full_name')),
				'address'     => $this->global_model->sanitizeString($this->input->post('address')),
				'phone'       => $this->global_model->sanitizeString($this->input->post('phone')),
				'email'       => $this->global_model->sanitizeString($this->input->post('email')),
				'pincode'	  => $this->global_model->sanitizeString($this->input->post('pincode')),
				'description' => $this->global_model->sanitizeString($this->input->post('description')),
				'city' 	      => $this->global_model->sanitizeString($this->input->post('city')),
				'state'		  => $this->global_model->sanitizeString($this->input->post('state')),
				'country'     => $this->global_model->sanitizeString($this->input->post('country')),
			);

			$this->db->insert('clientorder_address', $custOrderAddress);

			$filledIn = TRUE;

			if ($filledIn == TRUE) {
				$this->session->set_flashdata('addCustOrderSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("customer_order_added_success") . '</div>');
				redirect('customers/orders/new');
			} else {

				$this->session->set_flashdata('addCustOrderError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("customer_order_not_added") . '</div>');
				redirect('customers/orders/new');
			}
		} else {

			$this->session->set_flashdata('addCustOrderError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("customer_order_not_added") . '</div>');
			redirect('customers/orders/new');
		}
	}

	// Move ORDER request in to the order ===========
	public function updateOrderStatus()
	{

		$statusOrd1    = $this->input->post('accept_order');
		$statusOrd2    = $this->input->post('reject_order');
		$order_req_id  = $this->input->post('order_id');

		if ($statusOrd2 == 'rejected') {
			$this->db->where(['order_id' => $order_req_id])->update('clientorder_request', ['status' => 'rejected']);

			$this->session->set_flashdata('rejectOrderWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i>' . $this->lang->line("customer_order_rejected") . '</div>');
			redirect('customers/orders/request-list');
		}

		// If order excepted the insert in order
		if ($this->global_model->sanitizeString($this->input->post('deliveryBeforeDate'))) {
			$limited_period  = 1;
			$delivery_limit  = $this->global_model->sanitizeString($this->input->post('deliveryBeforeDate'));
		} else {
			$limited_period  = 0;
			$delivery_limit  = date("Y-m-d");
		}

		$warehouse_id = $this->global_model->sanitizeString($this->input->post('deliveryWarehouseId'));

		$custorder = array(
			'order_code'     => $this->global_model->sanitizeString($this->input->post('custOrderCode')),
			'datetime' 	     => date("Y-m-d", strtotime($this->global_model->sanitizeString($this->input->post('custOrderDate')))),
			'client_id'      => $this->global_model->sanitizeString($this->input->post('deliverySupplierId')),
			'warehouse_id'   => $warehouse_id,
			'limited_period' => $limited_period,
			'delivery_limit' => date("Y-m-d", strtotime($delivery_limit)),
			'agent_id' 	     => $this->global_model->sanitizeString($this->input->post('agent_id')),
			'created_datetime' => date("Y-m-d h:i:s")
		);

		$this->db->insert('clientorders', $custorder);
		$order_id = $this->db->insert_id();

		if ($order_id) {
			$result = array();
			$volume = $weight = 0;

			$orderRow       = $this->global_model->RetreiveRow('clientorder_request', ['order_id' => $this->global_model->sanitizeString($this->input->post('order_id'))]);
			$orderDetails   = json_decode($orderRow->products_details);

			foreach ($orderDetails as $key => $val) {
				$volume   = $this->product_model->singleProductVolume($this->input->post('cpoPrId')[$key]) * floatval($this->input->post('cpoQty')[$key]);
				$weight   = $this->product_model->singleProductWeight($this->input->post('cpoPrId')[$key]) * floatval($this->input->post('cpoQty')[$key]);

				$productId = $this->input->post('cpoPrId')[$key];
				$productQty = $this->input->post('cpoQty')[$key];

				$result[] = array(
					'order_id'     => $order_id,
					'warehouse_id' => $warehouse_id,
					'product_id'   => $productId,
					'qty' 	       => $productQty,
					'volume'       => $volume,
					'weight'       => $weight
				);

			}

			// add approved quantity to temporary inventory ==> Reserved out
			$this->db->insert_batch('clientorder_details', $result);

			// == save the address
			$custOrderAddress = array(
				'order_id'    => $order_id,
				'client_id'   => $this->global_model->sanitizeString($this->input->post('deliverySupplierId')),
				'full_name'   => $this->global_model->sanitizeString($this->input->post('full_name')),
				'address'     => $this->global_model->sanitizeString($this->input->post('address')),
				'phone'       => $this->global_model->sanitizeString($this->input->post('phone')),
				'email'       => $this->global_model->sanitizeString($this->input->post('email')),
				'pincode'	  => $this->global_model->sanitizeString($this->input->post('pincode')),
				'description' => $this->global_model->sanitizeString($this->input->post('description')),
				'city' 	      => $this->global_model->sanitizeString($this->input->post('city')),
				'state'		  => $this->global_model->sanitizeString($this->input->post('state')),
				'country'     => $this->global_model->sanitizeString($this->input->post('country')),
			);

			$this->db->insert('clientorder_address', $custOrderAddress);

			// ============== Add in delivery ===================

			$delivery = array(
				'delivery_code' => $this->global_model->sanitizeString($this->input->post('deliveryCode')),
				'datetime' 		=> date("Y-m-d"),
				'client_id'     => $this->global_model->sanitizeString($this->input->post('deliverySupplierId')),
				'client_order'  => $order_id,
				'warehouse_id' 	=> $warehouse_id,
				'agent_id' 		=> $this->global_model->sanitizeString($this->input->post('agent_id')),
			);

			$this->db->insert('deliveries', $delivery);

			$delivery_id = $this->db->insert_id();
			if ($delivery_id) {
				$result = array();
				$volume = $weight = 0;

				foreach ($orderDetails as $key => $val) {
					$volume   = $this->product_model->singleProductVolume($this->input->post('cpoPrId')[$key]) * floatval($this->input->post('cpoQty')[$key]);
					$weight   = $this->product_model->singleProductWeight($this->input->post('cpoPrId')[$key]) * floatval($this->input->post('cpoQty')[$key]);
					$result[] = array(
						'delivery_id'  => $delivery_id,
						'warehouse_id' => $warehouse_id,
						'product_id'   => $this->input->post('cpoPrId')[$key],
						'order_qty'    => $this->input->post('cpoQty')[$key],
						'qty' 	       => $this->input->post('cpoQty')[$key],
						'volume'       => $volume,
						'weight'       => $weight
					);
				}
				$this->db->insert_batch('delivery_details', $result);
			}

			// === delivery code ends here===
			$filledIn = TRUE;

			if ($filledIn == TRUE) {

				//change the status of the customer order to approved 
				$this->db->where(['order_id' => $order_req_id])->update('clientorder_request', ['status' => 'accepted']);

				$action = array('approved' => 1);
				$this->db->where(['order_id' => $order_id])->update('clientorders', $action);

				redirect('deliveries/pick-request?pickDelivId=' . $delivery_id);
			} else {

				$this->session->set_flashdata('addOrderWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("customer_order_added_without_details") . '</div>');
				redirect('customers/orders');
			}
		} else {
			$this->session->set_flashdata('addOrderError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("customer_order_not_added") . '</div>');
			redirect('customers/orders');
		}
	}

	public function packOrderAndGenerateSlip()
	{
		$deliveryId = $this->global_model->sanitizeString($this->input->post('deliveryId'));

		// Get all POST data once to avoid multiple calls
		$serialIds = $this->input->post('serial_id');
		$serialLocations = $this->input->post('serial_location');
		$deliveryPrIds = $this->input->post('deliveryPrId');
		$pickupLocations = $this->input->post('pick_up_location');

		// Batch update barcode_manage table for better performance
		if (!empty($serialIds) && is_array($serialIds) && !empty($serialLocations) && is_array($serialLocations)) {
			$barcodeUpdates = [];
			foreach ($serialIds as $idx => $sid) {
				$sid = (int)$sid;
				$loc = $this->global_model->sanitizeString($serialLocations[$idx] ?? '');
				if ($sid > 0 && !empty($loc)) {
					$barcodeUpdates[] = [
						'id' => $sid,
						'asset_location' => $loc
					];
				}
			}
			
			// Batch update barcode_manage
			if (!empty($barcodeUpdates)) {
				$this->db->update_batch('barcode_manage', $barcodeUpdates, 'id');
			}
		}

		// Batch update delivery_details table for better performance
		if (!empty($deliveryPrIds) && is_array($deliveryPrIds)) {
			$deliveryUpdates = [];
			foreach ($deliveryPrIds as $key => $productId) {
				$location = '';
				
				// Try to get pickup location from the new serial_location array first
				if (!empty($serialLocations) && is_array($serialLocations) && isset($serialLocations[$key])) {
					$location = $this->global_model->sanitizeString($serialLocations[$key]);
				} elseif (!empty($pickupLocations) && is_array($pickupLocations) && isset($pickupLocations[$key])) {
					$location = $this->global_model->sanitizeString($pickupLocations[$key]);
				}
				
				if (!empty($location)) {
					$deliveryUpdates[] = [
						'delivery_id' => $deliveryId,
						'product_id' => $productId,
						'pick_up_location' => $location
					];
				}
			}
			
			// Batch update delivery_details
			if (!empty($deliveryUpdates)) {
				foreach ($deliveryUpdates as $update) {
					$this->db->where(['delivery_id' => $update['delivery_id'], 'product_id' => $update['product_id']])
							->update('delivery_details', ['pick_up_location' => $update['pick_up_location']]);
				}
			}
		}

		$data['title'] = $this->lang->line('load_delivery');
		$data['deliveryRow'] = $delivery = $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $deliveryId]);
		$data['orderRow'] = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'agent_id');
		$data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $deliveryId]);
		$data['users'] = $this->users_model->get_store_n_pickPack_agents_of_warehouse();
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/loadDelivery');
		$this->load->view('inc/footer');
	}

	public function updateproductbarcode()
	{

		$delivery_id = $this->input->post('deliveryId');
		$pickbarcode = $this->input->post('pickbarcode');
		$productId   = $this->input->post('productId');

		$insertData = [];
		foreach ($pickbarcode as $barcode) {
			// Get the original asset_location for this barcode
			$originalLocation = $this->db->select('asset_location')
				->from('barcode_manage')
				->where('barcode', $barcode)
				->where('product_id', $productId)
				->where('warehouse_id', $this->session->userdata('warehouseid'))
				->get()
				->row();

			// If no asset_location in barcode_manage, try to get from addstock_request
			if (!$originalLocation || empty($originalLocation->asset_location)) {
				$storageLocation = $this->db->select('storage_location')
					->from('addstock_request')
					->where('barcode', $barcode)
					->where('product_id', $productId)
					->where('warehouse_id', $this->session->userdata('warehouseid'))
					->get()
					->row();
				
				if ($storageLocation && !empty($storageLocation->storage_location)) {
					$originalLocation = (object)['asset_location' => $storageLocation->storage_location];
				}
			}

			$insertData[] = [
				'product_id' => $productId,
				'delivery_id' => $delivery_id, // Fixed: was deliveryId (camelCase)
				'barcode' => $barcode, // Fixed: was selected_barcode_counting
				'is_used' => 1,
				'scan_status' => 0,
				'warehouse_id' => $this->session->userdata('warehouseid'),
				'asset_location' => $originalLocation ? $originalLocation->asset_location : null, // Preserve asset_location
				'created_datetime' => date('Y-m-d H:i:s'),
			];
		}

		if (!empty($insertData) && $this->db->insert_batch('barcode_manage', $insertData)) {
			echo json_encode(['status' => true]);
		} else {
			echo json_encode(['status' => false, 'error' => 'Database insert failed']);
		}
		exit();
	}

	/**
	 * Debug: Check available serials for a product
	 */
	public function checkAvailableSerials()
	{
		$productId = $this->input->get('product_id');
		$warehouseId = $this->session->userdata('warehouseid');
		
		if (empty($productId)) {
			echo json_encode(['status' => false, 'message' => 'Product ID required']);
			return;
		}

		// Check addstock_request
		$this->db->select('barcode, status, request_id');
		$this->db->from('addstock_request');
		$this->db->where('product_id', $productId);
		$this->db->where('warehouse_id', $warehouseId);
		$this->db->where('barcode IS NOT NULL');
		$this->db->where('barcode !=', '');
		$addstockSerials = $this->db->get()->result_array();

		// Check barcode_manage
		$this->db->select('barcode, is_used, delivery_id, transfer_id');
		$this->db->from('barcode_manage');
		$this->db->where('product_id', $productId);
		$this->db->where('warehouse_id', $warehouseId);
		$barcodeManage = $this->db->get()->result_array();

		echo json_encode([
			'status' => true,
			'product_id' => $productId,
			'warehouse_id' => $warehouseId,
			'addstock_serials' => $addstockSerials,
			'barcode_manage' => $barcodeManage
		]);
	}

	/**
	 * Re-sync delivery barcodes - replaces auto-generated with real serials
	 * Call this for existing deliveries created before the serial sync fix
	 */
	public function resyncDeliverySerials()
	{
		$deliveryId = $this->input->post('deliveryId') ?? $this->input->get('deliveryId');
		
		if (empty($deliveryId)) {
			echo json_encode(['status' => false, 'message' => 'Delivery ID required']);
			return;
		}

		$result = $this->product_model->resyncDeliveryBarcodes($deliveryId);
		echo json_encode($result);
	}

	// 08/04/2025
	public function customerFetch()
	{
		$custId      = $this->input->post('custId');
		$warehouseid = $this->session->userdata('warehouseid');
		$products    = $this->global_model->retrieveSelectedData('products', 'product_id, product_name, product_barcode, sku_part_number, warehouse_id, description', ['warehouse_id' => $warehouseid, 'client_id' => $custId], 'product_id');
		echo json_encode([
			'status'   => 'success',
			'products' => $products
		]);
	}

	//CREATE DELIVERY NOTE FROM A CUSTOMER ORDER
	public function viewAllDetails()
	{
		$orderId                     = $this->global_model->sanitizeString($this->input->post('orderId'));
		$data['title']               = $this->lang->line('view_all_order_details');
		$data['activedrop']          = 'del';
		$data['orderRow']            = $this->global_model->RetreiveRow('clientorders', ['order_id' => $orderId]);
		$data['orderDetails']        = $this->global_model->RetreiveData('clientorder_details', ['order_id' => $orderId]);
		$data['orderAddressDetails'] = $this->global_model->RetreiveRow('clientorder_address', ['order_id' => $orderId]);
		$data['deliveryDetails']	 = $deliveries = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);
		$data['applicationRow']      = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['driverDetails']       = $this->global_model->getSingleRow('loadings', ['reference_id' => $deliveries->delivery_id], 'vehicle_registration, driver_name, driver_id_number, drive_image, vehicle_image');
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('deliveries/viewdeliverynote');
		$this->load->view('inc/footer');
	}
}