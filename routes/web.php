<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\VigiaController;



Route::get('/', function () {
    return view('welcome');
});



Route::middleware(['auth', 'verified'])->group(function () {


    // =========================
    // DASHBOARD
    // =========================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');



    // =========================
    // HORÁRIOS
    // =========================

    // Apenas administrador cria, edita e exclui

Route::middleware('admin')->group(function(){

    Route::resource('horarios', HorarioController::class)
        ->except(['index']);

});


// Todos podem visualizar

Route::get('/horarios',
[HorarioController::class,'index'])
->name('horarios.index');



    // =========================
    // RESERVAS
    // =========================

    Route::post('/reservar/{id}', 
        [ReservaController::class, 'reservar'])
        ->name('reservar');


    Route::get('/reservas',
        [ReservaController::class, 'minhasReservas'])
        ->name('reservas');



    // =========================
    // VIGIA
    // =========================

    Route::post('/vigia/iniciar/{id}',
        [VigiaController::class, 'iniciar'])
        ->name('vigia.iniciar');


    Route::post('/vigia/finalizar/{id}',
        [VigiaController::class, 'finalizar'])
        ->name('vigia.finalizar');



    // =========================
    // PERFIL
    // =========================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');


    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');


    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


});


require __DIR__.'/auth.php';