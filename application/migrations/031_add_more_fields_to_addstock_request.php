<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_more_fields_to_addstock_request extends CI_Migration
{
    public function up()
    {
        $columns = $this->db->query("SHOW COLUMNS FROM addstock_request")->result();
        $existing = array_map(function($c){ return $c->Field; }, $columns);

        $to_add = [
            'shipper' => "VARCHAR(255) AFTER storage_location",
            'inbound_wh_ups_date' => "DATE AFTER shipper",
            'awb_no' => "VARCHAR(50) AFTER plan_code",
            'pallet' => "VARCHAR(100) AFTER awb_no",
            'item_condition' => "VARCHAR(100) AFTER pallet"
        ];

        foreach ($to_add as $name => $def) {
            if (!in_array($name, $existing)) {
                $this->db->query("ALTER TABLE addstock_request ADD COLUMN {$name} {$def}");
            }
        }
    }

    public function down()
    {
        $columns = $this->db->query("SHOW COLUMNS FROM addstock_request")->result();
        $existing = array_map(function($c){ return $c->Field; }, $columns);

        $to_drop = ['shipper','inbound_wh_ups_date','awb_no','pallet','item_condition'];
        foreach ($to_drop as $name) {
            if (in_array($name, $existing)) {
                $this->db->query("ALTER TABLE addstock_request DROP COLUMN {$name}");
            }
        }
    }
}


