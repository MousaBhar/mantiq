<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\LearnerController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Models\Certificate;
use Illuminate\Support\Facades\Route;

// Public authentication
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Password reset (OTP)
Route::post('/forgot-password', [PasswordResetController::class, 'requestOtp'])->middleware('throttle:5,1');
Route::post('/verify-reset-otp', [PasswordResetController::class, 'verifyOtp'])->middleware('throttle:10,1');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:5,1');

// Public catalog
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/courses', [CatalogController::class, 'index']);
Route::get('/courses/{content}', [CatalogController::class, 'show']);
Route::get('/search', [CatalogController::class, 'search']);

// Public certificate verification (used by the QR code / mobile app)
Route::get('/certificates/verify/{code}', function (string $code) {
    $certificate = Certificate::with(['user:id,name', 'content:id,title,title_ar'])
        ->where('code', strtoupper(trim($code)))->first();

    abort_unless($certificate, 404);

    return response()->json([
        'valid' => true,
        'code' => $certificate->code,
        'recipient' => $certificate->recipient,
        'course' => $certificate->course_title ?: $certificate->content?->title,
        'issued_at' => $certificate->issued_at,
    ]);
})->middleware('throttle:60,1');

// Authenticated learner
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/progress', [CatalogController::class, 'progress']);
    Route::get('/reviews', [LearnerController::class, 'reviews']);
    Route::post('/reviews/{review}', [LearnerController::class, 'answerReview']);
    Route::get('/notifications', [LearnerController::class, 'notifications']);
    Route::post('/notifications/read', [LearnerController::class, 'readNotifications']);
});

// Admin categories
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
});
