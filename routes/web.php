<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'administrator'], function () {
    Route::group(['middleware' => ['auth:sanctum',config('jetstream.auth_session'),'verified','role:super-admin|admin']], function () {
        Route::get('/', [App\Http\Controllers\Administrator\IndexController::class, 'dashboard'])->name('admin-dashboard');

        //Items
        Route::get('/items', [App\Http\Controllers\Administrator\ItemController::class, 'index'])->name('admin-items');
        Route::get('/import-items', [App\Http\Controllers\Administrator\ItemController::class, 'import'])->name('admin-import-items');
        Route::post('/import-items', [App\Http\Controllers\Administrator\ItemController::class, 'importSave'])->name('admin-save-import-items');
        Route::get('/items/trash', [App\Http\Controllers\Administrator\ItemController::class, 'trash'])->name('admin-trash-items');
        Route::get('/add-item', [App\Http\Controllers\Administrator\ItemController::class, 'add'])->name('admin-add-item');
        Route::post('/create-item', [App\Http\Controllers\Administrator\ItemController::class, 'create'])->name('admin-create-item');
        Route::get('/item/{uuid}', [App\Http\Controllers\Administrator\ItemController::class, 'show'])->name('admin-show-item');
        Route::put('/update-item', [App\Http\Controllers\Administrator\ItemController::class, 'update'])->name('admin-update-item');
        Route::delete('/delete-item', [App\Http\Controllers\Administrator\ItemController::class, 'delete'])->name('admin-delete-item');
        Route::put('/restore-item', [App\Http\Controllers\Administrator\ItemController::class, 'restore'])->name('admin-restore-item');
        Route::put('/restore-all-item', [App\Http\Controllers\Administrator\ItemController::class, 'restoreAll'])->name('admin-restore-all-item');

        //Products
        Route::get('/products', [App\Http\Controllers\Administrator\ProductController::class, 'index'])->name('admin-products');
        Route::get('/products/trash', [App\Http\Controllers\Administrator\ProductController::class, 'trash'])->name('admin-trash-products');
        Route::get('/add-product', [App\Http\Controllers\Administrator\ProductController::class, 'add'])->name('admin-add-product');
        Route::post('/create-product', [App\Http\Controllers\Administrator\ProductController::class, 'create'])->name('admin-create-product');
        Route::get('/product/{uuid}', [App\Http\Controllers\Administrator\ProductController::class, 'show'])->name('admin-show-product');
        Route::put('/update-product', [App\Http\Controllers\Administrator\ProductController::class, 'update'])->name('admin-update-product');
        Route::delete('/delete-product', [App\Http\Controllers\Administrator\ProductController::class, 'delete'])->name('admin-delete-product');
        Route::put('/restore-product', [App\Http\Controllers\Administrator\ProductController::class, 'restore'])->name('admin-restore-product');
        Route::put('/restore-all-product', [App\Http\Controllers\Administrator\ProductController::class, 'restoreAll'])->name('admin-restore-all-product');
        Route::post('/get-variations-by-config-id', [App\Http\Controllers\Administrator\ProductController::class, 'getVariationsByConfigId'])->name('admin-get-variations-by-config-id');
        
        //Categories
        Route::get('/categories', [App\Http\Controllers\Administrator\CategoryController::class, 'index'])->name('admin-categories');
        Route::get('/trash-categories', [App\Http\Controllers\Administrator\CategoryController::class, 'trash'])->name('admin-trash-categories');
        Route::get('/category/{uuid}', [App\Http\Controllers\Administrator\CategoryController::class, 'show'])->name('admin-category');
        Route::post('/create-category', [App\Http\Controllers\Administrator\CategoryController::class, 'create'])->name('admin-create-category');
        Route::put('/update-category', [App\Http\Controllers\Administrator\CategoryController::class, 'update'])->name('admin-update-category');
        Route::delete('/delete-category', [App\Http\Controllers\Administrator\CategoryController::class, 'delete'])->name('admin-delete-category');
        Route::put('/restore-category', [App\Http\Controllers\Administrator\CategoryController::class, 'restore'])->name('admin-restore-category');
        Route::put('/restore-all-category', [App\Http\Controllers\Administrator\CategoryController::class, 'restoreAll'])->name('admin-restore-all-category');

        //Brands
        Route::get('/brands', [App\Http\Controllers\Administrator\BrandController::class, 'index'])->name('admin-brands');
        Route::get('/import-brands', [App\Http\Controllers\Administrator\BrandController::class, 'import'])->name('admin-import-brands');
        Route::post('/import-brands', [App\Http\Controllers\Administrator\BrandController::class, 'importSave'])->name('admin-save-import-brands');
        Route::get('/trash-brands', [App\Http\Controllers\Administrator\BrandController::class, 'trash'])->name('admin-trash-brands');
        Route::get('/add-brand', [App\Http\Controllers\Administrator\BrandController::class, 'add'])->name('admin-add-brand');  
        Route::get('/brand/{uuid}', [App\Http\Controllers\Administrator\BrandController::class, 'show'])->name('admin-view-brand');
        Route::post('/create-brand', [App\Http\Controllers\Administrator\BrandController::class, 'create'])->name('admin-create-brand');
        Route::put('/update-brand', [App\Http\Controllers\Administrator\BrandController::class, 'update'])->name('admin-update-brand');
        Route::delete('/delete-brand', [App\Http\Controllers\Administrator\BrandController::class, 'delete'])->name('admin-delete-brand');
        Route::put('/restore-brand', [App\Http\Controllers\Administrator\BrandController::class, 'restore'])->name('admin-restore-brand');
        Route::put('/restore-all-brand', [App\Http\Controllers\Administrator\BrandController::class, 'restoreAll'])->name('admin-restore-all-brand');

        //Series
        Route::get('/series', [App\Http\Controllers\Administrator\SeriesController::class, 'index'])->name('admin-series');
        Route::get('/trash-series', [App\Http\Controllers\Administrator\SeriesController::class, 'trash'])->name('admin-trash-series');
        Route::get('/import-series', [App\Http\Controllers\Administrator\SeriesController::class, 'import'])->name('admin-import-series');
        Route::post('/import-series', [App\Http\Controllers\Administrator\SeriesController::class, 'importSave'])->name('admin-save-import-series');
        Route::get('/add-series', [App\Http\Controllers\Administrator\SeriesController::class, 'add'])->name('admin-add-series');
        Route::get('/series/{uuid}', [App\Http\Controllers\Administrator\SeriesController::class, 'show'])->name('admin-view-series');
        Route::post('/create-series', [App\Http\Controllers\Administrator\SeriesController::class, 'create'])->name('admin-create-series');
        Route::put('/update-series', [App\Http\Controllers\Administrator\SeriesController::class, 'update'])->name('admin-update-series');
        Route::delete('/delete-series', [App\Http\Controllers\Administrator\SeriesController::class, 'delete'])->name('admin-delete-series');
        Route::put('/restore-series', [App\Http\Controllers\Administrator\SeriesController::class, 'restore'])->name('admin-restore-series');
        Route::put('/restore-all-series', [App\Http\Controllers\Administrator\SeriesController::class, 'restoreAll'])->name('admin-restore-all-series');

        //Configuration
        Route::get('/configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'index'])->name('admin-configurations');
        Route::get('/trash-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'trash'])->name('admin-trash-configurations');
        Route::get('/add-configuration', [App\Http\Controllers\Administrator\ConfigurationController::class, 'add'])->name('admin-add-configuration');
        Route::get('/configuration/{uuid}', [App\Http\Controllers\Administrator\ConfigurationController::class, 'show'])->name('admin-view-configuration');
        Route::post('/create-configuration', [App\Http\Controllers\Administrator\ConfigurationController::class, 'create'])->name('admin-create-configuration');
        Route::put('/update-configuration', [App\Http\Controllers\Administrator\ConfigurationController::class, 'update'])->name('admin-update-configuration');
        Route::delete('/delete-configuration', [App\Http\Controllers\Administrator\ConfigurationController::class, 'delete'])->name('admin-delete-configuration');
        Route::put('/restore-configuration', [App\Http\Controllers\Administrator\ConfigurationController::class, 'restore'])->name('admin-restore-configuration');
        Route::put('/restore-all-configuration', [App\Http\Controllers\Administrator\ConfigurationController::class, 'restoreAll'])->name('admin-restore-all-configuration');

        //Variation
        Route::get('/variations', [App\Http\Controllers\Administrator\VariationController::class, 'index'])->name('admin-variations');
        Route::get('/trash-variations', [App\Http\Controllers\Administrator\VariationController::class, 'trash'])->name('admin-trash-variations');
        Route::get('/add-variation', [App\Http\Controllers\Administrator\VariationController::class, 'add'])->name('admin-add-variation');
        Route::get('/variation/{uuid}', [App\Http\Controllers\Administrator\VariationController::class, 'show'])->name('admin-view-variation');
        Route::post('/create-variation', [App\Http\Controllers\Administrator\VariationController::class, 'create'])->name('admin-create-variation');
        Route::put('/update-variation', [App\Http\Controllers\Administrator\VariationController::class, 'update'])->name('admin-update-variation');
        Route::delete('/delete-variation', [App\Http\Controllers\Administrator\VariationController::class, 'delete'])->name('admin-delete-variation');
        Route::put('/restore-variation', [App\Http\Controllers\Administrator\VariationController::class, 'restore'])->name('admin-restore-variation');
        Route::put('/restore-all-variation', [App\Http\Controllers\Administrator\VariationController::class, 'restoreAll'])->name('admin-restore-all-variation');

        //Products
        Route::get('/products', [App\Http\Controllers\Administrator\ProductController::class, 'index'])->name('admin-products');
        Route::get('/import-products', [App\Http\Controllers\Administrator\ProductController::class, 'import'])->name('admin-import-products');
        Route::post('/import-products', [App\Http\Controllers\Administrator\ProductController::class, 'importSave'])->name('admin-save-import-products');
        Route::get('/trash-products', [App\Http\Controllers\Administrator\ProductController::class, 'trash'])->name('admin-trash-products');
        Route::get('/add-product', [App\Http\Controllers\Administrator\ProductController::class, 'add'])->name('admin-add-product');  
        Route::get('/product/{uuid}', [App\Http\Controllers\Administrator\ProductController::class, 'show'])->name('admin-view-product');
        Route::post('/create-product', [App\Http\Controllers\Administrator\ProductController::class, 'create'])->name('admin-create-product');
        Route::put('/update-product', [App\Http\Controllers\Administrator\ProductController::class, 'update'])->name('admin-update-product');
        Route::delete('/delete-product', [App\Http\Controllers\Administrator\ProductController::class, 'delete'])->name('admin-delete-product');
        Route::put('/restore-product', [App\Http\Controllers\Administrator\ProductController::class, 'restore'])->name('admin-restore-product');
        Route::put('/restore-all-product', [App\Http\Controllers\Administrator\ProductController::class, 'restoreAll'])->name('admin-restore-all-product');

        //Configuration
        Route::get('/configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'index'])->name('admin-configurations');
        Route::get('/trash-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'trash'])->name('admin-trash-configurations');
        Route::get('/add-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'add'])->name('admin-add-configurations');
        Route::get('/configurations/{uuid}', [App\Http\Controllers\Administrator\ConfigurationController::class, 'show'])->name('admin-view-configurations');
        Route::post('/create-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'create'])->name('admin-create-configurations');
        Route::put('/update-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'update'])->name('admin-update-configurations');
        Route::delete('/delete-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'delete'])->name('admin-delete-configurations');
        Route::put('/restore-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'restore'])->name('admin-restore-configurations');
        Route::put('/restore-all-configurations', [App\Http\Controllers\Administrator\ConfigurationController::class, 'restoreAll'])->name('admin-restore-all-configurations');

        //Pages
        Route::get('/pages', [App\Http\Controllers\Administrator\PageController::class, 'index'])->name('admin-pages');
        Route::get('/trash-pages', [App\Http\Controllers\Administrator\PageController::class, 'trash'])->name('admin-trash-pages');
        Route::get('/page/{uuid}', [App\Http\Controllers\Administrator\PageController::class, 'show'])->name('admin-page');
        Route::post('/create-page', [App\Http\Controllers\Administrator\PageController::class, 'create'])->name('admin-create-page');
        Route::put('/update-page', [App\Http\Controllers\Administrator\PageController::class, 'update'])->name('admin-update-page');
        Route::delete('/delete-page', [App\Http\Controllers\Administrator\PageController::class, 'delete'])->name('admin-delete-page');
        Route::put('/restore-page', [App\Http\Controllers\Administrator\PageController::class, 'restore'])->name('admin-restore-page');
        Route::put('/restore-all-page', [App\Http\Controllers\Administrator\PageController::class, 'restoreAll'])->name('admin-restore-all-page');

        //Adpages
         Route::get('/adpages', [App\Http\Controllers\Administrator\AdpageController::class, 'index'])->name('admin-adpages');
        Route::get('/trash-adpages', [App\Http\Controllers\Administrator\AdpageController::class, 'trash'])->name('admin-trash-adpages');
        Route::get('/adpage/{uuid}', [App\Http\Controllers\Administrator\AdpageController::class, 'show'])->name('admin-adpage');
        Route::post('/create-adpage', [App\Http\Controllers\Administrator\AdpageController::class, 'create'])->name('admin-create-adpage');
        Route::put('/update-adpage', [App\Http\Controllers\Administrator\AdpageController::class, 'update'])->name('admin-update-adpage');
        Route::delete('/delete-adpage', [App\Http\Controllers\Administrator\AdpageController::class, 'delete'])->name('admin-delete-adpage');
        Route::put('/restore-adpage', [App\Http\Controllers\Administrator\AdpageController::class, 'restore'])->name('admin-restore-adpage');
        Route::put('/restore-all-adpage', [App\Http\Controllers\Administrator\AdpageController::class, 'restoreAll'])->name('admin-restore-all-adpage');

        //Media
        Route::get('/media', [App\Http\Controllers\Administrator\MediaController::class, 'index'])->name('admin-media');
        Route::get('/view-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'view'])->name('admin-view-file');
        Route::post('/upload', [App\Http\Controllers\Administrator\MediaController::class, 'save'])->name('admin-save-media');
        Route::post('/save-file', [App\Http\Controllers\Administrator\MediaController::class, 'updateFile'])->name('admin-save-file');
        Route::get('/delete-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'delete'])->name('admin-delete-file');
        Route::post('/search-media', [App\Http\Controllers\Administrator\MediaController::class, 'search'])->name('admin-search-media');
        //Settings
        Route::get('/settings', [App\Http\Controllers\Administrator\SettingController::class, 'show'])->name('admin-settings');
        Route::post('/save-settings', [App\Http\Controllers\Administrator\SettingController::class, 'save'])->name('admin-save-settings');

        //Cities
        Route::get('/import-cities', [App\Http\Controllers\Administrator\CityController::class, 'import'])->name('admin-import-cities');
        Route::post('/import-cities', [App\Http\Controllers\Administrator\CityController::class, 'importSave'])->name('admin-save-import-cities');

        //Import Variation
        Route::get('/import/{action}', [App\Http\Controllers\Administrator\ImportController::class, 'import'])->name('admin-import-variation');
        Route::post('/import-configuration', [App\Http\Controllers\Administrator\ImportController::class, 'importConfigurationSave'])->name('admin-save-import-configuration');
        Route::post('/import-variation', [App\Http\Controllers\Administrator\ImportController::class, 'importVariationSave'])->name('admin-save-import-variation');
    });
});

Route::get('/', function () {
    return view('welcome');
})->name('website');

Route::middleware(['auth:sanctum',config('jetstream.auth_session'),'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/brand/{slug}', [App\Http\Controllers\CategoryController::class, 'view'])->name('brand');
Route::get('/sell-old-used-product', [App\Http\Controllers\CategoryController::class, 'sell'])->name('selling-category');
Route::get('/buy-old-used-product', [App\Http\Controllers\CategoryController::class, 'buy'])->name('buying-category');
