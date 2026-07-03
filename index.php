<?php

/**
 * Front controller - jedina ulazna točka aplikacije.
 * Sav promet ide kroz .htaccess -> index.php -> Router.
 */

require_once __DIR__ . '/bootstrap.php';

/** @var App\Core\Router $router */
$router = require __DIR__ . '/routes.php';

$router->dispatch(
    $_SERVER['REQUEST_URI'] ?? '/',
    $_SERVER['REQUEST_METHOD'] ?? 'GET'
);
