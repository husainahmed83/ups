<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_orders extends CI_Migration
{
    public function up()
    {
      
        // Add indexes 
        $this->db->query("ALTER TABLE orders ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE orders ADD INDEX idx_supplier_id (supplier_id)");
        $this->db->query("ALTER TABLE orders ADD INDEX idx_agent_id (agent_id)");
        $this->db->query("ALTER TABLE orders ADD INDEX idx_datetime (datetime)"); 
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE orders DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE orders DROP INDEX idx_supplier_id");  
        $this->db->query("ALTER TABLE orders DROP INDEX idx_agent_id");
        $this->db->query("ALTER TABLE orders DROP INDEX idx_datetime"); 
    }
}
