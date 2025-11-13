<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_transfer_approved extends CI_Migration
{
    public function up()
    {
       
        // Add indexes 
        $this->db->query("ALTER TABLE transfer_approved ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE transfer_approved ADD INDEX idx_destination_id (destination_id)");
        $this->db->query("ALTER TABLE transfer_approved ADD INDEX idx_transfer_id (transfer_id)"); 
        $this->db->query("ALTER TABLE transfer_approved ADD INDEX idx_agent_id (agent_id)");
        $this->db->query("ALTER TABLE transfer_approved ADD INDEX idx_product_id (product_id)");
        $this->db->query("ALTER TABLE transfer_approved ADD INDEX idx_date_approve (date_approve)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE transfer_approved DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE transfer_approved DROP INDEX idx_destination_id"); 
        $this->db->query("ALTER TABLE transfer_approved DROP INDEX idx_transfer_id"); 
        $this->db->query("ALTER TABLE transfer_approved DROP INDEX idx_agent_id");
        $this->db->query("ALTER TABLE transfer_approved DROP INDEX idx_product_id");  
        $this->db->query("ALTER TABLE transfer_approved DROP INDEX idx_date_approve");  
    }
}
