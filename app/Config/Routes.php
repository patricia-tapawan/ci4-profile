<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('users',                'UserController::index');
$routes->get('users/edit/(:num)',    'UserController::edit/$1');
$routes->post('users/upload/(:num)', 'UserController::upload/$1');
