<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_get_products_proc extends CI_Migration
{
    public function up()
    {
        $this->db->query("DROP PROCEDURE IF EXISTS get_products_for_datatable");

        $this->db->query("
            CREATE PROCEDURE `get_products_for_datatable`(
                IN p_start INT,
                IN p_length INT,
                IN p_search VARCHAR(255),
                IN p_warehouse_id INT
            )
            BEGIN
                DECLARE searchPattern VARCHAR(255);
                SET searchPattern = IFNULL(CONCAT('%', p_search, '%'), '%%');

                -- Assign values to user-defined variables for use in EXECUTE stmt
                SET @p_warehouse_id = p_warehouse_id;
                SET @p_search1 = searchPattern;
                SET @p_search2 = searchPattern;
                SET @p_search3 = searchPattern;
                SET @p_search4 = searchPattern;
                SET @p_search5 = searchPattern;
                SET @p_start = p_start;
                SET @p_length = p_length;

                SET @sql = '
                    SELECT 
                        p.product_id,
                        p.product_barcode,
                        p.sku_part_number,
                        cat.category_name,
                        sub.sub_category_name,
                        p.product_name,
                        (
                            SELECT 
                                IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0)
                                - (
                                    SELECT 
                                        IFNULL(SUM(it.out_inv), 0) - IFNULL(SUM(it.inn), 0)
                                    FROM inventory_tmp it
                                    WHERE it.product_id = p.product_id AND it.warehouse_id = p.warehouse_id
                                )
                            FROM inventory i
                            WHERE i.product_id = p.product_id AND i.warehouse_id = p.warehouse_id
                        ) AS qty,
                        p.product_picture,
                        p.status,
                        w.warehouseName,
                        u.fullName
                    FROM products p
                    LEFT JOIN product_categories cat ON p.category_id = cat.category_id
                    LEFT JOIN product_sub_categories sub ON p.sub_category_id = sub.sub_category_id
                    LEFT JOIN warehouses w ON p.warehouse_id = w.id
                    LEFT JOIN users u ON u.id = p.client_id
                    WHERE p.warehouse_id = ? 
                      AND (
                          p.product_barcode LIKE ? OR
                          p.sku_part_number LIKE ? OR
                          p.product_name LIKE ? OR
                          cat.category_name LIKE ? OR
                          sub.sub_category_name LIKE ?
                      )
                    ORDER BY p.product_id DESC
                    LIMIT ?, ?
                ';

                PREPARE stmt FROM @sql;
                EXECUTE stmt USING 
                    @p_warehouse_id,
                    @p_search1,
                    @p_search2,
                    @p_search3,
                    @p_search4,
                    @p_search5,
                    @p_start,
                    @p_length;
                DEALLOCATE PREPARE stmt;
            END
        ");
    }

    public function down()
    {
        $this->db->query("DROP PROCEDURE IF EXISTS get_products_for_datatable");
    }
}
