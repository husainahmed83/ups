<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_addstock_request extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field([
            'request_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => TRUE,
                'auto_increment' => TRUE
            ],
            'assign_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE 
            ],
            'barcode' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => FALSE
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => TRUE,
                'null'       => FALSE
            ],
            'date' => [
                'type' => 'DATE',
                'null' => FALSE
            ],
            'warehouse_id' => [
                'type'       => 'INT',  
                'constraint' => 20,
                'unsigned'   => TRUE,
                'null'       => FALSE
            ],
            'current_stock' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => TRUE,
                'null'       => FALSE
            ],
            'reference' => [
                'type'       => 'VARCHAR',
                'constraint' => 155,
                'null'       => FALSE
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => TRUE,
                'null'       => FALSE
            ],
            'required_volume'  => [
                'type'       => 'FLOAT', 
                'null'       => FALSE,
                'default'    => 0
            ],
            'required_shelves' => [
                'type'       => 'FLOAT', 
                'null'       => FALSE,
                'default'    => 0
            ],
            'occupancy_details' => [
                'type' => 'TEXT',
                'null' => FALSE
            ],
            'status' => [
                'type'       => "ENUM('pending', 'saved', 'hold', 'cancelled')",
                'null'       => FALSE,
                'default'    => 'pending'
            ],
           'created_datetime' => [
                'type' => 'DATETIME',
                'null' => TRUE 
            ]

        ]);

        $this->dbforge->add_key('request_id', TRUE); // Primary Key
        $this->dbforge->create_table('addstock_request', TRUE); // Create Table
    }

    public function down()
    {
        $this->dbforge->drop_table('addstock_request', TRUE);
    }
}
