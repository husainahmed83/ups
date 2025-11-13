<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_warehouse_id_in_suppliers extends CI_Migration {

    public function up()
    {
  
        if (!$this->db->field_exists('warehouse_id', 'suppliers')) {
            $fields = array(
                'warehouse_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE 
                )
            );
            $this->dbforge->add_column('suppliers', $fields);
        }

        if (!$this->db->field_exists('created_datetime', 'suppliers')) {
            $fields = [
                'created_datetime' => [
                'type' => 'DATETIME',
                'null' => TRUE
              ]
           ];
        }
        // Add the column
        if (!empty($fields)) 
        {
            $this->dbforge->add_column('suppliers', $fields);
        }
    }

    public function down()
    {
        if ($this->db->field_exists('warehouse_id', 'suppliers')) {
            $this->dbforge->drop_column('suppliers', 'warehouse_id');
        }
    }
}
