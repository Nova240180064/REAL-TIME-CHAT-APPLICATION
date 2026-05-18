<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('private-chat.{id1}.{id2}', function ($user, $id1, $id2) {
    return (int) $user->id === (int) $id1 || (int) $user->id === (int) $id2;
});

Broadcast::channel('online-users', function ($user) {
    return [
        'id'   => $user->id,
        'name' => $user->name,
    ];
});