<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('order', 'API\APIController@order')->name('orderapi');
Route::get('index', 'API\APIController@index')->name('index');
Route::get('postorder', 'API\APIController@postorder')->name('postorder');
Route::get('postcustomer', 'API\APIController@postcustomer')->name('postcustomer');
Route::get('postvoucher', 'API\APIController@postvoucher')->name('postvoucher');
Route::get('getorder/{id}', 'API\APIController@getorder')->name('getorder');
Route::get('mnp', 'API\APIController@mnp')->name('mnp');
Route::get('updateOrderStatuses', 'API\APIController@updateOrderStatuses')->name('updateOrderStatuses');

Route::get('orderstatus', 'API\APIController@orderstatus')->name('orderstatus');
Route::get('buyfs-sms-sent','API\APIController@checksms')->name('buyfs');

Route::get('repostorder', 'API\APIController@repostorder')->name('repostorder');

Route::get('processPayment1', 'Payment\HblController@processPayment')->name('processPayment1');

Route::get('mnppostcustomer', 'API\APIController@mnppostcustomer')->name('mnppostcustomer');

Route::get('pushordermnp', function () {return 'success';})->name('pushordermnp');
Route::get('mnpstatuspush', function () {return 'success';})->name('mnpstatuspush');


Route::get('postordermnp', 'MnpOrderController@pushordermnp')->name('postordermnp');
Route::get('mnpstatusupdate', 'MnpOrderController@mnpstatuspush')->name('mnpstatusupdate');


Route::get('abtcutomer', 'AbottOrderController@abtcustomer')->name('abtcustomer');
Route::get('abtorders', 'AbottOrderController@abtorders')->name('abtorders');

Route::get('stausmiss', 'MnpOrderController@stausmiss')->name('stausmiss');
