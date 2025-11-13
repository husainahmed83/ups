<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_suppliers extends CI_Migration
{
    public function up()
    {
        // Add indexes 
        $this->db->query("ALTER TABLE suppliers ADD INDEX idx_warehouse_id (warehouse_id)"); 
        $this->db->query("ALTER TABLE suppliers ADD INDEX idx_email (email)"); 
        $this->db->query("ALTER TABLE suppliers ADD INDEX idx_created_datetime (created_datetime)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE suppliers DROP INDEX idx_warehouse_id");  
        $this->db->query("ALTER TABLE suppliers DROP INDEX idx_email"); 
        $this->db->query("ALTER TABLE suppliers DROP INDEX idx_created_datetime");  
    }
}
