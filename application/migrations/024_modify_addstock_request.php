<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Modify_addstock_request extends CI_Migration
{
    public function up()
    {

        $uploadDir = FCPATH . 'uploads/imports/';
        $files = glob($uploadDir . '*.csv'); // Get all CSVs

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file); // Delete the file
            }
        }

        // Modify the 'status' column to use ENUM values correctly        
        $sql = "UPDATE `module_tasks` SET `for_customer` = 1, `status` = 0 WHERE `id` IN (57, 58, 59, 62, 77, 26, 27, 28, 83)"; // not allowed 
        $this->db->query($sql);

        $databaseName = $this->db->database; // Get current DB name

        // Check and drop index on inventory_tmp
        $sqlCheckTmpIndex = "SELECT COUNT(1) AS index_exists FROM information_schema.statistics WHERE table_schema = '{$databaseName}' AND table_name = 'inventory_tmp' AND index_name = 'idx_inventory_tmp_product_warehouse'";

        $tmpIndexExists = $this->db->query($sqlCheckTmpIndex)->row()->index_exists;
        if ($tmpIndexExists) {
            $this->db->query("DROP INDEX idx_inventory_tmp_product_warehouse ON inventory_tmp");
        }

        // Check and drop index on inventory
        $sqlCheckInvIndex = "SELECT COUNT(1) AS index_exists 
    FROM information_schema.statistics 
    WHERE table_schema = '{$databaseName}' 
      AND table_name = 'inventory' 
      AND index_name = 'idx_inventory_product_warehouse'
";

        $invIndexExists = $this->db->query($sqlCheckInvIndex)->row()->index_exists;
        if ($invIndexExists) {
            $this->db->query("DROP INDEX idx_inventory_product_warehouse ON inventory");
        }

        // Create new indexes
        $sqlCreateTmpIndex = "CREATE INDEX idx_inventory_tmp_product_warehouse ON inventory_tmp(product_id, warehouse_id)";
        $sqlCreateInvIndex = "CREATE INDEX idx_inventory_product_warehouse ON inventory(product_id, warehouse_id)";

        $this->db->query($sqlCreateTmpIndex);
        $this->db->query($sqlCreateInvIndex);

        $allowedIds = ['8', '9', '10', '11', '74', '84', '16', '17', '85', '78', '79', '63', '60', '81', '64', '18', '5', '43', '41'];

        // Fetch all role_permissions for user_types with id > 11
        $query = $this->db->select('id, role_permissions')
            ->from('user_types')
            ->where('id >', 11)
            ->get();

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $currentPermissions = explode(',', $row->role_permissions);

                // Keep only allowed values
                $filtered = array_intersect($currentPermissions, $allowedIds);
                $newPermissions = implode(',', $filtered);

                // Update the row with filtered permissions
                $this->db->where('id', $row->id)->update('user_types', ['role_permissions' => $newPermissions]);
            }
        }

        if (!$this->db->field_exists('requested_by', 'addstock_request')) {
            $fields1 = [
                'requested_by' => [
                    'type'       => 'INT',
                    'null'       => TRUE,
                    'default'    => NULL
                ]
            ];
        }

        if (!$this->db->field_exists('request_updated_by', 'addstock_request')) {
            $fields1 = [
                'request_updated_by' => [
                    'type'       => 'INT',
                    'null'       => TRUE,
                    'default'    => NULL
                ]
            ];
        }

        $sql = "ALTER TABLE `addstock_request` 
                CHANGE `status` `status` 
                ENUM('requested','assigned','stocked','cancelled','user-requested','user-cancelled') 
                CHARACTER SET utf8mb4 
                COLLATE utf8mb4_general_ci 
                NOT NULL DEFAULT 'requested'";
        $this->db->query($sql);
        
        // Add the column
        if (!empty($fields1)) {
            $this->dbforge->add_column('addstock_request', $fields1);
        }
    }

    public function down()
    {
        if ($this->db->field_exists('request_updated_by', 'addstock_request')) {
            $this->dbforge->drop_column('addstock_request', 'request_updated_by');
        }
    }
}
