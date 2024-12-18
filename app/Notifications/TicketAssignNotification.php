<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class TicketAssignNotification extends Notification
{
    use Queueable;
    protected $ticket_info,$addedBy;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($ticket_info,$addedBy)
    {
        $this->ticket_info = $ticket_info;
        $this->addedBy = $addedBy;
         
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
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
            'ticket_info'  => $this->ticket_info,// ticket information
            'addedBy'      => $this->addedBy, // creator
            'user'         => $notifiable // send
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
