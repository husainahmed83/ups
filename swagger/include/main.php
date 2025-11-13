<?php
$config             = require_once('config.php');
$account            = require_once('account.php');
$array              = array_merge($account['paths']);
$definitions        = array_merge($account['definitions']);
$json = [
    "swagger" => "1.0",
    "info" => [
        "version" => "1.0.0",
        "title" => "Warehouse Management API"
    ],
    "host" => $config['baseUrl'],
    "basePath" => "/api",
    "schemes" => [
        "http","https"
    ],
    "securityDefinitions" => [
        "ApiKeyAuth" => [
            "type" => "apiKey",
            "name" => "X-API-KEY",
            "in" => "header",
            "description" => "Enter your API key in the format: X-API-KEY: {your_api_key}"
        ]
    ],
    
    "security" => [
        ["ApiKeyAuth" => []]  // Apply API key authentication globally
    ],

    "tags" => [
        
            [
                "name" => "Authentication",
                "description" => "APIs for user login and authentication"
            ],
            [
                "name" => "Customer Orders",
                "description" => "APIs for retrieving and managing customer orders"
            ],
            [
                "name" => "Order Processing",
                "description" => "APIs for order processing tasks (packing, pickup, loading)"
            ],
            [
                "name" => "Packaging and Verification",
                "description" => "APIs for generating packaging slips and verifying them"
            ],
            [
                "name" => "Order Load Process",
                "description" => "APIs for order load process (fetch details, approve details)"
            ],
            [
                "name" => "Stock-In Management",
                "description" => "APIs for handling stock-in requests"
            ],
            [
                "name" => "Request Inbound/Outbound Orders",
                "description" => "APIs for Creating Inbound/Outbound Orders"
            ],
        ],
    'paths'       => $array,
    'definitions' => $definitions
];

echo json_encode($json);
