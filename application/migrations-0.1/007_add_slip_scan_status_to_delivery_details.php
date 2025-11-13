<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_slip_scan_status_to_delivery_details extends CI_Migration
{
    public function up()
    {
        if (!$this->db->field_exists('slip_scan_status', 'delivery_details')) {
            $fields = [
                'slip_scan_status' => [
                    'type'       => 'TINYINT',
                    'null'       => TRUE,
                    'default'    => 0
                ]
            ];

            // Add the column
            $this->dbforge->add_column('delivery_details', $fields);
        }
    }

    public function down()
    {
        // Remove the column
        $this->dbforge->drop_column('delivery_details', 'slip_scan_status');
    }
}
