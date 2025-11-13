<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_scan_status_to_addstock_request extends CI_Migration {
    public function up()
    {
        // Check if the column does not exist before adding it
        if (!$this->db->field_exists('scan_status', 'addstock_request')) {
            $fields = [
                'scan_status' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,  // Ensures it only stores 0 or 1
                    'null'       => FALSE, // Prevents NULL values
                    'default'    => 0,
                    'comment'    => '0-No, 1-Yes', 
                ]
            ];
        }

        if (!$this->db->field_exists('stock_id', 'addstock_request')) {
            $fields['stock_id'] = [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => TRUE
            ];
        }

        if (!$this->db->field_exists('storage_location', 'addstock_request')) {
            $fields['storage_location'] = [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => TRUE
            ];
        }

        if (!$this->db->field_exists('reason', 'addstock_request')) {
            $fields['reason'] = 
                  [
                    'type'       => 'TEXT', 
                    'null'       => TRUE,
                    'default'    => NULL
                 ];
        }

        // Add the column
        if (!empty($fields)) {
            $this->dbforge->add_column('addstock_request', $fields);
        }
      
    }

    public function down()
    {
        // Check if the column exists before dropping it
        if ($this->db->field_exists('scan_status', 'addstock_request')) {
            $this->dbforge->drop_column('addstock_request', 'scan_status');
        }
    }
}
