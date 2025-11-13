<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_supplier_product extends CI_Migration
{
    public function up()
    {
       
        // Add indexes 
        $this->db->query("ALTER TABLE supplier_product ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE supplier_product ADD INDEX idx_supplier_id (supplier_id)");
        $this->db->query("ALTER TABLE supplier_product ADD INDEX idx_category_id (category_id)"); 
        $this->db->query("ALTER TABLE supplier_product ADD INDEX idx_sub_category_id (sub_category_id)"); 
        $this->db->query("ALTER TABLE supplier_product ADD INDEX idx_unit_id (unit_id)"); 
        $this->db->query("ALTER TABLE supplier_product ADD INDEX idx_client_id (client_id)"); 
        $this->db->query("ALTER TABLE supplier_product ADD INDEX idx_created_datetime (created_datetime)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE supplier_product DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE supplier_product DROP INDEX idx_supplier_id");  
        $this->db->query("ALTER TABLE supplier_product DROP INDEX idx_category_id"); 
        $this->db->query("ALTER TABLE supplier_product DROP INDEX idx_sub_category_id"); 
        $this->db->query("ALTER TABLE supplier_product DROP INDEX idx_unit_id"); 
        $this->db->query("ALTER TABLE supplier_product DROP INDEX idx_client_id"); 

        $this->db->query("ALTER TABLE supplier_product DROP INDEX idx_created_datetime");  
    }
}
