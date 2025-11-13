<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Modify_status_column extends CI_Migration
{
    public function up()
    {
        // Modify the 'status' column to use ENUM values correctly
        $sql = "ALTER TABLE `addstock_request` 
                 CHANGE `status` `status` ENUM('requested','assigned','stocked','cancelled') 
                 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci 
                 NOT NULL DEFAULT 'requested';";
        $this->db->query($sql);

        // Check if 'inventory_tmp_id' exists before modifying it
        if ($this->db->field_exists('inventory_tmp_id', 'addstock_request')) {
            $this->dbforge->drop_column('addstock_request', 'inventory_tmp_id');
        }

        // Add the new 'inventory_tmp_id' column
        $fields = [
            'inventory_tmp_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE
            ]
        ];
        $this->dbforge->add_column('addstock_request', $fields);
    }

    public function down()
    {
        // Revert 'status' column to its previous ENUM values
        $sql = "ALTER TABLE `addstock_request` 
                CHANGE `status` `status` ENUM('pending', 'saved', 'hold', 'cancelled') 
                CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci 
                NOT NULL DEFAULT 'pending';";
        $this->db->query($sql);

        // Check if 'inventory_tmp_id' exists before dropping it
        if ($this->db->field_exists('inventory_tmp_id', 'addstock_request')) {
            $this->dbforge->drop_column('addstock_request', 'inventory_tmp_id');
        }
    }
}
