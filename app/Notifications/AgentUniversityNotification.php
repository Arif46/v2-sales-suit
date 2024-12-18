<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AgentUniversityNotification extends Notification
{
    use Queueable;
    protected $university, $company, $addedBy,$actionType;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($university,$company, $addedBy,$actionType)
    {
        $this->university         = $university;
        $this->company    = $company;
        $this->addedBy        = $addedBy;
        $this->actionType        = $actionType;         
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
            'university'  => $this->university,// university information
            'company' => $this->company, // company information
            'addedBy' => $this->addedBy, // addedBy
            'actionType' => $this->actionType, // notification type
            'user'    => $notifiable // send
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
