<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_fields_to_products extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('products')) {

            if (!$this->db->field_exists('created_by', 'products')) {
                $this->dbforge->add_column('products', [
                    'created_by' => [
                        'type' => 'INT',
                        'null' => TRUE,
                    ],
                ]);
            }
 
            // length
            if (!$this->db->field_exists('length_m', 'products')) {
                $this->dbforge->add_column('products', [
                    'length_m' => [
                        'type' => 'Decimal',
                        'constraint' => '10,2',
                        'null' => TRUE,
                        'default' => 0
                    ],
                ]);
            }

            // width
            if (!$this->db->field_exists('width_cm', 'products')) {
                $this->dbforge->add_column('products', [
                    'width_cm' => [
                        'type' => 'Decimal',
                        'constraint' => '10,2',
                        'null' => TRUE,
                        'default' => 0
                    ],
                ]);
            }

            // is_latest
            if (!$this->db->field_exists('is_latest', 'products')) {
                $this->dbforge->add_column('products', [
                    'is_latest' => [
                        'type' => 'TINYINT',
                        'null' => TRUE,
                        'default' => 0
                    ],
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->table_exists('products')) {
            if ($this->db->field_exists('created_by', 'products')) {
                $this->dbforge->drop_column('products', 'created_by');
                $this->dbforge->drop_column('products', 'is_latest');
            }
        }
    }
}
