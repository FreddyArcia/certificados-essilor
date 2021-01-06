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
Route::get('/dashboard/login','\App\Http\Controllers\Dashboard\LoginController@login')->name('dash.login');
Route::get('/dashboard/logout','\App\Http\Controllers\Dashboard\LoginController@logout')->name('dash.logout');
/*Route::get('/dashboard','\App\Http\Controllers\Dashboard\DashboardController@index')
    ->middleware('auth')
    ->name('dash');*/
Route::get('/dashboard','\App\Http\Controllers\Dashboard\CertificateController@index')
    ->middleware('auth')
    ->name('dash');
//endregion

Route::post('/dashboard/login/validateCredentials', '\App\Http\Controllers\Dashboard\LoginController@validateCredentials')
    ->name('dash.login.validate');
