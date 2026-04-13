<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use Laravel\Fortify\Features;

// Route::inertia('/', 'Welcome', [

//     'canRegister' => Features::enabled(Features::registration()),
// ])->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::inertia('dashboard', 'Dashboard')->name('dashboard');
// });

Route::get('/', function () {
    return response()->json([
        'message' => 'API is running'
    ]);
});
Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('login', 'login');
    Route::post('register', 'register');
});

Broadcast::routes([
    'middleware' => ['auth:sanctum']
]);
Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('menu')->controller(MenuController::class)->group(function () {
        Route::post('list', 'index');
    });

    Route::prefix('message')->controller(ChatController::class)->group(function () {
        Route::post('send', 'send');
    });

    Route::prefix('user')->controller(UserController::class)->group(function () {
        Route::get('info', 'info');
        Route::get('list', 'list');
    });
});
require __DIR__ . '/settings.php';
