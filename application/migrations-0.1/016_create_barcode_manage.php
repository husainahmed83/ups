<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_Barcode_Manage extends CI_Migration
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
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => NULL
            ],
            'deliveryId' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => NULL
            ],
            'selected_barcode_counting' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => FALSE
            ],
            
        ]);

        $this->dbforge->add_key('id', TRUE); // Primary Key
        $this->dbforge->create_table('barcode_manage', TRUE); // Create Table
    }

    public function down()
    {
        $this->dbforge->drop_table('barcode_manage');
    }
}
