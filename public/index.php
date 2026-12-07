<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Normalize base path for XAMPP subfolder rewrite ONLY in non-production environments
$appEnv = $_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? null;
if ($appEnv === null && is_readable(__DIR__.'/../.env')) {
    $envContent = @file_get_contents(__DIR__.'/../.env');
    if ($envContent !== false && preg_match('/^\s*APP_ENV\s*=\s*([^\r\n#]+)/m', $envContent, $m)) {
        $appEnv = trim($m[1], " \t\"'");
    }
}
if (strtolower((string) ($appEnv ?: 'production')) !== 'production') {
    if (isset($_SERVER['SCRIPT_NAME']) && str_ends_with($_SERVER['SCRIPT_NAME'], '/public/index.php')) {
        $_SERVER['SCRIPT_NAME'] = str_replace('/public/index.php', '/index.php', $_SERVER['SCRIPT_NAME']);
    }
}

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
