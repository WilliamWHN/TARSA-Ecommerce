<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

header("Cache-Control: no-cache, must-revalidate");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header('Access-Control-Allow-Origin:  *');
header('Access-Control-Allow-Methods:  POST, GET, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers:  Content-Type, X-Auth-Token, Origin, Authorization');

Route::group(
[
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
], function() {

    Route::get('/', function () {
        return view('index');
    })->name('home');

    Route::get('/contact', function (){
        return view('contact');
    })->name('contact');

    Route::get('/about', function (){
        return view('about');
    })->name('about');

    Route::get('/others', function (){
        return view('others');
    })->name('others');


    Route::resource('addresses', 'App\Http\Controllers\AddressController')->register();
    Route::resource('categories', 'App\Http\Controllers\CategoryController')->register();
    Route::resource('orders', 'App\Http\Controllers\OrderController')->register();
    Route::resource('products', 'App\Http\Controllers\ProductController')->register();
    Route::resource('statuses', 'App\Http\Controllers\StatusController')->register();
    Route::resource('users', 'App\Http\Controllers\Auth\RegisteredUserController')->register();

    Route::get('products/add-to-cart/{id}', 'App\Http\Controllers\ProductController@addToCart')->name('products.add-to-cart');

});

require __DIR__.'/auth.php';
