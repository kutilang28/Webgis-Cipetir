<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Middleware\AdminAuth;

// ==========================================
// Public Portal Routes (2 Main Features)
// ==========================================
Route::get('/', [App\Http\Controllers\Public\VirtualTourController::class, 'index'])->name('home');
Route::get('/webgis', [App\Http\Controllers\Public\WebgisController::class, 'index'])->name('webgis');
Route::redirect('/jelajah', '/webgis', 301);

// ==========================================
// Admin Area Routes
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [LoginController::class, 'login']);
    Route::post('logout', [LoginController::class, 'logout'])->name('admin.logout');

    // Protected Admin Routes
    Route::middleware(AdminAuth::class)->group(function () {
        // Dashboard
        Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

        // WebGIS Locations CRUD & GeoJSON Layer Management
        Route::post('locations/geojson', [App\Http\Controllers\Admin\ProductionLocationController::class, 'uploadGeoJson'])
            ->name('admin.locations.geojson.upload');
        Route::delete('locations/geojson/{filename}', [App\Http\Controllers\Admin\ProductionLocationController::class, 'deleteGeoJson'])
            ->where('filename', '[A-Za-z0-9._-]+')
            ->name('admin.locations.geojson.destroy');
        Route::resource('locations', App\Http\Controllers\Admin\ProductionLocationController::class)
            ->except(['show'])
            ->names([
                'index' => 'admin.locations.index',
                'create' => 'admin.locations.create',
                'store' => 'admin.locations.store',
                'edit' => 'admin.locations.edit',
                'update' => 'admin.locations.update',
                'destroy' => 'admin.locations.destroy',
            ]);

        // Virtual Tour 360 CRUD
        Route::resource('virtual-tours', App\Http\Controllers\Admin\VirtualTourController::class)
            ->parameters(['virtual-tours' => 'virtualTour'])
            ->names([
                'index' => 'admin.virtual-tours.index',
                'create' => 'admin.virtual-tours.create',
                'store' => 'admin.virtual-tours.store',
                'show' => 'admin.virtual-tours.show',
                'edit' => 'admin.virtual-tours.edit',
                'update' => 'admin.virtual-tours.update',
                'destroy' => 'admin.virtual-tours.destroy',
            ]);
        Route::patch('virtual-tours/{virtualTour}/toggle-active', [App\Http\Controllers\Admin\VirtualTourController::class, 'toggleActive'])
            ->name('admin.virtual-tours.toggle-active');

        // Settings / Profile
        Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
        Route::put('settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
    });
});
