<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Auto_fill_missing_barcodes extends CI_Migration
{
    public function up()
    {
        // 1) Products: backfill missing product_barcode
        // Use SKU prefix (up to 8 chars) + '-' + zero-padded product_id to ensure deterministic uniqueness
        $this->db->query(
            "UPDATE products p
             SET p.product_barcode = CONCAT(LEFT(COALESCE(NULLIF(TRIM(p.sku_part_number), ''), 'SKU'), 8), '-', LPAD(p.product_id, 6, '0'))
             WHERE (p.product_barcode IS NULL OR TRIM(p.product_barcode) = '')"
        );

        // 2) addstock_request: if legacy 'barcode' is blank but 'asset_barcode' exists, copy it over for consistency
        $this->db->query(
            "UPDATE addstock_request a
             SET a.barcode = a.asset_barcode
             WHERE (a.barcode IS NULL OR TRIM(a.barcode) = '')
               AND (a.asset_barcode IS NOT NULL AND TRIM(a.asset_barcode) <> '')"
        );

        // 3) addstock_request: generate serials only for unit rows where quantity = 1 and asset_barcode is blank
        // Use deterministic code 'ASR' + zero-padded request_id
        $this->db->query(
            "UPDATE addstock_request a
             SET a.asset_barcode = CONCAT('ASR', LPAD(a.request_id, 9, '0'))
             WHERE (a.asset_barcode IS NULL OR TRIM(a.asset_barcode) = '')
               AND (a.quantity = 1)"
        );

        // Also mirror to 'barcode' if still blank after the above
        $this->db->query(
            "UPDATE addstock_request a
             SET a.barcode = a.asset_barcode
             WHERE (a.barcode IS NULL OR TRIM(a.barcode) = '')
               AND (a.asset_barcode IS NOT NULL AND TRIM(a.asset_barcode) <> '')"
        );

        // 4) Backfill barcode_manage from addstock_request where missing
        // Insert rows for any addstock_request with an asset_barcode not already present in barcode_manage
        $this->db->query(
            "INSERT INTO barcode_manage (product_id, warehouse_id, transfer_id, delivery_id, order_id, stock_id, barcode, barcode_slug, asset_location, created_datetime, scan_status, is_used)
             SELECT a.product_id, a.warehouse_id, 0, 0, 0, 0, a.asset_barcode, a.asset_barcode, a.storage_location, NOW(), 0, 0
             FROM addstock_request a
             WHERE a.asset_barcode IS NOT NULL AND TRIM(a.asset_barcode) <> ''
               AND NOT EXISTS (
                    SELECT 1 FROM barcode_manage b WHERE b.barcode = a.asset_barcode
               )"
        );

        // 5) Optional: ensure an index on barcode_manage.barcode for fast lookups
        $index_exists = $this->db->query("SHOW INDEX FROM barcode_manage WHERE Key_name = 'idx_barcode_manage_barcode'")->num_rows() > 0;
        if (!$index_exists) {
            $this->db->query("CREATE INDEX idx_barcode_manage_barcode ON barcode_manage (barcode)");
        }
    }

    public function down()
    {
        // Irreversible data backfill; skipping 'down' to avoid data loss
    }
}


