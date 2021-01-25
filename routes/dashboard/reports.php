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
Route::get('/dashboard/reports','\App\Http\Controllers\Dashboard\ReportsController@index')
    ->middleware('auth')
    ->name('dash.rep');

Route::post('/dashboard/reports/generate','\App\Http\Controllers\Dashboard\ReportsController@createReport')
    ->middleware('auth')
    ->name('dash.rep.generate');
Route::get('/dashboard/reports/generateAlt','\App\Http\Controllers\Dashboard\ReportsController@createReportAltern')
    ->middleware('auth')
    ->name('dash.rep.generateAlt');
