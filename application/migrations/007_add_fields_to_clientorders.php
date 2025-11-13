<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_fields_to_clientorders extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('clientorders')) {

            if (!$this->db->field_exists('created_by', 'clientorders')) {
                $this->dbforge->add_column('clientorders', [
                    'created_by' => [
                        'type' => 'INT',
                        'null' => TRUE,
                    ],
                ]);
            }
  
        }

        if ($this->db->table_exists('users')) {

            if (!$this->db->field_exists('created_by', 'users')) {
                $this->dbforge->add_column('users', [
                    'created_by' => [
                        'type' => 'INT',
                        'null' => TRUE,
                    ],
                ]);
            }
  
        } 
          
        if ($this->db->table_exists('clientorders')) {

            if (!$this->db->field_exists('request_updated_by', 'clientorders')) {
                $this->dbforge->add_column('clientorders', [
                    'request_updated_by' => [
                        'type' => 'INT',
                        'null' => TRUE,
                    ],
                ]);
            }
  
        }
    
    }

    public function down()
    {
        if ($this->db->table_exists('clientorders')) {
            if ($this->db->field_exists('created_by', 'clientorders')) {
                $this->dbforge->drop_column('clientorders', 'created_by');
            }
        }
 
    }
}
