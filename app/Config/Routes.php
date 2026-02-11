<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/todo-home', 'TodoController::index');
$routes->post('/todo/create', 'TodoController::create');
$routes->get('/todo/toggle/(:num)', 'TodoController::toggle/$1');
$routes->post('/todo/update/(:num)', 'TodoController::update/$1');
$routes->get('/todo/delete/(:num)', 'TodoController::delete/$1');
$routes->get('/login', 'AuthController::login');
$routes->post('/auth/attemptLogin', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/auth/store', 'AuthController::store');
$routes->get('/logout', 'AuthController::logout');
