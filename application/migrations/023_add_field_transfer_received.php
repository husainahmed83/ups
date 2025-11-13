<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_field_transfer_received extends CI_Migration
{
    public function up()
    {
        // Add new column for 'product_id' if it doesn't exist
        if (!$this->db->field_exists('new_product_id', 'transfer_received')) {
            $fields = [
                'new_product_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 11,
                    'null'       => TRUE,
                    'default'    => NULL
                ],
            ];
            $this->dbforge->add_column('transfer_received', $fields);
        }
    }

    public function down()
    {
        // Remove 'new_product_id' column if it exists
        if ($this->db->field_exists('new_product_id', 'transfer_received')) {
            $this->dbforge->drop_column('transfer_received', 'new_product_id');
        }
    }
}
