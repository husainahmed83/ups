<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Generate_missing_multi_serials extends CI_Migration
{
    public function up()
    {
        // Find legacy addstock_request rows that represent multi-quantity items without serials
        $rows = $this->db->query(
            "SELECT request_id, product_id, warehouse_id, quantity, storage_location
             FROM addstock_request
             WHERE (asset_barcode IS NULL OR TRIM(asset_barcode) = '')
               AND quantity > 1"
        )->result_array();

        foreach ($rows as $row) {
            $requestId = (int)$row['request_id'];
            $productId = (int)$row['product_id'];
            $warehouseId = (int)$row['warehouse_id'];
            $quantity = (int)$row['quantity'];
            $location = $row['storage_location'];

            if ($quantity < 1) {
                continue;
            }

            // Generate per-unit serials and insert into barcode_manage if missing
            $prefix = 'ASR' . str_pad((string)$requestId, 9, '0', STR_PAD_LEFT);
            for ($i = 1; $i <= $quantity; $i++) {
                $serial = $prefix . '-' . str_pad((string)$i, 3, '0', STR_PAD_LEFT);
                // Insert only if not exists
                $exists = $this->db->query(
                    "SELECT 1 AS x FROM barcode_manage WHERE barcode = ? LIMIT 1",
                    [$serial]
                )->num_rows() > 0;

                if (!$exists) {
                    $this->db->insert('barcode_manage', [
                        'product_id' => $productId,
                        'warehouse_id' => $warehouseId,
                        'transfer_id' => 0,
                        'delivery_id' => 0,
                        'order_id' => 0,
                        'stock_id' => 0,
                        'barcode' => $serial,
                        'barcode_slug' => $serial,
                        'asset_location' => $location,
                        'created_datetime' => date('Y-m-d H:i:s'),
                        'scan_status' => 0,
                        'is_used' => 0,
                    ]);
                }
            }

            // Set the first serial on addstock_request for reference and copy to barcode if blank
            $firstSerial = $prefix . '-001';
            $this->db->where('request_id', $requestId)
                ->update('addstock_request', ['asset_barcode' => $firstSerial]);

            $this->db->query(
                "UPDATE addstock_request SET barcode = asset_barcode
                 WHERE request_id = ? AND (barcode IS NULL OR TRIM(barcode) = '')",
                [$requestId]
            );
        }

        // Final sweep: if any addstock rows still have blank barcode but have asset_barcode, copy it
        $this->db->query(
            "UPDATE addstock_request SET barcode = asset_barcode
             WHERE (barcode IS NULL OR TRIM(barcode) = '')
               AND (asset_barcode IS NOT NULL AND TRIM(asset_barcode) <> '')"
        );
    }

    public function down()
    {
        // Irreversible data generation; no-op
    }
}


