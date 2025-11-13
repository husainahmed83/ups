<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class CacheController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('file'); // Required for file operations
    }

    // URL: /cachecontroller/clear_all
    public function clear_all()
    {
        $this->clear_application_cache();
        $this->clear_output_cache();
        $this->clear_db_cache();

        echo "✅ All caches cleared: application, output, and database.";
    }

    // Clear application cache (CodeIgniter file cache)
    private function clear_application_cache()
    {
        $path = APPPATH . 'cache/';
        $files = glob($path . '*');

        foreach ($files as $file) {
            if (is_file($file) && strpos($file, 'index.html') === false) {
                unlink($file);
            }
        }
    }

    // Clear output (page) cache
    private function clear_output_cache()
    {
        $this->output->delete_cache(); // Deletes current URL cache if exists
        // You can also specify: $this->output->delete_cache('controller/method');
    }

    // Clear DB query cache
    private function clear_db_cache()
    {
        $this->db->cache_delete_all();
    }
}
