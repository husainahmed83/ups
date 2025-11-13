<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_custom_fields_clientorders extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('clientorders')) {
  
            if (!$this->db->field_exists('custom_inputs', 'clientorders')) {
                $this->dbforge->add_column('clientorders', [
                    'custom_inputs' => [
                        'type' => 'LONGTEXT',
                        'null' => TRUE,
                    ],
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->table_exists('clientorders')) {
            if ($this->db->field_exists('custom_inputs', 'clientorders')) {
                $this->dbforge->drop_column('clientorders', 'custom_inputs');
            }
        }
    }
}
