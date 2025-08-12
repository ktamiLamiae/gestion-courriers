<?php

use App\Http\Controllers\CourrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeCourrierController;
use App\Http\Controllers\PointageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::get('/addUsers', function () {
//     return view('add_users');
// })->middleware(['auth', 'verified'])->name('addUsers');

Route::middleware(['auth', 'verified'])->prefix('users')->group(function() {
    Route::get('/', [UserController::class, 'index'])->name('users.index');
    Route::get('create', [UserController::class, 'create'])->name('users.create'); 
    Route::post('/', [UserController::class, 'store'])->name('users.store'); 
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'verified'])->prefix('courriers')->group(function() {
    Route::get('/', [CourrierController::class, 'index'])->name('courriers.index');
    // Route::get('/create/{type}', [CourrierController::class, 'create'])->name('courriers.create');
    Route::get('/create', [CourrierController::class, 'create'])->name('courriers.create');
    Route::post('/store', [CourrierController::class, 'store'])->name('courriers.store');

    Route::get('/{courrier}/edit', [CourrierController::class, 'edit'])->name('courriers.edit');
    Route::put('/{courrier}', [CourrierController::class, 'update'])->name('courriers.update');

    Route::get('/courriers/{courrier}', [CourrierController::class, 'show'])->name('courriers.show');
    Route::get('/archives', [CourrierController::class, 'archives'])->name('courriers.archives');

    Route::patch('/{courrier}/reactiver', [CourrierController::class, 'reactiver'])->name('courriers.reactiver');
    Route::delete('/{courrier}', [CourrierController::class, 'destroy'])->name('courriers.destroy');


    Route::get('/report', [CourrierController::class, 'report'])->name('courriers.reports');

    Route::get('/conges', [CourrierController::class, 'conges'])->name('conges.conges');
    Route::get('/conges/{conge}/edit', [CourrierController::class, 'editConge'])->name('conges.show');
    Route::put('/conges/{conge}', [CourrierController::class, 'updateConge'])->name('conges.update');


});

Route::middleware(['auth', 'verified'])->prefix('pointages')->group(function () {
    Route::get('/', [PointageController::class, 'gestionPresences'])->name('gestion-presences.gp');
    Route::post('/gestion-presences/store', [PointageController::class, 'storePointage'])->name('gestion-presences.store');
    Route::get('/gestion-conges', [PointageController::class, 'conges'])->name('conges.conges');
    Route::get('/conges/{conge}/edit', [PointageController::class, 'editConge'])->name('conges.edit');
    Route::put('/conges/{conge}', [PointageController::class, 'updateConge'])->name('conges.update');
});


Route::middleware(['auth', 'verified'])->get('/dashboard', [DashboardController::class, 'statistiques'])->name('dashboard');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/employe/courriers', [EmployeCourrierController::class, 'index'])->name('employe.courriers.index');
    Route::get('/employe/courriers/{courrier}', [EmployeCourrierController::class, 'show'])->name('employe.courriers.show');
});

Route::middleware(['auth', 'verified'])->group(function () {
    //edit Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
