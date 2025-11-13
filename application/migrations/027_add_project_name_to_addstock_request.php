<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_project_name_to_addstock_request extends CI_Migration
{
    public function up()
    {
        // Add project_name to addstock_request if missing
        $fields = $this->db->field_data('addstock_request');
        $existing = array_column($fields, 'name');
        if (!in_array('project_name', $existing)) {
            $this->db->query("ALTER TABLE addstock_request ADD COLUMN project_name VARCHAR(255) AFTER storage_location");
        }
    }

    public function down()
    {
        // Drop project_name if exists
        $fields = $this->db->field_data('addstock_request');
        $existing = array_column($fields, 'name');
        if (in_array('project_name', $existing)) {
            $this->db->query("ALTER TABLE addstock_request DROP COLUMN project_name");
        }
    }
}


