<?php

declare(strict_types=1);

/**
 * Application Bootstrap — Lillia and Rowena Furniture
 * Loads PSR-4 autoloading and initializes the shared Database instance from config/database.php.
 */

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

$rootDir = dirname(__DIR__);
$composerAutoload = $rootDir . '/vendor/autoload.php';

if (is_file($composerAutoload)) {
    require_once $composerAutoload;
} else {
    spl_autoload_register(static function (string $class) use ($rootDir): void {
        $prefixes = [
            'App\\'     => $rootDir . '/src/App/',
            'Library\\' => $rootDir . '/src/Library/',
        ];
        foreach ($prefixes as $prefix => $baseDir) {
            if (str_starts_with($class, $prefix)) {
                $relative = substr($class, strlen($prefix));
                $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
                if (is_file($file)) {
                    require_once $file;
                }
                return;
            }
        }
    });

    $helpersFile = $rootDir . '/src/Library/helpers.php';
    if (is_file($helpersFile)) {
        require_once $helpersFile;
    }
}

use Library\Database;

$dbConfig = require __DIR__ . '/database.php';

$database = Database::getInstance($dbConfig);
