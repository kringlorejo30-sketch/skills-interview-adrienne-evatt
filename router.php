<?php
/**
 * PHP built-in server router for WordPress.
 * Usage: php -S localhost:8080 router.php
 */

$root = __DIR__;
$path = parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );

// Serve real files directly (images, css, js, etc.)
if ( $path !== '/' && file_exists( $root . $path ) && ! is_dir( $root . $path ) ) {
    return false;
}

// Route everything else through WordPress
$_SERVER['SCRIPT_FILENAME'] = $root . '/index.php';
include $root . '/index.php';
