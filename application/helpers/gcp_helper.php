<?php
 require 'vendor/autoload.php';

use Google\Cloud\Storage\StorageClient;

if (!function_exists('upload_to_gcp')) {

    function gcs_is_enabled()
    {
        $CI = &get_instance();
        $flag = $CI->config->item('use_gcs');
        return (bool)$flag; // default false when not set
    }

    function upload_to_gcp($filePath, $destination)
    {
        // Local fallback when GCS disabled
        if (!gcs_is_enabled()) {
            $localPath = FCPATH . $destination;
            $dir = dirname($localPath);
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            // filePath may be tmp upload or existing file
            if (is_uploaded_file($filePath)) {
                if (!@move_uploaded_file($filePath, $localPath)) {
                    @copy($filePath, $localPath);
                }
            } else {
                @copy($filePath, $localPath);
            }
            return base_url($destination);
        }

        try {
            $storage = new StorageClient();

            $CI         = &get_instance(); // Get CI instance 
            $bucketName = $CI->config->item('gcp_bucket_name');
            $bucket = $storage->bucket($bucketName);

            $object = $bucket->upload(
                fopen($filePath, 'r'),
                ['name' => $destination]
            );

            $object->update(['acl' => []], []);

            return "https://storage.googleapis.com/{$bucketName}/{$destination}";
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // this code worked for me == 03-04-2025
    function get_gcp_signed_url($fileName)
    {
        if (!gcs_is_enabled()) {
            $local = FCPATH . $fileName;
            if (file_exists($local)) {
                return base_url($fileName);
            }
            return base_url('assets/img/placeholder.png');
        }

        $CI         = &get_instance();
        $bucketName = $CI->config->item('gcp_bucket_name');
        $storage    = new StorageClient();
        $bucket     = $storage->bucket($bucketName);
        $object     = $bucket->object($fileName);

        $expires = new DateTime('+6 days');
        return $object->signedUrl($expires);
    }
 
    function generateSignedUrl($objectPath)
    {
        $CI = &get_instance();
        $bucketName = $CI->config->item('gcp_bucket_name');

        if (!gcs_is_enabled()) {
            // Local mode: build local path, use extension from DB if needed
            $fileInfo = pathinfo($objectPath);
            if (empty($fileInfo['extension'])) {
                $imageNameOnly = $fileInfo['basename'];
                $row = $CI->db->select('image_extension')
                    ->from('product_images')
                    ->where('image_name', $imageNameOnly)
                    ->get()->row();
                if ($row && !empty($row->image_extension)) {
                    $objectPath = $objectPath . '.' . $row->image_extension;
                }
            }
            $localFile = FCPATH . $objectPath;
            if (file_exists($localFile)) {
                return base_url($objectPath);
            }
            return base_url('assets/img/placeholder.png');
        }

        $storage = new StorageClient();

        // Check if the path has an extension
        $fileInfo = pathinfo($objectPath);
        
        if (empty($fileInfo['extension'])) {
            // No extension found, try to fetch it from DB
            $imageNameOnly = $fileInfo['basename'];

            $row = $CI->db->select('image_extension')
                ->from('product_images')
                ->where('image_name', $imageNameOnly)
                ->get()
                ->row();

            if ($row && !empty($row->image_extension)) {
                // Append the extension to the path
                $objectPath = $objectPath . '.' . $row->image_extension;
            }
        }

        $bucket = $storage->bucket($bucketName);
        $object = $bucket->object($objectPath);

        $signedUrl = $object->signedUrl(
            new \DateTime('+6 days'),
            ['version' => 'v4']
        );

        return $signedUrl;
    }

    function deleteImageFromGCP($bucketName, $fileName)
    {
        if (!gcs_is_enabled()) {
            $local = FCPATH . $fileName;
            if (file_exists($local)) {
                @unlink($local);
                return "File deleted successfully: " . $fileName;
            }
            return "File not found: " . $fileName;
        }

        try {
            $storage = new StorageClient();
            $CI         = &get_instance();
            $bucketName = $CI->config->item('gcp_bucket_name');
            $bucket     = $storage->bucket($bucketName);
            $object = $bucket->object($fileName);
            if (!$object->exists()) {
                return "File not found: " . $fileName;
            }
            $object->delete();
            return "File deleted successfully: " . $fileName;
        } catch (Exception $e) {
            return "Error deleting file: " . $e->getMessage();
        }
    }

    function is_remote_file_exists($url)
    {
        $ch = curl_init($url);

        // Set cURL options to make a HEAD request
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // follow redirects if any

        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Check if status code is 200 (OK)
        return $httpCode === 200;
    }
}
