<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_slip_scan_status_to_transfers extends CI_Migration
{
    public function up()
    {
        if (!$this->db->field_exists('slip_scan_status', 'transfers')) {
            $fields = [
                'slip_scan_status' => [
                    'type'       => 'TINYINT',
                    'null'       => TRUE,
                    'default'    => 0
                ]
            ];

            // Add the column
            $this->dbforge->add_column('transfers', $fields);
        }
    }

    public function down()
    {
        // Remove the column
        $this->dbforge->drop_column('transfers', 'slip_scan_status');
    }
}
