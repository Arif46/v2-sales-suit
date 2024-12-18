<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\CustomDbChannel;

class RequirementNotification extends Notification
{
    use Queueable;
    protected $lead, $requirements, $addedBy;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($lead, $requirements, $addedBy)
    {
        $this->lead = $lead;
        $this->requirements = $requirements;
        $this->addedBy     = $addedBy;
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
            'lead' => $this->lead,
            'requirements' => $this->requirements,
            'addedBy'     => $this->addedBy,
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
