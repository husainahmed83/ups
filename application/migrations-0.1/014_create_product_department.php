<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_Product_Department extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('department')) {
        $this->dbforge->add_field([
            'department_id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => TRUE,
                'auto_increment' => TRUE
            ],
            'department_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => FALSE
            ],
            'status' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1
            ]
        ]);

        // Set Primary Key
        $this->dbforge->add_key('department_id', TRUE);

        // Create the table
        $this->dbforge->create_table('department');

        // Insert departments
        $departments = [
            "AVL", "F & B", "Parks", "ICT", "SPORTS", "Facility Management", "Corporate",
            "Studios Management Office", "Protocol", "Corporate", "Venue", "Studio",
            "PENDING", "Business Planning & Development", "Ticketing", "SPORTS/ Ticketing",
            "EXPO", "Supply Chain", "Wild Life", "MarTech & Business Development",
            "Ticketing & Access Control", "NOT VERIFIED", "Payments & Reservations",
            "Cruise Event", "Property Department", "Events Planning & Operations"
        ];

        foreach ($departments as $department) {
            $this->db->insert('department', [
                'department_name' => $department,
            ]);
        }
    }
    }

    public function down() {
        // Drop table if rolling back migration
        $this->dbforge->drop_table('department');
    }
}
