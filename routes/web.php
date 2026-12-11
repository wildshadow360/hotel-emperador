<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// Vista de presentación pública en la raíz (/)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Solicitud de reserva desde la portada pública (sin login)
Route::post('/reservas-publicas', [ReservationController::class, 'storePublic'])
    ->middleware('throttle:10,1')
    ->name('reservations.public.store');

// Rutas públicas (solo para usuarios no autenticados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Rutas protegidas (requieren sesión iniciada)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Solo el rol administrador puede gestionar empleados
    Route::middleware('role:administrador')->group(function () {
        Route::get('/empleados', [EmpleadoController::class, 'index'])
            ->name('empleados.index');

        Route::post('/empleados', [EmpleadoController::class, 'store'])
            ->name('empleados.store');

        Route::delete('/empleados/{empleado}', [EmpleadoController::class, 'destroy'])
            ->name('empleados.destroy');
    });

    // Habitaciones / Rack
    Route::get('/habitaciones', [RoomController::class, 'index'])
        ->name('rooms.index');

    Route::post('/habitaciones', [RoomController::class, 'store'])
        ->name('rooms.store');

    Route::put('/habitaciones/{room}', [RoomController::class, 'update'])
        ->name('rooms.update');

    Route::delete('/habitaciones/{room}', [RoomController::class, 'destroy'])
        ->name('rooms.destroy');

    Route::patch('/habitaciones/{room}/estado', [RoomController::class, 'updateStatus'])
        ->name('rooms.updateStatus');

    // Reservas
    Route::get('/reservas', [ReservationController::class, 'index'])
        ->name('reservations.index');

    Route::post('/reservas', [ReservationController::class, 'store'])
        ->name('reservations.store');

    Route::patch('/reservas/{reservation}/estado', [ReservationController::class, 'updateStatus'])
        ->name('reservations.updateStatus');

    // Huéspedes
    Route::get('/huespedes', [GuestController::class, 'index'])
        ->name('guests.index');

    Route::post('/huespedes', [GuestController::class, 'store'])
        ->name('guests.store');

    Route::delete('/huespedes/{guest}', [GuestController::class, 'destroy'])
        ->name('guests.destroy');

    // Pagos y comprobantes
    Route::get('/pagos', [PaymentController::class, 'index'])
        ->name('payments.index');

    Route::post('/pagos', [PaymentController::class, 'store'])
        ->name('payments.store');

    Route::get('/pagos/{payment}/comprobante', [PaymentController::class, 'receipt'])
        ->name('payments.receipt');

    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});