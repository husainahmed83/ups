<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_products extends CI_Migration
{
    public function up()
    {
        
        $columns = ['supplier_id'];
        $table = 'products';

        foreach ($columns as $column) {
            $exists = $this->db->query("
                SELECT COUNT(*) as count 
                FROM INFORMATION_SCHEMA.COLUMNS 
                WHERE TABLE_NAME = '{$table}' 
                AND COLUMN_NAME = '{$column}'
                AND TABLE_SCHEMA = DATABASE()
            ")->row()->count;

            if ($exists > 0) {
                $this->db->query("ALTER TABLE {$table} DROP COLUMN {$column}");
            }
        }
 
        $this->db->query("ALTER TABLE products ADD INDEX idx_category_id (category_id)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_sub_category_id (sub_category_id)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_department_id (department_id)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_client_id (client_id)"); 
        $this->db->query("ALTER TABLE products ADD INDEX idx_product_barcode (product_barcode)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_sku_part_number (sku_part_number)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_po_no (po_no)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_product_name (product_name)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_status (status)");
        $this->db->query("ALTER TABLE products ADD INDEX idx_created_at (created_at)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE products DROP INDEX idx_category_id");
        $this->db->query("ALTER TABLE products DROP INDEX idx_sub_category_id");
        $this->db->query("ALTER TABLE products DROP INDEX idx_department_id");
        $this->db->query("ALTER TABLE products DROP INDEX idx_warehouse_id");
        $this->db->query("ALTER TABLE products DROP INDEX idx_client_id"); 
        $this->db->query("ALTER TABLE products DROP INDEX idx_product_barcode");
        $this->db->query("ALTER TABLE products DROP INDEX idx_sku_part_number");
        $this->db->query("ALTER TABLE products DROP INDEX idx_po_no");
        $this->db->query("ALTER TABLE products DROP INDEX idx_product_name");
        $this->db->query("ALTER TABLE products DROP INDEX idx_status");
        $this->db->query("ALTER TABLE products DROP INDEX idx_created_at");
    }
}
