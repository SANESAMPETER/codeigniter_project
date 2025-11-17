<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('home/edit/(:num)', 'Home::edit/$1');
$routes->post('home/update/(:num)', 'Home::Update/$1');
$routes->post('home/delete/(:num)', 'Home::delete/$1');
