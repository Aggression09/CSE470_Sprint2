<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class RecurringRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'category_id',
        'type',
        'amount',
        'note',
        'frequency',
        'next_run',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'next_run' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Generate all due transactions up to $asOfDate and advance next_run.
     */
    public function generateDue(?Carbon $asOfDate = null): int
    {
        $asOf = ($asOfDate ?? now())->startOfDay();
        $created = 0;

        if (!$this->is_active) {
            return 0;
        }

        DB::transaction(function () use ($asOf, &$created) {
            $nextRun = $this->next_run->copy()->startOfDay();

            while ($nextRun->lte($asOf)) {
                if ($this->end_date && $nextRun->gt($this->end_date->copy()->startOfDay())) {
                    $this->is_active = false;
                    break;
                }

                Transaction::create([
                    'user_id' => $this->user_id,
                    'account_id' => $this->account_id,
                    'category_id' => $this->category_id,
                    'recurring_rule_id' => $this->id,
                    'type' => $this->type,
                    'amount' => $this->amount,
                    'date' => $nextRun->toDateString(),
                    'note' => $this->note ?: ('Recurring: ' . ($this->category->name ?? 'Entry')),
                ]);

                $created++;
                $nextRun = $this->advanceDate($nextRun);

                if ($this->end_date && $nextRun->gt($this->end_date->copy()->startOfDay())) {
                    $this->is_active = false;
                    break;
                }
            }

            $this->next_run = $nextRun;
            $this->save();
        });

        return $created;
    }

    protected function advanceDate(Carbon $date): Carbon
    {
        return match ($this->frequency) {
            'daily' => $date->copy()->addDay(),
            'weekly' => $date->copy()->addWeek(),
            'monthly' => $date->copy()->addMonthNoOverflow(),
            'yearly' => $date->copy()->addYear(),
            default => $date->copy()->addMonthNoOverflow(),
        };
    }
}
