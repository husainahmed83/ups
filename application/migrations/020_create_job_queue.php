<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_job_queue extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('job_queue')) { // ✅ Prevent duplicate creation
            $this->dbforge->add_field([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'job_type' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE],
                'payload' => ['type' => 'TEXT', 'null' => TRUE],
                'status' => [
                    'type'       => "ENUM('pending', 'processing', 'done', 'failed')",
                    'null'       => FALSE,
                    'default'    => 'pending'
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => TRUE], // ✅ TIMESTAMP supports CURRENT_TIMESTAMP
                'updated_at' => ['type' => 'DATETIME', 'null' => TRUE], // ✅ TIMESTAMP supports CURRENT_TIMESTAMP
            ]);

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('job_queue');
        }
    }

    public function down()
    {
        $this->dbforge->drop_table('job_queue'); 
    }
}
 