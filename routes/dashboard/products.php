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
//region Get
Route::get('/dashboard/products', '\App\Http\Controllers\Dashboard\ProductsController@index')
    ->middleware('auth')
    ->name('dash.prod');
Route::get('/dashboard/products/getProducts', '\App\Http\Controllers\Dashboard\ProductsController@getProducts')
    ->middleware('auth')
    ->name('dash.prod.getProd');
Route::get('/dashboard/products/new', '\App\Http\Controllers\Dashboard\ProductsController@create')
    ->middleware('auth')
    ->name('dash.prod.new');
Route::get('/dashboard/products/edit/{id}', '\App\Http\Controllers\Dashboard\ProductsController@edit')
    ->middleware('auth')
    ->name('dash.prod.edit');
Route::get('/dashboard/products/destroy/{id}', '\App\Http\Controllers\Dashboard\ProductsController@destroy')
    ->middleware('auth')
    ->name('dash.prod.destroy');
//endregion

//region Post
Route::post('/dashboard/products/store', '\App\Http\Controllers\Dashboard\ProductsController@store')
    ->middleware('auth')
    ->name('dash.prod.store');
Route::post('/dashboard/products/update/{id}', '\App\Http\Controllers\Dashboard\ProductsController@update')
    ->middleware('auth')
    ->name('dash.prod.update');
//endregion

