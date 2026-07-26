<?php

namespace App\Notifications;

use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InterviewScheduled extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Interview $interview)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $job = $this->interview->application->job;

        $mail = (new MailMessage)
            ->subject('Interview Scheduled')
            ->greeting("Hi {$notifiable->name},")
            ->line("You have an interview for \"{$job->title}\" on {$this->interview->date}.");

        if ($this->interview->meeting_link) {
            $mail->action('Join Meeting', $this->interview->meeting_link);
        } elseif ($this->interview->location) {
            $mail->line("Location: {$this->interview->location}");
        }

        return $mail->line('Good luck!');
    }
}
