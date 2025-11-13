<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_barcode_manage extends CI_Migration
{
    public function up()
    {
        // Add indexes 
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_product_id (product_id)");
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_cycle_id (cycle_id)");
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_created_datetime (created_datetime)");
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_transfer_id (transfer_id)");
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_delivery_id (delivery_id)");
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_order_id (order_id)"); 
        $this->db->query("ALTER TABLE barcode_manage ADD INDEX idx_stock_id (stock_id)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_product_id");  
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_cycle_id");
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_created_datetime");  
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_transfer_id");  
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_delivery_id");  
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_order_id");   
        $this->db->query("ALTER TABLE barcode_manage DROP INDEX idx_stock_id");  
    }
}
