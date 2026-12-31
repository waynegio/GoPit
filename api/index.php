<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$tmpStoragePath = '/tmp/storage';
$storageDirectories = [
    $tmpStoragePath . '/framework/views',
    $tmpStoragePath . '/framework/cache/data',
    $tmpStoragePath . '/framework/sessions',
    $tmpStoragePath . '/logs',
];

foreach ($storageDirectories as $directory) {
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

if (!getenv('VIEW_COMPILED_PATH')) {
    putenv('VIEW_COMPILED_PATH=' . $tmpStoragePath . '/framework/views');
    $_ENV['VIEW_COMPILED_PATH'] = $tmpStoragePath . '/framework/views';
    $_SERVER['VIEW_COMPILED_PATH'] = $tmpStoragePath . '/framework/views';
}

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStoragePath);

$app->handleRequest(Request::capture());
