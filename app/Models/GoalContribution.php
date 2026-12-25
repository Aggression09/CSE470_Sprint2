<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class GoalContribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'goal_id',
        'account_id',
        'amount',
        'date',
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date',
    ];

    public function goal(): BelongsTo
    {
        return $this->belongsTo(SavingsGoal::class, 'goal_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * Record a contribution towards a savings goal from a specific account.
     */
    public static function add(SavingsGoal $goal, int $accountId, float $amount, string $date, ?string $note = null): self
    {
        return DB::transaction(function () use ($goal, $accountId, $amount, $date, $note) {
            return self::create([
                'goal_id' => $goal->id,
                'account_id' => $accountId,
                'amount' => $amount,
                'date' => $date,
                'note' => $note,
            ]);
        });
    }
}
