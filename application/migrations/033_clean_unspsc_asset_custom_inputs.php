<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Clean_unspsc_asset_custom_inputs extends CI_Migration
{
    public function up()
    {
        // Move UNSPSC CODE and ASSET CLASSIFICATION from custom_inputs to dedicated columns
        $this->db->query('
            UPDATE products 
            SET 
                unspsc_code = JSON_UNQUOTE(JSON_EXTRACT(custom_inputs, \'$."UNSPSC CODE"\')),
                asset_classification = JSON_UNQUOTE(JSON_EXTRACT(custom_inputs, \'$."ASSET CLASSIFICATION"\'))
            WHERE JSON_EXTRACT(custom_inputs, \'$."UNSPSC CODE"\') IS NOT NULL 
               OR JSON_EXTRACT(custom_inputs, \'$."ASSET CLASSIFICATION"\') IS NOT NULL
        ');

        // Remove UNSPSC CODE and ASSET CLASSIFICATION from custom_inputs JSON
        $this->db->query('
            UPDATE products 
            SET custom_inputs = JSON_REMOVE(
                JSON_REMOVE(custom_inputs, \'$."UNSPSC CODE"\'),
                \'$."ASSET CLASSIFICATION"\'
            )
            WHERE JSON_EXTRACT(custom_inputs, \'$."UNSPSC CODE"\') IS NOT NULL 
               OR JSON_EXTRACT(custom_inputs, \'$."ASSET CLASSIFICATION"\') IS NOT NULL
        ');

        // Clean up empty custom_inputs JSON objects
        $this->db->query('
            UPDATE products 
            SET custom_inputs = \'[]\' 
            WHERE custom_inputs = \'{}\' OR custom_inputs IS NULL OR custom_inputs = \'\'
        ');
    }

    public function down()
    {
        // Move data back from dedicated columns to custom_inputs (if needed for rollback)
        $this->db->query('
            UPDATE products 
            SET custom_inputs = JSON_SET(
                CASE WHEN custom_inputs IS NULL OR custom_inputs = \'\' OR custom_inputs = \'[]\' 
                     THEN \'{}\' 
                     ELSE custom_inputs 
                END,
                \'$."UNSPSC CODE"\', unspsc_code,
                \'$."ASSET CLASSIFICATION"\', asset_classification
            )
            WHERE unspsc_code IS NOT NULL AND unspsc_code != \'\'
               OR asset_classification IS NOT NULL AND asset_classification != \'\'
        ');

        // Clear the dedicated columns
        $this->db->query('UPDATE products SET unspsc_code = NULL, asset_classification = NULL');
    }
}