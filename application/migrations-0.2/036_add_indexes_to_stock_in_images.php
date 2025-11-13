<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_stock_in_images extends CI_Migration
{
    public function up()
    {
        
        // Add indexes 
        $this->db->query("ALTER TABLE stock_in_images ADD INDEX idx_inventory_id (inventory_id)");
        $this->db->query("ALTER TABLE stock_in_images ADD INDEX idx_request_id (request_id)");
        $this->db->query("ALTER TABLE stock_in_images ADD INDEX idx_created_at (created_at)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE stock_in_images DROP INDEX idx_inventory_id"); 
        $this->db->query("ALTER TABLE stock_in_images DROP INDEX idx_request_id");          
        $this->db->query("ALTER TABLE stock_in_images DROP INDEX idx_created_at");  
    }
}
