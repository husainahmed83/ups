<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_stock_cycle_count_details extends CI_Migration
{
    public function up()
    {
        
        // Add indexes  
        $this->db->query("ALTER TABLE stock_cycle_count_details ADD INDEX idx_cycle_id (cycle_id)");
        $this->db->query("ALTER TABLE stock_cycle_count_details ADD INDEX idx_product_id (product_id)"); 
        $this->db->query("ALTER TABLE stock_cycle_count_details ADD INDEX idx_created_datetime (created_datetime)");
    }

    public function down()
    {
        // Drop indexes 
        $this->db->query("ALTER TABLE stock_cycle_count_details DROP INDEX idx_cycle_id");  
        $this->db->query("ALTER TABLE stock_cycle_count_details DROP INDEX idx_product_id"); 
        $this->db->query("ALTER TABLE stock_cycle_count_details DROP INDEX idx_created_datetime");  
    }
}
