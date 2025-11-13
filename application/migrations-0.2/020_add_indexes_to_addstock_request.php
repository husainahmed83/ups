<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_addstock_request extends CI_Migration
{
    public function up()
    {

        // drop unwanted columns
        $columns = ['required_volume', 'required_shelves', 'occupancy_details'];
        $table   = 'addstock_request';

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

        $this->db->query("ALTER TABLE addstock_request ADD requested_by INT NULL DEFAULT NULL AFTER inventory_tmp_id");

        // Add indexes 
        $this->db->query("ALTER TABLE addstock_request ADD INDEX idx_assign_id (assign_id)");
        $this->db->query("ALTER TABLE addstock_request ADD INDEX idx_product_id (product_id)");
        $this->db->query("ALTER TABLE addstock_request ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE addstock_request ADD INDEX idx_stock_id (stock_id)");
        $this->db->query("ALTER TABLE addstock_request ADD INDEX idx_status (status)");
        $this->db->query("ALTER TABLE addstock_request ADD INDEX idx_created_datetime (created_datetime)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE addstock_request DROP INDEX idx_assign_id");
        $this->db->query("ALTER TABLE addstock_request DROP INDEX idx_product_id");  
        $this->db->query("ALTER TABLE addstock_request DROP INDEX idx_warehouse_id");  
        $this->db->query("ALTER TABLE addstock_request DROP INDEX idx_stock_id");  
        $this->db->query("ALTER TABLE addstock_request DROP INDEX idx_status");
        $this->db->query("ALTER TABLE addstock_request DROP INDEX idx_created_datetime");
    }
}
