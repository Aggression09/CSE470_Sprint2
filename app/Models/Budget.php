<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'month',
        'limit_amount',
    ];

    protected $casts = [
        'limit_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Total expenses recorded in this budget's category (and its subcategories) for the budget month.
     */
    public function spent(): float
    {
        $start = Carbon::createFromFormat('Y-m', $this->month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $categoryIds = Category::where('id', $this->category_id)
            ->orWhere('parent_id', $this->category_id)
            ->pluck('id');

        return (float) Transaction::where('user_id', $this->user_id)
            ->where('type', 'expense')
            ->whereIn('category_id', $categoryIds)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->sum('amount');
    }

    /**
     * Percentage of the monthly limit used (0 to 100+).
     */
    public function percentUsed(): float
    {
        if ((float) $this->limit_amount <= 0) {
            return 0.0;
        }

        return round(($this->spent() / (float) $this->limit_amount) * 100, 1);
    }

    /**
     * Check budget threshold status per SRS R8 (alerts at 80% and 100%).
     *
     * @return string 'ok' | 'warning' | 'exceeded'
     */
    public function checkLimit(): string
    {
        $percent = $this->percentUsed();

        if ($percent >= 100.0) {
            return 'exceeded';
        }

        if ($percent >= 80.0) {
            return 'warning';
        }

        return 'ok';
    }
}
