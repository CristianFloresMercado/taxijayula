<?php

use App\Http\Controllers\Admin\AutoController;
use App\Http\Controllers\Admin\CompaniaController;
use App\Http\Controllers\Admin\DestinoController;
use App\Http\Controllers\Admin\EquipoController;
use App\Http\Controllers\Admin\ServicioController;
use App\Models\Compania;
use App\Models\Destino;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;


Route::get('/', function () {
     $compania = Compania::first();
    return view('welcome', compact('compania'));

})->name('home');

Route::get('/nosotros', function () {
    $compania = Compania::first();
    return view('nosotros', compact('compania'));
})->name('nosotros');

Route::get('/equipo', function () {
    return view('equipo');
})->name('equipo');

Route::get('/otros', function () {
    return view('otros');
})->name('otros');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

Route::get('/destino', function () {
    $destinos = Destino::all();
    return view('destino', compact('destinos'));
})->name('destino');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');





Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::resource('companias', CompaniaController::class)->middleware(['auth', 'verified']);
Route::resource('autos', AutoController::class)->middleware(['auth', 'verified']);
Route::resource('destinos', DestinoController::class)->middleware(['auth', 'verified']);
Route::resource('equipos', EquipoController::class)->middleware(['auth', 'verified']);
Route::resource('servicios', ServicioController::class)->middleware(['auth', 'verified']);

require __DIR__.'/auth.php';
