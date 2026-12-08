<?php

use App\Http\Controllers\Api\CategoryApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::prefix('/category')->controller(CategoryApiController::class)->group(function(){
    Route::get('/get' , 'index');
    Route::get('/get/{id}' , 'show');
    Route::post('/store' , 'store')->name('store');
    Route::put('/update/{id}' , 'update')->name('update');
    Route::delete('/delete/{id}' , 'destroy');
});


