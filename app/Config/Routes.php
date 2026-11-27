<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(true);
$routes->get('/', 'Home::index');
$routes->get('/validation', 'Home::validation');
$routes->get('/shop', 'Shop::index');
$routes->get('/shop/product/(:segment)/(:num)', 'Shop::product/$1/$2');
$routes->get('/admin/shop', 'Shop::index');
$routes->get('/admin/shop/product/(:segment)/(:num)', 'Shop::product/$1/$2');
