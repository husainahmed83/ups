<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_users extends CI_Migration
{
    public function up()
    {
     
        // Add indexes 
        $this->db->query("ALTER TABLE users ADD INDEX idx_warehouse_id (warehouse_id)"); 
        $this->db->query("ALTER TABLE users ADD INDEX idx_email (email)");
        $this->db->query("ALTER TABLE users ADD INDEX idx_user_type (user_type)");
        $this->db->query("ALTER TABLE users ADD INDEX idx_registerDate (registerDate)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE users DROP INDEX idx_warehouse_id");  
        $this->db->query("ALTER TABLE users DROP INDEX idx_email");
        $this->db->query("ALTER TABLE users DROP INDEX idx_user_type");
        $this->db->query("ALTER TABLE users DROP INDEX idx_registerDate");  
    }
}
