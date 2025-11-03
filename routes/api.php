<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AppointmentMessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteListController;
use App\Http\Controllers\HaircutController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'timestamp' => now(),
        'service' => 'Barbería API',
        'version' => '1.0.0'
    ]);
});

// RUTAS PÚBLICAS
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Haircuts públicos
Route::get('/haircuts', [HaircutController::class, 'index']);
Route::get('/haircuts/featured', [HaircutController::class, 'featured']);
Route::get('/haircuts/published', [HaircutController::class, 'published']);
Route::get('/haircuts/{haircut}', [HaircutController::class, 'show']);

// Reviews públicos
Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/reviews/{review}', [ReviewController::class, 'show']);

// Favorite lists públicos
Route::get('/favorite-lists/public', [FavoriteListController::class, 'publicLists']);

// Schedules públicos
Route::get('/schedules/active', [ScheduleController::class, 'active']);

// RUTAS PROTEGIDAS
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);

    // Haircuts
    Route::apiResource('haircuts', HaircutController::class)->except(['index', 'show']);
    Route::post('/haircuts/{haircut}/toggle-publish', [HaircutController::class, 'togglePublish']);

    // Likes
    Route::post('/haircuts/{haircut}/like', [LikeController::class, 'toggleLike']);
    Route::get('/haircuts/{haircut}/like', [LikeController::class, 'checkLike']);
    Route::get('/user/likes', [LikeController::class, 'userLikes']);

    // Favorite Lists
    Route::apiResource('favorite-lists', FavoriteListController::class);
    Route::post('/favorite-lists/{favoriteList}/haircuts/{haircut}', [FavoriteListController::class, 'addHaircut']);
    Route::delete('/favorite-lists/{favoriteList}/haircuts/{haircut}', [FavoriteListController::class, 'removeHaircut']);

    // Reviews
    Route::apiResource('reviews', ReviewController::class)->except(['index', 'show']);
    Route::post('/haircuts/{haircut}/reviews', [ReviewController::class, 'store']);
    Route::get('/user/reviews', [ReviewController::class, 'userReviews']);

    // Appointments - IMPORTANTE: stats debe ir ANTES del apiResource
    Route::get('/appointments/stats', [AppointmentController::class, 'stats']);
    Route::apiResource('appointments', AppointmentController::class);
    Route::post('/appointments/{appointment}/approve', [AppointmentController::class, 'approve']);
    Route::post('/appointments/{appointment}/reject', [AppointmentController::class, 'reject']);

    // Appointment Messages
    Route::apiResource('appointments.messages', AppointmentMessageController::class)->except(['update', 'destroy']);
    Route::put('/appointments/{appointment}/messages/{message}', [AppointmentMessageController::class, 'update']);
    Route::delete('/appointments/{appointment}/messages/{message}', [AppointmentMessageController::class, 'destroy']);

    // Schedules
    Route::apiResource('schedules', ScheduleController::class);
    Route::post('/schedules/{schedule}/activate', [ScheduleController::class, 'activate']);
    Route::post('/schedules/{schedule}/deactivate', [ScheduleController::class, 'deactivate']);

    // Notifications
    Route::apiResource('notifications', NotificationController::class)->except(['store', 'update']);
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::get('/notifications/unread/count', [NotificationController::class, 'unreadCount']);
    Route::delete('/notifications', [NotificationController::class, 'clearAll']);

    // Admin routes
    Route::get('/admin/dashboard', function (Request $request) {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol de administrador'
            ], 403);
        }
        
        return response()->json([
            'message' => 'Panel de administración',
            'user' => $request->user()
        ]);
    });
});