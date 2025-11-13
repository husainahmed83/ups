<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_status_in_user_types extends CI_Migration {

    public function up()
    {
        // Add the 'status' column if it doesn't exist
        if (!$this->db->field_exists('status', 'user_types')) {
            $fields = array(
                'status' => array(
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 1,
                    'comment'    => '1-active, 0-inactive'
                )
            );
            $this->dbforge->add_column('user_types', $fields);
        }

        // One-time update queries
        $this->db->query("UPDATE `user_types` SET `user_type` = 'Team Leader' WHERE `id` = 6");
        $this->db->query("UPDATE `user_types` SET `user_type` = 'Supervisor' WHERE `id` = 2");
        $this->db->query("UPDATE `user_types` SET `status` = '0' WHERE `id` = 9");
        $this->db->query("UPDATE `user_types` SET `status` = '0' WHERE `id` = 8");
        $this->db->query("UPDATE `user_types` SET `user_type` = 'Logistics Agent' WHERE `id` = 7");
    }

    public function down()
    {
        if ($this->db->field_exists('status', 'user_types')) {
            $this->dbforge->drop_column('user_types', 'status');
        }

        // Optional: rollback the updates if needed (usually not done for data updates)
        // But you can add reverse updates here if required.
    }
}
