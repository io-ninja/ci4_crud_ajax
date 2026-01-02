<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/kendaraan', 'Kendaraan::index');
$routes->post('/kendaraan/create', 'Kendaraan::create_ajax');
$routes->get('/kendaraan/list', 'Kendaraan::list_ajax');
$routes->get('/kendaraan/read', 'Kendaraan::read_ajax');
$routes->post('/kendaraan/delete', 'Kendaraan::delete_ajax');
$routes->post('/kendaraan/update', 'Kendaraan::update_ajax');
