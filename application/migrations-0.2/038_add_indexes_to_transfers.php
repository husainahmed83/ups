<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_transfers extends CI_Migration
{
    public function up()
    {
        // Add indexes 
        $this->db->query("ALTER TABLE transfers ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE transfers ADD INDEX idx_destination_id (destination_id)");
        $this->db->query("ALTER TABLE transfers ADD INDEX idx_assign_id (assign_id)"); 
        $this->db->query("ALTER TABLE transfers ADD INDEX idx_agent_id (agent_id)");
        $this->db->query("ALTER TABLE transfers ADD INDEX idx_approval_endside (approval_endside)");
        $this->db->query("ALTER TABLE transfers ADD INDEX idx_assign_id_endside (assign_id_endside)");
        $this->db->query("ALTER TABLE transfers ADD INDEX idx_datetime (datetime)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE transfers DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE transfers DROP INDEX idx_destination_id"); 
        $this->db->query("ALTER TABLE transfers DROP INDEX idx_assign_id"); 
        $this->db->query("ALTER TABLE transfers DROP INDEX idx_agent_id");
        $this->db->query("ALTER TABLE transfers DROP INDEX idx_approval_endside");  
        $this->db->query("ALTER TABLE transfers DROP INDEX idx_assign_id_endside");  
        $this->db->query("ALTER TABLE transfers DROP INDEX idx_datetime");    
    }
}
