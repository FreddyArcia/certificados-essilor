<?php

use Illuminate\Support\Facades\Route;

//region Get
Route::get('/dashboard/users', '\App\Http\Controllers\Dashboard\UserController@index')
    ->middleware('auth')
    ->name('dash.users');
Route::get('/dashboard/users/new', '\App\Http\Controllers\Dashboard\UserController@create')
    ->middleware('auth')
    ->name('dash.users.new');
Route::get('/dashboard/users/edit/{id}', '\App\Http\Controllers\Dashboard\UserController@edit')
    ->middleware('auth')
    ->name('dash.users.edit');
Route::get('/dashboard/users/destroy/{id}', '\App\Http\Controllers\Dashboard\UserController@destroy')
    ->middleware('auth')
    ->name('dash.users.destroy');
//endregion

//region Post
Route::post('/dashboard/users/store', '\App\Http\Controllers\Dashboard\UserController@store')
    ->middleware('auth')
    ->name('dash.users.store');
Route::post('/dashboard/users/update/{id}', '\App\Http\Controllers\Dashboard\UserController@update')
    ->middleware('auth')
    ->name('dash.users.update');
//endregion
