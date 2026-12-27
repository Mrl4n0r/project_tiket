<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', static fn () => redirect()->to('/admin'));

// Web Admin Panel (/admin)
$routes->group('admin', static function (RouteCollection $routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('login', 'AdminController::loginForm');
    $routes->post('login', 'AdminController::login');
    $routes->post('logout', 'AdminController::logout');
});

// REST API SmartPass v1 (/api/v1)
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1'], static function (RouteCollection $routes) {
    // Endpoint publik
    $routes->post('login', 'AuthController::login');

    // Endpoint terproteksi Bearer token (semua role)
    $routes->post('logout', 'AuthController::logout', ['filter' => 'bearer']);
    $routes->get('events', 'EventController::index', ['filter' => 'bearer']);

    // Endpoint khusus role customer
    $routes->post('orders', 'OrderController::create', ['filter' => ['bearer', 'role:customer']]);
    $routes->post('orders/(:num)/pay', 'OrderController::pay/$1', ['filter' => ['bearer', 'role:customer']]);
    $routes->get('my-tickets', 'TicketController::myTickets', ['filter' => ['bearer', 'role:customer']]);

    // Endpoint khusus role officer (customer mencoba akses -> 403)
    $routes->post('tickets/validate', 'TicketController::validateTicket', ['filter' => ['bearer', 'role:officer']]);
});
