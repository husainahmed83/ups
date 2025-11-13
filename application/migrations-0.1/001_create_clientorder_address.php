<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_clientorder_address extends CI_Migration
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
            'order_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => NULL
            ],
            'client_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => NULL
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
            ]
        ]);

        $this->dbforge->add_key('id', TRUE); // Primary Key
        $this->dbforge->create_table('clientorder_address', TRUE); // Create Table
    }

    public function down()
    {
        $this->dbforge->drop_table('clientorder_address');
    }
}
