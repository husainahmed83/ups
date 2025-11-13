<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_returns extends CI_Migration
{
    public function up()
    {
        // Add indexes  
        $this->db->query("ALTER TABLE returns ADD INDEX idx_delivery_id (delivery_id)");
        $this->db->query("ALTER TABLE returns ADD INDEX idx_transfer_id (transfer_id)");  
        $this->db->query("ALTER TABLE returns ADD INDEX idx_from_warehouse (from_warehouse)");  
        $this->db->query("ALTER TABLE returns ADD INDEX idx_from_client (from_client)");  
        $this->db->query("ALTER TABLE returns ADD INDEX idx_to_warehouse (to_warehouse)");  
        $this->db->query("ALTER TABLE returns ADD INDEX idx_agent_id (agent_id)");  
    }

    public function down()
    {
        // Drop indexes 
        $this->db->query("ALTER TABLE returns DROP INDEX idx_delivery_id");  
        $this->db->query("ALTER TABLE returns DROP INDEX idx_transfer_id"); 
        $this->db->query("ALTER TABLE returns DROP INDEX idx_from_warehouse"); 
        $this->db->query("ALTER TABLE returns DROP INDEX idx_from_client");  
        $this->db->query("ALTER TABLE returns DROP INDEX idx_to_warehouse"); 
        $this->db->query("ALTER TABLE returns DROP INDEX idx_agent_id"); 
    }
    
}
