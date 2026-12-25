<?php

namespace App\Models;

use App\Notifications\BillReminderNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'amount',
        'due_date',
        'repeat',
        'is_paid',
        'paid_at',
        'reminder_days_before',
        'last_reminded_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
        'last_reminded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'bill_id');
    }

    public function isOverdue(): bool
    {
        return !$this->is_paid && $this->due_date->lt(now()->startOfDay());
    }

    /**
     * Mark bill as paid, optionally create a linked expense transaction,
     * and schedule the next occurrence if repeat != 'none'.
     */
    public function markPaid(?int $accountId = null): ?Transaction
    {
        return DB::transaction(function () use ($accountId) {
            $this->update([
                'is_paid' => true,
                'paid_at' => now(),
            ]);

            $transaction = null;
            if ($accountId && $this->category_id) {
                $transaction = Transaction::create([
                    'user_id' => $this->user_id,
                    'account_id' => $accountId,
                    'category_id' => $this->category_id,
                    'bill_id' => $this->id,
                    'type' => 'expense',
                    'amount' => $this->amount,
                    'date' => now()->toDateString(),
                    'note' => 'Bill paid: ' . $this->title,
                ]);
            }

            if ($this->repeat !== 'none') {
                $nextDue = $this->nextDueDate($this->due_date);

                self::create([
                    'user_id' => $this->user_id,
                    'category_id' => $this->category_id,
                    'title' => $this->title,
                    'amount' => $this->amount,
                    'due_date' => $nextDue->toDateString(),
                    'repeat' => $this->repeat,
                    'is_paid' => false,
                    'reminder_days_before' => $this->reminder_days_before,
                ]);
            }

            return $transaction;
        });
    }

    /**
     * Send both in-app (database) and email reminder to the bill owner.
     */
    public function sendReminder(): void
    {
        $this->user->notify(new BillReminderNotification($this));
        $this->update(['last_reminded_at' => now()]);
    }

    protected function nextDueDate(Carbon $date): Carbon
    {
        return match ($this->repeat) {
            'weekly' => $date->copy()->addWeek(),
            'monthly' => $date->copy()->addMonthNoOverflow(),
            'yearly' => $date->copy()->addYear(),
            default => $date->copy(),
        };
    }
}
