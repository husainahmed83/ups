<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_barcode_counting extends CI_Migration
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
        
            'warehouse_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => NULL
            ],
            'barcode_column' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => FALSE
            ],
            'barcode_row' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE
            ]
          
        ]);

        $this->dbforge->add_key('id', TRUE); // Primary Key
        $this->dbforge->create_table('barcode_counting', TRUE); // Create Table
    }

    public function down()
    {
        $this->dbforge->drop_table('barcode_counting');
    }
}
