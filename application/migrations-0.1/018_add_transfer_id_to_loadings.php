<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_transfer_id_to_loadings extends CI_Migration
{

    public function up()
    {

        if (!$this->db->field_exists('transfer_id', 'loadings')) {
            $fields = [
                'transfer_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => TRUE, 
                ]
            ];
            $this->dbforge->add_column('loadings', $fields);
        }
    }

    public function down()
    {
        $this->dbforge->drop_column('loadings', 'user_id');
    }
}
