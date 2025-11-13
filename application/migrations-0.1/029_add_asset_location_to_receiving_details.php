<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_asset_location_to_receiving_details extends CI_Migration {

    public function up()
    {
     
        if ($this->db->table_exists('receiving_details')) {
       
            if (!$this->db->field_exists('asset_location', 'receiving_details')) {
                $fields = array(
                    'asset_location' => array(
                        'type' => 'VARCHAR',
                        'constraint' => '255',
                        'null' => TRUE,
                    )
                );
                $this->dbforge->add_column('receiving_details', $fields);
            }
        }
    }

    public function down()
    {
       
        if ($this->db->table_exists('receiving_details') && $this->db->field_exists('asset_location', 'receiving_details')) {
            $this->dbforge->drop_column('receiving_details', 'asset_location');
        }
    }
}
