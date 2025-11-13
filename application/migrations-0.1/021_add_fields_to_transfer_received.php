<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_fields_to_transfer_received extends CI_Migration
{
    public function up()
    {
        $fields = [];
   
        if (!$this->db->field_exists('scan_status', 'transfer_received')) {
            $fields['scan_status'] = [
                'type'    => 'TINYINT',
                'null'    => TRUE,
                'default' => 0
            ];
        }
        if (!$this->db->field_exists('destination_location', 'transfer_received')) {
            $fields['destination_location'] =  [
                    'type'        => 'VARCHAR',
                    'constraint'  => 105,
                    'null'        => TRUE
            ]; 
        }

        if ($this->db->field_exists('assign_id', 'transfer_received', 'unloaded')) {
            $this->dbforge->drop_column('transfer_received', 'assign_id', 'unloaded');
        }

        if (!empty($fields)) {
            $this->dbforge->add_column('transfer_received', $fields);
        }

    }

    public function down()
    {
        $columns = ['pickup_location', 'unloaded', 'scan_status'];
        foreach ($columns as $column) {
            if ($this->db->field_exists($column, 'transfer_received')) {
                $this->dbforge->drop_column('transfer_received', $column);
            }
        }
    }
}
