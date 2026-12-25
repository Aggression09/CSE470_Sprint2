<?php

namespace App\Console\Commands;

use App\Models\Bill;
use Illuminate\Console\Command;

class SendBillRemindersCommand extends Command
{
    protected $signature = 'takatrack:send-bill-reminders';

    protected $description = 'Send in-app and email reminders for upcoming or overdue unpaid bills';

    public function handle(): int
    {
        $today = now()->startOfDay();

        $bills = Bill::with('user')
            ->where('is_paid', false)
            ->get()
            ->filter(function (Bill $bill) use ($today) {
                $remindFrom = $bill->due_date->copy()->subDays($bill->reminder_days_before)->startOfDay();
                $alreadyRemindedToday = $bill->last_reminded_at && $bill->last_reminded_at->isToday();

                return $today->gte($remindFrom) && !$alreadyRemindedToday;
            });

        $sent = 0;
        foreach ($bills as $bill) {
            $bill->sendReminder();
            $sent++;
        }

        $this->info("Sent {$sent} bill reminder(s).");

        return self::SUCCESS;
    }
}
