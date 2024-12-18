<?php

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

use Illuminate\Support\Facades\Auth;

Broadcast::channel('App.User.{id}', function ($user,$id) {

   // $user =  $agent = Auth::guard('agent')->user();
    return (int) $user->id === (int) $id;
});

Broadcast::channel('App.Models.Agent.{id}', function ($user, $id) {

   //  $user = Auth::guard('agent')->user();
  //  return true;
    return $user->id == $id;
});
