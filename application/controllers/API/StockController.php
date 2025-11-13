<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class StockController extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']); // Load the authentication helper
        $this->load->library(['form_validation', 'session']);
        $this->load->database(); 
        $this->load->model(['global_model', 'delivery_model', 'product_model']); 
        $this->lang->load('info', 'english');

        $user = authenticate(); // Authenticate API key

        // Fetch orders for the authenticated user  == $user->id
        $this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user->id, 'warehouse_id');
        $this->user_id      =  $user->id;

        header('Content-Type: application/json');
    }

    public function stock_in_request_list()
    {
        // Ensure JSON response format
        header('Content-Type: application/json');

        // Disable error display to avoid corrupting JSON
        error_reporting(0);
        ini_set('display_errors', 0);

        // Get request headers
        $contentType = $this->input->server('CONTENT_TYPE');

        // Initialize input data
        $inputData = [];

        // Check if request is JSON
        if (strpos($contentType, 'application/json') !== false) {
            $jsonInput = file_get_contents("php://input");
            $inputData = json_decode($jsonInput, true) ?? []; // Ensure array

            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode([
                    'status'  => false,
                    'message' => 'Invalid JSON format'
                ]);
                exit;
            }
        } else {
            // If not JSON, use form-data (POST)
            $inputData = $this->input->post() ?? [];
        }

        // Get pagination parameters safely
        $page   = max(1, (int) ($this->input->get('page') ?? 1));
        $limit  = max(1, (int) ($this->input->get('limit') ?? 10));
        $offset = ($page - 1) * $limit;

        // Get search filter
        $search        = $this->input->get('search');
        $sortDirection = $this->input->get('request_id') ?? 'desc'; // Get date sorting direction (asc/desc)
        $sortDirection = in_array(strtolower($sortDirection), ['asc', 'desc']) ? $sortDirection : 'desc';

        $this->db->select('*')->from("addstock_request");
        $this->db->where('assign_id', $this->user_id); 
        $this->db->where_in('status', ['assigned']);

        // Get total records count (for pagination)
        $total_records = $this->db->count_all_results('', false);

        // Apply sorting and limit
        $this->db->order_by('request_id', $sortDirection)->limit($limit, $offset);

        $query = $this->db->get();
        $data  = $query->result();

        // OPTIMIZATION: Batch fetch all products at once
        $productIds = array_unique(array_column($data, 'product_id'));
        $products = [];
        if (!empty($productIds)) {
            $productQuery = $this->db->select('product_id, product_name, product_barcode, sku_part_number')
                ->from('products')
                ->where_in('product_id', $productIds)
                ->get();
            foreach ($productQuery->result() as $prod) {
                $products[$prod->product_id] = $prod;
            }
        }

        // OPTIMIZATION: Batch fetch all barcodes for stock requests at once
        $requestIds = array_unique(array_column($data, 'request_id'));
        $allBarcodes = [];
        if (!empty($requestIds)) {
            $barcodeQuery = $this->db->select('stock_id, product_id, barcode')
                ->from('barcode_manage')
                ->where_in('stock_id', $requestIds)
                ->where('is_used', 0)
                ->get();
            foreach ($barcodeQuery->result() as $bc) {
                $allBarcodes[$bc->stock_id][$bc->product_id][] = $bc->barcode;
            }
        }

        // Store multiple responses
        $responses = [];
        foreach ($data as $datum) {
            // Use pre-fetched product data
            $getProduct = $products[$datum->product_id] ?? null;
            if (!$getProduct) {
                continue; // Skip if product not found
            }

            $statusMap = ['assigned' => 'Pending', 'stocked' => 'Saved'];
            $status = $statusMap[$datum->status] ?? $datum->status;

            // Prefer request barcode; fallback to first reserved serial if empty
            $serialNumber = $datum->barcode;
            if (empty($serialNumber)) {
                // Use pre-fetched barcode data
                $barcodes = $allBarcodes[$datum->request_id][$datum->product_id] ?? [];
                $serialNumber = !empty($barcodes) ? $barcodes[0] : '';
                $serialNumber = $serialNumber ?: ($getProduct->product_barcode ?? 'NA');
            }

            $responses[] = [
                "request_id"    => $datum->request_id ?? 0,
                "product_id"    => $datum->product_id ?? 0,
                "product_name"  => $getProduct->product_name ?? "NA",
                "stock_id_code" => $datum->stock_id ?? $datum->reference,
                "quantity"      => $datum->quantity ?? 0,
                "barcode"       => $serialNumber, // ✅ Now shows actual serial number
                "serial_number" => $serialNumber, // ✅ Added explicit serial_number field
                "sku"           => $getProduct->sku_part_number ?? "NA", // ✅ Fixed: was 0, now "NA"
                "date"          => date('d/m/Y', strtotime($datum->date)) ?? 0,
                "scan_status"   => ($datum->scan_status == 1) ? true : false,
                "status"        => $status
            ];
        }

        // Prepare JSON response
        $response = [
            'status'  => !empty($data),
            'message' => !empty($data) ? 'Stock-in request list' : 'No data found',

            'stockIn_request_list' => $responses,
            'pagination' => [
                'current_page'  => $page,
                'per_page'      => $limit,
                'total_records' => $total_records,
                'total_pages'   => ceil($total_records / $limit)
            ]

        ];
        // Check if JSON encoding is valid
        $jsonOutput = json_encode($response);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode([
                'status'  => false,
                'message' => 'JSON Encoding Error: ' . json_last_error_msg()
            ]);
            exit;
        }

        echo $jsonOutput;
        exit;  // Ensures no extra output after JSON
    }

    function request_details_by_id($request_id)
    {

        // Validate orderId
        if (!is_numeric($request_id)) {
            echo json_encode(['status' => false, 'message' => 'Please pass Request ID']);
            return;
        }

        // check request_id exists
        $datum      = $this->global_model->RetreiveRow('addstock_request', ['request_id' => $request_id]);

        // Check if data exists
        if (!empty($datum)) {

            $record     = $this->global_model->RetreiveRow('occupancy_tmp', ['inventory_id' => $datum->inventory_tmp_id]);
            $images     = $this->global_model->RetreiveData('stock_in_images', ['request_id' => $request_id]);
            $getProduct = $this->global_model->getSingleRow('products', ['product_id' => $datum->product_id], 'product_name, product_barcode, sku_part_number, warehouse_id');

            // Ensure reserved serials exist for full quantity so scans can proceed (no response shape change)
            $existingReserved = (int) $this->db->from('barcode_manage')
                ->where(['stock_id' => $request_id, 'product_id' => $datum->product_id])
                ->count_all_results();
            $qtyNeeded = max(0, (int)$datum->quantity - $existingReserved);

            if ($qtyNeeded > 0) {
                // Try to sync real serials from addstock_request only (no auto-generation)
                if (!isset($this->product_model)) { $this->load->model('product_model'); }
                $this->product_model->syncBarcodesFromAddstock((int)$datum->product_id, (int)$getProduct->warehouse_id, (int)$qtyNeeded, 'stock', (int)$request_id);
                // Do not generate new serials; rely on existing stock only
            }

            $statusMap  = [
                'assigned' => 'pending',
                'stocked'  => 'Saved'
            ];

            $status     = $statusMap[$datum->status] ?? $datum->status;
            $imagesData = $imagesNamesData = array();

            if (!empty($images)) {
                foreach ($images as $img)
                    // $imagesData[] .= base_url() . $img->image;
                    $imagesData[] .= generateSignedUrl('uploads/stock_in/' . $img->image);
                $imagesNamesData[] .= $img->image;
            }

            // Build per-serial products array similar to transfer details
            $reservedRows = $this->db->select('barcode, scan_status')
                ->from('barcode_manage')
                ->where(['stock_id' => $request_id, 'product_id' => $datum->product_id])
                ->order_by('id', 'ASC')
                ->get()
                ->result_array();

            $productsList = [];
            if (!empty($reservedRows)) {
                foreach ($reservedRows as $r) {
                    $productsList[] = [
                        'product_id'       => (string)$datum->product_id,
                        'product_name'     => $getProduct->product_name ?? 'NA',
                        'qty_appr'         => '1',
                        'sku_part_number'  => $getProduct->sku_part_number ?? 'NA',
                        'product_location' => $datum->storage_location ?? '',
                        'scan_status'      => (bool)$r['scan_status'],
                        'product_barcode'  => $r['barcode'] ?? ''
                    ];
                }
            } else {
                // Fallback single row when no reserved rows exist
                $fallbackSerial = $datum->barcode ?? ($getProduct->product_barcode ?? '');
                $productsList[] = [
                    'product_id'       => (string)$datum->product_id,
                    'product_name'     => $getProduct->product_name ?? 'NA',
                    'qty_appr'         => (string)($datum->quantity ?? '1'),
                    'sku_part_number'  => $getProduct->sku_part_number ?? 'NA',
                    'product_location' => $datum->storage_location ?? '',
                    'scan_status'      => false,
                    'product_barcode'  => $fallbackSerial
                ];
            }

            $data = [
                'id'              => (string)$datum->request_id,
                'stock_id_code'   => $datum->stock_id ?? $datum->reference,
                'total_quantity'  => (string)$datum->quantity,
                'products'        => $productsList
            ];

            echo json_encode([
                'status'  => true,
                'message' => 'Stock-in request details',
                'data'    => $data
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'No data found'
            ]);
        }
    }

    // api/stock-in/scan-barcode/{request_id}
    public function scan_barcode($request_id)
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

        // check request_id
        $data  =  $this->global_model->RetreiveRow('addstock_request', ['request_id' => $request_id]);

        if ($data) {

            // check if request is scanned
            if ($data->scan_status == 1) {
                echo json_encode(['status' => false, 'message' => 'Product is already scanned.']);
                return;
            }

            $scanned_barcode = null;
            $checkBarcode = null;

            // If SKU is provided, find the barcode for that product SKU in this stock request
            if (!empty($sku)) {
                // Get product by SKU from the stock request
                $product = $this->db->select('p.product_id, p.sku_part_number')
                    ->from('products p')
                    ->join('addstock_request ar', 'ar.product_id = p.product_id')
                    ->where('ar.request_id', $request_id)
                    ->where('p.sku_part_number', $sku)
                    ->get()
                    ->row();

                if (!$product) {
                    echo json_encode(['status' => false, 'message' => 'Product with SKU "' . $sku . '" not found in this stock request']);
                    return;
                }

                // Get the next unscanned, unconsumed reserved serial for this product & stock request
                $this->db->select('barcode, product_id');
                $this->db->from('barcode_manage');
                $this->db->where('product_id', $product->product_id);
                $this->db->where('stock_id', $request_id);
                $this->db->where('is_used', 0);
                $this->db->where('scan_status', 0);
                $this->db->order_by('id', 'ASC');
                $this->db->limit(1);
                $checkBarcode = $this->db->get()->row();

                if (!$checkBarcode) {
                    // Fallback: use addstock_request as source of truth for inbound
                    $asr = $this->global_model->RetreiveRow('addstock_request', ['request_id' => $request_id, 'product_id' => $product->product_id]);
                    if (!empty($asr) && !empty($asr->barcode)) {
                        $scanned_barcode = $asr->barcode;
                        // Mark request scanned
                        $this->db->where(['request_id' => $request_id])->update('addstock_request', ['scan_status' => 1]);
                        // Upsert into barcode_manage to reflect scan (not consumed for stock-in)
                        $exists = $this->db->select('id')->from('barcode_manage')
                            ->where(['barcode' => $asr->barcode, 'product_id' => $product->product_id])
                            ->get()->row();
                        if (!$exists) {
                            $this->db->insert('barcode_manage', [
                                'product_id' => $product->product_id,
                                'barcode' => $asr->barcode,
                                'warehouse_id' => $asr->warehouse_id,
                                'stock_id' => $request_id,
                                'is_used' => 0,
                                'scan_status' => 1,
                                'created_datetime' => date('Y-m-d H:i:s')
                            ]);
                        } else {
                            $this->db->where('id', $exists->id)->update('barcode_manage', [
                                'stock_id' => $request_id,
                                'is_used' => 0,
                                'scan_status' => 1
                            ]);
                        }

                        echo json_encode([
                            'status' => true,
                            'message' => 'SKU scanned successfully: ' . $sku,
                            'scanned_barcode' => $scanned_barcode
                        ]);
                        return;
                    }

                    if (!empty($asr)) {
                        // Last-resort SKU-only success: mark scanned without a concrete serial
                        $this->db->where(['request_id' => $request_id])->update('addstock_request', ['scan_status' => 1]);
                        echo json_encode([
                            'status' => true,
                            'message' => 'SKU scanned successfully: ' . $sku,
                            'scanned_barcode' => $scanned_barcode ?? ''
                        ]);
                        return;
                    }

                    echo json_encode(['status' => false, 'message' => 'No barcode found for SKU "' . $sku . '" in this stock request']);
                    return;
                }

                $scanned_barcode = $checkBarcode->barcode;

            } else {
                // Original barcode scanning logic
                $this->db->where("BINARY barcode = '{$barcode}'", null, false);
                // For stock-in, serials should be available (is_used=0) and reserved to this stock request
                $this->db->where('is_used', 0);
                $this->db->where('stock_id', $request_id);
                $checkBarcode = $this->db->get('barcode_manage')->row();

                if (empty($checkBarcode)) {
                    echo json_encode(['status' => false, 'message' => 'Barcode not found.']);
                    return;
                }

                $scanned_barcode = $barcode;
            }

            if (!empty($checkBarcode)) {

                $updateData = ['scan_status' => 1];
                $this->db->where(['request_id' => $request_id]);
                $this->db->update('addstock_request', $updateData);
 
                 // update scan status in barcode table
                 $this->db->where(['stock_id' => $request_id, 'product_id' => $checkBarcode->product_id])
                          ->update('barcode_manage', ['scan_status' => 1]);

                // Build success message based on scan type
                $scanType = !empty($sku) ? 'SKU' : 'Barcode';
                $scanValue = !empty($sku) ? $sku : $scanned_barcode;

                echo json_encode([
                    'status' => true, 
                    'message' => $scanType . ' scanned successfully: ' . $scanValue,
                    'scanned_barcode' => $scanned_barcode
                ]);
                return;
            } else {
                echo json_encode(['status' => false, 'message' => 'Unable to process scan.']);
                return;
            }
        } else {
            echo json_encode(['status' => false, 'message' => 'Data not found for this request.']);
            return;
        }
    }

    function add_in_stock($request_id)
    {
        header('Content-Type: application/json');

        if (!ctype_digit($request_id)) {
            echo json_encode(['status' => false, 'message' => 'Invalid request ID']);
            return;
        }

        $result = $this->global_model->RetreiveRow('addstock_request', ['request_id' => $request_id]);

        if (!empty($result)) {

            // check if already saved
            if ($result->status === 'stocked') {
                echo json_encode(['status' => false, 'message' => 'The stock request is already updated.']);
                return;
            }

            // check if request is scanned
            if ($result->scan_status == 0) {
                echo json_encode(['status' => false, 'message' => 'Please complete the scan process first.']);
                return;
            }

        $request_data   = $this->global_model->RetreiveRow('addstock_request', ['warehouse_id' => $result->warehouse_id, 'request_id' => $request_id]);

        // Idempotency check: Don't create duplicate inventory entries
        $existingInventory = $this->db->from('inventory')
            ->where(['stock_id' => $request_id, 'product_id' => $request_data->product_id, 'warehouse_id' => $request_data->warehouse_id])
            ->where('inn >', 0)
            ->count_all_results();

        $inventory_id = null;
        if ($existingInventory == 0) {
            // insert inventory ==========
            $stock = array(
                'dateinventory'  => $request_data->date,
                'inn'            => $request_data->quantity,
                'out_inv'        => 0,
                'product_id'     => $request_data->product_id,
                'warehouse_id'   => $request_data->warehouse_id,
                'transfer_id'    => 0,
                'delivery_id'    => 0,
                'order_id'       => 0,
                'stock_id'       => $request_id,
                'lot'            => $request_data->reference,
                'return_id'      => 0,
                'user_id'        => $request_data->assign_id ?? 0
            );

            $this->db->insert('inventory', $stock);
            $inventory_id = $this->db->insert_id();
        } else {
            // Inventory already exists, just get the ID
            $inventoryRow = $this->db->select('inventory_id')
                ->from('inventory')
                ->where(['stock_id' => $request_id, 'product_id' => $request_data->product_id])
                ->where('inn >', 0)
                ->get()->row();
            $inventory_id = $inventoryRow->inventory_id ?? null;
        }
            if ($inventory_id) {

                // Barcode_manage entries already exist (created during admin assignment)
                // No need to create duplicates - just update the status
                $action = array('status' => 'stocked', 'scan_status' => 1);
                $updateRequest = $this->db->where(['request_id' => $request_id])->update('addstock_request', $action);

                // ======================== Upload images ========================

                /*
                if (!empty($_FILES['images']['name'][0])) {
                    $uploaded_files = [];
                    $count = count($_FILES['images']['name']);

                    for ($i = 0; $i < $count; $i++) {
                        // Prepare unique file name
                        $ext         = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                        $fileName    = substr(md5(uniqid()), 16, 16) . '.' . $ext; 
                        $destination = 'uploads/products/' . $fileName;

                        // Upload directly to GCP
                        if (upload_to_gcp($_FILES['images']['tmp_name'][$i], $destination)) {
                            $uploaded_files[] = $fileName; // Store only GCP path
                        }
                    }

                    // Insert into database if files were uploaded successfully
                    if (!empty($uploaded_files)) {
                        $data = array_map(fn($image) => [
                            'inventory_id' => $inventory_id,
                            'product_id' => $product_id,
                            'request_id' => $request_id,
                            'image' => $image,
                            'created_at' => date('Y-m-d H:i:s')
                        ], $uploaded_files);

                        // check image of product & upload 
                       $productImage = $this->global_model->getItem('products', 'product_id', $product_id, 'product_picture');
                        
                        if(empty($productImage)) {
                            $this->db->where('product_id', $product_id)->update('products', ['product_picture'=>$image]);
                        }

                        $this->db->insert_batch('stock_in_images', $data);
                    }
                } */

                 if (!empty($_FILES['images']['name'][0])) {

                    $uploaded_files = [];
                    $firstImage     = null;                 // ① keep track of the first good file
                    $count          = count($_FILES['images']['name']);

                    for ($i = 0; $i < $count; $i++) {

                        $ext         = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                        $fileName    = substr(md5(uniqid()), 16, 16) . '.' . $ext; 
                        $destination = 'uploads/products/' . $fileName;

                        if (upload_to_gcp($_FILES['images']['tmp_name'][$i], $destination)) {
                            $uploaded_files[] = $fileName;

                            // ② set firstImage only once, on the first success
                            if ($firstImage === null) {
                                $firstImage = $fileName;
                            }
                        }
                    }

                    if (!empty($uploaded_files)) {

                        /* --------------------------------------------------------------
                        | Save images in stock_in_images
                        *--------------------------------------------------------------*/
                        $data = array_map(fn($image) => [
                            'inventory_id' => $inventory_id,
                            'product_id'   => $product_id,
                            'request_id'   => $request_id,
                            'image'        => $image,
                            'created_at'   => date('Y-m-d H:i:s')
                        ], $uploaded_files);

                        $this->db->insert_batch('stock_in_images', $data);

                        /* --------------------------------------------------------------
                        |  Update product_picture ONLY if it’s still empty
                        *--------------------------------------------------------------*/
                        $productImage = $this->global_model->getItem('products', 'product_id', $product_id, 'product_picture');

                        if (empty($productImage) && $firstImage !== null) {
                            $this->db->where('product_id', $product_id)
                                    ->update('products', ['product_picture' => $firstImage]);
                        }
                    }
                }
 
                if ($updateRequest) {
                    $inv_temp_id = $request_data->inventory_tmp_id;

                    if (!empty($inv_temp_id)) {
                        $this->db->delete('inventory_tmp', array('inventory_id' => $inv_temp_id));
                    }

                    echo json_encode(['status' => true, 'message' => 'The stock request has been successfully updated.']);
                    return;
                } else {
                    echo json_encode(['status' => false, 'message' => 'Some issue occured']);
                    return;
                }
            }
        }
        echo json_encode(['status' => false, 'message' => 'Data not found for this request.']);
        return;
    }

    function removeAllDataRelatedToStockRequest()
    {
        $this->db->trans_start(); // Start transaction

        // Fetch all inventory_tmp_id from addstock_request
        $this->db->select('inventory_tmp_id');
        $query             = $this->db->get('addstock_request');
        $inventory_tmp_ids = array_column($query->result_array(), 'inventory_tmp_id');

        if (!empty($inventory_tmp_ids)) {
            // Delete from inventory_tmp
            $this->db->where_in('inventory_id', $inventory_tmp_ids);
            $this->db->delete('inventory_tmp');

            // Delete from occupancy_tmp
            $this->db->where_in('inventory_id', $inventory_tmp_ids);
            $this->db->delete('occupancy_tmp');
        }

        // Delete all data from addstock_request
        $this->db->empty_table('addstock_request'); // Alternative to TRUNCATE

        $this->db->trans_complete(); // Commit transaction
    }
}

