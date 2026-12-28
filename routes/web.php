<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\UserController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| Authenticated Dashboard Routes
|--------------------------------------------------------------------------
|
| The account activation middleware is applied globally to the web
| middleware group in bootstrap/app.php.
|
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard Dispatcher
    |--------------------------------------------------------------------------
    |
    | Redirect authenticated users to their respective dashboards.
    |
    */

    Route::get('/dashboard', function () {

        $user = request()->user();

        if ($user->hasAnyRole('owner')) {
            return redirect()->route('owner.dashboard');
        }

        if ($user->hasAnyRole('pharmacy_manager')) {
            return redirect()->route('manager.dashboard');
        }

        if ($user->hasAnyRole('pharmacist')) {
            return redirect()->route('pharmacist.dashboard');
        }

        if ($user->hasAnyRole('inventory_manager')) {
            return redirect()->route('inventory.dashboard');
        }

        if ($user->hasAnyRole('cashier')) {
            return redirect()->route('cashier.dashboard');
        }

        abort(403, 'Your account does not have an assigned dashboard.');

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | System Owner
    |--------------------------------------------------------------------------
    */

    Route::prefix('owner')
    ->name('owner.')
    ->middleware('role:owner')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | System Owner Dashboard
        |--------------------------------------------------------------------------
        */

        Route::view('/dashboard', 'dashboards.owner')
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Employee Management
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->middleware('permission:users.create')
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:users.create')
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->middleware('permission:users.update')
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->middleware('permission:users.update')
            ->name('users.update');

        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->middleware('permission:users.deactivate')
            ->name('users.toggle-status');

        Route::post('/users/{user}/password-reset', [UserController::class, 'sendPasswordReset'])
            ->middleware('permission:users.reset_password')
            ->name('users.password-reset');

    });


    /*
    |--------------------------------------------------------------------------
    | Pharmacy Manager
    |--------------------------------------------------------------------------
    */

    Route::prefix('manager')
        ->name('manager.')
        ->middleware('role:pharmacy_manager')
        ->group(function () {

            Route::view('/dashboard', 'dashboards.manager')
                ->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | Pharmacist
    |--------------------------------------------------------------------------
    */

    Route::prefix('pharmacist')
        ->name('pharmacist.')
        ->middleware('role:pharmacist')
        ->group(function () {

            Route::view('/dashboard', 'dashboards.pharmacist')
                ->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | Inventory Manager
    |--------------------------------------------------------------------------
    */

    Route::prefix('inventory')
        ->name('inventory.')
        ->middleware('role:inventory_manager')
        ->group(function () {

            Route::view('/dashboard', 'dashboards.inventory')
                ->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | Cashier
    |--------------------------------------------------------------------------
    */

    Route::prefix('cashier')
        ->name('cashier.')
        ->middleware('role:cashier')
        ->group(function () {

            Route::view('/dashboard', 'dashboards.cashier')
                ->name('dashboard');

        });

});