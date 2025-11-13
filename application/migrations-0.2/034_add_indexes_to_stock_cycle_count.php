<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_stock_cycle_count extends CI_Migration
{
    public function up()
    {
        
        // Add indexes 
        $this->db->query("ALTER TABLE stock_cycle_count ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE stock_cycle_count ADD INDEX idx_assign_id (assign_id)");
        $this->db->query("ALTER TABLE stock_cycle_count ADD INDEX idx_agent_id (agent_id)"); 
        $this->db->query("ALTER TABLE stock_cycle_count ADD INDEX idx_created_datetime (created_datetime)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE stock_cycle_count DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE stock_cycle_count DROP INDEX idx_assign_id");  
        $this->db->query("ALTER TABLE stock_cycle_count DROP INDEX idx_agent_id"); 
        $this->db->query("ALTER TABLE stock_cycle_count DROP INDEX idx_created_datetime");  
    }
}
