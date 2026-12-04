
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | Tasks Management
    |--------------------------------------------------------------------------
    */

    Route::resource('tasks', TaskController::class);


    /*
    |--------------------------------------------------------------------------
    | Projects Management
    |--------------------------------------------------------------------------
    */

    Route::resource('projects', ProjectController::class);


    /*
    |--------------------------------------------------------------------------
    | Project Members
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/projects/{project}/members',
        [ProjectMemberController::class, 'store']
    )->name('projects.members.store');

    Route::delete(
        '/projects/{project}/members/{user}',
        [ProjectMemberController::class, 'destroy']
    )->name('projects.members.destroy');

    Route::patch(
        '/projects/{project}/members/{user}/role',
        [ProjectMemberController::class, 'updateRole']
    )->name('projects.members.update-role');


    /*
    |--------------------------------------------------------------------------
    | Team Members Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('can:view users')->group(function () {

        Route::get('/team-members', [TeamMemberController::class, 'index'])
            ->name('team-members.index');

        Route::get('/team-members/{id}', [TeamMemberController::class, 'show'])
            ->name('team-members.show');

    });


    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('can:view reports')
        ->name('reports.index');


    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */

    Route::prefix('settings')
        ->name('settings.')
        ->group(function () {

            Route::get('/', [SettingController::class, 'index'])
                ->name('index');

            Route::put('/profile', [SettingController::class, 'updateProfile'])
                ->name('profile.update');

            Route::get('/password', [SettingController::class, 'password'])
                ->name('password');

            Route::put('/password', [SettingController::class, 'updatePassword'])
                ->name('password.update');

        });

});


/*
|--------------------------------------------------------------------------
| Roles & Permissions
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'can:manage users'])
    ->prefix('roles')
    ->name('roles.')
    ->group(function () {

        Route::get('/', [RoleController::class, 'index'])
            ->name('index');

        Route::get('/{role}/edit', [RoleController::class, 'edit'])
            ->name('edit');

        Route::put('/{role}/permissions', [RoleController::class, 'updatePermissions'])
            ->name('update-permissions');

        Route::post('/assign-user', [RoleController::class, 'assignUser'])
            ->name('assign-user');

    });
