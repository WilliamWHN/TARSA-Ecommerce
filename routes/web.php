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


    //Need to be logged to have access to these routes
    Route::group(['middleware' => ['auth']], function (){
        Route::resource('addresses', 'App\Http\Controllers\AddressController')->register();
        Route::resource('orders', 'App\Http\Controllers\OrderController')->register();
        Route::resource('addresses', 'App\Http\Controllers\AddressController')->register();
    });

    //Only administrators can access to these routes
    Route::group(['middleware' => ['admin']], function (){
        Route::resource('products', 'App\Http\Controllers\ProductController')->except(['show'])->register();
        Route::resource('categories', 'App\Http\Controllers\CategoryController')->register();
        Route::resource('users', 'App\Http\Controllers\UserController')->register();
        Route::get('/dashboard', function (){
            return view('admin.index');
        })->name('dashboard');

    });

    Route::get('/products', 'App\Http\Controllers\ProductController@index')->name('products.index');
    Route::get('/shop', 'App\Http\Controllers\ProductController@shop')->name('shop');
    Route::get('/products/{product}', 'App\Http\Controllers\ProductController@show')->name('products.show');
    Route::get('/categories/{category}', 'App\Http\Controllers\CategoryController@show')->name('categories.show');
    Route::get('products/add-to-cart/{id}', 'App\Http\Controllers\ProductController@addToCart')->name('products.add-to-cart');

});




require __DIR__.'/auth.php';
