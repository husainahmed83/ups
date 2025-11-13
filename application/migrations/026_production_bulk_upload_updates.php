<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Production_bulk_upload_updates extends CI_Migration
{
    public function up()
    {
        // Check and add columns for products table only if they don't exist
        $products_fields = $this->db->field_data('products');
        $existing_product_columns = array_column($products_fields, 'name');
        
        if (!in_array('unspsc_code', $existing_product_columns)) {
            $this->db->query("ALTER TABLE products ADD COLUMN unspsc_code VARCHAR(50) AFTER client_cost_estimation_sar");
        }
        
        if (!in_array('asset_classification', $existing_product_columns)) {
            $this->db->query("ALTER TABLE products ADD COLUMN asset_classification VARCHAR(100) AFTER unspsc_code");
        }

        // Check and add columns for addstock_request table only if they don't exist
        $addstock_fields = $this->db->field_data('addstock_request');
        $existing_addstock_columns = array_column($addstock_fields, 'name');
        
        $addstock_columns_to_add = [
            'asset_barcode' => "VARCHAR(50) AFTER requested_by",
            'asset_aisle' => "VARCHAR(50) AFTER asset_barcode", 
            'original_asset_age' => "VARCHAR(50) AFTER asset_aisle",
            'variable_asset_age' => "VARCHAR(50) AFTER original_asset_age",
            'container_part_no' => "VARCHAR(50) AFTER variable_asset_age",
            'check_by' => "VARCHAR(100) AFTER container_part_no",
            'remarks' => "TEXT AFTER check_by",
            'remarks_02' => "TEXT AFTER remarks",
            'trip_no' => "VARCHAR(50) AFTER remarks_02",
            'plan_code' => "VARCHAR(50) AFTER trip_no",
            'original_delivery_date' => "DATE AFTER plan_code",
            'project_name' => "VARCHAR(255) AFTER storage_location"
        ];
        
        foreach ($addstock_columns_to_add as $column => $definition) {
            if (!in_array($column, $existing_addstock_columns)) {
                $this->db->query("ALTER TABLE addstock_request ADD COLUMN {$column} {$definition}");
            }
        }
    }

    public function down()
    {

        // Check and drop columns from products table only if they exist
        $products_fields = $this->db->field_data('products');
        $existing_product_columns = array_column($products_fields, 'name');
        
        if (in_array('asset_classification', $existing_product_columns)) {
            $this->db->query("ALTER TABLE products DROP COLUMN asset_classification");
        }
        
        if (in_array('unspsc_code', $existing_product_columns)) {
            $this->db->query("ALTER TABLE products DROP COLUMN unspsc_code");
        }

        // Check and drop columns from addstock_request table only if they exist
        $addstock_fields = $this->db->field_data('addstock_request');
        $existing_addstock_columns = array_column($addstock_fields, 'name');
        
        $columns_to_drop = [
            'original_delivery_date', 'plan_code', 'trip_no', 'remarks_02', 'remarks',
            'check_by', 'container_part_no', 'variable_asset_age', 'original_asset_age',
            'asset_aisle', 'asset_barcode'
        ];
        
        foreach ($columns_to_drop as $column) {
            if (in_array($column, $existing_addstock_columns)) {
                $this->db->query("ALTER TABLE addstock_request DROP COLUMN {$column}");
            }
        }
    }
}


