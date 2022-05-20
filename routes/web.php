<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('index');
});

Route::resource('Addresses', 'App\Http\Controllers\AddressController')->register();
Route::resource('Categories', 'App\Http\Controllers\CategoryController')->register();
Route::resource('Orders', 'App\Http\Controllers\OrderController')->register();
Route::resource('Products', 'App\Http\Controllers\ProductController')->register();
Route::resource('Statuses', 'App\Http\Controllers\StatusController')->register();
Route::resource('Users', 'App\Http\Controllers\Auth\RegisteredUserController')->register();

require __DIR__.'/auth.php';
