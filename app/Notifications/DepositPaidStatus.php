<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class DepositPaidStatus extends Notification
{
    use Queueable;
    protected $counter, $enrollment, $application, $lead;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($counter, $enrollment, $application, $lead)
    {
        $this->enrollment = $enrollment;
        $this->application = $application;
        $this->lead = $lead;
        $this->counter = $counter;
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
            'enrollment' => $this->enrollment,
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
