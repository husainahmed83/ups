<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Make_sku_unique_per_warehouse_and_client extends CI_Migration
{
    public function up()
    {
        // Drop existing unique indexes that conflict (if they exist)
        $existing_unique_indexes = $this->db->query("SHOW INDEX FROM products WHERE Non_unique = 0")->result();
        $unique_index_names = array_map(function($idx) { return $idx->Key_name; }, $existing_unique_indexes);

        if (in_array('unique_sku_part_number', $unique_index_names)) {
            $this->db->query("ALTER TABLE products DROP INDEX unique_sku_part_number");
        }
        if (in_array('unique_sku_per_wh', $unique_index_names)) {
            $this->db->query("ALTER TABLE products DROP INDEX unique_sku_per_wh");
        }

        // Add composite unique index on (warehouse_id, client_id, sku_part_number)
        $this->db->query("ALTER TABLE products ADD UNIQUE KEY unique_sku_per_wh_client (warehouse_id, client_id, sku_part_number)");
    }

    public function down()
    {
        // Drop new composite and restore previous per-warehouse unique
        // Drop only if exists
        $existing_unique_indexes = $this->db->query("SHOW INDEX FROM products WHERE Non_unique = 0")->result();
        $unique_index_names = array_map(function($idx) { return $idx->Key_name; }, $existing_unique_indexes);

        if (in_array('unique_sku_per_wh_client', $unique_index_names)) {
            $this->db->query("ALTER TABLE products DROP INDEX unique_sku_per_wh_client");
        }
        if (!in_array('unique_sku_per_wh', $unique_index_names)) {
            $this->db->query("ALTER TABLE products ADD UNIQUE KEY unique_sku_per_wh (warehouse_id, sku_part_number)");
        }
    }
}


