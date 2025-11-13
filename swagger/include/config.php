<?php
 
// Detect the environment based on the domain
$host = $_SERVER['HTTP_HOST']; // Get the current domain
 
if (strpos($host, 'localhost') !== false) {
    $baseUrl = 'http://localhost/ups-web';
} elseif (strpos($host, 'dev.upsksawms.com') !== false) {
    $baseUrl = 'https://dev.upsksawms.com';
} elseif (strpos($host, 'ups.test') !== false) {
    $baseUrl = 'https://ups.test';
} else {
    $baseUrl = 'https://upsksawms.com'; // Default to production
}

$siteUrl  = $baseUrl;
$baseUrl  = preg_replace("(^https?://)", "", $baseUrl);
 
return [
    'apiVersion' => '1.0.0',
    'swaggerVersion' => '1.0',
    
    'basePath' => $baseUrl . '/api',
    'basePathSwagger' => $baseUrl . '/swagger/include',
    'apiUrl' => $baseUrl . '/api',
    'baseUrl' => $baseUrl,
];
