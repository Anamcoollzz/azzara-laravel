<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


Route::post('/register', 'AuthController@register');
Route::post('/login', 'AuthController@login');
Route::post('/logout', 'AuthController@logout');
    
    Route::get('/pelanggan', 'AuthController@index');
	Route::get('/pelanggan/edit/{id}', 'AuthController@getPelanggan');
	Route::put('/pelanggan/update/{id}', 'AuthController@update');
	Route::delete('/pelanggan/delete/{id}', 'AuthController@delete');

	Route::get('/barang', 'BarangController@index');
	Route::post('/barang/store', 'BarangController@store');
	Route::get('/barang/edit/{id}', 'BarangController@getBarang');
	Route::put('/barang/update/{id}', 'BarangController@update');
	Route::delete('/barang/delete/{id}', 'BarangController@delete');
	
	Route::get('/transaksi', 'TransaksiController@index');
	Route::post('/transaksi/store', 'TransaksiController@store');