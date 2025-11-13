<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_delivery_details extends CI_Migration
{
    public function up()
    { 
        // remove unwanted fields - barcode
        
        $columns = ['volume', 'weight', 'barcode'];
        $table   = 'delivery_details';

        foreach ($columns as $column) {
            $exists = $this->db->query("
                SELECT COUNT(*) as count 
                FROM INFORMATION_SCHEMA.COLUMNS 
                WHERE TABLE_NAME  = '{$table}' 
                AND COLUMN_NAME   = '{$column}'
                AND TABLE_SCHEMA  = DATABASE()
            ")->row()->count;

            if ($exists > 0) {
                $this->db->query("ALTER TABLE {$table} DROP COLUMN {$column}");
            }
        }
  
        // Add indexes 
        $this->db->query("ALTER TABLE delivery_details ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE delivery_details ADD INDEX idx_delivery_id (delivery_id)");
        $this->db->query("ALTER TABLE delivery_details ADD INDEX idx_product_id (product_id)"); 
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE delivery_details DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE delivery_details DROP INDEX idx_delivery_id");  
        $this->db->query("ALTER TABLE delivery_details DROP INDEX idx_product_id"); 
    }
}
