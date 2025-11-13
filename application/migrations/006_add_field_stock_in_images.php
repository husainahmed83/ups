<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_field_Stock_In_Images extends CI_Migration
{
    public function up()
    {
        // Add 'product_id' column if it doesn't exist
        if (!$this->db->field_exists('product_id', 'stock_in_images')) {
            $fields = [
                'product_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 11,
                    'null'       => TRUE,
                    'default'    => NULL
                ],
            ];
            $this->dbforge->add_column('stock_in_images', $fields);
        }
    }

    public function down()
    {
        // Remove 'product_id' column if it exists
        if ($this->db->field_exists('product_id', 'stock_in_images')) {
            $this->dbforge->drop_column('stock_in_images', 'product_id');
        }
    }
}
