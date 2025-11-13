<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_products_csv_table extends CI_Migration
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
            'sku_part_number' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE
            ],
            'product_barcode' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => FALSE
            ],
            'department' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'description' => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => TRUE],
            'qty' => ['type' => 'INT', 'default' => 0],
            'category' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'sub_category' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'project_name' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'pallet' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'asset_location' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'asset_own_by' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'ownership' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'shipper' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'inbound_wh_ups_date' => ['type' => 'DATE', 'null' => TRUE],
            'inbound_trailer_trip_no' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'trip_day' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'awb_no' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'uom' => ['type' => 'VARCHAR', 'constraint' => '50', 'null' => TRUE],
            'item_condition' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'length_m' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => TRUE],
            'width_cm' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => TRUE],
            'sqm_m' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => TRUE],
            'po_no' => ['type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE],
            'original_delivery_date' => ['type' => 'DATE', 'null' => TRUE],
            'ups_cost_estimation_sar' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'customer_cost_estimation_sar' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'remark' => ['type' => 'TEXT', 'null' => TRUE],
            'product_picture' => ['type' => 'TEXT', 'null' => TRUE],

            'custom_label1' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_value1' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_label2' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_value2' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_label3' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_value3' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_label4' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_value4' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_label5' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'custom_value5' => ['type' => 'VARCHAR', 'constraint' => '150', 'null' => TRUE],
            'warehouse_id' => ['type' => 'BIGINT', 'constraint' => '20', 'null' => TRUE],
            'client_id' => ['type' => 'BIGINT', 'constraint' => '20', 'null' => TRUE, 'default' => 0],
            'is_moved' => ['type' => 'TINYINT', 'null' => TRUE, 'default' => 0],

            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ]);

        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key('product_barcode', FALSE, TRUE); // unique key

        $this->dbforge->create_table('products_csv', TRUE);
    }

    public function down()
    {
        $this->dbforge->drop_table('products_csv', TRUE);
    }
}
