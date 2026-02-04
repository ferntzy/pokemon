<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Admin description edit routes for Pokemon (simple edit page that only updates the description)
use App\Http\Controllers\Admin\PokemonDescriptionController;

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('pokemon/{pokemon}/edit-description', [PokemonDescriptionController::class, 'edit'])->name('admin.pokemon.edit-description');
    Route::post('pokemon/{pokemon}/edit-description', [PokemonDescriptionController::class, 'update'])->name('admin.pokemon.update-description');
});
