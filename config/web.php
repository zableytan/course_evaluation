<?php
/**
 * Web Routes Definition
 * Define all application routes here
 */

require_once __DIR__ . '/routes.php';

$router = new Router();

// ============================================
// AUTHENTICATION ROUTES
// ============================================
$router->get('/login', 'AuthController@showLoginForm');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');
$router->get('/change-password', 'AuthController@showChangePasswordForm', ['AuthMiddleware']);
$router->post('/change-password', 'AuthController@changePassword', ['AuthMiddleware']);

// ============================================
// DASHBOARD
// ============================================
$router->get('/', 'DashboardController@index', ['AuthMiddleware']);
$router->get('/dashboard', 'DashboardController@index', ['AuthMiddleware']);

// ============================================
// SMR REPORTS
// ============================================
$router->get('/reports/smr', 'SMRController@index', ['AuthMiddleware']);
$router->get('/reports/smr/create', 'SMRController@create', ['AuthMiddleware']);
$router->post('/reports/smr/store', 'SMRController@store', ['AuthMiddleware']);
$router->get('/reports/smr/view/{id}', 'SMRController@view', ['AuthMiddleware']);
$router->get('/reports/smr/edit/{id}', 'SMRController@edit', ['AuthMiddleware']);
$router->post('/reports/smr/update/{id}', 'SMRController@update', ['AuthMiddleware']);
$router->post('/reports/smr/delete/{id}', 'SMRController@delete', ['AuthMiddleware']);
$router->get('/reports/smr/export', 'SMRController@export', ['AuthMiddleware']);
$router->get('/reports/smr/performance', 'SMRController@supplierPerformance', ['AuthMiddleware']);

// ============================================
// IPR REPORTS
// ============================================
$router->get('/reports/ipr', 'IPRController@index', ['AuthMiddleware']);
$router->get('/reports/ipr/create', 'IPRController@create', ['AuthMiddleware']);
$router->post('/reports/ipr/store', 'IPRController@store', ['AuthMiddleware']);
$router->get('/reports/ipr/view/{id}', 'IPRController@view', ['AuthMiddleware']);
$router->get('/reports/ipr/edit/{id}', 'IPRController@edit', ['AuthMiddleware']);
$router->post('/reports/ipr/update/{id}', 'IPRController@update', ['AuthMiddleware']);
$router->post('/reports/ipr/delete/{id}', 'IPRController@delete', ['AuthMiddleware']);
$router->get('/reports/ipr/export', 'IPRController@export', ['AuthMiddleware']);

// ============================================
// DPSI REPORTS
// ============================================
$router->get('/reports/dpsi', 'DPSIController@index', ['AuthMiddleware']);
$router->get('/reports/dpsi/create', 'DPSIController@create', ['AuthMiddleware']);
$router->post('/reports/dpsi/store', 'DPSIController@store', ['AuthMiddleware']);
$router->get('/reports/dpsi/view/{id}', 'DPSIController@view', ['AuthMiddleware']);
$router->get('/reports/dpsi/edit/{id}', 'DPSIController@edit', ['AuthMiddleware']);
$router->post('/reports/dpsi/update/{id}', 'DPSIController@update', ['AuthMiddleware']);
$router->post('/reports/dpsi/delete/{id}', 'DPSIController@delete', ['AuthMiddleware']);

// ============================================
// DPR REPORTS
// ============================================
$router->get('/reports/dpr', 'DPRController@index', ['AuthMiddleware']);
$router->get('/reports/dpr/create', 'DPRController@create', ['AuthMiddleware']);
$router->post('/reports/dpr/store', 'DPRController@store', ['AuthMiddleware']);
$router->get('/reports/dpr/view/{id}', 'DPRController@view', ['AuthMiddleware']);
$router->get('/reports/dpr/edit/{id}', 'DPRController@edit', ['AuthMiddleware']);
$router->post('/reports/dpr/update/{id}', 'DPRController@update', ['AuthMiddleware']);
$router->post('/reports/dpr/delete/{id}', 'DPRController@delete', ['AuthMiddleware']);

// ============================================
// DPRR REPORTS
// ============================================
$router->get('/reports/dprr', 'DPRRController@index', ['AuthMiddleware']);
$router->get('/reports/dprr/create', 'DPRRController@create', ['AuthMiddleware']);
$router->post('/reports/dprr/store', 'DPRRController@store', ['AuthMiddleware']);
$router->get('/reports/dprr/view/{id}', 'DPRRController@view', ['AuthMiddleware']);
$router->get('/reports/dprr/edit/{id}', 'DPRRController@edit', ['AuthMiddleware']);
$router->post('/reports/dprr/update/{id}', 'DPRRController@update', ['AuthMiddleware']);
$router->post('/reports/dprr/delete/{id}', 'DPRRController@delete', ['AuthMiddleware']);

// ============================================
// MSR REPORTS
// ============================================
$router->get('/reports/msr', 'MSRController@index', ['AuthMiddleware']);
$router->get('/reports/msr/create', 'MSRController@create', ['AuthMiddleware']);
$router->post('/reports/msr/store', 'MSRController@store', ['AuthMiddleware']);
$router->get('/reports/msr/view/{id}', 'MSRController@view', ['AuthMiddleware']);
$router->get('/reports/msr/edit/{id}', 'MSRController@edit', ['AuthMiddleware']);
$router->post('/reports/msr/update/{id}', 'MSRController@update', ['AuthMiddleware']);
$router->post('/reports/msr/delete/{id}', 'MSRController@delete', ['AuthMiddleware']);

