<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $users = \App\Models\User::where('id', '!=', auth()->id())->get();
        return view('dashboard', compact('users'));
    })->name('dashboard');

    Route::post('/send-message', [ChatController::class, 'send'])->name('send.message');

    Route::get('/group-chat', [ChatController::class, 'groupIndex'])->name('group.chat');
    Route::post('/group-chat/send', [ChatController::class, 'groupSend'])->name('group.send');

    Route::get('/private-chat', [ChatController::class, 'privateIndex'])->name('private.chat');
    Route::post('/send-message', [ChatController::class, 'send'])->name('send.message');

    Route::get('/online-users', function () {
        return view('chat.online');
    })->name('online.users');
});

require __DIR__.'/auth.php';