<?php

use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\testController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/test', [testController::class, 'test']);
    Route::get('/debug-cache', function () {
        return response()->json([
            'sidebar_'.Auth::id() => Cache::get('sidebar_'.Auth::id() ),
            'receivers_'.Auth::id()  => Cache::get('receivers_'.Auth::id() ),
        ]);
    });
    // Route::get('/debug-cache', function () {
    //     return response()->json(Cache::get('receivers_1'));
    // });
    Route::get('/', [HomeController::class, 'Home'])->name('dashboard');
    Route::get('/sidebar-data', [HomeController::class, 'getSidebarData'])->name('sidebar.data');
    Route::get('/user/{user}', [MessageController::class, 'openPrivateChat'])->name('chat.user');
    Route::get('/group/{group}', [MessageController::class, 'openGroupChat'])->name('chat.group');
    Route::post('/message', [MessageController::class, 'store'])->name('message.store');
    Route::delete('/message/{message}', [MessageController::class, 'destroy'])->name('message.destroy');
    Route::get('/message/older/{type}/{roomId}', [MessageController::class, 'loadOlderMessages'])->name('message.loadOlderMessages');

    Route::post('/group', [GroupController::class, 'store'])->name('group.store');
    Route::put('/group/{group}', [GroupController::class, 'update'])->name('group.update');
    Route::delete('/group/{group}', [GroupController::class, 'destroy'])->name('group.destroy');

    Route::post('/user/block-unblock', [UserController::class, 'blockUnblock'])
    ->name('user.blockUnblock');
    Route::post('/group/can-send-messages', [GroupController::class, 'canSendMessages'])
    ->name('group.can-send-messages');

    Route::middleware(['admin'])->group(function () {
        Route::post('/user', [UserController::class, 'store'])->name('user.store');
        Route::post('/user/change-role/{user}', [UserController::class, 'changeRole'])
            ->name('user.changeRole');

    });

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
