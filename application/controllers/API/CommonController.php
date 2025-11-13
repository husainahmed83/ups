<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

require 'vendor/autoload.php';

use Google\Cloud\Storage\StorageClient;

#[AllowDynamicProperties]
class CommonController extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']);  // Load the authentication helper 
        $this->load->library(['form_validation', 'session']);
        $this->load->database();
        $this->load->model(['global_model', 'delivery_model', 'transfer_model', 'product_model', 'users_model']);
        $this->lang->load('info', 'english');
    }

    function uploadImageToGCP($filePath, $destination)
    {
        // Initialize the Google Cloud Storage Client (No keyFilePath required)
        $storage = new StorageClient();
        $bucketName = $this->config->item('gcp_bucket_name');
        // Select the bucket
        $bucket = $storage->bucket($bucketName);
        // Upload the file
        $object = $bucket->upload(fopen($filePath, 'r'), ['name' => $destination]);
        // Make the file publicly accessible (optional)
        $object->update(['acl' => []], []);
        // Return the public URL of the uploaded file
        return "https://storage.googleapis.com/{$bucketName}/{$destination}";
    }

    function uploadImg()
    {
        // Example Usage
        $filePath = $_FILES['image']['tmp_name']; // Image file from form upload
        $destination = 'uploads/' . $_FILES['image']['name']; // Destination in bucket
        $imageUrl = $this->uploadImageToGCP($filePath, $destination);
        echo "Image uploaded successfully: <a href='{$imageUrl}'>{$imageUrl}</a>";
    }

    function globalScanAPI()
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
                    'message' => 'Invalid JSON format',
                    'request_id' => 0
                ]);
                return;
            }
        } else {
            // If not JSON, use form-data (POST)
            $inputData = $this->input->post();
        }

        // Validate barcode existence
        $barcode = trim($inputData['barcode'] ?? '');
        if (empty($barcode)) {
            echo json_encode([
                'status' => false,
                'message' => 'Please enter a valid Barcode',
                'request_id' => 0
            ]);
            return;
        }

        $type = trim($inputData['type'] ?? ''); // Expected: stock_in, transfer, cycle

        $allowedTypes = ['stock_in', 'transfer', 'cycle'];

        if (empty($type) || !in_array($type, $allowedTypes)) {
            echo json_encode([
                'status' => false,
                'message' => 'Please enter a valid type. Allowed types: stock_in, transfer, cycle_count, order.',
                'request_id' => 0
            ]);
            return;
        }

        $user = authenticate(); // Authenticate API key

        // Fetch orders for the authenticated user  == $user->id
        $this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user->id, 'warehouse_id');
        $this->user_id      =  $user->id;

        if ($type == 'stock_in' || $type == 'transfer') {

            $this->db->where("BINARY barcode = '{$barcode}'", null, false);
            // Select unconsumed reserved serials; consumption happens at scan time
            $this->db->where('is_used', 0);
            $this->db->where('scan_status', 0);

            if ($type == 'stock_in') {
                $this->db->where('stock_id>', 0);
            } else if ($type == 'transfer') {
                $this->db->where('transfer_id>', 0);
            }

            $getRelatedIdByBarcode = $this->db->get('barcode_manage')->row();

            // print_r($this->db->last_query()); exit; 

            if (!empty($getRelatedIdByBarcode)) {

                if ($type == 'stock_in') {
                    $stock_id = $getRelatedIdByBarcode->stock_id; // assuming this exists

                    if (!empty($stock_id)) {

                        $this->scan_stock_in($stock_id, $barcode);
                    } else {
                        echo json_encode([
                            'status' => false,
                            'message' => 'Stock ID not found for this barcode',
                            'request_id' => 0
                        ]);
                        return;
                    }
                }

                if ($type == 'transfer') {

                    $transfer_id = $getRelatedIdByBarcode->transfer_id; // assuming this exists

                    if (!empty($transfer_id)) {

                        $this->scan_transfer($transfer_id, $barcode);
                    } else {
                        echo json_encode([
                            'status' => false,
                            'message' => 'Transfer ID not found for this barcode',
                            'request_id' => 0
                        ]);
                        return;
                    }
                }
            } else {
                echo json_encode([
                    'status' => false,
                    'message' => 'Barcode not found',
                    'request_id' => 0
                ]);
                return;
            }
        } else if ($type == 'cycle') {

            // $getRelatedIdByBarcode = $this->global_model->RetreiveRow('stock_cycle_count_details', ['barcode' => $barcode, 'status' => 'pending']);
            $getRelatedIdByBarcode = $this->global_model->RetreiveRow('stock_cycle_count_details', ['barcode' => $barcode]);
            $getCycleData = $this->global_model->RetreiveRow('stock_cycle_count', ['id' => $getRelatedIdByBarcode->cycle_id]);

            if (!empty($getRelatedIdByBarcode)) {
 
                if ($getRelatedIdByBarcode->status == 'accepted') {
                    echo json_encode([
                        'status' => false,
                        'message' => 'Barcode is already scanned',
                        'request_id' => $getCycleData->id
                    ]);
                    return;
                }

                $cycleId = $getRelatedIdByBarcode->cycle_id; // assuming this exists
                $this->scan_cycle($cycleId, $barcode);
            } else {
                echo json_encode([
                    'status' => false,
                    'message' => 'Cycle ID not found for this barcode',
                    'request_id' => 0
                ]);
                return;
            }
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Error',
                'request_id' => 0
            ]);
            return;
        }
    }

    function scan_stock_in($stock_id, $barcode)
    {
        $request_id = $stock_id;

        // check request_id
        $data  =  $this->global_model->RetreiveRow('addstock_request', ['request_id' => $request_id]);

        if ($data) {
            // check if request is scanned
            if ($data->scan_status == 1) {
                echo json_encode(['status' => false, 'message' => 'Product is already scanned.', 'request_id' => 0]);
                return;
            }

        $this->db->where("BINARY barcode = '{$barcode}'", null, false);
        // For stock-in, serial must be reserved and unconsumed
        $this->db->where('is_used', 0);
        $this->db->where('scan_status', 0);
        $this->db->where('stock_id', $request_id);
            $checkBarcode = $this->db->get('barcode_manage')->row();

            if (!empty($checkBarcode)) {

                if ($checkBarcode->scan_status == 1) {
                    echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.', 'request_id' => $request_id]);
                    return;
                }

                $data = ['scan_status' => 1];
                $this->db->where(['request_id' => $request_id]);
                $this->db->update('addstock_request', $data);
                $this->db->where(['stock_id' => $request_id, 'product_id' => $checkBarcode->product_id])->update('barcode_manage', ['scan_status' => 1]);

                echo json_encode(['status' => true, 'message' => 'The product has been scanned successfully.', 'request_id' => $request_id]);
                return;
            } else {
                echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.', 'request_id' => $request_id]);
                return;
            }
        } else {
            echo json_encode(['status' => false, 'message' => 'Data not found for this request.', 'request_id' => 0]);
            return;
        }
    }

    function scan_transfer($transferId, $barcode)
    {
        $this->load->library('form_validation');

        // Get request headers and input data
        $contentType = $this->input->server('CONTENT_TYPE');
        $inputData   = strpos($contentType, 'application/json') !== false
            ? json_decode(file_get_contents("php://input"), true)
            : $this->input->post();

        if (json_last_error() !== JSON_ERROR_NONE || empty($inputData['barcode'])) {
            echo json_encode(['status' => false, 'message' => 'Invalid JSON format or empty barcode', 'request_id' => 0]);
            return;
        }

        $barcode = trim($inputData['barcode']);
        // Check if transfer exists
        $transferData = $this->global_model->RetreiveRow('transfers', ['transfer_id' => $transferId]);
        if (!$transferData) {
            echo json_encode(['status' => false, 'message' => 'Transfer order not found', 'request_id' => 0]);
            return;
        }

        // Get product ID from barcode
        $this->db->where("BINARY barcode = '{$barcode}'", null, false);
        // For transfer scan, select reserved & unconsumed; we will mark used on outbound
        $this->db->where('is_used', 0);
        $this->db->where('scan_status', 0);
        $this->db->where('transfer_id', $transferId);
        $productData = $this->db->get('barcode_manage')->row();

        if (!$productData) {
            echo json_encode(['status' => false, 'message' => 'Barcode does not exist', 'request_id' => 0]);
            return;
        }

        if ($productData->scan_status == 1) {
            echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.', 'request_id' => $transferId]);
            return;
        }

        $productId = $productData->product_id;

        // Check if the product exists in transfer_approved
        $query = $this->db->select('product_id, qty_appr')
            ->where('transfer_id', $transferId)
            ->where('product_id', $productId)
            ->get('transfer_approved');

        if ($query->num_rows() == 0) {
            echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.', 'request_id' => $transferId]);
            return;
        }

        $orderType = ($transferData->destination_id == $this->warehouseid) ? 'Inbound' : 'Outbound';

        if ($orderType == 'Outbound') {

            // Update scan status
            $this->db->where(['transfer_id' => $transferId, 'product_id' => $productId])
                ->update('transfer_approved', ['scan_status' => 1]);

            // update scan status in barcode table AND mark as used for outbound
            $this->db->where(['transfer_id' => $transferId, 'product_id' => $productId])
                ->update('barcode_manage', ['scan_status' => 1, 'is_used' => 1]);

            // Qty deduction on scan: guard against double-deduction if already deducted on approval
            $user = authenticate(); // Authenticate API key

            // Fetch warehouse ID for the authenticated user
            $warehouseid = $this->global_model->getItem('warehouse_access', 'user_id', $user->id, 'warehouse_id');
            $user_id = $user->id;

            $row = $query->row();
            // Check if this transfer+product already had inventory deduction at approval
            $alreadyDeducted = $this->db->from('inventory')
                ->where(['transfer_id' => $transferId, 'product_id' => $productId, 'warehouse_id' => $warehouseid])
                ->count_all_results();

            if ($alreadyDeducted == 0) {
            $inv = array(
                'dateinventory' => date("Y-m-d"),
                'out_inv'         => 1,
                'product_id'      => $productId,
                'warehouse_id'    => $warehouseid,
                'transfer_id'     => $transferId,
                'lot'             => $transferData->transfer_code,
                'user_id'         => $user_id
            );

                $this->db->insert('inventory', $inv);
            }

            // Check if all products are scanned
            $query = $this->db->select('COUNT(*) as total, SUM(scan_status) as scanned')
                ->where('transfer_id', $transferId)
                ->get('transfer_approved');
            $result = $query->row();

            if ($result->total == $result->scanned) {
                $this->db->where('transfer_id', $transferId)->update('transfers', ['picked' => 1]);
            }

            // Fetch transfer details in a single query
            $this->db->select('d.*, dd.*, d.loaded as d_loaded, w.warehouseName as customer_name, 
            (SELECT SUM(qty_appr) FROM transfer_approved WHERE transfer_id = d.transfer_id) as total_quantity')
                ->from('transfers d')
                ->join('transfer_approved dd', 'd.transfer_id = dd.transfer_id', 'left')
                ->join('warehouses w', 'w.id = d.destination_id', 'left')
                ->where('d.transfer_id', $transferId);
        }
        // === Outbound
        else {
            // === Inbound  // Update scan status

            $this->db->where(['transfer_id' => $transferId, 'product_id' => $productId])
                ->update('transfer_received', ['scan_status' => 1]);

            // Add to Inventory PER SERIAL SCAN (always 1 unit)
            $invIn = array(
                'dateinventory' => date("Y-m-d"),
                'inn'            => 1,
                'out_inv'        => 0,
                'product_id'     => $productId,
                'warehouse_id'   => $this->warehouseid,
                'transfer_id'    => $transferId,
                'lot'            => $transferData->transfer_code,
                'user_id'        => $this->user_id
            );
            $this->db->insert('inventory', $invIn);

            // Check if all products are scanned
            $query = $this->db->select('COUNT(*) as total, SUM(scan_status) as scanned')
                ->where('transfer_id', $transferId)
                ->get('transfer_received');
            $result = $query->row();

            if ($result->total == $result->scanned) {
                $this->db->where('transfer_id', $transferId)
                    ->update('transfers', ['unloaded' => 1]);
                
                // CRITICAL: Move serials to destination warehouse immediately
                $this->db->where('transfer_id', $transferId);
                $this->db->where('scan_status', 1);
                $this->db->update('barcode_manage', [
                    'warehouse_id' => $this->warehouseid, // Destination warehouse
                    'is_used' => 0, // Available in new warehouse
                    'scan_status' => 0 // Reset scan status
                ]);
                
                // Also update addstock_request if entries exist
                $this->db->where('barcode IN (
                    SELECT barcode FROM barcode_manage 
                    WHERE transfer_id = ' . (int)$transferId . '
                )');
                $this->db->update('addstock_request', [
                    'warehouse_id' => $this->warehouseid
                ]);
            }

            // Fetch transfer details in a single query
            $this->db->select('d.*, dd.*, d.loaded as d_loaded, w.warehouseName as customer_name, 
                (SELECT SUM(qty_appr) FROM transfer_received WHERE transfer_id = d.transfer_id) as total_quantity')
                ->from('transfers d')
                ->join('transfer_received dd', 'd.transfer_id = dd.transfer_id', 'left')
                ->join('warehouses w', 'w.id = d.destination_id', 'left')
                ->where('d.transfer_id', $transferId);
        }

        $transferResults = $this->db->get()->result();

        if (empty($transferResults)) {
            echo json_encode(['status' => false, 'message' => 'No transfer details found', 'request_id' => 0]);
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
            'customer_name'  => $firstRow->customer_name,
            'order_status'   => $order_status,
            'order_date'     => date('d/m/Y', strtotime($firstRow->datetime)),
            'transfer_code'  => $firstRow->transfer_code,
            'total_quantity' => $firstRow->total_quantity,
            'products'       => []
        ];

        foreach ($transferResults as $row) {

            if ($orderType == 'Inbound') {
                $product_location = $this->global_model->getItemMultiConditions('transfer_received', ['product_id' => $row->product_id, 'transfer_id' => $row->transfer_id], 'destination_location');
                $scan_status      = $this->transfer_model->scanStatusTransferReceive($row->product_id, $row->transfer_id);
            } else {
                $product_location = $this->global_model->getItemMultiConditions('transfer_approved', ['product_id' => $row->product_id, 'transfer_id' => $row->transfer_id], 'pickup_location');
                $scan_status      = $this->transfer_model->scanStatusTransfer($row->product_id, $row->transfer_id);
            }

            $data['products'][]    = [
                "product_id"       => $row->product_id ?? 0,
                "product_name"     => $this->global_model->getItem('products', 'product_id', $row->product_id, 'product_name') ?? "NA",
                "quantity"         => $row->qty_appr ?? 0,
                "barcode"          => $this->global_model->getItemMultiConditions('barcode_manage', ['product_id' => $row->product_id, 'transfer_id' => $row->transfer_id, 'is_used' => 1], 'barcode'),
                "scan_status"      => $scan_status,
                "product_location" => $product_location
            ];
        }

        echo json_encode([
            'status'  => true,
            'message' => $result->total == $result->scanned ? 'Transfer order picked successfully' : 'Barcode matched & product marked as scanned',
            // 'data'    => $data
            'request_id' => $transferId
        ]);
    }

    function scan_cycle($cycleId, $barcode)
    {

        // check cycle_id
        $data  =  $this->global_model->RetreiveRow('stock_cycle_count', ['id' => $cycleId]);

        if ($data) {

            // check if request is scanned
            if ($data->status == 'ok') {
                echo json_encode(['status' => false, 'message' => 'Cycle count already submitted.', 'request_id' => 0]);
                return;
            }

            $product_id = $this->global_model->getItemMultiConditions('stock_cycle_count_details', ['barcode' => $barcode, 'cycle_id' => $cycleId], 'product_id');
            // check id pid &cid matched
            $checkPidCid = $this->global_model->getItemMultiConditions('stock_cycle_count_details', ['product_id' => $product_id, 'cycle_id' => $cycleId], 'id');

            if (!empty($checkPidCid)) {

                $data = ['verified_quantity' => 1, 'status' => 'accepted'];
                $this->db->where(['cycle_id' => $cycleId, 'product_id' => $product_id]);
                $this->db->update('stock_cycle_count_details', $data);
                // update scan status in barcode table - mark as scanned but NOT used (cycle count doesn't consume stock)
                $this->db->where(['cycle_id' => $cycleId, 'product_id' => $product_id, 'warehouse_id' => $data->warehouse_id])
                    ->update('barcode_manage', ['scan_status' => 1, 'cycle_id' => $cycleId]);

                echo json_encode(['status' => true, 'message' => 'The product has been scanned successfully.', 'request_id' => $cycleId]);
                return;
            }
            echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.', 'request_id' => 0]);
            return;
        } else {
            echo json_encode(['status' => false, 'message' => 'Data not found for this request.', 'request_id' => 0]);
            return;
        }
    }

    // to add barcodes for all present quantity ====

    public function generateBarcodeForAllProducts()
    {
        $this->db->query("TRUNCATE TABLE `barcode_manage`");

        $allProduct = $this->global_model->RetreiveData('products');

        if (!empty($allProduct)) {
            foreach ($allProduct as $product) {

                $getInventoryQty  =  productInventory($product->product_id, $product->warehouse_id);
                if ($getInventoryQty != 0) {
                    $productId  = $product->product_id;
                    $productQty = $getInventoryQty;
                    $this->product_model->addBarcodeData($productId, $productQty);
                }
            }
        }

        return true;
    }

    public function generate_pdf($orderId)
    {
        require_once APPPATH . '../vendor/autoload.php';

        // Retrieve data from the database
        $result = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);

        if (!$result) {
            show_error('No delivery data found for this order', 404);
            return;
        }

        $id = $result->delivery_id;

        $data['companyRow']      = $this->global_model->getSingleRow('companysettings', ['id' => 1]);
        $data['deliveryRow']     = $delivery = $this->global_model->getSingleRow('deliveries', ['delivery_id' => $id]);
        $data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $id]);
        $data['orderCode']       = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'order_code');
        $data['addressRow']      = $this->global_model->getSingleRow('clientorder_address', ['order_id' => $delivery->client_order]);
        $data['driverDetails']   = $this->global_model->getSingleRow('loadings', ['reference_id' => $id], 'vehicle_registration, driver_name, driver_id_number');

        $path = FCPATH . 'assets/img/Ups logo.svg';
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data1 = file_get_contents($path);
        $data['logo_base64'] = 'data:image/' . $type . ';base64,' . base64_encode($data1);

        // Load the view file and get the HTML content
        $html = $this->load->view('pickpack/packinglistForApp', $data, true);

        // Initialize Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // Enable images & external CSS

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF for download
        $dompdf->stream("Order_$orderId.pdf", ["Attachment" => 1]); // 1 = Download, 0 = Open in browser
    }

    public function check_permission($type)
    {

        $user = authenticate(); // Authenticate API key
        $user_id = $user->id;

        if ($type == '1') {
            $task_id = 63;  // Outbound
        } else {
            $task_id = 81;  // Inbound
        }
        //  1 = false , 0 = true
        $permission_status = ($this->global_model->hasTaskAccess($user_id, $task_id)) ? 'true' : 'false';

        if ($permission_status == 'true') {
            echo json_encode([
                'status'  => true,
                'message' => 'User has permission',
                'is_permission' => 1
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' =>  'User does not have permission',
                'is_permission' => 0
            ]);
        }
    }
}
