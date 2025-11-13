<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_transfer_received extends CI_Migration
{
    
    public function up()
    {
        // Add indexes 
        $this->db->query("ALTER TABLE transfer_received ADD INDEX idx_from_warehouse (from_warehouse)");
        $this->db->query("ALTER TABLE transfer_received ADD INDEX idx_to_warehouse (to_warehouse)");
        $this->db->query("ALTER TABLE transfer_received ADD INDEX idx_agent_id (agent_id)");
        $this->db->query("ALTER TABLE transfer_received ADD INDEX idx_transfer_id (transfer_id)"); 
        $this->db->query("ALTER TABLE transfer_received ADD INDEX idx_product_id (product_id)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE transfer_received DROP INDEX idx_from_warehouse"); 
        $this->db->query("ALTER TABLE transfer_received DROP INDEX idx_to_warehouse");  
        $this->db->query("ALTER TABLE transfer_received DROP INDEX idx_agent_id");
        $this->db->query("ALTER TABLE transfer_received DROP INDEX idx_transfer_id"); 
        $this->db->query("ALTER TABLE transfer_received DROP INDEX idx_product_id");  
    }
}
  