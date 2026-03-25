<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

Route::get('/', function () {
    return redirect()->route('clients.index');
});

// Q11 - Route index : afficher tous les clients
Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');

// Q14 - Route store : enregistrer un nouveau client
Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');

// Route edit : afficher le formulaire de modification
Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])->name('clients.edit');

// Route update : enregistrer la modification
Route::put('/clients/{id}', [ClientController::class, 'update'])->name('clients.update');

// Q15 - Route destroy : supprimer un client
Route::delete('/clients/{id}', [ClientController::class, 'destroy'])->name('clients.destroy');
