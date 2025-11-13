<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_assign_id_to_deliveries extends CI_Migration
{

    public function up()
    {

        if (!$this->db->field_exists('assign_id', 'deliveries')) {
            $fields = [
                'assign_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => TRUE,
                    'after'      => 'delivered' // Adjust as per your column structure
                ]
            ];
            $this->dbforge->add_column('deliveries', $fields);
        }
    }

    public function down()
    {
        $this->dbforge->drop_column('deliveries', 'user_id');
    }
}
