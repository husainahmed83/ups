<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_for_customer_module_tasks extends CI_Migration {

    public function up()
    {
        // Target table
        $table = 'module_tasks';

        // Start DB transaction
        $this->db->trans_start();

        // Add 'for_customer' column if it does not exist
        if (!$this->db->field_exists('for_customer', $table)) {
            $fields = [
                'for_customer' => [
                    'type'       => 'TINYINT',
                    'null'       => TRUE,
                    'default'    => 0,
                    'comment'    => '1 = no, 0 = yes'
                ]
            ];
            $this->dbforge->add_column($table, $fields);
        }

        if (!$this->db->field_exists('for_customer_role', $table)) {
            $fields = [
                'for_customer_role' => [
                    'type'       => 'TINYINT',
                    'null'       => TRUE,
                    'default'    => 0,
                    'comment'    => '1 = no, 0 = yes'
                ]
            ];
            $this->dbforge->add_column($table, $fields);
        }

        // UPDATE specific rows to set for_customer_role = 1
        $idsToUpdate = [26,27,28,57,58,59,62,77,83,75,12];
        foreach ($idsToUpdate as $id) {
            $this->db->where('id', $id)->update($table, ['for_customer_role' => 1]);
        }

        // Complete DB transaction (commit if successful, rollback if failed)
        $this->db->trans_complete();

        // Optional error handling
        if ($this->db->trans_status() === FALSE) {
            // Transaction failed, rollback done automatically
            log_message('error', 'Migration_Add_for_customer_module_tasks failed.');
        }
    }

    public function down()
    {
        // Roll back by removing the column if it exists
        $table = 'module_tasks';

        if ($this->db->field_exists('for_customer', $table)) {
            $this->dbforge->drop_column($table, 'for_customer');
        }
    }
}
