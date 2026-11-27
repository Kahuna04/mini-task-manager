<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('projects.index');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('projects.index');
    })->name('dashboard');

    // Projects CRUD
    Route::resource('projects', ProjectController::class);

    // Tasks nested routes
    Route::prefix('projects/{project}')->name('projects.tasks.')->group(function () {
        Route::post('tasks', [TaskController::class, 'store'])->name('store');
        Route::get('tasks/{task}/edit', [TaskController::class, 'edit'])->name('edit');
        Route::put('tasks/{task}', [TaskController::class, 'update'])->name('update');
        Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('toggle');
        Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('destroy');

        // Trashed tasks & recovery
        Route::get('trash', [TaskController::class, 'trash'])->name('trash');
        Route::post('trash/{taskId}/restore', [TaskController::class, 'restore'])->name('restore');
        Route::delete('trash/{taskId}/force-delete', [TaskController::class, 'forceDelete'])->name('force-delete');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
