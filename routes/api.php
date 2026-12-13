<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\HouseApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\SaveApiController;
use App\Http\Controllers\Api\UserApiController;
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

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // =========== Profile ===========
    Route::get('/profile', [UserApiController::class, 'profile']);
    Route::put('/profile', [UserApiController::class, 'updateProfile']);
    Route::post('/profile/password', [UserApiController::class, 'changePassword']);
    Route::post('/profile/image', [UserApiController::class, 'uploadProfileImage']);

    // =========== House Posts ===========
    Route::get('/house-posts', [UserApiController::class, 'myHousePosts']);
    Route::post('/house-posts', [UserApiController::class, 'storeHousePost']);
    Route::get('/house-posts/{id}', [UserApiController::class, 'showHousePost']);
    Route::put('/house-posts/{id}', [UserApiController::class, 'updateHousePost']);
    Route::delete('/house-posts/{id}', [UserApiController::class, 'destroyHousePost']);
    Route::post('/house-posts/{id}/images', [UserApiController::class, 'storeHousePostImages']);
    Route::delete('/house-posts/images/{imageId}', [UserApiController::class, 'destroyHousePostImage']);

    // =========== Notifications ===========
    Route::get('/notifications', [NotificationApiController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationApiController::class, 'unreadCount']);
    Route::post('/notifications/read-all', [NotificationApiController::class, 'markAllAsRead']);
    Route::get('/notifications/{id}', [NotificationApiController::class, 'show']);
    Route::post('/notifications/{id}/read', [NotificationApiController::class, 'markAsRead']);
    Route::delete('/notifications/{id}', [NotificationApiController::class, 'destroy']);

    // =========== Saves ===========
    Route::get('/saves', [SaveApiController::class, 'index']);
    Route::post('/saves', [SaveApiController::class, 'store']);
    Route::get('/saves/{id}', [SaveApiController::class, 'show']);
    Route::delete('/saves/{id}', [SaveApiController::class, 'destroy']);
});



Route::apiResource('/category' , CategoryApiController::class);

Route::apiResource('/location' , LocationApiController::class);

Route::apiResource('/house' , HouseApiController::class);

