<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_api_key_to_users extends CI_Migration
{

    public function up()
    {
        if (!$this->db->field_exists('api_key', 'users')) {
            $fields = [
                'api_key' => [
                    'type'    => 'TEXT',
                    'null'    => TRUE,
                    'default' => NULL,
                    'after'   => 'user_function' // Adjust as per your table structure
                ]
            ];
            // Add the column
            $this->dbforge->add_column('users', $fields);

            // Add a unique key constraint
            $this->db->query('ALTER TABLE `users` ADD UNIQUE (`api_key`)');
        }
    }

    public function down()
    {
        // Remove the unique key constraint
        $this->db->query('ALTER TABLE `users` DROP INDEX `api_key`');

        // Remove the column
        $this->dbforge->drop_column('users', 'api_key');
    }
}
