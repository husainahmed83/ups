<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_for_customer_application_modules extends CI_Migration {

    public function up()
    {
        $table = 'application_modules';

        // Start DB transaction
        $this->db->trans_start();

        // Add 'for_customer' column if it doesn't exist
        if (!$this->db->field_exists('for_customer', $table)) {
            $fields = [
                'for_customer' => [
                    'type'       => 'TINYINT',
                    'null'       => TRUE,
                    'default'    => 0,
                    'comment'    => '1 = yes, 0 = no'
                ]
            ];
            $this->dbforge->add_column($table, $fields);
        }

        // DELETE unwanted row
        $this->db->where('id', 16)->delete($table);

        // UPDATE specific rows to set for_customer = 1
        $idsToUpdate = [3, 6, 7, 10, 14, 15];
        foreach ($idsToUpdate as $id) {
            $this->db->where('id', $id)->update($table, ['for_customer' => 1]);
        }

        // Complete DB transaction (commit if successful, rollback if failed)
        $this->db->trans_complete();

        // Optional error handling
        if ($this->db->trans_status() === FALSE) {
            // Transaction failed, rollback done automatically
            log_message('error', 'Migration_Add_for_customer_application_modules failed.');
        }
    }

    public function down()
    {
        $table = 'application_modules';

        // Remove the column if it exists
        if ($this->db->field_exists('for_customer', $table)) {
            $this->dbforge->drop_column($table, 'for_customer');
        }

        // Note: Deleted and updated data won't be rolled back in down()
    }
}
