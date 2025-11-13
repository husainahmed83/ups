<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_warehouse_id_to_users extends CI_Migration {

    public function up()
    {
  
        if (!$this->db->field_exists('warehouse_id', 'users')) {
            $fields = array(
                'warehouse_id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'after' => 'id'
                )
            );
            $this->dbforge->add_column('users', $fields);
        }
    }

    public function down()
    {
       
        if ($this->db->field_exists('warehouse_id', 'users')) {
            $this->dbforge->drop_column('users', 'warehouse_id');
        }
    }
}
