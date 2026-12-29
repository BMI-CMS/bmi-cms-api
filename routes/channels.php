<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('users.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Broadcast::channel('users.{id}', fn (User $user, int $id) => $user->id === $id);
