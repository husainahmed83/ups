<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_Image_upload_queue extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('image_upload_queue')) { // ✅ Prevent duplicate creation
            $this->dbforge->add_field([
                'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'image'        => ['type' => 'TEXT', 'null' => TRUE],
                'created_at'   => ['type' => 'DATETIME', 'null' => TRUE], // ✅ TIMESTAMP supports CURRENT_TIMESTAMP
            ]);

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('image_upload_queue');
        }
    }

    public function down()
    {
        $this->dbforge->drop_table('image_upload_queue');
    }
}
