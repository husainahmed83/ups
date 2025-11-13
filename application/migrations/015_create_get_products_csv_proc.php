<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_get_products_csv_proc extends CI_Migration
{
    public function up()
    {
        $this->db->query("DROP PROCEDURE IF EXISTS GetProductsCsvBatch");

        $this->db->query("CREATE PROCEDURE GetProductsCsvBatch(
            IN p_client_id INT,
            IN p_warehouse_id INT,
            IN p_limit INT,
            IN p_offset INT
        )
        BEGIN
            SET @sql = CONCAT(
                'SELECT pc.* FROM products_csv pc
                 WHERE pc.is_moved = 0
                   AND pc.warehouse_id = ', p_warehouse_id, '
                   AND pc.client_id = ', p_client_id, '
                 ORDER BY pc.id ASC
                 LIMIT ', p_offset, ', ', p_limit
            );

            PREPARE stmt FROM @sql;
            EXECUTE stmt;
            DEALLOCATE PREPARE stmt;
        END");
    }

    public function down()
    {
        $this->db->query("DROP PROCEDURE IF EXISTS GetProductsCsvBatch");
    }
}
