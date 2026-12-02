<?php
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ReservationController;
use App\Controllers\StaffController;
use App\Controllers\MenuController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/reservation', [ReservationController::class, 'create']);
$router->post('/reservation', [ReservationController::class, 'store']);
$router->get('/reservation/success', [ReservationController::class, 'success']);

$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/staff', [StaffController::class, 'dashboard']);
$router->get('/reservations', [StaffController::class, 'reservations']);
$router->post('/reservation/status', [StaffController::class, 'updateReservation']);
$router->get('/kitchen', [StaffController::class, 'kitchen']);
$router->post('/order/status', [StaffController::class, 'updateOrder']);

$router->get('/admin/menu', [MenuController::class, 'index']);
$router->post('/admin/menu/create', [MenuController::class, 'create']);
$router->post('/admin/menu/toggle', [MenuController::class, 'toggle']);
