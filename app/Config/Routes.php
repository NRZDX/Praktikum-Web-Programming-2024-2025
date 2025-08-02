<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('dunia','HelloWorld::halodunia');
$routes->get('/form', 'FormController::index');
$routes->post('/form/submit', 'FormController::submit');
$routes->get('/form/views_dataMahasiswa', 'FormController::data');
$routes->get('/latihanview', 'Helloworld::index');
$routes->get('/skills', 'PagesController::skills');
$routes->get('/naufal', 'PagesController::naufal');


$routes->resource('crud');
$routes->post('crud/update_nim', 'Crud::update_nim');