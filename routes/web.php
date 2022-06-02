<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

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


    Route::resource('products', 'App\Http\Controllers\ProductController')->register();
    Route::resource('addresses', 'App\Http\Controllers\AddressController')->register();
    Route::resource('categories', 'App\Http\Controllers\CategoryController')->register();
    Route::resource('orders', 'App\Http\Controllers\OrderController')->register();
    Route::resource('statuses', 'App\Http\Controllers\StatusController')->register();
    Route::resource('users', 'App\Http\Controllers\Auth\RegisteredUserController')->register();
    Route::resource('addresses', 'App\Http\Controllers\AddressController')->register();

    Route::get('products/add-to-cart/{id}', 'App\Http\Controllers\ProductController@addToCart')->name('products.add-to-cart');

});

require __DIR__.'/auth.php';
