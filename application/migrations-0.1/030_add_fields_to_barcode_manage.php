<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_fields_to_barcode_manage extends CI_Migration {

    public function up()
    {
        $fields = [
            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE,
                'default' => 0,
            ],
            'warehouse_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE,
                'default' => 0,
            ],
            'transfer_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE,
                'default' => 0,
            ],
            'delivery_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE,
                'default' => 0,
            ],
            'order_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE,
                'default' => 0,
            ],
            'stock_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => FALSE,
                'default' => 0,
            ],
            'barcode' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE,
            ],   
            'asset_location' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => TRUE,
            ],
            'created_datetime' => [
                'type' => 'DATETIME',
                'null' => TRUE
            ]
        ];

        if (!$this->db->field_exists('scan_status', 'barcode_manage')) {
            $fields['scan_status'] = [
                'type'    => 'TINYINT',
                'null'    => TRUE,
                'default' => 0
            ];
        }

        if (!$this->db->field_exists('is_used', 'barcode_manage')) {
            $fields['is_used'] = [
                'type'    => 'TINYINT',
                'null'    => TRUE,
                'default' => 0
            ];
        }

        if ($this->db->field_exists('deliveryId', 'barcode_manage')) {
            $sql = "ALTER TABLE `barcode_manage` CHANGE `deliveryId` `cycle_id` INT(11) NULL DEFAULT NULL";
            $this->db->query($sql);
        }

        // Check each field and add only if not exists
        foreach ($fields as $column => $definition) {
            if (!$this->db->field_exists($column, 'barcode_manage')) {
                $this->dbforge->add_column('barcode_manage', [$column => $definition]);
            }
        }
    }

    public function down()
    {
        $columns = [
            'dateinventory',
            'product_id',
            'warehouse_id',
            'transfer_id',
            'delivery_id',
            'order_id',
            'return_id',
            'stock_id',
            'qty',
            'barcode',
            'barcode_slug',
            'asset_location',
            'status',
            'deliveryId'
        ];

        foreach ($columns as $column) {
            if ($this->db->field_exists($column, 'barcode_manage')) {
                $this->dbforge->drop_column('barcode_manage', $column);
            }
        }
    }
}
