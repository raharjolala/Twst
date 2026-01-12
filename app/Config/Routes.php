<?php
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home
$routes->get('test', function() {
    return "Hello World! Test route is working.";
});
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');

// Characters - ALL METHODS MUST BE HERE
$routes->get('characters', 'Characters::index');
$routes->get('characters/create', 'Characters::create');
$routes->post('characters/store', 'Characters::store'); // INI PENTING!
$routes->get('characters/detail/(:num)', 'Characters::detail/$1');
$routes->get('characters/edit/(:num)', 'Characters::edit/$1');
$routes->post('characters/update/(:num)', 'Characters::update/$1');
$routes->get('characters/delete/(:num)', 'Characters::delete/$1');
$routes->post('characters/destroy/(:num)', 'Characters::destroy/$1');

// About
$routes->get('about', 'About::index');