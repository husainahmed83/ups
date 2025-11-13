<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_stock_id_to_inventory extends CI_Migration
{

    public function up()
    {

        if (!$this->db->field_exists('stock_id', 'inventory')) {
            $fields = [
                'stock_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => TRUE, 
                ]
            ];
            $this->dbforge->add_column('inventory', $fields);
        }
    }

    public function down()
    {
        $this->dbforge->drop_column('inventory', 'stock_id');
    }
}
