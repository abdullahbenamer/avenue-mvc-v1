<?php
declare(strict_types=1);

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

$router->get('/', 'HomeController@index');

/*
 * RBAC verification route:
 * Only users whose roles.role_code is ADMIN can access this route.
 * Keep this route temporarily for testing the authorization guard.
 */
$router->get('/admin-access-test', 'HomeController@adminAccessTest');
