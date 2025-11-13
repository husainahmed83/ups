<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class ProductQueueWorker extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->input->is_cli_request()) {
            exit('No direct script access allowed');
        }
        $this->load->database();
        $this->load->model(['global_model']);
    }

    public function run()
    {
        $batchSize = 10000; // jobs per run
        $jobs = $this->db->where('status', 'pending')
                         ->limit($batchSize)
                         ->get('job_queue')
                         ->result();

        foreach ($jobs as $job) {
            $this->db->where('id', $job->id)->update('job_queue', [
                'status' => 'processing',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $payload = json_decode($job->payload, true);

            try {
                if ($job->job_type == 'process_products_after_csv') {
                    $this->insertInOtherTables($payload['warehouse_id']);
                    $this->addBarcodeData($payload['warehouse_id']);
                }

                $this->db->where('id', $job->id)->update('job_queue', [
                    'status' => 'done',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            } catch (Exception $e) {
                $this->db->where('id', $job->id)->update('job_queue', [
                    'status' => 'failed',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }

    private function insertInOtherTables($warehouse_id)
    { 
        $productData = collect($this->global_model->retrieveSelectedData('products', '*', ['warehouse_id' => $warehouse_id, 'is_latest' => 1]));

        $tempCsvTblId = [];
        $stock = [];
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
                    'inn'           => $productdata->qty,
                    'product_id'    => $last_product_id,
                    'warehouse_id'  => $warehouse_id,
                    'lot'           => 'launch quantity',
                    'user_id'       => $client_id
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
                    'length_pr' => $productdata->length_m,
                    'width_pr' => $productdata->width_cm,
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

    private function addBarcodeData($warehouse_id)
    { 
        $productData = collect($this->global_model->retrieveSelectedData('products', '*', ['warehouse_id' => $warehouse_id, 'is_latest' => 2]));

        if (!empty($productData)) {
            foreach ($productData as $productdata) {

                $productId = $productdata->product_id;
                $productQty = $productdata->qty;
                $getBarcode = $productdata->product_barcode;
                $warehouse_id = $productdata->warehouse_id;

                if ($productQty > 1000) {
                    $productQty = 100;
                }

                // Insert new barcodes starting from the last number 
                for ($i = 1; $i <= $productQty; $i++) {
                    $newBarcode = $getBarcode . '-' . +$i;

                    $data = [
                        'product_id' => $productId,
                        'barcode' => $newBarcode,
                        'warehouse_id' => $warehouse_id,
                        'created_datetime' => date('Y-m-d h:i:s'),
                    ];

                    $this->db->insert('barcode_manage', $data);
                }

                $this->db->where('product_id', $productId);
                $this->db->update('products', ['is_latest' => 0]);
            }
        }
    }
    
}