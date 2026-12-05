<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\vehicleController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });
Route::get('/vehicleForm', [vehicleController::class, 'vehicleForm'])->name('vehicle.create');
Route::post('/vehicle', [vehicleController::class, 'AcceptVehicleDetails'])->name('vehicle');

require __DIR__.'/auth.php';
