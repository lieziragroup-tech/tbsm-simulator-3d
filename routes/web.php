<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\SimulationApiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Guru\ScenarioController as GuruScenarioController;
use App\Http\Controllers\Siswa\SimulatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:siswa,guru,admin'])->group(function () {
    Route::get('/simulator', [SimulatorController::class, 'index'])->name('simulator.index');
    Route::get('/api/board-master', [SimulationApiController::class, 'boardMaster'])->name('api.board');
    Route::get('/api/scenarios/{scenario}', [SimulationApiController::class, 'scenarioDetail'])->name('api.scenario');
    Route::post('/api/attempts', [SimulationApiController::class, 'submitAttempt'])->name('api.attempts');
});

Route::middleware(['auth', 'role:guru,admin'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/', [GuruScenarioController::class, 'index'])->name('dashboard');
    Route::post('/scenarios', [GuruScenarioController::class, 'store'])->name('scenarios.store');
    Route::get('/reports/export', [GuruScenarioController::class, 'exportCsv'])->name('reports.export');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminUserController::class, 'index'])->name('dashboard');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
});
