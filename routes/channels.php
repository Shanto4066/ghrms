<?php

use App\Models\WhistleblowerThread;
use Illuminate\Support\Facades\Log;
use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    Log::info('User ID: ' . $id);
    Debugbar::addMessage('User ID: ' . $id);
    return (int) $user->id === (int) $id;
});

Broadcast::channel('whistleblower.thread.{threadId}', function ($user, $threadId) {
    Log::info('Thread ID: ' . $threadId);
    Debugbar::addMessage('Thread ID: ' . $threadId);
    $thread = WhistleblowerThread::find($threadId);
    if (!$thread) return false;
    return $user->id == $thread->sender_id || $user->id == $thread->recipient_id;
});
