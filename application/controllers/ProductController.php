<?php
defined('BASEPATH') or exit('No direct script access allowed');
#[AllowDynamicProperties]
class ProductController extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->database();
        $this->load->library(['form_validation', 'session', 'upload']);
        $this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model', 'transfer_model']);
        $this->lang->load('info', 'english');
        date_default_timezone_set('Asia/Kolkata');
    }

    public function switchLang($language = "")
    {
        $this->session->set_userdata('site_lang', $language);
        redirect(current_url());
    }

    public function index()
    {
        $data['title'] = $this->lang->line('products');
        $data['activemenu'] = 'prod';
        $data['products'] = $this->global_model->RetreiveData('products', '');
        $data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
        $this->load->view('inc/header', $data);
        $this->load->view('inc/topheader', $data);
        $this->load->view('inc/sidebar');
        $this->load->view('products/index');
        $this->load->view('inc/footer');
    }

    // new code start date 05/03/2025
    public function download_sample_csv()
    {
        // Define CSV headers exactly as specified
        $csv_data = "SKU/PART NUMBER,Product Name,DESCRIPTION,CATEGORY,SUB CATEGORY,PICUTURE LINK,LENGTH (M),WIDTH (M),SQM (M),COST ESTIMATION IN SAR,UNSPSC CODE,UOM,BASE PRICE,ASSET OWN BY,ASSET CLASSIFICATION,CUSTOM LABEL1,CUSTOM VALUE1,CUSTOM LABEL2,CUSTOM VALUE2,CUSTOM LABEL3,CUSTOM VALUE3,CUSTOM LABEL4,CUSTOM VALUE4,CUSTOM LABEL5,CUSTOM VALUE5\n";

        // Set CSV headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sample_products.csv"');

        // Output CSV data (Only headers, no sample data)
        echo $csv_data;
        exit;
    }

    public function download_stock_sample_csv()
    {
        // Define CSV headers exactly as specified
        $csv_data = "SKU,ITEM SERIAL NO.,QUANTITY,PROJECT NAME,DEPARTMENT,PO NO.,ORIGINAL DELIVERY DATE,OWNERSHIP / CURRENT CUSTODIAN,INBOUND WH UPS DATE,SHIPPER,PLAN CODE,CONDITION,ASSET BARCODE,ASSET LOCATION,ASSET AISLE,ORIGINAL ASSET AGE,VARIABLE ASSET AGE,CONTAINER PART #,CHECK BY,REMARKS,REMARKS 02,TRIP NO,AWB NO,PALLET\n";

        // Set CSV headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sample_stock_upload.csv"');

        // Output CSV data (Only headers, no sample data)
        echo $csv_data;
        exit;
    }

    public function uploadcsvproduct()
    {
        ini_set('max_execution_time', -1);
        ini_set('memory_limit', '8192M');

        $row_number = 0;
        $category_id = $department_id = $sub_category_id = $measuring_units_id = NULL;


        if (!empty($_FILES['uploadcsvpro']['tmp_name'])) {

            $this->load->database();

            $file = fopen($_FILES['uploadcsvpro']['tmp_name'], 'r');

            // Read headers to detect format
            $header_columns = fgetcsv($file);
            $norm = array_map(function ($h) {
                return strtoupper(trim($h));
            }, (array)$header_columns);

            // Detect new format (15 columns)
            $isNewProductFormat = false;
            $expectedNewFormat = [
                'SKU/PART NUMBER',
                'PRODUCT NAME',
                'DESCRIPTION',
                'CATEGORY',
                'SUB CATEGORY',
                'PICUTURE LINK',
                'LENGTH (M)',
                'WIDTH (CM)',
                'SQM (M)',
                'COST ESTIMATION IN SAR',
                'UNSPSC CODE',
                'UOM',
                'BASE PRICE',
                'ASSET OWN BY',
                'ASSET CLASSIFICATION'
            ];

            if (
                !empty($norm) && count($norm) >= count($expectedNewFormat) &&
                $norm[0] === $expectedNewFormat[0] && $norm[1] === $expectedNewFormat[1]
            ) {
                $isNewProductFormat = true;
            }

            $category_id = $sub_category_id = $measuring_units_id = $department_id = 0;


            // Process each row
            while (($row = fgetcsv($file)) !== FALSE) {

                if ($isNewProductFormat) {
                    // New format mapping (15 columns)
                    $sku_part_no     = !empty($row[0]) ? trim($row[0]) : null;
                    $product_name    = !empty($row[1]) ? trim($row[1]) : null;
                    $description     = !empty($row[2]) ? trim($row[2]) : null;
                    $category_name   = !empty($row[3]) ? trim($row[3]) : null;
                    $subcategory     = !empty($row[4]) ? trim($row[4]) : null;
                    $picture_link    = !empty($row[5]) ? trim($row[5]) : null;
                    $length          = !empty($row[6]) ? trim($row[6]) : 0;
                    $width           = !empty($row[7]) ? trim($row[7]) : 0;
                    $sqm             = !empty($row[8]) ? trim($row[8]) : 0;
                    $cost_estimation = !empty($row[9]) ? trim($row[9]) : 0;
                    $unspsc_code     = !empty($row[10]) ? trim($row[10]) : null;
                    $uom             = !empty($row[11]) ? trim($row[11]) : null;
                    $base_price      = !empty($row[12]) ? trim($row[12]) : 0;
                    $asset_own_by    = !empty($row[13]) ? trim($row[13]) : null;
                    $asset_classification = !empty($row[14]) ? trim($row[14]) : null;

                    // Set defaults for new format
                    $item_barcode = $sku_part_no; // Use SKU as barcode if not provided
                    $department = '';
                    $qty = 0; // No initial stock for new format
                    $project_name = '';
                    $pallet = '';
                    $asset_location = '';
                    $ownership = '';
                    $shipper = '';
                    $ups_date = null;
                    $trailer_trip = '';
                    $trip_day = '';
                    $awb_no = '';
                    $condition = '';
                    $po_no = '';
                    $origin_delivery_date = date('Y-m-d');
                    $ups_cost = $cost_estimation;
                    $customer_cost = $base_price;
                    $remark = '';
                    $custom_label1 = '';
                    $custom_value1 = '';
                    $custom_label2 = '';
                    $custom_value2 = '';
                    $custom_label3 = '';
                    $custom_value3 = '';
                    $custom_label4 = '';
                    $custom_value4 = '';
                    $custom_label5 = '';
                    $custom_value5 = '';
                } else {
                    // Legacy format mapping (38 columns)
                    $sku_part_no          = !empty($row[0])  ? trim($row[0])                                   : null;
                    $item_barcode         = !empty($row[1])  ? trim($row[1])                                   : null;
                    $department           = !empty($row[2])  ? trim($row[2])                                   : 0;
                    $description          = !empty($row[3])  ? trim($row[3])                                   : null;
                    $qty                  = !empty($row[4])  ? trim($row[4])                                   : 0;
                    $category_name        = !empty($row[5])  ? trim($row[5])                                   : null;
                    $subcategory          = !empty($row[6])  ? trim($row[6])                                   : null;
                    $project_name         = !empty($row[7])  ? trim($row[7])                                   : null;
                    $pallet               = !empty($row[8])  ? trim($row[8])                                   : null;
                    $asset_location       = !empty($row[9])  ? trim($row[9])                                   : null;
                    $asset_own_by         = !empty($row[10]) ? trim($row[10])                                  : null;
                    $ownership            = !empty($row[11]) ? trim($row[11])                                  : null;
                    $shipper              = !empty($row[12]) ? trim($row[12])                                  : null;
                    $ups_date             = !empty($row[13]) ? date('Y-m-d', strtotime(trim($row[13])))        : null;
                    $trailer_trip         = !empty($row[14]) ? trim($row[14])                                  : null;
                    $trip_day             = !empty($row[15]) ? trim($row[15])                                  : null;
                    $awb_no               = !empty($row[16]) ? trim($row[16])                                  : null;
                    $uom                  = !empty($row[17]) ? trim($row[17])                                  : null;
                    $condition            = !empty($row[18]) ? trim($row[18])                                  : null;
                    $length               = !empty($row[19]) ? trim($row[19])                                  : 0;
                    $width                = !empty($row[20]) ? trim($row[20])                                  : 0;
                    $sqm                  = !empty($row[21]) ? trim($row[21])                                  : 0;
                    $po_no                = !empty($row[22]) ? trim($row[22])                                  : 0;
                    $origin_delivery_date = !empty($row[23]) ? date('Y-m-d', strtotime(trim($row[23])))        : date('Y-m-d');
                    $ups_cost             = !empty($row[24]) ? trim($row[24])                                  : 0;
                    $customer_cost        = !empty($row[25]) ? trim($row[25])                                  : 0;
                    $remark               = !empty($row[26]) ? trim($row[26])                                  : null;
                    $imageName            = !empty($row[27]) ? trim($row[27])                                  : null;
                    $custom_label1        = !empty($row[28]) ? trim($row[28])                                  : null;
                    $custom_value1        = !empty($row[29]) ? trim($row[29])                                  : null;
                    $custom_label2        = !empty($row[30]) ? trim($row[30])                                  : null;
                    $custom_value2        = !empty($row[31]) ? trim($row[31])                                  : null;
                    $custom_label3        = !empty($row[32]) ? trim($row[32])                                  : null;
                    $custom_value3        = !empty($row[33]) ? trim($row[33])                                  : null;
                    $custom_label4        = !empty($row[34]) ? trim($row[34])                                  : null;
                    $custom_value4        = !empty($row[35]) ? trim($row[35])                                  : null;
                    $custom_label5        = !empty($row[36]) ? trim($row[36])                                  : null;
                    $custom_value5        = !empty($row[37]) ? trim($row[37])                                  : null;
                }

                // SKU uniqueness already validated above - no need for individual checks

                $category_id = $sub_category_id = $measuring_units_id = $department_id = 0;

                // **Category Check/Insert**
                if (!empty($category_name)) {
                    $this->db->where('category_name', $category_name);
                    $categoryquery = $this->db->get('product_categories');
                    if ($categoryquery->num_rows() > 0) {
                        $category_id = $categoryquery->row()->category_id;
                    } else {
                        $this->db->insert('product_categories', ['category_name' => $category_name, 'warehouse_id' => $this->session->userdata('warehouseid')]);
                        $category_id = $this->db->insert_id();
                    }
                } else {
                    $category_id = 0; // <-- Add this line
                }

                // **Subcategory Check/Insert**
                if (!empty($subcategory)) {
                    $this->db->where('sub_category_name', $subcategory);
                    $product_sub_categoriesquery = $this->db->get('product_sub_categories');
                    if ($product_sub_categoriesquery->num_rows() > 0) {
                        $sub_category_id  = $product_sub_categoriesquery->row()->sub_category_id;
                    } else {
                        $this->db->insert('product_sub_categories', ['category_id' => $category_id, 'sub_category_name' => $subcategory, 'warehouse_id' => $this->session->userdata('warehouseid')]);
                        $sub_category_id = $this->db->insert_id();
                    }
                } else {
                    $sub_category_id = 0;
                }

                // **Department Check/Insert**
                if (!empty($department)) {
                    $this->db->where('department_name', $department);
                    $departmentquery = $this->db->get('department');
                    if ($departmentquery->num_rows() > 0) {
                        $department_id  = $departmentquery->row()->department_id;
                    } else {
                        $this->db->insert('department', ['department_name' => $department]);
                        $department_id = $this->db->insert_id();
                    }
                } else {
                    $department_id = 0;
                }

                // **Measuring Units**
                if (!empty($uom)) {
                    $this->db->where('code', $uom);
                    $measuring_units = $this->db->get('measuring_units');
                    if ($measuring_units->num_rows() > 0) {
                        $measuring_units_id  = $measuring_units->row()->id;
                    } else {
                        $this->db->insert('measuring_units', ['code' => $uom]);
                        $measuring_units_id = $this->db->insert_id();
                    }
                }

                if (empty($sku_part_no)) {
                    $sku_code  = generateShortCode($description, $product_name ?? '');
                } else {
                    $sku_code  = $sku_part_no;
                }

                // Custom fields - from column 26, 27, 28, 29 & 30
                $custom_labels = [
                    $row[28] ?? '',
                    $row[30] ?? '',
                    $row[32] ?? '',
                    $row[34] ?? '',
                    $row[36] ?? '',
                ];

                $custom_values = [
                    $row[29] ?? '',
                    $row[31] ?? '',
                    $row[33] ?? '',
                    $row[35] ?? '',
                    $row[37] ?? ''
                ];

                $custom_inputs = [];
                foreach ($custom_labels as $index => $label) {
                    $value = $custom_values[$index] ?? '';
                    if (!empty($label) && !empty($value)) {
                        $custom_inputs[$label] = $value;
                    }
                }

                // Now encode into JSON
                $custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);

                $product_data = array(
                    'product_name' => $isNewProductFormat ? $product_name : $description, // Use product_name for new format
                    'project_name' =>  $project_name,
                    'warehouse_id'    => $this->session->userdata('warehouseid'),
                    'product_barcode' =>  $item_barcode,
                    'department_id' =>  $department_id,
                    'description' =>  $description,
                    'qty' =>  $qty,
                    'category_id' =>  $category_id,
                    'sub_category_id' =>  $sub_category_id,
                    'pallet' =>  $pallet,
                    'asset_location' =>  $asset_location,
                    'asset_own_by' =>  $asset_own_by,
                    'ownership_current_custodian' =>  $ownership,
                    'shipper' =>  $shipper,
                    'inbound_wh_ups_date' =>  $ups_date,
                    'inbound_trailer_trip_no' =>  $trailer_trip,
                    'trip_day' =>  $trip_day,
                    'awb_no' =>  $awb_no,
                    'product_unit' =>  $measuring_units_id,
                    'item_condition' =>  $condition,
                    'po_no' =>  $po_no,
                    'original_delivery_date' =>  $origin_delivery_date,
                    'ups_cost_estimation_sar' =>  $ups_cost,
                    'client_cost_estimation_sar' =>  $customer_cost,
                    'sku_part_number' =>  $sku_code,
                    'sqm' =>  $sqm,
                    'client_id' =>  $this->global_model->sanitizeString($this->input->post('customer_id')),
                    'created_at' => date('Y-m-d'),
                    'custom_inputs' => $custom_inputs_json,
                    'remark' => $remark,
                    'product_picture' => $isNewProductFormat ? $picture_link : $imageName
                );

                // Add new format specific fields
                if ($isNewProductFormat) {
                    $product_data['unspsc_code'] = $unspsc_code;
                    $product_data['asset_classification'] = $asset_classification;
                }

                // Insert product
                // Skip if SKU already exists in this warehouse
                if (!empty($sku_code)) {
                    $exists = $this->db
                        ->where('sku_part_number', $sku_code)
                        ->where('warehouse_id', $this->session->userdata('warehouseid'))
                        ->limit(1)
                        ->get('products')
                        ->num_rows() > 0;
                    if ($exists) {
                        continue; // skip duplicate SKU in same warehouse
                    }
                }
                $this->db->insert('products', $product_data);
                $last_product_id = $this->db->insert_id();

                // **Dimension Table**
                $dimension_data = array(
                    'product_id' => $last_product_id,
                    'length_pr'  => $length,
                    'width_pr'   => $width,
                    'height_pr'  => '0',
                    'weight_pr'  => '0',
                    'units_pr'   => '0'
                );
                $this->db->insert('dimensions', $dimension_data);

                // **Price Table**
                $price_data = array(
                    'cost' => $ups_cost,
                    'selling_price' => $customer_cost,
                    'warehouse_id' => $this->session->userdata('warehouseid'),
                    'product_id' => $last_product_id,
                );
                $this->db->insert('price', $price_data);

                if ($qty > 0) {
                    // insert inventory // add in inventory
                    $stock = array(
                        'dateinventory' => date('Y-m-d'),
                        'inn'           => $qty,
                        'product_id'    => $last_product_id,
                        'warehouse_id'  => $this->session->userdata('warehouseid'),
                        'lot'           => 'launch quantity',
                        'user_id'       => $this->session->userdata('userid')
                    );

                    $this->db->insert('inventory', $stock);
                    $inventory_id = $this->db->insert_id();
                    if ($inventory_id) {
                        // add barcodes
                        $this->product_model->addBarcodeData($last_product_id, $qty);
                    }
                }
                // ================
            }
            fclose($file);
        } else {
            return error_reporting(1);
        }

        // Upload product images
        if (!empty($_FILES['productFile']['name'][0])) {
            $imageData = [];
            foreach ($_FILES['productFile']['name'] as $key => $originalName) {
                $tmpName = $_FILES['productFile']['tmp_name'][$key];
                upload_to_gcp($tmpName, 'uploads/products/' . $originalName);

                $fileInfo = pathinfo($originalName);
                $imageData[] = [
                    'image_name'      => $fileInfo['filename'],
                    'image_extension' => $fileInfo['extension']
                ];
            }
            $this->db->insert_batch('product_images', $imageData);
        }

        $this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Products uploaded successfully!</div>');
        redirect('products');
    }


    // =======================
    public function upload_view()
    {
        $data['title'] = $this->lang->line('products');
        $data['activemenu'] = 'prod';
        $data['images'] = $this->global_model->RetreiveData('image_upload_queue', '');
        $data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
        $this->load->view('inc/header', $data);
        $this->load->view('inc/topheader', $data);
        $this->load->view('inc/sidebar');
        $this->load->view('products/upload_view');
        $this->load->view('inc/footer');
    }

    public function do_upload()
    {
        $upload_dir = FCPATH . 'uploads/image_uploads/'; // Absolute path
        $input_name = 'file';

        // Ensure the upload folder exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        if (isset($_FILES[$input_name]) && $_FILES[$input_name]['error'] === UPLOAD_ERR_OK) {

            $tmp_name = $_FILES[$input_name]['tmp_name'];
            $original_name = $_FILES[$input_name]['name'];
            $file_size = $_FILES[$input_name]['size'];
            $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            $max_size = 2 * 1024 * 1024; // 2MB

            if (!in_array($file_ext, $allowed_types)) {
                echo "Invalid file type.";
                return;
            }

            if ($file_size > $max_size) {
                echo "File is too large.";
                return;
            }

            $new_filename = uniqid() . '.' . $file_ext;
            $destination = $upload_dir . $new_filename;

            upload_to_gcp($tmp_name, $destination);

            // Optional: insert into DB queue table
            $this->db->insert('image_upload_queue', ['image' => $original_name]);

            if (move_uploaded_file($tmp_name, $destination)) {
                echo "Upload successful! File saved as: " . $new_filename;
                echo "<br><img src='" . base_url('uploads/tmp_images/' . $new_filename) . "' width='300'>";
            } else {
                echo "Failed to move uploaded file.";
            }
        } else {
            echo "No file uploaded or an error occurred.";
        }
    }

    //========= Export =========
    public function download_products_csv()
    {
        ini_set('max_execution_time', -1);
        ini_set('memory_limit', '8192M');
        $this->load->helper('download');

        $warehouse_id = $this->session->userdata('warehouseid');
        $user_id = $this->session->userdata('userid');

        $user = $this->db->select('id, user_type, warehouse_id, created_by')
            ->where('id', $user_id)
            ->get('users')
            ->row_array();

        // Build the query using raw SQL to avoid CodeIgniter query builder issues
        $select_fields = [
            'p.product_id',
            'p.warehouse_id',
            'p.client_id',
            'p.product_name',
            'p.description',
            'p.sku_part_number',
            'p.product_barcode',
            'p.sqm',
            'p.ups_cost_estimation_sar',
            'p.client_cost_estimation_sar',
            'p.product_picture',
            'p.unspsc_code',
            'p.asset_own_by',
            'p.asset_classification',
            'p.custom_inputs',
            'p.base_price',
            'p.category_id',
            'p.sub_category_id',
            'p.product_unit',
            // Names and lookups
            'pc.category_name AS category_name',
            'psc.sub_category_name AS sub_category_name',
            'uom.designation AS uom_designation',
            'u.fullName AS customer_name',
            // Length/width from both sources
            'p.length_m AS length_m_db',
            'p.width_cm AS width_cm_db',
            'd.length_pr AS length_m_dim',
            'd.width_pr AS width_m_dim'
        ];

        $sql = "SELECT " . implode(',', $select_fields) . " FROM products p";
        $sql .= " LEFT JOIN product_categories pc ON pc.category_id = p.category_id AND pc.warehouse_id = p.warehouse_id";
        $sql .= " LEFT JOIN product_sub_categories psc ON psc.sub_category_id = p.sub_category_id AND psc.warehouse_id = p.warehouse_id";
        $sql .= " LEFT JOIN measuring_units uom ON uom.id = p.product_unit";
        $sql .= " LEFT JOIN users u ON u.id = p.client_id";
        $sql .= " LEFT JOIN dimensions d ON d.product_id = p.product_id";
        $sql .= " WHERE 1=1";

        // Add filtering conditions
        if (!empty($user)) {
            $warehouseIds = array_filter(explode(',', $user['warehouse_id'] ?? ''));

            if (in_array($user['user_type'], getCustomerTypeIds())) {
                if (!empty($warehouseIds)) {
                    $warehouseIdsStr = implode(',', array_map('intval', $warehouseIds));
                    $sql .= " AND p.warehouse_id IN ($warehouseIdsStr)";
                }
                $sql .= " AND p.client_id = " . intval($user_id);
            } elseif (in_array($user['user_type'], getCustomRoleIds())) {
                if (!empty($warehouseIds)) {
                    $warehouseIdsStr = implode(',', array_map('intval', $warehouseIds));
                    $sql .= " AND p.warehouse_id IN ($warehouseIdsStr)";
                }
                $sql .= " AND p.client_id IN (" . intval($user['created_by']) . ", " . intval($user_id) . ")";
            } else {
                $sql .= " AND p.warehouse_id = " . intval($warehouse_id);
            }
        }

        $sql .= " ORDER BY p.product_id DESC";

        // Execute the raw SQL query
        $query = $this->db->query($sql);
        $products = $query->result_array();


        if (empty($products)) {
            $this->session->set_flashdata('prodnotexist', '<div class="alert alert-danger"> ' . $this->lang->line('products_not_found') . '</div>');
            redirect('products');
        }

        // --- CSV HEADER (match product bulk upload sample + Customer Name) ---
        $headers = [
            'SKU/PART NUMBER',
            'Product Name',
            'Customer Name',
            'DESCRIPTION',
            'CATEGORY',
            'SUB CATEGORY',
            'PICUTURE LINK',
            'LENGTH (M)',
            'WIDTH (M)',
            'SQM (M)',
            'COST ESTIMATION IN SAR',
            'UNSPSC CODE',
            'UOM',
            'BASE PRICE',
            'ASSET OWN BY',
            'ASSET CLASSIFICATION',
            'CUSTOM LABEL1',
            'CUSTOM VALUE1',
            'CUSTOM LABEL2',
            'CUSTOM VALUE2',
            'CUSTOM LABEL3',
            'CUSTOM VALUE3',
            'CUSTOM LABEL4',
            'CUSTOM VALUE4',
            'CUSTOM LABEL5',
            'CUSTOM VALUE5'
        ];
        // --- UTF-8 BOM for Excel ---
        $csvData = "\xEF\xBB\xBF";
        // --- Header row ---
        $csvData .= implode(',', $headers) . "\n";
        // --- Rows ---
        foreach ($products as $row) {

            // Build picture link if available
            $picture_link = '';
            if (!empty($row['product_picture'])) {
                if ($_SERVER['SERVER_NAME'] != 'localhost') {
                    $picture_link = generateSignedUrl('uploads/products/' . $row['product_picture']);
                } else {
                    $picture_link = base_url('uploads/products/' . $row['product_picture']);
                }
            }

            // Resolve length (m) and width (m) using product first, fallback to dimensions
            $length_m_val = null;
            if (isset($row['length_m_db']) && $row['length_m_db'] !== null && $row['length_m_db'] !== '' && (float)$row['length_m_db'] > 0) {
                $length_m_val = (float)$row['length_m_db'];
            } elseif (isset($row['length_m_dim']) && $row['length_m_dim'] !== null && $row['length_m_dim'] !== '' && (float)$row['length_m_dim'] > 0) {
                $length_m_val = (float)$row['length_m_dim'];
            } else {
                $length_m_val = '';
            }

            $width_m = '';
            if (isset($row['width_cm_db']) && $row['width_cm_db'] !== null && $row['width_cm_db'] !== '' && (float)$row['width_cm_db'] > 0) {
                // products.width_cm is in cm; convert to meters
                $width_m = ((float)$row['width_cm_db']) / 100.0;
            } elseif (isset($row['width_m_dim']) && $row['width_m_dim'] !== null && $row['width_m_dim'] !== '' && (float)$row['width_m_dim'] > 0) {
                // dimensions.width_pr is in meters already
                $width_m = (float)$row['width_m_dim'];
            }

            $csvRow = [
                $row['sku_part_number'] ?? '',
                ($row['product_name'] ?: $row['description'] ?: ''),
                $row['customer_name'] ?? '',
                $row['description'] ?? '',
                $row['category_name'] ?? '',
                $row['sub_category_name'] ?? '',
                $picture_link,
                $length_m_val,
                $width_m,
                $row['sqm'] ?? '',
                $row['ups_cost_estimation_sar'] ?? '',
                $row['unspsc_code'] ?? '',
                $row['uom_designation'] ?? '',
                $row['base_price'] ?? '', // Fixed: Use base_price instead of client_cost_estimation_sar
                $row['asset_own_by'] ?? '',
                $row['asset_classification'] ?? ''
            ];



            // Add up to 5 custom label/value pairs
            $labels = ['', '', '', '', ''];
            $values = ['', '', '', '', ''];
            if (!empty($row['custom_inputs'])) {
                $decoded = json_decode($row['custom_inputs'], true);
                if (is_array($decoded)) {
                    $i = 0;
                    foreach ($decoded as $label => $value) {
                        if ($i >= 5) break;
                        $labels[$i] = (string)$label;
                        $values[$i] = (string)$value;
                        $i++;
                    }
                }
            }
            for ($i = 0; $i < 5; $i++) {
                $csvRow[] = $labels[$i];
                $csvRow[] = $values[$i];
            }

            // Escape for CSV
            $escaped = array_map(function ($value) {
                $value = str_replace('"', '""', $value);
                return '"' . $value . '"';
            }, $csvRow);

            $csvData .= implode(',', $escaped) . "\n";
        }

        $filename = 'products_export_' . date('Ymd_His') . '.csv';
        force_download($filename, $csvData);
    }

    public function download_stock_csv()
    {
        ini_set('max_execution_time', -1);
        ini_set('memory_limit', '8192M');
        $this->load->helper('download');

        $warehouse_id = $this->session->userdata('warehouseid');
        $this->db->select([
            'ar.*',
            'p.sku_part_number',
            'p.client_id',
            'u.fullName AS customer_name'
        ]);
        $this->db->from('addstock_request ar');
        $this->db->join('products p', 'p.product_id = ar.product_id', 'left');
        $this->db->join('users u', 'u.id = p.client_id', 'left');
        $this->db->where('ar.warehouse_id', $warehouse_id);
        $this->db->order_by('ar.request_id', 'DESC');
        $rows = $this->db->get()->result_array();

        $headers = [
            'SKU',
            'ITEM SERIAL NO.',
            'PROJECT NAME',
            'DEPARTMENT',
            'PO NO.',
            'ORIGINAL DELIVERY DATE',
            'OWNERSHIP / CURRENT CUSTODIAN',
            'INBOUND WH UPS DATE',
            'SHIPPER',
            'PLAN CODE',
            'CONDITION',
            'ASSET BARCODE',
            'ASSET LOCATION',
            'ASSET AISLE',
            'ORIGINAL ASSET AGE',
            'VARIABLE ASSET AGE',
            'CONTAINER PART #',
            'CHECK BY',
            'REMARKS',
            'REMARKS 02',
            'TRIP NO',
            'AWB NO',
            'Pallet'
        ];

        $csvData = "\xEF\xBB\xBF";
        $csvData .= implode(',', $headers) . "\n";
        foreach ($rows as $r) {
            $csvRow = [
                $r['sku_part_number'] ?? '',
                $r['barcode'] ?? '',
                $r['project_name'] ?? '',
                $r['department'] ?? '',
                $r['reference'] ?? '',
                $r['original_delivery_date'] ?? '',
                $r['reason'] ?? '',
                $r['inbound_wh_ups_date'] ?? '',
                $r['shipper'] ?? '',
                $r['plan_code'] ?? '',
                $r['item_condition'] ?? '',
                $r['asset_barcode'] ?? '',
                $r['storage_location'] ?? '',
                $r['asset_aisle'] ?? '',
                $r['original_asset_age'] ?? '',
                $r['variable_asset_age'] ?? '',
                $r['container_part_no'] ?? '',
                $r['check_by'] ?? '',
                $r['remarks'] ?? '',
                $r['remarks_02'] ?? '',
                $r['trip_no'] ?? '',
                $r['awb_no'] ?? '',
                $r['pallet'] ?? ''
            ];
            $escaped = array_map(function ($value) {
                $value = str_replace('"', '""', (string)$value);
                return '"' . $value . '"';
            }, $csvRow);
            $csvData .= implode(',', $escaped) . "\n";
        }
        force_download('stock_export_' . date('Ymd_His') . '.csv', $csvData);
    }

    private function getHighestSerialNumber($product_id, $warehouse_id, $barcodePrefix)
    {
        // Check both barcode_manage and addstock_request tables for existing serials
        $highestSerial = 0;

        // Check barcode_manage table
        $this->db->select('barcode');
        $this->db->from('barcode_manage');
        $this->db->where('product_id', $product_id);
        $this->db->where('warehouse_id', $warehouse_id);
        $this->db->like('barcode', $barcodePrefix . '-', 'after');
        $barcodes = $this->db->get()->result();

        foreach ($barcodes as $barcode) {
            $serialPart = str_replace($barcodePrefix . '-', '', $barcode->barcode);
            if (is_numeric($serialPart)) {
                $serialNumber = (int)$serialPart;
                if ($serialNumber > $highestSerial) {
                    $highestSerial = $serialNumber;
                }
            }
        }

        // Check addstock_request table
        $this->db->select('barcode');
        $this->db->from('addstock_request');
        $this->db->where('product_id', $product_id);
        $this->db->where('warehouse_id', $warehouse_id);
        $this->db->like('barcode', $barcodePrefix . '-', 'after');
        $addstockBarcodes = $this->db->get()->result();

        foreach ($addstockBarcodes as $barcode) {
            $serialPart = str_replace($barcodePrefix . '-', '', $barcode->barcode);
            if (is_numeric($serialPart)) {
                $serialNumber = (int)$serialPart;
                if ($serialNumber > $highestSerial) {
                    $highestSerial = $serialNumber;
                }
            }
        }

        return $highestSerial;
    }

    public function uploadStockCsv()
{
    ini_set('max_execution_time', -1);
    ini_set('memory_limit', '8192M');

    $response = ['success' => false, 'message' => ''];
    $created_count = 0;
    $error_count = 0;
    $error_details = [];
    $row_logs = [];

    // Log the request for debugging
    log_message('debug', 'Bulk upload request received. POST data: ' . print_r($this->input->post(), true));
    log_message('debug', 'FILES data: ' . print_r($_FILES, true));

    // Get customer_id from POST data
    $customer_id = $this->input->post('customer_id');
    if (empty($customer_id)) {
        $response['message'] = 'Customer selection is required.';
        log_message('error', 'Bulk upload failed: No customer ID provided');
        echo json_encode($response);
        return;
    }

    try {
        if (!empty($_FILES['stock_csv_file']['tmp_name'])) {
            // Check for upload errors
            if ($_FILES['stock_csv_file']['error'] !== UPLOAD_ERR_OK) {
                $upload_errors = [
                    UPLOAD_ERR_INI_SIZE => 'File too large (server limit)',
                    UPLOAD_ERR_FORM_SIZE => 'File too large (form limit)',
                    UPLOAD_ERR_PARTIAL => 'File upload was interrupted',
                    UPLOAD_ERR_NO_FILE => 'No file uploaded',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
                    UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
                ];
                $error_msg = $upload_errors[$_FILES['stock_csv_file']['error']] ?? 'Unknown upload error';
                $response['message'] = 'File upload error: ' . $error_msg;
                log_message('error', 'Bulk upload file error: ' . $error_msg);
                echo json_encode($response);
                return;
            }

            $file = fopen($_FILES['stock_csv_file']['tmp_name'], 'r');

            if (!$file) {
                $response['message'] = 'Unable to read the uploaded file.';
                log_message('error', 'Bulk upload failed: Cannot open uploaded file');
                echo json_encode($response);
                return;
            }

            // Read headers (first row)
            $headers = fgetcsv($file);
            $norm = array_map(function ($h) {
                return strtoupper(trim($h));
            }, (array)$headers);
            // Also build a sanitized version to allow tolerant matching
            $normSan = array_map(function ($h) {
                $h = strtoupper(trim($h));
                // remove spaces, dots, slashes and underscores
                return preg_replace('/[\s\._\-\/]+/', '', $h);
            }, (array)$headers);

            $isNewStockFormat = false;
            // Accept synonyms for serial header
            $serialSynonyms = ['ITEMSERIALNO', 'SERIALNUMBER', 'SERIALNO', 'ITEMSERIAL', 'SERIAL'];
            $hasSku = isset($normSan[0]) && (strpos($normSan[0], 'SKU') === 0);
            $hasSerial = isset($normSan[1]) && in_array($normSan[1], $serialSynonyms, true);
            // Long form expected list (still accepted)
            $expectedStock = [
                'SKU',
                'ITEM SERIAL NO.',
                'QUANTITY',
                'PROJECT NAME',
                'DEPARTMENT',
                'PO NO.',
                'ORIGINAL DELIVERY DATE',
                'OWNERSHIP / CURRENT CUSTODIAN',
                'INBOUND WH UPS DATE',
                'SHIPPER',
                'PLAN CODE',
                'CONDITION',
                'ASSET BARCODE',
                'ASSET LOCATION',
                'ASSET AISLE',
                'ORIGINAL ASSET AGE',
                'VARIABLE ASSET AGE',
                'CONTAINER PART #',
                'CHECK BY',
                'REMARKS',
                'REMARKS 02',
                'TRIP NO',
                'AWB NO',
                'PALLET'
            ];
            // Accept both old expectedStock (without QUANTITY) and new; detection is tolerant
            if ((!empty($norm) && count($norm) >= count($expectedStock) && $norm[0] === 'SKU' && $norm[1] === 'ITEM SERIAL NO.' )
                || ($hasSku && $hasSerial)) {
                $isNewStockFormat = true;
            }
            if (!$isNewStockFormat) {
                if (!$headers || count($headers) < 2) {
                    $response['message'] = 'Invalid CSV format (legacy). Expect at least 2 columns: SKU, Quantity.';
                    echo json_encode($response);
                    return;
                }
            } else {
                // For new format: ensure at least SKU and SERIAL are provided
                if (!$hasSku || !$hasSerial) {
                    // Continue but warn; parser still uses new format mapping
                    $warnings[] = 'Header warning: using tolerant matching for SKU/Serial.';
                }
            }

            $warehouse_id = $this->session->userdata('warehouseid');
            $user_id = $this->session->userdata('userid');

            // Barcode/Serial validation: First pass - collect all barcodes from file
            $file_barcodes = [];
            $file_duplicates = [];
            $file_position = 0;
            $seen_barcodes = []; // Track which barcodes we've seen and their first occurrence

            // Reset file pointer to beginning
            rewind($file);
            fgetcsv($file); // Skip header row

            while (($row = fgetcsv($file)) !== FALSE) {
                $file_position++;
                $barcode = null;

                if ($isNewStockFormat) {
                    // For new format, barcode is in column 1 (ITEM SERIAL NO.)
                    $barcode = !empty($row[1]) ? trim($row[1]) : null;
                } else {
                    // For legacy format, barcode is in column 1
                    $barcode = !empty($row[1]) ? trim($row[1]) : null;
                }

                if (!empty($barcode)) {
                    if (isset($seen_barcodes[$barcode])) {
                        // This is a duplicate within the file - mark for skipping
                        $file_duplicates[] = "Row $file_position: Barcode '$barcode' (duplicate of row " . $seen_barcodes[$barcode] . ")";
                    } else {
                        // First time seeing this barcode - record it
                        $seen_barcodes[$barcode] = $file_position;
                        $file_barcodes[] = $barcode;
                    }
                }
            }

            // Check for existing barcodes in database to create a skip list
            $skip_barcodes = [];
            $db_dup_reason_map = [];
            if (!empty($file_barcodes)) {
                $this->db->select('ar.barcode, ar.warehouse_id, ar.requested_by, p.client_id');
                $this->db->from('addstock_request ar');
                $this->db->join('products p', 'p.product_id = ar.product_id', 'left');
                $this->db->where_in('ar.barcode', $file_barcodes);
                // Scope: only duplicates in current warehouse AND for this customer/user
                $this->db->where('ar.warehouse_id', $warehouse_id);
                $this->db->group_start();
                $this->db->where('p.client_id', $customer_id);
                $this->db->or_where('ar.requested_by', $user_id);
                $this->db->group_end();
                $existing_barcodes = $this->db->get()->result();
                if (!empty($existing_barcodes)) {
                    foreach ($existing_barcodes as $eb) {
                        $skip_barcodes[] = $eb->barcode;
                        // Build scoped reason
                        $reasons = [];
                        $reasons[] = 'same warehouse';
                        if ((int)$eb->requested_by === (int)$user_id || (int)($eb->client_id ?? 0) === (int)$customer_id) {
                            $reasons[] = 'same user';
                        }
                        $db_dup_reason_map[$eb->barcode] = 'duplicate in database (' . implode(', ', $reasons) . ')';
                    }
                    // Ensure unique list
                    $skip_barcodes = array_values(array_unique($skip_barcodes));
                }
            }

            // Prepare warning messages
            $warnings = [];
            if (!empty($file_duplicates)) {
                $file_duplicate_barcodes = [];
                foreach ($file_duplicates as $dup) {
                    if (preg_match("/Barcode '([^']+)'/", $dup, $matches)) {
                        $file_duplicate_barcodes[] = $matches[1];
                    }
                }
                $warnings[] = 'File duplicates (skipped): ' . implode(', ', array_unique($file_duplicate_barcodes));
            }
            if (!empty($skip_barcodes)) {
                // Summarize DB duplicates with scope where possible
                $dbDupList = [];
                foreach ($skip_barcodes as $bc) {
                    $dbDupList[] = isset($db_dup_reason_map[$bc]) ? ($bc . ' [' . $db_dup_reason_map[$bc] . ']') : $bc;
                }
                $warnings[] = 'Database duplicates (skipped): ' . implode(', ', $dbDupList);
            }

            // Reset file pointer to beginning for processing
            rewind($file);
            fgetcsv($file); // Skip header row again

            $processed_count = 0;
            $skipped_count = 0;
            $processed_barcodes = [];

            // Check if user is admin (user_type = 1) for auto-approval - done once outside loop
            $user_data = $this->global_model->getSingleRow('users', ['id' => $user_id], 'user_type');
            $is_admin = ($user_data && $user_data->user_type == 1);

            // Process each row
            while (($row = fgetcsv($file)) !== FALSE) {
                $processed_count++;
                $row_idx = $processed_count + 1;
                $sku_or_barcode = '';
                $serial_no = '';
                $reason = '';

                if ($isNewStockFormat) {
                    // Now expecting 24 columns (indexes 0..23) because of added QUANTITY
                    if (count($row) < 24) {
                        $error_count++;
                        $skipped_count++;
                        $reason = 'insufficient columns';
                        $row_logs[] = ['row' => $row_idx, 'sku' => '', 'serial' => '', 'status' => 'error', 'reason' => $reason];
                        continue;
                    }

                    $sku_or_barcode = trim($row[0]);
                    $serial_no      = trim($row[1]);
                    // New: parse QUANTITY from column index 2
                    $quantity = 1;
                    if (isset($row[2]) && $row[2] !== '') {
                        $qStr = trim($row[2]);
                        if (preg_match('/^\d+$/', $qStr)) {
                            $quantity = max(1, (int)$qStr);
                        } else {
                            // invalid quantity -> treat as 1 but log a warning for this row
                            $quantity = 1;
                            $warnings[] = "Row $row_idx: non-numeric quantity '{$row[2]}' treated as 1.";
                        }
                    }

                    // If serial missing, create a base serial that we can append suffixes to if quantity > 1
                    if (empty($serial_no)) {
                        $prefix = ($sku_or_barcode !== '') ? preg_replace('/\s+/', '', strtoupper($sku_or_barcode)) : 'GEN';
                        $serial_no = $prefix . '-' . substr(md5(uniqid('', true)), 0, 8);
                    }

                    // we will create $quantity individual entries (each quantity=1) to match your requirement
                    $project_name   = isset($row[3]) ? trim($row[3]) : '';
                    $department     = isset($row[4]) ? trim($row[4]) : '';
                    $po_no          = isset($row[5]) ? trim($row[5]) : '';
                    $orig_date      = !empty($row[6]) ? date('Y-m-d', strtotime(trim($row[6]))) : null;
                    $ownership      = isset($row[7]) ? trim($row[7]) : '';
                    $inbound_date = (!empty(trim($row[8])) && strtotime($row[8]) !== false)
                        ? date('Y-m-d', strtotime($row[8]))
                        : date('Y-m-d');
                    $shipper        = isset($row[9]) ? trim($row[9]) : '';
                    $plan_code      = isset($row[10]) ? trim($row[10]) : '';
                    $condition      = isset($row[11]) ? trim($row[11]) : '';
                    $asset_barcode  = isset($row[12]) ? trim($row[12]) : '';
                    $asset_location = isset($row[13]) ? trim($row[13]) : '';
                    $asset_aisle    = isset($row[14]) ? trim($row[14]) : '';
                    $orig_asset_age = isset($row[15]) ? trim($row[15]) : '';
                    $var_asset_age  = isset($row[16]) ? trim($row[16]) : '';
                    $container_part = isset($row[17]) ? trim($row[17]) : '';
                    $check_by       = isset($row[18]) ? trim($row[18]) : '';
                    $remarks_1      = isset($row[19]) ? trim($row[19]) : '';
                    $remarks_2      = isset($row[20]) ? trim($row[20]) : '';
                    $trip_no        = isset($row[21]) ? trim($row[21]) : '';
                    $awb_no         = isset($row[22]) ? trim($row[22]) : '';
                    $pallet         = isset($row[23]) ? trim($row[23]) : '';

                    // For each item (quantity times) create a separate addstock_request (quantity=1 each)
                    $baseSerial = $serial_no;
                    for ($qIter = 1; $qIter <= $quantity; $qIter++) {
                        // Build a per-item serial to ensure uniqueness
                        $currSerial = $baseSerial;
                        if ($quantity > 1) {
                            // append numeric suffix
                            $currSerial = $baseSerial . '-' . $qIter;
                        }

                        // skip if this serial already exists in DB-level duplicates or earlier processed in file
                        if (in_array($currSerial, $skip_barcodes)) {
                            $skipped_count++;
                            $reason = isset($db_dup_reason_map[$currSerial]) ? $db_dup_reason_map[$currSerial] : ("duplicate in database for '" . $currSerial . "'");
                            $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $currSerial, 'status' => 'skipped', 'reason' => $reason];
                            continue;
                        }
                        if (in_array($currSerial, $processed_barcodes)) {
                            $skipped_count++;
                            $reason = "barcode '$currSerial' duplicate in file";
                            $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $currSerial, 'status' => 'skipped', 'reason' => $reason];
                            continue;
                        }

                        // Mark processed
                        $processed_barcodes[] = $currSerial;

                        // Find product by SKU or barcode and validate customer ownership
                        $this->db->where('warehouse_id', $warehouse_id);
                        $this->db->where('client_id', $customer_id);
                        $this->db->group_start();
                        $this->db->where('sku_part_number', $sku_or_barcode);
                        $this->db->or_where('product_barcode', $sku_or_barcode);
                        $this->db->group_end();
                        $product = $this->db->get('products')->row();

                        if (!$product) {
                            $error_count++;
                            $skipped_count++;
                            $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $currSerial, 'status' => 'error', 'reason' => "SKU '$sku_or_barcode' not found for selected customer/warehouse"];
                            continue;
                        }

                        // Get current stock for reference (same as original)
                        $current_stock_query = "
                            SELECT
                                IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0) - (
                                    SELECT IFNULL(SUM(it.out_inv), 0) - IFNULL(SUM(it.inn), 0)
                                    FROM inventory_tmp it
                                    WHERE it.product_id = ?
                                    AND it.warehouse_id = ?
                                ) AS current_qty
                            FROM inventory i
                            WHERE i.product_id = ?
                            AND i.warehouse_id = ?
                        ";

                        $current_stock_result = $this->db->query($current_stock_query, [
                            $product->product_id,
                            $warehouse_id,
                            $product->product_id,
                            $warehouse_id
                        ]);

                        $current_qty = $current_stock_result->row()->current_qty ?? 0;

                        // Set status: admin gets 'stocked' (directly available), others get 'requested'
                        $status = $is_admin ? 'stocked' : 'requested';

                        $addstock_data = [
                            'barcode' => $currSerial,
                            'product_id' => $product->product_id,
                            'date' => date('Y-m-d'),
                            'warehouse_id' => $warehouse_id,
                            'current_stock' => $current_qty,
                            'reference' => !empty($po_no) ? $po_no : 'Bulk stock upload',
                            'quantity' => 1, // each insert is single item
                            'status' => $status,
                            'created_datetime' => date('Y-m-d H:i:s'),
                            'requested_by' => $user_id
                        ];

                        // Merge new-format extra fields
                        $addstock_data = array_merge($addstock_data, [
                            'storage_location' => $asset_location,
                            'project_name' => $project_name,
                            'department' => $department,
                            'shipper' => $shipper,
                            'inbound_wh_ups_date' => $inbound_date,
                            'asset_barcode' => $asset_barcode,
                            'asset_aisle' => $asset_aisle,
                            'original_asset_age' => $orig_asset_age,
                            'variable_asset_age' => $var_asset_age,
                            'container_part_no' => $container_part,
                            'check_by' => $check_by,
                            'remarks' => $remarks_1,
                            'remarks_02' => $remarks_2,
                            'trip_no' => $trip_no,
                            'plan_code' => $plan_code,
                            'original_delivery_date' => $orig_date,
                            'awb_no' => $awb_no,
                            'pallet' => $pallet,
                            'item_condition' => $condition,
                            'reason' => $ownership
                        ]);

                        if ($this->db->insert('addstock_request', $addstock_data)) {
                            $request_id = $this->db->insert_id();
                            $created_count++;
                            $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $currSerial, 'status' => $status, 'reason' => ''];

                            if ($is_admin) {
                                // Insert inventory (since admin auto-approves). quantity = 1 for each inserted item
                                $inventory_data = [
                                    'dateinventory' => date('Y-m-d'),
                                    'inn' => 1,
                                    'out_inv' => 0,
                                    'product_id' => $product->product_id,
                                    'warehouse_id' => $warehouse_id,
                                    'transfer_id' => 0,
                                    'delivery_id' => 0,
                                    'order_id' => 0,
                                    'stock_id' => $request_id,
                                    'lot' => !empty($po_no) ? $po_no : 'Bulk stock upload',
                                    'return_id' => 0,
                                    'user_id' => $user_id
                                ];
                                $this->db->insert('inventory', $inventory_data);

                                // Barcode management: produce at least one barcode record per inserted item
                                $barcodePrefix = '';
                                if (!empty($product->product_barcode)) {
                                    $barcodePrefix = $product->product_barcode;
                                } else if (!empty($product->sku_part_number)) {
                                    $barcodePrefix = $product->sku_part_number;
                                }

                                // get highest serial to keep prefix-based increments (if needed)
                                $highestSerial = $this->getHighestSerialNumber($product->product_id, $warehouse_id, $barcodePrefix);

                                try {
                                    // create 1 barcode (since each item is single)
                                    $serialNumber = $highestSerial + 1;
                                    $generatedBarcode = $barcodePrefix . '-' . $serialNumber;

                                    $barcodeData = [
                                        'stock_id' => $request_id,
                                        'product_id' => $product->product_id,
                                        'barcode' => $generatedBarcode,
                                        'warehouse_id' => $warehouse_id,
                                        'created_datetime' => date('Y-m-d H:i:s'),
                                    ];
                                    $this->db->insert('barcode_manage', $barcodeData);
                                } catch (Exception $e) {
                                    // Continue if barcode generation fails
                                }
                            }

                            // Update product meta (department, PO, etc.) if provided
                            $update = [];
                            if (!empty($department)) {
                                $this->db->where('department_name', $department);
                                $dep = $this->db->get('department')->row();
                                if ($dep) {
                                    $update['department_id'] = $dep->department_id;
                                }
                            }
                            if (!empty($po_no))          $update['po_no'] = $po_no;
                            if (!empty($orig_date))      $update['original_delivery_date'] = $orig_date;
                            if (!empty($ownership))      $update['ownership_current_custodian'] = $ownership;
                            if (!empty($inbound_date))   $update['inbound_wh_ups_date'] = $inbound_date;
                            if (!empty($shipper))        $update['shipper'] = $shipper;
                            if (!empty($condition))      $update['item_condition'] = $condition;
                            if (!empty($asset_location)) $update['asset_location'] = $asset_location;
                            if (!empty($pallet))         $update['pallet'] = $pallet;
                            if (!empty($awb_no))         $update['awb_no'] = $awb_no;
                            if (!empty($update)) {
                                $this->db->where('product_id', $product->product_id)->update('products', $update);
                            }
                        } else {
                            $error_count++;
                            $reason = 'Failed to create stock request (DB error)';
                            $error_details[] = $reason . ": $sku_or_barcode / $currSerial";
                            $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $currSerial, 'status' => 'error', 'reason' => $reason];
                        }
                    } // end per-quantity loop

                } else {
                    // Legacy format handling (unchanged): SKU in [0], quantity in [1]
                    if (count($row) < 2) {
                        $error_count++;
                        $skipped_count++;
                        $row_logs[] = ['row' => $row_idx, 'sku' => '', 'serial' => '', 'status' => 'error', 'reason' => 'insufficient columns (legacy)'];
                        continue;
                    }
                    $sku_or_barcode = trim($row[0]);
                    $qtyStr = trim($row[1]);
                    // Hard validate numeric quantity to avoid counting serials as qty
                    if ($qtyStr === '' || !preg_match('/^\d+$/', $qtyStr)) {
                        $error_count++;
                        $skipped_count++;
                        $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => '', 'status' => 'error', 'reason' => 'non-numeric quantity in column 2'];
                        continue;
                    }
                    $quantity = (int)$qtyStr;
                    $serial_no = $sku_or_barcode; // for logging
                    if (empty($sku_or_barcode)) {
                        // Auto-generate SKU when blank in legacy format using product description if available
                        $generated_sku = generateShortCode('');
                        $sku_or_barcode = $generated_sku;
                        $serial_no = $generated_sku;
                    }
                    if ($quantity < 0) {
                        $error_count++;
                        $skipped_count++;
                        $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => '', 'status' => 'error', 'reason' => 'negative quantity'];
                        continue;
                    }
                    $barcode = $sku_or_barcode;
                    if (in_array($barcode, $skip_barcodes)) {
                        $skipped_count++;
                        $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $barcode, 'status' => 'skipped', 'reason' => ($db_dup_reason_map[$barcode] ?? 'duplicate in database')];
                        continue;
                    }
                    if (in_array($barcode, $processed_barcodes)) {
                        $skipped_count++;
                        $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $barcode, 'status' => 'skipped', 'reason' => 'duplicate in file'];
                        continue;
                    }
                    $processed_barcodes[] = $barcode;

                    // Legacy insert keeps your original behavior: one addstock_request with 'quantity' => $quantity
                    $this->db->where('warehouse_id', $warehouse_id);
                    $this->db->where('client_id', $customer_id);
                    $this->db->group_start();
                    $this->db->where('sku_part_number', $sku_or_barcode);
                    $this->db->or_where('product_barcode', $sku_or_barcode);
                    $this->db->group_end();
                    $product = $this->db->get('products')->row();

                    if (!$product) {
                        $error_count++;
                        $skipped_count++;
                        $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $serial_no, 'status' => 'error', 'reason' => "SKU '$sku_or_barcode' not found for selected customer/warehouse"];
                        continue;
                    }

                    // Get current stock for reference
                    $current_stock_query = "
                        SELECT
                            IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0) - (
                                SELECT IFNULL(SUM(it.out_inv), 0) - IFNULL(SUM(it.inn), 0)
                                FROM inventory_tmp it
                                WHERE it.product_id = ?
                                AND it.warehouse_id = ?
                            ) AS current_qty
                        FROM inventory i
                        WHERE i.product_id = ?
                        AND i.warehouse_id = ?
                    ";

                    $current_stock_result = $this->db->query($current_stock_query, [
                        $product->product_id,
                        $warehouse_id,
                        $product->product_id,
                        $warehouse_id
                    ]);

                    $current_qty = $current_stock_result->row()->current_qty ?? 0;

                    $status = $is_admin ? 'stocked' : 'requested';

                    $addstock_data = [
                        'barcode' => $sku_or_barcode,
                        'product_id' => $product->product_id,
                        'date' => date('Y-m-d'),
                        'warehouse_id' => $warehouse_id,
                        'current_stock' => $current_qty,
                        'reference' => 'Bulk stock upload',
                        'quantity' => $quantity,
                        'status' => $status,
                        'created_datetime' => date('Y-m-d H:i:s'),
                        'requested_by' => $user_id
                    ];

                    if ($this->db->insert('addstock_request', $addstock_data)) {
                        $request_id = $this->db->insert_id();
                        $created_count++;
                        $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $sku_or_barcode, 'status' => $is_admin ? 'stocked' : 'requested', 'reason' => ''];

                        if ($is_admin) {
                            $inventory_data = [
                                'dateinventory' => date('Y-m-d'),
                                'inn' => $quantity,
                                'out_inv' => 0,
                                'product_id' => $product->product_id,
                                'warehouse_id' => $warehouse_id,
                                'transfer_id' => 0,
                                'delivery_id' => 0,
                                'order_id' => 0,
                                'stock_id' => $request_id,
                                'lot' => 'Bulk stock upload',
                                'return_id' => 0,
                                'user_id' => $user_id
                            ];
                            $this->db->insert('inventory', $inventory_data);

                            $barcodePrefix = '';
                            if (!empty($product->product_barcode)) {
                                $barcodePrefix = $product->product_barcode;
                            } else if (!empty($product->sku_part_number)) {
                                $barcodePrefix = $product->sku_part_number;
                            }

                            $highestSerial = $this->getHighestSerialNumber($product->product_id, $warehouse_id, $barcodePrefix);

                            try {
                                for ($i = 1; $i <= $quantity; $i++) {
                                    $serialNumber = $highestSerial + $i;
                                    $barcode = $barcodePrefix . '-' . $serialNumber;

                                    $barcodeData = [
                                        'stock_id' => $request_id,
                                        'product_id' => $product->product_id,
                                        'barcode' => $barcode,
                                        'warehouse_id' => $warehouse_id,
                                        'created_datetime' => date('Y-m-d H:i:s'),
                                    ];
                                    $this->db->insert('barcode_manage', $barcodeData);
                                }
                            } catch (Exception $e) {
                                // Continue if barcode generation fails
                            }
                        }
                    } else {
                        $error_count++;
                        $reason = 'Failed to create stock request (DB error)';
                        $error_details[] = $reason . ": $sku_or_barcode";
                        $row_logs[] = ['row' => $row_idx, 'sku' => $sku_or_barcode, 'serial' => $sku_or_barcode, 'status' => 'error', 'reason' => $reason];
                    }
                } // end else/if isNewStockFormat
            } // end while rows

            fclose($file);

            if ($created_count > 0) {
                $response['success'] = true;

                if ($is_admin) {
                    $response['message'] = "Successfully stocked $created_count items in inventory (admin auto-approval).";
                } else {
                    $response['message'] = "Successfully created $created_count stock requests. These will need to be approved before being added to inventory.";
                }

                if ($skipped_count > 0) {
                    $response['message'] .= " Skipped: $skipped_count duplicates (kept first occurrence).";
                }
                if ($error_count > 0) {
                    $response['message'] .= " $error_count errors occurred.";
                }
            } else {
                $response['message'] = "No stock requests were created. ";
                if ($skipped_count > 0) {
                    $response['message'] .= "Skipped: $skipped_count duplicates. ";
                }
                if ($error_count > 0) {
                    $response['message'] .= "$error_count errors occurred: " . implode(', ', array_slice($error_details, 0, 3));
                    if (count($error_details) > 3) {
                        $response['message'] .= "...";
                    }
                }
            }

            // Add warnings if any
            if (!empty($warnings)) {
                $response['warnings'] = implode("; ", $warnings);
            }
            // Attach detailed row logs
            $response['rows'] = $row_logs;

            // Build concise breakdown for message
            $skipped_reasons = [];
            $error_reasons = [];
            foreach ($row_logs as $rl) {
                if (($rl['status'] ?? '') === 'skipped') {
                    $key = $rl['reason'] ?: 'skipped';
                    $skipped_reasons[$key] = ($skipped_reasons[$key] ?? 0) + 1;
                } elseif (($rl['status'] ?? '') === 'error') {
                    $key = $rl['reason'] ?: 'error';
                    $error_reasons[$key] = ($error_reasons[$key] ?? 0) + 1;
                }
            }
            if (!empty($skipped_reasons)) {
                arsort($skipped_reasons);
                $top = array_slice($skipped_reasons, 0, 5, true);
                $parts = [];
                foreach ($top as $k => $v) {
                    $parts[] = "$v x $k";
                }
                $response['message'] .= ' Skipped breakdown: ' . implode('; ', $parts) . '.';
            }
            if (!empty($error_reasons)) {
                arsort($error_reasons);
                $topE = array_slice($error_reasons, 0, 5, true);
                $partsE = [];
                foreach ($topE as $k => $v) {
                    $partsE[] = "$v x $k";
                }
                $response['message'] .= ' Error breakdown: ' . implode('; ', $partsE) . '.';
            }
        } else {
            $response['message'] = 'No file uploaded.';
            log_message('error', 'Bulk upload failed: No file uploaded');
        }
    } catch (Exception $e) {
        $response['message'] = 'Error processing file: ' . $e->getMessage();
        log_message('error', 'Bulk upload exception: ' . $e->getMessage());
        log_message('error', 'Bulk upload stack trace: ' . $e->getTraceAsString());
    }

    // Ensure we always return valid JSON
    header('Content-Type: application/json');
    $json_response = json_encode($response);
    echo $json_response;
    log_message('debug', 'Bulk upload response: ' . $json_response);
}

}
