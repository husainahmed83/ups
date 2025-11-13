<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_receivings extends CI_Migration
{
    public function up()
    {
        
        // Add indexes 
        $this->db->query("ALTER TABLE receivings ADD INDEX idx_warehouse_id (warehouse_id)");
        $this->db->query("ALTER TABLE receivings ADD INDEX idx_supplier_id (supplier_id)");
        $this->db->query("ALTER TABLE receivings ADD INDEX idx_po_id (po_id)");
        $this->db->query("ALTER TABLE receivings ADD INDEX idx_lpo_id (lpo_id)");
        $this->db->query("ALTER TABLE receivings ADD INDEX idx_agent_id (agent_id)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE receivings DROP INDEX idx_warehouse_id"); 
        $this->db->query("ALTER TABLE receivings DROP INDEX idx_supplier_id");  
        $this->db->query("ALTER TABLE receivings DROP INDEX idx_po_id");
        $this->db->query("ALTER TABLE receivings DROP INDEX idx_lpo_id");
        $this->db->query("ALTER TABLE receivings DROP INDEX idx_agent_id");  
    }
}
