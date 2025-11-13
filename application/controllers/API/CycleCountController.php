<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class CycleCountController extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']); // Load the authentication helper
        $this->load->library(['form_validation', 'session']);
        $this->load->database();
        $this->load->model(['global_model', 'product_model']);
        $this->lang->load('info', 'english');

        $user = authenticate(); // Authenticate API key

        // Fetch orders for the authenticated user  == $user->id
        $this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user->id, 'warehouse_id');
        $this->user_id      =  $user->id;

        header('Content-Type: application/json');
    }

    // Minimal new endpoint to create a cycle count with product_id and barcode[]
    public function create()
    {
        // Accept JSON or form-data
        $contentType = $this->input->server('CONTENT_TYPE');
        $input = [];
        if ($contentType && strpos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $input = json_decode($raw, true) ?: [];
        } else {
            $input = $this->input->post();
        }

        $assign_to = $input['assign_to'] ?? null;
        $date      = $input['date'] ?? date('Y-m-d');
        $productId = isset($input['product_id']) ? (int)$input['product_id'] : null;
        $barcodes  = $input['barcode'] ?? $input['barcodes'] ?? [];
        if (is_string($barcodes)) { $barcodes = [$barcodes]; }

        if (empty($productId)) {
            echo json_encode(['status' => false, 'message' => 'product_id is required']);
            return;
        }

        // Create cycle header
        $cycle_code = 'SCC-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('stock_cycle_count', 'id')) + 1), -4) . '-' . date('y');
        $header = [
            'assign_id'       => $this->global_model->sanitizeString($assign_to),
            'cycle_code'      => $cycle_code,
            'date'            => $this->global_model->sanitizeString($date),
            'warehouse_id'    => $this->warehouseid,
            'agent_id'        => $this->user_id,
            'created_datetime'=> date('Y-m-d H:i:s'),
        ];
        $this->db->insert('stock_cycle_count', $header);
        $cycle_id = $this->db->insert_id();

        if (!$cycle_id) {
            echo json_encode(['status' => false, 'message' => 'Failed to create cycle count']);
            return;
        }

        // Details: one row per serial (minimal change mirrors web)
        $details = [];
        if (is_array($barcodes) && !empty($barcodes)) {
            foreach ($barcodes as $bc) {
                $bc = trim((string)$bc);
                if ($bc === '') { continue; }
                $details[] = [
                    'cycle_id'        => $cycle_id,
                    'product_id'      => $productId,
                    'quantity'        => 1,
                    'barcode'         => $bc,
                    'created_datetime'=> date('Y-m-d H:i:s')
                ];
            }
        } else {
            // Fallback single line when no barcodes provided
            $fallbackBc = $this->global_model->getItem('products', 'product_id', $productId, 'product_barcode');
            $details[] = [
                'cycle_id'        => $cycle_id,
                'product_id'      => $productId,
                'quantity'        => 1,
                'barcode'         => $fallbackBc,
                'created_datetime'=> date('Y-m-d H:i:s')
            ];
        }

        $ok = !empty($details) ? $this->db->insert_batch('stock_cycle_count_details', $details) : false;

        if (!$ok) {
            echo json_encode(['status' => false, 'message' => 'Failed to add cycle details']);
            return;
        }

        echo json_encode([
            'status' => true,
            'message' => 'Cycle count created',
            'data' => [
                'cycle_id' => $cycle_id,
                'cycle_code' => $cycle_code,
                'total_details' => count($details)
            ]
        ]);
    }

    public function details_by_id($cycleId)
    {
        // Validate cycleId ========
        if (!is_numeric($cycleId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid cycle ID']);
            return;
        }

        // Fetch count details along with assigned user check
        $cycleCountData = $this->global_model->RetreiveRow('stock_cycle_count', ['id' => $cycleId]);

        if (!$cycleCountData) {
            echo json_encode(['status' => false, 'message' => 'No data found']);
            return;
        }

        // Fetch per-serial details rows for this cycle
        $this->db->select('sccd.product_id, sccd.barcode as serial_barcode, sccd.status as product_status, p.product_name, p.product_barcode, p.sku_part_number, p.asset_location');
        $this->db->from('stock_cycle_count_details sccd');
        $this->db->join('products p', 'sccd.product_id = p.product_id', 'left');
        $this->db->where(['sccd.cycle_id' => $cycleId]);

        $products       = $this->db->get()->result_array();
        $warehouseid    = $this->warehouseid;
        $products_array = array();

        if (!empty($products)) {
            foreach ($products as &$product) {
                $products_array[] = [
                    'product_id'      => $product['product_id'],
                    'product_name'    => ($product['product_name'] == null) ? 'NA' : $product['product_name'],
                    'product_sku'     => $product['sku_part_number'],
                    'product_barcode' => $product['serial_barcode'] ?: $product['product_barcode'],
                    'quantity'        => 1,
                    'product_status'  => ucfirst($product['product_status']),
                    'location'        => $product['asset_location']
                ];
            }

            // Total quantity = number of serial rows in this cycle
            $total_quantity = $this->db->where('cycle_id', $cycleId)->count_all_results('stock_cycle_count_details');
        }

        // Prepare response data
        $data = [
            'cycle_id'         => $cycleCountData->id,
            'cycle_count_code' => $cycleCountData->cycle_code,
            'date'             => date('d/m/Y', strtotime($cycleCountData->date)),
            'total_quantity'   => $total_quantity,
            'products'         => $products_array,
            'count_status'     => ucfirst(($cycleCountData->status == 'ok') ? 'Verified' : 'Pending')
        ];

        echo json_encode(['status' => true, 'message' => 'Cycle count details', 'data' => $data]);
    }

    // api/stock-in/scan-barcode/{request_id}
    public function scan_barcode($cycleId)
    {
        header('Content-Type: application/json');

        $this->load->library('form_validation');

        // Get request headers
        $contentType = $this->input->server('CONTENT_TYPE');

        // Initialize input data
        $inputData = [];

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

        // Validate input - either barcode OR sku must be provided
        $barcode = trim($inputData['barcode'] ?? '');
        $sku = trim($inputData['sku'] ?? '');

        if (empty($barcode) && empty($sku)) {
            echo json_encode([
                'status' => false,
                'message' => 'Please enter a valid Barcode or SKU'
            ]);
            return;
        }

        // check cycle_id
        $cycleData  =  $this->global_model->RetreiveRow('stock_cycle_count', ['id' => $cycleId]);

        if ($cycleData) {

            // check if cycle count is already completed
            if ($cycleData->status == 'ok') {
                echo json_encode(['status' => false, 'message' => 'Cycle count already submitted.']);
                return;
            }

            $product_id = null;
            $detail_id = null; // specific detail row to update
            $scanned_value = null;

            // If SKU is provided, find the product by SKU in this cycle count
            if (!empty($sku)) {
                // Find the product by SKU in the cycle count details
                $this->db->select('scd.id as detail_id, scd.product_id, scd.status, scd.quantity, p.sku_part_number, p.product_name');
                $this->db->from('stock_cycle_count_details scd');
                $this->db->join('products p', 'scd.product_id = p.product_id', 'left');
                $this->db->where('scd.cycle_id', $cycleId);
                $this->db->where('p.sku_part_number', $sku);
                // pick one pending row only
                $this->db->where('(scd.verified_quantity IS NULL OR scd.verified_quantity = 0)');
                $this->db->order_by('scd.id', 'ASC');
                $productRow = $this->db->get()->row();

                if (!$productRow) {
                    echo json_encode(['status' => false, 'message' => 'Product with SKU "' . $sku . '" not found in this cycle count']);
                    return;
                }

                $product_id = $productRow->product_id;
                $detail_id = $productRow->detail_id;
                $scanned_value = $sku;
                $current_status = $productRow->status;

            } else {
                // Original barcode scanning logic (scan by serial/barcode)
                // Try to find product by barcode in cycle count details
                $this->db->select('scd.id as detail_id, scd.product_id, scd.status, p.sku_part_number');
                $this->db->from('stock_cycle_count_details scd');
                $this->db->join('products p', 'scd.product_id = p.product_id', 'left');
                $this->db->where('scd.cycle_id', $cycleId);
                $this->db->where('scd.barcode', $barcode);
                $productRow = $this->db->get()->row();

                if (!$productRow) {
                    // If not found by barcode in cycle details, try to find by product barcode
                    $this->db->select('scd.id as detail_id, scd.product_id, scd.status, p.sku_part_number');
                    $this->db->from('stock_cycle_count_details scd');
                    $this->db->join('products p', 'scd.product_id = p.product_id', 'left');
                    $this->db->where('scd.cycle_id', $cycleId);
                    $this->db->where('p.product_barcode', $barcode);
                    $this->db->where('(scd.verified_quantity IS NULL OR scd.verified_quantity = 0)');
                    $this->db->order_by('scd.id', 'ASC');
                    $productRow = $this->db->get()->row();
                }

                if (!$productRow) {
                    echo json_encode(['status' => false, 'message' => 'Barcode not found in this cycle count']);
                    return;
                }

                $product_id = $productRow->product_id;
                $detail_id = $productRow->detail_id;
                $scanned_value = $barcode;
                $current_status = $productRow->status;
            }

            // Check if already scanned
            if ($current_status == 'accepted') {
                echo json_encode(['status' => false, 'message' => 'This ' . (!empty($sku) ? 'SKU' : 'barcode') . ' has already been scanned.']);
                return;
            }

            // Update the cycle count detail as scanned
            $updateData = ['verified_quantity' => 1, 'status' => 'accepted'];
            if (!empty($detail_id)) {
                $this->db->where('id', $detail_id);
            } else {
                // fallback: protect scope to a single row by barcode when provided
                if (!empty($barcode)) {
                    $this->db->where(['cycle_id' => $cycleId, 'product_id' => $product_id, 'barcode' => $barcode]);
                } else {
                    $this->db->where(['cycle_id' => $cycleId, 'product_id' => $product_id]);
                    $this->db->limit(1);
                }
            }
            $updated = $this->db->update('stock_cycle_count_details', $updateData);

            if ($updated) {
                // Also update barcode_manage if exists - mark as scanned but NOT used (cycle count doesn't consume stock)
                if (!empty($barcode)) {
                    $this->db->where('barcode', $barcode);
                    $this->db->where('product_id', $product_id);
                    // Protect by matching any of the user-warehouse or cycle-warehouse when present
                    if (!empty($cycleData->warehouse_id)) {
                        $this->db->where('warehouse_id', $cycleData->warehouse_id);
                    }
                    $this->db->update('barcode_manage', ['scan_status' => 1, 'cycle_id' => $cycleId]);
                }

                // Build success message based on scan type
                $scanType = !empty($sku) ? 'SKU' : 'Barcode';
                echo json_encode([
                    'status' => true,
                    'message' => $scanType . ' scanned successfully: ' . $scanned_value,
                    'product_id' => $product_id
                ]);
                return;
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to update scan status.']);
                return;
            }
        } else {
            echo json_encode(['status' => false, 'message' => 'Cycle count not found.']);
            return;
        }
    }

    public function count_details($cycleId)
    {
        // Validate cycleId ========
        if (!is_numeric($cycleId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid cycle ID']);
            return;
        }

        // Fetch count details along with assigned user check 
        $cycleCountData = $this->global_model->RetreiveRow('stock_cycle_count', ['id' => $cycleId]);

        if (!$cycleCountData) {
            echo json_encode(['status' => false, 'message' => 'No data found']);
            return;
        }

        // Prepare response data
        $data = [
            'cycle_id'         => $cycleCountData->id,
            'cycle_count_code' => $cycleCountData->cycle_code,
            'date'             => date('d/m/Y', strtotime($cycleCountData->date)),
            'total_package_count' => $this->global_model->countItems('stock_cycle_count_details', 'cycle_id', $cycleId),
            'total_scanned_count' => $this->global_model->countItemsMultiConditions('stock_cycle_count_details', ['cycle_id' => $cycleId, 'verified_quantity' => 1]),
            'count_status'     => ($cycleCountData->status == 'ok') ? 'Verified' : 'Pending'
        ];

        echo json_encode(['status' => true, 'message' => 'Cycle count details', 'data' => $data]);
    }

    public function completeCount($cycleId)
    {
        // Validate cycleId ========
        if (!is_numeric($cycleId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid cycle ID']);
            return;
        }

        // Fetch count details along with assigned user check 
        $cycleCountData = $this->global_model->RetreiveRow('stock_cycle_count', ['id' => $cycleId]);

        if (!$cycleCountData) {
            echo json_encode(['status' => false, 'message' => 'No data found']);
            return;
        }

        // update status === 
        $this->db->where(['id' => $cycleId]);
        $this->db->update('stock_cycle_count', ['status' => 'ok']);

        $cycleCountData = $this->global_model->RetreiveRow('stock_cycle_count', ['id' => $cycleId]);
        // Prepare response data
        $data = [
            'cycle_id'         => $cycleCountData->id,
            'cycle_count_code' => $cycleCountData->cycle_code,
            'date'             => $cycleCountData->date,
            'total_package_count' => $this->global_model->countItems('stock_cycle_count_details', 'cycle_id', $cycleId),
            'total_scanned_count' => $this->global_model->countItemsMultiConditions('stock_cycle_count_details', ['cycle_id' => $cycleId, 'verified_quantity' => 1]),
            // 'count_status'     => $cycleCountData->status
            'count_status'        => ($cycleCountData->status == 'ok') ? 'Verified' : 'Pending'
        ];

        echo json_encode(['status' => true, 'message' => 'Stock count verified successfully', 'data' => $data]);
    }

    public function index()
    {
        $warehouseid = $this->warehouseid;
        $user_id = $this->user_id;

        // Pagination
        $page   = max(1, (int) ($this->input->get('page') ?? 1));
        $limit  = max(1, (int) ($this->input->get('limit') ?? 10));
        $offset = ($page - 1) * $limit;

        // Filters
        $search        = $this->input->get('search');
        $sortDirection = strtolower($this->input->get('sort') ?? 'desc');
        $sortDirection = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc';
        $date_from     = $this->input->get('date_from');
        $date_to       = $this->input->get('date_to');
        $status        = $this->input->get('status'); // 1 = ok, 2 = pending

        // get warehouse ids
        $warehouseAccess = $this->db->select('warehouse_id')
            ->where('user_id', $user_id)
            ->get('warehouse_access')
            ->result_array();

        // Step 2: Extract only the warehouse_id values into a flat array
        $warehouseIds = array_column($warehouseAccess, 'warehouse_id');

        // Base query
        $this->db->from('stock_cycle_count');
        $this->db->where('assign_id', $user_id);
        $this->db->where_in('warehouse_id', $warehouseIds);
        $this->db->where('assign_id IS NOT NULL', null, false);

        // Apply search
        if (!empty($search)) {
            $this->db->like('cycle_code', $search);
        }

        // Apply date filters
        if (!empty($date_from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
            $this->db->where('date >=', $date_from);
        }
        if (!empty($date_to) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
            $this->db->where('date <=', $date_to);
        }

        // Apply status filter
        if ($status !== null && in_array($status, ['1', '2'])) {
            $statusVal = $status == '1' ? 'ok' : 'pending';
            $this->db->where('status', $statusVal);
        }

        // Clone query for total count
        $clone_query   = clone $this->db;
        $total_records = $clone_query->count_all_results();

        // Fetch paginated results
        $query = $this->db->select('id, cycle_code, date, status')
            ->order_by('id', $sortDirection)
            ->limit($limit, $offset)
            ->get();

        $result = $query->result();
        $data   = [];

            if (!empty($result)) {
                $cycle_ids = array_column($result, 'id');

                // Fetch all details for these cycles
                $details = $this->db->select('scd.cycle_id, scd.product_id, scd.barcode, p.sku_part_number')
                    ->from('stock_cycle_count_details scd')
                    ->join('products p', 'p.product_id = scd.product_id', 'left')
                    ->where_in('scd.cycle_id', $cycle_ids)
                    ->get()
                    ->result();

                // Group details by cycle
                $by_cycle = [];
                foreach ($details as $d) {
                    $by_cycle[$d->cycle_id][] = $d;
                }

                // Build response per cycle
                foreach ($result as $row) {
                    $barcodes = [];
                    $skus = [];
                    $total_quantity = 0;

                    if (!empty($by_cycle[$row->id])) {
                        foreach ($by_cycle[$row->id] as $d) {
                            if (!empty($d->barcode)) { $barcodes[] = $d->barcode; }
                            if (!empty($d->sku_part_number)) { $skus[] = $d->sku_part_number; }
                            $total_quantity += 1; // one row per serial
                        }
                    }

                    $data[] = [
                        'cycle_id' => $row->id,
                        'cycle_count_code' => $row->cycle_code,
                        'skus' => $skus,
                        'barcodes' => $barcodes,
                        'date' => date('d/m/Y', strtotime($row->date)),
                        'total_quantity' => $total_quantity,
                        'count_status' => ucfirst(($row->status == 'ok') ? 'Verified' : 'Pending'),
                    ];
                }
            }

        // Final JSON response
        echo json_encode([
            'status'  => !empty($data),
            'message' => !empty($data) ? 'Stock cycle count list' : 'No data found',
            'data'    => [
                'cycle_count_list' => $data,
                'pagination' => [
                    'current_page'  => $page,
                    'per_page'      => $limit,
                    'total_records' => $total_records,
                    'total_pages'   => ceil($total_records / $limit)
                ]
            ]
        ]);
    }
}
