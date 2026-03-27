<?php
// app/Notifications/NewAnnouncement.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAnnouncement extends Notification implements ShouldQueue
{
    use Queueable;

    protected $announcement;

    public function __construct($announcement)
    {
        $this->announcement = $announcement;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Announcement: ' . $this->announcement->title)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('**' . $this->announcement->title . '**')
                    ->line($this->announcement->content)
                    ->line('Priority: ' . ucfirst($this->announcement->priority))
                    ->action('View Details', url('/announcements/' . $this->announcement->id))
                    ->line('Thank you for staying informed!');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'New Announcement',
            'message' => $this->announcement->title,
            'announcement_id' => $this->announcement->id,
            'priority' => $this->announcement->priority,
            'type' => 'announcement',
        ];
    }
}