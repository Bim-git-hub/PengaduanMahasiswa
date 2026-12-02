<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static fn () => redirect()->to('index.html'));

$routes->get('health', 'Health::index');
$routes->get('/health', 'Health::index');

// Public API
$routes->post('api/complaints', 'Complaints::create');
$routes->get('api/complaints/(:segment)', 'Complaints::show/$1');
$routes->post('api/admin/login', 'Admin::login');
$routes->post('api/admin/logout', 'Admin::logout');

// Admin API (protected)
$routes->group('api/admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('complaints', 'Admin::list');
    $routes->patch('complaints/(:num)/status', 'Admin::updateStatus/$1');
    $routes->post('complaints/(:num)/responses', 'Admin::addResponse/$1');
    $routes->delete('complaints/(:num)', 'Admin::delete/$1');
});

// 404
$routes->set404Override(static function () {
    return redirect()->to('404.html');
});
