<?php
class Warehouse_model extends CI_Model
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

	//WAREHOUSE TOTAL AREA
	public function warehouse_total_area($warehouseId)
	{
		$this->db->select("*");
		$this->db->from('warh_dimensions');
		$this->db->where('warehouseId', $warehouseId);
		$query = $this->db->get();
		$area = 0;
		if ($row = $query->row()) {
			$area = floatval($row->warhLength) * floatval($row->warhWidth) * floatval($row->warhHeigth);
		}
		return $area;
	}

	//STORAGE AREA
	public function storage_area($warehouseId)
	{
		$this->db->select("*");
		$this->db->from('storage_area');
		$this->db->where('warehouseId', $warehouseId);
		$query = $this->db->get();
		$area = 0;
		if ($row = $query->row()) {
			$area = floatval($row->StorageLength) * floatval($row->StorageWidth) * floatval($row->StorageHeight);
		}
		return $area;
	}

	//NUMBER OF AISLES
	public function nb_aisles($warehouseId)
	{
		/* DESCRIPTION
			the racks will be disposed as following :
			- in the begining : 1 rack, then 1 aisle
			- at the end 1 rack and before it there is 1 aisle
			- the rest of the storage length will be divided by 2 racks superposed together followed by 1 aisle
			==> So the total number of aisles will be equal to the number of sets of 2 racks. It means , we will divide the storage length by (aisle+2 racks). then we will divide the number by 2 to get the number of aislea and by 4 to get the number of racks
			*/

		$storage_length  = $this->global_model->getItem('storage_area', 'warehouseId', $warehouseId, 'StorageLength');
		$aisle_width     = $this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'aisle');
		$rack_width      = $this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'rackWidth');

		if ($aisle_width > 0 and $rack_width > 0) {
			$totalAisles = floatval($storage_length) / (floatval($aisle_width) + (2 * floatval($rack_width)));
		} else {
			$totalAisles = 0;
		}

		return $totalAisles;
	}

	//NUMBER OF RACKS
	public function nb_racks($warehouseId)
	{
		/* DESCRIPTION
				------ See the description of the function nb_racks () ----
			*/
		$storage_length = $this->global_model->getItem('storage_area', 'warehouseId', $warehouseId, 'StorageLength');
		$aisle_width    = $this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'aisle');
		$rack_width     = $this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'rackWidth');

		// Fetch the values
		$storageWidth = floatval($this->global_model->getItem('storage_area', 'warehouseId', $warehouseId, 'StorageWidth'));
		$rackLength   = floatval($this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'rackLength'));

		// Check if the denominator is zero
		if ($rackLength > 0) {
			$racksByLine = floor($storageWidth / $rackLength);
		} else {
			$racksByLine = 0; // Handle the case where rackLength is zero 
			error_log("Warning: rackLength is zero for warehouseId: $warehouseId");
		}

		// ====== Add by Shikha 

		if ($aisle_width > 0 and $rack_width > 0) {
			$totalRacks = 2 * $racksByLine * (floatval($storage_length) / (floatval($aisle_width) + (2 * floatval($rack_width))));
		} else {
			$totalRacks = 0;
		}
		return $totalRacks;
	}

	//NUMBER OF RACKS PER LINE
	public function nb_racks_per_line($warehouseId)
	{

		/* number of racks by line = storage width / rack length */
		$storage_width = floatval($this->global_model->getItem('storage_area', 'warehouseId', $warehouseId, 'StorageWidth'));
		$rack_length   = floatval($this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'rackLength'));
		$racksByLine   = floatval($rack_length) > 0 ? floor($storage_width / $rack_length) : 0;
		return $racksByLine;
	}

	//NUMBER OF SHELVES IN ALL STORAGE AREA
	public function nb_shelves($warehouseId)
	{
		$rack_height = $this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'rackHeight');
		$shelf_height = $this->global_model->getItem('storage_racking', 'warehouseId', $warehouseId, 'shelfHeight');
		/* nb of shelves by rack = rack height / shelf height */
		if ($shelf_height > 0) {
			$shelves_rack = floor(floatval($rack_height) / floatval($shelf_height));
			$total_shelves = $this->nb_racks($warehouseId) * $shelves_rack;
		} else {
			$shelves_rack = 0;
			$total_shelves = 0;
		}
		return $total_shelves;
	}

	//GET VISUAL LOCATIONS 
	public function getRealLocation($lineNo)
	{
		$realLine = $this->global_model->getItem('storage_reallines', 'virtualLine', $lineNo, 'visualLine');
		return $realLine;
	}

    public function getDashboardStats($warehouse_id, $client_id = null)
	{
        $client_filter_inactive = $client_id !== null ? " AND client_id = ?" : "";
        $client_filter_total = $client_id !== null ? " AND client_id = ?" : "";

        $sql = "SELECT
				    (SELECT COUNT(*) FROM product_categories) AS ttl_product_categories,
					(SELECT COUNT(*) FROM product_sub_categories) AS ttl_product_sub_categories,
                    (SELECT COUNT(*) FROM products WHERE status = '0' AND warehouse_id = ?$client_filter_inactive) AS inactive_products,
                    (SELECT COUNT(*) FROM products WHERE warehouse_id = ?$client_filter_total) AS total_products,
					(SELECT COUNT(*) FROM suppliers WHERE warehouse_id = ?) AS total_suppliers,
					(SELECT COUNT(*) FROM suppliers WHERE status = '0' AND warehouse_id = ?) AS inactive_suppliers,
					(SELECT COUNT(*) FROM orders WHERE warehouse_id = ?) AS ttl_orders,
					(SELECT COUNT(*) FROM clientorders WHERE approved = '0' AND warehouse_id = ?) AS inapproved_cust_orders,
					(SELECT COUNT(*) FROM clientorders WHERE `approved` <= 2 AND (`approved` != 2 OR `request_updated_by` = 1) AND warehouse_id = ?) AS client_orders,
					(SELECT COUNT(*) FROM deliveries WHERE delivered = '0' AND warehouse_id = ?) AS undelivered_deliveries,
					(SELECT COUNT(*) FROM transfers WHERE loaded = '0' AND warehouse_id = ?) AS undelivered_transfers,
					(SELECT COUNT(*) FROM transfers WHERE warehouse_id = ?) AS transfers_count,
					(SELECT COUNT(*) FROM receivings WHERE `stored` = '0' AND warehouse_id = ?) AS unstored,
					(SELECT COUNT(*) FROM receivings WHERE warehouse_id = ?) AS count_receivings,
					(SELECT COUNT(*) FROM returns WHERE to_warehouse = ?) AS all_returns,
					(SELECT COUNT(*) FROM returns WHERE to_warehouse = ? AND transfer_id <> 0) AS transfer_returns,
					(SELECT COUNT(*) FROM returns WHERE to_warehouse = ? AND delivery_id <> 0) AS delivery_returns,
                    (
                        SELECT 
                            IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0)
                            - (
                                SELECT IFNULL(SUM(it.out_inv), 0) - IFNULL(SUM(it.inn), 0)
                                FROM inventory_tmp it
                                WHERE it.warehouse_id = ?
                            )
                        FROM inventory i 
                        WHERE i.warehouse_id = ?
                    ) AS total_inventory_qty,
					(SELECT COUNT(*) FROM addstock_request WHERE warehouse_id = ? AND status = 'requested') AS pending_stock_requests,
					(SELECT COUNT(*) FROM addstock_request WHERE warehouse_id = ? AND status = 'assigned') AS approved_stock_requests,
					(SELECT IFNULL(SUM(quantity), 0) FROM addstock_request WHERE warehouse_id = ? AND status = 'requested') AS pending_stock_qty,
					(SELECT IFNULL(SUM(quantity), 0) FROM addstock_request WHERE warehouse_id = ? AND status = 'assigned') AS approved_stock_qty
				FROM DUAL
			";

        $params = [];
        // inactive_products
        $params[] = $warehouse_id;
        if ($client_id !== null) { $params[] = $client_id; }
        // total_products
        $params[] = $warehouse_id;
        if ($client_id !== null) { $params[] = $client_id; }
        // the rest
        $params = array_merge($params, [
            $warehouse_id,    // total_suppliers
            $warehouse_id,    // inactive_suppliers
            $warehouse_id,    // ttl_orders
            $warehouse_id,    // inapproved_cust_orders
            $warehouse_id,    // client_orders
            $warehouse_id,    // undelivered_deliveries
            $warehouse_id,    // undelivered_transfers
            $warehouse_id,    // transfers_count
            $warehouse_id,    // unstored
            $warehouse_id,    // count_receivings
            $warehouse_id,    // all_returns
            $warehouse_id,    // transfer_returns
            $warehouse_id,    // delivery_returns
            $warehouse_id,    // total_inventory_qty (inventory_tmp adjustment)
            $warehouse_id,    // total_inventory_qty (inventory base)
            $warehouse_id,    // pending_stock_requests
            $warehouse_id,    // approved_stock_requests
            $warehouse_id,    // pending_stock_qty
            $warehouse_id     // approved_stock_qty
        ]);

        return $this->db->query($sql, $params)->row_array();
	}
}
