<?php
declare(strict_types=1);

/*
 * Existing home route is preserved.
 * Add module routes here as each module is implemented.
 */
$router->get('/', 'HomeController@index');

/* Example parameterized route:
 * $router->get('/courses/:id', 'CoursesController@show');
 */
