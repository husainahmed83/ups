<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_image_to_loadings extends CI_Migration {

    public function up()
    {
     
        if ($this->db->table_exists('loadings')) {
       
            if (!$this->db->field_exists('drive_image', 'loadings')) {
                $fields = array(
                    'drive_image' => array(
                        'type' => 'VARCHAR',
                        'constraint' => '255',
                        'null' => TRUE,
                    )
                );
                $this->dbforge->add_column('loadings', $fields);
            }

            if (!$this->db->field_exists('vehicle_image', 'loadings')) {
                $fields = array(
                    'vehicle_image' => array(
                        'type' => 'VARCHAR',
                        'constraint' => '255',
                        'null' => TRUE,
                    )
                );
                $this->dbforge->add_column('loadings', $fields);
            }

        }
    }

    public function down()
    {
        if ($this->db->table_exists('loadings') && $this->db->field_exists('drive_image', 'loadings')) {
            $this->dbforge->drop_column('loadings', 'drive_image');
        }
    }
}
