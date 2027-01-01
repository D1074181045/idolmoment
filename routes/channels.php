<?php

use Illuminate\Support\Facades\Broadcast;
use App\Other\UserNameCrypto;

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

Broadcast::channel('chat-channel', function ($user) {
    return !is_null($user);
});

Broadcast::channel('unlock-character-channel-{name}', function ($user, $name) {
    return UserNameCrypto::UserNameEncrypt2($user->name . '|' . $user->logged_at) === $name;
});

Broadcast::channel('danger-channel-{name}', function ($user, $name) {
    return UserNameCrypto::UserNameEncrypt2($user->name . '|' . $user->logged_at) === $name;
});

Broadcast::channel('news-channel', function ($user) {
    return !is_null($user);
});
