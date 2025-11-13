<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_scan_status_to_delivery_details extends CI_Migration
{
    public function up()
    {
        if (!$this->db->field_exists('scan_status', 'delivery_details')) {
            $fields = [
                'scan_status' => [
                    'type'       => 'TINYINT',
                    'null'       => TRUE,
                    'default'    => 0
                ]
            ];
        }
        // pick_up_location
        if (!$this->db->field_exists('pick_up_location', 'delivery_details')) {
            $fields['pick_up_location'] =  [
                    'type'        => 'VARCHAR',
                    'constraint'  => 105,
                    'null'        => TRUE
            ]; 
        }
        // Add the column
        if (!empty($fields)) {
          $this->dbforge->add_column('delivery_details', $fields);
        }
    }

    public function down()
    {
        // Remove the column
        $this->dbforge->drop_column('delivery_details', 'scan_status');
    }
}
