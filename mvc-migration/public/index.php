<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| APPLICATION ENTRY POINT
|--------------------------------------------------------------------------
|
| Every request to the MVC application should enter through this file.
|
*/


/*
|--------------------------------------------------------------------------
| LOAD APPLICATION CONFIGURATION
|--------------------------------------------------------------------------
*/

require_once dirname(__DIR__) . '/config/app.php';


/*
|--------------------------------------------------------------------------
| LOAD CORE CLASSES
|--------------------------------------------------------------------------
*/

require_once APP_PATH . '/Core/App.php';
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Core/Controller.php';


/*
|--------------------------------------------------------------------------
| START THE APPLICATION
|--------------------------------------------------------------------------
*/

$app = new App();

$app->run();