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

Route::get('/', '\App\Http\Controllers\Home\HomeController@index')->name('home');

Route::get('/privacyPolicy', '\App\Http\Controllers\Home\HomeController@privacyPolicy')->name('privacyPolicy');

Route::get('/filterCitiesByDepartment/{parent_id}', '\App\Http\Controllers\Home\HomeController@filterCities')->name('home.cityFilter');

Route::post('/home/validateCodeClient','\App\Http\Controllers\Home\HomeController@validateCodeClient')
    ->name('home.validate.client');
Route::post('/home/validateCredentialsStore','\App\Http\Controllers\Home\HomeController@validateCredentialsStore')
    ->name('home.validate.credentials.store');
Route::post('/home/registerStore','\App\Http\Controllers\Home\HomeController@registerStore')
    ->name('home.validate.register.store');
Route::post('/home/validateCodeStore/{person_id}','\App\Http\Controllers\Home\HomeController@validateCodeStore')
    ->name('home.validate.code.store');
Route::post('/home/recoverPassword','\App\Http\Controllers\Home\HomeController@recoverPassword')
    ->name('home.recoverPassword');
require_once ('dashboard/dashboard.php');
require_once ('dashboard/products.php');
require_once ('dashboard/certificates.php');
require_once ('dashboard/users.php');
require_once ('dashboard/reports.php');
