<?php
use App\Http\Controllers\DemandeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/demandes');
Route::resource('demandes', DemandeController::class)->only(['index', 'create', 'store', 'show']);
