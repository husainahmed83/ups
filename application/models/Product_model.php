<?php
class Product_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->database();
		$this->load->model('global_model');
	}

	//  in array CURRENT STOCK OF A PRODUCT
	public function getProductBarcodes($productId, $warehouseId)
	{
		$this->db->select("SUM(inn) as sumIn, SUM(out_inv) as sumOut");
		$this->db->from('inventory');
		$this->db->where('product_id', $productId);
		$this->db->where('warehouse_id', $warehouseId);
		$query = $this->db->get();

		$reservedQty = 0;
		$result = [
			'sumIn' => 0,
			'sumOut' => 0,
			'availableStock' => 0
		];


		if ($row = $query->row()) {
			$reservedQty = stockReserved($productId, $warehouseId);
			$result = [
				'sumIn' => $row->sumIn ? $row->sumIn : 0,
				'sumOut' => $row->sumOut ? $row->sumOut : 0,
				'availableStock' => ($row->sumIn - $row->sumOut - $reservedQty)
			];
		}

		return $result;
	}

	//TOTAL RESERVED QTY IN WAREHOUSE 
	public function totalStockReserved($warehouseId)
	{
		$this->db->select("SUM(inn) as sumIn, SUM(out_inv) as sumOut ");
		$this->db->from('inventory_tmp');
		$this->db->where('warehouse_id', $warehouseId);
		$query = $this->db->get();
		if ($row = $query->row()) {
			return ($row->sumOut - $row->sumIn);
		} else {
			return 0;
		}
	}

	//TOTAL NUMBER OF ITEMS IN WAREHOUSE 
	public function totalItems($warehouseId)
	{
		$this->db->select("SUM(inn) as sumIn, SUM(out_inv) as sumOut ");
		$this->db->from('inventory');
		$this->db->where('warehouse_id', $warehouseId);
		$query = $this->db->get();
		if ($row = $query->row()) {
			return ($row->sumIn - $row->sumOut);
		} else {
			return 0;
		}
	}

	//TOTAL PENDING STOCK REQUESTS IN WAREHOUSE
	public function totalPendingStockRequests($warehouseId)
	{
		$this->db->select("SUM(quantity) as totalPending");
		$this->db->from('addstock_request');
		$this->db->where('warehouse_id', $warehouseId);
		$this->db->where('status', 'requested');
		$query = $this->db->get();
		if ($row = $query->row()) {
			return $row->totalPending ? $row->totalPending : 0;
		} else {
			return 0;
		}
	}

	//TOTAL APPROVED BUT NOT STOCKED REQUESTS
	public function totalApprovedRequests($warehouseId)
	{
		$this->db->select("SUM(quantity) as totalApproved");
		$this->db->from('addstock_request');
		$this->db->where('warehouse_id', $warehouseId);
		$this->db->where('status', 'assigned');
		$query = $this->db->get();
		if ($row = $query->row()) {
			return $row->totalApproved ? $row->totalApproved : 0;
		} else {
			return 0;
		}
	}

	//GET STOCK REQUESTS BY STATUS
	public function getStockRequestsByStatus($warehouseId, $status = null, $limit = null, $offset = null)
	{
		$this->db->select('asr.*, p.product_name, p.sku_part_number, p.description, u.fullName as requested_by_name');
		$this->db->from('addstock_request asr');
		$this->db->join('products p', 'p.product_id = asr.product_id', 'left');
		$this->db->join('users u', 'u.id = asr.requested_by', 'left');
		$this->db->where('asr.warehouse_id', $warehouseId);
		
		if ($status) {
			$this->db->where('asr.status', $status);
		}
		
		$this->db->order_by('asr.created_datetime', 'DESC');
		
		if ($limit) {
			$this->db->limit($limit, $offset);
		}
		
		return $this->db->get()->result();
	}

	//COUNT STOCK REQUESTS BY STATUS
	public function countStockRequestsByStatus($warehouseId, $status = null)
	{
		$this->db->from('addstock_request');
		$this->db->where('warehouse_id', $warehouseId);
		
		if ($status) {
			$this->db->where('status', $status);
		}
		
		return $this->db->count_all_results();
	}

	public function alertItemList($warehouseId)
	{

		$login_member =  $this->session->userdata('userid');

		$users = $this->db->where('id', $login_member)->get('users')->row_array();

		$this->db->select("product_id, product_barcode, product_name, category_id");
		$this->db->where('warehouse_id', $warehouseId);
		$this->db->from('products');
		// if ($users['user_type'] == '10') {
		if (in_array($users['user_type'], getCustomerTypeIds() )) {
			$this->db->where('client_id', $login_member);
		}
		$records = $this->db->get();
		$content = '';
		foreach ($records->result() as $record) {
			$inventory = productInventory($record->product_id, $warehouseId);
			if ($inventory) {

				$product_name    = (!empty(trim($record->product_name))) ? $record->product_name : 'NA';
				$product_barcode = (!empty(trim($record->product_barcode))) ? $record->product_barcode : 'NA';
				$category        = $this->global_model->getItem('product_categories', 'category_id', $record->category_id, 'category_name');

				$content .= '<tr>';
				$content .= '<td>' . $product_barcode . '</td>';
				$content .= '<td>' . $product_name . '</td>';
				$content .= '<td>' . $category ?? 'NA' . '</td>';
				$content .= '<td>' . $this->global_model->setNumberFormat($inventory) . '</td>';
				$content .= '</tr>';
			}
		}
		return $content;
	}

	public function outOfStock($warehouseId)
	{

		$login_member =  $this->session->userdata('userid');
		$users = $this->db->where('id', $login_member)->get('users')->row_array();

		$this->db->select("client_id, product_barcode, product_name, category_id, product_id");
		$this->db->where('warehouse_id', $warehouseId);
		$this->db->from('products');

		// if ($users['user_type'] == '10') {
		if (in_array($users['user_type'], getCustomerTypeIds() )) {
			$this->db->where('client_id', $login_member);
		}
		$records = $this->db->get();
		$content = '';

		foreach ($records->result() as $record) {

			$product_name = $product_barcode = $category = $inventory = '';

			$product_name    = (!empty(trim($record->product_name))) ? $record->product_name : 'NA';
			$product_barcode = (!empty(trim($record->product_barcode))) ? $record->product_barcode : 'NA';
			$category        = $this->global_model->getItem('product_categories', 'category_id', $record->category_id, 'category_name');

			//product current stock
			$inventory = productInventory($record->product_id, $warehouseId);

			if ($inventory == 0) {
				$content .= '<tr>';
				$content .= '<td>' . $product_barcode ?? 'NA' . '</td>';
				$content .= '<td>' . $product_name ?? 'NA' . '</td>';
				$content .= '<td>' . $category ?? 'NA' . '</td>';
				$content .= '<td>' . $this->global_model->setNumberFormat($inventory) . '</td>';
				$content .= '</tr>';
			}
		}
		return $content;
	}

	//SINGLE PRODUCT VOLUME
	public function singleProductVolume($productId)
	{
		$this->db->select("length_pr, width_pr, height_pr");
		$this->db->from('dimensions');
		$this->db->where('product_id', $productId);
		$query = $this->db->get();

		if ($row = $query->row()) {

			return (floatval($row->length_pr) * floatval($row->width_pr) * floatval($row->height_pr) / 1000000);
		} else {

			return 0;
		}
	}

	//SINGLE PRODUCT WEIGHT
	public function singleProductWeight($productId)
	{
		$this->db->select("weight_pr");
		$this->db->from('dimensions');
		$this->db->where('product_id', $productId);
		$query = $this->db->get();
		if ($row = $query->row()) {
			return (floatval($row->weight_pr));
		} else {
			return 0;
		}
	}

	//PRODUCT INVENTORY VOLUME 
	public function productInventoryVolume($productId, $warehouseId)
	{
		$productInventory = productInventory($productId, $warehouseId);
		$productVolume = $this->singleProductVolume($productId);
		return $productInventory * $productVolume;
	}

	//TOTAL INVENTORY VOLUME
	public function totalInventoryVolume($warehouseId)
	{
		$this->db->select("product_id");
		$this->db->from('products');
		$records = $this->db->get();
		$totalVolume = 0;
		foreach ($records->result() as $record) {
			$productInventoryVolume = $this->productInventoryVolume($record->product_id, $warehouseId);
			$totalVolume += $productInventoryVolume;
		}
		return $totalVolume;
	}

	//ADDING THE LIST OF SHELVES WITH THEIR COLUMES
	public function addStockRacking($volume, $nbShelves)
	{
		$nbAsiles  		  = intval($this->warehouse_model->nb_aisles($this->session->userdata('warehouseid')));
		$nbRacksPerLine   = intval($this->warehouse_model->nb_racks_per_line($this->session->userdata('warehouseid')));
		$nbShelvesPerRack = intval($this->storage_model->nb_shelves_rack($this->session->userdata('warehouseid')));

		$asileArr = array();

		for ($i = 1; $i < ($nbAsiles * 3); $i++) {
			array_push($asileArr, $i);
			$i += 2;
		}
		$content = '';
		$fullShelfVolume = floatval($this->storage_model->max_shelf_volume($this->session->userdata('warehouseid')));
		$lastShelfVolume = floatval($volume) - (($nbShelves - 1) * $fullShelfVolume);

		for ($i = 0; $i <= $nbShelves - 2; $i++) {
			$content .= '<tr id="addStockTableRow' . $i . '">';
			$content .= '<td><div class="form-group">
								<input type="number" min="0" step="0.01" name="shelfVolume[]" id="shelfVolume' . $i . '" value="' . $fullShelfVolume . '" class="form-control form-control-sm" placeholder="' . $this->lang->line("volume") . '" READONLY>
								</div></td>';

			$content .= '<td><div class="form-group">
							<select class="form-control select2" name="addStockRow[]" id="addStockRow' . $i . '" REQUIRED >
							<option value=""></option>';
			for ($k = 1; $k <= $nbRacksPerLine; $k++) {
				$content .= '<option value="' . $k . '">' . $k . '</option>';
			}
			$content .= '</select></div></td>';
			$content .= '<td><div class="form-group">
							<select class="form-control select2" name="addStockLine[]" id="addStockLine' . $i . '" REQUIRED >
							<option value=""></option>';
			$c = 0;
			for ($j = 1; $j <= ($nbAsiles * 3); $j++) {
				if (!in_array(($j - 1), $asileArr)) {
					$c++;
					$content .= '<option value="' . $j . '">' . $c . '</option>';
				}
			}
			$content .= '</select></div></td>';
			$content .= '<td><div class="form-group d-flex">
							<select class="form-control select2 add-stock-shelf" name="addStockShelf[]" id="addStockShelf' . $i . '" REQUIRED >
								<option value=""></option>';
			for ($l = 1; $l <= $nbShelvesPerRack; $l++) {
				$content .= '<option value="' . $l . '">' . $l . '</option>';
			}
			$content .= '</select>';
			$content .= '</div></td>';
			$content .= '</tr>';
			//$content .='<tr><td colspan="4"><span id="errorLocation'.$i.'"></span>';
		}
		$content .= '<tr id="addStockTableRow' . ($nbShelves - 1) . '">';
		$content .= '<td><div class="form-group">
							<input type="number" min="0" step="0.01" name="shelfVolume[]" id="shelfVolume' . ($nbShelves - 1) . '" value="' . $lastShelfVolume . '" class="form-control form-control-sm" placeholder="' . $this->lang->line("volume") . '" READONLY>
							</div></td>';
		$content .= '<td><div class="form-group">
							<select class="form-control select2" name="addStockRow[]" id="addStockRow' . $i . '" REQUIRED >
							<option value=""></option>';
		for ($k = 1; $k <= $nbRacksPerLine; $k++) {
			$content .= '<option value="' . $k . '">' . $k . '</option>';
		}
		$content .= '<td><div class="form-group">
							<select class="form-control select2" name="addStockLine[]" id="addStockLine' . $i . '" REQUIRED >
							<option value=""></option>';
		$c = 0;
		for ($j = 1; $j <= ($nbAsiles * 3); $j++) {
			if (!in_array(($j - 1), $asileArr)) {
				$c++;
				$content .= '<option value="' . $j . '">' . $c . '</option>';
			}
		}
		$content .= '</select></div></td>';
		$content .= '<td><div class="form-group">
							<select class="form-control select2 add-stock-shelf" name="addStockShelf[]" id="addStockShelf' . $i . '" REQUIRED >
								<option value=""></option>';
		for ($l = 1; $l <= $nbShelvesPerRack; $l++) {
			$content .= '<option value="' . $l . '">' . $l . '</option>';
		}
		$content .= '</select></div></td>';
		$content .= '</tr>';
		//$content .='<tr><td colspan="4"><span id="errorLocation'.($nbShelves-1).'"></span>';
		return $content;
	}

	//PRODUCT MOVEMENTS
	public function displayProductMvt($productId)
	{
		$content = '';
		$this->db->select("*");
		$this->db->from('inventory');
		$this->db->where('product_id', $productId);
		$this->db->where('warehouse_id', $this->session->userdata('warehouseid'));
		$records = $this->db->get();
		$stock = 0;
		$reference = '';
		if ($records->result()) {
			foreach ($records->result() as $record) {
				$product_unit = $this->global_model->getItem('products', 'product_id', $productId, 'product_unit');
				$content .= '<tr class="inventory-row">';
				$content .= '<td>' . date("d-m-Y", strtotime($record->dateinventory)) . '</td>';
				if ($record->inn > 0) {
					$content .= '<td>' . $this->lang->line("stock_in") . '</td>';
				} elseif ($record->out_inv > 0) {
					$content .= '<td>' . $this->lang->line("stock_out") . '</td>';
				}
				$content .= '<td class="text-right">' . $this->global_model->setNumberFormat($stock) . ' ' . $this->global_model->getProductUnit($record->product_id) . '</td>';
				if ($record->inn > 0) {
					$content .= '<td class="text-right text-success">' . $this->global_model->setNumberFormat(floatval($record->inn)) . ' ' . $this->global_model->getProductUnit($record->product_id) . '</td>';
				} else {
					$content .= '<td class="text-right">' . $this->global_model->setNumberFormat(floatval($record->inn)) . ' ' . $this->global_model->getProductUnit($record->product_id) . '</td>';
				}
				$stock += floatval($record->inn);
				if ($record->out_inv > 0) {
					$content .= '<td class="text-right text-danger">' . $this->global_model->setNumberFormat(floatval($record->out_inv)) . ' ' . $this->global_model->getProductUnit($record->product_id) . '</td>';
				} else {
					$content .= '<td class="text-right">' . $this->global_model->setNumberFormat(floatval($record->out_inv)) . ' ' . $this->global_model->getProductUnit($record->product_id) . '</td>';
				}
				$stock -= floatval($record->out_inv);
				$content .= '<td class="text-right">' . $this->global_model->setNumberFormat($stock) . ' ' . $this->global_model->getProductUnit($record->product_id) . '</td>';
				if ($record->transfer_id != 0) {
					$reference = $this->lang->line("transfer_no") . $record->transfer_id;
				} elseif ($record->delivery_id != 0) {
					$reference = $this->lang->line("delivery_no") . $record->delivery_id;
				} elseif ($record->order_id != 0) {
					$reference = $this->lang->line("order_no") . $record->order_id;
				} elseif ($record->return_id != 0) {
					$reference = $this->lang->line("return_no") . $record->return_id;
				} elseif ($record->return_id != 0) {
					$reference = $this->lang->line("stock_request") . $record->stock_id;
				} else {
					$reference = $this->lang->line("new_stock") . $record->lot;
				}
				$content .= '<td>' . $reference . '</td>';
				$content .= '<td>' . $this->global_model->getItem('users', 'id', $record->user_id, 'fullName') . '</td>';

				if (!empty($record->stock_id)) {
					$content .= '<td>  <form method="post" action="' . base_url('products/viewrequestdetails') . '">
					<div class="row">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 justify-content-center">
							<input type="hidden" name="requestId" value="' . $record->stock_id . '" />
							<button type="submit" name="viewDetails" class="btn btn-primary btn-sm">
								<i class="fa fa-save mb-1"></i> &nbsp; ' . $this->lang->line('view_details') . '
							</button> </div> </div> </form> </td>';
				} else {
					$content .= '<td> - </td>';
				}
				$content .= '</tr>';
			}
		} else {
			$content =  '<tr class="inventory-row"><td colspan="8"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("no_mvt_found") . '</div></td></tr>';
		}
		return $content;
	}


	// INVENTORY BEFORE SPECIFIC DATE
	public function periodicInventory($productId, $endDate)
	{
		$inventory = 0;

		$this->db->select("SUM(inn) as sumIn, SUM(out_inv) as sumOut ");
		$this->db->from('inventory');
		$this->db->where('product_id', $productId);
		$this->db->where('warehouse_id', $this->session->userdata('warehouseid'));
		$this->db->where('dateinventory <= "' . date('Y-m-d', strtotime($endDate)) . '"');
		$query = $this->db->get();
		if ($row = $query->row()) {
			$inventory = $row->sumIn - $row->sumOut;
		} else {
			$inventory = 0;
		}
		return $inventory;
	}

	// AVERGAE INVENTORY IN A SPECIFIC PERIOD
	public function averageInventory($productId, $startDate, $endDate)
	{
		$beginingInventory = $this->periodicInventory($productId, $startDate);
		$endingInventory = $this->periodicInventory($productId, $endDate);
		return ($beginingInventory + $endingInventory) / 2;
	}

	// QTY SOLD IN A SPECIFIC PERIOD
	public function periodicSoldQty($productId, $startDate, $endDate)
	{
		$qtySold = 0;

		$this->db->select("SUM(out_inv) as sumOut ");
		$this->db->from('inventory');
		$this->db->where('product_id', $productId);
		$this->db->where('warehouse_id', $this->session->userdata('warehouseid'));
		$this->db->where('dateinventory BETWEEN "' . date('Y-m-d', strtotime($startDate)) . '" and "' . date('Y-m-d', strtotime($endDate)) . '"');
		$this->db->where('delivery_id !=', 0);
		$query = $this->db->get();
		if ($row = $query->row()) {
			$qtySold = $row->sumOut;
		} else {
			$qtySold = 0;
		}
		return $qtySold;
	}

	// INVENTORY TURNOVER IN A SPECIFIC PERIOD
	public function inventoryTurnover($productId, $startDate, $endDate)
	{
		$productCost = (float) ($this->global_model->getItem('price', 'product_id', $productId, 'cost') ?? 0);
		$soldQty = (float) $this->periodicSoldQty($productId, $startDate, $endDate);
		$soldCost = $productCost * $soldQty;
		$averageInventory = (float) $this->averageInventory($productId, $startDate, $endDate);
		if ($averageInventory > 0) {
			return (float) round($soldCost / $averageInventory, 2);
		} else {
			return 0;
		}
	}

	// ESTIMATED PERIOD TO SELL CURRENT STOCK
	public function estimatesSellingPeriod($productId, $startDate, $endDate)
	{
		$inventoryTurnover = (float) $this->inventoryTurnover($productId, $startDate, $endDate);
		if ($inventoryTurnover > 0) {
			return (float) round(365 / $inventoryTurnover, 1);
		} else {
			return 0;
		}
	}

	// INVENTORY BEFORE SPECIFIC DATE
	public function ordersReceived($productId, $startDate, $endDate)
	{
		$total = 0;

		$this->db->select("SUM(qty_appr) as sumIn");
		$this->db->from('order_received');
		$this->db->where('product_id', $productId);
		$this->db->where('warehouse_id', $this->session->userdata('warehouseid'));
		$this->db->where('date_reception BETWEEN "' . date('Y-m-d', strtotime($startDate)) . '" and "' . date('Y-m-d', strtotime($endDate)) . '"');
		$query = $this->db->get();
		if ($row = $query->row()) {
			$total = $row->sumIn;
		} else {
			$total = 0;
		}
		return $total;
	}

	//PRODUCT MOVEMENTS
	public function getSuppProducts($supplierId)
	{
		$content = '<option value="">' . $this->lang->line("select_product") . '</option>';
		$this->db->select("id, product_name, barcode");
		$this->db->from('supplier_product');
		$this->db->where('supplier_id', $supplierId);
		$this->db->where('status', 1);
		$this->db->where('warehouse_id', $this->session->userdata('warehouseid'));
		$records = $this->db->get();
		if ($records->result()) {
			foreach ($records->result() as $record) {
				$content .= '<option value="' . $record->id . '">' . $record->product_name . ' (' . $record->barcode . ')</option>';
			}
		} else {
			$content =  'noproducts';
		}
		return $content;
	}

	//ADD PRODUCT TO PACKAGE LIST 
	public function addProductToPackageList($prId, $qty)
	{
		$content = '';
		$content .= '<tr>';
		$content .= '<td><input type="hidden" name="packBarPrId[]" value="' . $prId . '">' . $this->global_model->getItem('products', 'product_id', $prId, 'product_barcode') . '</td>';
		$content .= '<td>' . $this->global_model->getItem('products', 'product_id', $prId, 'product_name') . '</td>';
		$content .= '<td class="text-right"><input type="hidden" name="packBarPrQty[]" value="' . $qty . '">' . $this->global_model->setNumberFormat($qty) . ' ' . $this->global_model->getProductUnit($prId) . '</td>';
		$content .= '<td class="text-center"><button type="button" class="btn btn-sm btn-danger removeRow" title="' . $this->lang->line('remove') . '"><i class="fa fa-times-circle"></i></button> </td>';
		$content .= '</tr>';
		return $content;
	}

	//INSERT PRODUCT QR CODE INFORMATION
	function insert_product_qr_data($qr)
	{
		$this->db->insert('product_qrcodes', $qr);
		return ($this->db->affected_rows());
	}

	public function get_products_by_user($user_id, $warehouse_id)
	{
		$user = $this->db->where('id', $user_id)->get('users')->row_array();

		// Apply warehouse & client filtering
		if (!empty($user) && in_array($user['user_type'], getCustomerTypeIds())) {
			$this->db->where('p.client_id', $user_id);
		} else if (!empty($user) && in_array($user['user_type'], getCustomRoleIds())) {
			$this->db->where('p.client_id', $user['created_by']);
		}

		$this->db->select('product_id, product_name, product_barcode');
		// Include SKU and description so UI can search them
		$this->db->select('sku_part_number, description');
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->order_by('product_id', 'DESC');
		$this->db->limit(500, 0);

		return $this->db->get('products as p')->result();
	}

	public function getProductsListUser($user_id, $warehouse_id)
	{
		$user = $this->db->where('id', $user_id)->get('users')->row_array();

		if (in_array($user['user_type'], getCustomerTypeIds() )) {
			$this->db->where('client_id', $user_id);
		}

		$this->db->select('product_id, product_name, product_barcode, sku_part_number, category_id, sub_category_id, client_id, product_picture, status, department_id');
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->order_by('product_id', 'DESC');
		return $this->db->get('products')->result();
	}

	public function get_last_barcode_by_product_id($productId)
	{
		// Step 1: Try to get last barcode from barcode_manage table
		$this->db->from('barcode_manage');
		$this->db->where('product_id', $productId);
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$query = $this->db->get();
		$getData = $query->row(); // returns null if no record

		if ($getData) {
			$barcode = $getData->barcode;

			// Split the barcode
			$parts = explode('-', $barcode);
			if (count($parts) !== 2) {
				return false; // invalid format
			}

			$main       = $parts[0];
			$currentNum = (int)$parts[1];
			$quantity   = isset($getData->qty) ? (int)$getData->qty : 0;
			$newNum = $currentNum + $quantity;
			return $main . '-' . $newNum;
		} else {
			// Step 2: Fallback to products table if barcode_manage is empty
			$this->db->select('product_barcode, sku_part_number');
			$this->db->from('products');
			$this->db->where('product_id', $productId);
			$query   = $this->db->get();
			$product = $query->row();
 
			if ($product) {
				if (!empty($product->product_barcode)) {
					return $product->product_barcode . '-0';
				} else {
					return $product->sku_part_number . '-0';
				}
			} else {
				return false; // no barcode in products table either
			}
		}
	}

	public function addBarcodeData($productId, $productQty)
	{
		// Get the last barcode for the product
		$getBarcode = $this->get_last_barcode_by_product_id($productId);

		if (!$getBarcode) {
			$lastNumber = 0; // If no barcode exists, start from 0
		} else {
			// Split the base barcode to extract the last number
			$parts = explode('-', $getBarcode);
			$lastNumber = isset($parts[1]) ? (int)$parts[1] : 0;
		}

		// Insert new barcodes starting from the last number
		for ($i = 1; $i <= $productQty; $i++) {
			$newBarcode = $parts[0] . '-' . ($lastNumber + $i);
			$data = [
				'product_id' => $productId,
				'barcode' => $newBarcode,
				'warehouse_id' => $this->session->userdata('warehouseid'),
				'created_datetime' => date('Y-m-d h:i:s'),
			];
			$this->db->insert('barcode_manage', $data);
		}
	}

	public function update_barcode_usage($product_id, $qty, $type = '', $type_id = '')
	{
		// type can be order/transfer/delivery/stock
		$updateId = [];
		if ($type == 'order') {
			$updateId = ['order_id' => $type_id];
		} else if ($type == 'transfer') {
			$updateId = ['transfer_id' => $type_id];
		} else if ($type == 'delivery') {
			$updateId = ['delivery_id' => $type_id];
		} else if ($type == 'stock') {
			$updateId = ['stock_id' => $type_id];
		} else if ($type == 'cycle') {
			$updateId = ['cycle_id' => $type_id];
		}

		// Fetch only the required number of unused barcodes
		// Order by created_datetime DESC to prioritize newly synced serials from addstock_request
		$this->db->where('product_id', $product_id);
		$this->db->where('is_used', 0);
		$this->db->where('scan_status', 0);
		$this->db->order_by('created_datetime', 'DESC');
		$this->db->limit($qty);
		$query = $this->db->get('barcode_manage');

		$barcodes = $query->result();

        if (!empty($barcodes)) {
            // Collect the IDs to update
            $ids_to_update = array_map(function ($row) {
                return $row->id; // primary key
            }, $barcodes);

            // Reserve barcodes by attaching contextual IDs only.
            // Do NOT set is_used here for any type; actual consumption happens on scan.
            // This prevents double-deduction (reservation + scan) in web vs mobile flows.
            $fieldsToUpdate = $updateId;

            $this->db->where_in('id', $ids_to_update);
            $this->db->update('barcode_manage', $fieldsToUpdate);

            return count($ids_to_update);
        }

		return 0; // Nothing updated
	}

	public function getProducts($limit, $start, $search = '')
	{
		// Load the cache driver
		$this->load->driver('cache');

		// Prepare cache key (hash search for safety)
		$warehouse_id = $this->session->userdata('warehouseid');
		$cache_key = 'products_' . $warehouse_id . '_' . $limit . '_' . $start . '_' . md5($search);

		// Try to get cached result
		if ($result = $this->cache->file->get($cache_key)) {
			return $result;
		}

		// Build query only if cache is empty
		$this->db->from('products p');
		$this->db->select([
			'p.product_id',
			'p.product_name',
			'p.product_barcode',
			'p.sku_part_number',
			'p.category_id',
			'p.sub_category_id',
			'p.client_id',
			'p.product_picture',
			'p.status',
			'p.created_at',
			'pc.category_name',
			'psc.sub_category_name',
			'u.fullName'
		]);
		$this->db->join('product_categories pc', 'pc.category_id = p.category_id', 'left');
		$this->db->join('product_sub_categories psc', 'psc.sub_category_id = p.sub_category_id', 'left');
		$this->db->join('users u', 'u.id = p.client_id', 'left');

		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('p.product_name', $search, 'after');
			$this->db->or_like('p.product_barcode', $search, 'after');
			$this->db->or_like('p.sku_part_number', $search, 'after');
			$this->db->or_like('pc.category_name', $search);
			$this->db->or_like('psc.sub_category_name', $search);
			$this->db->group_end();
		}

		$this->db->where('p.warehouse_id', $warehouse_id);
		$this->db->order_by('p.product_id', 'DESC');
		$this->db->limit($limit, $start);
		// Run the query
		$result = $this->db->get()->result();
		// Cache the result for 60 seconds
		$this->cache->file->save($cache_key, $result, 600);
		return $result;
	}

	public function getProductsForInvDatatable($start, $length, $search = '')
	{
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id = $this->session->userdata('userid');
		$user = $this->db->where('id', $user_id)->get('users')->row_array();
		
		// Add null checks to prevent errors
		if (empty($user) || !isset($user['user_type'])) {
			$conn1 = false;
		} else {
			$conn1 = in_array($user['user_type'], getCustomerTypeIds());
		}

		$this->db->select('product_id, product_name, product_barcode, sku_part_number, product_unit, client_id, product_picture, status');
		$this->db->from('products p');
		$this->db->where('p.warehouse_id', $warehouse_id);
		 
		if ($conn1) {
			$this->db->where('client_id', $user_id);
		}
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('p.product_barcode', $search, 'after');
			$this->db->or_like('p.sku_part_number', $search, 'after');
			$this->db->or_like('p.product_name', $search, 'after');
			$this->db->group_end();
		}

		$this->db->limit($length, $start);
		$this->db->order_by('p.product_id', 'DESC');
		$query = $this->db->get();
		return $query->result();
	}

	public function countFilteredInvProducts($search = '')
	{
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id      = $this->session->userdata('userid');
		$user 		  = $this->db->where('id', $user_id)->get('users')->row_array();
		
		// Add null checks to prevent errors
		if (empty($user) || !isset($user['user_type'])) {
			$conn1 = false;
		} else {
			$conn1 = in_array($user['user_type'], getCustomerTypeIds());
		}

		$this->db->from('products p');
		$this->db->where('p.warehouse_id', $warehouse_id);
		// if ($user['user_type'] == '10') {
		if ($conn1) {
			$this->db->where('client_id', $user_id);
		}
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('p.product_barcode', $search, 'after');
			$this->db->or_like('p.sku_part_number', $search, 'after');
			$this->db->or_like('p.product_name', $search, 'after');
			$this->db->group_end();
		}
		return $this->db->count_all_results();
	}

	public function getInvProductsListUser($user_id, $warehouse_id)
	{
		$user = $this->db->where('id', $user_id)->get('users')->row_array();
		$conn1 = in_array($user['user_type'], getCustomerTypeIds() );
 
		if ($conn1) {
			$this->db->where('client_id', $user_id);
		}

		$this->db->select('product_id, product_name, product_barcode, sku_part_number, product_unit, client_id, product_picture, products.status');
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->order_by('product_id', 'DESC');
		return $this->db->get('products')->result();
	}

	public function addBarcodeDataAPI($productId, $productQty, $warehouseId)
	{
		// Get a base barcode and numeric suffix start
		$getBarcode = $this->get_last_barcode_by_product_id($productId);
		$basePrefix = '';
		$lastNumber = 0;
		
		if (!empty($getBarcode)) {
			$parts = explode('-', $getBarcode);
			if (count($parts) >= 2 && is_numeric(end($parts))) {
				$lastNumber = (int) array_pop($parts);
				$basePrefix = implode('-', $parts);
			}
		}
		
		if (empty($basePrefix)) {
			// Derive base prefix from product barcode or SKU
			$this->db->select('product_barcode, sku_part_number');
			$this->db->from('products');
			$this->db->where('product_id', $productId);
			$product = $this->db->get()->row();
			if (!empty($product)) {
				$basePrefix = !empty($product->product_barcode) ? $product->product_barcode : ($product->sku_part_number ?? 'PR-' . (int)$productId);
			} else {
				$basePrefix = 'PR-' . (int)$productId;
			}
		}
		
		// Insert new barcodes starting from the last number
		for ($i = 1; $i <= (int)$productQty; $i++) {
			$newBarcode = $basePrefix . '-' . ($lastNumber + $i);
			$data = [
				'product_id' => (int)$productId,
				'barcode'    => $newBarcode,
				'warehouse_id' 	=> (int)$warehouseId,
				'is_used' => 0,
				'scan_status' => 0,
				'created_datetime' => date('Y-m-d H:i:s'),
			];
			$this->db->insert('barcode_manage', $data);
		}
	}

	//check barcode &  generate
	public function checkBarcodeData($productId, $warehouseId)
	{

		$getBarcodesCount = $this->db->where([
			'product_id' => $productId,
			'warehouse_id' => $warehouseId,
			'scan_status' => 0,
			'is_used' => 0
		])->count_all_results('barcode_manage');

		$getProductQtyCount = productInventory($productId, $warehouseId);

		if ($getProductQtyCount > $getBarcodesCount) {
			$neededQty = $getProductQtyCount - $getBarcodesCount;
			// Replace auto-generation with real serial sync from addstock_request
			$this->syncBarcodesFromAddstock($productId, $warehouseId, $neededQty);
		}
	}

	/**
	 * Re-sync an existing delivery to use real serial numbers
	 * Replaces auto-generated barcodes with actual stock serials
	 * 
	 * @param int $deliveryId Delivery ID to re-sync
	 * @return array Result with status and message
	 */
	public function resyncDeliveryBarcodes($deliveryId)
	{
		// Get all products and quantities for this delivery
		$deliveryDetails = $this->db->select('product_id, qty, warehouse_id')
			->from('delivery_details')
			->where('delivery_id', $deliveryId)
			->get()
			->result();

		if (empty($deliveryDetails)) {
			return ['status' => false, 'message' => 'No delivery details found'];
		}

		$resyncedCount = 0;
		foreach ($deliveryDetails as $detail) {
			// Delete old auto-generated barcodes for this product+delivery
			$this->db->where('product_id', $detail->product_id);
			$this->db->where('delivery_id', $deliveryId);
			$this->db->delete('barcode_manage');

			// Sync real serials from addstock_request
			$synced = $this->syncBarcodesFromAddstock(
				$detail->product_id, 
				$detail->warehouse_id, 
				$detail->qty, 
				'delivery', 
				$deliveryId
			);

			// Mark them as used for this delivery
			$this->update_barcode_usage($detail->product_id, $detail->qty, 'delivery', $deliveryId);
			
			$resyncedCount += $synced;
		}

		return [
			'status' => true, 
			'message' => "Re-synced {$resyncedCount} real serial numbers for delivery {$deliveryId}"
		];
	}

	/**
	 * Sync real serial numbers from addstock_request into barcode_manage
	 * This replaces auto-generation to use actual stock serials
	 * 
	 * @param int $productId Product ID
	 * @param int $warehouseId Warehouse ID
	 * @param int $neededQty How many barcodes needed
	 * @param string $context 'delivery', 'transfer', 'stock', 'cycle', 'order'
	 * @param int $contextId The delivery_id, transfer_id, etc.
	 * @return int Number of barcodes synced/reserved
	 */
	public function syncBarcodesFromAddstock($productId, $warehouseId, $neededQty, $context = '', $contextId = 0, 
        $status = ['stocked', 'assigned'])
	{
		// Get available serials from addstock_request for this product+warehouse
		// that have not been used elsewhere
		$this->db->select('ar.barcode, ar.request_id, ar.storage_location');
		$this->db->from('addstock_request ar');
		$this->db->where('ar.product_id', $productId);
		$this->db->where('ar.warehouse_id', $warehouseId);
		$this->db->where('ar.barcode IS NOT NULL');
		$this->db->where('ar.barcode !=', '');
		$this->db->where_in('ar.status', $status);
		
		// Exclude barcodes already used in barcode_manage
		$this->db->where("ar.barcode NOT IN (SELECT barcode FROM barcode_manage WHERE barcode IS NOT NULL AND is_used = 1)", null, false);
        $this->db->order_by('request_id', 'DESC');
		$this->db->limit($neededQty);
		$query = $this->db->get();
		$stockSerials = $query->result();

		if (empty($stockSerials)) {
			// No available serials in addstock_request
			return 0;
		}

		$syncedCount = 0;
		$contextField = '';
		if ($context == 'delivery') {
			$contextField = 'delivery_id';
		} elseif ($context == 'transfer') {
			$contextField = 'transfer_id';
		} elseif ($context == 'stock') {
			$contextField = 'stock_id';
		} elseif ($context == 'cycle') {
			$contextField = 'cycle_id';
		} elseif ($context == 'order') {
			$contextField = 'order_id';
		}

		// Batch insert all available serials at once (more efficient)
		$insertData = [];
		foreach ($stockSerials as $serial) {
			$insertData[] = [
				'product_id' => $productId,
				'barcode' => $serial->barcode,
				'warehouse_id' => $warehouseId,
				'is_used' => 0,
				'scan_status' => 0,
				'asset_location' => $serial->storage_location, // Map storage_location from addstock_request to asset_location in barcode_manage
				'created_datetime' => date('Y-m-d H:i:s'),
			];
		}
		
		if (!empty($insertData)) {
			// Use insert_batch for better performance
			$this->db->insert_batch('barcode_manage', $insertData);
			$syncedCount = count($insertData);
		}

		return $syncedCount;
	}

	public function getStockRequests_old(int $warehouseId, int $userId): array
	{
		// Fetch user info
		$user = $this->db->select('id, user_type, created_by')
			->from('users')
			->where('id', $userId)
			->limit(1)
			->get()
			->row();
		$checkCustomRole = $this->global_model->isCustomUser($userId);
 
		if (!$user) {
			return [];
		}
		$productIds = [];
		// Get subordinate user IDs
		// $creatorId = ($user->user_type > 10) ? $user->created_by : $user->id;
		$creatorId = in_array($user->user_type, getCustomRoleIds()) ? $user->created_by : $user->id;
		$userIdsArr = $this->db->select('id')
			->from('users')
			->where('created_by', $creatorId)
			->get()
			->result_array();

		// Extract IDs and ensure unique values
		$userIdsArr = array_column($userIdsArr, 'id');
		$userIdsArr[] = $creatorId; // Always include creator (admin/manager)
		$userIdsArr[] = $user->id;  // Always include self 
		$userIdsArr = array_unique($userIdsArr);

		// Step 1: Get products for given users
		$getProductsArr = $this->db->select("product_id")->from('products')->where_in('client_id', $userId)->get()->result_array();
		// Convert to flat array
		$productIds = array_column($getProductsArr, 'product_id');
		// Step 2: Get order_ids for those products

		// Start building the query
		$this->db->select('addstock_request.*')
			->from('addstock_request')
			->where('addstock_request.warehouse_id', $warehouseId);

		// Filter for manager/custom user
		if (in_array( $user->user_type, getCustomerTypeIds()) || in_array($user->user_type, getCustomRoleIds()) ) {
			$this->db->where_in('addstock_request.requested_by', $userIdsArr);
		}

		// Admin filter
		if ($user->user_type == 1) {

			$this->db->group_start()
				// 1) Show "requested" but not "user-requested"
				->group_start()
				->where_in('addstock_request.status', ['stocked', 'assigned', 'requested'])
				->where('addstock_request.status !=', 'user-requested')
				->group_end()

				// OR

				// 2) Show "cancelled" only if cancelled by admin
				->or_group_start()
				->where('addstock_request.status', 'cancelled')
				->where('addstock_request.request_updated_by', 1)
				->group_end()
				->group_end();
		} elseif (empty($checkCustomRole) && !in_array($user->user_type, getCustomerTypeIds()) ) {

			$this->db->group_start()
				// 1) Show "requested" but not "user-requested"
				->group_start()
				->where_in('addstock_request.status', ['stocked', 'assigned', 'requested'])
				->where('addstock_request.status !=', 'user-requested')
				->group_end()

				// OR

				// 2) Show "cancelled" only if cancelled by admin
				->or_group_start()
				->where('addstock_request.status', 'cancelled')
				->where('addstock_request.request_updated_by', 1)
				->group_end()
				->group_end();
		} elseif (!empty($productIds)) {
			$this->db->group_start(); // start OR group
			foreach (array_chunk($productIds, 1000) as $chunk) {
				$this->db->or_where_in('addstock_request.product_id', $chunk);
			}
			$this->db->group_end();
		}

		// Order by latest request
		$this->db->order_by('addstock_request.request_id', 'DESC');

		$result = $this->db->get()->result();

		return $result;
	}
	// ====================== Product page functions =============================

	// Use this if your stored procedure handles filtering, pagination, and ordering
	public function getProductsForDatatable($start, $length, $search = '')
	{
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id      = $this->session->userdata('userid');

		// Execute stored procedure
		$query = $this->db->query("CALL sp_get_filtered_products(?, ?, ?, ?, ?)", [
			$user_id,
			$warehouse_id,
			$search,
			(int)$start,
			(int)$length
		]);

		$result = $query->result();

		// ✅ Free the current result FIRST
		$query->free_result();

		// ✅ Then free pending results
		$this->free_up_db_results($this->db->conn_id);

		return $result;
	}

	public function countAllProducts()
	{
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id      = $this->session->userdata('userid');
		$user_id = ($user_id == 1) ? null : $user_id;

		$query = $this->db->query("CALL sp_count_filtered_products(?, ?, ?)", [
			$user_id,
			$warehouse_id,
			''
		]);

		$data = $query->result_array();

		// ✅ Free the current result FIRST
		$query->free_result();

		// ✅ Then clear any pending results
		$this->free_up_db_results($this->db->conn_id);

		return isset($data[0]['total']) ? (int)$data[0]['total'] : 0;
	}

	public function countFilteredProducts($search = '')
	{
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id      = $this->session->userdata('userid');
		$user_id = ($user_id == 1) ? null : $user_id;

		$query = $this->db->query("CALL sp_count_filtered_products(?, ?, ?)", [
			$user_id,
			$warehouse_id,
			$search
		]);

		$row = $query->row();
		$count = isset($row->total) ? (int)$row->total : 0;

		// ✅ Free the current result FIRST
		$query->free_result();

		// ✅ Then free pending results
		$this->free_up_db_results($this->db->conn_id);

		return $count;
	}

	private function free_up_db_results($mysqli)
	{
		// Loop through all pending result sets and free them
		while (mysqli_more_results($mysqli)) {
			mysqli_next_result($mysqli);
			if ($result = mysqli_store_result($mysqli)) {
				mysqli_free_result($result);
			}
		}
	}
 
	public function getStockRequests(int $warehouseId, int $userId): array
	{
		// Fetch user info
		$get_user_type = $this->db->where('id', $userId)->get('users')->row();

		if (!$get_user_type) {
			return []; // User not found
		}

		if (in_array($get_user_type->user_type, getCustomRoleIds()) ) {
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			$this->db->where_in('users.created_by', [$get_user_type->created_by, $userId]);
			$user_query = $this->db->get();
		 
		} else if ( in_array($get_user_type->user_type, getCustomerTypeIds()) ) {
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			$this->db->where_in('users.created_by', [ $userId]);
			$user_query = $this->db->get();
		 
		} else { 
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			// $this->db->where('users.created_by', $userId);
			$user_query = $this->db->get();
		}

		$userIdsArr = $user_query->num_rows() > 0 ? array_column($user_query->result_array(), 'id') : [];

		if (in_array($get_user_type->user_type, getCustomRoleIds()) || in_array($get_user_type->user_type, getCustomerTypeIds()) ) { //echo "if"; exit;
			$userIdsArr = array_merge($userIdsArr, [$userId, $get_user_type->created_by, ADMIN_ID]);
		 
		} else { //echo "else"; exit;
			$userIdsArr = array_merge($userIdsArr, [$userId, ADMIN_ID]);
		}

	 // print_r($userIdsArr); exit;
		// Step 2: Get products for given users
		$productIds = [];
		if (!empty($userIdsArr)) {
			$rows = $this->db->select('product_id')
				->from('products')
				->where_in('client_id', $userIdsArr)
				->get()
				->result_array();
			$productIds = array_column($rows, 'product_id');
		}

		// Step 3: Get request IDs for those products
		$requestIds = [];
		if (!empty($productIds)) {
			foreach (array_chunk($productIds, 1000) as $chunk) {
				$getRequestIds = $this->db->select("request_id")
					->from('addstock_request')
					->where_in('product_id', $chunk)
					->get()
					->result_array();
				$requestIds = array_merge($requestIds, array_column($getRequestIds, 'request_id'));
			}
			$requestIds = array_unique($requestIds); // avoid duplicates
		}

		$requestIds = array_filter($requestIds); // remove null/empty
		$userIdsArr = array_filter($userIdsArr); // remove null/empty

		// Determine status array
		if (in_array($get_user_type->user_type, getCustomRoleIds()) || in_array($get_user_type->user_type, getCustomerTypeIds())) {
			$statuses = ['stocked', 'assigned', 'requested', 'user-requested', 'user-cancelled'];
		} else {
			$statuses = ['stocked', 'assigned', 'requested', 'cancelled'];
		}
  
		// Prepare parameters for query binding
		$params = [$warehouseId];

		// Handle request_ids (convert to string for IN clause)
		if (!empty($requestIds)) {
			$requestIdsPlaceholder = implode(',', array_fill(0, count($requestIds), '?'));
			$params = array_merge($params, $requestIds);
		} else {
			$requestIdsPlaceholder = 'NULL'; // Use NULL if empty to avoid syntax error
		}

		// Handle user_ids (convert to string for IN clause)
		if (!empty($userIdsArr)) {
			$userIdsPlaceholder = implode(',', array_fill(0, count($userIdsArr), '?'));
			$params = array_merge($params, $userIdsArr);
		} else {
			$userIdsPlaceholder = 'NULL'; // Use NULL if empty to avoid syntax error
		}

		// Handle statuses
		$statusPlaceholder = implode(',', array_fill(0, count($statuses), '?'));
		$params = array_merge($params, $statuses);

		// Build the query with proper binding
		$sql = "SELECT * 
            FROM addstock_request 
            WHERE warehouse_id = ? 
            AND (request_id IN ($requestIdsPlaceholder) OR requested_by IN ($userIdsPlaceholder))
            AND status IN ($statusPlaceholder) 
            ORDER BY request_id DESC";

		$query = $this->db->query($sql, $params);
		$result = $query->result();

		// Debug (remove in production)
		//  echo $this->db->last_query(); exit;

		return $result;
	}

	//GET STOCK REQUESTS WITH SEARCH FUNCTIONALITY
	public function getStockRequestsWithSearch(int $warehouseId, int $userId, array $searchParams = []): array
	{
		// Fetch user info
		$get_user_type = $this->db->where('id', $userId)->get('users')->row();

		if (!$get_user_type) {
			return []; // User not found
		}

		if (in_array($get_user_type->user_type, getCustomRoleIds()) ) {
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			$this->db->where_in('users.created_by', [$get_user_type->created_by, $userId]);
			$user_query = $this->db->get();
		 
		} else if ( in_array($get_user_type->user_type, getCustomerTypeIds()) ) {
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			$this->db->where_in('users.created_by', [ $userId]);
			$user_query = $this->db->get();
		 
		} else { 
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			$user_query = $this->db->get();
		}

		$userIdsArr = $user_query->num_rows() > 0 ? array_column($user_query->result_array(), 'id') : [];

		if (in_array($get_user_type->user_type, getCustomRoleIds()) || in_array($get_user_type->user_type, getCustomerTypeIds()) ) {
			// Restrict to the customer and their sub-users ONLY. Do not include parent or ADMIN_ID
			$userIdsArr = array_merge($userIdsArr, [$userId]);
		} else {
			// Admin-like users can see their own plus admin-owned
			$userIdsArr = array_merge($userIdsArr, [$userId, ADMIN_ID]);
		}

		// Step 2: Get products for given users
		$productIds = [];
		if (!empty($userIdsArr)) {
			$rows = $this->db->select('product_id')
				->from('products')
				->where_in('client_id', $userIdsArr)
				->get()
				->result_array();
			$productIds = array_column($rows, 'product_id');
		}

		// Step 3: Get request IDs for those products
		$requestIds = [];
		if (!empty($productIds)) {
			foreach (array_chunk($productIds, 1000) as $chunk) {
				$getRequestIds = $this->db->select("request_id")
					->from('addstock_request')
					->where_in('product_id', $chunk)
					->get()
					->result_array();
				$requestIds = array_merge($requestIds, array_column($getRequestIds, 'request_id'));
			}
			$requestIds = array_unique($requestIds); // avoid duplicates
		}

		$requestIds = array_filter($requestIds); // remove null/empty
		$userIdsArr = array_filter($userIdsArr); // remove null/empty

		// Determine status array
		if (in_array($get_user_type->user_type, getCustomRoleIds()) || in_array($get_user_type->user_type, getCustomerTypeIds())) {
			$statuses = ['stocked', 'assigned', 'requested', 'user-requested', 'user-cancelled'];
		} else {
			$statuses = ['stocked', 'assigned', 'requested', 'cancelled'];
		}

		// Apply SKU-only filter if provided
		$skuFilter = null;
		if (!empty($searchParams['sku'])) {
			$skuFilter = trim($searchParams['sku']);
		}
  
		// Prepare parameters for query binding
		$params = [$warehouseId];

		// Handle request_ids (convert to string for IN clause)
		if (!empty($requestIds)) {
			$requestIdsPlaceholder = implode(',', array_fill(0, count($requestIds), '?'));
			$params = array_merge($params, $requestIds);
		} else {
			$requestIdsPlaceholder = 'NULL'; // Use NULL if empty to avoid syntax error
		}

		// Handle user_ids (convert to string for IN clause)
		if (!empty($userIdsArr)) {
			$userIdsPlaceholder = implode(',', array_fill(0, count($userIdsArr), '?'));
			$params = array_merge($params, $userIdsArr);
		} else {
			$userIdsPlaceholder = 'NULL'; // Use NULL if empty to avoid syntax error
		}

		// Handle statuses
		$statusPlaceholder = implode(',', array_fill(0, count($statuses), '?'));
		$params = array_merge($params, $statuses);

	// Build the base query - GROUP BY to show batches instead of individual serials
	// Show: MIN(request_id) as the "group ID", SUM(quantity) as total qty, COUNT as serial count
	// This makes approval easier: admin sees "customer ref - qty: 2" as ONE row to approve
	$sql = "SELECT 
				MIN(asr.request_id) as request_id,
				GROUP_CONCAT(asr.request_id ORDER BY asr.request_id SEPARATOR ',') as grouped_request_ids,
				asr.product_id,
				asr.date,
				asr.reference,
				asr.status,
				MAX(asr.assign_id) as assign_id,
				SUM(asr.quantity) as quantity,
				COUNT(asr.request_id) as serial_count,
				MIN(asr.barcode) as barcode,
				MIN(asr.created_datetime) as created_datetime,
				asr.requested_by,
				p.product_name, 
				p.sku_part_number, 
				p.description, 
				u.fullName as requested_by_name
            FROM addstock_request asr
            LEFT JOIN products p ON p.product_id = asr.product_id
            LEFT JOIN users u ON u.id = asr.requested_by
            WHERE asr.warehouse_id = ? 
            AND (asr.request_id IN ($requestIdsPlaceholder) OR asr.requested_by IN ($userIdsPlaceholder))
            AND asr.status IN ($statusPlaceholder)";

		// Add SKU-only search condition
		if (!empty($skuFilter)) {
			$sql .= " AND p.sku_part_number LIKE ?";
			$params[] = '%' . $skuFilter . '%';
		}

	// GROUP BY product, date, reference, status to show as one row
	$sql .= " GROUP BY asr.product_id, asr.date, asr.reference, asr.status, asr.requested_by, p.product_name, p.sku_part_number, p.description, u.fullName";
	$sql .= " ORDER BY MIN(asr.request_id) DESC";

		$query = $this->db->query($sql, $params);
		$result = $query->result();

		return $result;
	}

}
