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

// 404: return string body (CI4 echoes override output); do NOT return RedirectResponse.
$routes->set404Override(static function () {
    $file = FCPATH . '404.html';

    return is_file($file) ? (string) file_get_contents($file) : '404 Not Found';
});
