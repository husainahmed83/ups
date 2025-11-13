<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_products_csv extends CI_Migration
{
    public function up()
    {
        // Check before creating index
        $this->addIndexIfNotExists('products_csv', 'product_barcode', 'idx_product_barcode');
        $this->addIndexIfNotExists('products_csv', ['warehouse_id', 'product_barcode'], 'idx_wh_barcode');
    }

    public function down()
    {
        // Drop indexes if they exist
        $this->db->query("DROP INDEX IF EXISTS idx_product_barcode ON products_csv");
        $this->db->query("DROP INDEX IF EXISTS idx_wh_barcode ON products_csv");
    }

    private function addIndexIfNotExists($table, $columns, $indexName)
    {
        $columnsStr = is_array($columns) ? implode(',', $columns) : $columns;

        $query = $this->db->query("SHOW INDEX FROM {$table} WHERE Key_name = '{$indexName}'");

        if ($query->num_rows() == 0) {
            $this->db->query("CREATE INDEX {$indexName} ON {$table} ({$columnsStr})");
        }
    }
}