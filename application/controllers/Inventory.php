<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class Inventory extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library(['form_validation','session']);
		$this->load->database();
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model', 'transfer_model']);
		$this->lang->load('info', 'english');
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	public function index()
	{
		$data['title'] = $this->lang->line('inventory_control');
		$data['activedrop'] = 'inv';
		$data['activemenu'] = 'invctrl';
		$user_id = $this->session->userdata('userid');
		$warehouse_id = $this->session->userdata('warehouseid');
		$data['products'] = $this->product_model->getInvProductsListUser($user_id, $warehouse_id);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('inventory/index');
		$this->load->view('inc/footer');
	}

	public function index_modified()
	{
		$data['title']      = $this->lang->line('inventory_control');
		$data['activedrop'] = 'inv';
		$data['activemenu'] = 'invctrl';

		// Default filter: Last 1 month
		$currentDate = date('Y-m-d');
		$endDate     = date('Y-m-d', strtotime('-1 month'));

		// Check for user-selected filters
		if (!empty($_POST)) {
			if (isset($_POST['lastMonth']) && $_POST['lastMonth'] == 1) {
				$endDate = date('Y-m-d', strtotime('-1 month'));
			} elseif (isset($_POST['lastThreeMonths']) && $_POST['lastThreeMonths'] == 1) {
				$endDate = date('Y-m-d', strtotime('-3 months'));
			} elseif (isset($_POST['lastSixMonths']) && $_POST['lastSixMonths'] == 1) {
				$endDate = date('Y-m-d', strtotime('-6 months'));
			} elseif (isset($_POST['lastYear']) && $_POST['lastYear'] == 1) {
				$endDate = date('Y-m-d', strtotime('-1 year'));
			}
		}

		// Retrieve filtered products
		$warehouseId = $this->session->userdata('warehouseid'); 

		$this->db->select('*');
		$this->db->from('products');
		$this->db->where('warehouse_id', $warehouseId);
		$this->db->where('status', 1);
		$this->db->where("DATE(created_at) BETWEEN '$endDate' AND '$currentDate'"); // Filtering by created date

		$query = $this->db->get();
		$data['products'] = $query->result();
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		// Load Views
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('inventory/index', $data);
		$this->load->view('inc/footer');
	}

	//STORAGE POSITIONS
	public function storagepos()
	{
		$data['title'] = $this->lang->line('storage_positions');
		$data['activedrop'] = 'inv';
		$data['activemenu'] = 'strpos';
		$data['products'] = $this->product_model->get_products_by_user($this->session->userdata('userid'), $this->session->userdata('warehouseid'));
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('inventory/storagepos');
		$this->load->view('inc/footer');
	}

	//GET RACK VOLUME
	public function getRackVolume()
	{
		$rack_row  = $this->global_model->sanitizeString($this->input->post('rack_row'));
		$rack_line = $this->global_model->sanitizeString($this->input->post('rack_line'));
		$volume    = $this->storage_model->rack_volume($rack_row, $rack_line);

		echo json_encode($volume);
	}

	//GET SHELF VOLUME
	public function getShelfVolume()
	{
		$warehouseId = $this->session->userdata('warehouseid');
		$volume = $this->storage_model->max_shelf_volume($warehouseId);

		echo json_encode($volume);
	}

	//GET SHELF OCCUPANCY
	public function getShelfOcuupancy()
	{
		$rowId = $this->global_model->sanitizeString($this->input->post('rowId'));
		$lineId = $this->global_model->sanitizeString($this->input->post('lineId'));
		$shelfId = $this->global_model->sanitizeString($this->input->post('shelfId'));
		$occupancy = $this->storage_model->shelf_current_volume($rowId, $lineId, $shelfId);

		echo json_encode($occupancy);
	}

	//SAVE NEW PHYSICAL INVENTORY -- 
	public function createPhysInventory()
	{
		//form validation
		$this->form_validation->set_rules('inventoryDesignation', $this->lang->line('designation'), 'trim|required|is_unique[physical_inventories.designation]', array(
			'is_unique'     => $this->lang->line('already_exists')
		));
		if ($this->form_validation->run()) {
			$inv = array(
				'warehouse_id'        => $this->session->userdata('warehouseid'),
				'designation'         => $this->global_model->sanitizeString($this->input->post('inventoryDesignation'))
			);
			//inseert
			$this->db->insert('physical_inventories', $inv);
			$this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('inventory_added_success') . '</div>');
			redirect('inventory/physical-inventory');
		} else {
			$this->session->set_flashdata('errors', validation_errors());
			$this->session->set_flashdata('data', $inv);
			redirect(base_url('inventory/physical-inventory'));
		}
	}

	//ADD  PHYSICAL QTY -- 
	public function addPhysicalInventory()
	{
		$prId = $this->global_model->sanitizeString($this->input->post('productId'));
		$prStock = productInventory($prId, $this->session->userdata('warehouseid'));
		$invDetail = array(
			'invId'          => $this->global_model->sanitizeString($this->input->post('invId')),
			'warehouseId'   => $this->session->userdata('warehouseid'),
			'productId'      => $prId,
			'stock'          => $prStock,
			'invCount'       => $this->global_model->sanitizeString($this->input->post('invQty'))
		);
		//inseert
		$this->db->insert('phys_inv_details', $invDetail);
		$result['rowId'] = $this->db->insert_id();

		echo json_encode($result);
	}

	//GET  INVENTORY DETAILS -- 
	public function getInventoryDetails()
	{
		$prId = $this->global_model->sanitizeString($this->input->post('productId'));
		$invId = $this->global_model->sanitizeString($this->input->post('invId'));
		$productName = $this->global_model->getItem('products', 'product_id', $prId, 'product_name');
		$productBarcode = $this->global_model->getItem('products', 'product_id', $prId, 'product_barcode');
		/* *****
	   VERY IMPORTANT : Stock should be the current stock AND NOT the stock existing in the inventory details
	   */
		$prStock = productInventory($prId, $this->session->userdata('warehouseid'));
		/* *****
	   Last Physical Stock added is the same qty existing in the inventory details
	   */
		$physQty = $this->global_model->getItemMultiConditions('phys_inv_details', ['invId' => $invId, 'productId' => $prId], 'invCount');

		$result['productName'] = $productName;
		$result['productBarcode'] = $productBarcode;
		$result['stock'] = $prStock;
		$result['physQty'] = $physQty;

		echo json_encode($result);
	}

	//UPDATE  INVENTORY PHYSICAL  QTY -- 
	public function updatePhysQty()
	{
		$operationDate = date("Y-m-d");

		$invDetail = array(
			'stock_date'     => $operationDate,
			'invCount'       => $this->global_model->sanitizeString($this->input->post('physQty')),
			'invDate'       => $operationDate
		);

		/** Here, we want to display a return message (success / failure) **/
		if ($this->db->where(['productId' => $this->global_model->sanitizeString($this->input->post('prId')), 'invId' => $this->global_model->sanitizeString($this->input->post('invId'))])->update('phys_inv_details', $invDetail)) {
			$result['message'] = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('phys_qty_updated_success') . '</div>';
		} else {
			$result['message'] = '<div class="alert alert-danger"><i class="fa fa-times-circle"></i> ' . $this->lang->line('phys_qty_updated_failure') . '</div>';
		}

		echo json_encode($result);
	}

	//ADJUST  STOCK -- 
	public function adjustInventory()
	{
		$invId = $this->global_model->sanitizeString($this->input->post('invId'));
		$productId = $this->global_model->sanitizeString($this->input->post('productId'));
		$operationDate = date("Y-m-d");
		// retreiving the stock from inventory details 
		$stock     = productInventory($productId, $this->session->userdata('warehouseid'));
		$physStock = $this->global_model->getItemMultiConditions('phys_inv_details', ['invId' => $invId, 'productId' => $productId], 'invCount');
		// if stock > Physical quantity => decrease the difference from stock
		$difference = 0;
		$result = "notdone";
		if (floatval($stock) > floatval($physStock)) {
			$difference = floatval($stock) - floatval($physStock);
			//decrease the difference
			$inv = array(
				'dateinventory'   => $operationDate,
				'inn' 			  => 0,
				'out_inv' 		  => $difference,
				'product_id' 	  => $productId,
				'warehouse_id' 	  => $this->session->userdata('warehouseid'),
				'transfer_id' 	  => 0,
				'delivery_id' 	  => 0,
				'order_id' 		  => 0,
				'lot' 			  => $this->lang->line('inventory_adjust'),
				'return_id' 	  => 0,
				'user_id'         => $this->session->userdata('userid')
			);
			$this->db->insert('inventory', $inv);
			$inventory_id = $this->db->insert_id();

			$adj = array(
				'warehouseId'     => $this->session->userdata('warehouseid'),
				'productId' 	  => $productId,
				'inventoryId' 	  => $inventory_id,
				'startingStock'   => $stock
			);
			$this->db->insert('inventory_adjustments', $adj);

			$result = "done";

			// if stock < Physical quantity => increase the difference from stock
		} elseif (floatval($stock) < floatval($physStock)) {
			$difference = floatval($physStock) - floatval($stock);
			//increase the difference
			$inv = array(
				'dateinventory'   => $operationDate,
				'inn' 			  => $difference,
				'out_inv' 		  => 0,
				'product_id'      => $productId,
				'warehouse_id' 	  => $this->session->userdata('warehouseid'),
				'transfer_id' 	  => 0,
				'delivery_id' 	  => 0,
				'order_id' 		  => 0,
				'lot' 			  => $this->lang->line('inventory_adjust'),
				'return_id' 	  => 0,
				'user_id'         => $this->session->userdata('userid')
			);
			$this->db->insert('inventory', $inv);
			$inventory_id = $this->db->insert_id();
			// add the inventory id to the table inventory_adjustments 
			/**** This will be used later to retreive only the rows after the adjustment and not all the inventory rows  ****/
			$adj = array(
				'warehouseId'     => $this->session->userdata('warehouseid'),
				'productId' 	  => $productId,
				'inventoryId' 	  => $inventory_id,
				'startingStock'   => $stock
			);
			$this->db->insert('inventory_adjustments', $adj);

			$result = "done";
		}

		echo json_encode($result);
	}

	//PRODUCT STORAGE POSITIONS
	public function productStoragePositions()
	{
		$productId = $this->input->post('productId');

		$data = $this->inventory_model->displayProductStoragePos($productId);
		echo json_encode($data);
	}

	//GET LAST INVENTORY ID
	public function getLastInventoryId()
	{
		$lastInvId = $this->global_model->getLastId('inventory', 'inventory_id');
		echo json_encode($lastInvId);
	}

	// new code onwards = 25-03-2025
	// PHYSICAL INVENTORY
