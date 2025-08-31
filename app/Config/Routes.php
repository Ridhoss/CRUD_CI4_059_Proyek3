<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tambah', 'Home::tambah');
$routes->post('/simpan', 'Home::store');
$routes->get('/edit/(:num)', 'Home::editIndex/$1');
$routes->post('/edit/(:num)', 'Home::EditAction/$1');
$routes->delete('/delete/(:num)', 'Home::DeleteAction/$1');
