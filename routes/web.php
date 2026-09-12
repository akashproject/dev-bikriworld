<?php

use Illuminate\Support\Facades\Route;
Route::get('aa/migrate', function() {
    Artisan::call('migrate');
    $output = Artisan::output();
    dd($output);
});
Route::group(['prefix' => 'administrator'], function () {
    Route::group(['middleware' => ['auth:sanctum', config('jetstream.auth_session'), 'verified', 'role:super-admin|admin']], function () {
        Route::get('/', [App\Http\Controllers\Administrator\IndexController::class, 'dashboard'])->name('admin-dashboard');

        //Pages
        Route::get('/pages', [App\Http\Controllers\Administrator\PageController::class, 'index'])->name('admin-pages');
        Route::get('/trash-pages', [App\Http\Controllers\Administrator\PageController::class, 'trash'])->name('admin-trash-pages');
        Route::get('/page/{uuid}', [App\Http\Controllers\Administrator\PageController::class, 'show'])->name('admin-view-page');
        Route::get('/add-page', [App\Http\Controllers\Administrator\PageController::class, 'add'])->name('admin-add-page');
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

        //Attribute
        Route::get('/attributes', [App\Http\Controllers\Administrator\AttributeController::class, 'index'])->name('admin-attributes');
        Route::get('/trash-attributes', [App\Http\Controllers\Administrator\AttributeController::class, 'trash'])->name('admin-trash-attributes');
        Route::get('/add-attribute', [App\Http\Controllers\Administrator\AttributeController::class, 'add'])->name('admin-add-attribute');
        Route::get('/attribute/{uuid}', [App\Http\Controllers\Administrator\AttributeController::class, 'show'])->name('admin-view-attribute');
        Route::post('/create-attribute', [App\Http\Controllers\Administrator\AttributeController::class, 'create'])->name('admin-create-attribute');
        Route::put('/update-attribute', [App\Http\Controllers\Administrator\AttributeController::class, 'update'])->name('admin-update-attribute');
        Route::delete('/delete-attribute', [App\Http\Controllers\Administrator\AttributeController::class, 'delete'])->name('admin-delete-attribute');
        Route::put('/restore-attribute', [App\Http\Controllers\Administrator\AttributeController::class, 'restore'])->name('admin-restore-attribute');
        Route::put('/restore-all-attribute', [App\Http\Controllers\Administrator\AttributeController::class, 'restoreAll'])->name('admin-restore-all-attribute');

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
        Route::get('/trash-products', [App\Http\Controllers\Administrator\ProductController::class, 'trash'])->name('admin-trash-products');
        Route::get('/add-product', [App\Http\Controllers\Administrator\ProductController::class, 'add'])->name('admin-add-product');
        Route::get('/product/{uuid}', [App\Http\Controllers\Administrator\ProductController::class, 'show'])->name('admin-view-product');
        Route::post('/create-product', [App\Http\Controllers\Administrator\ProductController::class, 'create'])->name('admin-create-product');
        Route::put('/update-product', [App\Http\Controllers\Administrator\ProductController::class, 'update'])->name('admin-update-product');
        Route::delete('/delete-product', [App\Http\Controllers\Administrator\ProductController::class, 'delete'])->name('admin-delete-product');
        Route::put('/restore-product', [App\Http\Controllers\Administrator\ProductController::class, 'restore'])->name('admin-restore-product');
        Route::put('/restore-all-product', [App\Http\Controllers\Administrator\ProductController::class, 'restoreAll'])->name('admin-restore-all-product');
        Route::post('/get-variations-by-attribute-id', [App\Http\Controllers\Administrator\ProductController::class, 'getVariationsByAttributeId'])->name('admin-get-variations-by-config-id');
        Route::post('/save-product-veriation', [App\Http\Controllers\Administrator\ProductController::class, 'saveProductVeriation'])->name('admin-save-product-veriation');
        Route::delete('/delete-product-variant', [App\Http\Controllers\Administrator\ProductController::class, 'deleteProductVariant'])->name('admin-delete-product-variant');
        Route::put('/bulk-update-variants', [App\Http\Controllers\Administrator\ProductController::class, 'bulkUpdateVariants'])->name('admin-bulk-update-variants');
        Route::post('/generate-product-variants', [App\Http\Controllers\Administrator\ProductController::class, 'generateProductVariants'])->name('admin-generate-product-variants');
        Route::delete('/delete-all-product-variants', [App\Http\Controllers\Administrator\ProductController::class, 'deleteAllProductVariants'])->name('admin-delete-all-product-variants');

        //Devices
        Route::get('/devices', [App\Http\Controllers\Administrator\DeviceController::class, 'index'])->name('admin-devices');
        Route::get('/trash-devices', [App\Http\Controllers\Administrator\DeviceController::class, 'trash'])->name('admin-trash-devices');
        Route::get('/add-device', [App\Http\Controllers\Administrator\DeviceController::class, 'add'])->name('admin-add-device');
        Route::get('/device/{uuid}', [App\Http\Controllers\Administrator\DeviceController::class, 'show'])->name('admin-view-device');
        Route::post('/create-device', [App\Http\Controllers\Administrator\DeviceController::class, 'create'])->name('admin-create-device');
        Route::put('/update-device', [App\Http\Controllers\Administrator\DeviceController::class, 'update'])->name('admin-update-device');
        Route::delete('/delete-device', [App\Http\Controllers\Administrator\DeviceController::class, 'delete'])->name('admin-delete-device');
        Route::put('/restore-device', [App\Http\Controllers\Administrator\DeviceController::class, 'restore'])->name('admin-restore-device');
        Route::put('/restore-all-device', [App\Http\Controllers\Administrator\DeviceController::class, 'restoreAll'])->name('admin-restore-all-device');
        Route::post('/get-variations-by-arrtibute-id', [App\Http\Controllers\Administrator\DeviceController::class, 'getVariationsByAttributeId'])->name('admin-get-variations-by-attribute-id');
        Route::post('/generate-device-configurations', [App\Http\Controllers\Administrator\DeviceController::class, 'generateDeviceConfigurations'])->name('admin-generate-device-configurations');
        Route::delete('/delete-all-device-configurations', [App\Http\Controllers\Administrator\DeviceController::class, 'deleteAllDeviceConfigurations'])->name('admin-delete-all-device-configurations');
        Route::delete('/delete-device-configuration', [App\Http\Controllers\Administrator\DeviceController::class, 'deleteDeviceConfiguration'])->name('admin-delete-device-configuration');
        Route::put('/bulk-update-configurations', [App\Http\Controllers\Administrator\DeviceController::class, 'bulkUpdateConfigurations'])->name('admin-bulk-update-configurations');
        Route::post('/assign-device-questions', [App\Http\Controllers\Administrator\DeviceController::class, 'assignDeviceQuestions'])->name('admin-assign-device-questions');
        Route::post('/get-questions-by-set-id', [App\Http\Controllers\Administrator\DeviceController::class, 'getQuestionsBySetId'])->name('admin-get-questions-by-set-id');
        Route::delete('/delete-all-device-conditions', [App\Http\Controllers\Administrator\DeviceController::class, 'deleteAllDeviceConditions'])->name('admin-delete-all-device-conditions');
        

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
        Route::post('/import-attribute', [App\Http\Controllers\Administrator\ImportController::class, 'importAttributeSave'])->name('admin-save-import-attribute');
        Route::post('/import-variation', [App\Http\Controllers\Administrator\ImportController::class, 'importVariationSave'])->name('admin-save-import-variation');
        Route::post('/import-device', [App\Http\Controllers\Administrator\ImportController::class, 'importDeviceSave'])->name('admin-save-import-device');

        //Leads
        Route::get('/leads', [App\Http\Controllers\Administrator\LeadController::class, 'index'])->name('admin-leads');
        Route::get('/leads/trash', [App\Http\Controllers\Administrator\LeadController::class, 'trash'])->name('admin-trash-leads');
        Route::get('/lead/{uuid}', [App\Http\Controllers\Administrator\LeadController::class, 'show'])->name('admin-view-lead');
        Route::get('/lead/{uuid}/edit', [App\Http\Controllers\Administrator\LeadController::class, 'edit'])->name('admin-edit-lead');
        Route::put('/update-lead', [App\Http\Controllers\Administrator\LeadController::class, 'update'])->name('admin-update-lead');
        Route::delete('/delete-lead', [App\Http\Controllers\Administrator\LeadController::class, 'delete'])->name('admin-delete-lead');
        Route::put('/restore-lead', [App\Http\Controllers\Administrator\LeadController::class, 'restore'])->name('admin-restore-lead');
        Route::put('/restore-all-leads', [App\Http\Controllers\Administrator\LeadController::class, 'restoreAll'])->name('admin-restore-all-leads');

        //Question Sets
        Route::get('/question-sets', [App\Http\Controllers\Administrator\QuestionSetController::class, 'index'])->name('admin-question-sets');
        Route::get('/trash-question-sets', [App\Http\Controllers\Administrator\QuestionSetController::class, 'trash'])->name('admin-trash-question-sets');
        Route::get('/add-question-set', [App\Http\Controllers\Administrator\QuestionSetController::class, 'add'])->name('admin-add-question-set');
        Route::get('/question-set/{uuid}', [App\Http\Controllers\Administrator\QuestionSetController::class, 'show'])->name('admin-view-question-set');
        Route::post('/create-question-set', [App\Http\Controllers\Administrator\QuestionSetController::class, 'create'])->name('admin-create-question-set');
        Route::put('/update-question-set', [App\Http\Controllers\Administrator\QuestionSetController::class, 'update'])->name('admin-update-question-set');
        Route::delete('/delete-question-set', [App\Http\Controllers\Administrator\QuestionSetController::class, 'delete'])->name('admin-delete-question-set');
        Route::put('/restore-question-set', [App\Http\Controllers\Administrator\QuestionSetController::class, 'restore'])->name('admin-restore-question-set');
        Route::put('/restore-all-question-sets', [App\Http\Controllers\Administrator\QuestionSetController::class, 'restoreAll'])->name('admin-restore-all-question-sets');

        //Questions
        Route::get('/questions', [App\Http\Controllers\Administrator\QuestionController::class, 'index'])->name('admin-questions');
        Route::get('/trash-questions', [App\Http\Controllers\Administrator\QuestionController::class, 'trash'])->name('admin-trash-questions');
        Route::get('/add-question', [App\Http\Controllers\Administrator\QuestionController::class, 'add'])->name('admin-add-question');
        Route::get('/question/{uuid}', [App\Http\Controllers\Administrator\QuestionController::class, 'show'])->name('admin-view-question');
        Route::post('/create-question', [App\Http\Controllers\Administrator\QuestionController::class, 'create'])->name('admin-create-question');
        Route::put('/update-question', [App\Http\Controllers\Administrator\QuestionController::class, 'update'])->name('admin-update-question');
        Route::delete('/delete-question', [App\Http\Controllers\Administrator\QuestionController::class, 'delete'])->name('admin-delete-question');
        Route::put('/restore-question', [App\Http\Controllers\Administrator\QuestionController::class, 'restore'])->name('admin-restore-question');
        Route::put('/restore-all-questions', [App\Http\Controllers\Administrator\QuestionController::class, 'restoreAll'])->name('admin-restore-all-questions');

        //Answers
        Route::get('/answers', [App\Http\Controllers\Administrator\AnswerController::class, 'index'])->name('admin-answers');
        Route::get('/trash-answers', [App\Http\Controllers\Administrator\AnswerController::class, 'trash'])->name('admin-trash-answers');
        Route::get('/add-answer', [App\Http\Controllers\Administrator\AnswerController::class, 'add'])->name('admin-add-answer');
        Route::get('/answer/{uuid}', [App\Http\Controllers\Administrator\AnswerController::class, 'show'])->name('admin-view-answer');
        Route::post('/create-answer', [App\Http\Controllers\Administrator\AnswerController::class, 'create'])->name('admin-create-answer');
        Route::put('/update-answer', [App\Http\Controllers\Administrator\AnswerController::class, 'update'])->name('admin-update-answer');
        Route::delete('/delete-answer', [App\Http\Controllers\Administrator\AnswerController::class, 'delete'])->name('admin-delete-answer');
        Route::put('/restore-answer', [App\Http\Controllers\Administrator\AnswerController::class, 'restore'])->name('admin-restore-answer');
        Route::put('/restore-all-answers', [App\Http\Controllers\Administrator\AnswerController::class, 'restoreAll'])->name('admin-restore-all-answers');

        //Orders
        Route::get('/orders', [App\Http\Controllers\Administrator\OrderController::class, 'index'])->name('admin-orders');
        Route::get('/orders/{status}', [App\Http\Controllers\Administrator\OrderController::class, 'filterOrder'])->name('admin-orders-filter');
        Route::get('/order/{uuid}', [App\Http\Controllers\Administrator\OrderController::class, 'show'])->name('admin-order-detail');

        // Custom Fields (Groups)
        Route::get('/custom-fields', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'index'])->name('admin-custom-fields');
        Route::get('/add-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'add'])->name('admin-add-custom-field');
        Route::post('/create-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'create'])->name('admin-create-custom-field');
        Route::get('/view-custom-field/{uuid}', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'show'])->name('admin-show-custom-field');
        Route::put('/update-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'update'])->name('admin-update-custom-field');
        Route::delete('/delete-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'delete'])->name('admin-delete-custom-field');
        Route::get('/custom-fields/model-records', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'getModelRecords'])->name('admin-custom-field-model-records');

        //Menus
        Route::get('/menus', [App\Http\Controllers\Administrator\MenuController::class, 'index'])->name('admin-menus');
        Route::get('/add-menu', [App\Http\Controllers\Administrator\MenuController::class, 'add'])->name('admin-add-menu');
        Route::post('/create-menu', [App\Http\Controllers\Administrator\MenuController::class, 'create'])->name('admin-create-menu');
        Route::get('/view-menu/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'show'])->name('admin-view-menu');
        Route::put('/update-menu', [App\Http\Controllers\Administrator\MenuController::class, 'update'])->name('admin-update-menu');
        Route::delete('/delete-menu', [App\Http\Controllers\Administrator\MenuController::class, 'delete'])->name('admin-delete-menu');
        Route::get('/menu-builder/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'builder'])->name('admin-menu-builder');
        
        //Menu Items
        Route::post('/create-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'create'])->name('admin-create-menu-item');
        Route::put('/update-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'update'])->name('admin-update-menu-item');
        Route::delete('/delete-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'delete'])->name('admin-delete-menu-item');
        Route::post('/order-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'order'])->name('admin-order-menu-item');
    });
});

Route::group(['prefix' => 'profile'], function () {
    Route::group(['auth:sanctum', config('jetstream.auth_session'), 'verified'], function () {
        Route::get('/dashboard', [App\Http\Controllers\UserController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [App\Http\Controllers\UserController::class, 'orders'])->name('orders');
        Route::get('/addresses', [App\Http\Controllers\UserController::class, 'addresses'])->name('addresses');
    });
});
Route::get('/', [App\Http\Controllers\IndexController::class, 'index'])->name('website');
Route::get('/{slug}', [App\Http\Controllers\PageController::class, 'index'])->where('slug', '([A-Za-z0-9\-]+)')->name('page');

// OTP Auth Routes
Route::post('/send-otp', [App\Http\Controllers\IndexController::class, 'sendOtp'])->name('send-otp');
Route::post('/verify-otp', [App\Http\Controllers\IndexController::class, 'verifyOtp'])->name('verify-otp');
Route::post('/add-new-address', [App\Http\Controllers\UserController::class, 'addAddress'])->name('add-new-address');

//BUY Section
//Product
Route::get('/refurbished-product-category/{slug}', [App\Http\Controllers\ProductController::class, 'listByCategory'])->name('refurbished-product-category');
Route::get('/buy-refurbished-product/{slug}', [App\Http\Controllers\ProductController::class, 'show'])->name('product');
Route::post('/get-variant', [App\Http\Controllers\ProductController::class, 'getVariant'])->name('get-variant');

//Carts
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'addToCart'])->name('add-to-cart');
Route::get('/cart', [App\Http\Controllers\CartController::class, 'viewCart'])->name('cart.view');
Route::post('/remove-from-cart', [App\Http\Controllers\CartController::class, 'removeFromCart'])->name('remove-from-cart');
Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'updateCart'])->name('cart.update');
Route::get('/cart/checkout', [App\Http\Controllers\CheckoutController::class, 'checkout'])->name('checkout');

// PayU Payment Gateway Routes
Route::post('/payment/initiate', [App\Http\Controllers\PaymentController::class, 'initiatePayment'])->name('payment.initiate');
Route::post('/payment/success', [App\Http\Controllers\PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::post('/payment/failure', [App\Http\Controllers\PaymentController::class, 'paymentFailure'])->name('payment.failure');
Route::get('/order/success/{uuid}', [App\Http\Controllers\PaymentController::class, 'orderSuccess'])->name('order.success');
Route::get('/order/invoice/{uuid}', [App\Http\Controllers\PaymentController::class, 'viewInvoice'])->name('order.invoice');
Route::get('/order/invoice/{uuid}/download', [App\Http\Controllers\PaymentController::class, 'downloadInvoice'])->name('order.invoice.download');


Route::get('/brand/{slug}', [App\Http\Controllers\CategoryController::class, 'view'])->name('brand');
Route::get('/sell-old-used-product', [App\Http\Controllers\CategoryController::class, 'sell'])->name('selling-category');
Route::get('/buy-old-used-product', [App\Http\Controllers\CategoryController::class, 'buy'])->name('buying-category');

//SELL SEFCTION

//Select Brands
Route::get('/sell-used-device/{slug}', [App\Http\Controllers\CategoryController::class, 'index'])->name('sell-category-detail');
Route::get('/sell-used-device/{slug}/brands', [App\Http\Controllers\CategoryController::class, 'sellBrands'])->name('sell-select-brands');
Route::get('/brands/{slug}/devices', [App\Http\Controllers\DeviceController::class, 'index'])->name('devices');
Route::get('/devices/{slug}', [App\Http\Controllers\DeviceController::class, 'show'])->name('device');

Route::post('/set-device-configuration', [App\Http\Controllers\DeviceController::class, 'setDeviceConfiguration'])->name('set-device-configuration');

Route::get('/sell/device-calculation', [App\Http\Controllers\QuestionController::class, 'index'])->name('device-calculation');
Route::post('/sell/device/save-question-answer', [App\Http\Controllers\QuestionController::class, 'saveAnswer'])->name('save-question-answer');
Route::get('/sell/device/get-exact-price', [App\Http\Controllers\QuestionController::class, 'getExactPrice'])->name('get-exact-price');





