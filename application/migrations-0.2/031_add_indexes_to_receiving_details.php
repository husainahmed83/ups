<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_receiving_details extends CI_Migration
{
    public function up()
    {
        // Add indexes 
        $this->db->query("ALTER TABLE receiving_details ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE receiving_details ADD INDEX idx_rc_id (rc_id)");
        $this->db->query("ALTER TABLE receiving_details ADD INDEX idx_order_id (order_id)");
        $this->db->query("ALTER TABLE receiving_details ADD INDEX idx_lpo_id (lpo_id)");
        $this->db->query("ALTER TABLE receiving_details ADD INDEX idx_product_id (product_id)");
        $this->db->query("ALTER TABLE receiving_details ADD INDEX idx_agent_id (agent_id)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE receiving_details DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE receiving_details DROP INDEX idx_rc_id");  
        $this->db->query("ALTER TABLE receiving_details DROP INDEX idx_order_id");
        $this->db->query("ALTER TABLE receiving_details DROP INDEX idx_lpo_id");
        $this->db->query("ALTER TABLE receiving_details DROP INDEX idx_product_id");  
        $this->db->query("ALTER TABLE receiving_details DROP INDEX idx_agent_id");  
    }
}
