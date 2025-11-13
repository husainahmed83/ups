<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Align_serial_source extends CI_Migration
{
    public function up()
    {
        // Backfill barcode_manage from addstock_request.barcode (true per-unit serial)
        $this->db->query(
            "INSERT INTO barcode_manage (product_id, warehouse_id, transfer_id, delivery_id, order_id, stock_id, barcode, barcode_slug, asset_location, created_datetime, scan_status, is_used)
             SELECT a.product_id, a.warehouse_id, 0, 0, 0, 0, a.barcode, a.barcode, a.storage_location, NOW(), 0, 0
             FROM addstock_request a
             WHERE a.barcode IS NOT NULL AND TRIM(a.barcode) <> ''
               AND NOT EXISTS (
                    SELECT 1 FROM barcode_manage b WHERE b.barcode = a.barcode
               )"
        );

        // Ensure index on barcode again (idempotent guard)
        $index_exists = $this->db->query("SHOW INDEX FROM barcode_manage WHERE Key_name = 'idx_barcode_manage_barcode'")->num_rows() > 0;
        if (!$index_exists) {
            $this->db->query("CREATE INDEX idx_barcode_manage_barcode ON barcode_manage (barcode)");
        }
    }

    public function down()
    {
        // No destructive rollback.
    }
}


