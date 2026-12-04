<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ProjectMemberController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('auth')->group(function () {

    // Public routes
    Route::post('/register', [AuthController::class, 'register'])->name('api.auth.register');
    Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
        Route::get('/user', [AuthController::class, 'user'])->name('api.auth.user');
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('projects', ProjectController::class);
    Route::get('/projects/{id}/members', [ProjectMemberController::class, 'index'])->name('api.projects.members.index');

    Route::get('/projects/{id}/members', [ProjectMemberController::class, 'index'])->name('api.projects.members.index');
    Route::post('/projects/{id}/members', [ProjectMemberController::class, 'store'])->name('api.projects.members.store');
    Route::delete('/projects/{id}/members/{user}', [ProjectMemberController::class, 'destroy'])->name('api.projects.members.destroy');

    Route::patch('/projects/{id}/members/{user}/role', [ProjectMemberController::class, 'updateRole'])->name('api.projects.members.update-role');

    Route::apiResource('tasks', TaskController::class);
    Route::patch('/tasks/{id}/assign', [TaskController::class, 'assign']);

    Route::apiResource('users', UserController::class);
    Route::patch('/users/{id}/role', [UserController::class, 'updateRole']);
});

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

        Route::apiResource('roles', RoleController::class);
        Route::put('roles/{id}/permissions', [RoleController::class, 'syncPermissions']);

        Route::apiResource('permissions', PermissionController::class);
});