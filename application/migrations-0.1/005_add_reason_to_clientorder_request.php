<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_reason_to_clientorder_request extends CI_Migration
{

    public function up()
    {
        if (!$this->db->field_exists('reason', 'clientorder_request')) {
            $fields = [
                'reason' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                    'default'    => NULL
                ]
            ];
        }

        if (!$this->db->field_exists('created_datetime', 'clientorder_request')) {
            $fields =  $fields1 = [
                'created_datetime' => [
                'type' => 'DATETIME',
                'null' => TRUE
              ]
           ];
        }

         if (!$this->db->field_exists('reason', 'clientorders')) {
            $fields1 = [
                'reason' => [
                    'type'       => 'TEXT', 
                    'null'       => TRUE,
                    'default'    => NULL
                ]
            ];
        }

        // Add the column
        if (!empty($fields)) {
            $this->dbforge->add_column('clientorder_request', $fields);
        }

        // Add the column
        if (!empty($fields1)) {
            $this->dbforge->add_column('clientorders', $fields1);
        }
      
    }

    public function down()
    {
        // Remove the column
        $this->dbforge->drop_column('clientorder_request', 'reason');
    }
}
