<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

require 'vendor/autoload.php';

#[AllowDynamicProperties]
class OrderController extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']); // Load the authentication helper
        $this->load->library(['form_validation', 'session']);
        $this->load->database();
        $this->load->model(['global_model', 'delivery_model', 'users_model', 'product_model']);
        $this->lang->load('info', 'english');

        $user = authenticate(); // Authenticate API key
        // Fetch orders for the authenticated user  == $user->id
        $this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user->id, 'warehouse_id');
        $this->user_id      =  $user->id;

        header('Content-Type: application/json');
    }

    public function scan_barcode_old($orderId)
    {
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

        // Validate barcode existence
        $barcode = trim($inputData['barcode'] ?? '');
        if (empty($barcode)) {
            echo json_encode([
                'status' => false,
                'message' => 'Please enter a valid Barcode'
            ]);
            return;
        }

        // check product_id
        $orderData = $this->global_model->RetreiveRow('clientorder_details', ['order_id' => $orderId]);

        $deliveryData = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);

        if ($deliveryData) {

            $delivery_id  = $deliveryData->delivery_id;

            $this->db->where("BINARY barcode = '{$barcode}'", null, false);
            $this->db->where('is_used', 1);
            $this->db->where('delivery_id', $delivery_id);
            $getProductIdOfBarcode = $this->db->get('barcode_manage')->row();

            if (!empty($getProductIdOfBarcode)) {

                //  == check barcode with product id & order id
                $this->db->select('product_id');
                $this->db->where("warehouse_id", $this->warehouseid);
                $this->db->where("delivery_id", $delivery_id);
                $query  = $this->db->get('delivery_details');
                $result = $query->result_array();

                // Extract product_ids into an array
                $product_ids = array_column($result, 'product_id');

                // Example product_id to check
                $check_product_id = $getProductIdOfBarcode->product_id; // Replace with actual product_id

                // Check if product_id exists in the array
                if (in_array($check_product_id, $product_ids)) {

                    $warehouseid  =  $this->warehouseid;

                    $updata = ['scan_status' => 1];
                    $this->db->where(['delivery_id' => $delivery_id, 'product_id' => $check_product_id]);
                    $this->db->update('delivery_details', $updata);

                    // Update scan status of main barcode
                    $this->db->where(['delivery_id' => $delivery_id, 'product_id' => $check_product_id])
                        ->update('barcode_manage', ['scan_status' => 1]);

                    // check if all scanned 
                    $this->db->select('COUNT(*) as total, SUM(scan_status) as scanned');
                    $this->db->from('delivery_details');
                    $this->db->where('delivery_id', $delivery_id);
                    $query  = $this->db->get();
                    $result = $query->row();

                    if ($result->total == $result->scanned) {

                        $picked = ['picked' => 1];
                        $this->db->where(['delivery_id' => $delivery_id]);
                        $this->db->update('deliveries', $picked);

                        // Fetch data for deliveries
                        $this->db->select('d.*, dd.*, d.packed as d_packed');
                        $this->db->from('deliveries d');
                        $this->db->join('delivery_details dd', 'd.delivery_id = dd.delivery_id', 'left');
                        $this->db->where('d.warehouse_id', $warehouseid);
                        $this->db->where('d.client_order',  $orderId);

                        $query    =  $this->db->get();
                        $results  =  $query->result();

                        // Process the query results for deliveries
                        if (!empty($results)) {
                            $firstRow     = $results[0];
                            // $clientName   = $this->global_model->getItem('clients', 'client_id', $firstRow->client_id, 'full_name');
                            $clientName   = $this->global_model->getItem('users', 'id', $firstRow->client_id, 'fullName');
                            $order_code   = $this->global_model->getItem('clientorders', 'order_id', $firstRow->client_order, 'order_code');

                            $order_status = 'NA';

                            if ($firstRow->delivered == 1) {
                                $order_status = 'Loaded';
                            } else if ($firstRow->d_packed == 1) {
                                $order_status = 'Packed';
                            } else if ($firstRow->picked == 1) {
                                $order_status = 'Picked';
                            } else if ($firstRow->picked == 0) {
                                $order_status = 'Order not picked';
                            }

                            $data['id']             = $firstRow->client_order;
                            $data['customer_name']  = $clientName;
                            $data['order_status']   = $order_status;
                            $data['order_date']     = date('d/m/Y', strtotime($firstRow->datetime));
                            $data['order_code']     = $order_code;
                            $data['delivery_code']  = $firstRow->delivery_code;
                            $data['delivery_id']    = $delivery_id = $firstRow->delivery_id;
                            $data['total_quantity'] = 0;
                            // Extract products for deliveries
                            foreach ($results as $row) {

                                $data['total_quantity'] += $row->qty;

                                $getProduct            = $this->global_model->getSingleRow('products', ['product_id' => $row->product_id], 'product_name, product_barcode, sku_part_number');

                                $product_barcode       = $this->global_model->getItemMultiConditions('barcode_manage', ['product_id' => $row->product_id, 'delivery_id' => $delivery_id], 'barcode');

                                $product = [
                                    "product_id"       => $row->product_id ?? 0,
                                    "product_name"     => $getProduct->product_name ?? "NA",
                                    "quantity"         => $row->order_qty ?? 0,
                                    "barcode"          => $product_barcode ?? $getProduct->product_barcode,
                                    "sku"              => $getProduct->sku_part_number ?? 0,
                                    "scan_status"      => $this->delivery_model->scanStatus($row->product_id, $firstRow->delivery_id),
                                    "product_location" => $row->pick_up_location,
                                ];
                                $data["products"][]    = $product;
                            }
                        }

                        //  ============== response data as get data by id

                        echo json_encode(['status' => true, 'message' => 'Order picked successfully', 'data' => $data]);
                        return;
                    }

                    // Fetch data for deliveries
                    $this->db->select('d.*, dd.*, d.packed as d_packed');
                    $this->db->from('deliveries d');
                    $this->db->join('delivery_details dd', 'd.delivery_id = dd.delivery_id', 'left');
                    $this->db->where('d.warehouse_id', $warehouseid);
                    $this->db->where('d.client_order',  $orderId);

                    $query    =  $this->db->get();
                    $results  =  $query->result();

                    // Process the query results for deliveries
                    if (!empty($results)) {
                        $firstRow     = $results[0];
                        // $clientName   = $this->global_model->getItem('clients', 'client_id', $firstRow->client_id, 'full_name');
                        $clientName   = $this->global_model->getItem('users', 'id', $firstRow->client_id, 'fullName');
                        $order_code   = $this->global_model->getItem('clientorders', 'order_id', $firstRow->client_order, 'order_code');

                        $order_status = 'NA';

                        if ($firstRow->delivered == 1) {
                            $order_status = 'Loaded';
                        } else if ($firstRow->d_packed == 1) {
                            $order_status = 'Packed';
                        } else if ($firstRow->picked == 1) {
                            $order_status = 'Picked';
                        } else if ($firstRow->picked == 0) {
                            $order_status = 'Order not picked';
                        }

                        $data['id']             = $firstRow->client_order;
                        $data['customer_name']  = $clientName;
                        $data['order_status']   = $order_status;
                        $data['order_date']     = date('d/m/Y', strtotime($firstRow->datetime));
                        $data['order_code']     = $order_code;
                        $data['delivery_code']  = $firstRow->delivery_code;
                        $data['delivery_id']    = $delivery_id = $firstRow->delivery_id;
                        $data['total_quantity'] = 0;
                        // Extract products for deliveries
                        foreach ($results as $row) {

                            $data['total_quantity'] += $row->qty;

                            $getProduct            = $this->global_model->getSingleRow('products', ['product_id' => $row->product_id], 'product_name, product_barcode, sku_part_number');

                            $product_barcode       = $this->global_model->getItemMultiConditions('barcode_manage', ['product_id' => $row->product_id, 'delivery_id' => $delivery_id], 'barcode');

                            $product = [
                                "product_id"       => $row->product_id ?? 0,
                                "product_name"     => $getProduct->product_name ?? "NA",
                                "quantity"         => $row->order_qty ?? 0,
                                "barcode"          => $product_barcode ?? $getProduct->product_barcode,
                                "sku"              => $getProduct->sku_part_number ?? 0,
                                "scan_status"      => $this->delivery_model->scanStatus($row->product_id, $firstRow->delivery_id),
                                "product_location" => $this->delivery_model->getProductPickupLocation($row->product_id, $firstRow->delivery_id),
                            ];
                            $data["products"][]    = $product;
                        }
                    }

                    //  ============== response data as get data by id

                    echo json_encode(['status' => true, 'message' => 'Barcode matched & product maked as scanned', 'data' => $data]);
                    return;
                } else {
                    echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.']);
                    return;
                }
            } else {
                echo json_encode(['status' => false, 'message' => 'Barcode does not exist']);
                return;
            }
        } else {
            echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
            return;
        }
    }

    function update_order_status($orderId)
    {
        if (!ctype_digit($orderId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Order ID']);
            return;
        }

        $result = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);

        if (!empty($result)) {

            // check if order is packed & slip is scanned
            if ($result->picked == 0) {
                echo json_encode(['status' => false, 'message' => 'Order is not picked yet!']);
                return;
            }

            $delivery_id = $result->delivery_id;
            $warehouseId = $result->warehouse_id;
            $userId = $this->user_id ?? 0;

            // Get delivery details to deduct stock for each product
            $deliveryDetails = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $delivery_id]);

            foreach ($deliveryDetails as $detail) {
                $product_id = $detail->product_id;
                $order_qty = (int)$detail->order_qty;

                // Idempotency: Check if inventory out already exists for this delivery and product
                $existingOut = $this->db->from('inventory')
                    ->where([
                        'delivery_id'  => $delivery_id,
                        'product_id'   => $product_id,
                        'warehouse_id' => $warehouseId
                    ])
                    ->where('out_inv >', 0)
                    ->count_all_results();

                if ($existingOut == 0 && $order_qty > 0) {
                    // 1) Mark the reserved barcodes as used (consumed)
                    $this->db->where(['product_id' => $product_id, 'delivery_id' => $delivery_id, 'is_used' => 0]);
                    $this->db->order_by('id', 'DESC');
                    $this->db->limit($order_qty);
                    $barcodesToConsume = $this->db->get('barcode_manage')->result();

                    if (!empty($barcodesToConsume)) {
                        $consumeIds = array_map(function($row){ return (int)$row->id; }, $barcodesToConsume);
                        $this->db->where_in('id', $consumeIds)->update('barcode_manage', ['is_used' => 1]);
                    }

                    // 2) Insert inventory out entry for the approved quantity
                    $invOut = array(
                        'dateinventory' => date("Y-m-d"),
                        'inn'           => 0,
                        'out_inv'       => $order_qty,
                        'product_id'    => $product_id,
                        'warehouse_id'  => $warehouseId,
                        'transfer_id'   => 0,
                        'delivery_id'   => $delivery_id,
                        'order_id'      => (int)$orderId,
                        'lot'           => 'Delivery #'.$delivery_id,
                        'user_id'       => $userId
                    );
                    $this->db->insert('inventory', $invOut);
                }
            }

            // Mark order as packed
            $packed = ['packed' => 1];
            $this->db->where(['delivery_id' => $delivery_id]);
            $this->db->update('deliveries', $packed);

            echo json_encode(['status' => true, 'message' => 'Marked as pack and stock deducted']);
            return;
        }
        echo json_encode(['status' => false, 'message' => 'Data not found']);
        return;
    }

    function packingslip($orderId)
    {
        if (!ctype_digit($orderId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Order ID']);
            return;
        }

        $result = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);

        if (!empty($result)) {
            $delivery_id = $result->delivery_id;

            if ($result->packed == '1') {

                $link = $this->generatePackingSlip($delivery_id);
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

    // api/packaging/scan-barcode/{orderId}
    public function scan_package_slip($orderId)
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

        $result = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);

        if ($result) {
            // update slip status - slip_scan_status  
            $delivery_id  = $result->delivery_id;
            $delivDate    = $result->datetime;

            $packingListCode = idate('Y', strtotime($delivDate)) . idate('d', strtotime($delivDate)) . idate('m', strtotime($delivDate)) . idate('z', strtotime($delivDate)) . substr(str_repeat(0, 3) . (intval($this->global_model->getLastId('deliveries', 'delivery_id')) + 1), -3);

            if ($scanCode == $packingListCode) {
                $data = ['slip_scan_status' => 1];
                $this->db->where(['delivery_id' => $delivery_id]);
                $this->db->update('delivery_details', $data);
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

    function fetch_load_order_details($orderId)
    {
        $result = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);
        $order = $this->global_model->RetreiveRow('clientorders', ['order_id' => $orderId]);

        if ($result) {
            $delivery_id  =  $result->delivery_id;
            $warehouseid  =  $this->warehouseid;

            // check if order is packed & slip is scanned
            if ($result->picked == 0) {
                echo json_encode(['status' => false, 'message' => 'Order is not picked yet!']);
                return;
            }
            if ($result->packed == 0) {
                echo json_encode(['status' => false, 'message' => 'Order is not packed yet!']);
                return;
            }
            $deliveryDetails = $this->global_model->RetreiveRow('delivery_details', ['delivery_id' => $delivery_id]);
            if ($deliveryDetails->slip_scan_status == 0) {
                echo json_encode(['status' => false, 'message' => 'Order is not scanned yet!']);
                return;
            }
            $loading_details = $this->global_model->RetreiveRow('loadings', ['reference_id' => $delivery_id]);
            $this->db->select('d.*, dd.*, d.packed as d_packed');
            $this->db->from('deliveries d');
            $this->db->join('delivery_details dd', 'd.delivery_id = dd.delivery_id', 'left');
            $this->db->where('d.warehouse_id', $warehouseid);
            $this->db->where('d.delivery_id',  $delivery_id);

            $query = $this->db->get();
            $results = $query->result();

            $data = [];
            // Process the query results for deliveries
            if (!empty($results)) {
                $firstRow   = $results[0];
                $clientName = $this->global_model->getItem('users', 'id', $firstRow->client_id, 'fullName');

                $order_status = 'NA';

                if ($firstRow->delivered == 1) {
                    $order_status = 'Order Loaded';
                } else if ($firstRow->d_packed == 1) {
                    $order_status = 'Order Packed';
                } else if ($firstRow->picked == 1) {
                    $order_status = 'Order Picked';
                } else if ($firstRow->picked == 0) {
                    $order_status = 'Order not picked';
                }

                // ---- SUM total quantity from details ----
                $total_quantity = 0;
                foreach ($results as $r) {
                    $total_quantity += (int) ($r->qty ?? $r->qty ?? 0);
                }

                $data['id']             = $firstRow->delivery_id;
                $data['customer_name']  = $clientName;
                $data['order_status']   = $order_status;
                $data['order_date']     = date('d/m/Y', strtotime($firstRow->datetime));
                $data['delivery_code']  = $firstRow->delivery_code;
                $data['order_code']     = $order->order_code;
                $data['total_quantity'] = $total_quantity;
                $data['order_id']       = $firstRow->client_order;

                // loading_date with special validation
                $data['loading_date'] = (!empty($loading_details->transport_date) && $loading_details->transport_date != '0000-00-00')
                    ? date('d/m/Y', strtotime($loading_details->transport_date))
                    : '-';

                // Other fields using helper
                $data['vehicle_registration']  = (!empty($loading_details) && !empty($loading_details->vehicle_registration))
                    ? $loading_details->vehicle_registration
                    : '';

                $data['driver_name']           = (!empty($loading_details) && !empty($loading_details->driver_name))
                    ? $loading_details->driver_name
                    : '';

                $data['driver_id_number']      = (!empty($loading_details) && !empty($loading_details->driver_id_number))
                    ? $loading_details->driver_id_number
                    : '';

                // driver_image with special logic
                $data['driver_image'] = (!empty($loading_details) && !empty($loading_details->driver_image))
                    ? generateSignedUrl('uploads/driver/' . $loading_details->driver_image)
                    : '';

                $data['vehicle_image'] = (!empty($loading_details) && !empty($loading_details->vehicle_image))
                    ? generateSignedUrl('uploads/vehicle/' . $loading_details->vehicle_image)
                    : '';

                $link = $this->generatePackingSlip($delivery_id);
                $data['link']                  =  $link ?? '';
            }

            echo json_encode(['status' => true, 'message' => 'Load order details fetched successfully', 'data' => $data]);
            return;
        } else {
            echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
            return;
        }
    }

    function load_order_status($orderId)
    {
        // Set response header
        header('Content-Type: application/json');

        if (!ctype_digit($orderId)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Order ID']);
            exit;
        }
        // Retrieve order details
        $result = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);
        if (!$result) {
            echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
            exit;
        }
        // Check if order is picked
        if ($result->picked == 0) {
            echo json_encode(['status' => false, 'message' => 'Order is not picked yet!']);
            exit;
        }
        // Check if order is packed
        if ($result->packed == 0) {
            echo json_encode(['status' => false, 'message' => 'Order is not packed yet!']);
            exit;
        }
        // Get delivery details
        $delivery_id     = $result->delivery_id;
        $deliveryDetails = $this->global_model->RetreiveRow('delivery_details', ['delivery_id' => $delivery_id]);

        if (!$deliveryDetails) {
            echo json_encode(['status' => false, 'message' => 'Delivery details not found!']);
            exit;
        }
        // Check slip scan status
        if ($deliveryDetails->slip_scan_status == 0) {
            echo json_encode(['status' => false, 'message' => 'Order is not scanned yet!']);
            exit;
        }

        // Update order status
        $this->db->where(['delivery_id' => $delivery_id]);
        $this->db->update('deliveries', ['delivered' => 1]);

        $this->db->where(['order_id' => $orderId]);
        $this->db->update('clientorders', ['delivered' => 1]);

        // Fetch data for deliveries
        $this->db->select('d.*, dd.*, d.packed as d_packed');
        $this->db->from('deliveries d');
        $this->db->join('delivery_details dd', 'd.delivery_id = dd.delivery_id', 'left');
        $this->db->where('d.warehouse_id', $this->warehouseid);
        $this->db->where('d.client_order',  $orderId);

        $query    =  $this->db->get();
        $results  =  $query->result();

        // Process the query results for deliveries
        if (!empty($results)) {
            foreach ($results as $val) {

                $inv[] = array(
                    'dateinventory' => date("Y-m-d"),
                    'out_inv'       => $val->qty,
                    'product_id'    => $val->product_id,
                    'warehouse_id'  => $this->warehouseid,
                    'order_id'      => $orderId,
                    'lot'           => 'Order-' . $orderId,
                    'user_id'       => $this->user_id
                );

                // remove from temp Inventory
                $this->db->delete('inventory_tmp', array('product_id' => $val->product_id, 'order_id' => $orderId));
            }
            if (!empty($inv)) {
                $this->db->insert_batch('inventory', $inv);
            }
        }

        echo json_encode(['status' => true, 'message' => 'Order loaded successfully']);
        exit;
    }

    public function generatePackingSlip($delivery_id)
    {
        require_once APPPATH . '../vendor/autoload.php';

        // Retrieve data
        $result = $this->global_model->RetreiveRow('deliveries', ['delivery_id' => $delivery_id]);

        if (!$result) {
            show_error('No delivery data found for this order', 404);
            return;
        }

        $id = $result->delivery_id;

        $data['title']           = $this->lang->line('packing_slip');
        $data['companyRow']      = $this->global_model->getSingleRow('companysettings', ['id' => 1]);
        $data['deliveryRow']     = $delivery = $this->global_model->getSingleRow('deliveries', ['delivery_id' => $id]);
        $data['deliveryDetails'] = $this->global_model->RetreiveData('delivery_details', ['delivery_id' => $id]);
        $data['addressRow']      = $this->db->where(['order_id' => $delivery->client_order])->get('clientorder_address')->row();
        $data['orderCode']       = $this->global_model->getItem('clientorders', 'order_id', $delivery->client_order, 'order_code');

        $data['driverDetails']   = $this->db
            ->select('vehicle_registration, driver_name, driver_id_number')
            ->from('loadings')
            ->where('reference_id', $delivery_id)
            ->order_by('id', 'DESC')   // ← newest first
            ->get()
            ->row();

        $deliveryCode = $delivery->delivery_code;

        $path = FCPATH . 'assets/img/Ups logo.svg';
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data1 = file_get_contents($path);
        $data['logo_base64'] = 'data:image/' . $type . ';base64,' . base64_encode($data1);

        // Load view content as HTML
        $html = $this->load->view('pickpack/packinglistForApp', $data, true);
        // print_r($html); exit;    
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
        $fileName = "Order_$deliveryCode.pdf";
        $tmpPath = sys_get_temp_dir() . '/' . $fileName;
        file_put_contents($tmpPath, $pdfContent);

        // Upload to GCP
        $destination = 'uploads/pdfs/' . $fileName;
        upload_to_gcp($tmpPath, $destination); // Define this helper separately

        // Delete the temp file after upload
        @unlink($tmpPath);

        // Optionally return signed URL or confirmation
        return get_gcp_signed_url($destination);
    }

    public function customer_orders()
    {
        $warehouseid = $this->warehouseid;

        // Ensure page and limit are valid
        $page    =  max(1, (int) ($this->input->get('page') ?? 1));
        $limit   =  max(1, (int) ($this->input->get('limit') ?? 10));
        $offset  =  ($page - 1) * $limit;

        // Get search filter
        $search         =  $this->input->get('search');
        $sortDirection  =  $this->input->get('sort_date') ?? 'desc'; // Get date sorting direction (asc/desc)
        $sortDirection  =  in_array(strtolower($sortDirection), ['asc', 'desc']) ? $sortDirection : 'desc';

        $date_from      =  $this->input->get('date_from'); // Get date from
        $date_to        =  $this->input->get('date_to');   // Get date to
        $status         =  $this->input->get('status');    // Get status filter

        // Query conditions
        $this->db->select("deliveries.delivery_id AS id, 'delivery' AS type, clientorders.order_code, deliveries.datetime, deliveries.delivery_code, clientorders.client_id, deliveries.client_order, users.fullName AS customer_name, deliveries.picked, deliveries.packed, deliveries.delivered")
            ->from("deliveries")
            ->join('clientorders', 'clientorders.order_id = deliveries.client_order')
            ->join('users', 'users.id = clientorders.client_id', 'left')
            ->where(['assign_id' => $this->user_id, 'deliveries.warehouse_id' => $warehouseid]);

        // Apply search filter
        if (!empty($search)) {
            $escapedSearch = $this->db->escape_like_str($search);

            $this->db->group_start()
                ->like('clientorders.order_code', $search)
                ->or_like('deliveries.delivery_code', $search)
                ->or_where("clientorders.client_id IN (SELECT id FROM users WHERE fullName LIKE '%{$escapedSearch}%')", null, false)
                ->group_end();
        }

        // Apply date filter
        if (!empty($date_from)) {
            $this->db->where('deliveries.datetime >=', $date_from);
        }
        if (!empty($date_to)) {
            $this->db->where('deliveries.datetime <=', $date_to);
        }

        // Apply status filter // not_picked(1), picked(2),  packed(3), delivered(4)
        if (isset($status)) {
            if ($status == 4) {
                $this->db->where(['deliveries.picked' => 1, 'deliveries.packed' => 1, 'deliveries.delivered' => 1]);
            } else if ($status == 3) {
                $this->db->where(['deliveries.picked' => 1, 'deliveries.packed' => 1, 'deliveries.delivered' => 0]);
            } else if ($status == 2) {
                $this->db->where(['deliveries.picked' => 1, 'deliveries.packed' => 0, 'deliveries.delivered' => 0]);
            } else if ($status == 1) {
                $this->db->where(['deliveries.picked' => 0, 'deliveries.packed' => 0, 'deliveries.delivered' => 0]);
            }
        } else {
            $this->db->where("deliveries.assign_id IS NOT NULL AND deliveries.delivered = 0");
        }

        // Get total records count (for pagination)
        $total_records = (int)$this->db->count_all_results('', false);

        // Apply sorting and limit
        $this->db->order_by('deliveries.delivery_id', $sortDirection)->limit($limit, $offset);

        $query   =  $this->db->get();
        $result  =  $query->result();

        // OPTIMIZATION: The delivery status is already available in the main query result
        // No need for individual queries - use the data from the JOIN
        $data = [];
        foreach ($result as $row) {
            $customerName = $row->customer_name ?? '';

            $order_status = "Order not picked"; // Default status

            // Use the delivery status from the main query result instead of individual queries
            if ($row->delivered == 1) {
                    $order_status = 'Order Loaded';
            } elseif ($row->packed == 1) {
                    $order_status = 'Order Packed';
            } elseif ($row->picked == 1) {
                    $order_status = 'Order Picked';
            }

            $data[] = [
                'id'            => $row->client_order,
                'type'          => $row->type,
                'order_code'    => $row->order_code,
                'delivery_code' => $row->delivery_code,
                'date'          => date('d/m/Y', strtotime($row->datetime)),
                'customer_name' => $customerName,
                'order_status'  => $order_status
            ];
        }

        // Dynamic Count of Picked, Packed, and Loaded (single query, no IN loops)
        $counting = $this->db->select([
            'SUM(CASE WHEN picked = 0 AND packed = 0 AND delivered = 0 THEN 1 ELSE 0 END) AS not_picked',
            'SUM(CASE WHEN picked = 1 AND packed = 0 AND delivered = 0 THEN 1 ELSE 0 END) AS picked',
            'SUM(CASE WHEN picked = 1 AND packed = 1 AND delivered = 0 THEN 1 ELSE 0 END) AS packed',
            'SUM(CASE WHEN picked = 1 AND packed = 1 AND delivered = 1 THEN 1 ELSE 0 END) AS loaded'
        ])->from('deliveries')
            ->where('warehouse_id', $warehouseid)
          ->where('assign_id', $this->user_id)
          ->get()
          ->row_array();

        // Return JSON Response
        echo json_encode([
            'status'  => !empty($data),
            'message' => !empty($data) ? 'Order list' : 'No data found',
            'data'    => [
                'counting'   => $counting,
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

    public function customer_list()
    {
        // Fetch orders for the authenticated user  == $user->id
        $data = $this->users_model->get_customers_by_warehouse($this->warehouseid, $this->user_id);
        
        if (!empty($data)) {
            echo json_encode([
                'status'  => true,
                'message' => 'Customers list',
                'data'    => $data
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'Customers not found',
                'data'    => []
            ]);
        }
    }

    public function product_list($c_id)
    {
        // Fetch orders for the authenticated user  ==  
        $customer_data = $this->users_model->get_customers_by_warehouse($this->warehouseid);
        $customerExists = false;

        foreach ($customer_data as $customer) {
            if ($customer->id == $c_id) {
                $customerExists = true;
                break;
            }
        }

        if (!$customerExists) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['status' => false, 'message' => 'Invalid Customer ID']));
        }

        $data = $this->global_model->retrieveSelectedData('products', 'product_id, product_name, product_barcode, sku_part_number, warehouse_id, description', ['warehouse_id' => $this->warehouseid, 'client_id' => $c_id], 'product_id');

        $productsArr = [];

        if (!empty($data)) {

            foreach ($data as $datum) {
                $getInventoryQty = productInventory($datum->product_id, $datum->warehouse_id);
                // if ($getInventoryQty > 0) {
                    $productsArr[] = [
                        "product_id"      => $datum->product_id,
                        "product_name"    => $datum->product_name,
                        "product_barcode" => $datum->product_barcode,
                        "sku_part_number" => $datum->sku_part_number,
                        "description"     => $datum->description,
                        "available_qty"   => $getInventoryQty
                    ];
                // }
            }

            echo json_encode([
                'status' => true,
                'message' => 'Products list',
                'data' => $productsArr
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'No Products available',
                'data' => []
            ]);
        }
    }

    //SAVE CUSTOMER ORDER == Outbound order
    public function create_order_outbound_request()
    {
        $this->load->library('form_validation');

        // Get request headers
        $contentType = $this->input->server('CONTENT_TYPE');
        // Initialize input data
        $inputData = [];

        header('Content-Type: application/json');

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
            'customer_id'   => 'Customer ID',
            'name'          => 'Name',
            'email'         => 'Email',
            'phone'         => 'Phone',
            'pin'           => 'PIN code',
            'city'          => 'City',
            'state'         => 'State',
            'country'       => 'Country',
            'address'       => 'Address',
        ];

        foreach ($requiredFields as $key => $label) {
            $value = trim($inputData[$key] ?? '');
            if (empty($value)) {
                echo json_encode(['status' => false, 'message' => "Please enter {$label}"]);
                return;
            }
            $inputData[$key] = $value; // sanitize and re-assign
        }

        // Step 3: Optional values
        $remark       = trim($inputData['remark'] ?? '');
        $product_ids  = $inputData['product_id'] ?? [];
        $product_qtys = $inputData['product_qty'] ?? [];

        // Step 4: Validate product arrays
        if (!is_array($product_ids) || empty($product_ids)) {
            echo json_encode(['status' => false, 'message' => 'Product ID list is missing or invalid']);
            return;
        }

        $checkQty = '';
        foreach ($product_ids as $key => $pid) {
            $pid = trim($pid ?? '');
            $qty = (float) trim($product_qtys[$key] ?? '0');

            // Check quantity in stock
            $checkQty = (float) productInventory($pid, $this->warehouseid);

            if ($checkQty < $qty) {
                echo json_encode(['status' => false, 'message' => "Product quantity is not sufficient"]);
                return;
            }

            if (empty($pid)) {
                echo json_encode(['status' => false, 'message' => "Product ID at position {$key} is missing"]);
                return;
            }

            if (empty($qty)) {
                echo json_encode(['status' => false, 'message' => "Product quantity at position {$key} is missing"]);
                return;
            }
        }

        // Step 5: Preprocess some values
        $user         = authenticate(); // Ensure user is authenticated
        $customer_id  = intval($this->global_model->sanitizeString($inputData['customer_id']));
        $warehouse_id = intval($this->warehouseid);

        $limited_period  =  !empty($inputData['delivery_date']) ? 1 : 0;
        $delivery_date = !empty($inputData['delivery_date'])
            ? date('Y-m-d', strtotime($inputData['delivery_date'])) // use user input
            : date('Y-m-d');

        $cpoCode = 'CPO-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('clientorders', 'order_id')) + 1), -4) . '-' . date('y');

        // ================================
        $labels = $this->input->post('label');
        $inputs = $this->input->post('input');
        $cpo_number = $this->input->post('cpoNumber');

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

        $approved = 0;
        if ($this->users_model->isCustomUser(intval($user->id))) {
            $approved = 3;
        }

        // Step 6: Insert into clientorders
        $custorder = [
            'order_code'       => $cpo_number ?? $cpoCode,
            'datetime'         => date('Y-m-d'),
            'client_id'        => $customer_id,
            'warehouse_id'     => $warehouse_id,
            'limited_period'   => $limited_period,
            'delivery_limit'   => $delivery_date,
            'custom_inputs'    => $custom_inputs_json,
            'agent_id'         => intval($user->id),
            'created_datetime' => date("Y-m-d H:i:s"),
            'approved' => $approved,
            'created_by'      => intval($user->id)
        ];

        $this->db->insert('clientorders', $custorder);
        $order_id = $this->db->insert_id();

        // Step 7: Insert into clientorder_details
        if ($order_id) {
            $orderDetails = [];
            foreach ($product_ids as $key => $pid) {
                $orderDetails[] = [
                    'order_id'     => $order_id,
                    'warehouse_id' => $warehouse_id,
                    'product_id'   => $this->global_model->sanitizeString($pid),
                    'qty'          => $this->global_model->sanitizeString($product_qtys[$key])
                ];

                // add approved quantity to temporary inventory ==> Reserved out
                $tmp_inv[] = array(
                    'dateinventory'    => date("Y-m-d"),
                    'out_inv'         => $this->global_model->sanitizeString($product_qtys[$key]),
                    'product_id'    => $this->global_model->sanitizeString($pid),
                    'warehouse_id'     => $warehouse_id,
                    'order_id'         => $order_id,
                    'lot'             => $this->global_model->sanitizeString($this->input->post('custOrderCode')),
                    'user_id'         => $user->id
                );
            }
            if (!empty($tmp_inv)) {
                $this->db->insert_batch('inventory_tmp', $tmp_inv);
            }
            
            $this->db->insert_batch('clientorder_details', $orderDetails);

            // Step 8: Insert into clientorder_address
            $orderAddress = [
                'order_id'    => $order_id,
                'client_id'   => $customer_id,
                'full_name'   => $this->global_model->sanitizeString($inputData['name']),
                'address'     => $this->global_model->sanitizeString($inputData['address']),
                'phone'       => $this->global_model->sanitizeString($inputData['phone']),
                'email'       => $this->global_model->sanitizeString($inputData['email']),
                'pincode'     => $this->global_model->sanitizeString($inputData['pin']),
                'description' => $this->global_model->sanitizeString($remark),
                'city'        => $this->global_model->sanitizeString($inputData['city']),
                'state'       => $this->global_model->sanitizeString($inputData['state']),
                'country'     => $this->global_model->sanitizeString($inputData['country']),
            ];

            $this->db->insert('clientorder_address', $orderAddress);

            echo json_encode(['status' => true, 'message' => 'Order request created successfully.']);
            return;
        }

        // Final fallback
        echo json_encode(['status' => false, 'message' => 'Order request not created.']);
    }

    //SAVE CUSTOMER ORDER == Inbound order
    public function create_order_inbound_request()
    {
        header('Content-Type: application/json');

        // Step 1: Detect request type and extract input
        $contentType = $this->input->server('CONTENT_TYPE');
        $inputData = [];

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
            'customer_id'   => 'Customer ID',
            'product_id'    => 'Product ID',
            'product_qty'   => 'Product Quantity',
        ];

        foreach ($requiredFields as $key => $label) {
            $value = trim($inputData[$key] ?? '');
            if (empty($value)) {
                echo json_encode(['status' => false, 'message' => "Please enter {$label}"]);
                return;
            }
            $inputData[$key] = $value; // sanitize and re-assign
        }

        // Step 6
        $stock = array(
            'date'             => date('Y-m-d'),
            'quantity'      => $this->global_model->sanitizeString($this->input->post('product_qty')),
            'product_id'    => $this->global_model->sanitizeString($this->input->post('product_id')),
            'warehouse_id'     => intval($this->warehouseid),
            'requested_by'     => $this->user_id,
            'reference'     => $this->global_model->sanitizeString($this->input->post('reference')),
            'created_datetime' => date('Y-m-d H:i:s')
        );

        // Only user_type=1 gets 'stocked' status, all others get 'requested' or 'user-requested'
        $user_data = $this->db->select('user_type')->where('id', $this->user_id)->get('users')->row();
        if ($user_data && $user_data->user_type == 1) {
            $stock['status'] = 'stocked';
        } else if ($this->users_model->isCustomUser(intval($this->user_id))) {
            $stock['status'] = 'user-requested';
        } else {
            $stock['status'] = 'requested';
        }

        $this->db->insert('addstock_request', $stock);
        $filledIn = TRUE;

        // Step 5
        if ($filledIn) {
            echo json_encode(['status' => true, 'message' => 'Inbound order request created successfully.']);
            return;
        }

        // Final fallback
        echo json_encode(['status' => false, 'message' => 'Inbound order request not created.']);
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
            'details_id'   => 'Details ID',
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
        $fileName   = $fileName1 = '';

        // check details_id
        if (!empty($_FILES['driver_image']['name'])) {

            $fileName0 = $_FILES['driver_image']['name'];
            $phrase    = substr(md5(uniqid(rand(), true)), 16, 16);
            $ext       = '.' . pathinfo($fileName0, PATHINFO_EXTENSION);
            $fileName  = $phrase . $ext;
            $destination = 'uploads/driver/' . $fileName;
            $filePath    = $_FILES['driver_image']['tmp_name']; // Image file from form upload
            upload_to_gcp($filePath, $destination);
        }

        if (!empty($_FILES['vehicle_image']['name'])) {

            $fileName01  = $_FILES['vehicle_image']['name'];
            $phrase1     = substr(md5(uniqid(rand(), true)), 16, 16);
            $ext1        = '.' . pathinfo($fileName01, PATHINFO_EXTENSION);

            $fileName1   = $phrase1 . $ext1;

            $destination1 = 'uploads/vehicle/' . $fileName1;

            $filePath1    = $_FILES['vehicle_image']['tmp_name']; // Image file from form upload

            upload_to_gcp($filePath1, $destination1);
        }

        $loading['driver_name'] = $this->global_model->sanitizeString($this->input->post('driver_name'));
        $loading['vehicle_registration'] = $this->global_model->sanitizeString($this->input->post('vehicle_registration'));
        $loading['driver_id_number'] = $this->global_model->sanitizeString($this->input->post('driver_id_number'));
        $loading['drive_image']      = $fileName;
        $loading['vehicle_image']    = $fileName1;

        $deliveries = $this->global_model->RetreiveRow('deliveries', ['client_order' => $details_id]);

        // Check if the record exists
        $this->db->where('reference_id', $deliveries->delivery_id);
        $exists = $this->db->get('loadings')->num_rows();

        if ($exists > 0) {
            // Record exists, perform update
            $this->db->where('reference_id', $deliveries->delivery_id);
            $updateLoading = $this->db->update('loadings', $loading);
        } else {

            // Record doesn't exist, perform insert
            $loading['reference_id'] = $deliveries->delivery_id;
            $updateLoading = $this->db->insert('loadings', $loading);
        }

        if ($updateLoading) {
            echo json_encode(['status' => true, 'message' => 'Details updated successfully.', 'loading' => $loading]);
            return;
        }

        // Final fallback
        echo json_encode(['status' => false, 'message' => 'Details not updated.']);
    }

    public function get_cpo_number()
    {
        $cpo_number = 'CPO-' . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('clientorders', 'order_id')) + 1), -4) . '-' . date('y');
        echo json_encode(['status' => true, 'message' => 'Latest CPO number fetched.', 'data' => $cpo_number]);
        return;
    }

    function customer_order_by_id($deliveryId)
    {
        // Validate orderId
        if (!is_numeric($deliveryId)) {
            echo json_encode(['status' => false, 'message' => 'Please pass the Order ID.']);
            return;
        }
        $warehouseid = $this->warehouseid;
        $deliveryData = $this->global_model->RetreiveRow('deliveries', ['client_order' => $deliveryId]);
        if (empty($deliveryData)) {
            echo json_encode(['status' => false, 'message' => 'Order data not found.']);
            return;
        }
        $delivery_id = $deliveryData->delivery_id;

        // Fetch data for deliveries
        $this->db->select('d.*, dd.*, d.packed as d_packed');
        $this->db->from('deliveries d');
        $this->db->join('delivery_details dd', 'd.delivery_id = dd.delivery_id', 'left');
        $this->db->where('d.warehouse_id', $warehouseid);
        $this->db->where('d.delivery_id', $delivery_id);

        $query = $this->db->get();
        $results = $query->result();

        // Process the query results for deliveries
        if (!empty($results)) {
            $firstRow = $results[0];

            // OPTIMIZATION: Batch fetch client and order data
            $clientName = $this->global_model->getItem('users', 'id', $firstRow->client_id, 'fullName');
            $order_code = $this->global_model->getItem('clientorders', 'order_id', $firstRow->client_order, 'order_code');
            $order_status = 'NA';

            if ($firstRow->delivered == 1) {
                $order_status = 'Order Loaded';
            } else if ($firstRow->d_packed == 1) {
                $order_status = 'Order Packed';
            } else if ($firstRow->picked == 1) {
                $order_status = 'Order Picked';
            } else if ($firstRow->picked == 0) {
                $order_status = 'Order not picked';
            }

            $data['id']             = $firstRow->client_order;
            $data['customer_name']  = $clientName;
            $data['order_status']   = $order_status;
            $data['order_date']     = date('d/m/Y', strtotime($firstRow->datetime));
            $data['order_code']     = $order_code;
            $data['delivery_code']  = $firstRow->delivery_code;
            $data['delivery_id']    = $firstRow->delivery_id;
            $data['total_quantity'] = 0;

            // OPTIMIZATION: Collect all product IDs first, then batch fetch
            $productIds = array_unique(array_column($results, 'product_id'));
            
            // Batch fetch all products at once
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

            // OPTIMIZATION: Batch fetch all barcodes for this delivery at once
            $allBarcodes = [];
            $barcodeQuery = $this->db->select('product_id, barcode, scan_status')
                ->from('barcode_manage')
                ->where('delivery_id', $delivery_id)
                ->get();
            foreach ($barcodeQuery->result() as $bc) {
                $allBarcodes[$bc->product_id][] = $bc;
            }

            // Extract products for deliveries
            foreach ($results as $row) {
                $data['total_quantity'] += $row->qty;
                $product_id = $row->product_id;
                
                // Use pre-fetched product data
                $getProduct = $products[$product_id] ?? null;
                if (!$getProduct) {
                    continue; // Skip if product not found
                }

                // Check if barcodes exist for this product
                $product_barcodes = $allBarcodes[$product_id] ?? [];

                if (empty($product_barcodes)) {
                    // CRITICAL: Delete old unused auto-generated barcodes for this product first
                    $this->db->where('product_id', $product_id);
                    $this->db->where('is_used', 0);
                    $this->db->where('warehouse_id', $warehouseid);
                    $this->db->delete('barcode_manage');

                    // Sync real serial numbers from addstock_request instead of auto-generating
                    $this->product_model->syncBarcodesFromAddstock($product_id, $warehouseid, $row->order_qty, 'delivery', $delivery_id);
                    $this->product_model->update_barcode_usage($product_id, $row->order_qty, 'delivery', $delivery_id);

                    // Re-fetch barcodes after sync
                $product_barcodes = $this->db->select('barcode, scan_status')
                    ->from('barcode_manage')
                    ->where('product_id', $product_id)
                    ->where('delivery_id', $delivery_id)
                    ->get()
                    ->result_array();
                }

                if (!empty($product_barcodes)) {
                    foreach ($product_barcodes as $bc) {
                        $product = [
                            "product_id"       => $product_id ?? 0,
                            "product_name"     => $getProduct->product_name ?? "NA",
                            "quantity"         => 1,
                            "barcode"          => is_array($bc) ? $bc['barcode'] : $bc->barcode,
                            "scan_status"      => (is_array($bc) ? $bc['scan_status'] : $bc->scan_status) == 1 ? true : false, // ✅ boolean
                            "product_location" => $row->pick_up_location,
                            "sku"              => $getProduct->sku_part_number ?? "NA",
                        ];
                        $data["products"][] = $product;
                    }
                } else {
                    // fallback if no barcode found
                    $product = [
                        "product_id"       => $product_id ?? 0,
                        "product_name"     => $getProduct->product_name ?? "NA",
                        "quantity"         => $row->order_qty ?? 0,
                        "barcode"          => $getProduct->product_barcode ?? "NA",
                        "scan_status"      => false, // Fixed: was 0, now boolean false
                        "product_location" => $row->pick_up_location,
                        "sku"              => $getProduct->sku_part_number ?? "NA",
                    ];
                    $data["products"][] = $product;
                }
            }
        }

        // Return or use the $data array
        if (!empty($data)) {
            echo json_encode([
                'status'  => true,
                'message' => 'Order details',
                'data'    => $data
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'No data found'
            ]);
        }
    }

    public  function scan_barcode($orderId)
    {
        $this->load->library('form_validation');
        $contentType = $this->input->server('CONTENT_TYPE');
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

        // check order data
        $deliveryData = $this->global_model->RetreiveRow('deliveries', ['client_order' => $orderId]);
        if (!$deliveryData) {
            echo json_encode(['status' => false, 'message' => 'Data not found for this order']);
            return;
        }

        $delivery_id  = $deliveryData->delivery_id;
        $warehouseid  = $this->warehouseid;

        $check_product_id = null;
        $scanned_barcode = null;

        // If SKU is provided, find the next available barcode for that product
        if (!empty($sku)) {
            // First, find the product by SKU in this order
            $this->db->select('dd.product_id, dd.qty');
            $this->db->from('delivery_details dd');
            $this->db->join('products p', 'dd.product_id = p.product_id', 'left');
            $this->db->where('dd.delivery_id', $delivery_id);
            $this->db->where('p.sku_part_number', $sku);
            $productRow = $this->db->get()->row();

            if (!$productRow) {
                echo json_encode(['status' => false, 'message' => 'Product with SKU "' . $sku . '" not found in this order']);
                return;
            }

            $check_product_id = $productRow->product_id;

            // Find the next available (unscanned) barcode for this product in this delivery
            $this->db->select('barcode, id');
            $this->db->from('barcode_manage');
            $this->db->where('product_id', $check_product_id);
            $this->db->where('delivery_id', $delivery_id);
            $this->db->where('scan_status', 0);
            // Pick reserved-but-not-yet-consumed serials; consumption happens on successful scan
            $this->db->where('is_used', 0);
            $this->db->order_by('id', 'ASC');
            $this->db->limit(1);
            $barcodeRow = $this->db->get()->row();

            if (!$barcodeRow) {
                echo json_encode(['status' => false, 'message' => 'No available barcodes found for SKU "' . $sku . '" in this order']);
                return;
            }

            $scanned_barcode = $barcodeRow->barcode;

            // Mark this barcode as scanned AND used (outbound delivery consumes stock)
            $this->db->where(['id' => $barcodeRow->id, 'delivery_id' => $delivery_id]);
            $this->db->update('barcode_manage', ['scan_status' => 1, 'is_used' => 1]);

        } else {
            // Original barcode scanning logic
            $this->db->where("BINARY barcode = '{$barcode}'", null, false);
            $this->db->where('delivery_id', $delivery_id);
            $barcodeRow = $this->db->get('barcode_manage')->row();

            if (!$barcodeRow) {
                echo json_encode(['status' => false, 'message' => 'Barcode does not exist']);
                return;
            }

            if ($barcodeRow->scan_status == 1) {
                echo json_encode(['status' => false, 'message' => 'This barcode has already been scanned.']);
                return;
            }

            $check_product_id = $barcodeRow->product_id;
            $scanned_barcode = $barcode;

            // Mark THIS barcode as scanned AND used (outbound delivery consumes stock)
            $this->db->where(['barcode' => $barcode, 'delivery_id' => $delivery_id]);
            $this->db->update('barcode_manage', ['scan_status' => 1, 'is_used' => 1]);
        }

        // Only proceed with status updates if we have a valid product_id
        if ($check_product_id) {
            // check if all barcodes for this product are scanned
            $this->db->select('COUNT(*) as total, SUM(scan_status) as scanned');
            $this->db->from('barcode_manage');
            $this->db->where('delivery_id', $delivery_id);
            $this->db->where('product_id', $check_product_id);
            $prodStats = $this->db->get()->row();

            if ($prodStats && $prodStats->total == $prodStats->scanned) {
                // mark product as scanned in delivery_details
                $this->db->where(['delivery_id' => $delivery_id, 'product_id' => $check_product_id]);
                $this->db->update('delivery_details', ['scan_status' => 1]);
            }

            // check if ALL barcodes in delivery are scanned
            $this->db->select('COUNT(*) as total, SUM(scan_status) as scanned');
            $this->db->from('barcode_manage');
            $this->db->where('delivery_id', $delivery_id);
            $allStats = $this->db->get()->row();

            if ($allStats && $allStats->total == $allStats->scanned) {
                $this->db->where(['delivery_id' => $delivery_id]);
                $this->db->update('deliveries', ['picked' => 1]);
            }
        }

        // Fetch data for deliveries (response preparation)
        $this->db->select('d.*, dd.*, d.packed as d_packed');
        $this->db->from('deliveries d');
        $this->db->join('delivery_details dd', 'd.delivery_id = dd.delivery_id', 'left');
        $this->db->where('d.warehouse_id', $warehouseid);
        $this->db->where('d.client_order',  $orderId);

        $query    =  $this->db->get();
        $results  =  $query->result();

        $data = [];

        if (!empty($results)) {
            $firstRow     = $results[0];
            $clientName   = $this->global_model->getItem('users', 'id', $firstRow->client_id, 'fullName');
            $order_code   = $this->global_model->getItem('clientorders', 'order_id', $firstRow->client_order, 'order_code');

            $order_status = 'NA';
            if ($firstRow->delivered == 1) {
                $order_status = 'Loaded';
            } else if ($firstRow->d_packed == 1) {
                $order_status = 'Packed';
            } else if ($firstRow->picked == 1) {
                $order_status = 'Picked';
            } else if ($firstRow->picked == 0) {
                $order_status = 'Order not picked';
            }

            $data['id']             = $firstRow->client_order;
            $data['customer_name']  = $clientName;
            $data['order_status']   = $order_status;
            $data['order_date']     = date('d/m/Y', strtotime($firstRow->datetime));
            $data['order_code']     = $order_code;
            $data['delivery_code']  = $firstRow->delivery_code;
            $data['delivery_id']    = $firstRow->delivery_id;
            $data['total_quantity'] = 0;
            $data["products"] = [];

            // Extract products for deliveries
            foreach ($results as $row) {
                $data['total_quantity'] += $row->qty;

                $getProduct = $this->global_model->getSingleRow(
                    'products',
                    ['product_id' => $row->product_id],
                    'product_name, product_barcode, sku_part_number'
                );

                // fetch ALL barcodes for product + delivery
                $this->db->select('barcode, scan_status');
                $this->db->from('barcode_manage');
                $this->db->where('product_id', $row->product_id);
                $this->db->where('delivery_id', $firstRow->delivery_id);
                $barcodes = $this->db->get()->result_array();

                if (!empty($barcodes)) {
                    foreach ($barcodes as $bc) {
                        $product = [
                            "product_id"       => $row->product_id ?? 0,
                            "product_name"     => $getProduct->product_name ?? "NA",
                            "quantity"         => 1,
                            "barcode"          => $bc['barcode'],
                            "scan_status"      => $bc['scan_status'] == 1 ? true : false,
                            "sku"              => $getProduct->sku_part_number ?? 0,
                            "product_location" => $this->delivery_model->getProductPickupLocation($row->product_id, $firstRow->delivery_id),
                        ];
                        $data["products"][] = $product;
                    }
                } else {
                    // fallback if no barcode found
                    $product = [
                        "product_id"       => $row->product_id ?? 0,
                        "product_name"     => $getProduct->product_name ?? "NA",
                        "quantity"         => 1,
                        "barcode"          => $getProduct->product_barcode ?? "NA",
                        "scan_status"      => false,
                        "sku"              => $getProduct->sku_part_number ?? 0,
                        "product_location" => $this->delivery_model->getProductPickupLocation($row->product_id, $firstRow->delivery_id),
                    ];
                    $data["products"][] = $product;
                }
            }
        }
        // Build success message based on scan type
        $scanType = !empty($sku) ? 'SKU' : 'Barcode';
        $scanValue = !empty($sku) ? $sku : $scanned_barcode;
        echo json_encode([
            'status' => true,
            'message' => $scanType . ' scanned successfully: ' . $scanValue,
            'data' => $data,
            'scanned_barcode' => $scanned_barcode
        ]);
    }
}

