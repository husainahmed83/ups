<?php

return [
    'paths' => [
        "/staff_login" => [
            "post" => [
                "tags" => [
                    "Authentication"
                ],
                "summary"     => "login",
                "description" => "User login",
                "consumes"    => [
                    "application/json"
                ],
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "body",
                        "name"        => "body",
                        "description" => "Login credentials",
                        "required"    => true,
                        "schema"      => [
                            '$ref' => "#/definitions/login"
                        ]
                    ],
                ],
                "responses" => [
                    "default" => [
                        "description" => "successful operation"
                    ]
                ]
            ]
        ],

        "/customer-orders" => [
            "get" => [
                "tags" => [
                    "Customer Orders"
                ],
                "summary"     => "Get list of all orders",
                "description" => "APIs for retrieving and managing customer orders",
                "produces" => ["application/json"],  // <--- Put it here
                "consumes" => ["application/json"],  // <--- Also useful for POST requests
                "parameters" => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "in"          => "query",
                        "name"        => "page",
                        "type"        => "integer",
                        "required"    => false,
                        "description" => "Page number for pagination"
                    ],
                    [
                        "in"          => "query",
                        "name"        => "search",
                        "type"        => "string",
                        "required"    => false,
                        "description" => "Search query for filtering results"
                    ],
                    [
                        "in"          => "query",
                        "name"        => "sort_date",
                        "type"        => "string",
                        "required"    => false,
                        "enum"        => ["asc", "desc"],
                        "description" => "Sort order for date (asc/desc)"
                    ],
                ],
                "security" => [
                    [
                        "APIKeyAuth" => []
                    ]
                ],
                "responses" => [

                    "200" => [
                        "description" => "Orders details fetched successfully",
                        "schema" => [
                            '$ref' => "#/definitions/Order"
                        ]
                    ],
                    "404" => [
                        "description" => "Customer Orders not found"
                    ]
                ]
            ]
        ],

        "/customer-order/{orderId}" => [
            "get" => [
                "tags" => [
                    "Customer Orders"
                ],
                "summary"     => "Get order details",
                "description" => "Fetch details of a specific Order using Order ID",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "orderId",
                        "in"          => "path",
                        "description" => "ID of the order to fetch details for",
                        "required"    => true,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Orders details fetched successfully"
                    ],
                    "404" => [
                        "description" => "Orders not found"
                    ]
                ]
            ]
        ],

        "/packaging/scan-barcode/{orderId}" =>
        [
            "post" => [
                "tags" => [
                    "Order Processing"
                ],

                "summary"     => "Confirm pickup of an order - Mark an order as picked after scanning all products",
                "description" => "It will match the barcode with product's barcode related to the Order",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "orderId",
                        "in"          => "path",
                        "description" => "ID of the order",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "in"          => "body",
                        "name"        => "body",
                        "description" => "Barcode data",
                        "required"    => true,
                        "schema"      => [
                            "type"       => "object",
                            "properties" => [
                                "barcode" => [
                                    "type"        => "string",
                                    "description" => "Barcode number of the product"
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => [
                    "200" => [
                        "description" => "Barcode matched & marked as scanned"
                    ],
                    "404" => [
                        "description" => "Barcode did not match"
                    ]
                ]
            ]
        ],

        "/order-processing/pack/{orderId}" =>
        [
            "get" => [
                "tags" => [
                    "Order Processing"
                ],
                "summary"     => "Get order details",
                "description" => "Mark an order as packed",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "orderId",
                        "in"          => "path",
                        "description" => "ID of the order",
                        "required"    => true,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Orders details fetched successfully"
                    ],
                    "404" => [
                        "description" => "Orders not found"
                    ]
                ]
            ]
        ],

        "/packaging/packing-slip/{orderId}" =>
        [
            "get" => [
                "tags" => [
                    "Packaging and Verification"
                ],
                "summary"     => "Get link of packing slip",
                "description" => "Here order will marked as packed",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "orderId",
                        "in"          => "path",
                        "description" => "ID of the order",
                        "required"    => true,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Packing slip fetched"
                    ],
                    "404" => [
                        "description" => "Currently order is not packed"
                    ]
                ]
            ]
        ],

        "/packaging/scan-packing-slip/{orderId}" =>
        [
            "post" => [
                "tags" => [
                    "Packaging and Verification"
                ],
                "summary"     => "Scan barcode of packing slip",

                "description" => "It will match the barcode of the packing slip related to the Order",

                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "orderId",
                        "in"          => "path",
                        "description" => "ID of the order",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "in"          => "body",
                        "name"        => "body",
                        "description" => "Barcode data of the packing slip",
                        "required"    => true,
                        "schema"      => [
                            "type"        => "object",
                            "properties"  => [
                                "scan_code" => [
                                    "type"        => "string",
                                    "description" => "Barcode number of the packing slip"
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => [
                    "200" => [
                        "description" => "Barcode matched & marked as scanned"
                    ],
                    "404" => [
                        "description" => "Barcode did not match"
                    ]
                ]
            ]
        ],

        // Order Load Process
        "/fetch-load-order-details/{orderId}" =>
        [
            "get" => [
                "tags" => [
                    "Order Load Process"
                ],
                "summary"     => "Get order details",
                "description" => "Mark an order as packed",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "orderId",
                        "in"          => "path",
                        "description" => "ID of the order",
                        "required"    => true,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Load Order details fetched successfully"
                    ],
                    "404" => [
                        "description" => "Load Order details not found"
                    ]
                ]
            ]
        ],

        "/order-processing/load/{orderId}" =>
        [
            "get" => [
                "tags" => [
                    "Order Load Process"
                ],
                "summary"     => "Get load order details",
                "description" => "Mark an order as packed",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "orderId",
                        "in"          => "path",
                        "description" => "ID of the order",
                        "required"    => true,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Orders details fetched successfully"
                    ],
                    "404" => [
                        "description" => "Orders not found"
                    ]
                ]
            ]
        ],

        "/load-order-details-update" => [
            "post" => [
                "tags" => [
                    "Order Load Process"
                ],
                "summary"     => "Update driver details & add image of driver & vehicle",
                "description" => "Update driver details",
                "consumes"    => [
                    "multipart/form-data" // ✅ Required for file uploads
                ],
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "details_id",
                        "in"          => "formData",
                        "description" => "ID to update the request(taken from fetch-load-order-details primary id)",
                        "required"    => true,
                        "type"        => "integer",
                    ], 
                    [
                        "name"        => "driver_name",
                        "in"          => "formData",
                        "description" => "delivery date optional",
                        "required"    => false,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "driver_id_number",
                        "in"          => "formData",
                        "description" => "id of customer",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "vehicle_registration",
                        "in"          => "formData",
                        "description" => "name for address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "driver_image", // ✅ Multiple images input
                        "in"          => "formData",
                        "description" => "image files",
                        "required"    => false,
                        "type"        => "file"
                    ],
                    [
                        "name"        => "vehicle_image", // ✅ Multiple images input
                        "in"          => "formData",
                        "description" => "image files",
                        "required"    => false,
                        "type"        => "file"
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "The stock request has been successfully updated."
                    ],
                    "404" => [
                        "description" => "Request not found"
                    ]
                ]
            ]
        ],

        // /api/stock-in
        "/stock-in" => [
            "get" => [
                "tags" => [
                    "Stock-In Management"
                ],
                "summary"     => "List of all stock-in request",
                "description" => "APIs for retrieving and managing stock-in requests",
                "produces" => ["application/json"],  // <--- Put it here
                "parameters" => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "in"          => "query",
                        "name"        => "page",
                        "type"        => "integer",
                        "required"    => false,
                        "description" => "Page number for pagination"
                    ],

                ],
                "security" => [
                    [
                        "APIKeyAuth" => []
                    ]
                ],
                "responses" => [

                    "200" => [
                        "description" => "Stock-in request fetched successfully",
                        "schema" => [
                            '$ref' => "#/definitions/Order"
                        ]
                    ],
                    "404" => [
                        "description" => "Stock-in request not found"
                    ]
                ]
            ]
        ],

        // stock-in/8
        "/stock-in/{requestId}" => [
            "get" => [
                "tags" => [
                    "Stock-In Management"
                ],
                "summary"     => "Get request details",
                "description" => "Fetch details of a specific request using request ID",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "requestId",
                        "in"          => "path",
                        "description" => "ID of the request to fetch details",
                        "required"    => true,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Request details fetched successfully"
                    ],
                    "404" => [
                        "description" => "Request not found"
                    ]
                ]
            ]
        ],

        "/stock-in/scan/{requestId}" =>
        [
            "post" => [
                "tags" => [
                    "Stock-In Management"
                ],

                "summary"     => "Scan barcode to verify the stock-in request",
                "description" => "It will match the barcode with product's barcode related to the request",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "requestId",
                        "in"          => "path",
                        "description" => "ID of the request",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "in"          => "body",
                        "name"        => "body",
                        "description" => "Barcode data",
                        "required"    => true,
                        "schema"      => [
                            "type"       => "object",
                            "properties" => [
                                "barcode" => [
                                    "type"        => "string",
                                    "description" => "Barcode number of the product"
                                ]
                            ]
                        ]
                    ]
                ],
                "responses" => [
                    "200" => [
                        "description" => "The request has been scanned successfully."
                    ],
                    "404" => [
                        "description" => "Barcode did not match"
                    ]
                ]
            ]
        ],

        "/stock-in/save-stock/{requestId}" => [
            "post" => [
                "tags" => [
                    "Stock-In Management"
                ],
                "summary"     => "After scan approve this will save the stock in Inventory",
                "description" => "Move stock to inventory and marked as saved",
                "consumes"    => [
                    "multipart/form-data" // ✅ Required for file uploads
                ],
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "requestId",
                        "in"          => "path",
                        "description" => "ID of the request",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "images[]", // ✅ Multiple images input
                        "in"          => "formData",
                        "description" => "Array of image files",
                        "required"    => false,
                        "type"        => "array",
                        "items"       => [
                            "type"   => "string",
                            "format" => "binary" // ✅ Required for file uploads
                        ]
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "The stock request has been successfully updated."
                    ],
                    "404" => [
                        "description" => "Request not found"
                    ]
                ]
            ]
        ],

        // ========== 17-06-2025

        // customer list
        "/customers-list" => [
            "get" => [
                "tags" => ["Request Inbound/Outbound Orders"],
                "summary"     => "Get list of all Customers List",
                "description" => "Request Inbound/Outbound Orders",
                "produces"    => ["application/json"],  // <--- Put it here
                "consumes"    => ["application/json"],  // <--- Also useful for POST requests
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ]
                ],
                "security" => [
                    [
                        "APIKeyAuth" => []
                    ]
                ],
                "responses" => [
                    "200" => [
                        "description" => "Customers fetched successfully",
                        "schema" => [
                            '$ref' => "#/definitions/Customer"
                        ]
                    ],
                    "404" => [
                        "description" => "Customers not found"
                    ]
                ]
            ]
        ],

        "/products-list/{customerId}" => [
            "get" => [
                "tags" => [
                    "Request Inbound/Outbound Orders"
                ],
                "summary"     => "Get products list",
                "description" => "Fetch details of a specific Order using Order ID",
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "customerId",
                        "in"          => "path",
                        "description" => "ID of the customer to fetch details",
                        "required"    => true,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Products list fetched successfully"
                    ],
                    "404" => [
                        "description" => "Products not found"
                    ]
                ]
            ]
        ],

        "/customer-order/create-outbound/" => [
            "post" => [
                "tags" => [
                    "Request Inbound/Outbound Orders"
                ],
                "summary"     => "Create Outbound Order",
                "description" => "Create order request for Customer",
                "consumes"    => [
                    "multipart/form-data" // ✅ Required for file uploads
                ],
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "delivery_date",
                        "in"          => "formData",
                        "description" => "delivery date optional",
                        "required"    => false,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "customer_id",
                        "in"          => "formData",
                        "description" => "id of customer",
                        "required"    => true,
                        "type"        => "integer",
                    ],
                    [
                        "name"        => "name",
                        "in"          => "formData",
                        "description" => "name for address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "email",
                        "in"          => "formData",
                        "description" => "email for address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "phone",
                        "in"          => "formData",
                        "description" => "phone for address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "address",
                        "in"          => "formData",
                        "description" => "address for delivery",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "pin",
                        "in"          => "formData",
                        "description" => "pin of address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "city",
                        "in"          => "formData",
                        "description" => "city of address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "state",
                        "in"          => "formData",
                        "description" => "state of address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "country",
                        "in"          => "formData",
                        "description" => "country of address",
                        "required"    => true,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "product_id[0]",
                        "in"          => "formData",
                        "description" => "product id",
                        "required"    => true,
                        "type"        => "integer",
                    ],
                    [
                        "name"        => "product_qty[0]",
                        "in"          => "formData",
                        "description" => "quantity of product",
                        "required"    => true,
                        "type"        => "integer",
                    ],
                     [
                        "name"        => "product_id[1]",
                        "in"          => "formData",
                        "description" => "product id",
                        "required"    => false,
                        "type"        => "integer",
                    ],
                    [
                        "name"        => "product_qty[1]",
                        "in"          => "formData",
                        "description" => "quantity of product",
                        "required"    => false,
                        "type"        => "integer",
                    ],
                    [
                        "name"        => "remark",
                        "in"          => "formData",
                        "description" => "remark for order - optional",
                        "required"    => false,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "label[0]",
                        "in"          => "formData",
                        "description" => "label 0",
                        "required"    => false,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "input[0]",
                        "in"          => "formData",
                        "description" => "value of label0",
                        "required"    => false,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "label[1]",
                        "in"          => "formData",
                        "description" => "label 1",
                        "required"    => false,
                        "type"        => "string",
                    ],
                    [
                        "name"        => "input[1]",
                        "in"          => "formData",
                        "description" => "value of label1",
                        "required"    => false,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Outbound order request has been created successfully."
                    ],
                    "404" => [
                        "description" => "Request not found"
                    ]
                ]
            ]
        ],

        "/customer-order/create-inbound/" => [
            "post" => [
                "tags" => [
                    "Request Inbound/Outbound Orders"
                ],
                "summary"     => "After scan approve this will save the stock in Inventory",
                "description" => "Move stock to inventory and marked as saved",
                "consumes"    => [
                    "multipart/form-data" // ✅ Required for file uploads
                ],
                "produces"    => [
                    "application/json"
                ],
                "parameters"  => [
                    [
                        "in"          => "header",
                        "name"        => "X-API-KEY",
                        "type"        => "string",
                        "required"    => true,
                        "description" => "Your API key"
                    ],
                    [
                        "name"        => "customer_id",
                        "in"          => "formData",
                        "description" => "id of customer",
                        "required"    => true,
                        "type"        => "integer",
                    ],
                    [
                        "name"        => "product_id",
                        "in"          => "formData",
                        "description" => "product id",
                        "required"    => true,
                        "type"        => "integer",
                    ],
                    [
                        "name"        => "product_qty",
                        "in"          => "formData",
                        "description" => "quantity of product",
                        "required"    => true,
                        "type"        => "integer",
                    ],
                    [
                        "name"        => "reference",
                        "in"          => "formData",
                        "description" => "reference - optional",
                        "required"    => false,
                        "type"        => "string",
                    ],
                ],
                "responses" => [
                    "200" => [
                        "description" => "Inbound order request created successfully."
                    ],
                    "404" => [
                        "description" => "Request not found"
                    ]
                ]
            ]
        ],

    ],
    'definitions' => [
        'login'   => [
            "type"         => "object",
            'properties'   => [
                "email"    => [
                    "type" => "string"
                ],
                "password" => [
                    "type" => "string"
                ],
            ],
        ],
        // OrderListResponse
        'Order' => [
            "type"         => "object",
            'properties'   => [
                "orderId"  => [
                    "type" => "string"
                ],
                "clientId" => [
                    "type" => "string"
                ],
                "status"   => [
                    "type" => "string"
                ]
            ]
        ],

        'Customer' => [],

    ],
];
