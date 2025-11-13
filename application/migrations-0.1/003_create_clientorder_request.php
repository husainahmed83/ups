<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_clientorder_request extends CI_Migration
{

    public function up()
    {
        $this->dbforge->add_field([
            'order_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => TRUE,
                'auto_increment' => TRUE
            ],
            'order_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => FALSE
            ],
            'order_date' => [
                'type' => 'DATE',
                'null' => FALSE
            ],
            'datetime' => [
                'type' => 'DATE',
                'null' => FALSE
            ],
            'client_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => FALSE
            ],
            'warehouse_id' => [
                'type'       => 'BIGINT',
                'null'       => FALSE
            ],
            'limited_period' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => FALSE,
                'default'    => 0
            ],
            'delivery_limit' => [
                'type'    => 'DATE',
                'null'    => TRUE,
                'default' => NULL
            ],
            'agent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => FALSE
            ],
            'products_details' => [
                'type' => 'TEXT',
                'null' => FALSE
            ],
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => FALSE
            ],
            'address' => [
                'type' => 'TEXT',
                'null' => FALSE
            ],
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => TRUE,
                'default'    => NULL
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => FALSE
            ],
            'pincode' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => FALSE
            ],
            'description' => [
                'type'    => 'VARCHAR',
                'constraint' => 255,
                'null'    => TRUE,
                'default' => NULL
            ],
            'city' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => FALSE
            ],
            'state' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => FALSE
            ],
            'country' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => FALSE
            ],
            'status' => [
                'type'       => "ENUM('pending', 'accepted', 'rejected', 'cancelled')",
                'null'       => FALSE,
                'default'    => 'pending'
            ]
        ]);

        $this->dbforge->add_key('order_id', TRUE); // Primary Key
        $this->dbforge->create_table('clientorder_request', TRUE); // Create Table
    }

    public function down()
    {
        $this->dbforge->drop_table('clientorder_request');
    }
}
