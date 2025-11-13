<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_dimensions extends CI_Migration
{
    public function up()
    {
        // Add indexes 
        $this->db->query("ALTER TABLE dimensions ADD INDEX idx_product_id (product_id)");
        $this->db->query("ALTER TABLE dimensions ADD INDEX idx_length_pr (length_pr)");
        $this->db->query("ALTER TABLE dimensions ADD INDEX idx_width_pr (width_pr)");
        $this->db->query("ALTER TABLE dimensions ADD INDEX idx_height_pr (height_pr)");
        $this->db->query("ALTER TABLE dimensions ADD INDEX idx_weight_pr (weight_pr)");
        $this->db->query("ALTER TABLE dimensions ADD INDEX idx_units_pr (units_pr)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE dimensions DROP INDEX idx_length_pr");
        $this->db->query("ALTER TABLE dimensions DROP INDEX idx_product_id");  
        $this->db->query("ALTER TABLE dimensions DROP INDEX idx_width_pr");  
        $this->db->query("ALTER TABLE dimensions DROP INDEX idx_height_pr");  
        $this->db->query("ALTER TABLE dimensions DROP INDEX idx_weight_pr");  
        $this->db->query("ALTER TABLE dimensions DROP INDEX idx_units_pr");  
    }
}
