<?php
// app/Notifications/AccountApproved.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountApproved extends Notification implements ShouldQueue
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Your Account Has Been Approved')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('Your account has been approved by the administrator.')
                    ->line('You can now log in and access all features of the School Management System.')
                    ->action('Login Now', url('/login'))
                    ->line('Welcome aboard!');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Account Approved',
            'message' => 'Your account has been approved. You can now log in.',
            'type' => 'success',
        ];
    }
}