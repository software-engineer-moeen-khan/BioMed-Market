<?php

use App\Http\Controllers\AdController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerRequestController;
use App\Http\Controllers\EngineerController;
use App\Http\Controllers\InsightsController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\StoreController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\NotBanned;
use App\Models\Department;
use App\Models\Setting;
use App\Models\Store;
use Illuminate\Support\Facades\Route;

Route::get('export/{type}', [InsightsController::class, 'export'])->name('export')->middleware('signed')->whereIn('type', InsightsController::EXPORTS);
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('departments', fn () => Department::orderBy('sort_order')->orderBy('name')->get());
Route::get('{type}', [ContentController::class, 'index'])->where('type', 'hospitals|packages|faqs|headlines|announcements|promos');
Route::get('settings', fn () => Setting::pluck('value', 'key'));
Route::get('banners', [StoreController::class, 'banners']);
Route::get('categories', [AdController::class, 'categories']);
Route::get('ads', [AdController::class, 'index']);
Route::get('ads/{ad}', [AdController::class, 'show']);
Route::get('stores', [StoreController::class, 'index']);
Route::get('buyer-requests', [BuyerRequestController::class, 'index']);
Route::get('engineers', [EngineerController::class, 'index']);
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

    Route::get('me/referrals', [InsightsController::class, 'myReferrals']);
    Route::get('me/complaints', [\App\Http\Controllers\ComplaintController::class, 'mine']);
    Route::post('packages/{package}/pay', [InsightsController::class, 'pay']);
    Route::post('complaints', [\App\Http\Controllers\ComplaintController::class, 'store']);
    Route::get('my-requests', [BuyerRequestController::class, 'mine']);
    Route::post('buyer-requests', [BuyerRequestController::class, 'store']);
    Route::post('buyer-requests/{buyerRequest}/close', [BuyerRequestController::class, 'close']);
    Route::delete('buyer-requests/{buyerRequest}', [BuyerRequestController::class, 'destroy']);
    Route::get('my-engineer', [EngineerController::class, 'mine']);
    Route::post('my-engineer', [EngineerController::class, 'save']);
    Route::delete('my-engineer', [EngineerController::class, 'destroy']);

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
        Route::post('ads/{ad}/{action}', [AdminController::class, 'adAction'])->whereIn('action', ['approve', 'reject', 'ban', 'unban', 'offer', 'priority', 'share']);
        Route::get('stores', [AdminController::class, 'stores']);
        Route::post('stores/{store}/{action}', [AdminController::class, 'storeAction'])->whereIn('action', ['approve', 'reject', 'verify', 'ban', 'contact', 'slots', 'banner', 'share']);
        Route::get('stores/{store}/id-card/{side}', [AdminController::class, 'idCard'])->whereIn('side', ['front', 'back', 'business']);
        Route::get('engineers', [EngineerController::class, 'adminIndex']);
        Route::get('engineers/{engineer}/id-card/{side}', [EngineerController::class, 'idCard'])->whereIn('side', ['front', 'back', 'qualification']);
        Route::post('engineers/{engineer}/{action}', [EngineerController::class, 'adminAction'])->whereIn('action', ['approve', 'reject', 'verify']);
        Route::get('users', [AdminController::class, 'users']);
        Route::post('users/{user}/package', [InsightsController::class, 'assignPackage']);
        Route::get('user-packages', [InsightsController::class, 'packages']);
        Route::delete('user-packages/{userPackage}', [InsightsController::class, 'cancelPackage']);
        Route::get('referrals', [InsightsController::class, 'referrals']);
        Route::post('export/{type}', [InsightsController::class, 'exportLink'])->whereIn('type', InsightsController::EXPORTS);
        Route::post('users/{user}/{action}', [AdminController::class, 'userAction'])->whereIn('action', ['ban', 'unban', 'admin', 'referral']);
        Route::get('reports', [AdminController::class, 'reports']);
        Route::post('reports/{report}/resolve', [AdminController::class, 'resolveReport']);
        Route::post('departments/{department?}', [AdminController::class, 'saveDepartment']);
        Route::delete('departments/{department}', [AdminController::class, 'deleteDepartment']);
        Route::post('departments/{department}/{action}', [AdminController::class, 'departmentAction'])->whereIn('action', ['up', 'archive']);
        Route::post('settings', [AdminController::class, 'saveSettings']);
        Route::get('package-payments', [InsightsController::class, 'payments']);
        Route::post('package-payments/{payment}/reject', [InsightsController::class, 'rejectPayment']);
        Route::post('users/{user}/notify', [AdminController::class, 'notifyUser']);
        Route::get('complaints', [\App\Http\Controllers\ComplaintController::class, 'index']);
        Route::post('complaints/{complaint}/reply', [\App\Http\Controllers\ComplaintController::class, 'reply']);
        Route::post('reorder/{type}', [ContentController::class, 'reorder'])->whereIn('type', ['departments', 'hospitals', 'packages', 'faqs', 'headlines', 'promos']);
        Route::post('{type}/{id?}', [ContentController::class, 'save'])->where('type', 'hospitals|packages|faqs|headlines|announcements|promos')->whereNumber('id');
        Route::delete('{type}/{id}', [ContentController::class, 'destroy'])->where('type', 'hospitals|packages|faqs|headlines|announcements|promos')->whereNumber('id');
    });
});
