<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_missing_product_fields extends CI_Migration
{
	public function up()
	{
		// Add base_price if it doesn't exist
		if (!$this->db->field_exists('base_price', 'products')) {
			$this->db->query("ALTER TABLE products ADD COLUMN base_price DECIMAL(10,2) NULL AFTER client_cost_estimation_sar");
		}

		// Add product_unit_text if it doesn't exist
		if (!$this->db->field_exists('product_unit_text', 'products')) {
			$this->db->query("ALTER TABLE products ADD COLUMN product_unit_text VARCHAR(50) NULL AFTER product_unit");
		}

		// Backfill product_unit_text from measuring_units.code where available and empty
		$this->db->query(
			"UPDATE products p 
			 LEFT JOIN measuring_units mu ON p.product_unit = mu.id 
			 SET p.product_unit_text = COALESCE(NULLIF(p.product_unit_text, ''), mu.code)
			 WHERE p.product_unit IS NOT NULL"
		);
	}

	public function down()
	{
		// Drop base_price if exists
		if ($this->db->field_exists('base_price', 'products')) {
			$this->db->query("ALTER TABLE products DROP COLUMN base_price");
		}

		// Drop product_unit_text if exists
		if ($this->db->field_exists('product_unit_text', 'products')) {
			$this->db->query("ALTER TABLE products DROP COLUMN product_unit_text");
		}
	}
}
