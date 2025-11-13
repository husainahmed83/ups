<?php  

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Modify_users_table extends CI_Migration {

    public function up() {

        $sql = "ALTER TABLE `users` CHANGE `user_function` `user_function` TEXT CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL";
        $this->db->query($sql);

        if ($this->db->table_exists('users')) {
            $fields = [
                'warehouse_id' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'null' => TRUE
                ]
            ];
            $this->dbforge->modify_column('users', $fields);
        }
    }

    public function down() {
 
        if ($this->db->table_exists('users')) {
            $fields = [
                'warehouse_id' => [
                    'type' => 'INT',
                    'constraint' => '11',
                    'null' => TRUE
                ]
            ];
            $this->dbforge->modify_column('users', $fields);
        }
    }
}
