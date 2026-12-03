<?php
declare(strict_types=1);
// Also usable as the PHP development server router; assets stay within public/.
if (PHP_SAPI === 'cli-server') {
    $Path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $Public = realpath(__DIR__);
    $Asset = is_string($Path) ? realpath(__DIR__ . '/' . rawurldecode($Path)) : false;
    if ($Public !== false && $Asset !== false && is_file($Asset)
        && str_starts_with($Asset, $Public . DIRECTORY_SEPARATOR)
        && in_array(strtolower(pathinfo($Asset, PATHINFO_EXTENSION)), ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'webp', 'ico', 'woff', 'woff2', 'ttf'], true)) {
        return false;
    }
}
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Kernel;
use GalacticShrine\Ender\HttpFoundation\Request;

(new Kernel(dirname(__DIR__)))->Handle(Request::FromGlobals())->Send();
