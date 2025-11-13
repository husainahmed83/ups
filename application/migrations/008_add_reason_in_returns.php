<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_reason_in_returns extends CI_Migration {

    public function up()
    {
        // Add the 'status' column if it doesn't exist
         if (!$this->db->field_exists('reason', 'returns')) {
            $fields1 = [
                'reason' => [
                    'type'       => 'TEXT', 
                    'null'       => TRUE,
                    'default'    => NULL
                ]
            ];
        }
        // Add the column
        if (!empty($fields1)) {
            $this->dbforge->add_column('returns', $fields1);
        }
    }

    public function down()
    {
        if ($this->db->field_exists('reason', 'returns')) {
            $this->dbforge->drop_column('returns', 'reason');
        }

        // Optional: rollback the updates if needed (usually not done for data updates)
        // But you can add reverse updates here if required.
    }
}
