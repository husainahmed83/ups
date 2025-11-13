<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_fields_to_user_types extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('user_types')) {

            if (!$this->db->field_exists('is_custom_role', 'user_types')) {
                $this->dbforge->add_column('user_types', [
                    'is_custom_role' => [
                        'type' => 'TINYINT',
                        'null' => TRUE,
                    ],
                ]);
            }

            if (!$this->db->field_exists('role_permissions', 'user_types')) {
                $this->dbforge->add_column('user_types', [
                    'role_permissions' => [
                        'type' => 'LONGTEXT',
                        'null' => TRUE,
                    ],
                ]);
            }

            if (!$this->db->field_exists('warehouse_id', 'user_types')) {
                $this->dbforge->add_column('user_types', [
                    'warehouse_id' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'null'       => TRUE,
                        'default'    => NULL
                    ], 
                ]);
            }

            if (!$this->db->field_exists('created_by', 'user_types')) {
                $this->dbforge->add_column('user_types', [
                    'created_by' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'null'       => TRUE,
                        'default'    => NULL
                    ], 
                ]);
            }
 
            if (!$this->db->field_exists('created_at', 'user_types')) {
                $this->dbforge->add_column('user_types', [
                    'created_at' => [
                         'type' => 'DATETIME',
                         'null' => TRUE  
                    ],
                ]);
            }
        }
   
    }

    public function down()
    {
        if ($this->db->table_exists('user_types')) {
            if ($this->db->field_exists('is_custom_role', 'user_types')) {
                $this->dbforge->drop_column('user_types', 'is_custom_role');
            }
        }
    }
}
