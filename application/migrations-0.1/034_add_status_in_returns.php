<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_status_in_returns extends CI_Migration {

    public function up()
    {
        // Add the 'status' column if it doesn't exist
        if (!$this->db->field_exists('status', 'returns')) {
            $fields = array(
                'status' => array(
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 1,
                    'comment'    => '1-requested, 2-rejected, 3-stocked'
                )
            );
            $this->dbforge->add_column('returns', $fields);
        }
    }

    public function down()
    {
        if ($this->db->field_exists('status', 'returns')) {
            $this->dbforge->drop_column('returns', 'status');
        }

        // Optional: rollback the updates if needed (usually not done for data updates)
        // But you can add reverse updates here if required.
    }
}
