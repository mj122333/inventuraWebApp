<?php

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ProfileController;
use App\Controllers\ScanController;
use App\Controllers\AdminController;
use App\Controllers\ApiController;

/**
 * Definicija ruta. Mapiranje putanje na [Kontroler, akcija].
 */

$router = new Router();

// Javne rute
$router->any('login',    [AuthController::class, 'login']);
$router->any('register', [AuthController::class, 'register']);
$router->get('logout',   [AuthController::class, 'logout']);

// Prijavljeni korisnici
$router->get('',        [HomeController::class, 'index']);
$router->get('home',    [HomeController::class, 'index']);
$router->any('profile', [ProfileController::class, 'index']);
$router->get('scan',    [ScanController::class, 'index']);
$router->post('upload', [ScanController::class, 'upload']);

// Admin panel
$router->any('admin',            [AdminController::class, 'dashboard']);
$router->any('admin/proizvodi',  [AdminController::class, 'proizvodi']);
$router->any('admin/ucionice',   [AdminController::class, 'ucionice']);
$router->any('admin/profesori',  [AdminController::class, 'profesori']);
$router->any('admin/evidencija', [AdminController::class, 'evidencija']);
$router->any('admin/stanje',     [AdminController::class, 'stanje']);
$router->any('admin/usporedba',  [AdminController::class, 'usporedba']);
$router->post('admin/inventura', [AdminController::class, 'toggleInventura']);
$router->get('admin/invite',     [AdminController::class, 'invite']);

// API / JSON akcije (zaštićene u kontroleru)
$router->post('api/change-role',      [ApiController::class, 'changeRole']);
$router->post('api/delete-evidencija', [ApiController::class, 'deleteEvidencija']);
$router->post('api/promjena-stanja',  [ApiController::class, 'promjenaStanja']);
$router->get('api/obracun',           [ApiController::class, 'obracun']);
$router->get('api/chart/tipovi',      [ApiController::class, 'tipoviChart']);
$router->get('api/chart/ucionice',    [ApiController::class, 'ucioniceChart']);

// Greške
$router->get('403', [HomeController::class, 'forbidden']);
$router->get('404', [HomeController::class, 'notFound']);
$router->fallback([HomeController::class, 'notFound']);

return $router;
