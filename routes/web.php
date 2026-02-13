<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Government\DashboardController;
use App\Http\Controllers\Company\CollectionController;
use App\Http\Controllers\Collector\TaskController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        if (Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('government_admin')) {
            return redirect()->route('government.dashboard.index');
        } elseif (Auth::user()->hasRole('company_admin')) {
            return redirect()->route('company.collections.index');
        } else {
            return redirect()->route('collector.tasks.index');
        }
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    // Government
    Route::prefix('government')->name('government.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/reports', [DashboardController::class, 'reports'])->name('reports.index');

        // Location Management
        Route::prefix('location')->name('location.')->group(function () {
            Route::resource('regions', App\Http\Controllers\Government\Location\RegionController::class);
            Route::resource('districts', App\Http\Controllers\Government\Location\DistrictController::class);
            Route::resource('wards', App\Http\Controllers\Government\Location\WardController::class);
            Route::resource('streets', App\Http\Controllers\Government\Location\StreetController::class);
        });

        // Households
        Route::resource('households', App\Http\Controllers\Government\Household\HouseholdController::class);

        // Access Control
        Route::prefix('access-control')->name('access_control.')->group(function () {
            Route::resource('users', App\Http\Controllers\Government\AccessControl\UserController::class);
            Route::resource('roles', App\Http\Controllers\Government\AccessControl\RoleController::class)->only(['index', 'update']);
            Route::get('audit-logs', [App\Http\Controllers\Government\AccessControl\AuditLogController::class, 'index'])->name('audit_logs.index');
        });
    });

    // Company
    Route::prefix('company')->name('company.')->group(function () {
        Route::get('/collections', [CollectionController::class, 'index'])->name('collections.index');
        Route::get('/collections/create', [CollectionController::class, 'create'])->name('collections.create');
        Route::post('/collections', [CollectionController::class, 'store'])->name('collections.store');
    });

    // Collector
    Route::prefix('collector')->name('collector.')->group(function () {
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::post('/tasks/{id}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    });
});
