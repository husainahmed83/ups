<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_indexes_to_clientorders extends CI_Migration
{
   public function up()
    {
        $this->add_index_if_not_exists('clientorders', 'idx_warehouse_id', 'warehouse_id');
        $this->add_index_if_not_exists('clientorders', 'idx_agent_id', 'agent_id');
        $this->add_index_if_not_exists('clientorders', 'idx_client_id', 'client_id');
        $this->add_index_if_not_exists('clientorders', 'idx_created_datetime', 'created_datetime');
    }

    public function down()
    {
        $this->drop_index_if_exists('clientorders', 'idx_warehouse_id');
        $this->drop_index_if_exists('clientorders', 'idx_agent_id');
        $this->drop_index_if_exists('clientorders', 'idx_client_id');
        $this->drop_index_if_exists('clientorders', 'idx_created_datetime');
    }

    // Utility methods
    private function add_index_if_not_exists($table, $indexName, $column)
    {
        $exists = $this->db->query("
            SELECT COUNT(1) as found 
            FROM INFORMATION_SCHEMA.STATISTICS 
            WHERE table_schema = DATABASE() AND table_name = '{$table}' AND index_name = '{$indexName}'
        ")->row()->found;

        if (!$exists) {
            $this->db->query("ALTER TABLE {$table} ADD INDEX {$indexName} ({$column})");
        }
    }

    private function drop_index_if_exists($table, $indexName)
    {
        $exists = $this->db->query("
            SELECT COUNT(1) as found 
            FROM INFORMATION_SCHEMA.STATISTICS 
            WHERE table_schema = DATABASE() AND table_name = '{$table}' AND index_name = '{$indexName}'
        ")->row()->found;

        if ($exists) {
            $this->db->query("ALTER TABLE {$table} DROP INDEX {$indexName}");
        }
    }

}
