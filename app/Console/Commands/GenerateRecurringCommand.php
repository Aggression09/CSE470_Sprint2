<?php

namespace App\Console\Commands;

use App\Models\RecurringRule;
use Illuminate\Console\Command;

class GenerateRecurringCommand extends Command
{
    protected $signature = 'takatrack:generate-recurring';

    protected $description = 'Generate all due recurring income and expense transactions';

    public function handle(): int
    {
        $rules = RecurringRule::with('category')
            ->where('is_active', true)
            ->whereDate('next_run', '<=', now()->toDateString())
            ->get();

        $createdCount = 0;

        foreach ($rules as $rule) {
            $createdCount += $rule->generateDue();
        }

        $this->info("Processed {$rules->count()} rule(s); generated {$createdCount} transaction(s).");

        return self::SUCCESS;
    }
}