// ============================================
// MIB REPORTS
// ============================================
$router->get('/reports/mib', 'MIBController@index', ['AuthMiddleware']);
$router->get('/reports/mib/create', 'MIBController@create', ['AuthMiddleware']);
$router->post('/reports/mib/store', 'MIBController@store', ['AuthMiddleware']);
$router->get('/reports/mib/view/{id}', 'MIBController@view', ['AuthMiddleware']);
$router->get('/reports/mib/edit/{id}', 'MIBController@edit', ['AuthMiddleware']);
$router->post('/reports/mib/update/{id}', 'MIBController@update', ['AuthMiddleware']);
$router->post('/reports/mib/delete/{id}', 'MIBController@delete', ['AuthMiddleware']);

// ============================================
// SDM REPORTS
// ============================================
$router->get('/reports/sdm', 'SDMController@index', ['AuthMiddleware']);
$router->get('/reports/sdm/create', 'SDMController@create', ['AuthMiddleware']);
$router->post('/reports/sdm/store', 'SDMController@store', ['AuthMiddleware']);
$router->get('/reports/sdm/view/{id}', 'SDMController@view', ['AuthMiddleware']);
$router->get('/reports/sdm/edit/{id}', 'SDMController@edit', ['AuthMiddleware']);
$router->post('/reports/sdm/update/{id}', 'SDMController@update', ['AuthMiddleware']);
$router->post('/reports/sdm/delete/{id}', 'SDMController@delete', ['AuthMiddleware']);

// ============================================
// MASTER DATA ROUTES
// ============================================
$router->get('/products', 'ProductController@index', ['AuthMiddleware']);
$router->get('/products/create', 'ProductController@create', ['AuthMiddleware']);
$router->post('/products/store', 'ProductController@store', ['AuthMiddleware']);
$router->get('/products/edit/{id}', 'ProductController@edit', ['AuthMiddleware']);
$router->post('/products/update/{id}', 'ProductController@update', ['AuthMiddleware']);
$router->post('/products/delete/{id}', 'ProductController@delete', ['AuthMiddleware']);

$router->get('/suppliers', 'SupplierController@index', ['AuthMiddleware']);
$router->get('/suppliers/create', 'SupplierController@create', ['AuthMiddleware']);
$router->post('/suppliers/store', 'SupplierController@store', ['AuthMiddleware']);
$router->get('/suppliers/edit/{id}', 'SupplierController@edit', ['AuthMiddleware']);
$router->post('/suppliers/update/{id}', 'SupplierController@update', ['AuthMiddleware']);
$router->post('/suppliers/delete/{id}', 'SupplierController@delete', ['AuthMiddleware']);

$router->get('/locations', 'LocationController@index', ['AuthMiddleware']);
$router->get('/locations/create', 'LocationController@create', ['AuthMiddleware']);
$router->post('/locations/store', 'LocationController@store', ['AuthMiddleware']);
$router->get('/locations/edit/{id}', 'LocationController@edit', ['AuthMiddleware']);
$router->post('/locations/update/{id}', 'LocationController@update', ['AuthMiddleware']);
$router->post('/locations/delete/{id}', 'LocationController@delete', ['AuthMiddleware']);

// ============================================
// ADMIN ROUTES
// ============================================
$router->get('/admin/users', 'AdminController@users', ['AuthMiddleware', 'AdminMiddleware']);
$router->get('/admin/users/create', 'AdminController@createUser', ['AuthMiddleware', 'AdminMiddleware']);
$router->post('/admin/users/store', 'AdminController@storeUser', ['AuthMiddleware', 'AdminMiddleware']);
$router->get('/admin/users/edit/{id}', 'AdminController@editUser', ['AuthMiddleware', 'AdminMiddleware']);
$router->post('/admin/users/update/{id}', 'AdminController@updateUser', ['AuthMiddleware', 'AdminMiddleware']);
$router->post('/admin/users/delete/{id}', 'AdminController@deleteUser', ['AuthMiddleware', 'AdminMiddleware']);

$router->get('/admin/audit-logs', 'AdminController@auditLogs', ['AuthMiddleware', 'AdminMiddleware']);

// ============================================
// API ROUTES
// ============================================
$router->get('/api/v1/reports/smr', 'SMRAPIController@index');
$router->post('/api/v1/reports/smr', 'SMRAPIController@store');
$router->get('/api/v1/reports/smr/{id}', 'SMRAPIController@show');
$router->put('/api/v1/reports/smr/{id}', 'SMRAPIController@update');
$router->delete('/api/v1/reports/smr/{id}', 'SMRAPIController@destroy');
$router->get('/api/v1/reports/smr/summary', 'SMRAPIController@summary');

$router->post('/api/v1/auth/login', 'AuthController@apiLogin');
$router->post('/api/v1/auth/logout', 'AuthController@apiLogout');

// ============================================
// ERROR PAGES
// ============================================
$router->get('/403', function() {
    require_once __DIR__ . '/../views/errors/403.php';
});

$router->get('/404', function() {
    require_once __DIR__ . '/../views/errors/404.php';
});

// Dispatch the request
$router->dispatch();