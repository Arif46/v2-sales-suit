<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class EnrollmentApplicationStatusChange extends Notification
{
    use Queueable;
    protected $changedTo, $lead, $enrollment, $application;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($changedTo, $lead, $enrollment, $application)
    {
        $this->changedTo = $changedTo;
        $this->lead = $lead;
        $this->enrollment = $enrollment;
        $this->application = $application;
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
            'changedTo' => $this->changedTo,
            'lead' => $this->lead,
            'enrollment' => $this->enrollment,
            'application' => $this->application,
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
