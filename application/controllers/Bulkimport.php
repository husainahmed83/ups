<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Illuminate\Support\Collection;
use Google\Cloud\Storage\StorageClient;

#[AllowDynamicProperties]
class BulkImport extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(['form', 'url']);
        $this->load->database();
        $this->load->library(['form_validation', 'session', 'upload']);
        $this->load->model(['users_model', 'global_model']);
        $this->lang->load('info', 'english');

        date_default_timezone_set('Asia/Kolkata');
    }

    // Normalize decimal inputs from CSV (handles commas, spaces, non-numeric chars)
    private function parseDecimal($value)
    {
        if ($value === null) {
            return 0;
        }
        $str = trim((string)$value);
        if ($str === '') {
            return 0;
        }
        // Replace comma decimal with dot, remove thousand separators and any stray chars
        $str = str_replace(['\u00A0', ' '], '', $str); // non-breaking/space
        // If value uses comma as decimal and dot as thousand, convert
        if (preg_match('/^\d{1,3}(?:\.\d{3})*,\d+$/', $str)) {
            $str = str_replace('.', '', $str);
            $str = str_replace(',', '.', $str);
        } else {
            // Otherwise just swap comma to dot for simple decimals like 12,5
            if (strpos($str, ',') !== false && strpos($str, '.') === false) {
                $str = str_replace(',', '.', $str);
            }
        }
        // Keep only digits, one dot and optional leading minus
        if (!preg_match('/^-?\d*(?:\.\d+)?$/', $str)) {
            $str = preg_replace('/[^0-9\.\-]/', '', $str);
        }
        if ($str === '' || $str === '-' || $str === '.') {
            return 0;
        }
        return (float)$str;
    }

    // load view
    public function bulk_upload()
    {
        $data['customers'] = $this->users_model->get_customers_of_warehouse();
        $this->load->view('products/bulkUpload', $data);
    }

    // STEP 1: Upload CSV and trigger background import
    public function upload_csv()
    {
        if (empty($_FILES['uploadcsvpro']['name'])) {
            echo "No file selected.";
            return;
        }

        // Create upload directory if it doesn't exist
        $uploadDir = FCPATH . 'uploads/imports/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
            echo "Failed to create upload directory.";
            return;
        }

        $this->db->where('is_moved', 1)->delete('products_csv');
        $deleted = $this->db->affected_rows();

        log_message('info', "Deleted $deleted rows from products_csv where is_moved = 1");

        // Sanitize filename and define full path
        $originalName = basename($_FILES['uploadcsvpro']['name']);
        $timestampedName = time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $originalName);
        $targetFile = $uploadDir . $timestampedName;

        if (!move_uploaded_file($_FILES['uploadcsvpro']['tmp_name'], $targetFile)) {
            echo "Failed to upload file.";
            return;
        }

        // Normalize and escape path
        $filePath = str_replace("\\", "/", $targetFile);
        $filePath = addslashes($filePath); // escape single quotes etc.

        // Clean en-dash/em-dash characters from file (optional but useful)
        file_put_contents($filePath, str_replace(['–', '—', ' – ', ' — '], '-', file_get_contents($filePath)));
        file_put_contents($filePath, mb_convert_encoding(file_get_contents($filePath), 'UTF-8', 'auto'));

        // Prefer streaming path unless explicitly enabled
        $useFastPath = ($this->config->item('bulk_fast_path_enabled') === true);
        if (!$useFastPath) {
            // Directly stream-import into final tables
            $result = $this->stream_import_products($targetFile, (int)$this->global_model->sanitizeString($this->input->post('customer_id')));
            if (file_exists($targetFile)) {
                unlink($targetFile);
            }
            // Return JSON response instead of redirect
            header('Content-Type: application/json');
            echo json_encode($result);
            return;
        }

        // Set SQL mode off to avoid strict issues
        $this->db->query("SET SESSION sql_mode=''");

        // Load CSV into products_csv table (fast path only when explicitly enabled)
        $sql = "
        LOAD DATA LOCAL INFILE '{$filePath}'
        INTO TABLE products_csv
        CHARACTER SET utf8mb4
        FIELDS TERMINATED BY ',' 
        ENCLOSED BY '\"'
        LINES TERMINATED BY '\\n'
        IGNORE 1 LINES
        (
            sku_part_number,
            product_barcode,
            department,
            description,
            qty,
            category,
            sub_category,
            project_name,
            pallet,
            asset_location,
            asset_own_by,
            ownership,
            shipper,
            inbound_wh_ups_date,
            inbound_trailer_trip_no,
            trip_day,
            awb_no,
            uom,
            item_condition,
            length_m,
            width_cm,
            sqm_m,
            po_no,
            original_delivery_date,
            ups_cost_estimation_sar,
            customer_cost_estimation_sar,
            remark,
            product_picture,
            custom_label1,
            custom_value1,
            custom_label2,
            custom_value2,
            custom_label3,
            custom_value3,
            custom_label4,
            custom_value4,
            custom_label5,
            custom_value5
        )";

        $prevDebug = $this->db->db_debug;
        $this->db->db_debug = FALSE; // prevent CI from halting on DB error
        $this->db->query($sql);
        $this->db->db_debug = $prevDebug; // restore

        // Assign warehouse/client IDs
        $warehouse_id = (int) $this->session->userdata('warehouseid');
        $client_id = (int) $this->global_model->sanitizeString($this->input->post('customer_id'));

        $this->db->query("UPDATE products_csv SET warehouse_id = {$warehouse_id}, client_id = {$client_id}");

        if (file_exists($targetFile)) {
            unlink($targetFile);
        }

        // delete duplicate data before upload
        // $this->deleteDuplicateCsvProducts();

        $this->move_data_to_products_table($client_id);
    }

    // Fallback: parse CSV with fgetcsv and insert into domain tables directly (supports new and legacy headers)
    private function stream_import_products($filePath, $client_id)
    {
        $warehouse_id = (int) $this->session->userdata('warehouseid');
        if (!is_readable($filePath)) {
            return;
        }

        if (($fh = fopen($filePath, 'r')) === false) {
            return;
        }

        $headers = fgetcsv($fh);
        $norm = array_map(function($h){ return strtoupper(trim($h)); }, (array)$headers);
        $isNewProductFormat = false;
        $expected = [
            'SKU/PART NUMBER','PRODUCT NAME','DESCRIPTION','CATEGORY','SUB CATEGORY','PICUTURE LINK','LENGTH (M)','WIDTH (M)','SQM (M)','COST ESTIMATION IN SAR','UNSPSC CODE','UOM','BASE PRICE','ASSET OWN BY','ASSET CLASSIFICATION',
            'CUSTOM LABEL1','CUSTOM VALUE1','CUSTOM LABEL2','CUSTOM VALUE2','CUSTOM LABEL3','CUSTOM VALUE3','CUSTOM LABEL4','CUSTOM VALUE4','CUSTOM LABEL5','CUSTOM VALUE5'
        ];
        if (!empty($norm) && count($norm) >= count($expected) && $norm[0] === $expected[0] && $norm[1] === $expected[1]) {
            $isNewProductFormat = true;
        }

        // SKU validation: First pass - collect all SKUs from file and identify duplicates
        $file_skus = [];
        $file_duplicates = [];
        $file_position = 0;
        $seen_skus = []; // Track which SKUs we've seen and their first occurrence
        
        // Reset file pointer to beginning
        rewind($fh);
        fgetcsv($fh); // Skip header row
        
        while (($row = fgetcsv($fh)) !== false) {
            $file_position++;
            // SKU is always in column 0 for both new and legacy formats
            $sku_part_no = !empty($row[0]) ? trim($row[0]) : null;
            
            if (!empty($sku_part_no)) {
                if (in_array($sku_part_no, $seen_skus)) {
                    // This is a duplicate within the file - mark for skipping
                    $file_duplicates[] = "Row $file_position: SKU '$sku_part_no' (duplicate of row " . $seen_skus[$sku_part_no] . ")";
                } else {
                    // First time seeing this SKU - record it
                    $seen_skus[$sku_part_no] = $file_position;
                    $file_skus[] = $sku_part_no;
                }
            }
        }
        
        // Check for existing SKUs in database (scoped to current warehouse) to create a skip list
        $skip_skus = [];
        if (!empty($file_skus)) {
            $this->db->select('sku_part_number');
            $this->db->from('products');
            $this->db->where('warehouse_id', $warehouse_id);
            $this->db->where('client_id', $client_id);
            $this->db->where_in('sku_part_number', $file_skus);
            $existing_skus = $this->db->get()->result();
            
            if (!empty($existing_skus)) {
                $existing_sku_list = array_column($existing_skus, 'sku_part_number');
                $skip_skus = array_intersect($file_skus, $existing_sku_list);
            }
        }
        
        // Prepare warning messages
        $warnings = [];
        if (!empty($file_duplicates)) {
            $file_duplicate_skus = [];
            foreach ($file_duplicates as $dup) {
                if (preg_match("/SKU '([^']+)'/", $dup, $matches)) {
                    $file_duplicate_skus[] = $matches[1];
                }
            }
            $warnings[] = "File duplicates (skipped): " . implode(', ', array_unique($file_duplicate_skus));
        }
        if (!empty($skip_skus)) {
            $warnings[] = "Database duplicates (skipped): " . implode(', ', $skip_skus);
        }
        
        // Reset file pointer to beginning for processing
        rewind($fh);
        fgetcsv($fh); // Skip header row again

        $processed_count = 0;
        $skipped_count = 0;
        $processed_skus = []; // Track SKUs we've already processed in this upload

        // Build quick lookup for existing SKUs in DB
        $existing_sku_list = isset($existing_sku_list) ? $existing_sku_list : [];

        while (($row = fgetcsv($fh)) !== false) {
            $current_sku = !empty($row[0]) ? trim($row[0]) : '';
            // If SKU is empty, generate from description depending on header format
            if ($current_sku === '') {
                $descIdx = $isNewProductFormat ? 2 : 3; // description column per format
                $nameIdx = $isNewProductFormat ? 1 : 3; // best-effort name (new format has name at 1)
                $fallbackDescription = isset($row[$descIdx]) ? trim((string)$row[$descIdx]) : '';
                $fallbackName = isset($row[$nameIdx]) ? trim((string)$row[$nameIdx]) : '';
                $current_sku = generateShortCode($fallbackDescription, $fallbackName);
            }
            // Ensure uniqueness against DB, skip list, and already processed in this file
            $baseSku = $current_sku;
            $attempt = 0;
            while (in_array($current_sku, $skip_skus) || in_array($current_sku, $processed_skus) || in_array($current_sku, $existing_sku_list)) {
                $attempt++;
                $current_sku = $baseSku . '-' . str_pad((string)$attempt, 2, '0', STR_PAD_LEFT);
            }
            
            // Skip if this SKU already exists in database
            if (in_array($current_sku, $skip_skus)) {
                $skipped_count++;
                continue;
            }
            
            // Skip if we've already processed this SKU in this upload (file duplicate)
            if (in_array($current_sku, $processed_skus)) {
                $skipped_count++;
                continue;
            }
            
            // Mark this SKU as processed
            $processed_skus[] = $current_sku;
            if ($isNewProductFormat) {
                $sku_part_no          = $row[0] ?? null;
                $product_name         = $row[1] ?? null;
                $description          = $row[2] ?? null;
                $category_name        = $row[3] ?? null;
                $subcategory          = $row[4] ?? null;
                $imageName            = $row[5] ?? null;
                $length               = $this->parseDecimal($row[6] ?? 0); // meters
                $width                = $this->parseDecimal($row[7] ?? 0); // meters
                $sqm                  = $this->parseDecimal($row[8] ?? 0);
                $ups_cost             = $row[9] ?? 0;
                $unspsc_code          = $row[10] ?? '';
                $uom                  = $row[11] ?? '';
                $base_price           = $row[12] ?? 0;
                $asset_own_by         = $row[13] ?? '';
                $asset_classification = $row[14] ?? '';

                // Custom label/value pairs (optional columns)
                $cLabel1 = $row[15] ?? '';
                $cValue1 = $row[16] ?? '';
                $cLabel2 = $row[17] ?? '';
                $cValue2 = $row[18] ?? '';
                $cLabel3 = $row[19] ?? '';
                $cValue3 = $row[20] ?? '';
                $cLabel4 = $row[21] ?? '';
                $cValue4 = $row[22] ?? '';
                $cLabel5 = $row[23] ?? '';
                $cValue5 = $row[24] ?? '';

                // Resolve or create category
                $category_id = 0; $sub_category_id = 0; $measuring_units_id = 0;
                if (!empty($category_name)) {
                    $cat = $this->db->where('category_name', trim($category_name))->get('product_categories')->row();
                    if ($cat) { $category_id = (int)$cat->category_id; }
                    else {
                        $this->db->insert('product_categories', ['category_name' => trim($category_name), 'warehouse_id' => $warehouse_id]);
                        $category_id = (int)$this->db->insert_id();
                    }
                }
                if (!empty($subcategory)) {
                    $sub = $this->db->where('sub_category_name', trim($subcategory))->get('product_sub_categories')->row();
                    if ($sub) { $sub_category_id = (int)$sub->sub_category_id; }
                    else {
                        $this->db->insert('product_sub_categories', ['category_id' => $category_id, 'sub_category_name' => trim($subcategory), 'warehouse_id' => $warehouse_id]);
                        $sub_category_id = (int)$this->db->insert_id();
                    }
                }
                
                // Handle UOM: Store as text directly, but still try to link to measuring_units for consistency
                $uom_text = trim($uom);
                if (!empty($uom)) {
                    $mu = $this->db->where('code', trim($uom))->get('measuring_units')->row();
                    if ($mu) { 
                        $measuring_units_id = (int)$mu->id; 
                        // Use the standard designation from measuring_units if found
                        $uom_text = $mu->code;
                    } else {
                        // If UOM doesn't exist in measuring_units, create it for future reference
                        $this->db->insert('measuring_units', ['code' => trim($uom), 'designation' => trim($uom)]);
                        $measuring_units_id = (int)$this->db->insert_id();
                        $uom_text = trim($uom);
                    }
                }

                // Use the resolved, unique current_sku
                $sku_code = $current_sku;

                $custom_inputs = [];

                // Merge dynamic custom fields if provided
                $labels  = [trim((string)$cLabel1), trim((string)$cLabel2), trim((string)$cLabel3), trim((string)$cLabel4), trim((string)$cLabel5)];
                $values  = [trim((string)$cValue1), trim((string)$cValue2), trim((string)$cValue3), trim((string)$cValue4), trim((string)$cValue5)];
                foreach ($labels as $idx => $label) {
                    if ($label !== '' && ($values[$idx] ?? '') !== '') {
                        $custom_inputs[$label] = $values[$idx];
                    }
                }
                $custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);

                $product_data = [
                    'warehouse_id' => $warehouse_id,
                    'product_name' => $product_name,
                    'description' => $description,
                    'category_id' => $category_id,
                    'sub_category_id' => $sub_category_id,
                    'asset_own_by' => $asset_own_by,
                    'product_unit' => $measuring_units_id,
                    'product_unit_text' => $uom_text,
                    'ups_cost_estimation_sar' => $ups_cost,
                    'client_cost_estimation_sar' => $this->parseDecimal($base_price),
                    'base_price' => $this->parseDecimal($base_price),
                    'sku_part_number' => $sku_code,
                    'unspsc_code' => $unspsc_code,
                    'asset_classification' => $asset_classification,
                    'sqm' => $this->parseDecimal($sqm),
                    'client_id' => $client_id,
                    'created_at' => date('Y-m-d'),
                    'custom_inputs' => $custom_inputs_json,
                    'product_picture' => $imageName,
                    // Persist UI length/width in meters; width field name retained for compatibility
                    'length_m' => $length,
                    'width_cm' => $width
                ];

                // Final existence check to avoid unique index violation (warehouse+client+sku)
                $existsNow = $this->db->where('warehouse_id', $warehouse_id)
                    ->where('client_id', $client_id)
                    ->where('sku_part_number', $sku_code)
                    ->limit(1)
                    ->get('products')->num_rows() > 0;
                if ($existsNow) { $skipped_count++; continue; }
                $this->db->insert('products', $product_data);
                $last_product_id = (int)$this->db->insert_id();
                $processed_count++;

                // dimensions
                $this->db->insert('dimensions', [
                    'product_id' => $last_product_id,
                    'length_pr' => $length ?? 0,        // meters
                    'width_pr' => $width ?? 0,          // meters
                    'height_pr' => '0',
                    'weight_pr' => '0',
                    'units_pr'  => '0'
                ]);

                // price
                $this->db->insert('price', [
                    'cost' => $ups_cost,
                    'selling_price' => $base_price,
                    'warehouse_id' => $warehouse_id,
                    'product_id' => $last_product_id,
                ]);
            } else {
                // Legacy format: map minimal required columns (matching products_csv spec)
                $sku_part_no   = $row[0] ?? '';
                $product_barcode = $row[1] ?? '';
                $department    = $row[2] ?? '';
                $description   = $row[3] ?? '';
                $qty           = (int)($row[4] ?? 0);
                $category_name = $row[5] ?? '';
                $subcategory   = $row[6] ?? '';
                $project_name  = $row[7] ?? '';
                $pallet        = $row[8] ?? '';
                $asset_location= $row[9] ?? '';
                $asset_own_by  = $row[10] ?? '';
                $ownership     = $row[11] ?? '';
                $shipper       = $row[12] ?? '';
                $ups_date      = !empty($row[13]) ? date('Y-m-d', strtotime(trim($row[13]))) : null;
                $trailer_trip  = $row[14] ?? '';
                $trip_day      = $row[15] ?? '';
                $awb_no        = $row[16] ?? '';
                $uom           = $row[17] ?? '';
                $condition     = $row[18] ?? '';
                $length_m      = $this->parseDecimal($row[19] ?? 0); // meters
                $width_cm      = $this->parseDecimal($row[20] ?? 0); // meters (field name kept)
                $sqm_m         = $this->parseDecimal($row[21] ?? 0);
                $po_no         = $row[22] ?? '';
                $origin_date   = !empty($row[23]) ? date('Y-m-d', strtotime(trim($row[23]))) : date('Y-m-d');
                $ups_cost      = $row[24] ?? 0;
                $customer_cost = $row[25] ?? 0;
                $remark        = $row[26] ?? '';
                $imageName     = $row[27] ?? '';

                // Resolve/insert relateds
                $category_id = 0; $sub_category_id = 0; $department_id = 0; $measuring_units_id = 0;
                if (!empty($category_name)) {
                    $cat = $this->db->where('category_name', trim($category_name))->get('product_categories')->row();
                    if ($cat) { $category_id = (int)$cat->category_id; }
                    else { $this->db->insert('product_categories', ['category_name' => trim($category_name), 'warehouse_id' => $warehouse_id]); $category_id = (int)$this->db->insert_id(); }
                }
                if (!empty($subcategory)) {
                    $sub = $this->db->where('sub_category_name', trim($subcategory))->get('product_sub_categories')->row();
                    if ($sub) { $sub_category_id = (int)$sub->sub_category_id; }
                    else { $this->db->insert('product_sub_categories', ['category_id' => $category_id, 'sub_category_name' => trim($subcategory), 'warehouse_id' => $warehouse_id]); $sub_category_id = (int)$this->db->insert_id(); }
                }
                if (!empty($department)) {
                    $dep = $this->db->where('department_name', trim($department))->get('department')->row();
                    if ($dep) { $department_id = (int)$dep->department_id; }
                    else { $this->db->insert('department', ['department_name' => trim($department)]); $department_id = (int)$this->db->insert_id(); }
                }
                if (!empty($uom)) {
                    $mu = $this->db->where('code', trim($uom))->get('measuring_units')->row();
                    if ($mu) { $measuring_units_id = (int)$mu->id; }
                    else { $this->db->insert('measuring_units', ['code' => trim($uom)]); $measuring_units_id = (int)$this->db->insert_id(); }
                }

                $sku_code = $current_sku;

                $product_data = [
                    'project_name' =>  $project_name,
                    'warehouse_id'    => $warehouse_id,
                    'product_barcode' =>  $product_barcode,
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
                    'original_delivery_date' =>  $origin_date,
                    'ups_cost_estimation_sar' =>  $ups_cost,
                    'client_cost_estimation_sar' =>  $customer_cost,
                    'sku_part_number' =>  $sku_code,
                    'sqm' =>  $this->parseDecimal($sqm_m),
                    'client_id' =>  $client_id,
                    'created_at' => date('Y-m-d'),
                    'remark' => $remark,
                    'product_picture' => $imageName
                ];

                // Final existence check to avoid unique index violation (warehouse+client+sku)
                $existsNowLegacy = $this->db->where('warehouse_id', $warehouse_id)
                    ->where('client_id', $client_id)
                    ->where('sku_part_number', $sku_code)
                    ->limit(1)
                    ->get('products')->num_rows() > 0;
                if ($existsNowLegacy) { $skipped_count++; continue; }
                $this->db->insert('products', $product_data);
                $last_product_id = (int)$this->db->insert_id();
                $processed_count++;

                // dimensions
                $this->db->insert('dimensions', [
                    'product_id' => $last_product_id,
                    'length_pr'  => $length_m ?? 0, // meters
                    'width_pr'   => $width_cm ?? 0, // meters
                    'height_pr'  => '0',
                    'weight_pr'  => '0',
                    'units_pr'   => '0'
                ]);

                // price
                $this->db->insert('price', [
                    'cost' => $this->parseDecimal($ups_cost),
                    'selling_price' => $this->parseDecimal($customer_cost),
                    'warehouse_id' => $warehouse_id,
                    'product_id' => $last_product_id,
                ]);

                if ($qty > 0) {
                    $this->db->insert('inventory', [
                        'dateinventory' => date('Y-m-d'),
                        'inn'           => $qty,
                        'product_id'    => $last_product_id,
                        'warehouse_id'  => $warehouse_id,
                        'lot'           => 'launch quantity',
                        'user_id'       => $client_id
                    ]);
                }
            }
        }

        fclose($fh);
        
        // Prepare response data
        $response = [
            'success' => ($processed_count > 0),
            'message' => '',
            'details' => [
                'total_processed' => $processed_count,
                'total_skipped' => $skipped_count,
                'file_duplicates_count' => count($file_duplicates),
                'database_duplicates_count' => count($skip_skus)
            ]
        ];
        
        // Build message
        if ($processed_count > 0) {
            $response['message'] = "Upload completed! Processed: $processed_count products";
            if ($skipped_count > 0) {
                $response['message'] .= ", Skipped: $skipped_count duplicates";
            }
        } else {
            $response['message'] = "No products were created";
            if ($skipped_count > 0) {
                $response['message'] .= ". All $skipped_count products were skipped (duplicates)";
            }
        }
        
        // Add warnings if any
        if (!empty($warnings)) {
            $response['warnings'] = implode("; ", $warnings);
        }
        
        return $response;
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

    public function move_data_to_products_table($client_id)
    {
        ini_set('max_execution_time', -1);
        ini_set('memory_limit', '8192M');

        $batchSize = 50000;
        $warehouse_id = (int) $this->session->userdata('warehouseid');
        $processedCount = 0;

        while (true) {
            // Always fetch fresh batch of unmoved data 
            $queryData = $this->db->query("CALL GetProductsCsvBatch($client_id, $warehouse_id, $batchSize, 0)");
            $csvData = collect($queryData->result());
            $mysqli = $this->db->conn_id;
            $this->free_up_db_results($mysqli);

            // Use isEmpty() for collections
            if ($csvData->isEmpty()) {
                break; // no more rows to process
            }

            // log_message('info', 'Processing batch of ' . $csvData->count() . ' rows');

            $this->_processCsvChunk($csvData);
            $this->insertInOtherTables();
            $processedCount += $csvData->count();
        }

        // Push to queue table only once at the end
        $this->db->insert('job_queue', [
            'job_type' => 'process_products_after_csv',
            'payload' => json_encode(['warehouse_id' => $this->session->userdata('warehouseid')]),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Run background process
        $cmd = 'php ' . FCPATH . 'index.php ProductQueueWorker run > /dev/null 2>&1 &';
        exec($cmd);

        echo "Data migration completed successfully. Processed $processedCount records.";

        // Redirect after completion
        // redirect('https://' . $_SERVER['HTTP_HOST'] . '/products');
        redirect(base_url('products'));
    }
    private function _processCsvChunk($csvData)
    {
        $newCategoryData = collect();
        $newSubCategoryData = collect();
        $newDepartmentData = collect();
        $newMeasureUnitData = collect();

        $oldCategoryData = collect($this->global_model->RetreiveData('product_categories'));
        $oldSubCategoryData = collect($this->global_model->RetreiveData('product_sub_categories'));
        $oldDepartmentData = collect($this->global_model->RetreiveData('department'));
        $oldMeasureUnitData = collect($this->global_model->RetreiveData('measuring_units'));

        $insertData = [];
        $processedCsvTblId = [];

        foreach ($csvData as $key) {
            $warehouse_id = (int) $this->session->userdata('warehouseid');
            $sku = !empty($key->sku_part_number) ? $key->sku_part_number : generateShortCode($key->description);
            // IMPORTANT: Product uniqueness must be per (warehouse_id, client_id, sku_part_number)
            // so that the same SKU for different customers in the same warehouse creates a new product
            $existingProduct = $this->db->where('sku_part_number', $sku)
                ->where('warehouse_id', $warehouse_id)
                ->where('client_id', (int)($key->client_id ?? 0))
                ->get('products')
                ->row();

            $catname = $key->category;
            $subcatname = $key->sub_category;
            $departname = $key->department;
            $unitname = $key->uom;
            if ($existingProduct) {
                // Skip existing SKU entirely (no qty update, no inventory record)
                $processedCsvTblId[] = $key->id; // mark row as processed so it won't be re-picked
                continue;
            }

            // ==================== CATEGORY ====================
            $checkCategory = $oldCategoryData->where('category_name', $catname)->first();
            $checkNewCategor = $newCategoryData->where('category', $catname)->first();

            if (!empty($checkCategory)) {
                $catId = $checkCategory->category_id;
            } else if (!empty($checkNewCategor)) {
                $catId = $checkNewCategor['id'];
            } else {
                if (!empty($catname)) {
                    // Insert new category
                    $this->db->insert('product_categories', ['category_name' => $catname]);
                    $catId = $this->db->insert_id();
                    $catData['id'] = $catId;
                    $catData['category'] = $catname;
                    $newCategoryData->push($catData);
                }
            }
            // ==================== END CATEGORY =======================
            // ==================== SUBCATEGORY ========================
            $checkSubCategory = $oldSubCategoryData->where('sub_category_name', $subcatname)->first();
            $checkNewSubCategor = $newSubCategoryData->where('sub_category', $subcatname)->first();

            if (!empty($checkSubCategory)) {
                $subcatId = $checkSubCategory->sub_category_id;
            } else if (!empty($checkNewSubCategor)) {
                $subcatId = $checkNewSubCategor['id'];
            } else {
                if (!empty($subcatname)) {
                    // Insert new sub category
                    $this->db->insert('product_sub_categories', ['sub_category_name' => $subcatname, 'category_id' => $catId]);
                    $subcatId = $this->db->insert_id();
                    $subcatData['id'] = $subcatId;
                    $subcatData['sub_category'] = $subcatname;
                    $newSubCategoryData->push($subcatData);
                }
            }
            // ==================== END SUBCATEGORY ====================
            // ==================== DEPARTMENT =========================
            $checkDepartment = $oldDepartmentData->where('department_name', $departname)->first();
            $checkNewDepartment = $newDepartmentData->where('department', $departname)->first();

            if (!empty($checkDepartment)) {
                $departmentId = $checkDepartment->department_id;
            } else if (!empty($checkNewDepartment)) {
                $departmentId = $checkNewDepartment['id'];
            } else {
                if (!empty($departname)) {
                    // Insert new department
                    $this->db->insert('department', ['department_name' => $departname]);
                    $departmentId = $this->db->insert_id();
                    $departData['id'] = $departmentId;
                    $departData['department'] = $departname;
                    $newDepartmentData->push($departData);
                }
            }
            // ==================== END DEPARTMENT =====================
            // ==================== MEASUREMENT UNIT ===================
            $checkMeasureUnit = $oldMeasureUnitData->where('code', $unitname)->first();
            $checkNewMeasureUnit = $newMeasureUnitData->where('unit', $unitname)->first();

            if (!empty($checkMeasureUnit)) {
                $measuringUnitId = $checkMeasureUnit->id;
            } else if (!empty($checkNewMeasureUnit)) {
                $measuringUnitId = $checkMeasureUnit['id'];
            } else {
                if (!empty($checkNewMeasureUnit)) {
                    // Insert new mou
                    $this->db->insert('measuring_units', ['code' => $unitname]);
                    $measuringUnitId = $this->db->insert_id();
                    $measureData['id'] = $measuringUnitId;
                    $measureData['unit'] = $unitname;
                    $newDepartmentData->push($measureData);
                }
            }
            // ...category, subcategory, department, unit logic as before...

            // (same as your previous code for category, subcategory, etc.)

            // Custom fields
            $custom_labels = [
                $key->custom_label1 ?? '',
                $key->custom_label2 ?? '',
                $key->custom_label3 ?? '',
                $key->custom_label4 ?? '',
                $key->custom_label5 ?? '',
            ];
            $custom_values = [
                $key->custom_value1 ?? '',
                $key->custom_value2 ?? '',
                $key->custom_value3 ?? '',
                $key->custom_value4 ?? '',
                $key->custom_value5 ?? ''
            ];
            $custom_inputs = [];
            foreach ($custom_labels as $index => $label) {
                $value = $custom_values[$index] ?? '';
                if (!empty($label) && !empty($value)) {
                    $custom_inputs[$label] = $value;
                }
            }
            $custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);

            $productData = [
                'category_id' => $catId ?? null,
                'sub_category_id' => $subcatId ?? null,
                'department_id' => $departmentId ?? null,
                'product_barcode' => $key->product_barcode,
                'project_name' => $key->project_name,
                'warehouse_id' => $key->warehouse_id,
                'description' => $key->description,
                'qty' => $key->qty,
                'pallet' => $key->pallet,
                'asset_location' => $key->asset_location,
                'asset_own_by' => $key->asset_own_by,
                'ownership_current_custodian' => $key->ownership,
                'shipper' => $key->shipper,
                'inbound_wh_ups_date' => $key->inbound_wh_ups_date,
                'inbound_trailer_trip_no' => $key->inbound_trailer_trip_no,
                'trip_day' => $key->trip_day,
                'awb_no' => $key->awb_no,
                'product_unit' => $measuringUnitId ?? null,
                'product_unit_text' => $key->uom ?? '',
                'item_condition' => $key->item_condition,
                'po_no' => $key->po_no,
                'original_delivery_date' => $key->original_delivery_date,
                'ups_cost_estimation_sar' => $key->ups_cost_estimation_sar,
                'client_cost_estimation_sar' => $key->customer_cost_estimation_sar,
                'base_price' => $this->parseDecimal($key->base_price ?? 0),
                'unspsc_code' => $key->unspsc_code ?? '',
                'asset_classification' => $key->asset_classification ?? '',
                'sku_part_number' => $sku,
                'sqm' => $this->parseDecimal($key->sqm_m),
                'client_id' => $key->client_id ?? 0,
                'created_at' => date('Y-m-d H:i:s'),
                'custom_inputs' => $custom_inputs_json,
                'remark' => $key->remark,
                'product_picture' => $key->product_picture,
                'length_m' => $this->parseDecimal($key->length_m),
                'width_cm' => $this->parseDecimal($key->width_cm),
                'is_latest' => 1
            ];

            $insertData[] = $productData;
            $processedCsvTblId[] = $key->id;
        }

        // Insert new products if any
        if (!empty($insertData)) {
            error_reporting(0);
            $this->db->insert_batch('products', $insertData);
        }

        // Always mark all processed rows as moved (even if nothing was inserted)
        if (!empty($processedCsvTblId)) {
            $chunks = array_chunk($processedCsvTblId, 1000);
            foreach ($chunks as $batch) {
                $this->db->where_in('id', $batch);
                $this->db->update('products_csv', ['is_moved' => 1]);
            }
        }
    }
    public function insertInOtherTables()
    {
        $warehouse_id = $this->session->userdata('warehouseid');
        $productData = collect($this->global_model->retrieveSelectedData('products', '*', ['warehouse_id' => $warehouse_id, 'is_latest' => 1]));

        $tempCsvTblId = [];
        $price_data = [];
        $dimension_data = [];

        if (!empty($productData)) {
            foreach ($productData as $productdata) {

                $last_product_id = $productdata->product_id;
                $client_id = $productdata->client_id;
                $warehouse_id = $productdata->warehouse_id;

                // Insert in inventory ===================
                $stock[] = array(
                    'dateinventory' => date('Y-m-d'),
                    'inn' => $productdata->qty,
                    'product_id' => $last_product_id,
                    'warehouse_id' => $warehouse_id,
                    'lot' => 'launch quantity',
                    'user_id' => $client_id
                );

                // Insert in Price Table ===================
                $price_data[] = array(
                    'cost' => $productdata->ups_cost_estimation_sar,
                    'selling_price' => $productdata->client_cost_estimation_sar,
                    'warehouse_id' => $warehouse_id,
                    'product_id' => $last_product_id,
                );

                // Insert in dimension ======================
                $dimension_data[] = array(
                    'length_pr' => $productdata->length_m ?? 0,
                    'width_pr' => $productdata->width_cm ?? 0,
                    'product_id' => $last_product_id,
                );
                array_push($tempCsvTblId, $productdata->product_id);
            }
        }

        if (count($dimension_data) > 0) {
            $this->db->insert_batch('dimensions', $dimension_data);
        }
        if (count($price_data) > 0) {
            $this->db->insert_batch('price', $price_data);
        }
        if (count($stock) > 0) {
            $this->db->insert_batch('inventory', $stock);
        }

        $chunks = array_chunk($tempCsvTblId, 1000); // 1000 IDs per query

        if (count($chunks) > 0) {
            foreach ($chunks as $batch) {
                $this->db->where_in('product_id', $batch);
                $this->db->update('products', ['is_latest' => 2]);
            }
        }
    }
    // This is working
// private function _processCsvChunk($csvData)
// {
//     $newCategoryData = collect();
//     $newSubCategoryData = collect();
//     $newDepartmentData = collect();
//     $newMeasureUnitData = collect();

    //     $oldCategoryData = collect($this->global_model->RetreiveData('product_categories'));
//     $oldSubCategoryData = collect($this->global_model->RetreiveData('product_sub_categories'));
//     $oldDepartmentData = collect($this->global_model->RetreiveData('department'));
//     $oldMeasureUnitData = collect($this->global_model->RetreiveData('measuring_units'));

    //     $insertData = [];
//     $processedCsvTblId = [];

    //     foreach ($csvData as $key) {
//         $warehouse_id = (int) $this->session->userdata('warehouseid');
//         $sku = !empty($key->sku_part_number) ? $key->sku_part_number : generateShortCode($key->description);
//         $existingProduct = $this->db->where('sku_part_number', $sku)
//                                     ->where('warehouse_id', $warehouse_id)
//                                     ->get('products')
//                                     ->row();

    //         if ($existingProduct) {
//             $newQty = (int)$existingProduct->qty + (int)$key->qty;
//             $this->db->where('product_id', $existingProduct->product_id)
//                      ->update('products', ['qty' => $newQty]);
//             $processedCsvTblId[] = $key->id; // Mark as processed
//             continue;
//         }

    //         $catname = $key->category;
//         $subcatname = $key->sub_category;
//         $departname = $key->department;
//         $unitname = $key->uom;

    //         // CATEGORY
//         $checkCategory = $oldCategoryData->where('category_name', $catname)->first();
//         $checkNewCategor = $newCategoryData->where('category', $catname)->first();
//         if (!empty($checkCategory)) {
//             $catId = $checkCategory->category_id;
//         } else if (!empty($checkNewCategor)) {
//             $catId = $checkNewCategor['id'];
//         } else {
//             if (!empty($catname)) {
//                 $this->db->insert('product_categories', ['category_name' => $catname]);
//                 $catId = $this->db->insert_id();
//                 $catData['id'] = $catId;
//                 $catData['category'] = $catname;
//                 $newCategoryData->push($catData);
//             }
//         }
//         // SUBCATEGORY
//         $checkSubCategory = $oldSubCategoryData->where('sub_category_name', $subcatname)->first();
//         $checkNewSubCategor = $newSubCategoryData->where('sub_category', $subcatname)->first();
//         if (!empty($checkSubCategory)) {
//             $subcatId = $checkSubCategory->sub_category_id;
//         } else if (!empty($checkNewSubCategor)) {
//             $subcatId = $checkNewSubCategor['id'];
//         } else {
//             if (!empty($subcatname)) {
//                 $this->db->insert('product_sub_categories', ['sub_category_name' => $subcatname, 'category_id' => $catId]);
//                 $subcatId = $this->db->insert_id();
//                 $subcatData['id'] = $subcatId;
//                 $subcatData['sub_category'] = $subcatname;
//                 $newSubCategoryData->push($subcatData);
//             }
//         }
//         // DEPARTMENT
//         $checkDepartment = $oldDepartmentData->where('department_name', $departname)->first();
//         $checkNewDepartment = $newDepartmentData->where('department', $departname)->first();
//         if (!empty($checkDepartment)) {
//             $departmentId = $checkDepartment->department_id;
//         } else if (!empty($checkNewDepartment)) {
//             $departmentId = $checkNewDepartment['id'];
//         } else {
//             if (!empty($departname)) {
//                 $this->db->insert('department', ['department_name' => $departname]);
//                 $departmentId = $this->db->insert_id();
//                 $departData['id'] = $departmentId;
//                 $departData['department'] = $departname;
//                 $newDepartmentData->push($departData);
//             }
//         }
//         // MEASUREMENT UNIT
//         $checkMeasureUnit = $oldMeasureUnitData->where('code', $unitname)->first();
//         $checkNewMeasureUnit = $newMeasureUnitData->where('unit', $unitname)->first();
//         if (!empty($checkMeasureUnit)) {
//             $measuringUnitId = $checkMeasureUnit->id;
//         } else if (!empty($checkNewMeasureUnit)) {
//             $measuringUnitId = $checkNewMeasureUnit['id'];
//         } else {
//             if (!empty($unitname)) {
//                 $this->db->insert('measuring_units', ['code' => $unitname]);
//                 $measuringUnitId = $this->db->insert_id();
//                 $measureData['id'] = $measuringUnitId;
//                 $measureData['unit'] = $unitname;
//                 $newMeasureUnitData->push($measureData);
//             }
//         }
//         // Custom fields
//         $custom_labels = [
//             $key->custom_label1 ?? '',
//             $key->custom_label2 ?? '',
//             $key->custom_label3 ?? '',
//             $key->custom_label4 ?? '',
//             $key->custom_label5 ?? '',
//         ];
//         $custom_values = [
//             $key->custom_value1 ?? '',
//             $key->custom_value2 ?? '',
//             $key->custom_value3 ?? '',
//             $key->custom_value4 ?? '',
//             $key->custom_value5 ?? ''
//         ];
//         $custom_inputs = [];
//         foreach ($custom_labels as $index => $label) {
//             $value = $custom_values[$index] ?? '';
//             if (!empty($label) && !empty($value)) {
//                 $custom_inputs[$label] = $value;
//             }
//         }
//         $custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);

    //         $productData = [
//             'category_id' => $catId ?? null,
//             'sub_category_id' => $subcatId ?? null,
//             'department_id' => $departmentId ?? null,
//             'product_barcode' => $key->product_barcode,
//             'project_name' => $key->project_name,
//             'warehouse_id' => $key->warehouse_id,
//             'description' => $key->description,
//             'qty' => $key->qty,
//             'pallet' => $key->pallet,
//             'asset_location' => $key->asset_location,
//             'asset_own_by' => $key->asset_own_by,
//             'ownership_current_custodian' => $key->ownership,
//             'shipper' => $key->shipper,
//             'inbound_wh_ups_date' => $key->inbound_wh_ups_date,
//             'inbound_trailer_trip_no' => $key->inbound_trailer_trip_no,
//             'trip_day' => $key->trip_day,
//             'awb_no' => $key->awb_no,
//             'product_unit' => $measuringUnitId ?? null,
//             'item_condition' => $key->item_condition,
//             'po_no' => $key->po_no,
//             'original_delivery_date' => $key->original_delivery_date,
//             'ups_cost_estimation_sar' => $key->ups_cost_estimation_sar,
//             'client_cost_estimation_sar' => $key->customer_cost_estimation_sar,
//             'sku_part_number' => $sku,
//             'sqm' => $key->sqm_m,
//             'client_id' => $key->client_id ?? 0,
//             'created_at' => date('Y-m-d H:i:s'),
//             'custom_inputs' => $custom_inputs_json,
//             'remark' => $key->remark,
//             'product_picture' => $key->product_picture,
//             'length_m' => $key->length_m,
//             'width_cm' => $key->width_cm,
//             'is_latest' => 1
//         ];

    //         $insertData[] = $productData;
//         $processedCsvTblId[] = $key->id;
//     }

    //     // Insert new products if any
//     if (!empty($insertData)) {
//         error_reporting(0);
//         $this->db->insert_batch('products', $insertData);
//     }

    //     // Mark all processed rows as moved (both updated and inserted)
//     if (!empty($processedCsvTblId)) {
//         $chunks = array_chunk($processedCsvTblId, 1000);
//         foreach ($chunks as $batch) {
//             $this->db->where_in('id', $batch);
//             $this->db->update('products_csv', ['is_moved' => 1]);
//         }
//     }
// }
    // private function _processCsvChunk($csvData)
    // {

    //     $newCategoryData = collect();
    //     $newSubCategoryData = collect();
    //     $newDepartmentData = collect();
    //     $newMeasureUnitData = collect();

    //     $oldCategoryData = collect($this->global_model->RetreiveData('product_categories'));
    //     $oldSubCategoryData = collect($this->global_model->RetreiveData('product_sub_categories'));
    //     $oldDepartmentData = collect($this->global_model->RetreiveData('department'));
    //     $oldMeasureUnitData = collect($this->global_model->RetreiveData('measuring_units'));

    //     $updatedData = [];
    //     $tempCsvTblId = [];

    //     foreach ($csvData as $key) {

    //     // Check if product already exists by sku_part_number and increment qty
    //     $warehouse_id = (int) $this->session->userdata('warehouseid');
    //     $sku = !empty($key->sku_part_number) ? $key->sku_part_number : generateShortCode($key->description);
    //     $existingProduct = $this->db->where('sku_part_number', $sku)
    //                                 ->where('warehouse_id', $warehouse_id)
    //                                 ->get('products')
    //                                 ->row();


    //         if ($existingProduct) {

    //             $newQty = (int)$existingProduct->qty + (int)$key->qty;
    //                 $this->db->where('product_id', $existingProduct->product_id)
    //                         ->update('products', ['qty' => $newQty]);
    //                 $tempCsvTblId[] = $key->id;
    //                 continue;
    //         }


    //         $catname = $key->category;
    //         $subcatname = $key->sub_category;
    //         $departname = $key->department;
    //         $unitname = $key->uom;

    //         // ==================== CATEGORY ====================
    //         $checkCategory = $oldCategoryData->where('category_name', $catname)->first();
    //         $checkNewCategor = $newCategoryData->where('category', $catname)->first();

    //         if (!empty($checkCategory)) {
    //             $catId = $checkCategory->category_id;
    //         } else if (!empty($checkNewCategor)) {
    //             $catId = $checkNewCategor['id'];
    //         } else {
    //             if (!empty($catname)) {
    //                 // Insert new category
    //                 $this->db->insert('product_categories', ['category_name' => $catname]);
    //                 $catId = $this->db->insert_id();
    //                 $catData['id'] = $catId;
    //                 $catData['category'] = $catname;
    //                 $newCategoryData->push($catData);
    //             }
    //         }
    //         // ==================== END CATEGORY =======================
    //         // ==================== SUBCATEGORY ========================
    //         $checkSubCategory = $oldSubCategoryData->where('sub_category_name', $subcatname)->first();
    //         $checkNewSubCategor = $newSubCategoryData->where('sub_category', $subcatname)->first();

    //         if (!empty($checkSubCategory)) {
    //             $subcatId = $checkSubCategory->sub_category_id;
    //         } else if (!empty($checkNewSubCategor)) {
    //             $subcatId = $checkNewSubCategor['id'];
    //         } else {
    //             if (!empty($subcatname)) {
    //                 // Insert new sub category
    //                 $this->db->insert('product_sub_categories', ['sub_category_name' => $subcatname, 'category_id' => $catId]);
    //                 $subcatId = $this->db->insert_id();
    //                 $subcatData['id'] = $subcatId;
    //                 $subcatData['sub_category'] = $subcatname;
    //                 $newSubCategoryData->push($subcatData);
    //             }
    //         }
    //         // ==================== END SUBCATEGORY ====================
    //         // ==================== DEPARTMENT =========================
    //         $checkDepartment = $oldDepartmentData->where('department_name', $departname)->first();
    //         $checkNewDepartment = $newDepartmentData->where('department', $departname)->first();

    //         if (!empty($checkDepartment)) {
    //             $departmentId = $checkDepartment->department_id;
    //         } else if (!empty($checkNewDepartment)) {
    //             $departmentId = $checkNewDepartment['id'];
    //         } else {
    //             if (!empty($departname)) {
    //                 // Insert new department
    //                 $this->db->insert('department', ['department_name' => $departname]);
    //                 $departmentId = $this->db->insert_id();
    //                 $departData['id'] = $departmentId;
    //                 $departData['department'] = $departname;
    //                 $newDepartmentData->push($departData);
    //             }
    //         }
    //         // ==================== END DEPARTMENT =====================
    //         // ==================== MEASUREMENT UNIT ===================
    //         $checkMeasureUnit = $oldMeasureUnitData->where('code', $unitname)->first();
    //         $checkNewMeasureUnit = $newMeasureUnitData->where('unit', $unitname)->first();

    //         if (!empty($checkMeasureUnit)) {
    //             $measuringUnitId = $checkMeasureUnit->id;
    //         } else if (!empty($checkNewMeasureUnit)) {
    //             $measuringUnitId = $checkMeasureUnit['id'];
    //         } else {
    //             if (!empty($checkNewMeasureUnit)) {
    //                 // Insert new mou
    //                 $this->db->insert('measuring_units', ['code' => $unitname]);
    //                 $measuringUnitId = $this->db->insert_id();
    //                 $measureData['id'] = $measuringUnitId;
    //                 $measureData['unit'] = $unitname;
    //                 $newDepartmentData->push($measureData);
    //             }
    //         }
    //         // ==================== END MEASUREMENT UNIT =====================
    //         // Custom fields - from column 26, 27, 28, 29 & 30 
    //         $custom_labels = [
    //             $key->custom_label1 ?? '',
    //             $key->custom_label2 ?? '',
    //             $key->custom_label3 ?? '',
    //             $key->custom_label4 ?? '',
    //             $key->custom_label5 ?? '',
    //         ];
    //         $custom_values = [
    //             $key->custom_value1 ?? '',
    //             $key->custom_value2 ?? '',
    //             $key->custom_value3 ?? '',
    //             $key->custom_value4 ?? '',
    //             $key->custom_value5 ?? ''
    //         ];
    //         $custom_inputs = [];
    //         foreach ($custom_labels as $index => $label) {
    //             $value = $custom_values[$index] ?? '';
    //             if (!empty($label) && !empty($value)) {
    //                 $custom_inputs[$label] = $value;
    //             }
    //         }
    //         // Now encode into JSON
    //         $custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);

    //         $prouctData['category_id'] = $catId;
    //         $prouctData['sub_category_id'] = $subcatId;
    //         $prouctData['department_id'] = $departmentId;
    //         $prouctData['product_barcode'] = $key->product_barcode;
    //         $prouctData['project_name'] = $key->project_name;
    //         $prouctData['warehouse_id'] = $key->warehouse_id;
    //         $prouctData['description'] = $key->description;
    //         $prouctData['qty'] = $key->qty;
    //         $prouctData['pallet'] =  $key->pallet;
    //         $prouctData['asset_location'] = $key->asset_location;
    //         $prouctData['asset_own_by'] = $key->asset_own_by;
    //         $prouctData['ownership_current_custodian'] =  $key->ownership;
    //         $prouctData['shipper'] = $key->shipper;
    //         $prouctData['inbound_wh_ups_date'] = $key->inbound_wh_ups_date;
    //         $prouctData['inbound_trailer_trip_no'] = $key->inbound_trailer_trip_no;
    //         $prouctData['trip_day'] = $key->trip_day;
    //         $prouctData['awb_no'] = $key->awb_no;
    //         $prouctData['product_unit'] = $measuringUnitId;
    //         $prouctData['item_condition'] = $key->item_condition;
    //         $prouctData['po_no'] = $key->po_no;
    //         $prouctData['original_delivery_date'] = $key->original_delivery_date;
    //         $prouctData['ups_cost_estimation_sar'] = $key->ups_cost_estimation_sar;
    //         $prouctData['client_cost_estimation_sar'] = $key->customer_cost_estimation_sar;
    //         $prouctData['sku_part_number'] = !empty($key->sku_part_number) ? $key->sku_part_number : generateShortCode($key->description);
    //         $prouctData['sqm'] = $key->sqm_m;
    //         $prouctData['client_id'] = $key->client_id ?? 0;
    //         $prouctData['created_at'] = date('Y-m-d m:i:s');
    //         $prouctData['custom_inputs'] = $custom_inputs_json;
    //         $prouctData['remark'] = $key->remark;
    //         $prouctData['product_picture'] = $key->product_picture;
    //         $prouctData['length_m'] = $key->length_m;
    //         $prouctData['width_cm'] = $key->width_cm;
    //         $prouctData['is_latest'] = 1;

    //         array_push($updatedData, $prouctData);
    //         array_push($tempCsvTblId, $key->id);
    //     }

    //     if (!empty($updatedData)) {

    //         error_reporting(0);
    //         $this->db->insert_batch('products', $updatedData);

    //         if (!empty($tempCsvTblId)) {
    //             $this->db->where_in('id', $tempCsvTblId);
    //             $this->db->update('products_csv', ['is_moved' => 1]);
    //         }

    //         $chunks = array_chunk($tempCsvTblId, 1000); // 1000 IDs per query

    //         foreach ($chunks as $batch) {
    //             $this->db->where_in('id', $batch);
    //             $this->db->update('products_csv', ['is_moved' => 1]);
    //         }
    //     }

    //     // Job queue will be handled in move_data_to_products_table method
    // }

    public function uploadZipFile()
    {
        $upload_path = FCPATH . 'uploads/temp/';

        // Create the upload directory if it doesn't exist
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        // Check if file uploaded
        if (!isset($_FILES['zip_file']) || $_FILES['zip_file']['error'] !== UPLOAD_ERR_OK) {
            echo 'Error uploading file.';
            return;
        }

        // Validate file type
        $file_info = pathinfo($_FILES['zip_file']['name']);
        if (strtolower($file_info['extension']) !== 'zip') {
            echo 'Only ZIP files are allowed.';
            return;
        }

        // Sanitize original file name (to prevent directory traversal, etc.)
        $original_filename = basename($_FILES['zip_file']['name']);
        $destination = $upload_path . $original_filename;

        // OPTIONAL: If file with same name exists, reject or overwrite
        if (file_exists($destination)) {
            echo 'File with the same name already exists.';
            return;
        }

        // Move file with original name
        if (!move_uploaded_file($_FILES['zip_file']['tmp_name'], $destination)) {
            echo 'Failed to move uploaded file.';
            return;
        }

        // Save to queue
        $this->db->insert('zip_queue', [
            'zip_path' => $destination,
            'original_filename' => $original_filename,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->processZipQueue();
    }

    public function processZipQueue()
    {
        $zips = $this->db->where('status', 'pending')->get('zip_queue')->result();

        foreach ($zips as $zip) {
            $this->db->where('id', $zip->id)->update('zip_queue', ['status' => 'processing']);

            $extract_to = './uploads/extracted/' . basename($zip->zip_path, '.zip') . '/';

            if (!is_dir($extract_to)) {
                mkdir($extract_to, 0777, true);
            }

            $zipArchive = new ZipArchive();
            if ($zipArchive->open($zip->zip_path)) {

                $zipArchive->extractTo($extract_to);
                $zipArchive->close();

                // Delete the original ZIP file after extraction
                if (file_exists($zip->zip_path)) {
                    unlink($zip->zip_path);
                }

                // Scan for image files and queue them
                $files = glob($extract_to . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
                foreach ($files as $file) {
                    $this->db->insert('image_queue', [
                        'file_path' => $file,
                        'original_name' => basename($file),
                        'status' => 'pending'
                    ]);
                }

                $this->db->where('id', $zip->id)->update('zip_queue', ['status' => 'done']);
            } else {
                $this->db->where('id', $zip->id)->update('zip_queue', ['status' => 'failed']);
            }
            $this->uploadImagesToGCP();
        }
    }

    public function uploadImagesToGCP()
    {
        $storage = new StorageClient();
        $batchSize = 10000; // number of images per batch
        while (true) {
            // Fetch batch of pending images
            $images = $this->db->where('status', 'pending')->limit($batchSize)->get('image_queue')->result();

            if (empty($images)) {
                break; // no more pending images
            }

            foreach ($images as $image) {
                // Mark as processing to avoid reprocessing
                $this->db->where('id', $image->id)->update('image_queue', ['status' => 'processing']);
                try {

                    $bucketName = $this->config->item('gcp_bucket_name');
                    $bucket = $storage->bucket($bucketName);     // Select the bucket

                    $object = $bucket->upload(
                        fopen($image->file_path, 'r'),
                        ['name' => 'uploads/products/' . basename($image->file_path)]
                    );

                    // Make the file publicly accessible (optional)
                    $object->update(['acl' => []], []);

                    // Mark as done
                    $this->db->where('id', $image->id)->update('image_queue', ['status' => 'done']);

                    $fileInfo = pathinfo($image->file_path);
                    $imageData[] = [
                        'image_name' => $fileInfo['filename'],
                        'image_extension' => $fileInfo['extension']
                    ];

                    if (!empty($imageData)) {
                        $this->db->insert_batch('product_images', $imageData);
                    }

                    @unlink($image->file_path); // delete file after successful upload

                    // delete Marked as done images
                    $this->db->where(['status' => 'done', 'id' => (int) $image->id])->delete('image_queue');
                } catch (Exception $e) {
                    // Mark as failed
                    $this->db->where('id', $image->id)->update('image_queue', [
                        'status' => 'failed',
                        'error_message' => $e->getMessage()
                    ]);
                }
            }
        }
    }

    public function ajaxProductImgUploadZip()
    {
        if (isset($_FILES['zip_file']) && is_uploaded_file($_FILES['zip_file']['tmp_name'])) {
            $upload_path = FCPATH . 'uploads/temp/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            // Check if file uploaded
            if (!isset($_FILES['zip_file']) || $_FILES['zip_file']['error'] !== UPLOAD_ERR_OK) {
                echo 'Error uploading file.';
                return;
            }

            $file_info = pathinfo($_FILES['zip_file']['name']);
            if (strtolower($file_info['extension']) !== 'zip') {
                echo 'Only ZIP files are allowed.';
                return;
            }

            // Sanitize original file name (to prevent directory traversal, etc.)
            $original_filename = basename($_FILES['zip_file']['name']);
            $destination = $upload_path . $original_filename;

            if (!move_uploaded_file($_FILES['zip_file']['tmp_name'], $destination)) {
                echo 'Failed to move uploaded file.';
                return;
            }

            // Save to queue
            $this->db->insert('zip_queue', [
                'zip_path' => $destination,
                'original_filename' => $original_filename,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s')
            ]);

            // Run background process // server command
            $cmd = 'php ' . FCPATH . 'index.php queueWorker run > /dev/null 2>&1 &';
            exec($cmd);

            //local command
            // $phpPath = 'C:\xampp\php\php.exe'; // Path to your PHP executable
            // $cmd = "start /B {$phpPath} " . FCPATH . "index.php queueWorker run";
            // pclose(popen($cmd, "r"));
        }
    }

    public function ajaxProductImgUpload()
    {
        // Check for uploaded files
        if (empty($_FILES['productFile']['name'][0])) {
            return $this->sendJsonResponse(false, 'No files uploaded', 400);
        }

        // Get server upload limits
        $maxUploadSize = min(
            $this->getBytes(ini_get('upload_max_filesize')),
            $this->getBytes(ini_get('post_max_size'))
        );

        $allowed_types = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'PNG', 'JPEG', 'JPG', 'WEBP', 'GIF'];

        $this->db->trans_start();
        $imageData = [];
        $uploaded_files = [];
        $errors = [];

        foreach ($_FILES['productFile']['name'] as $key => $originalName) {
            $tmpName = $_FILES['productFile']['tmp_name'][$key];
            $error = $_FILES['productFile']['error'][$key];
            $size = $_FILES['productFile']['size'][$key];

            // Basic error checking
            if ($error !== UPLOAD_ERR_OK) {
                $errors[] = $this->fileUploadError($error);
                continue;
            }

            // Check against server limits
            if ($size > $maxUploadSize) {
                $errors[] = "File exceeds server upload limit";
                continue;
            }

            $fileInfo = pathinfo($originalName);
            $extension = strtolower($fileInfo['extension'] ?? '');

            if (!in_array($extension, $allowed_types)) {
                $errors[] = "Invalid file type";
                continue;
            }

            $newFilename = $originalName;
            $gcpPath = 'uploads/products/' . $newFilename;

            try {

                $uploadResult = upload_to_gcp($tmpName, $gcpPath);

                if (!$uploadResult) {
                    $errors[] = "GCP upload failed";
                    continue;
                }

                $fileInfo = pathinfo($originalName);
                $imageData[] = [
                    'image_name' => $fileInfo['filename'],
                    'image_extension' => $fileInfo['extension']
                ];

                $uploaded_files[] = $originalName;
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        if (!empty($imageData)) {
            $this->db->insert_batch('product_images', $imageData);
        }

        $this->db->trans_complete();

        return $this->sendJsonResponse(
            $this->db->trans_status(),
            $this->db->trans_status() ? 'Upload complete' : 'Database error',
            $this->db->trans_status() ? 200 : 500,
            [
                'uploaded' => $uploaded_files,
                'errors' => $errors,
                'total_size' => array_sum(array_column($imageData, 'file_size'))
            ]
        );
    }

    // Convert PHP size string to bytes
    private function getBytes($sizeStr)
    {
        $unit = strtolower(substr($sizeStr, -1));
        $size = (int) $sizeStr;

        switch ($unit) {
            case 'g':
                return $size * 1024 * 1024 * 1024;
            case 'm':
                return $size * 1024 * 1024;
            case 'k':
                return $size * 1024;
            default:
                return $size;
        }
    }

    // Helper for JSON responses
    private function sendJsonResponse($success, $message, $status = 200, $extra = [])
    {
        $response = array_merge([
            'success' => $success,
            'message' => $message
        ], $extra);

        return $this->output
            ->set_content_type('application/json')
            ->set_status_header($status)
            ->set_output(json_encode($response));
    }

    public function deleteDuplicateCsvProducts($batchSize = 10000)
    {
        do {
            $this->db->query("
            DELETE FROM products_csv
            WHERE id IN (
                SELECT id FROM (
                    SELECT pc.id
                    FROM products_csv pc
                    JOIN products p ON p.product_barcode = pc.product_barcode
                    ORDER BY pc.id
                    LIMIT {$batchSize}
                ) AS t
            )
        ");

            $affected = $this->db->affected_rows();
            log_message('info', "Deleted {$affected} rows from products_csv");
        } while ($affected > 0);
    }
}
