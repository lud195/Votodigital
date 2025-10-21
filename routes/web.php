<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaceAuthController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\UserApiController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\VotoController;
use App\Http\Controllers\EstadisticasController;


// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Login facial
Route::get('/face-login', [FaceAuthController::class, 'index'])->name('login-facial');
Route::post('/face-login/confirm', [FaceAuthController::class, 'confirm']);
Route::get('/api/labeled-images', [FaceAuthController::class, 'labeledImages']);
Route::get('/api/user/{user}', [UserApiController::class, 'show']);

// Rutas protegidas: solo usuarios logueados
Route::middleware(['auth'])->group(function () {
    Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/'); // Página pública
    })->name('logout');

    Route::get('/votar', function () {
        return view('votar'); // Vista de la boleta
    })->name('votar');


Route::middleware(['auth'])->group(function () {
    Route::get('/votar', [VotoController::class, 'index'])->name('votar');
    Route::post('/votar', [VotoController::class, 'guardar'])->name('votar.guardar');
});


Route::get('/estadisticas', [EstadisticasController::class, 'index']);
Route::get('/estadisticas', [App\Http\Controllers\EstadisticasController::class, 'index']);


});


