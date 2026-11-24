<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @author   Taylor Otwell <taylor@laravel.com>
 */
$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
//
// Production serves this app from the project root (root index.php + .htaccess),
// so asset URLs like /resources/js/x.js and /public/... resolve against the
// project root. Mirror that locally so `php artisan serve` loads the same files
// instead of the stale, gitignored copy under public/resources.
$rootFile = realpath(__DIR__.$uri);
$isSafe = $rootFile !== false
    && is_file($rootFile)
    && strpos($rootFile, __DIR__.DIRECTORY_SEPARATOR) === 0
    && !preg_match('#/\.#', $uri)
    && strtolower(pathinfo($rootFile, PATHINFO_EXTENSION)) !== 'php';

if ($uri !== '/' && $isSafe) {
    $mimes = [
        'css' => 'text/css', 'js' => 'application/javascript', 'json' => 'application/json',
        'map' => 'application/json', 'png' => 'image/png', 'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'svg' => 'image/svg+xml',
        'webp' => 'image/webp', 'ico' => 'image/x-icon', 'woff' => 'font/woff',
        'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'eot' => 'application/vnd.ms-fontobject',
        'pdf' => 'application/pdf', 'txt' => 'text/plain',
    ];
    $ext = strtolower(pathinfo($rootFile, PATHINFO_EXTENSION));
    header('Content-Type: '.($mimes[$ext] ?? (mime_content_type($rootFile) ?: 'application/octet-stream')));
    header('Content-Length: '.filesize($rootFile));
    readfile($rootFile);

    return true;
}

if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
