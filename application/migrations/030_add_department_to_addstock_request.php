<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_department_to_addstock_request extends CI_Migration
{
    public function up()
    {
        // Add department column to addstock_request if not exists
        $columns = $this->db->query("SHOW COLUMNS FROM addstock_request")->result();
        $existing = array_map(function($c){ return $c->Field; }, $columns);
        if (!in_array('department', $existing)) {
            $this->db->query("ALTER TABLE addstock_request ADD COLUMN department VARCHAR(255) AFTER project_name");
        }
    }

    public function down()
    {
        // Drop department column if exists
        $columns = $this->db->query("SHOW COLUMNS FROM addstock_request")->result();
        $existing = array_map(function($c){ return $c->Field; }, $columns);
        if (in_array('department', $existing)) {
            $this->db->query("ALTER TABLE addstock_request DROP COLUMN department");
        }
    }
}


