<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_stock_cycle_count_details extends CI_Migration
{

    public function up()
    {
        $this->dbforge->add_field([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => TRUE,
                'auto_increment' => TRUE
            ],
            'cycle_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => 0
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ],
            'verified_quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ],
           'status' => [
                'type'       => "ENUM('pending', 'accepted', 'rejected')",
                'null'       => FALSE,
                'default'    => 'pending'
            ],
            'created_datetime' => [
                'type' => 'DATETIME',
                'null' => TRUE 
            ]
        ]);

        $this->dbforge->add_key('id', TRUE); // Primary Key
        $this->dbforge->create_table('stock_cycle_count_details', TRUE); // Create Table
    }

    public function down()
    {
        $this->dbforge->drop_table('stock_cycle_count_details');
    }
}
