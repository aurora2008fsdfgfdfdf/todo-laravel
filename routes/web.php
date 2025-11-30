<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;

// --- Ini PENTING untuk mendaftarkan tasks.destroy, tasks.update, tasks.store, dll. ---
// Baris ini secara otomatis membuat 7 rute CRUD standar untuk TaskController.
Route::resource('tasks', TaskController::class);

// --- Ini untuk mengatur halaman utama (localhost:8000) ---
// Rute ini memastikan saat pengguna mengakses '/', TaskController@index dipanggil.
Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store']);
Route::patch('/tasks/{task}', [TaskController::class, 'update']);
Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
Route::resource('/tasks', TaskController::class);
