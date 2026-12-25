<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Support\Collection;

class BudgetMonitorService
{
    /**
     * Build status summaries for all budgets of a user in a given month (YYYY-MM).
     */
    public function getMonthStatus(User $user, ?string $month = null): Collection
    {
        $month = $month ?: now()->format('Y-m');

        return Budget::with('category')
            ->where('user_id', $user->id)
            ->where('month', $month)
            ->get()
            ->map(function (Budget $budget) {
                $spent = $budget->spent();
                $limit = (float) $budget->limit_amount;
                $percent = $budget->percentUsed();
                $status = $budget->checkLimit();

                return [
                    'budget' => $budget,
                    'category_name' => $budget->category->name ?? 'Uncategorized',
                    'limit' => $limit,
                    'spent' => $spent,
                    'remaining' => max(0.0, $limit - $spent),
                    'overspent' => max(0.0, $spent - $limit),
                    'percent' => $percent,
                    'bar_width' => min(100.0, $percent),
                    'status' => $status, // 'ok' | 'warning' | 'exceeded'
                ];
            })
            ->sortByDesc('percent')
            ->values();
    }

    /**
     * Return only budgets that have hit >= 80% (warning) or >= 100% (exceeded).
     */
    public function getAlerts(User $user, ?string $month = null): Collection
    {
        return $this->getMonthStatus($user, $month)
            ->filter(fn (array $item) => in_array($item['status'], ['warning', 'exceeded'], true))
            ->values();
    }
}
