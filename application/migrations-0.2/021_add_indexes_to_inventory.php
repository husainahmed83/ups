<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_inventory extends CI_Migration
{
    public function up()
    {
        // Add indexes 
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_product_id (product_id)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_inn (inn)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_out_inv (out_inv)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_transfer_id (transfer_id)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_delivery_id (delivery_id)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_order_id (order_id)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_return_id (return_id)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_user_id (user_id)");
        $this->db->query("ALTER TABLE inventory ADD INDEX idx_stock_id (stock_id)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_product_id");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_inn");
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_out_inv");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_transfer_id");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_delivery_id");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_order_id");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_return_id");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_user_id");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_return_id");  
        $this->db->query("ALTER TABLE inventory DROP INDEX idx_stock_id");  
    }
}
