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
Route::get('/dashboard/certificates','\App\Http\Controllers\Dashboard\CertificateController@index')
    ->middleware('auth')
    ->name('dash.certs');
Route::get('/dashboard/certificates/load','\App\Http\Controllers\Dashboard\CertificateController@load')
    ->middleware('auth')
    ->name('dash.certs.load');
Route::get('/dashboard/certificates/create','\App\Http\Controllers\Dashboard\CertificateController@create')
    ->middleware('auth')
    ->name('dash.certs.new');
Route::get('/dashboard/certificates/edit/{id}','\App\Http\Controllers\Dashboard\CertificateController@edit')
    ->middleware('auth')
    ->name('dash.certs.edit');
Route::get('/dashboard/certificates/getCerts', '\App\Http\Controllers\Dashboard\CertificateController@getCerts')
    ->middleware('auth')
    ->name('dash.certs.getCerts');
Route::get('/dashboard/certificates/destroy/{id}', '\App\Http\Controllers\Dashboard\CertificateController@destroy')
    ->middleware('auth')
    ->name('dash.certs.destroy');
Route::get('/dashboard/certificates/destroyValidation/{id}', '\App\Http\Controllers\Dashboard\CertificateController@destroyValidation')
    ->middleware('auth')
    ->name('dash.certs.destroyValidation');
Route::get('/dashboard/certificates/validations/{id}', '\App\Http\Controllers\Dashboard\CertificateController@getcodevalidations')
    ->middleware('auth')
    ->name('dash.certs.validations');
//endregion

//region Post
Route::post('/dashboard/certificates/store','\App\Http\Controllers\Dashboard\CertificateController@store')
    ->middleware('auth')
    ->name('dash.certs.store');
Route::post('/dashboard/certificates/update/{id}','\App\Http\Controllers\Dashboard\CertificateController@update')
    ->middleware('auth')
    ->name('dash.certs.update');
Route::post('/dashboard/certificates/upload','\App\Http\Controllers\Dashboard\CertificateController@upload')
    ->middleware('auth')
    ->name('dash.certs.upload');
Route::post('/dashboard/certificates/dataDump','\App\Http\Controllers\Dashboard\CertificateController@dataDump')
    ->middleware('auth')
    ->name('dash.certs.dataDump');
//endregion
