<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_indexes_to_transfer_details extends CI_Migration
{
    public function up()
    {
         
        $columns = ['volume', 'weight', 'barcode'];
        $table   = 'products';

        foreach ($columns as $column) {
            $exists = $this->db->query("
                SELECT COUNT(*) as count 
                FROM INFORMATION_SCHEMA.COLUMNS 
                WHERE TABLE_NAME = '{$table}' 
                AND COLUMN_NAME = '{$column}'
                AND TABLE_SCHEMA = DATABASE()
            ")->row()->count;

            if ($exists > 0) {
                $this->db->query("ALTER TABLE {$table} DROP COLUMN {$column}");
            }
        }

        // Add indexes 
        $this->db->query("ALTER TABLE transfer_details ADD INDEX idx_transferId (transferId)");
        $this->db->query("ALTER TABLE transfer_details ADD INDEX idx_origin (origin)");
        $this->db->query("ALTER TABLE transfer_details ADD INDEX idx_destination (destination)");
        $this->db->query("ALTER TABLE transfer_details ADD INDEX idx_productId (productId)");
    }

    public function down()
    {
        // Drop indexes
        $this->db->query("ALTER TABLE transfer_details DROP INDEX idx_transferId");
        $this->db->query("ALTER TABLE transfer_details DROP INDEX idx_origin");
        $this->db->query("ALTER TABLE transfer_details DROP INDEX idx_destination");
        $this->db->query("ALTER TABLE transfer_details DROP INDEX idx_productId");
    }
}
