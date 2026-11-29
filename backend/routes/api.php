<?php

use App\Http\Controllers\AdController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StoreController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\NotBanned;
use App\Models\Department;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('departments', fn () => Department::orderBy('sort_order')->orderBy('name')->get());
Route::get('hospitals', fn (Request $request) => Hospital::when($request->city, fn ($q, $v) => $q->where('city', $v))->orderBy('name')->get());
Route::get('ads', [AdController::class, 'index']);
Route::get('ads/{ad}', [AdController::class, 'show']);
Route::get('stores', [StoreController::class, 'index']);
Route::get('stores/{store}', [StoreController::class, 'show']);

Route::middleware(['auth:sanctum', NotBanned::class])->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('me', [AuthController::class, 'update']);
    Route::delete('me', [AuthController::class, 'destroy']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('notifications', [AuthController::class, 'notifications']);
    Route::post('notifications/read-all', [AuthController::class, 'readNotifications']);

    Route::get('my-store', [StoreController::class, 'mine']);
    Route::post('my-store', [StoreController::class, 'save']);
    Route::delete('my-store', [StoreController::class, 'destroy']);

    Route::get('my-ads', [AdController::class, 'mine']);
    Route::get('me/favorites', [AdController::class, 'favorites']);
    Route::post('ads/{ad?}', [AdController::class, 'save']);
    Route::delete('ads/{ad}', [AdController::class, 'destroy']);
    Route::post('ads/{ad}/archive', [AdController::class, 'archive']);
    Route::post('ads/{ad}/favorite', [AdController::class, 'favorite']);
    Route::post('ads/{ad}/report', [AdController::class, 'report']);
    Route::delete('ad-images/{image}', [AdController::class, 'deleteImage']);

    Route::prefix('admin')->middleware(AdminOnly::class)->group(function () {
        Route::get('stats', [AdminController::class, 'stats']);
        Route::get('ads', [AdminController::class, 'ads']);
        Route::post('ads/{ad}/{action}', [AdminController::class, 'adAction'])->whereIn('action', ['approve', 'reject', 'ban', 'unban']);
        Route::get('stores', [AdminController::class, 'stores']);
        Route::post('stores/{store}/{action}', [AdminController::class, 'storeAction'])->whereIn('action', ['approve', 'reject', 'verify']);
        Route::get('stores/{store}/id-card/{side}', [AdminController::class, 'idCard'])->whereIn('side', ['front', 'back']);
        Route::get('users', [AdminController::class, 'users']);
        Route::post('users/{user}/{action}', [AdminController::class, 'userAction'])->whereIn('action', ['ban', 'unban']);
        Route::get('reports', [AdminController::class, 'reports']);
        Route::post('reports/{report}/resolve', [AdminController::class, 'resolveReport']);
        Route::post('departments/{department?}', [AdminController::class, 'saveDepartment']);
        Route::delete('departments/{department}', [AdminController::class, 'deleteDepartment']);
        Route::post('hospitals/{hospital?}', [AdminController::class, 'saveHospital']);
        Route::delete('hospitals/{hospital}', [AdminController::class, 'deleteHospital']);
    });
});
