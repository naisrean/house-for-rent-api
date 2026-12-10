<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\HouseApiController;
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

// =========== Category ===========
// Route::prefix('/category')->controller(CategoryApiController::class)->group(function(){
//     Route::get('/get' , 'index');
//     Route::get('/get/{id}' , 'show');
//     Route::post('/store' , 'store')->name('store');
//     Route::put('/update/{id}' , 'update')->name('update');
//     Route::delete('/delete/{id}' , 'destroy');
// });

// =========== Location ===========
// Route::prefix('/location')->controller(LocationApiController::class)->group(function(){
//     Route::get('/get', 'index');
//     Route::get('/get/{id}', 'show');
//     Route::post('/store', 'store');
//     Route::put('/update/{id}' , 'update');
//     Route::get('/getProvince' , 'province');
//     Route::get('/getDistrict' , 'district');
//     Route::get('/getCommune' , 'communes');
//     Route::get('/getVillage' , 'village');
// });





Route::apiResource('/category' , CategoryApiController::class);

Route::apiResource('/location' , LocationApiController::class);

Route::apiResource('/house' , HouseApiController::class);

