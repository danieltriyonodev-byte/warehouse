<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['warehouse'] = 'warehouse/dashboard/index';

$route['warehouse/transactions'] = 'warehouse/transactions/index';
$route['warehouse/transactions/create/(:any)'] = 'warehouse/transactions/create/$1';
$route['warehouse/transactions/store'] = 'warehouse/transactions/store';
$route['warehouse/transactions/detail/(:num)'] = 'warehouse/transactions/detail/$1';
$route['warehouse/transactions/print/(:num)'] = 'warehouse/transactions/print_note/$1';
$route['warehouse/transactions/export-csv/(:num)'] = 'warehouse/transactions/export_csv/$1';

$route['warehouse/stock-cards'] = 'warehouse/stock_cards/index';
$route['warehouse/reports'] = 'warehouse/reports/index';
$route['warehouse'] = 'warehouse/dashboard/index';
$route['warehouse/dashboard'] = 'warehouse/dashboard/index';
$route['warehouse/dashboard/summary-json'] = 'warehouse/dashboard/summary_json';

$route['warehouse/transactions'] = 'warehouse/transactions/index';
$route['warehouse/transactions/create/(:any)'] = 'warehouse/transactions/create/$1';
$route['warehouse/transactions/store'] = 'warehouse/transactions/store';
$route['warehouse/transactions/detail/(:num)'] = 'warehouse/transactions/detail/$1';
$route['warehouse/transactions/print/(:num)'] = 'warehouse/transactions/print_note/$1';
$route['warehouse/transactions/export-csv/(:num)'] = 'warehouse/transactions/export_csv/$1';
$route['warehouse/stock-cards'] = 'warehouse/stock_cards/index';
$route['warehouse/reports'] = 'warehouse/reports/index';
$route['warehouse/reports/export-csv'] = 'warehouse/reports/export_csv';

// ================================
$route['warehouse/items'] = 'warehouse/items/index';
$route['warehouse/items/create'] = 'warehouse/items/create';
$route['warehouse/items/store'] = 'warehouse/items/store';
$route['warehouse/items/edit/(:num)'] = 'warehouse/items/edit/$1';
$route['warehouse/items/update/(:num)'] = 'warehouse/items/update/$1';
$route['warehouse/items/delete/(:num)'] = 'warehouse/items/delete/$1';

$route['warehouse/customers'] = 'warehouse/customers/index';
$route['warehouse/customers/create'] = 'warehouse/customers/create';
$route['warehouse/customers/store'] = 'warehouse/customers/store';
$route['warehouse/customers/edit/(:num)'] = 'warehouse/customers/edit/$1';
$route['warehouse/customers/update/(:num)'] = 'warehouse/customers/update/$1';
$route['warehouse/customers/delete/(:num)'] = 'warehouse/customers/delete/$1';

$route['warehouse/categories'] = 'warehouse/categories/index';
$route['warehouse/categories/create'] = 'warehouse/categories/create';
$route['warehouse/categories/store'] = 'warehouse/categories/store';
$route['warehouse/categories/edit/(:num)'] = 'warehouse/categories/edit/$1';
$route['warehouse/categories/update/(:num)'] = 'warehouse/categories/update/$1';
$route['warehouse/categories/delete/(:num)'] = 'warehouse/categories/delete/$1';

$route['warehouse/units'] = 'warehouse/units/index';
$route['warehouse/units/create'] = 'warehouse/units/create';
$route['warehouse/units/store'] = 'warehouse/units/store';
$route['warehouse/units/edit/(:num)'] = 'warehouse/units/edit/$1';
$route['warehouse/units/update/(:num)'] = 'warehouse/units/update/$1';
$route['warehouse/units/delete/(:num)'] = 'warehouse/units/delete/$1';

$route['warehouse/locations'] = 'warehouse/locations/index';
$route['warehouse/locations/create'] = 'warehouse/locations/create';
$route['warehouse/locations/store'] = 'warehouse/locations/store';
$route['warehouse/locations/edit/(:num)'] = 'warehouse/locations/edit/$1';
$route['warehouse/locations/update/(:num)'] = 'warehouse/locations/update/$1';
$route['warehouse/locations/delete/(:num)'] = 'warehouse/locations/delete/$1';

