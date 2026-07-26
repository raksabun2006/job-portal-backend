<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private JobApplication $application)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your application status has changed')
            ->greeting("Hi {$notifiable->name},")
            ->line("Your application for \"{$this->application->job->title}\" is now: {$this->application->status}.")
            ->action('View Application', url("/candidate/applications/{$this->application->id}"))
            ->line('Thanks for using our Job Portal!');
    }
}
