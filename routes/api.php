<?php

use App\Http\Controllers\Admin\Categories\CategoriesController;
use App\Http\Controllers\Admin\Reviews\ReviewsController;
use App\Http\Controllers\Admin\UserDeposite\UserDepositeController;
use App\Http\Controllers\Admin\UserOrder\UserOrderController;
use App\Http\Controllers\Api\Ads\AdsController;
use App\Http\Controllers\Api\Category\CategoryProductController;
use App\Http\Controllers\Api\Coupon\CouponController;
use App\Http\Controllers\Api\Governorate\GovernorateControlle;
use App\Http\Controllers\Api\PaymentGetway\PaymentgetwayController;
use App\Http\Controllers\Api\Products\ProductsController;
use App\Http\Controllers\Api\Reviews\ReviewsApiController;
use App\Http\Controllers\Api\Station\StationController;
use App\Http\Controllers\Auth\CreateAcountController;
use App\Http\Controllers\Auth\LoginAccountController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Middleware\CheckJwtToken;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;






























Route::group(['prefix' => 'v1/app/auth'], function () {

    // Public Routes
    Route::post('register', [CreateAcountController::class, 'register']);
    Route::post('login', [LoginAccountController::class, 'login']);
    Route::post('social-login', [LoginAccountController::class, 'socialLogin']);

    Route::group(['middleware' => CheckJwtToken::class], function () {
        Route::get('me', [ProfileController::class, 'me']);
        Route::post('refresh', [LoginAccountController::class, 'refresh']);
        Route::post('logout', [ProfileController::class, 'logout']);
        Route::post('profile/update', [ProfileController::class, 'update']);   // POST بدل PUT عشان الصور (multipart)
        Route::post('profile/change-password', [ProfileController::class, 'changePassword']);
    });
    Route::post('send-otp', [OtpController::class, 'send'])
        ->defaults('context', 'register');

    Route::post('verify-otp', [OtpController::class, 'verify'])
        ->defaults('context', 'register');

    // Password Reset Flow
    Route::post('/forget-password/send-otp', [OtpController::class, 'send'])
        ->defaults('context', 'forget_password');

    Route::post('/forget-password/verify-otp', [OtpController::class, 'verify'])
        ->defaults('context', 'forget_password');
});

Route::post('/whatsapp/webhook', function (Request $request) {
    Log::info('--- WhatsApp Webhook Received ---');

    Log::info('Payload:', $request->all());

    Log::info('Headers:', $request->headers->all());

    return response()->json(['status' => 'success'], 200);
});
Route::get('/whatsapp/webhook', function (Request $request) {
    Log::info('--- WhatsApp Webhook Received ---');

    Log::info('Payload:', $request->all());

    Log::info('Headers:', $request->headers->all());

    return response()->json(['status' => 'success'], 200);
});

require __DIR__ . '/admin.php';
