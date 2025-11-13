<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Make_sku_unique_per_warehouse extends CI_Migration
{
    public function up()
    {
        // Check if the new composite unique index already exists
        $index_exists = $this->db->query("SHOW INDEX FROM products WHERE Key_name = 'unique_sku_per_wh'")->num_rows() > 0;
        
        if (!$index_exists) {
            // Drop any existing unique index on sku_part_number if present
            $existing_indexes = $this->db->query("SHOW INDEX FROM products WHERE Column_name = 'sku_part_number' AND Non_unique = 0")->result();
            foreach ($existing_indexes as $index) {
                if ($index->Key_name !== 'unique_sku_per_wh') {
                    $this->db->query("ALTER TABLE products DROP INDEX " . $index->Key_name);
                }
            }
            
            // Create composite unique: (warehouse_id, sku_part_number)
            $this->db->query("ALTER TABLE products ADD UNIQUE KEY unique_sku_per_wh (warehouse_id, sku_part_number)");
        }
    }

    public function down()
    {
        // Revert to single-column unique on sku_part_number
        $this->db->query("ALTER TABLE products DROP INDEX unique_sku_per_wh");
        $this->db->query("ALTER TABLE products ADD UNIQUE KEY unique_sku_part_number (sku_part_number)");
    }
}


