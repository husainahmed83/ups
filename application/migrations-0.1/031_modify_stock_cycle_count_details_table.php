<?php  

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Modify_stock_cycle_count_details_table extends CI_Migration {

    public function up()
    {
        $fields = [];
    
        if (!$this->db->field_exists('barcode', 'stock_cycle_count_details')) {
            $fields1['barcode'] = [ 
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE, 
            ]; 
        }
        
        if ( !empty($fields1) ){ $this->dbforge->add_column('stock_cycle_count_details', $fields1); }
           
    }

    public function down()
    {
        $columns = ['barcode'];
        foreach ($columns as $column) {
            if ($this->db->field_exists($column, 'stock_cycle_count_details')) {
                 $this->dbforge->drop_column('stock_cycle_count_details', $column);
            }
        }
    }
}