$route['warehouse/users'] = 'warehouse/users/index';
$route['warehouse/users/create'] = 'warehouse/users/create';
$route['warehouse/users/store'] = 'warehouse/users/store';
$route['warehouse/users/edit/(:num)'] = 'warehouse/users/edit/$1';
$route['warehouse/users/update/(:num)'] = 'warehouse/users/update/$1';
$route['warehouse/users/delete/(:num)'] = 'warehouse/users/delete/$1';

$route['warehouse/roles'] = 'warehouse/roles/index';
$route['warehouse/roles/create'] = 'warehouse/roles/create';
$route['warehouse/roles/store'] = 'warehouse/roles/store';
$route['warehouse/roles/edit/(:num)'] = 'warehouse/roles/edit/$1';
$route['warehouse/roles/update/(:num)'] = 'warehouse/roles/update/$1';
$route['warehouse/roles/permissions/(:num)'] = 'warehouse/roles/permissions/$1';
$route['warehouse/roles/update-permissions/(:num)'] = 'warehouse/roles/update_permissions/$1';

// ===== Warehouse Monitoring & Export =====
$route['warehouse/dashboard/summary-json'] = 'warehouse/dashboard/summary_json';

$route['warehouse/inventory'] = 'warehouse/inventory/stock_on_hand';
$route['warehouse/inventory/stock-on-hand'] = 'warehouse/inventory/stock_on_hand';
$route['warehouse/inventory/stock-on-hand/export-csv'] = 'warehouse/inventory/export_stock_on_hand_csv';
$route['warehouse/inventory/low-stock'] = 'warehouse/inventory/low_stock';
$route['warehouse/inventory/low-stock/export-csv'] = 'warehouse/inventory/export_low_stock_csv';

$route['warehouse/reports/export-transactions-csv'] = 'warehouse/reports/export_transactions_csv';
$route['warehouse/reports/export-stock-csv'] = 'warehouse/reports/export_stock_csv';

$route['warehouse/transactions/attachment/(:num)'] = 'warehouse/transactions/download_attachment/$1';
$route['warehouse/transactions/print/(:num)'] = 'warehouse/transactions/print_note/$1';
$route['warehouse/transactions/export-csv/(:num)'] = 'warehouse/transactions/export_csv/$1';
$route['warehouse/transactions/cancel/(:num)'] = 'warehouse/transactions/cancel_form/$1';
$route['warehouse/transactions/cancel/(:num)/store'] = 'warehouse/transactions/cancel_store/$1';

//Stock Opname & Adjustment
$route['warehouse/stock-opname'] = 'warehouse/stock_opname/index';
$route['warehouse/stock-opname/create'] = 'warehouse/stock_opname/create';
$route['warehouse/stock-opname/store'] = 'warehouse/stock_opname/store';
$route['warehouse/stock-opname/approve/(:num)/(:any)'] = 'warehouse/stock_opname/approve/$1/$2';
$route['warehouse/stock-opname/reject/(:num)/(:any)'] = 'warehouse/stock_opname/reject/$1/$2';
$route['warehouse/stock-adjustments'] = 'warehouse/stock_adjustments/index';
$route['warehouse/stock-adjustments/create'] = 'warehouse/stock_adjustments/create';
$route['warehouse/stock-adjustments/store'] = 'warehouse/stock_adjustments/store';
$route['warehouse/stock-adjustments/approve/(:num)/(:any)'] = 'warehouse/stock_adjustments/approve/$1/$2';
$route['warehouse/stock-adjustments/reject/(:num)/(:any)'] = 'warehouse/stock_adjustments/reject/$1/$2';

$route['warehouse/reports/weekly'] = 'warehouse/weekly_reports/weekly';
$route['warehouse/reports/weekly/print'] = 'warehouse/weekly_reports/weekly_print';
$route['warehouse/reports/weekly/csv'] = 'warehouse/weekly_reports/weekly_csv';
$route['warehouse/reports/friday-pickup'] = 'warehouse/weekly_reports/friday_pickup';
$route['warehouse/reports/friday-pickup/csv'] = 'warehouse/weekly_reports/friday_pickup_csv';

$route['warehouse/system-health'] = 'warehouse/system_health/index';
$route['warehouse/audit-trails'] = 'warehouse/audit_trails/index';
$route['warehouse/notification-settings'] = 'warehouse/notification_settings/index';
$route['warehouse/notification-settings/update'] = 'warehouse/notification_settings/update';
$route['warehouse/notification-settings/test'] = 'warehouse/notification_settings/test';

$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['auth/login'] = 'auth/login';
$route['auth/logout'] = 'auth/logout';
$route['auth/denied'] = 'auth/denied';

$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
