<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_fields_to_return_details extends CI_Migration
{
    protected $fields_to_add = [
        'category_id' => [
            'type'       => 'INT',
            'constraint' => 11,
            'null'       => TRUE,
            'default'    => NULL,
        ],
        'sub_category_id' => [
            'type'       => 'INT',
            'constraint' => 11,
            'null'       => TRUE,
            'default'    => NULL,
        ],
        'department_id' => [
            'type'       => 'INT',
            'constraint' => 11,
            'null'       => TRUE,
            'default'    => NULL,
        ],
        'total_qty' => [
            'type'       => 'INT',
            'constraint' => 11,
            'null'       => TRUE,
            'default'    => NULL,
        ],
        'delivery_id' => [
            'type'       => 'BIGINT',
            'constraint' => 11,
            'null'       => TRUE,
            'default'    => NULL,
        ],
        'transfer_id' => [
            'type'       => 'BIGINT',
            'constraint' => 11,
            'null'       => TRUE,
            'default'    => NULL,
        ],
         'status' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 1,
                    'comment'    => '1-requested, 2-rejected, 3-stocked'
         ],
    ];
 
    public function up()
    {
        if ($this->db->table_exists('return_details')) {
            foreach ($this->fields_to_add as $field => $definition) {
                if (!$this->db->field_exists($field, 'return_details')) {
                    $this->dbforge->add_column('return_details', [$field => $definition]);
                }
            }
        }
    }

    public function down()
    {
        if ($this->db->table_exists('return_details')) {
            foreach (array_keys($this->fields_to_add) as $field) {
                if ($this->db->field_exists($field, 'return_details')) {
                    $this->dbforge->drop_column('return_details', $field);
                }
            }
        }
    }
}
