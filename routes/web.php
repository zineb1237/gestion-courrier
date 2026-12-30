<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect()->route('dashboard')
            : redirect()->route('courriers.depart');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Courriers (Admin & Agent bureau d'ordre)
    Route::get('/courriers/depart', [CourrierController::class, 'depart'])->name('courriers.depart');
    Route::get('/courriers/arrivee', [CourrierController::class, 'arrivee'])->name('courriers.arrivee');
    Route::get('/courriers/recherche', [CourrierController::class, 'search'])->name('courriers.search');
    Route::post('/courriers', [CourrierController::class, 'store'])->name('courriers.store');
    Route::put('/courriers/{courrier}', [CourrierController::class, 'update'])->name('courriers.update');
    Route::delete('/courriers/{courrier}', [CourrierController::class, 'destroy'])->name('courriers.destroy');
    Route::get('/courriers/{courrier}/download', [CourrierController::class, 'download'])->name('courriers.download');

    // Référentiels rapides (Types & Divisions)
    Route::post('/types', [CourrierController::class, 'storeType'])->name('types.store');
    Route::post('/divisions', [CourrierController::class, 'storeDivision'])->name('divisions.store');

    // Administration (Administrateur uniquement)
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
