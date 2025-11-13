<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_return_details extends CI_Migration
{
    public function up()
    {
        // Add indexes  
        $this->db->query("ALTER TABLE return_details ADD INDEX idx_return_id (return_id)");
        $this->db->query("ALTER TABLE return_details ADD INDEX idx_product_id (product_id)");  
        $this->db->query("ALTER TABLE return_details ADD INDEX idx_warehouse_id (warehouse_id)");  
    }

    public function down()
    {
        // Drop indexes 
        $this->db->query("ALTER TABLE return_details DROP INDEX idx_return_id");  
        $this->db->query("ALTER TABLE return_details DROP INDEX idx_product_id"); 
        $this->db->query("ALTER TABLE return_details DROP INDEX idx_warehouse_id"); 
    }
}
