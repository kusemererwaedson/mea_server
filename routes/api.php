<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{
    AuthController,
    PostController,
    PageController,
    ServiceController,
    MediaController,
    EnquiryController,
    StatController,
    TestimonialController,
    SettingController,
    SeoMetaController,
    DashboardController,
};

Route::prefix('v1')->group(function () {

    // ── PUBLIC ──────────────────────────────────────────────────────────────

    Route::post('auth/login',  [AuthController::class, 'login']);
    Route::post('auth/forgot', [AuthController::class, 'forgot']);
    Route::post('auth/reset',  [AuthController::class, 'reset']);

    Route::get('posts',              [PostController::class, 'index']);
    Route::get('posts/slug/{slug}',   [PostController::class, 'show']);

    Route::get('pages',                [PageController::class, 'index']);
    Route::get('pages/slug/{slug}',   [PageController::class, 'show']);

    Route::get('services',            [ServiceController::class, 'index']);
    Route::get('services/slug/{slug}',[ServiceController::class, 'show']);

    Route::get('stats',           [StatController::class, 'index']);
    Route::get('testimonials',    [TestimonialController::class, 'index']);

    Route::get('settings',        [SettingController::class, 'public']);
    Route::get('seo',             [SeoMetaController::class, 'forRoute']); // ?path=/about

    Route::post('enquiries',      [EnquiryController::class, 'store']);

    // ── PROTECTED (Sanctum) ─────────────────────────────────────────────────

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me',      [AuthController::class, 'me']);

        Route::get('dashboard',    [DashboardController::class, 'index']);

        Route::get('posts/{post}',     [PostController::class, 'showById']);
        Route::apiResource('posts',    PostController::class)->except(['index', 'show']);
        Route::get('pages/{page}',      [PageController::class, 'showById']);
        Route::apiResource('pages',    PageController::class)->except(['index', 'show']);
        Route::get('services/{service}', [ServiceController::class, 'showById']);
        Route::apiResource('services', ServiceController::class)->except(['index', 'show']);

        Route::post('media/upload',         [MediaController::class, 'store']);
        Route::get('media',                 [MediaController::class, 'index']);
        Route::delete('media/{media}',      [MediaController::class, 'destroy']);

        Route::get('enquiries',             [EnquiryController::class, 'index']);
        Route::get('enquiries/{enquiry}',   [EnquiryController::class, 'show']);
        Route::patch('enquiries/{enquiry}/read', [EnquiryController::class, 'markRead']);
        Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy']);

        Route::get('stats',        [StatController::class, 'adminIndex']);
        Route::apiResource('stats',        StatController::class)->except(['index']);
        Route::get('testimonials', [TestimonialController::class, 'adminIndex']);
        Route::apiResource('testimonials', TestimonialController::class)->except(['index']);

        Route::get('settings/all',  [SettingController::class, 'index']);
        Route::put('settings',      [SettingController::class, 'update']);

        Route::get('seo/all',       [SeoMetaController::class, 'index']);
        Route::post('seo',          [SeoMetaController::class, 'store']);
        Route::put('seo/{seoMeta}', [SeoMetaController::class, 'update']);
    });
});
