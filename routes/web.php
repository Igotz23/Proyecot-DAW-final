<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PartidaController;
use App\Http\Controllers\PistaController;
use App\Http\Controllers\PruebaController;
use App\Models\Usuario;


Route::get('/{any}', function () {
    return view('index');
})->where('any', '^(?!api|admin).*$');

Route::get('/admin')->name('layouts.app');


Route::get('/admin', [UsuarioController::class, 'index'])->name('login');
// Rutas administrativas (Laravel)
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/erabiltzaileak', [UsuarioController::class,'index'])->name('usuarios.list');
    Route::get('/partidak', [PartidaController::class,'index'])->name('partidas.list');
    Route::get('/frogak', [PruebaController::class,'index'])->name('pruebas.list');
    Route::get('/pistak', [PistaController::class,'index'])->name('pistas.list');

    //Editatzeko rutak
    Route::get('/erabiltzaileak/edit/{usuario}',[UsuarioController::class,'edit'])->name('usuarios.edit');
    Route::put('/erabiltzaileak/update/{usuario}',[UsuarioController::class,'update'])->name('usuarios.update');
    Route::put('/erabiltzaileak/updatePassword/{usuario}',[UsuarioController::class,'update'])->name('usuarios.updatePassword');

    Route::get('/partidak/edit/{partida}',[PartidaController::class,'edit'])->name('partidas.edit');
    Route::put('/partidak/update/{partida}',[PartidaController::class,'update'])->name('partidas.update');

    Route::get('/frogak/edit/{prueba}',[PruebaController::class,'edit'])->name('pruebas.edit');
    Route::put('/frogak/update/{prueba}',[PruebaController::class,'update'])->name('pruebas.update');

    Route::get('/pistak/edit/{pista}',[PistaController::class,'edit'])->name('pistas.edit');
    Route::put('/pistak/update/{pista}',[PistaController::class,'update'])->name('pistas.update');

    //Ezabatzeko rutak
    Route::delete('/erabiltzaileak/delete/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    Route::delete('/erabiltzaileak/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

    Route::delete('/partidak/delete/{partida}', [PartidaController::class, 'destroy'])->name('partidas.destroy');
    Route::delete('/partidak/{partida}', [PartidaController::class, 'destroy'])->name('partidas.destroy');

    Route::delete('/frogak/delete/{prueba}', [PruebaController::class, 'destroy'])->name('pruebas.destroy');
    Route::delete('/frogak/{prueba}', [PruebaController::class, 'destroy'])->name('pruebas.destroy');

    Route::delete('/pistak/delete/{pista}', [PistaController::class, 'destroy'])->name('pistas.destroy');
    Route::delete('/pistak/{pista}', [PistaController::class, 'destroy'])->name('pistas.destroy');

    //Sortzeko rutak, partidak izan ezik (no tiene sentido crear partidas como admin)
    Route::get('/erabiltzaileak/create',[UsuarioController::class,'create'])->name('usuarios.create');
    Route::post('/erabiltzaileak/store',[UsuarioController::class,'store'])->name('usuarios.store');

    Route::get('/frogak/create',[PruebaController::class,'create'])->name('pruebas.create');
    Route::post('/frogak/store',[PruebaController::class,'store'])->name('pruebas.store');

    Route::get('/pistak/create',[PistaController::class,'create'])->name('pistas.create');
    Route::post('/pistak/store',[PistaController::class,'store'])->name('pistas.store');
});


// Registra al usuario en la base de datos
Route::post('/register', [UsuarioController::class, 'register']);

// Logea al usuario
Route::post('/login', [UsuarioController::class, 'login']);

// Devuelve datos del usuario
Route::get('/user', [UsuarioController::class, 'authenticatedUser']);

Route::post('/logout', [AdminController::class, 'logout'])->middleware('auth');