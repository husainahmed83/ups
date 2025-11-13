<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Google\Cloud\Storage\StorageClient;

#[AllowDynamicProperties]
class QueueWorker extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->input->is_cli_request()) {
            exit('No direct script access allowed');
        }
        $this->load->database();
    }

    public function run()
    {
        ini_set('max_execution_time', -1);
        ini_set('memory_limit', '8192M');

        log_message('error', 'Queue worker started at ' . date('Y-m-d H:i:s'));

        $this->processZipQueue();
        $this->uploadImagesToGCP();
    }

    private function processZipQueue()
    {
        $zips = $this->db->where('status', 'pending')->get('zip_queue')->result();

        foreach ($zips as $zip) {
            $this->db->where('id', $zip->id)->update('zip_queue', ['status' => 'processing']);

            $extract_to = './uploads/extracted/' . basename($zip->zip_path, '.zip') . '/';

            if (!is_dir($extract_to)) {
                mkdir($extract_to, 0777, true);
            }

            $zipArchive = new ZipArchive();
            if ($zipArchive->open($zip->zip_path)) {

                $zipArchive->extractTo($extract_to);
                $zipArchive->close();

                // Delete the original ZIP file after extraction
                if (file_exists($zip->zip_path)) {
                    unlink($zip->zip_path);
                }

                // Scan for image files and queue them
                $files = glob($extract_to . '*.{jpg,jpeg,png,gif,webp,PNG,JPEG,JPG,GIF,WEBP}', GLOB_BRACE);
                foreach ($files as $file) {
                    $this->db->insert('image_queue', [
                        'file_path' => $file,
                        'original_name' => basename($file),
                        'status' => 'pending'
                    ]);
                }

                $this->db->where('id', $zip->id)->update('zip_queue', ['status' => 'done']);
            } else {
                $this->db->where('id', $zip->id)->update('zip_queue', ['status' => 'failed']);
            }
        }
    }

    private function uploadImagesToGCP1()
    {
        $storage = new StorageClient();
        $batchSize = 10000; // number of images per batch

        while (true) {
            // Fetch batch of pending images
            $images = $this->db
                ->where('status', 'pending')
                ->limit($batchSize)
                ->get('image_queue')
                ->result();

            if (empty($images)) {
                break; // no more pending images
            }

            $imageData = []; // Reset for this batch

            foreach ($images as $image) {
                // Mark as processing to avoid reprocessing
                $this->db->where('id', $image->id)
                    ->update('image_queue', ['status' => 'processing']);

                try {

                    $bucketName = $this->config->item('gcp_bucket_name');
                    $bucket = $storage->bucket($bucketName);     // Select the bucket

                    $object =  $bucket->upload(fopen($image->file_path, 'r'), ['name' => 'uploads/products/' . basename($image->file_path)]);

                    // Make the file publicly accessible (optional)
                    $object->update(['acl' => []], []);

                    // Prepare data for batch insert
                    $fileInfo = pathinfo($image->file_path);
  
                    $imageData = [
                        'image_name'      => $fileInfo['filename'],
                        'image_extension' => $fileInfo['extension']
                    ];

                    $this->db->insert('product_images', $imageData);

                    // Mark as done
                    $this->db->where('id', $image->id)
                        ->update('image_queue', ['status' => 'done']);

                    // Delete local file after upload
                    @unlink($image->file_path);

                } catch (Exception $e) {
                    // Mark as failed
                    $this->db->where('id', $image->id)->update('image_queue', [
                        'status' => 'failed',
                        'error_message' => $e->getMessage()
                    ]);
                }
            }
 
        }
    }

    public function uploadImagesToGCP()
    {
        $storage = new StorageClient();
        $batchSize = 10000; // number of images per batch
        while (true) {
            // Fetch batch of pending images
            $images = $this->db->where('status', 'pending')->limit($batchSize)->get('image_queue')->result();

            if (empty($images)) {
                break; // no more pending images
            }

            foreach ($images as $image) {
                // Mark as processing to avoid reprocessing
                $this->db->where('id', $image->id)->update('image_queue', ['status' => 'processing']);
                try {

                    $bucketName = $this->config->item('gcp_bucket_name');
                    $bucket = $storage->bucket($bucketName);     // Select the bucket

                    $object =  $bucket->upload(
                        fopen($image->file_path, 'r'),
                        ['name' => 'uploads/products/' . basename($image->file_path)]
                    );

                    // Make the file publicly accessible (optional)
                    $object->update(['acl' => []], []);

                    // Mark as done
                    $this->db->where('id', $image->id)->update('image_queue', ['status' => 'done']);

                    $fileInfo = pathinfo($image->file_path);
                    $imageData[] = [
                        'image_name'      => $fileInfo['filename'],
                        'image_extension' => $fileInfo['extension']
                    ];

                    if (!empty($imageData)) {
                        $this->db->insert_batch('product_images', $imageData);
                    }

                    @unlink($image->file_path); // delete file after successful upload

                    // delete Marked as done images
                    $this->db->where(['status' => 'done', 'id' => (int)$image->id])->delete('image_queue');
                } catch (Exception $e) {
                    // Mark as failed
                    $this->db->where('id', $image->id)->update('image_queue', [
                        'status' => 'failed',
                        'error_message' => $e->getMessage()
                    ]);
                }
            }
        }
    }

}
