<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

require 'vendor/autoload.php';

#[AllowDynamicProperties]
class TransferController extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']); // Load the authentication helper
        $this->load->library(['form_validation', 'session']);
        $this->load->database();

        $this->load->model(['global_model', 'transfer_model', 'delivery_model', 'product_model']);
        $this->lang->load('info', 'english');

        $user = authenticate(); // Authenticate API key

        // Fetch orders for the authenticated user  == $user->id
        $this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user->id, 'warehouse_id');
        $this->user_id      =  $user->id;

        header('Content-Type: application/json');
    }

    public function transfer_orders()
    {
        $warehouseid = $this->warehouseid;
        $user_id     = $this->user_id;

        // Ensure page and limit are valid
        $page   = max(1, (int) ($this->input->get('page') ?? 1));
        $limit  = max(1, (int) ($this->input->get('limit') ?? 10));
        $offset = ($page - 1) * $limit;

        // Get search filter and sorting
        $search = $this->input->get('search');
        $sortDirection = strtolower($this->input->get('sort_date') ?? 'desc');
        $sortDirection = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc';

        // Query to get total records
        $this->db->from("transfers")
            ->where([
                'assign_id' => $user_id,
                'warehouse_id' => $warehouseid,
                'received' => 0
            ]);

        // Apply search filter
        if (!empty($search)) {
            $this->db->group_start()
                ->like('transfer_code', $search)
                ->group_end();
        }
        $total_records = $this->db->count_all_results(); // Get total records before pagination

        // Query to fetch transfer orders with pagination == Outbound orders
        $this->db->select("transfer_id, transfer_code, datetime, destination_id, loaded, packed, picked, received, received_endside, unloaded, approved, approval_endside")
            ->from("transfers")
            ->where("( (assign_id = {$user_id} AND warehouse_id = {$warehouseid}) 
            OR 
            (assign_id_endside = {$user_id} AND destination_id = {$warehouseid})
        )")
            ->order_by('transfer_id', $sortDirection)
            ->limit($limit, $offset);

        $result = $this->db->get()->result();

        // OPTIMIZATION: Batch fetch all transfer data at once
        $transferIds = array_column($result, 'transfer_id');
        $transferData = [];
        
        if (!empty($transferIds)) {
            // Batch fetch approved quantities and product data
            $approvedQuery = $this->db->select("ta.transfer_id, SUM(ta.qty_appr) as total_quantity,
                GROUP_CONCAT(p.product_barcode) as barcodes,
                GROUP_CONCAT(p.sku_part_number) as sku_part_numbers
            ")
                ->from('transfer_approved ta')
                ->join('products p', 'p.product_id = ta.product_id', 'left')
                ->where_in('ta.transfer_id', $transferIds)
                ->group_by('ta.transfer_id')
                ->get();
            
            foreach ($approvedQuery->result() as $row) {
                $transferData[$row->transfer_id] = [
                    'total_quantity' => (int)$row->total_quantity,
                    'barcodes' => !empty($row->barcodes) ? explode(',', $row->barcodes) : [],
                    'product_skus' => !empty($row->sku_part_numbers) ? explode(',', $row->sku_part_numbers) : []
                ];
            }
            
            // Batch fetch received quantities
            $receivedQuery = $this->db->select("transfer_id, SUM(qty_appr) as total_quantity")
                ->from('transfer_received')
                ->where_in('transfer_id', $transferIds)
                ->group_by('transfer_id')
                ->get();
            
            foreach ($receivedQuery->result() as $row) {
                if (!isset($transferData[$row->transfer_id])) {
                    $transferData[$row->transfer_id] = ['total_quantity' => 0, 'barcodes' => [], 'product_skus' => []];
                }
                $transferData[$row->transfer_id]['received_quantity'] = (int)$row->total_quantity;
            }

            // OPTIMIZATION: Batch fetch barcode_manage data for all transfers
            $barcodeQuery = $this->db->select('b.transfer_id, b.barcode, p.sku_part_number')
                ->from('barcode_manage b')
                ->join('products p', 'p.product_id = b.product_id', 'left')
                ->where_in('b.transfer_id', $transferIds)
                ->where('b.is_used', 1)
                ->order_by('b.transfer_id, b.id', 'ASC')
                ->get();
            
            $barcodeData = [];
            foreach ($barcodeQuery->result() as $row) {
                $barcodeData[$row->transfer_id][] = [
                    'barcode' => $row->barcode,
                    'sku_part_number' => $row->sku_part_number
                ];
            }

            // OPTIMIZATION: Batch fetch warehouse names
            $warehouseIds = array_unique(array_merge(
                array_column($result, 'destination_id'),
                array_column($result, 'warehouse_id')
            ));
            $warehouses = [];
            if (!empty($warehouseIds)) {
                $warehouseQuery = $this->db->select('id, warehouseName')
                    ->from('warehouses')
                    ->where_in('id', $warehouseIds)
                    ->get();
                foreach ($warehouseQuery->result() as $wh) {
                    $warehouses[$wh->id] = $wh->warehouseName;
                }
            }
        }

        // Process data
        $data = array_map(function ($row) use ($warehouseid, $transferData, $barcodeData, $warehouses) {
            $transferInfo = $transferData[$row->transfer_id] ?? [
                'total_quantity' => 0,
                'received_quantity' => 0,
                'barcodes' => [],
                'product_skus' => []
            ];
            
            $total_quantity = $transferInfo['total_quantity'];
            $barcodes = $transferInfo['barcodes'];
            $product_skus = $transferInfo['product_skus'];

            // Use pre-fetched barcode data
            $barcode_values = [];
            if (isset($barcodeData[$row->transfer_id])) {
                $barcode_values = array_values(array_unique(array_filter(array_column($barcodeData[$row->transfer_id], 'barcode'))));
                if (empty($product_skus)) {
                    $product_skus = array_values(array_unique(array_filter(array_column($barcodeData[$row->transfer_id], 'sku_part_number'))));
                }
            }

            // Quantity for list: number of assigned serials; fallback to received > approved
            $list_quantity = count($barcode_values);
            if ($list_quantity === 0) {
                $list_quantity = $transferInfo['received_quantity'] ?? 0;
                if ($list_quantity === 0) {
                    $list_quantity = $total_quantity; // approved fallback
                }
            }

            if ($row->destination_id == $warehouseid) {
                $status = ($row->received_endside == 1) ? 'Done' : (($row->unloaded == 1) ? 'Unloaded' : (($row->loaded == 1) ? 'In-transit' : 'Pending'));
            } else {
                $status = $row->loaded ? 'Order Loaded' : ($row->packed ? 'Order Packed' : ($row->picked ? 'Order Picked' : 'Order not picked'));
            }

            return [
                'id' => $row->transfer_id,
                'type' => ($row->destination_id == $warehouseid ? 'Inbound' : 'Outbound'),
                'quantity' => (int)$list_quantity,
                'transfer_code' => $row->transfer_code,
                'skus' => $product_skus,
                'barcodes' => $barcode_values ?: $barcodes,
                'date' => date('d/m/Y', strtotime($row->datetime)),
                'destination_warehouse' => $warehouses[$row->destination_id] ?? 'Unknown',
                'order_status' => $status
            ];
        }, $result);

        // Return JSON Response
        echo json_encode([
            'status'  => !empty($data),
            'message' => !empty($data) ? 'Transfer Order list' : 'No data found',
            'data'    => [
                'order_list' => $data,
                'pagination' => [
                    'current_page'  => $page,
                    'per_page'      => $limit,
                    'total_records' => $total_records,
                    'total_pages'   => ceil($total_records / $limit)
                ]
            ]
        ]);
    }

    // api/packaging/scan-barcode/{transferId}
    public function scan_barcode($transferId)
    {
        $this->load->library('form_validation');

        // Get request headers and input data
        $contentType = $this->input->server('CONTENT_TYPE');
        $inputData   = strpos($contentType, 'application/json') !== false
            ? json_decode(file_get_contents("php://input"), true)
            : $this->input->post();

        // Validate input - either barcode OR sku must be provided
        $barcode = trim($inputData['barcode'] ?? '');
        $sku = trim($inputData['sku'] ?? '');

        if (empty($barcode) && empty($sku)) {
            echo json_encode(['status' => false, 'message' => 'Please enter a valid Barcode or SKU']);
            return;
        }

        // Check if transfer exists
        $transferData = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
        if (!$transferData) {
            echo json_encode(['status' => false, 'message' => 'Transfer order not found']);
            return;
        }

        $productId = null;
        $scanned_barcode = null;
        $barcodeRowId = null;

        // If SKU is provided, find the next available barcode for that product
        if (!empty($sku)) {
            // Find the product by SKU in this transfer (check both approved and received tables)
            $this->db->select('transfer_approved.product_id AS product_id');
            $this->db->from('transfer_approved');
            $this->db->join('products p', 'transfer_approved.product_id = p.product_id', 'left');
            $this->db->where('transfer_approved.transfer_id', $transferId);
            $this->db->where('p.sku_part_number', $sku);
            $productRow = $this->db->get()->row();

            if (!$productRow) {
                // Check in transfer_received table if not found in approved
                $this->db->select('transfer_received.product_id AS product_id');
                $this->db->from('transfer_received');
                $this->db->join('products p', 'transfer_received.product_id = p.product_id', 'left');
                $this->db->where('transfer_received.transfer_id', $transferId);
                $this->db->where('p.sku_part_number', $sku);
                $productRow = $this->db->get()->row();
            }

            if (!$productRow) {
                echo json_encode(['status' => false, 'message' => 'Product with SKU "' . $sku . '" not found in this transfer']);
                return;
            }

            $productId = $productRow->product_id;

            // Find the next available (unscanned) barcode for this product in this transfer
            $this->db->select('barcode, id');
            $this->db->from('barcode_manage');
            $this->db->where('product_id', $productId);
            $this->db->where('transfer_id', $transferId);
            $this->db->where('scan_status', 0);
            // Pick reserved-but-not-yet-consumed serials; consumption happens on successful scan
            $this->db->where('is_used', 0);
            $this->db->order_by('id', 'ASC');
            $this->db->limit(1);
            $barcodeRow = $this->db->get()->row();

            if (!$barcodeRow) {
                echo json_encode(['status' => false, 'message' => 'No available barcodes found for SKU "' . $sku . '" in this transfer']);
                return;
            }

            $scanned_barcode = $barcodeRow->barcode;
            $barcodeRowId = (int)$barcodeRow->id;

            // Do NOT mark scanned here; we will update exactly once below per order type using row id

        } else {
            // Original barcode scanning logic
            $this->db->select('product_id, id');
            $this->db->from('barcode_manage');
            $this->db->where("BINARY barcode = '{$barcode}'", null, false);
            // Allow reserved serials (is_used=0) to be scanned and marked used now
            $this->db->where('is_used', 0);
            $this->db->where('transfer_id', $transferId);
            $productData = $this->db->get()->row();

            if (!$productData) {
                echo json_encode(['status' => false, 'message' => 'Barcode does not exist']);
                return;
            }

            $productId = $productData->product_id;
            $scanned_barcode = $barcode;
            $barcodeRowId = (int)$productData->id;
        }

        // Check if the product exists in transfer_approved
        $query = $this->db->select('product_id, qty_appr')
            ->where('transfer_id', $transferId)
            ->where('product_id', $productId)
            ->get('transfer_approved');

        if ($query->num_rows() == 0) {
            echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.']);
            return;
        }

        $orderType = ($transferData->destination_id == $this->warehouseid) ? 'Inbound' : 'Outbound';

        if ($orderType == 'Outbound') {

            // Guard: when scanning via SKU path, $productData is not defined
            if (isset($productData) && $productData && isset($productData->scan_status) && $productData->scan_status == 1) {
                echo json_encode(['status' => false, 'message' => 'Barcode is already scanned']);
                return;
            }

            // Update scan status: mark only the specific serial as scanned AND used
            if ($barcodeRowId > 0) {
                $this->db->where(['id' => $barcodeRowId])->update('barcode_manage', ['scan_status' => 1, 'is_used' => 1]);
            }

            // Qty deduct from Inventory PER SERIAL SCAN (always 1 unit)
            $row = $query->row();
            $inv = array(
                'dateinventory' => date("Y-m-d"),
                'out_inv' => 1,
                'product_id' => $productId,
                'warehouse_id' => $this->warehouseid,
                'transfer_id' => $transferId,
                'lot' => $transferData->transfer_code,
                'user_id' => $this->user_id
            );

            if (!empty($inv)) {
                $this->db->insert('inventory', $inv);
            }

            // =========================

            // Check if all products in transfer_approved are scanned
            $query = $this->db->select('COUNT(*) as total, SUM(scan_status) as scanned')
                ->where('transfer_id', $transferId)
                ->get('transfer_approved');
            $result = $query->row();

            if ($result->total == $result->scanned) {
                $this->db->where('transfer_id', $transferId)
                    ->update('transfers', ['picked' => 1]);
            }

            // Fetch transfer details in a single query
            $this->db->select('d.*, dd.*, d.loaded as d_loaded, w.warehouseName as customer_name')
                ->from('transfers d')
                ->join('transfer_received dd', 'd.transfer_id = dd.transfer_id', 'left')
                ->join('warehouses w', 'w.id = d.destination_id', 'left')
                ->where('d.transfer_id', $transferId);
        }
        // === Outbound
        else {
            // === Inbound  // Update scan status for only the specific serial (inbound doesn't mark as used)
            if ($barcodeRowId > 0) {
                $this->db->where(['id' => $barcodeRowId])->update('barcode_manage', ['scan_status' => 1]);
            }

            // Add to Inventory PER SERIAL SCAN (always 1 unit)
            $inv = array(
                'dateinventory' => date("Y-m-d"),
                'inn' => 1,
                'out_inv' => 0,
                'product_id' => $productId,
                'warehouse_id' => $this->warehouseid,
                'transfer_id' => $transferId,
                'lot' => $transferData->transfer_code,
                'user_id' => $this->user_id
            );

            $this->db->insert('inventory', $inv);

            // Check if all products in transfer_received are scanned
            $query = $this->db->select('COUNT(*) as total, SUM(scan_status) as scanned')
                ->where('transfer_id', $transferId)
                ->get('transfer_received');
            $result = $query->row();

            if ($result->total == $result->scanned) {
                $this->db->where('transfer_id', $transferId)
                    ->update('transfers', ['unloaded' => 1]);

                // Ensure destination warehouse has product records; create if missing
                $receivedProducts = $this->db->select('product_id, destination_location, qty_appr')
                    ->where('transfer_id', $transferId)
                    ->get('transfer_received')
                    ->result();

                foreach ($receivedProducts as $rp) {
                    $exists = $this->db->select('product_id')
                        ->from('products')
                        ->where(['product_id' => $rp->product_id, 'warehouse_id' => $this->warehouseid])
                        ->limit(1)
                        ->get()
                        ->row();

                    if (!$exists) {
                        // Clone minimal product into destination warehouse
                        $src = $this->db->where('product_id', $rp->product_id)->get('products')->row_array();
                        if (!empty($src)) {
                            $clone = $src;
                            $clone['warehouse_id'] = $this->warehouseid;
                            $clone['asset_location'] = $rp->destination_location;
                            $clone['qty'] = 0; // qty is computed via inventories
                            unset($clone['product_id']);
                            $this->db->insert('products', $clone);
                        }
                    }
                }

                // Move scanned serials to destination warehouse and reset flags
                $this->db->where('transfer_id', $transferId);
                $this->db->where('scan_status', 1);
                $this->db->update('barcode_manage', [
                    'warehouse_id' => $this->warehouseid, // Destination warehouse
                    'is_used' => 0, // Available in new warehouse
                    'scan_status' => 0 // Reset scan status
                ]);

                // Update addstock_request rows matching moved barcodes to destination warehouse
                $this->db->where('barcode IN (
                    SELECT barcode FROM barcode_manage 
                    WHERE transfer_id = ' . (int)$transferId . '
                )');
                $this->db->update('addstock_request', [
                    'warehouse_id' => $this->warehouseid
                ]);
            }

            // Fetch transfer details in a single query
            $this->db->select('d.*, dd.*, d.loaded as d_loaded, w.warehouseName as customer_name')
                ->from('transfers d')
                ->join('transfer_received dd', 'd.transfer_id = dd.transfer_id', 'left')
                ->join('warehouses w', 'w.id = d.destination_id', 'left')
                ->where('d.transfer_id', $transferId);
        }

        $transferResults = $this->db->get()->result();

        if (empty($transferResults)) {
            echo json_encode(['status' => false, 'message' => 'No transfer details found']);
            return;
        }

        // Process transfer details
        $firstRow = $transferResults[0];

        $updatedTransferData = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
        // Determine order status
        $order_status = 'NA';

        if ($updatedTransferData->destination_id == $this->warehouseid) {
            $order_status = ($updatedTransferData->received_endside == 1) ? 'Done' : (($updatedTransferData->unloaded == 1) ? 'Unloaded' : (($updatedTransferData->loaded == 1) ? 'In-transit' : 'Pending'));
        } else {
            $order_status = $updatedTransferData->loaded ? 'Order Loaded' : ($updatedTransferData->packed ? 'Order Packed' : ($updatedTransferData->picked ? 'Order Picked' : 'Order not picked'));
        }

        $data = [
            'id'             => $firstRow->transfer_id,
            'customer_name'  => decodeHtmlEntity($firstRow->customer_name),
            'order_status'   => $order_status,
            'order_date'     => date('d/m/Y', strtotime($firstRow->datetime)),
            'transfer_code'  => $firstRow->transfer_code,
            'total_quantity' => 0,
            'products'       => []
        ];

        foreach ($transferResults as $row) {

            $data['total_quantity'] += $row->qty_appr;

            if ($orderType == 'Inbound') {
                $product_location = $this->global_model->getItemMultiConditions('transfer_received', ['product_id' => $row->product_id, 'transfer_id' => $row->transfer_id], 'destination_location');
                $scan_status      = $this->transfer_model->scanStatusTransferReceive($row->product_id, $row->transfer_id);
            } else {
                $product_location = $this->global_model->getItemMultiConditions('transfer_approved', ['product_id' => $row->product_id, 'transfer_id' => $row->transfer_id], 'pickup_location');
                $scan_status      = $this->transfer_model->scanStatusTransfer($row->product_id, $row->transfer_id);
            }

            $product_name = $this->global_model->getItem('products', 'product_id', $row->product_id, 'product_name');
            $data['products'][]    = [
                "product_id"       => $row->product_id ?? 0,
                "product_name"     => $product_name ?? "NA",
                "quantity"         => $row->qty_appr ?? 0,
                "barcode"          => $this->global_model->getItemMultiConditions('barcode_manage', ['product_id' => $row->product_id, 'transfer_id' => $row->transfer_id], 'barcode'),
                "scan_status"      => $scan_status,
                "product_location" => $product_location
            ];
        }

        // Build success message based on scan type
        $scanType = !empty($sku) ? 'SKU' : 'Barcode';
        $scanValue = !empty($sku) ? $sku : $scanned_barcode;

        echo json_encode([
            'status'  => true,
            'message' => $scanType . ' scanned successfully: ' . $scanValue,
            'data'    => $data,
            'scanned_barcode' => $scanned_barcode
        ]);
    }

    function update_order_status($transferId)
    {
        if (!ctype_digit($transferId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Order ID']);
            return;
        }

        $result = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);

        if (!empty($result)) {

            // Check if order is picked and packed
            if ($result->picked == 0) {
                echo json_encode(['status' => false, 'message' => 'Transfer order is not picked yet!']);
                return;
            }

            $transfer_id = $result->transfer_id;

            $packed      = ['packed' => 1];
            $this->db->where(['transfer_id' => $transfer_id]);
            $this->db->update('transfers', $packed);

            echo json_encode(['status' => true, 'message' => 'Marked as pack']);
            return;
        }
        echo json_encode(['status' => false, 'message' => 'Data not found']);
        return;
    }

    function packingslip($transferId)
    {
        if (!ctype_digit($transferId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Order ID']);
            return;
        }

        $result = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);

        if (!empty($result)) {

            if ($result->packed == '1') {
                $link = $this->generateTransferPackingSlip($transferId);
                echo json_encode(['status' => true, 'message' => 'Packing slip fetched', 'data' => ['link' => $link]]);
                return;
            } else {
                echo json_encode(['status' => false, 'message' => 'Currently order is not packed']);
                return;
            }
        }
        echo json_encode(['status' => false, 'message' => 'Data not found']);
        return;
    }

    // api/packaging/scan-barcode/{transferId}
    public function scan_package_slip($transferId)
    {
        // Get request headers
        $contentType = $this->input->server('CONTENT_TYPE');

        // Initialize input data
        $inputData   = [];

        // Check if request is JSON
        if (strpos($contentType, 'application/json') !== false) {
            $jsonInput = file_get_contents("php://input");
            $inputData = json_decode($jsonInput, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode([
                    'status'  => false,
                    'message' => 'Invalid JSON format'
                ]);
                return;
            }
        } else {
            // If not JSON, use form-data (POST)
            $inputData = $this->input->post();
        }

        // Validate barcode existence
        $scanCode = trim($inputData['scan_code'] ?? '');
        if (empty($scanCode)) {
            echo json_encode([
                'status' => false,
                'message' => 'Please enter a valid scan_code'
            ]);
            return;
        }

        $result   = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);

        if ($result) {

            // Check if order is picked and packed
            if ($result->picked == 0) {
                echo json_encode(['status' => false, 'message' => 'Transfer order is not picked yet!']);
                return;
            }

            if ($result->packed == 0) {
                echo json_encode(['status' => false, 'message' => 'Transfer order is not packed yet!']);
                return;
            }

            // update slip status - slip_scan_status  
            $transfer_id  = $result->transfer_id;
            $delivDate    = $result->datetime;

            $packingListCode = idate('Y', strtotime($delivDate)) . idate('d', strtotime($delivDate)) . idate('m', strtotime($delivDate)) . idate('z', strtotime($delivDate)) . substr(str_repeat(0, 3) . (intval($this->global_model->getLastId('transfers', 'transfer_id')) + 1), -3);

            if ($scanCode == $packingListCode) {

                $data = ['slip_scan_status' => 1];
                $this->db->where(['transfer_id' => $transfer_id]);
                $this->db->update('transfers', $data);

                echo json_encode(['status' => true, 'message' => 'Scanned successfully & maked as scanned']);
                return;
            } else {
                echo json_encode(['status' => false, 'message' => 'The scanned code does not match this order.']);
                return;
            }
        }

        echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
        return;
    }

    public function fetch_load_order_details($transferId)
    {
        // Validate transferId
        if (!is_numeric($transferId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Transfer ID']);
            return;
        }

        // Fetch transfer details
        $this->db->select('d.*, dd.*, d.loaded as d_loaded, w.warehouseName as customer_name, l.*')
            ->from('transfers d')
            ->join('transfer_approved dd', 'd.transfer_id = dd.transfer_id', 'left')
            ->join('warehouses w', 'w.id = d.destination_id', 'left')
            ->join('loadings l', 'd.transfer_id = l.transfer_id', 'left') // Correct alias usage
            ->where('d.warehouse_id', $this->warehouseid)
            ->where('d.transfer_id', $transferId);

        $transferData = $this->db->get()->row();

        if (!$transferData) {
            echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
            return;
        }

        // Check if order is picked and packed
        if ($transferData->picked == 0) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is not picked yet!']);
            return;
        }

        if ($transferData->packed == 0) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is not packed yet!']);
            return;
        }

        // Check if slip is scanned
        if ($transferData->slip_scan_status == 0) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is not scanned yet!']);
            return;
        }

        // Determine order status
        $orderStatus = 'NA';
        if ($transferData->d_loaded == 1) {
            $orderStatus = 'Order Loaded';
        } elseif ($transferData->packed == 1) {
            $orderStatus = 'Order Packed';
        } elseif ($transferData->picked == 1) {
            $orderStatus = 'Order Picked';
        } else {
            $orderStatus = 'Order Not Picked';
        }

        $total_quantity = $this->db->select_sum('qty_appr')
            ->where('transfer_id', $transferId)
            ->get('transfer_received')
            ->row()
            ->qty_appr;

        // Prepare response data
        $data = [
            'id'                  => $transferData->transfer_id,
            'customer_name'       => decodeHtmlEntity($transferData->customer_name),
            'order_status'        => $orderStatus,
            'order_date'          => date('d/m/Y', strtotime($transferData->datetime)),
            'transfer_code'       => $transferData->transfer_code,
            'total_quantity'      => (int)$total_quantity,
            'loading_date'        => $transferData->transport_date ?? null,
            'vehicle_registration' => $transferData->vehicle_registration ?? null,
            'driver_name'         => $transferData->driver_name ?? null,
            'driver_id_number'    => $transferData->driver_id_number ?? null
        ];

        echo json_encode(['status' => true, 'message' => 'Load transfer order details fetched successfully', 'data' => $data]);
    }

    public function load_transfer_order_status($transferId)
    {
        // Validate transferId
        if (!is_numeric($transferId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Order ID']);
            return;
        }

        // Retrieve order details along with delivery details in one query
        $this->db->select('t.transfer_id, t.picked, t.packed, t.slip_scan_status');
        $this->db->from('transfers t');
        $this->db->join('transfer_approved d', 't.transfer_id = d.transfer_id', 'left');
        $this->db->where('t.transfer_id', $transferId);

        $transferOrderData = $this->db->get()->row();

        if (!$transferOrderData) {
            echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
            return;
        }

        // Check required conditions
        if ($transferOrderData->picked == 0) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is not picked yet!']);
            return;
        }

        if ($transferOrderData->packed == 0) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is not packed yet!']);
            return;
        }

        if ($transferOrderData->slip_scan_status == 0) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is not scanned yet!']);
            return;
        }

        // Update order status
        $this->db->where('transfer_id', $transferId);
        $updateStatus = $this->db->update('transfers', ['loaded' => 1]);

        if ($updateStatus) {
            echo json_encode(['status' => true, 'message' => 'Transfer order loaded successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to update order status']);
        }
    }

    // 04/04/2025
    function add_product_in_warehouse($productid, $current_warehouse_id, $destination_location)
    {

        $product   = $this->db->where('product_id', $productid)->get('products')->row_array();

        $client_id = $this->global_model->getSingleRow('warehouse_access', ['user_id' => $product['client_id'], 'warehouse_id' => $current_warehouse_id], 'user_id')->user_id ?? NULL;

        $data = array(
            'product_name' => $product['product_name'],
            'product_picture' => $product['product_picture'],
            'product_unit' => $product['product_unit'],
            'sku_part_number' => $product['sku_part_number'],
            'product_barcode' => $product['product_barcode'],
            'department_id' => $product['department_id'],
            'description' => $product['description'],
            'category_id' => $product['category_id'],
            'sub_category_id' => $product['sub_category_id'],
            'project_name' => $product['project_name'],
            'pallet' => $product['pallet'],
            'asset_own_by' => $product['asset_own_by'],
            'ownership_current_custodian' => $product['ownership_current_custodian'],
            'shipper' => $product['shipper'],
            'inbound_wh_ups_date' => $product['inbound_wh_ups_date'],
            'inbound_trailer_trip_no' => $product['inbound_trailer_trip_no'],
            'trip_day' => $product['trip_day'],
            'awb_no' => $product['awb_no'],
            'item_condition' => $product['item_condition'],
            'po_no' => $product['po_no'],
            'original_delivery_date' => $product['original_delivery_date'],
            'ups_cost_estimation_sar' => $ups_cost = $product['ups_cost_estimation_sar'],
            'client_cost_estimation_sar' => $customer_cost = $product['client_cost_estimation_sar'],
            'warehouse_id' => $current_warehouse_id,
            'sqm' => $product['sqm'],
            'created_at' => date('Y-m-d'),
            'qty' => 0,
            'client_id' => $client_id,
            'asset_location' => $destination_location,
        );

        $this->db->insert('products', $data);
        $product_id = $this->db->insert_id();

        $dimension = $this->db->where('product_id', $productid)->get('dimensions')->row();
        $price     = $this->db->where('product_id', $productid)->get('price')->row();

        // **Dimension Table** 
        $dimension_data = array(
            'product_id' => $product_id,
            'length_pr'  => isset($dimension->length_pr) ? $dimension->length_pr : 0,
            'width_pr'   => isset($dimension->width_pr) ? $dimension->width_pr : 0,
            'height_pr'  => isset($dimension->height_pr) ? $dimension->height_pr : 0,
            'weight_pr'  => isset($dimension->weight_pr) ? $dimension->weight_pr : 0,
            'units_pr'   => isset($dimension->units_pr) ? $dimension->units_pr : 0
        );
        $this->db->insert('dimensions', $dimension_data);

        // **Price Table**
        $price_data = array(
            'cost' => isset($price->cost) ? $price->cost : 0,
            'selling_price' => isset($price->selling_price) ? $price->selling_price : 0,
            'warehouse_id' => $current_warehouse_id,
            'product_id' => $product_id,
        );
        $this->db->insert('price', $price_data);

        return $product_id;
    }

    public function verify_transfer_order($transferId)
    {
        // Validate transferId
        if (!is_numeric($transferId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Order ID']);
            return;
        }
        // Retrieve order details along with delivery details in one query
        $this->db->select('t.transfer_id, t.picked, t.packed, t.slip_scan_status, t.destination_id, t.received_endside');
        $this->db->from('transfers t');
        $this->db->join('transfer_approved d', 't.transfer_id = d.transfer_id', 'left');
        $this->db->where('t.transfer_id', $transferId);
        $transferOrderData = $this->db->get()->row();

        if (!$transferOrderData) {
            echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
            return;
        }
        // Check if already received
        if ($transferOrderData->received_endside == 1) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is already verified!']);
            return;
        }

        // Check required conditions
        if ($transferOrderData->picked == 0) {
            echo json_encode(['status' => false, 'message' => 'Transfer order is not picked yet!']);
            return;
        }

        // Update order status
        $this->db->where('transfer_id', $transferId);
        $updateStatus = $this->db->update('transfers', ['loaded' => 1, 'received_endside' => 1, 'received' => 1]);

        if ($updateStatus) {

            $getProducts = $this->global_model->RetreiveData('transfer_received', ['transfer_id' => $transferId]);

            // add approved quantity to the stock of the destination warehouse
            if (!empty($getProducts)) {
                foreach ($getProducts as $key => $val) {

                    // check product & insert if not available in warehouse
                    $pdestination_id = $transferOrderData->destination_id;

                    $checkProduct = $this->global_model->getSingleRow('products', ['product_id' => $val->product_id, 'warehouse_id' => $pdestination_id], 'product_id');

                    $addPr = $val->product_id; // Use original product_id
                    if (empty($checkProduct)) {
                        $productid = $val->product_id;

                        $location = $this->global_model->getSingleRow('transfer_received', ['product_id' => $productid, 'transfer_id' => $transferId], 'destination_location');

                        $addPr = $this->add_product_in_warehouse($productid, $pdestination_id, $location->destination_location);

                        if ($addPr) {
                            $updata = ['asset_location' => $val->destination_location];
                            $this->db->where(['warehouse_id' => $pdestination_id, 'product_id' => $addPr]);
                            $this->db->update('products', $updata);

                            $updata1 = ['new_product_id' => $addPr];
                            $this->db->where(['product_id' => $productid, 'transfer_id' => $transferId]);
                            $this->db->update('transfer_received', $updata1);
                        }
                    }
                            
                            // CRITICAL: Move serials from source warehouse to destination warehouse
                    // This should happen regardless of whether product exists in destination
                    $quantity = $val->qty_appr;
                    
                            // First, get the serials that were scanned for this transfer
                            $this->db->select('barcode, id');
                            $this->db->from('barcode_manage');
                            $this->db->where('transfer_id', $transferId);
                    $this->db->where('product_id', $val->product_id);
                            $this->db->where('scan_status', 1);
                            $scannedSerials = $this->db->get()->result();
                            
                            // Update these serials to belong to the destination warehouse
                            foreach ($scannedSerials as $serial) {
                                $this->db->where('id', $serial->id);
                                $this->db->update('barcode_manage', [
                                    'warehouse_id' => $pdestination_id,
                                    'is_used' => 0, // Reset to available in new warehouse
                                    'scan_status' => 0 // Reset scan status for new warehouse
                                ]);
                                
                        // CRITICAL: Update addstock_request table to reflect the new warehouse
                        // This prevents duplicate entries by updating existing ones instead of creating new ones
                                $this->db->where('barcode', $serial->barcode);
                        $this->db->where('product_id', $val->product_id);
                                $this->db->update('addstock_request', [
                                    'warehouse_id' => $pdestination_id,
                                    'status' => 'stocked' // Ensure it's marked as stocked in new warehouse
                                ]);
                    }

                    $inv[] = array(
                        'dateinventory' => date("Y-m-d"),
                        'inn'           => $val->qty_appr,
                        'product_id'    => $addPr ?? $val->product_id,
                        'warehouse_id'  => $pdestination_id,
                        'transfer_id'   => $transferId,
                        'lot'           => 'Transfer ' . $transferId,
                        'user_id'       => $this->user_id
                    );
                }
                if (!empty($inv)) {
                    $this->db->insert_batch('inventory', $inv);
                }
            }
            // ================
            echo json_encode(['status' => true, 'message' => 'Transfer order stock verified successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to update order status']);
        }
    }

    public function transfer_order_by_id($transferId)
    {
        // Validate transferId ========
        if (!is_numeric($transferId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Transfer ID']);
            return;
        }

        // Fetch transfer details along with assigned user check
        $this->db->select('t.*, w.warehouseName AS customer_name');
        $this->db->from('transfers t');
        $this->db->join('warehouses w', 't.destination_id = w.id', 'left');
        $this->db->where(['t.transfer_id' => $transferId]);

        $transferData = $this->db->get()->row();

        if (!$transferData) {
            echo json_encode(['status' => false, 'message' => 'No data found']);
            return;
        }

        // Determine order status
        $orderStatus = 'NA';

        if ($transferData->destination_id == $this->warehouseid) {
            $orderStatus = ($transferData->received_endside == 1) ? 'Done' : (($transferData->unloaded == 1) ? 'Unloaded' : (($transferData->loaded == 1) ? 'In-transit' : 'Pending'));
        } else {
            $orderStatus = $transferData->loaded ? 'Order Loaded' : ($transferData->packed ? 'Order Packed' : ($transferData->picked ? 'Order Picked' : 'Order not picked'));
        }

        // Build per-serial product list from barcode_manage (one row per serial)
        $warehouseid = $this->warehouseid;
        $orderType   = ($transferData->destination_id == $warehouseid) ? 'Inbound' : 'Outbound';

        $serialRows = $this->db->select('b.product_id, b.barcode, b.scan_status, p.product_name, p.sku_part_number, p.asset_location')
            ->from('barcode_manage b')
            ->join('products p', 'p.product_id = b.product_id', 'left')
            ->where(['b.transfer_id' => $transferId, 'b.is_used' => 1])
            ->order_by('b.id', 'ASC')
            ->get()
            ->result();

        // OPTIMIZATION: Batch fetch all location data at once
        $productIds = array_unique(array_column($serialRows, 'product_id'));
        $locationData = [];
        
        if (!empty($productIds)) {
            if ($orderType == 'Inbound') {
                // Batch fetch destination locations from transfer_received
                $locationQuery = $this->db->select('product_id, destination_location')
                    ->from('transfer_received')
                    ->where('transfer_id', $transferId)
                    ->where_in('product_id', $productIds)
                    ->get();
                foreach ($locationQuery->result() as $loc) {
                    $locationData[$loc->product_id] = $loc->destination_location;
                }
            } else {
                // Batch fetch pickup locations from transfer_approved
                $locationQuery = $this->db->select('product_id, pickup_location')
                    ->from('transfer_approved')
                    ->where('transfer_id', $transferId)
                    ->where_in('product_id', $productIds)
                    ->get();
                foreach ($locationQuery->result() as $loc) {
                    $locationData[$loc->product_id] = $loc->pickup_location;
                }
            }
        }

        $products = [];
        foreach ($serialRows as $row) {
            $productId = $row->product_id;

            // Use pre-fetched location data
            $location = $locationData[$productId] ?? '';
            if (empty($location)) {
                // Fallback to product's current asset_location if transfer location isn't set
                $location = $row->asset_location ?? '';
            }

            $products[] = [
                'product_id'       => (string)$productId,
                'product_name'     => $row->product_name ?? 'NA',
                'qty_appr'         => '1',
                'sku_part_number'  => $row->sku_part_number ?? 'NA',
                'product_location' => $location,
                'scan_status'      => (bool)$row->scan_status,
                'product_barcode'  => $row->barcode ?? ''
            ];
        }

        // Derive total quantity from serial count (fallback to received sum)
        $totalQty = count($products);
        if ($totalQty === 0) {
            $query = $this->db->select('SUM(qty_appr) as total_quantity')
                ->where('transfer_id', $transferData->transfer_id)
                ->get('transfer_received');
            $pQty = $query->row();
            $totalQty = (int)($pQty->total_quantity ?? 0);
        }

        // Prepare response data
        $data = [
            'id'             => $transferData->transfer_id,
            'customer_name' => decodeHtmlEntity($transferData->customer_name),
            'order_type'     => $orderType,
            'order_status'   => $orderStatus,
            'order_date'     => date('d/m/Y', strtotime($transferData->datetime)),
            'transfer_code'  => $transferData->transfer_code,
            'total_quantity' => (string)$totalQty,
            'products'       => $products
        ];

        echo json_encode(['status' => true, 'message' => 'Transfer Order details', 'data' => $data]);
    }

    // generating PDF & saved on Cloud (04042025)
    public function generateTransferPackingSlip($transferId)
    {
        require_once APPPATH . '../vendor/autoload.php';

        // Retrieve data from the database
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

        $deliveryCode   =   $transfer->transfer_code;

        $path = FCPATH . 'assets/img/Ups logo.svg';
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data1 = file_get_contents($path);
        $data['logo_base64'] = 'data:image/' . $type . ';base64,' . base64_encode($data1);

        // Load the view file and get the HTML content
        $html = $this->load->view('pickpack/transferPackingSlip', $data, true);

        // Setup DomPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Generate file content & save to temp
        $pdfContent = $dompdf->output();
        $fileName   = "Transfer_$deliveryCode.pdf";
        $tmpPath    = sys_get_temp_dir() . '/' . $fileName;
        file_put_contents($tmpPath, $pdfContent);

        // Upload to GCP
        $destination = 'uploads/pdfs/' . $fileName;
        $uploadResult = upload_to_gcp($tmpPath, $destination); // Define this helper separately

        // Delete the temp file after upload
        @unlink($tmpPath);

        // Optionally return signed URL or confirmation
        return get_gcp_signed_url($destination);
    }

    public function load_order_details_update()
    {
        header('Content-Type: application/json');

        // Step 1: Detect request type and extract input
        $contentType = $this->input->server('CONTENT_TYPE');
        $inputData   = [];

        if (strpos($contentType, 'application/json') !== false) {
            $jsonInput = file_get_contents("php://input");
            $inputData = json_decode($jsonInput, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['status' => false, 'message' => 'Invalid JSON format']);
                return;
            }
        } else {
            $inputData = $this->input->post();
        }

        // Step 2: Required fields validation
        $requiredFields = [
            'details_id' => 'Details ID',
        ];

        foreach ($requiredFields as $key => $label) {
            $value = trim($inputData[$key] ?? '');
            if (empty($value)) {
                echo json_encode(['status' => false, 'message' => "Please enter {$label}"]);
                return;
            }
            $inputData[$key] = $value; // sanitize and re-assign
        }

        $details_id = $this->input->post('details_id');
        $fileName = $fileName1 = '';

        // check details_id
        if (!empty($_FILES['driver_image']['name'])) {
            $fileName0 = $_FILES['driver_image']['name'];
            $phrase = substr(md5(uniqid(rand(), true)), 16, 16);
            $ext = '.' . pathinfo($fileName0, PATHINFO_EXTENSION);
            $fileName  = $phrase . $ext;
            $destination = 'uploads/driver/' . $fileName;
            $filePath    = $_FILES['driver_image']['tmp_name']; // Image file from form upload
            upload_to_gcp($filePath, $destination);
        }

        if (!empty($_FILES['vehicle_image']['name'])) {
            $fileName01  = $_FILES['vehicle_image']['name'];
            $phrase1 = substr(md5(uniqid(rand(), true)), 16, 16);
            $ext1 = '.' . pathinfo($fileName01, PATHINFO_EXTENSION);
            $fileName1   = $phrase1 . $ext1;
            $destination1 = 'uploads/vehicle/' . $fileName1;
            $filePath1 = $_FILES['vehicle_image']['tmp_name']; // Image file from form upload
            upload_to_gcp($filePath1, $destination1);
        }

        $loading['driver_name'] = $this->global_model->sanitizeString($this->input->post('driver_name'));
        $loading['vehicle_registration'] = $this->global_model->sanitizeString($this->input->post('vehicle_registration'));
        $loading['driver_id_number'] = $this->global_model->sanitizeString($this->input->post('driver_id_number'));
        $loading['drive_image']      = $fileName;
        $loading['vehicle_image']    = $fileName1;

        // Check if the record exists
        $this->db->where(['transfer_id' => $details_id, 'reference' => 'Transfer']);
        $exists = $this->db->get('loadings')->num_rows();

        if ($exists > 0) {

            // Record exists, perform update 
            $this->db->where('transfer_id', $details_id);
            $updateLoading = $this->db->update('loadings', $loading);
        } else {

            // Record doesn't exist, perform insert
            $loading['reference_id'] = 0;
            $loading['reference'] = 'Transfer';
            $loading['transfer_id'] = $details_id;
            $updateLoading = $this->db->insert('loadings', $loading);
        }

        if ($updateLoading) {
            echo json_encode(['status' => true, 'message' => 'Details updated successfully.', 'loading' => $loading]);
            return;
        }

        // Final fallback
        echo json_encode(['status' => false, 'message' => 'Details not updated.']);
    }

    public function transfer_orders_count()
    {
        $warehouseid = $this->warehouseid;
        $user_id     = $this->user_id;

        // Ensure page and limit are valid
        $page   = max(1, (int) ($this->input->get('page') ?? 1));
        $limit  = max(1, (int) ($this->input->get('limit') ?? 10));
        $offset = ($page - 1) * $limit;

        // Get search filter and sorting
        $search = $this->input->get('search');
        $sortDirection = strtolower($this->input->get('sort_date') ?? 'desc');
        $sortDirection = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc';

        // List relevant transfers for this user (same visibility rules as listing API)
        $this->db->select("transfer_id, transfer_code, datetime, destination_id, loaded, packed, picked, received, received_endside, unloaded")
            ->from("transfers")
            ->where("( (assign_id = {$user_id} AND warehouse_id = {$warehouseid}) 
            OR 
            (assign_id_endside = {$user_id} AND destination_id = {$warehouseid})
        )")
            ->order_by('transfer_id', $sortDirection)
            ->limit($limit, $offset);

        $result = $this->db->get()->result();

        // Process data
        $data = array_map(function ($row) use ($warehouseid) {
            // Fetch total quantity and barcodes
            $query = $this->db->select("
            SUM(qty_appr) as total_quantity, 
            (SELECT GROUP_CONCAT(p.product_barcode) 
             FROM transfer_approved ta 
             JOIN products p ON p.product_id = ta.product_id 
             WHERE ta.transfer_id = " . $this->db->escape($row->transfer_id) . ") as barcodes")
                ->where('transfer_id', $row->transfer_id)
                ->get('transfer_approved');

            $pQty = $query->row();

            // Ensure pQty is not null
            $total_quantity  = !empty($pQty->total_quantity) ? $pQty->total_quantity : 0;
            $barcodes        = !empty($pQty->barcodes) ? explode(',', $pQty->barcodes) : [];
            $getBarcodes     = $this->global_model->get_barcodes_in_array(['transfer_id' => $row->transfer_id]);
            $barcode_values = array_column($getBarcodes, 'barcode');

            if ($row->destination_id == $warehouseid) {
                $statusFor = 1;
                $status = ($row->received_endside == 1) ? 'Done' : (($row->unloaded == 1) ? 'Unloaded' : (($row->loaded == 1) ? 'In-transit' : 'Pending'));
            } else {
                $statusFor = 2;
                $status = $row->loaded ? 'Order Loaded' : ($row->packed ? 'Order Packed' : ($row->picked ? 'Order Picked' : 'Order not picked'));
            }

            return [
                'status_for' => $statusFor,
                'order_status' => $status
            ];
        }, $result);

        // Count pending orders: inbound (destination=user warehouse): anything not Done
        // outbound (origin=user warehouse): anything not Order Loaded
        $count = 0;
        foreach ($data as $row) {
            if ($row['status_for'] == 1) {
                if ($row['order_status'] !== 'Done') { $count++; }
            } else {
                if ($row['order_status'] !== 'Order Loaded') { $count++; }
            }
        }
        return (int)$count;
    }

    public function nav_menu_counts()
    {
        $user = authenticate(); // Authenticate API key
        $user_id = $user->id;

        // Step 1: Get warehouse IDs the user has access to
        $warehouseAccess = $this->db->select('warehouse_id')
            ->where('user_id', $user_id)
            ->get('warehouse_access')
            ->result_array();

        // Step 2: Extract only the warehouse_id values into a flat array
        $warehouseIds = array_column($warehouseAccess, 'warehouse_id');

        // Ensure warehouse ID is valid
        if (empty($warehouseIds)) {
            echo json_encode(['status' => false, 'message' => 'Warehouse not found', 'data' => []]);
            return;
        }

        // ======= Query order counts (Outbound deliveries assigned to this user) =======
        $this->db->select([
            "COUNT(CASE WHEN delivered = 0 THEN 1 END) AS pending_total",
            "COUNT(CASE WHEN picked = 0 AND packed = 0 AND delivered = 0 THEN 1 END) AS not_picked",
            "COUNT(CASE WHEN picked = 1 AND packed = 0 AND delivered = 0 THEN 1 END) AS picked",
            "COUNT(CASE WHEN picked = 1 AND packed = 1 AND delivered = 0 THEN 1 END) AS packed"
        ]);
        $this->db->from('deliveries');
        $this->db->where('assign_id', $user_id);
        $this->db->where_in('warehouse_id', $warehouseIds);
        $counting = $this->db->get()->row_array();

        $pending_total = (int) ($counting['pending_total'] ?? 0);
        $not_picked    = (int) ($counting['not_picked'] ?? 0);
        $picked        = (int) ($counting['picked'] ?? 0);
        $packed        = (int) ($counting['packed'] ?? 0);

        // ======= Stock-in count (Optimized) =======
        $this->db->from('addstock_request');
        $this->db->where('assign_id', $user_id);
        $this->db->where('status', 'assigned');
        $this->db->where_in('warehouse_id', $warehouseIds);
        $total_records_stock_in = $this->db->count_all_results();

        // ======= Stock Transfer count (Optimized) =======  
        $count = $this->transfer_orders_count();

        // ======= Cycle count =======
        $cycle_count = $this->db->from("stock_cycle_count")
            ->where('assign_id', $user_id)
            ->where('status', 'pending')
            ->where_in('warehouse_id', $warehouseIds)
            ->count_all_results();

        // ====== Prepare response data =======
        $data = [
            // Count only brand-new outbound orders (not picked/packed/delivered)
            'customers'      => $not_picked,
            'stock_in'       => $total_records_stock_in,
            'stock_transfer' => $count,
            'cycle_count'    => $cycle_count
        ];

        echo json_encode([
            'status'  => true,
            'message' => 'Navigation counts retrieved successfully',
            'data'    => $data
        ]);
    }
}
