<?php
Route::controller(\App\Http\Controllers\PosController::class)->group(function () {
    // Web routes
    Route::get('/pos/products', 'search')->name('pos.search_product');
    Route::get('/variants', 'getVarinats')->name('variants');
    Route::post('/add-to-cart-pos', 'addToCart')->name('pos.addToCart');
    Route::post('/update-quantity-cart-pos', 'updateQuantity')->name('pos.updateQuantity');
    Route::post('/remove-from-cart-pos', 'removeFromCart')->name('pos.removeFromCart');
    Route::post('/get_shipping_address', 'getShippingAddress')->name('pos.getShippingAddress');
    Route::post('/get_shipping_address_seller', 'getShippingAddressForSeller')->name('pos.getShippingAddressForSeller');
    Route::post('/setDiscount', 'setDiscount')->name('pos.setDiscount');
    Route::post('/setShipping', 'setShipping')->name('pos.setShipping');
    Route::post('/pos-order', 'order_store')->name('pos.order_place');

    // Admin routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/admin/pos', 'index')->name('poin-of-sales.index');
        Route::get('/admin/pos-activation', 'pos_activation')->name('poin-of-sales.activation');
    });

    // Seller routes
    Route::middleware(['seller', 'verified'])->group(function () {
        Route::get('/seller/pos', 'index')->name('poin-of-sales.seller_index');
    });
});
