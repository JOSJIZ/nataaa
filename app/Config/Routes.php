<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Login::index');
$routes->post('login', 'Login::attempt');
$routes->post('logout', 'Login::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes): void {
    $routes->get('/', 'Inventory::index');
    $routes->get('products/new', 'Inventory::newProduct');
    $routes->get('products/(:num)/edit', 'Inventory::editProduct/$1');
    $routes->post('products', 'Inventory::saveProduct');
    $routes->post('products/(:num)/edit', 'Inventory::saveProduct/$1');
    $routes->post('products/(:num)/delete', 'Inventory::deleteProduct/$1');
    $routes->post('products/(:num)/stock', 'Inventory::quickStock/$1');
    $routes->post('movements', 'Inventory::saveMovement');
});
