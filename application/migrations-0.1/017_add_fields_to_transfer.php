<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_fields_to_transfer extends CI_Migration
{
    public function up()
    {
        $fields = [];

        if (!$this->db->field_exists('assign_id', 'transfers')) {
            $fields['assign_id'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE
            ];
        }
        if (!$this->db->field_exists('picked', 'transfers')) {
            $fields['picked'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE
            ];
        }
        if (!$this->db->field_exists('packed', 'transfers')) {
            $fields['packed'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE
            ];
        }
        if (!$this->db->field_exists('loaded', 'transfers')) {
            $fields['loaded'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE
            ];
        }
        if (!$this->db->field_exists('slip_scan_status', 'transfers')) {
            $fields['slip_scan_status'] = [
                'type'    => 'TINYINT',
                'null'    => TRUE,
                'default' => 0
            ];
        }
        if (!$this->db->field_exists('approval_endside', 'transfers')) {
            $fields['approval_endside'] = [
                'type'       => 'TINYINT',
                'null'       => TRUE,
                'default'    => 0
            ];
        }
        if (!$this->db->field_exists('assign_id_endside', 'transfers')) {
            $fields['assign_id_endside'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ];
        }
        if (!$this->db->field_exists('received_endside', 'transfers')) {
            $fields['received_endside'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE,
                'default'    => 0
            ];
        }

        if (!$this->db->field_exists('unloaded', 'transfers')) {
            $fields['unloaded'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => TRUE
            ];
        }

         if (!$this->db->field_exists('reason', 'transfers')) {
            $fields['reason'] = 
                  [
                    'type'       => 'TEXT', 
                    'null'       => TRUE,
                    'default'    => NULL
                 ];
        }

        if (!$this->db->field_exists('reason_endside', 'transfers')) {
            $fields['reason_endside'] = 
                  [
                    'type'       => 'TEXT', 
                    'null'       => TRUE,
                    'default'    => NULL
                 ];
        }
        
        if (!empty($fields)) {
            $this->dbforge->add_column('transfers', $fields);
        }
    }

    public function down()
    {
        $columns = ['assign_id', 'picked', 'packed', 'loaded', 'slip_scan_status', 'approval_endside', 'assign_id_endside', 'unloaded'];
        foreach ($columns as $column) {
            if ($this->db->field_exists($column, 'transfers')) {
                $this->dbforge->drop_column('transfers', $column);
            }
        }
    }
}
