<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_sp_count_filtered_products extends CI_Migration
{
    public function up()
    {
        $this->db->query("DROP PROCEDURE IF EXISTS sp_count_filtered_products");

        $this->db->query("
        CREATE PROCEDURE `sp_count_filtered_products`(
            IN in_user_id INT,
            IN in_warehouse_id INT,
            IN in_search VARCHAR(255)
        )
        BEGIN
            SELECT COUNT(*) AS total
            FROM products p
            JOIN warehouses pw ON pw.id = p.warehouse_id
            WHERE pw.id = in_warehouse_id
              AND (
                  in_user_id IS NULL OR in_user_id = '' OR p.client_id = in_user_id
              )
              AND (
                  in_search = ''
                  OR p.product_name COLLATE utf8mb4_general_ci LIKE CONCAT('%', in_search COLLATE utf8mb4_general_ci, '%')
                  OR p.product_barcode COLLATE utf8mb4_general_ci LIKE CONCAT('%', in_search COLLATE utf8mb4_general_ci, '%')
                  OR p.sku_part_number COLLATE utf8mb4_general_ci LIKE CONCAT('%', in_search COLLATE utf8mb4_general_ci, '%')
              );
        END
        ");
    }

    public function down()
    {
        $this->db->query("DROP PROCEDURE IF EXISTS sp_count_filtered_products");
    }
}
