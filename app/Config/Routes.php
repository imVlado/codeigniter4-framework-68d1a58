<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API Routes
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    
    // Rutas para Unidades (CRUD)
    $routes->get('unidades', 'Unidades::index');
    $routes->get('unidades/(:num)', 'Unidades::show/$1');
    $routes->post('unidades', 'Unidades::create');
    $routes->put('unidades/(:num)', 'Unidades::update/$1');
    $routes->delete('unidades/(:num)', 'Unidades::delete/$1');
    
    // Rutas originales (alias)
    $routes->get('unidad', 'Unidades::index');
    $routes->post('unidad/agregar', 'Unidades::agregar');
    $routes->put('unidad/editar/(:num)', 'Unidades::editar/$1');
    $routes->delete('unidad/eliminar/(:num)', 'Unidades::eliminar/$1');
    
    // Ruta de diagnóstico y preparación
       $routes->get('preparar-pruebas', 'Unidades::prepararPruebas');
    
    // También puedes agregar la de diagnóstico
    $routes->get('diagnosticar-tablas', 'Unidades::diagnosticarTablas');
});