<?php

namespace App\Notifications;

use App\Models\Bill;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BillReminderNotification extends Notification
{
    use Queueable;

    public function __construct(public Bill $bill)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $dueDate = $this->bill->due_date->format('d M Y');
        $statusText = $this->bill->isOverdue() ? 'Overdue Bill' : 'Upcoming Bill Reminder';

        return (new MailMessage)
            ->subject("TakaTrack: {$statusText} - {$this->bill->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your bill \"{$this->bill->title}\" for BDT " . number_format((float) $this->bill->amount, 2) . " is due on {$dueDate}.")
            ->action('View Bills', url('/bills'))
            ->line('Mark it as paid in TakaTrack once completed to stop further reminders.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'bill_id' => $this->bill->id,
            'title' => $this->bill->title,
            'amount' => (float) $this->bill->amount,
            'due_date' => $this->bill->due_date->toDateString(),
            'is_overdue' => $this->bill->isOverdue(),
            'message' => sprintf(
                'Bill "%s" (BDT %s) is due on %s.',
                $this->bill->title,
                number_format((float) $this->bill->amount, 2),
                $this->bill->due_date->format('d M Y')
            ),
        ];
    }
}
