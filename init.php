<?php
/**
 * PSR-4 compatible autoloader for manual installation.
 * Do not include this file if using Composer autoload.
 */

spl_autoload_register(function ($class) {
    $prefix = 'EzTrack\\Sdk\\';
    $baseDir = __DIR__ . '/lib/EzTrack/Sdk/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
