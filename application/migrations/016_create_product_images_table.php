<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_create_product_images_table extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field([
            'id' => [
                'type' => 'BIGINT',
                'constraint' => 20,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            'image_name' => [
                'type' => 'TEXT',
                'null' => TRUE
            ],
            'image_extension' => [
                'type' => 'VARCHAR',
                'constraint' => '10',
                'null' => TRUE
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ]);

        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('product_images', TRUE);
    }

    public function down()
    {
        $this->dbforge->drop_table('product_images', TRUE);
    }
}
