<?php

use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\GoogleAnalyticsController;
use App\Http\Controllers\Backend\ModelController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Frontend\CatalogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Auth forms
Auth::routes([
    'reset' => false,
    'confirm' => false,
]);

// Backend
Route::prefix('admin')->as('backend.')->middleware('auth')->group(function () {
    // Profile
    Route::singleton('profile', ProfileController::class)->except('edit')->destroyable();

    // Google Analytics
    Route::controller(GoogleAnalyticsController::class)->group(function () {
        Route::get('google-analytics/overview', 'overview')->name('google-analytics.overview');
        Route::get('google-analytics/urls', 'urls')->name('google-analytics.urls');
        Route::get('google-analytics/locations', 'locations')->name('google-analytics.locations');
        Route::get('google-analytics/languages', 'languages')->name('google-analytics.languages');
        Route::get('google-analytics/browsers', 'browsers')->name('google-analytics.browsers');
        Route::get('google-analytics/operating-systems', 'operatingSystems')->name('google-analytics.operating-systems');
        Route::get('google-analytics/device-categories', 'deviceCategories')->name('google-analytics.device-categories');

        // User is admin and analytics viewID is set
        Route::middleware('can:sync')->group(function () {
            Route::get('google-analytics/sync/overview', 'syncOverview')->name('google-analytics.sync.overview');
            Route::get('google-analytics/sync/urls', 'syncUrls')->name('google-analytics.sync.urls');
            Route::get('google-analytics/sync/locations', 'syncLocations')->name('google-analytics.sync.locations');
            Route::get('google-analytics/sync/languages', 'syncLanguages')->name('google-analytics.sync.languages');
            Route::get('google-analytics/sync/browsers', 'syncBrowsers')->name('google-analytics.sync.browsers');
            Route::get('google-analytics/sync/operating-systems', 'syncOperatingSystems')->name('google-analytics.sync.operating-systems');
            Route::get('google-analytics/sync/device-categories', 'syncDeviceCategories')->name('google-analytics.sync.device-categories');
        });
    });

    // Products
    Route::controller(ProductController::class)->group(function () {
        Route::get('products', 'index')->name('products.index');
        Route::get('products/create', 'create')->name('products.create');
        Route::post('products', 'store')->name('products.store');
        Route::get('products/{product}', 'show')->name('products.show')->withTrashed();
        Route::get('products/{product}/edit', 'edit')->name('products.edit')->middleware('can:update,product');
        Route::match(['put', 'patch'], 'products/{product}', 'update')->name('products.update')->middleware('can:update,product');
        Route::delete('products/{product}', 'destroy')->name('products.destroy')->middleware('can:delete,product');
        Route::patch('products/{product}/restore', 'restore')->name('products.restore')->middleware('can:restore,product')->withTrashed();
        Route::delete('products/{product}/force-delete', 'forceDelete')->name('products.forceDelete')->middleware('can:forceDelete,product')->withTrashed();
    });

    // Categories
    Route::controller(CategoryController::class)->group(function () {
        Route::get('categories', 'index')->name('categories.index');
        Route::get('categories/create', 'create')->name('categories.create');
        Route::post('categories', 'store')->name('categories.store');
        Route::get('categories/{category}/edit', 'edit')->name('categories.edit')->middleware('can:update,category');
        Route::match(['put', 'patch'], 'categories/{category}', 'update')->name('categories.update')->middleware('can:update,category');
        Route::delete('categories/{category}', 'destroy')->name('categories.destroy')->middleware('can:delete,category');
        Route::patch('categories/{category}/restore', 'restore')->name('categories.restore')->middleware('can:restore,category')->withTrashed();
        Route::delete('categories/{category}/force-delete', 'forceDelete')->name('categories.forceDelete')->middleware('can:forceDelete,category')->withTrashed();
    });

    // Models
    Route::controller(ModelController::class)->group(function () {
        Route::get('models', 'index')->name('models.index');
        Route::get('models/create', 'create')->name('models.create');
        Route::post('models', 'store')->name('models.store');
        Route::get('models/{model}/edit', 'edit')->name('models.edit')->middleware('can:update,model');
        Route::match(['put', 'patch'], 'models/{model}', 'update')->name('models.update')->middleware('can:update,model');
        Route::delete('models/{model}', 'destroy')->name('models.destroy')->middleware('can:delete,model');
        Route::patch('models/{model}/restore', 'restore')->name('models.restore')->middleware('can:restore,model')->withTrashed();
        Route::delete('models/{model}/force-delete', 'forceDelete')->name('models.forceDelete')->middleware('can:forceDelete,model')->withTrashed();
    });

    // Brands
    Route::controller(BrandController::class)->group(function () {
        Route::get('brands', 'index')->name('brands.index');
        Route::get('brands/create', 'create')->name('brands.create');
        Route::post('brands', 'store')->name('brands.store');
        Route::get('brands/{brand}/edit', 'edit')->name('brands.edit')->middleware('can:update,brand');
        Route::match(['put', 'patch'], 'brands/{brand}', 'update')->name('brands.update')->middleware('can:update,brand');
        Route::delete('brands/{brand}', 'destroy')->name('brands.destroy')->middleware('can:delete,brand');
        Route::patch('brands/{brand}/restore', 'restore')->name('brands.restore')->middleware('can:restore,brand')->withTrashed();
        Route::delete('brands/{brand}/force-delete', 'forceDelete')->name('brands.forceDelete')->middleware('can:forceDelete,brand')->withTrashed();
    });

    // Users
    Route::controller(UserController::class)->group(function () {
        Route::get('users', 'index')->name('users.index');
        Route::get('users/create', 'create')->name('users.create')->middleware('can:create,App\Models\User');
        Route::post('users', 'store')->name('users.store')->middleware('can:create,App\Models\User');
        Route::get('users/{user}/edit', 'edit')->name('users.edit')->middleware('can:update,user');
        Route::match(['put', 'patch'], 'users/{user}', 'update')->name('users.update')->middleware('can:update,user');
        Route::delete('users/{user}', 'destroy')->name('users.destroy')->middleware('can:delete,user');
        Route::patch('users/{user}/restore', 'restore')->name('users.restore')->middleware('can:restore,user')->withTrashed();
        Route::delete('users/{user}/force-delete', 'forceDelete')->name('users.forceDelete')->middleware('can:forceDelete,user')->withTrashed();
    });
});

// Frontend
Route::name('frontend.')->group(function () {
    // Catalog
    Route::controller(CatalogController::class)->group(function () {
        Route::get('/', 'index')->name('home');
        Route::get('/b/{brand:slug}/{model:slug?}/{path?}', 'category')->where('path', '.*')->name('brand.category');
        Route::get('/c/{path}', 'category')->where('path', '.*')->name('category');
        Route::get('/p/{product:slug}', 'product')->name('product');
    });
});
