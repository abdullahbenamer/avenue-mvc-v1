<?php
declare(strict_types=1);

/** Front controller: all application requests enter here. */
require_once dirname(__DIR__) . '/config/app.php';

require_once APP_PATH . '/Core/Database.php';
require_once APP_PATH . '/Core/Model.php';
require_once APP_PATH . '/Core/Controller.php';
require_once APP_PATH . '/Core/Router.php';
require_once APP_PATH . '/Core/App.php';

/** Load model classes by filename, e.g. CourseModel.php. */
spl_autoload_register(static function (string $class): void {
    $class = ltrim($class, '\\');

    if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $class)) {
        return;
    }

    $modelFile = APP_PATH . '/Models/' . $class . '.php';
    if (is_file($modelFile)) {
        require_once $modelFile;
    }
});

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

$app = new App();
$app->run();
