<?php
defined('BASEPATH') or exit('No direct script access allowed');
 
$route['default_controller'] = 'User'; 
$route['user_login'] = 'user/index';
$route['home'] = 'dashboard/index';
$route['admin/dashboard'] = 'dashboard/admin';

/****** SETTINGS *******/
$route['general_settings'] = 'GeneralSettings/index';
$route['warehouse/settings'] = 'WarehouseSettings/index';
$route['company/settings'] = 'GeneralSettings/companysettings';
$route['company/save-settings'] = 'GeneralSettings/savecompanysettings';
$route['company/update-settings'] = 'GeneralSettings/updateCompanyInformation';

/****** USER *******/
$route['login'] = 'user/login';
$route['user/change-password'] = 'user/changeuserpassword';
$route['save-user-password'] = 'user/saveLoginPassword';
$route['logout'] = 'user/logout';
$route['update-user-infos'] = 'user/updateLoginInfos';
$route['save-user-infos'] = 'user/saveLoginInfos';
$route['register'] = 'user/register';
$route['register/save'] = 'user/savenewuser';
$route['register/email-confirmation/(:any)'] = 'user/confirnEmail/$1';

/****** WAREHOUSE *******/
$route['warehouse'] = 'warehouse/index';
$route['storage/overview'] = 'storage/index';
$route['warehouse/layout'] = 'warehouse/layout';
$route['storage/rack-barcoding'] = 'storage/rackbarcoding';
$route['warehouses/new'] = 'warehouse/create';
$route['warehouses/save-new-warehouse'] = 'warehouse/save';

/****** PRODUCTS *******/
$route['products'] = 'product/index'; 
$route['products/new'] = 'product/create';

$route['products/edit/(:num)'] = 'product/edit/$1';

$route['products/details/(:num)'] = 'product/details/$1';


$route['products/alert'] = 'product/alertProducts';

$route['products/departments'] = 'product/departments';
 
$route['products/oos'] = 'product/outOfStock';
$route['products/dimensions'] = 'product/productdimensions';
$route['products/proddimensions'] = 'product/disableddimensions';
$route['categories'] = 'product/productCategories';
$route['subcategories'] = 'product/productSubcategories';
$route['subcategoriesList'] = 'product/productSubcategoriesList';
$route['categories/new'] = 'product/createcategory';
$route['categories/edit/(:num)'] = 'product/editcategory/$1';
$route['department/edit/(:num)'] = 'product/editdepartment/$1';
$route['subcategories/edit/(:num)'] = 'product/editsubcategory/$1';
 
$route['products/stock'] = 'product/currentStock';
$route['products/stockdetails/(:num)'] = 'product/stockDetails/$1';
$route['products/currentstockdetails/(:num)'] = 'product/currentStockDetails/$1';

$route['stock/mvts'] = 'product/stockMovements';
$route['products/barcoding'] = 'product/productBarcoding';
$route['packages/barcoding'] = 'product/packageBarcoding';
$route['packages/store'] = 'product/storepackage';
$route['products/qrcodes'] = 'product/productQrcode';

$route['products/addstock']           = 'product/addNewStock';  
$route['products/addstockrequest']    = 'product/addnewstockrequest';
$route['products/saveStockRequest']   = 'product/saveStockRequest';
$route['products/stockrequestlist']   = 'product/stockrequestlist';
$route['products/viewrequestdetails'] = 'product/viewrequestdetails';
$route['products/updateStockRequest'] = 'product/updateStockRequest';

/****** INVENTORY *******/
$route['stock/inventory']              = 'inventory/index';
$route['inventory/economic-order-qty'] = 'inventory/eoq';
$route['inventory/physical-inventory'] = 'inventory/physicalInventory';
$route['inventory/storage-positions']  = 'inventory/storagepos';

/****** INVENTORY - NEW ROUTES *******/
$route['inventory/view-details']      = 'inventory/viewDetails';
$route['inventory/add-cycle-count']   = 'inventory/addInCycleCount';
$route['inventory/stock-cycle-count'] = 'inventory/stockCycleCount';

/****** TRANSFERS *******/ 
$route['transfers/approve']         = 'transfer/approveTransfer';
$route['transfers/saveapproval']    = 'transfer/storeApproval';
$route['transfers/loading']         = 'transfer/loadTransfer';
$route['transfers/reception']       = 'transfer/receiveTransfer';
$route['transfers/reception/store'] = 'transfer/storeReception';

/****** TRANSFERS NEW ROUTES *******/
$route['transfers/issued']        = 'TransferController/transferOrders';
$route['transfers/new']           = 'TransferController/create';
$route['transfers/save']          = 'TransferController/store';
$route['transfers/add-location']  = 'TransferController/loadTransfer';
$route['transfers/loading-order'] = 'TransferController/loadTransferOrder';
$route['transfers/add-loading-details'] = 'TransferController/loadTransferDelivery';
$route['transfers/received']      = 'TransferController/transfersReceived';
 
