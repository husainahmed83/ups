<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_scan_status_to_transfer_approved extends CI_Migration
{
    public function up()
    {
        if (!$this->db->field_exists('scan_status', 'transfer_approved')) {
            $fields = [
                'scan_status' => [
                    'type'    => 'TINYINT',
                    'null'    => TRUE,
                    'default' => 0
                ]
            ];
        }
        if (!$this->db->field_exists('pickup_location', 'transfer_approved')) {
            $fields = [
                'pickup_location' => [
                    'type'        => 'VARCHAR',
                    'constraint'  => 105,
                    'null'        => TRUE
                ],
            ];
        }
        // Add the column
        if (!empty($fields)) {
            $this->dbforge->add_column('transfer_approved', $fields);
        }
    }

    public function down()
    {
        // Remove the column 
        $columns = ['pickup_location', 'scan_status'];
        foreach ($columns as $column) {
            if ($this->db->field_exists($column, 'transfer_approved')) {
                $this->dbforge->drop_column('transfer_approved', $column);
            }
        }
    }
}
