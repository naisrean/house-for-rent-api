<?php

use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\HouseApiController;
use App\Http\Controllers\Api\HousePostApiController;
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


Route::middleware(['auth:sanctum', 'active'])->get('/user', function (Request $request) {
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
Route::middleware(['auth:sanctum', 'active'])->group(function () {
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

    // =========== Admin ===========
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/users', [AdminApiController::class, 'users']);
        Route::post('/users', [AdminApiController::class, 'storeUser']);
        Route::get('/users/{user}', [AdminApiController::class, 'showUser']);
        Route::put('/users/{user}', [AdminApiController::class, 'updateUser']);
        Route::patch('/users/{user}', [AdminApiController::class, 'updateUser']);
        Route::get('/houses', [AdminApiController::class, 'houses']);
        Route::get('/house-posts', [AdminApiController::class, 'housePosts']);
        Route::get('/house-posts/pending', [AdminApiController::class, 'pendingHousePosts']);
        Route::post('/house-posts/{post}/publish', [AdminApiController::class, 'publishHousePost']);
        Route::post('/house-posts/{post}/reject', [AdminApiController::class, 'rejectHousePost']);
        Route::delete('/users/{user}', [AdminApiController::class, 'destroyUser']);
    });
});


Route::apiResource('/category', CategoryApiController::class)->only(['index', 'show']);
Route::apiResource('/location', LocationApiController::class)->only(['index', 'show']);
Route::apiResource('/house', HouseApiController::class)->only(['index', 'show']);
Route::apiResource('/posts', HousePostApiController::class)->only(['index', 'show']);
// Route::get('/user', UserApiController::class)->only(['index']);

Route::middleware(['auth:sanctum', 'active', 'admin'])->group(function () {
    Route::apiResource('/category', CategoryApiController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('/location', LocationApiController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('/house', HouseApiController::class)->only(['store', 'update', 'destroy']);
});