/****** PURCHASINGS *******/
$route['suppliers/new'] = 'supplier/create';
$route['suppliers/productlist'] = 'supplier/productlist';
$route['suppliers/product/create'] = 'supplier/productcreate';
$route['suppliers/product/edit(:num)'] = 'supplier/productedit/$1';
 
$route['suppliers'] = 'supplier/index';
$route['purchases/lpo'] = 'order/lpo';
$route['purchases/lpo/new'] = 'order/createLPO';
$route['purchases/po'] = 'order/po';
$route['purchases/order'] = 'order/approvelpo';
$route['purchases/saveorder'] = 'order/saveorder';
$route['purchases/receivings'] = 'order/receivings';
$route['purchases/receivings/new'] = 'order/createreceiving';
$route['purchases/savereceiving'] = 'order/savereceiving';
$route['purchases/receiving/store'] = 'order/storeReceiving';

/****** DELIVERIES *******/
$route['customers/new'] = 'customer/create';
$route['customers'] = 'customer/index'; 

$route['customers/orders/new'] = 'delivery/createorder';
$route['customers/orders/download-sample'] = 'delivery/download_order_bulk_sample';
$route['customers/orders/bulk-upload'] = 'delivery/bulkUploadOrderProducts';
$route['customers/orders/save'] = 'delivery/storeorder';
$route['customers/deliveries'] = 'delivery/deliveryList';
$route['deliveries/delivery-note'] = 'delivery/deliveryNote';
$route['deliveries/loading'] = 'delivery/loadDelivery';
$route['deliveries/savedeliverynote'] = 'delivery/saveDelivery';
$route['deliveries/pick'] = 'delivery/pickDelivery';
$route['deliveries/pick-request'] = 'delivery/pickDeliveryRequest';
$route['deliveries/pack'] = 'delivery/packDelivery';
$route['customers/deliveries/packingslip/(:num)'] = 'delivery/packingList/$1';
$route['deliveries/load'] = 'delivery/loadDelivery';
$route['deliveries/customerfetch'] = 'delivery/customerFetch';

$route['customers/orders/request-list']  = 'delivery/ordersrequest';
$route['customers/orders/request']       = 'delivery/storeorderrequest';
$route['deliveries/view-order-details']  = 'delivery/vieworderdetails';
$route['deliveries/updateOrderStatus']   = 'delivery/updateOrderStatus';
$route['deliveries/packOrderAndGenerateSlip']   = 'delivery/packOrderAndGenerateSlip';

$route['customers/orders']               = 'delivery/merge_orders_ordersrequest';
$route['deliveries/view-delivery-note']  = 'delivery/viewAllDetails';

$route['deliveries/customer-delivery-note'] = 'delivery/customerDeliveryNote';

$route['deliveries/saveCustomerDeliverynote'] = 'delivery/saveCustomerDeliverynote';

/****** RETURNS *******/
$route['transfers/returns/new'] = 'goodReturn/createTransferReturn';
$route['transfers/newreturn/save'] = 'goodReturn/saveTransferReturn';
$route['transfers/returns'] = 'goodReturn/transferReturns';
$route['transfers/returns/requests'] = 'goodReturn/transferReturnRequests';
$route['transfers/return/viewrequestdetails'] = 'goodReturn/transferViewReturnRequests';
$route['transfers/return/transfer_request_update'] = 'goodReturn/transfer_request_update';

$route['deliveries/returns/new'] = 'goodReturn/createDeliveryReturn';
$route['deliveries/newreturn/save'] = 'goodReturn/saveDeliveryReturn';
$route['deliveries/returns'] = 'goodReturn/deliveryReturns';
$route['deliveries/returns/requests'] = 'goodReturn/deliveryReturnRequests';
$route['delivery/return/viewrequestdetails'] = 'goodReturn/deliveryViewReturnRequests';
$route['deliveries/return/request_update'] = 'goodReturn/request_update';
  
/****** HELP ******/
$route['help/google-recaptcha'] = 'help/google_recaptcha';

/****** USER MANAGEMENT *******/ 
$route['users/list'] = 'user/userList'; 
$route['users/new'] = 'user/createUser';
$route['users/edit/(:num)'] = 'user/editUser/$1';
$route['users/roles'] = 'user/userroles';
$route['users/banned'] = 'user/bannedUsers';
$route['users/types'] = 'user/typesUsers';
$route['user/type/edit/(:num)'] = 'user/typeUserEdit/$1';
$route['user/updateUserType'] = 'user/updateUserType';
$route['permission/module'] = 'user/permission_module';
$route['permission/module/edit/(:num)'] = 'user/permission_module_edit/$1';
$route['permission/module/update'] = 'user/update_module';
$route['permission/task/update'] = 'user/update_task';

