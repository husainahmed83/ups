<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_stock_cycle_count extends CI_Migration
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
            'assign_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ],
            'cycle_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => FALSE
            ],
            'date' => [
                'type' => 'DATE',
                'null' => FALSE
            ],
            'status' => [
                'type'       => "ENUM('pending', 'ok')",
                'null'       => FALSE,
                'default'    => 'pending'
            ],
            'warehouse_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ],
            'agent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ],
            'created_datetime' => [
                'type' => 'DATETIME',
                'null' => TRUE 
            ]
        ]);

        $this->dbforge->add_key('id', TRUE); // Primary Key
        $this->dbforge->create_table('stock_cycle_count', TRUE); // Create Table
    }

    public function down()
    {
        $this->dbforge->drop_table('stock_cycle_count');
    }
}
