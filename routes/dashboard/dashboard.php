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
Route::get('/dashboard/login','\App\Http\Controllers\Dashboard\LoginController@login')->name('dash.login');
Route::get('/dashboard','\App\Http\Controllers\Dashboard\DashboardController@index')->name('dash');
