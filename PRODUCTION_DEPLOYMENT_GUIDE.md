# Production Database Migration Guide

## 🚀 Quick Deployment Steps

### 1. Backup Your Production Database
```bash
# Create backup before making changes
mysqldump -u [username] -p[password] [database_name] > backup_before_migration_$(date +%Y%m%d_%H%M%S).sql
```

### 2. Run the Migration Script
```bash
# Execute the migration script
mysql -u [username] -p[password] [database_name] < production_migration.sql
```

### 3. Update Application Config
In your production `application/config/config.php`, set:
```php
$config['use_gcs'] = true; // Keep GCS enabled for production
```

### 4. Verify the Changes
```sql
-- Check new columns exist
DESCRIBE products;
DESCRIBE addstock_request;

-- Check stored procedure exists
SHOW PROCEDURE STATUS WHERE Name = 'GetProductsWithPaginations';

-- Test stock calculation (should include pending requests now)
SELECT p.sku_part_number, p.product_name, 
(SELECT IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0) FROM inventory i WHERE i.product_id = p.product_id AND i.warehouse_id = p.warehouse_id) + 
(SELECT IFNULL(SUM(asr.quantity), 0) FROM addstock_request asr WHERE asr.product_id = p.product_id AND asr.warehouse_id = p.warehouse_id AND asr.status IN ('requested', 'assigned')) AS total_qty 
FROM products p LIMIT 5;
```

## 📋 What This Migration Adds

### New Columns in `products` table:
- `unspsc_code` VARCHAR(50)
- `asset_classification` VARCHAR(100)

### New Columns in `addstock_request` table:
- `asset_barcode` VARCHAR(50)
- `asset_aisle` VARCHAR(50)
- `original_asset_age` VARCHAR(50)
- `variable_asset_age` VARCHAR(50)
- `container_part_no` VARCHAR(50)
- `check_by` VARCHAR(100)
- `remarks` TEXT
- `remarks_02` TEXT
- `trip_no` VARCHAR(50)
- `plan_code` VARCHAR(50)
- `original_delivery_date` DATE

### Updated Stored Procedure:
- `GetProductsWithPaginations` now includes pending stock requests in quantity calculations

## ⚠️ Important Notes

1. **Backup First**: Always backup your production database before running migrations
2. **Test Environment**: Test this migration on a staging environment first
3. **Downtime**: This migration should have minimal downtime
4. **Rollback**: Keep the backup file for rollback if needed

## 🔄 Rollback Instructions (if needed)

```sql
-- Remove new columns (if rollback needed)
ALTER TABLE products DROP COLUMN IF EXISTS unspsc_code;
ALTER TABLE products DROP COLUMN IF EXISTS asset_classification;

ALTER TABLE addstock_request DROP COLUMN IF EXISTS asset_barcode;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS asset_aisle;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS original_asset_age;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS variable_asset_age;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS container_part_no;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS check_by;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS remarks;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS remarks_02;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS trip_no;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS plan_code;
ALTER TABLE addstock_request DROP COLUMN IF EXISTS original_delivery_date;

-- Restore original stored procedure (you'll need the original version)
```

## ✅ Post-Migration Checklist

- [ ] Sample CSV downloads work with new formats
- [ ] Product bulk upload works with new 15-column format
- [ ] Stock bulk upload works with new 23-column format
- [ ] Stock quantities show correctly (including pending requests)
- [ ] Individual product stock history shows detailed records
- [ ] Legacy CSV formats still work (backward compatibility)
