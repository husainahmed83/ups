<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_product_custom_fields extends CI_Migration
{
    public function up()
    {
        if ($this->db->table_exists('products')) {
  
            if (!$this->db->field_exists('custom_inputs', 'products')) {
                $this->dbforge->add_column('products', [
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
        if ($this->db->table_exists('products')) {
            if ($this->db->field_exists('custom_inputs', 'products')) {
                $this->dbforge->drop_column('products', 'custom_inputs');
            }
           
        }
    }
}
