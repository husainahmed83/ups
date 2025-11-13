<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_status_in_module_tasks extends CI_Migration
{

    public function up()
    {
        // Add the 'status' column if it doesn't exist
        if (!$this->db->field_exists('status', 'module_tasks')) {
            $fields = array(
                'status' => array(
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 1,
                    'comment'    => '1-active, 0-inactive'
                )
            );
            $this->dbforge->add_column('module_tasks', $fields);
        }
       
           $this->db->query("UPDATE `module_tasks` SET `module_id` = '6' WHERE `module_tasks`.`id` = 80");
    }

    public function down()
    {
        if ($this->db->field_exists('status', 'module_tasks')) {
            $this->dbforge->drop_column('module_tasks', 'status');
        }

        // Optional: rollback the updates if needed (usually not done for data updates)
        // But you can add reverse updates here if required.
    }
}
