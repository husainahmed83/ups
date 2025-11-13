-- =====================================================
-- PRODUCTION DATABASE MIGRATION SCRIPT
-- Bulk Upload Enhancements - New Columns & Procedures
-- =====================================================

-- 1. ADD NEW COLUMNS TO PRODUCTS TABLE
-- =====================================================
ALTER TABLE products 
ADD COLUMN IF NOT EXISTS unspsc_code VARCHAR(50) AFTER client_cost_estimation_sar;

ALTER TABLE products 
ADD COLUMN IF NOT EXISTS asset_classification VARCHAR(100) AFTER unspsc_code;

-- 2. ADD NEW COLUMNS TO ADDSTOCK_REQUEST TABLE
-- =====================================================
ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS asset_barcode VARCHAR(50) AFTER requested_by;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS asset_aisle VARCHAR(50) AFTER asset_barcode;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS original_asset_age VARCHAR(50) AFTER asset_aisle;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS variable_asset_age VARCHAR(50) AFTER original_asset_age;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS container_part_no VARCHAR(50) AFTER variable_asset_age;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS check_by VARCHAR(100) AFTER container_part_no;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS remarks TEXT AFTER check_by;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS remarks_02 TEXT AFTER remarks;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS trip_no VARCHAR(50) AFTER remarks_02;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS plan_code VARCHAR(50) AFTER trip_no;

ALTER TABLE addstock_request 
ADD COLUMN IF NOT EXISTS original_delivery_date DATE AFTER plan_code;

-- 3. UPDATE STORED PROCEDURE
-- =====================================================
DROP PROCEDURE IF EXISTS GetProductsWithPaginations;

DELIMITER $$

CREATE PROCEDURE `GetProductsWithPaginations`(
    IN `in_warehouse_id` VARCHAR(255), 
    IN `in_search_argument` VARCHAR(255), 
    IN `in_limit` INT, 
    IN `in_offset` INT, 
    IN `in_disable_pagination` INT, 
    IN `in_user_id` INT
)
READS SQL DATA
BEGIN
    DECLARE v_user_type INT;
    DECLARE v_created_by INT;
 
    -- Get user type and created_by
    SELECT user_type, created_by
    INTO v_user_type, v_created_by
    FROM users
    WHERE id = in_user_id
    LIMIT 1;
 
    -- Base SQL with updated stock calculation including pending requests
    SET @base_sql = '
        SELECT 
            p.product_id,
            p.product_barcode,
            p.sku_part_number,
            p.project_name,
            p.description,
            p.created_at,
            cat.category_name,
            dep.department_name,
            sub.sub_category_name,
            p.product_name,
            (
                -- Current inventory stock
                SELECT 
                    IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0)
                    - (
                        SELECT 
                            IFNULL(SUM(it.out_inv), 0) - IFNULL(SUM(it.inn), 0)
                        FROM inventory_tmp it
                        WHERE it.product_id = p.product_id 
                          AND it.warehouse_id = p.warehouse_id
                    )
                FROM inventory i
                WHERE i.product_id = p.product_id 
                  AND i.warehouse_id = p.warehouse_id
            ) + (
                -- Add pending stock requests (requested + assigned status)
                SELECT 
                    IFNULL(SUM(asr.quantity), 0)
                FROM addstock_request asr
                WHERE asr.product_id = p.product_id 
                  AND asr.warehouse_id = p.warehouse_id
                  AND asr.status IN (''requested'', ''assigned'')
            ) AS qty,
            p.product_picture,
            p.status,
            w.warehouseName,
            u.fullName
        FROM products p
        LEFT JOIN product_categories cat 
            ON p.category_id = cat.category_id
        LEFT JOIN product_sub_categories sub 
            ON p.sub_category_id = sub.sub_category_id
        LEFT JOIN warehouses w 
            ON p.warehouse_id = w.id
        LEFT JOIN users u 
            ON u.id = p.client_id
        LEFT JOIN department dep
            ON p.department_id = dep.department_id
        WHERE 1 = 1';
 
    -- Apply user type restrictions
    IF v_user_type = 10 THEN
        IF in_warehouse_id IS NOT NULL AND in_warehouse_id != '' THEN
            SET @base_sql = CONCAT(@base_sql, ' AND p.warehouse_id IN (', in_warehouse_id, ')');
        END IF;
        SET @base_sql = CONCAT(@base_sql, ' AND p.client_id = ', in_user_id);
 
    ELSEIF v_user_type > 10 THEN
        IF in_warehouse_id IS NOT NULL AND in_warehouse_id != '' THEN
            SET @base_sql = CONCAT(@base_sql, ' AND p.warehouse_id IN (', in_warehouse_id, ')');
        END IF;
        SET @base_sql = CONCAT(@base_sql, ' AND p.client_id = ', v_created_by);
 
    ELSE
        SET @base_sql = CONCAT(@base_sql, ' AND p.warehouse_id = ', in_warehouse_id);
    END IF;
    
    -- Apply search filter
    IF in_search_argument IS NOT NULL AND in_search_argument != '' THEN
        SET @base_sql = CONCAT(@base_sql, 
            ' AND (
                p.product_barcode LIKE ''%', in_search_argument, '%'' OR
                p.sku_part_number LIKE ''%', in_search_argument, '%'' OR
                p.product_name LIKE ''%', in_search_argument, '%'' OR
                p.description LIKE ''%', in_search_argument, '%'' OR
                cat.category_name LIKE ''%', in_search_argument, '%'' OR
                sub.sub_category_name LIKE ''%', in_search_argument, '%''
            )'
        );
    END IF;
 
    -- Count query
    SET @count_sql = CONCAT('SELECT COUNT(*) AS total_count FROM (', @base_sql, ') AS count_query');
 
    -- Add ordering
    SET @base_sql = CONCAT(@base_sql, ' ORDER BY p.product_id DESC');
 
    -- Apply pagination
    IF in_disable_pagination = 0 THEN
        IF in_limit IS NOT NULL AND in_limit > 0 THEN
            SET @base_sql = CONCAT(@base_sql, ' LIMIT ', in_limit);
            IF in_offset IS NOT NULL AND in_offset >= 0 THEN
                SET @base_sql = CONCAT(@base_sql, ' OFFSET ', in_offset);
            END IF;
        END IF;
    END IF;
 
    -- Execute main query
    PREPARE stmt_results FROM @base_sql;
    EXECUTE stmt_results;
    DEALLOCATE PREPARE stmt_results;
 
    -- Execute count query
    PREPARE stmt_count FROM @count_sql;
    EXECUTE stmt_count;
    DEALLOCATE PREPARE stmt_count;
 
END$$

DELIMITER ;

-- 4. VERIFICATION QUERIES
-- =====================================================
-- Check if new columns were added successfully
SELECT 'PRODUCTS TABLE COLUMNS' as check_type;
DESCRIBE products;

SELECT 'ADDSTOCK_REQUEST TABLE COLUMNS' as check_type;
DESCRIBE addstock_request;

-- Check if stored procedure was created
SELECT 'STORED PROCEDURES' as check_type;
SHOW PROCEDURE STATUS WHERE Name = 'GetProductsWithPaginations';

-- Test the stored procedure (optional - remove if not needed)
-- CALL GetProductsWithPaginations('1', '', 5, 0, 0, 1);

SELECT 'MIGRATION COMPLETED SUCCESSFULLY' as status;
