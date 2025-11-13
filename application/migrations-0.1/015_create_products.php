<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_Products extends CI_Migration {

    public function up() {

        // if ($this->db->table_exists('products') && !$this->db->table_exists('productss')) {
            $this->db->query("ALTER TABLE productss RENAME TO products");
        // }

        // if ($this->db->table_exists('products_sela')) {
        //     $this->db->query("ALTER TABLE products_sela RENAME TO products");
        // }
 
        if ($this->db->table_exists('products')) {
             
            if (!$this->db->field_exists('client_id', 'products')) {
                $fields['client_id'] = [
                        'type'       => 'INT',
                        'constraint' => 11, 
                        'null'       => TRUE
                  ];
            }

            // if (!$this->db->field_exists('supplier_id', 'products')) {
            //     $fields['supplier_id'] = [
            //             'type'       => 'INT',
            //             'constraint' => 11, 
            //             'null'       => TRUE
            //       ];
            // }

            if (!$this->db->field_exists('remark', 'products')) {
                $fields['remark'] = [
                        'type'       => 'TEXT',
                        'null'       => TRUE
                  ];
            }

            if (!empty($fields)) {
                foreach ($fields as $column => $attributes) {
                    if ($this->db->field_exists($column, 'products')) {
                        $this->dbforge->drop_column('products', $column);
                    }
                } 
            }

            if (!empty($fields)) {
              $this->dbforge->add_column('products', $fields);
            }
        }
    }

    public function down() {
    
        if ($this->db->table_exists('products') && !$this->db->table_exists('products_sela')) {
            $this->db->query("ALTER TABLE products RENAME TO products_sela");
        }

        if ($this->db->table_exists('productss') && !$this->db->table_exists('products')) {
            $this->db->query("ALTER TABLE productss RENAME TO products");
        }

        // Drop the added fields if they exist
        if ($this->db->table_exists('products')) {
            if ($this->db->field_exists('client_id', 'products')) {
                $this->dbforge->drop_column('products', 'client_id');
            }
            if ($this->db->field_exists('supplier_id', 'products')) {
                $this->dbforge->drop_column('products', 'supplier_id');
            }
        }
    }
}
