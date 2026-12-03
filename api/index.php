<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$_SERVER['APP_DEBUG'] = 'true';
$_ENV['APP_DEBUG'] = 'true';

$storage = '/tmp/storage';
foreach ([
    $storage,
    $storage.'/app/public',
    $storage.'/bootstrap/cache',
    $storage.'/framework/cache/data',
    $storage.'/framework/sessions',
    $storage.'/framework/testing',
    $storage.'/framework/views',
    $storage.'/logs',
] as $path) {
    if (! is_dir($path)) {
        @mkdir($path, 0755, true);
    }
}

$_SERVER['APP_STORAGE'] = $storage;
$_ENV['APP_STORAGE'] = $storage;
$_SERVER['VIEW_COMPILED_PATH'] = $storage.'/framework/views';
$_ENV['VIEW_COMPILED_PATH'] = $storage.'/framework/views';
$_SERVER['APP_SERVICES_CACHE'] = $storage.'/bootstrap/cache/services.php';
$_ENV['APP_SERVICES_CACHE'] = $storage.'/bootstrap/cache/services.php';
$_SERVER['APP_PACKAGES_CACHE'] = $storage.'/bootstrap/cache/packages.php';
$_ENV['APP_PACKAGES_CACHE'] = $storage.'/bootstrap/cache/packages.php';
$_SERVER['APP_CONFIG_CACHE'] = $storage.'/bootstrap/cache/config.php';
$_ENV['APP_CONFIG_CACHE'] = $storage.'/bootstrap/cache/config.php';
$_SERVER['APP_ROUTES_CACHE'] = $storage.'/bootstrap/cache/routes-v7.php';
$_ENV['APP_ROUTES_CACHE'] = $storage.'/bootstrap/cache/routes-v7.php';
$_SERVER['APP_EVENTS_CACHE'] = $storage.'/bootstrap/cache/events.php';
$_ENV['APP_EVENTS_CACHE'] = $storage.'/bootstrap/cache/events.php';

if (file_exists($maintenance = $storage.'/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($storage);

try {
    $app->handleRequest(Request::capture());
} catch (\Throwable $e) {
    fwrite(STDERR, "[VERCEL_DEBUG] ".$e->getMessage()."\n".$e->getTraceAsString()."\n");
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "App error: ".$e->getMessage();
}
