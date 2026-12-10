<?php
use App\Http\Controllers\DemandeController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SessionController;

Route::view('/connexion', 'login')->name('login');
Route::post('/connexion', [SessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/demandes');
    Route::resource('demandes', DemandeController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::post('/deconnexion', [SessionController::class, 'destroy'])->name('logout');
});
