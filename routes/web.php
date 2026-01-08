<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventoWebController;
use App\Http\Controllers\PonenteWebController;
use App\Http\Controllers\AsistenteWebController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/eventos', [EventoWebController::class, 'index'])->name('eventos');
Route::post('/eventos', [EventoWebController::class, 'store']);
Route::get('/eventos/create', [EventoWebController::class, 'create'])->name('eventos-create');
Route::get('/eventos/{id}/edit', [EventoWebController::class, 'edit'])->name('eventos-edit');
Route::put('/eventos/{id}', [EventoWebController::class, 'update'])->name('eventos-update');
Route::delete('/eventos/{id}', [EventoWebController::class, 'destroy'])->name('eventos-delete');


Route::get('/ponentes', [PonenteWebController::class, 'index'])->name('ponentes');
Route::post('/ponentes', [PonenteWebController::class, 'store']);
Route::get('/ponentes/create', [PonenteWebController::class, 'create'])->name('ponentes-create');
Route::get('/ponentes/{id}/edit', [PonenteWebController::class, 'edit'])->name('ponentes-edit');
Route::put('/ponentes/{id}', [PonenteWebController::class, 'update'])->name('ponentes-update');
Route::delete('/ponentes/{id}', [PonenteWebController::class, 'destroy'])->name('ponentes-delete');


Route::get('/asistentes', [AsistenteWebController::class, 'index'])->name('asistentes');
Route::post('/asistentes', [AsistenteWebController::class, 'store']);
Route::get('/asistentes/create', [AsistenteWebController::class, 'create'])->name('asistentes-create');
Route::get('/asistentes/{id}/edit', [AsistenteWebController::class, 'edit'])->name('asistentes-edit');
Route::put('/asistentes/{id}', [AsistenteWebController::class, 'update'])->name('asistentes-update');
Route::delete('/asistentes/{id}', [AsistenteWebController::class, 'destroy'])->name('asistentes-delete');