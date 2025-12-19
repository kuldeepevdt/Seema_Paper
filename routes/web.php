<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AdminController::class, 'login'])->name('login');
Route::post('/loginAdmin', [AuthController::class, 'loginAdmin'])->name('login.admin');

/*
|--------------------------------------------------------------------------
| Protected Routes (After Login)
|--------------------------------------------------------------------------
*/
Route::middleware('admin.auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Role routes
    Route::get('/role/view', [AdminController::class, 'role_view'])
        ->name('admin.role.view');

    Route::get('/role/create', [AdminController::class, 'role_create'])
        ->name('admin.role.create');

    Route::post('/role/save', [AdminController::class, 'role_save'])
        ->name('admin.role.store');

    Route::get('/role/edit/{id}', [AdminController::class, 'role_edit'])
        ->name('admin.role.edit');

    Route::post('/update/{id}', [AdminController::class, 'role_update'])
        ->name('admin.role.update');

    Route::delete('/role/delete/{id}', [AdminController::class, 'role_delete'])
        ->name('admin.role.destroy');

    // Permission routes
    Route::get('/roles/{role}/permissions', [AdminController::class, 'assignPermission'])
        ->name('roles.permission');

    Route::post('/roles/{role}/permissions', [AdminController::class, 'storePermission'])
        ->name('roles.permission.store');

    // Staff routes
    Route::get('/staff', [AdminController::class, 'index'])
        ->name('staff.index');

    Route::get('/create/staff', [AdminController::class, 'createStaff'])
        ->name('staff.create');

    Route::post('/create/save', [AdminController::class, 'staffSave'])
        ->name('staff.save');


            // Staff edit
        Route::get('/staff/edit/{id}', [AdminController::class, 'staffEdit'])
            ->name('staff.edit');

        // Staff update
        Route::post('/staff/update/{id}', [AdminController::class, 'staffUpdate'])
            ->name('staff.update');

        // Staff delete
        Route::delete('/staff/delete/{id}', [AdminController::class, 'staffDelete'])
            ->name('staff.delete');
    
});
