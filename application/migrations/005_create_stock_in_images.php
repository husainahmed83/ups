<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_Stock_In_Images extends CI_Migration
{

    public function up()
    {
        if (!$this->db->table_exists('stock_in_images')) { // ✅ Prevent duplicate creation
            $this->dbforge->add_field([
                'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'inventory_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE],
                'request_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE],
                'image'        => ['type' => 'TEXT', 'null' => TRUE],
                'created_at'   => ['type' => 'DATETIME', 'null' => TRUE], // ✅ TIMESTAMP supports CURRENT_TIMESTAMP
            ]);

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('stock_in_images');
        }
    }

    public function down()
    {
        $this->dbforge->drop_table('stock_in_images');
    }
}
