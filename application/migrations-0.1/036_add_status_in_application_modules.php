<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_status_in_application_modules extends CI_Migration {

    public function up()
    {
        // Add the 'status' column if it doesn't exist
        if (!$this->db->field_exists('status', 'application_modules')) {
            $fields = array(
                'status' => array(
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => FALSE,
                    'default'    => 1,
                    'comment'    => '1-active, 0-inactive'
                )
            );
            $this->dbforge->add_column('application_modules', $fields);
        }
  
    }

    public function down()
    {
        if ($this->db->field_exists('status', 'application_modules')) {
            $this->dbforge->drop_column('application_modules', 'status');
        }
    }
}
