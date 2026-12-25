<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavingsGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'target_amount',
        'target_date',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'target_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(GoalContribution::class, 'goal_id')->latest('date');
    }

    public function savedAmount(): float
    {
        return (float) $this->contributions()->sum('amount');
    }

    public function remainingAmount(): float
    {
        return max(0.0, (float) $this->target_amount - $this->savedAmount());
    }

    public function progress(): float
    {
        if ((float) $this->target_amount <= 0) {
            return 0.0;
        }

        return min(100.0, round(($this->savedAmount() / (float) $this->target_amount) * 100, 1));
    }
}
