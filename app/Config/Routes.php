<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('averias', 'Averias::index');
$routes->get('averias/registro', 'Averias::registro');
$routes->post('averias/guardar', 'Averias::guardar');
$routes->get('averias/json', 'Averias::json');
