<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_Image_upload_queue extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('image_upload_queue')) { // ✅ Prevent duplicate creation
            $this->dbforge->add_field([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'image' => ['type' => 'TEXT', 'null' => TRUE],
                'created_at' => ['type' => 'DATETIME', 'null' => TRUE], // ✅ TIMESTAMP supports CURRENT_TIMESTAMP
            ]);

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('image_upload_queue');
        }
  
        if (!$this->db->table_exists('zip_queue')) { // ✅ Prevent duplicate creation
            $this->dbforge->add_field([
                'id' => ['type' => 'BIGINT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'zip_path' => ['type' => 'TEXT', 'null' => TRUE],
                'original_filename' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE],
                'status' => [
                    'type'       => "ENUM('pending', 'processing', 'done', 'failed')",
                    'null'       => FALSE,
                    'default'    => 'pending'
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => TRUE], // ✅ TIMESTAMP supports CURRENT_TIMESTAMP
            ]);

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('zip_queue');
        }
 
        if (!$this->db->table_exists('image_queue')) { // ✅ Prevent duplicate creation
            $this->dbforge->add_field([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'file_path' => ['type' => 'TEXT', 'null' => TRUE],
                'original_name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE],
                'status' => [
                    'type'       => "ENUM('pending', 'processing', 'done', 'failed')",
                    'null'       => FALSE,
                    'default'    => 'pending'
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => TRUE], // ✅ TIMESTAMP supports CURRENT_TIMESTAMP
            ]);

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('image_queue');
        }
    }

    public function down()
    {
        $this->dbforge->drop_table('image_upload_queue');
        $this->dbforge->drop_table('zip_queue');
        $this->dbforge->drop_table('image_queue');
    }
}
