<?php


Route::group(['namespace' => 'App\Http\Controllers\Vendor', 'prefix' => 'vendor', 'middleware' => ['vendor', 'verified', 'user'], 'as' => 'vendor.'], function () {
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
    });

    Route::controller(NotificationController::class)->group(function () {
        Route::get('/all-notification', 'index')->name('all-notification');
    });

    // Profile Settings
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.index');
        Route::post('/profile/update/{id}', 'update')->name('profile.update');
    });

    Route::resource('addresses', AddressController::class);
    Route::controller(AddressController::class)->group(function () {
        Route::post('/get-states', 'getStates')->name('get-state');
        Route::post('/get-cities', 'getCities')->name('get-city');
        Route::post('/address/update/{id}', 'update')->name('addresses.update');
        Route::get('/addresses/destroy/{id}', 'destroy')->name('addresses.destroy');
        Route::get('/addresses/set_default/{id}', 'set_default')->name('addresses.set_default');
    });

    Route::controller(ProductController::class)->group(function () {
        Route::get('/products', 'index')->name('products');
        Route::post('/bid', 'bid')->name('product.bid');
        Route::post('/bid/destroy', 'destroyBid')->name('product.destroy_bid');
    });


});
