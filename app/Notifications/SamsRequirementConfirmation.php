<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\CustomDbChannel;

class SamsRequirementConfirmation extends Notification
{
    use Queueable;
    protected $counter, $req_map, $application, $lead;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($counter, $req_map, $application, $lead)
    {
        $this->counter = $counter;
        $this->req_map = $req_map;
        $this->application = $application;
        $this->lead = $lead;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [CustomDbChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toDatabase($notifiable)
    {
        return [
            'req_map' => $this->req_map,
            'application' => $this->application,
            'lead' => $this->lead,
            'counter' => $this->counter,
            'user'        => $notifiable
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