$route['customer/type/new'] = 'customer/customerNewRole';

$route['404_override'] = 'customError404/index';
$route['translate_uri_dashes'] = FALSE; 
 
$route['generate_lang_js']  = 'WarehouseSettings/generate_lang_js';
$route['lang-vars-js']      = 'WarehouseSettings/lang_vars_js';

// ==== API routes ==== Customer orders API

$route['api/staff_login']                         = 'API/LoginController/staff_login';
$route['api/nav-menu-counts']                     = 'API/TransferController/nav_menu_counts';

// ==== API routes ==== Customer Orders request APIs

$route['api/customer-orders']                     = 'API/OrderController/customer_orders';

$route['api/customer-order/(:num)']               = 'API/OrderController/customer_order_by_id/$1';

$route['api/packaging/scan-barcode/(:num)']       = 'API/OrderController/scan_barcode/$1';

$route['api/order-processing/pack/(:num)']        = 'API/OrderController/update_order_status/$1';

$route['api/fetch-load-order-details/(:num)']     = 'API/OrderController/fetch_load_order_details/$1';

$route['api/order-processing/load/(:num)']        = 'API/OrderController/load_order_status/$1';
 
$route['api/packaging/packing-slip/(:num)']       = 'API/OrderController/packingslip/$1';

$route['api/packaging/scan-packing-slip/(:num)']  = 'API/OrderController/scan_package_slip/$1';

// ==== API routes ==== Stock-in request APIs

$route['api/stock-in']                            = 'API/StockController/stock_in_request_list';

$route['api/stock-in/(:num)']                     = 'API/StockController/request_details_by_id/$1';

$route['api/stock-in/scan/(:num)']                = 'API/StockController/scan_barcode/$1';

$route['api/stock-in/save-stock/(:num)']          = 'API/StockController/add_in_stock/$1';

// ==== API routes ==== Tranfer Stock request APIs

$route['api/transfer-orders']                             = 'API/TransferController/transfer_orders';

$route['api/transfer-order/(:num)']                       = 'API/TransferController/transfer_order_by_id/$1';

$route['api/transfer-packaging/scan-barcode/(:num)']      = 'API/TransferController/scan_barcode/$1';

$route['api/transfer-processing/pack/(:num)']             = 'API/TransferController/update_order_status/$1';
 
$route['api/transfer-packaging/packing-slip/(:num)']      = 'API/TransferController/packingslip/$1';

$route['api/transfer-packaging/scan-packing-slip/(:num)'] = 'API/TransferController/scan_package_slip/$1';

$route['api/fetch-load-transfer-details/(:num)']          = 'API/TransferController/fetch_load_order_details/$1';

$route['api/transfer-processing/load/(:num)']             = 'API/TransferController/load_transfer_order_status/$1';

$route['api/transfer-processing/verify-stock/(:num)']     = 'API/TransferController/verify_transfer_order/$1'; 

// ==== API routes ==== Stock Cycle Count request APIs

$route['api/stock-cycle-counts']                          = 'API/CycleCountController/index';

$route['api/stock-cycle-count/(:num)']                    = 'API/CycleCountController/details_by_id/$1';

$route['api/stock-cycle-count/scan-barcode/(:num)']       = 'API/CycleCountController/scan_barcode/$1';

$route['api/stock-cycle-count/details-count/(:num)']      = 'API/CycleCountController/count_details/$1';

$route['api/stock-cycle-count/complete-count/(:num)']     = 'API/CycleCountController/completeCount/$1';

$route['api/stock-cycle-count/create']                    = 'API/CycleCountController/create';

$route['api/uploadImg']                     = 'API/CommonController/uploadImg'; 

$route['api/generateBarcodeForAllProducts'] = 'API/CommonController/generateBarcodeForAllProducts'; 

$route['api/globalScanAPI']                 = 'API/CommonController/globalScanAPI'; 
  
// == Phase 2 APIs from 11/06/2025 onwards ==

$route['api/customers-list']                 = 'API/OrderController/customer_list'; 

$route['api/products-list/(:num)']           = 'API/OrderController/product_list/$1'; 
 
$route['api/customer-order/create-outbound'] = 'API/OrderController/create_order_outbound_request';

$route['api/customer-order/create-inbound']  = 'API/OrderController/create_order_inbound_request';

$route['api/load-order-details-update']      = 'API/OrderController/load_order_details_update';

$route['api/fetch-cpo-number']               = 'API/OrderController/get_cpo_number'; 

$route['api/check_permission/(:num)']        = 'API/CommonController/check_permission/$1'; 

$route['api/transfer/load-order-details-update'] = 'API/TransferController/load_order_details_update';

/****** TRANSFERS NEW ROUTES *******/

$route['transfers/packingslip/(:num)'] = 'TransferController/packingList/$1';
$route['transfers/view-transfer-note']  = 'TransferController/viewAllDetails';