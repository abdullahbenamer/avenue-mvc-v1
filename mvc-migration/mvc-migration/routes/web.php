<?php
declare(strict_types=1);

$router->get('/', 'HomeController@index');

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

$router->get('/users', 'UserController@index');
$router->get('/users/create', 'UserController@create');
$router->post('/users', 'UserController@store');
$router->get('/users/:id/edit', 'UserController@edit');
$router->post('/users/:id/update', 'UserController@update');
$router->post('/users/:id/deactivate', 'UserController@deactivate');
