<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class CustomDbChannel 
{

  public function send($notifiable, Notification $notification)
  {
    $data = $notification->toDatabase($notifiable);

    return $notifiable->routeNotificationFor('database')->create([
        'id' => $notification->id,
        'lead_id' => $data['lead']?$data['lead']['id']:null, 
        'enrollment_id'=> $data['enrollment']?$data['enrollment']['id']:null,
        'counter'=> $data['counter']?$data['counter']:0,
        'type' => get_class($notification),
        'data' => $data,
        'read_at' => null,
    ]);
  }

}