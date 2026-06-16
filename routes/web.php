<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RessourceController;

Route::get('/ressources/{id}', [RessourceController::class, 'show'])->name('ressources.show');

Route::get('/ressources', [RessourceController::class, 'index'])->name('ressources.index');