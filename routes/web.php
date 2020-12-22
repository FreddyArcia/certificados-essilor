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

Route::get('/', '\App\Http\Controllers\Home\HomeController@index');
Route::get('/dashboard/login','\App\Http\Controllers\Dashboard\LoginController@login');
Route::get('/dashboard/index','\App\Http\Controllers\Dashboard\DashboardController@index');
