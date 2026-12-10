<?php

$tmpBase = '/tmp/laravel';
$dirs = [
    $tmpBase . '/bootstrap/cache',
    $tmpBase . '/storage/app/public',
    $tmpBase . '/storage/framework/cache/data',
    $tmpBase . '/storage/framework/sessions',
    $tmpBase . '/storage/framework/testing',
    $tmpBase . '/storage/framework/views',
    $tmpBase . '/storage/logs',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$storagePath = $tmpBase . '/storage';
$viewsPath = $storagePath . '/framework/views';

$_ENV['APP_STORAGE'] = $storagePath;
$_SERVER['APP_STORAGE'] = $storagePath;
putenv("APP_STORAGE={$storagePath}");

$_ENV['VIEW_COMPILED_PATH'] = $viewsPath;
$_SERVER['VIEW_COMPILED_PATH'] = $viewsPath;
putenv("VIEW_COMPILED_PATH={$viewsPath}");

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

if (! $app->bound('view')) {
    $app->register(\Illuminate\View\ViewServiceProvider::class);
}

$app->handleRequest(\Illuminate\Http\Request::capture());