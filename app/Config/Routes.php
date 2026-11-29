<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(true);
$routes->get('/', 'Home::index');
$routes->get('/validation', 'Home::validation');
$routes->get('/shop', 'Shop::index');
$routes->get('/shop/product/(:segment)/(:any)', 'Shop::product/$1/$2');

$routes->add('product/(:any)/(:any)', 'Shop::product/$1/$2');

$routes->group('blog', function($routes){
    $routes->add('/', 'Blog::index');
    $routes->add('post/(:num)', 'Blog::post/$1');
    $routes->get('new', 'Blog::new');
    $routes->post('new', 'Blog::new');
    $routes->get('edit/(:num)', 'Blog::edit/$1');
    $routes->post('edit/(:num)', 'Blog::edit/$1');
    $routes->get('delete/(:num)', 'Blog::delete/$1');
});

$routes->add('blog', 'Blog::index');
$routes->add('blog/post', 'Blog::post');

$routes->group('admin', function($routes){
    $routes->add('user', 'Admin\Users::index');
    $routes->add('users', 'Admin\Users::getAllUsers');
    $routes->get('shop', 'Admin\Shop::index');
    $routes->get('shop/product/(:segment)/(:any)', 'Admin\Shop::product/$1/$2');

    //blog route

    $routes->add('blog', 'Admin\Blog::index');
    $routes->get('blog/new', 'Admin\Blog::createNew');
    $routes->post('blog/new', 'Admin\Blog::saveBlog');
});

