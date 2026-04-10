<?php

namespace App\Notifications;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnquiryNotification extends Notification
{
    use Queueable;

    public function __construct(public Enquiry $enquiry) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Enquiry: ' . ($this->enquiry->subject ?? 'No Subject'))
            ->greeting('New contact form submission')
            ->line("From: {$this->enquiry->first_name} {$this->enquiry->last_name} <{$this->enquiry->email}>")
            ->line("Phone: {$this->enquiry->phone}")
            ->line("Message: {$this->enquiry->message}")
            ->action('View in Dashboard', url('/dashboard'));
    }
}
