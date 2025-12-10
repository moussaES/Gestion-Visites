<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoriqueVisitesController;
use App\Http\Controllers\GestionClientController;
use App\Http\Controllers\EnregistrementVisitesController;
use App\Http\Controllers\GestionRolesController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Routes d'authentification
Auth::routes();

// Route de base - redirection vers dashboard si authentifié
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Routes protégées par middleware auth
Route::middleware(['auth'])->group(function () {
    
    // Routes accessibles à tous les utilisateurs authentifiés
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Routes pour l'enregistrement des visites (tous les rôles)
    Route::get('/enregistrement-visites', [EnregistrementVisitesController::class, 'index'])->name('enregistrement-visites');
    Route::post('/visites/store', [EnregistrementVisitesController::class, 'store'])->name('visites.store');
    
    // Routes pour l'historique des visites (tous les rôles)
    Route::get('/historique-visites', [HistoriqueVisitesController::class, 'index'])->name('historique-visites');
    Route::post('/visites/{id}/depart', [HistoriqueVisitesController::class, 'enregistrerDepart'])->name('visites.depart');
    Route::get('/visites/en-cours', [HistoriqueVisitesController::class, 'enCours'])->name('visites.en-cours');
    
    // Routes pour la gestion des clients (manager et admin uniquement)
    Route::middleware(['role:admin,manager'])->group(function () {
        Route::get('/gestion-clients', [GestionClientController::class, 'index'])->name('gestion-clients');
        Route::get('/clients/create', [GestionClientController::class, 'create'])->name('clients.create');
        Route::post('/clients', [GestionClientController::class, 'store'])->name('clients.store');
        Route::get('/clients/{client}/edit', [GestionClientController::class, 'edit'])->name('clients.edit');
        Route::put('/clients/{client}', [GestionClientController::class, 'update'])->name('clients.update');
        Route::delete('/clients/{client}', [GestionClientController::class, 'destroy'])->name('clients.destroy');
    });
    
    // Routes pour la gestion des rôles (admin uniquement)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/gestion-roles', [GestionRolesController::class, 'index'])->name('gestion-roles');
        Route::post('/users', [GestionRolesController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [GestionRolesController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [GestionRolesController::class, 'destroy'])->name('users.destroy');
    });
});

