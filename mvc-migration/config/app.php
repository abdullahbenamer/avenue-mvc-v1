<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| APPLICATION PATHS
|--------------------------------------------------------------------------
|
| These constants define the important locations in our MVC application.
| This allows us to use absolute paths instead of depending on the
| current PHP file location.
|
*/

// Root of the MVC application
define('ROOT_PATH', dirname(__DIR__));

// Main application folder
define('APP_PATH', ROOT_PATH . '/app');

// Configuration folder
define('CONFIG_PATH', ROOT_PATH . '/config');

// Routes folder
define('ROUTES_PATH', ROOT_PATH . '/routes');

// Public web folder
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Storage folder
define('STORAGE_PATH', ROOT_PATH . '/storage');


/*
|--------------------------------------------------------------------------
| APPLICATION SETTINGS
|--------------------------------------------------------------------------
*/

define('APP_NAME', 'SAMPLE TRAINING CENTER');

define('APP_ENV', 'local');

define('APP_DEBUG', true);


/*
|--------------------------------------------------------------------------
| BASE URL
|--------------------------------------------------------------------------
|
| This is the URL path to the public folder.
|
| Local:
| http://localhost/avenue-mvc-v1/mvc-migration/public
|
*/

define(
    'BASE_URL',
    '/avenue-mvc-v1/mvc-migration/public'
);


/*
|--------------------------------------------------------------------------
| TIMEZONE
|--------------------------------------------------------------------------
*/

date_default_timezone_set('Africa/Tripoli');