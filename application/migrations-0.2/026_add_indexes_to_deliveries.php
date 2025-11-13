<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_deliveries extends CI_Migration
{
    public function up()
    {
        
        // Add indexes 
        $this->db->query("ALTER TABLE deliveries ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE deliveries ADD INDEX idx_client_id (client_id)");
        $this->db->query("ALTER TABLE deliveries ADD INDEX idx_client_order (client_order)");
        $this->db->query("ALTER TABLE deliveries ADD INDEX idx_agent_id (agent_id)");
        $this->db->query("ALTER TABLE deliveries ADD INDEX idx_assign_id (assign_id)");
        $this->db->query("ALTER TABLE deliveries ADD INDEX idx_datetime (datetime)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE deliveries DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE deliveries DROP INDEX idx_client_id");  
        $this->db->query("ALTER TABLE deliveries DROP INDEX idx_client_order");  
        $this->db->query("ALTER TABLE deliveries DROP INDEX idx_agent_id");
        $this->db->query("ALTER TABLE deliveries DROP INDEX idx_assign_id");
        $this->db->query("ALTER TABLE deliveries DROP INDEX idx_datetime");  
    }
}