public function physicalInventory()
{
    $data['title']      = $this->lang->line('physical_inventory');
    $data['activedrop'] = 'inv';
    $data['activemenu'] = 'phyinv';

    $search = $this->input->get('search', true);
    $start  = (int)$this->input->get('per_page', true);
    $length = 25;
    $disable_pagination = 0;

    $warehouseId = $this->session->userdata('warehouseid');
    $userId      = $this->session->userdata('userid');

    // ===== Get user details =====
    $user = $this->db->select('user_type, created_by')
                     ->from('users')
                     ->where('id', $userId)
                     ->limit(1)
                     ->get()
                     ->row();

    $user_type   = $user->user_type ?? 0;
    $created_by  = $user->created_by ?? 0;

    // ===== Base query =====
    $this->db->select("
        p.product_id,
        p.product_barcode,
        p.sku_part_number,
        p.created_at,
        cat.category_name,
        sub.sub_category_name,
        p.product_name,
        dp.department_name,
        (
            SELECT 
                IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0)
                - (
                    SELECT IFNULL(SUM(it.out_inv), 0) - IFNULL(SUM(it.inn), 0)
                    FROM inventory_tmp it
                    WHERE it.product_id = p.product_id 
                      AND it.warehouse_id = p.warehouse_id
                )
            FROM inventory i
            WHERE i.product_id = p.product_id 
              AND i.warehouse_id = p.warehouse_id
        ) AS qty,
        p.product_picture,
        p.status,
        w.warehouseName,
        u.fullName
    ", false);

    $this->db->from('products p');
    $this->db->join('product_categories cat', 'p.category_id = cat.category_id', 'left');
    $this->db->join('product_sub_categories sub', 'p.sub_category_id = sub.sub_category_id', 'left');
    $this->db->join('warehouses w', 'p.warehouse_id = w.id', 'left');
    $this->db->join('users u', 'u.id = p.client_id', 'left');
    $this->db->join('department dp', 'dp.department_id = p.department_id', 'left');

    // Join last stock_cycle_count_details if needed
    $this->db->join("(SELECT s.product_id, s.status 
                      FROM stock_cycle_count_details s
                      WHERE s.id = (
                          SELECT MAX(id) FROM stock_cycle_count_details 
                          WHERE product_id = s.product_id
                      )) ss", 'ss.product_id = p.product_id', 'left');

    // ===== Apply user type filters =====
    if ($user_type == 10) {
        if (!empty($warehouseId)) {
            $this->db->where_in('p.warehouse_id', explode(',', $warehouseId));
        }
        $this->db->where('p.client_id', $userId);
    } elseif ($user_type > 10) {
        if (!empty($warehouseId)) {
            $this->db->where_in('p.warehouse_id', explode(',', $warehouseId));
        }
        $this->db->where('p.client_id', $created_by);
    } else {
        if (!empty($warehouseId)) {
            $this->db->where('p.warehouse_id', $warehouseId);
        }
    }

    // ===== Apply search filter =====
    if (!empty($search)) {
        $this->db->group_start()
            ->like('p.product_barcode', $search)
            ->or_like('p.sku_part_number', $search)
            ->or_like('p.product_name', $search)
            ->or_like('cat.category_name', $search)
            ->or_like('sub.sub_category_name', $search)
            ->or_like('dp.department_name', $search)
            ->group_end();
    }

    $this->db->group_by('p.product_id');
    $this->db->order_by('p.product_id', 'DESC');

    // ===== Pagination =====
    if ($disable_pagination == 0 && $length > 0) {
        $this->db->limit($length, $start);
    }

    $products = $this->db->get()->result();

    // ===== Get total rows (for pagination) =====
    $this->db->select('COUNT(*) AS total_count', false);
    $this->db->from('products p');
    $this->db->join('product_categories cat', 'p.category_id = cat.category_id', 'left');
    $this->db->join('product_sub_categories sub', 'p.sub_category_id = sub.sub_category_id', 'left');
    $this->db->join('department dp', 'dp.department_id = p.department_id', 'left');

    // Apply same filters
    if ($user_type == 10) {
        if (!empty($warehouseId)) {
            $this->db->where_in('p.warehouse_id', explode(',', $warehouseId));
        }
        $this->db->where('p.client_id', $userId);
    } elseif ($user_type > 10) {
        if (!empty($warehouseId)) {
            $this->db->where_in('p.warehouse_id', explode(',', $warehouseId));
        }
        $this->db->where('p.client_id', $created_by);
    } else {
        if (!empty($warehouseId)) {
            $this->db->where('p.warehouse_id', $warehouseId);
        }
    }

    if (!empty($search)) {
        $this->db->group_start()
            ->like('p.product_barcode', $search)
            ->or_like('p.sku_part_number', $search)
            ->or_like('p.product_name', $search)
            ->or_like('cat.category_name', $search)
            ->or_like('sub.sub_category_name', $search)
            ->or_like('dp.department_name', $search)
            ->group_end();
    }

    $totalRows = $this->db->count_all_results();

    // ===== Pagination Config =====
    $config['base_url'] = site_url('inventory/physical-inventory') . '?search=' . urlencode($search ?? '');
    $config['total_rows'] = $totalRows;
    $config['per_page'] = $length;
    $config['page_query_string'] = TRUE;

    if ($totalRows <= $length) {
        $config['display_pages'] = FALSE;
    }

    // Bootstrap pagination styles
    $config['full_tag_open']  = '<nav><ul class="pagination">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['num_tag_open']   = '<li class="page-item"><span class="page-link">';
    $config['num_tag_close']  = '</span></li>';
    $config['cur_tag_open']   = '<li class="page-item active"><span class="page-link">';
    $config['cur_tag_close']  = '</span></li>';
    $config['next_tag_open']  = '<li class="page-item"><span class="page-link">';
    $config['next_tag_close'] = '</span></li>';
    $config['prev_tag_open']  = '<li class="page-item"><span class="page-link">';
    $config['prev_tag_close'] = '</span></li>';

    $this->pagination->initialize($config);

    // ===== Pass to view =====
    $data['pagination_links'] = $this->pagination->create_links();
    $data['products'] = $products;
    $data['total_rows'] = $totalRows;
    $data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

    $this->load->view('inc/header', $data);
    $this->load->view('inc/topheader', $data);
    $this->load->view('inc/sidebar');
    $this->load->view('inventory/physinv');
    $this->load->view('inc/footer');
}



	public function viewDetails()
	{

		$warehouseid		= $this->session->userdata('warehouseid');
		$data['title'] 		= $this->lang->line('products');
		$data['activedrop'] = 'inv';
		$data['activemenu'] = 'phyinv';
		$productId    =  $this->global_model->sanitizeString($this->input->post('productId'));
		// Show only the selected product on the details page
		$data['products']       = $this->global_model->RetreiveData('products', ['product_id' => $productId, 'warehouse_id' => $warehouseid]);
		// Fetch per-serial rows for this product
		$barcodes = $this->global_model->RetreiveData('barcode_manage', ['product_id' => $productId, 'warehouse_id' => $warehouseid, 'is_used' => 0], 'id', 'DESC');
		if (empty($barcodes)) {
			// Fallback: use addstock_request table where barcode exists
			$barcodes = $this->db
				->select('barcode as barcode')
				->where(['product_id' => $productId, 'warehouse_id' => $warehouseid])
				->where('barcode IS NOT NULL', null, false)
				->order_by('request_id', 'DESC')
				->get('addstock_request')
				->result();
		}
		$data['serials'] = $barcodes;
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['users']          = $this->users_model->get_store_n_pickPack_agents_of_warehouse();
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('inventory/physinv-details');
		$this->load->view('inc/footer');
	}

	public function addInCycleCount()
	{

		$cycle_code = 'SCC-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('stock_cycle_count', 'id')) + 1), -4) . '-' . date('y');

		// === insert order
		$createCycleCount      = array(
			'assign_id'	       => $this->global_model->sanitizeString($this->input->post('assign_to')),
			'cycle_code'       => $cycle_code,
			'date' 	           => $this->global_model->sanitizeString($this->input->post('custCreateDate')),
			'warehouse_id'     => $this->session->userdata('warehouseid'),
			'agent_id' 	       => $this->session->userdata('userid'),
			'created_datetime' => date('Y-m-d h:i:s')
		);

		$this->db->insert('stock_cycle_count', $createCycleCount);
		$cycle_id = $this->db->insert_id();

		if ($cycle_id) {
			$result = array();

			$productId = $this->global_model->sanitizeString($this->input->post('productId'));
			$barcodes  = $this->input->post('barcode'); // array of selected serials

			if (is_array($barcodes) && !empty($barcodes)) {
				foreach ($barcodes as $bc) {
					$barcode = trim($bc);
					if ($barcode === '') { continue; }
					$result[] = array(
						'cycle_id'     => $cycle_id,
						'product_id'   => $productId,
						'quantity'	   => 1,
						'barcode'	   => $barcode,
						'created_datetime' => date('Y-m-d h:i:s')
					);
				}
			} else {
				// No barcodes posted: create a single entry as fallback
				$result[] = array(
					'cycle_id'     => $cycle_id,
					'product_id'   => $productId,
					'quantity'	   => 1,
					'barcode'	   => $this->global_model->getItem('products', 'product_id', $productId, 'product_barcode'),
					'created_datetime' => date('Y-m-d h:i:s')
				);
			}

			$filledIn = !empty($result) ? $this->db->insert_batch('stock_cycle_count_details', $result) : false;

			if ($filledIn == TRUE) {
				$this->session->set_flashdata('addCycleSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("cycle_count_added_success") . '</div>');
				redirect('inventory/physical-inventory');
			} else {
				$this->session->set_flashdata('notAddedCycleWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("cycle_count_not_added") . '</div>');
				redirect('inventory/physical-inventory');
			}
		} else {
			$this->session->set_flashdata('errorCycleWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("error_occured_cycle_count") . '</div>');
			redirect('inventory/physical-inventory');
		}
	}

	// ---- Inventory: Stock cycle count list
	public function stockCycleCount()
	{
		$data['title'] = $this->lang->line('stock_cycle_count_list');
		$data['activedrop'] = 'inv';
		$data['activemenu'] = 'phyinv';
		$data['cycles'] = $this->global_model->RetreiveOrderedData('stock_cycle_count', ['warehouse_id' => $this->session->userdata('warehouseid')], 'id', 'DESC');

		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('inventory/stock_cycle_count');
		$this->load->view('inc/footer');
	}

	public function getInvProductsAjax()
	{
		// Read DT params from POST or fallback to GET, with safe defaults
		$start  = (int)($this->input->post('start') ?? $this->input->get('start') ?? 0);
		$length = (int)($this->input->post('length') ?? $this->input->get('length') ?? 10);
		$draw   = (int)($this->input->post('draw') ?? $this->input->get('draw') ?? 1);

		$searchParam = $this->input->post('search');
		if ($searchParam === null) {
			$searchParam = $this->input->get('search');
		}
		// DT sends search as array ['value' => '...'] in serverSide mode
		if (is_array($searchParam)) {
			$search = $searchParam['value'] ?? '';
		} else {
			$search = $searchParam ?? '';
		}

		// Debug session data
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id = $this->session->userdata('userid');
		
		// Log session data for debugging
		log_message('info', 'Ajax request - warehouse_id: ' . ($warehouse_id ?? 'null') . ', user_id: ' . ($user_id ?? 'null'));

		// If no session data, return empty result
		if (empty($warehouse_id) || empty($user_id)) {
			$output = [
				"draw" => intval($draw),
				"recordsTotal" => 0,
				"recordsFiltered" => 0,
				"data" => []
			];
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode($output));
			return;
		}

		// Get date filter range
		$currentDate = date('Y-m-d');
		if (isset($_POST['lastMonth']) && ($_POST['lastMonth'] == 1)) {
			$filterStartDate = date('Y-m-d', strtotime('-1 month'));
		} elseif (isset($_POST['lastThreeMonths']) && ($_POST['lastThreeMonths'] == 1)) {
			$filterStartDate = date('Y-m-d', strtotime('-3 months'));
		} elseif (isset($_POST['lastSixMonths']) && ($_POST['lastSixMonths'] == 1)) {
			$filterStartDate = date('Y-m-d', strtotime('-6 months'));
		} elseif (isset($_POST['lastYear']) && ($_POST['lastYear'] == 1)) {
			$filterStartDate = date('Y-m-d', strtotime('-1 year'));
		} else {
			$filterStartDate = date('Y-m-d', strtotime('-1 month'));
		}

		// Get products with inventory activity in the selected period
		$productData = $this->getInventoryProductsWithActivity($warehouse_id, $user_id, $start, $length, $search, $filterStartDate, $currentDate);
		$totalCount = $this->countInventoryProductsWithActivity($warehouse_id, $user_id, $search, $filterStartDate, $currentDate);
		$filteredCount = $totalCount; // For now, same as total since we're filtering in the query

		$data = [];
		foreach ($productData as $index => $product) {
			// Get actual stock addition date (START)
			$startDate = $this->getFirstStockDate($product->product_id, $warehouse_id);
			
			// Get current stock
			$currentStock = productInventory($product->product_id, $warehouse_id);
			
			// Get quantity sold in the period
			$qtySold = $this->getSoldQuantity($product->product_id, $warehouse_id, $filterStartDate, $currentDate);
			
			// Get END date (when stock was sold out, or null if still in stock)
			$endDate = $this->getLastSaleDate($product->product_id, $warehouse_id, $currentStock);
			
			// Calculate inventory turnover
			$turnover = $this->calculateInventoryTurnover($product->product_id, $warehouse_id, $filterStartDate, $currentDate);
			
			// Calculate storage period
			$storagePeriod = $this->calculateStoragePeriod($startDate, $endDate);

			$data[] = [
				htmlspecialchars($product->sku_part_number ?? 'N/A'), // SKU instead of name
				$startDate ? date('d-m-Y', strtotime($startDate)) : '-',
				$endDate ? date('d-m-Y', strtotime($endDate)) : '-',
				$qtySold,
				$currentStock,
				$turnover,
				$storagePeriod . ' ' . $this->lang->line('days')
			];
		}

		$output = [
			"draw" => intval($draw),
			"recordsTotal" => $totalCount,
			"recordsFiltered" => $filteredCount,
			"data" => $data
		];

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}

	// Helper method to get products with inventory activity
	private function getInventoryProductsWithActivity($warehouse_id, $user_id, $start, $length, $search, $filterStartDate, $currentDate)
	{
		$user = $this->db->where('id', $user_id)->get('users')->row_array();
		$isCustomer = in_array($user['user_type'] ?? 0, getCustomerTypeIds());

		$this->db->distinct();
		$this->db->select('p.product_id, p.sku_part_number, p.product_name, p.product_barcode, p.client_id');
		$this->db->from('products p');
		$this->db->join('addstock_request asr', 'p.product_id = asr.product_id AND asr.status = "stocked"', 'left');
		$this->db->join('inventory i', 'p.product_id = i.product_id', 'left');
		$this->db->where('p.warehouse_id', $warehouse_id);
		$this->db->where('p.status', 1);
		
		if ($isCustomer) {
			$this->db->where('p.client_id', $user_id);
		}
		
		// Filter by date range - products that had stock activity in the period
		$this->db->group_start();
		$this->db->where('asr.date >=', $filterStartDate);
		$this->db->or_where('i.dateinventory >=', $filterStartDate);
		$this->db->group_end();
		
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('p.sku_part_number', $search, 'after');
			$this->db->or_like('p.product_name', $search, 'after');
			$this->db->or_like('p.product_barcode', $search, 'after');
			$this->db->group_end();
		}
		
		$this->db->order_by('p.product_id', 'DESC');
		$this->db->limit($length, $start);
		
		return $this->db->get()->result();
	}

	// Helper method to count products with inventory activity
	private function countInventoryProductsWithActivity($warehouse_id, $user_id, $search, $filterStartDate, $currentDate)
	{
		$user = $this->db->where('id', $user_id)->get('users')->row_array();
		$isCustomer = in_array($user['user_type'] ?? 0, getCustomerTypeIds());

		$this->db->select('COUNT(DISTINCT p.product_id) as total');
		$this->db->from('products p');
		$this->db->join('addstock_request asr', 'p.product_id = asr.product_id AND asr.status = "stocked"', 'left');
		$this->db->join('inventory i', 'p.product_id = i.product_id', 'left');
		$this->db->where('p.warehouse_id', $warehouse_id);
		$this->db->where('p.status', 1);
		
		if ($isCustomer) {
			$this->db->where('p.client_id', $user_id);
		}
		
		// Filter by date range
		$this->db->group_start();
		$this->db->where('asr.date >=', $filterStartDate);
		$this->db->or_where('i.dateinventory >=', $filterStartDate);
		$this->db->group_end();
		
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('p.sku_part_number', $search, 'after');
			$this->db->or_like('p.product_name', $search, 'after');
			$this->db->or_like('p.product_barcode', $search, 'after');
			$this->db->group_end();
		}
		
		$result = $this->db->get()->row();
		return $result ? $result->total : 0;
	}

	// Get first stock addition date
	private function getFirstStockDate($product_id, $warehouse_id)
	{
		$this->db->select('MIN(date) as first_date');
		$this->db->from('addstock_request');
		$this->db->where('product_id', $product_id);
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->where('status', 'stocked');
		$result = $this->db->get()->row();
		return $result ? $result->first_date : null;
	}

	// Get quantity sold in period
	private function getSoldQuantity($product_id, $warehouse_id, $startDate, $endDate)
	{
		$this->db->select('SUM(out_inv) as total_sold');
		$this->db->from('inventory');
		$this->db->where('product_id', $product_id);
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->where('dateinventory >=', $startDate);
		$this->db->where('dateinventory <=', $endDate);
		$this->db->where('out_inv >', 0);
		$result = $this->db->get()->row();
		return $result ? (int)$result->total_sold : 0;
	}

	// Get last sale date (END date)
	private function getLastSaleDate($product_id, $warehouse_id, $currentStock)
	{
		// If still in stock, return null (no END date)
		if ($currentStock > 0) {
			return null;
		}
		
		// If no stock, get the last sale date
		$this->db->select('MAX(dateinventory) as last_sale_date');
		$this->db->from('inventory');
		$this->db->where('product_id', $product_id);
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->where('out_inv >', 0);
		$result = $this->db->get()->row();
		return $result ? $result->last_sale_date : null;
	}

	// Calculate inventory turnover
	private function calculateInventoryTurnover($product_id, $warehouse_id, $startDate, $endDate)
	{
		// Get average inventory for the period
		$this->db->select('AVG(inn - out_inv) as avg_inventory');
		$this->db->from('inventory');
		$this->db->where('product_id', $product_id);
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->where('dateinventory >=', $startDate);
		$this->db->where('dateinventory <=', $endDate);
		$result = $this->db->get()->row();
		$avgInventory = $result ? (float)$result->avg_inventory : 0;
		
		// Get total sold quantity
		$totalSold = $this->getSoldQuantity($product_id, $warehouse_id, $startDate, $endDate);
		
		// Calculate turnover
		if ($avgInventory > 0) {
			return round($totalSold / $avgInventory, 2);
		}
		return 0;
	}

	// Calculate storage period
	private function calculateStoragePeriod($startDate, $endDate)
	{
		if (!$startDate) {
			return 0;
		}
		
		$end = $endDate ? strtotime($endDate) : time();
		$start = strtotime($startDate);
		$days = ($end - $start) / (60 * 60 * 24);
		
		return round($days, 1);
	}

	//ECONOMIC ORDER QUANTITY
	public function eoq()
	{

		$data['title'] = $this->lang->line('economic_order_qty');
		$data['activedrop'] = 'inv';
		$data['activemenu'] = 'eoq';
		$user_id = $this->session->userdata('userid');
		$warehouse_id = $this->session->userdata('warehouseid');

		$data['products'] = $this->product_model->getInvProductsListUser($user_id, $warehouse_id);

		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('inventory/eoq');
		$this->load->view('inc/footer');
	}

	public function getEOQAjax()
	{
		$start  = $this->input->post('start');
		$length = $this->input->post('length');
		$draw   = $this->input->post('draw');
		$search = $this->input->post('search')['value'];

		$productData     = $this->product_model->getProductsForInvDatatable($start, $length, $search);
		$totalCount      = $this->product_model->countAllProducts();
		$filteredCount   = $this->product_model->countFilteredInvProducts($search);

		// Date Ranges
		$currentDate         = date('m/d/Y');
		$dates = [
			'1m'  => date('m/d/Y', strtotime('-1 month')),
			'3m'  => date('m/d/Y', strtotime('-3 months')),
			'6m'  => date('m/d/Y', strtotime('-6 months')),
			'12m' => date('m/d/Y', strtotime('-1 year')),
		];

		$data = [];
		foreach ($productData as $index => $product) {
			$unitCode = $this->global_model->getItem('measuring_units', 'id', $product->product_unit, 'code');

			// Cached product ID and warehouse ID
			$productId = $product->product_id;
			$warehouseId = $this->session->userdata('warehouseid');

			// Periodic Sales
			$sales = [
				'1m'  => $this->product_model->periodicSoldQty($productId, $dates['1m'], $currentDate),
				'3m'  => $this->product_model->periodicSoldQty($productId, $dates['3m'], $currentDate),
				'6m'  => $this->product_model->periodicSoldQty($productId, $dates['6m'], $currentDate),
				'12m' => $this->product_model->periodicSoldQty($productId, $dates['12m'], $currentDate),
			];

			// EOQs
			$eoqs = [
				'1m'  => $this->inventory_model->calculateEOQ($productId, $dates['1m'], $currentDate, 1),
				'3m'  => $this->inventory_model->calculateEOQ($productId, $dates['3m'], $currentDate, 3),
				'6m'  => $this->inventory_model->calculateEOQ($productId, $dates['3m'], $currentDate, 6), // Possibly a bug?
				'12m' => $this->inventory_model->calculateEOQ($productId, $dates['3m'], $currentDate, 12), // Possibly a bug?
			];

			// Inventory
			$inventory = productInventory($productId, $warehouseId);

			$data[] = [
				htmlspecialchars($product->product_name) . '<br>' . htmlspecialchars($product->product_barcode),
				$this->global_model->setNumberFormat($sales['1m']) . ' ' . $unitCode,
				$this->global_model->setNumberFormat(ceil($eoqs['1m'])) . ' ' . $unitCode,
				$this->global_model->setNumberFormat($inventory) . ' ' . $unitCode,
				'-', // alert placeholder
				$this->global_model->setNumberFormat($sales['3m']) . ' ' . $unitCode,
				$this->global_model->setNumberFormat(ceil($eoqs['3m'])) . ' ' . $unitCode,
				'-',
				$this->global_model->setNumberFormat($sales['6m']) . ' ' . $unitCode,
				$this->global_model->setNumberFormat(ceil($eoqs['6m'])) . ' ' . $unitCode,
				'-',
				$this->global_model->setNumberFormat($sales['12m']) . ' ' . $unitCode,
				$this->global_model->setNumberFormat(ceil($eoqs['12m'])) . ' ' . $unitCode,
				'-',
			];
		}

		// Response
		$output = [
			'draw'            => intval($draw),
			'recordsTotal'    => $totalCount,
			'recordsFiltered' => $filteredCount,
			'data'            => $data
		];

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($output));
	}
}