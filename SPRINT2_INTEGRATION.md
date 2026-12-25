# TakaTrack — Sprint 2 Integration Guide (R6–R10)

Extract this ZIP directly into the root of your `TakaTrack` Laravel repository, then follow the 5 steps below.

## 1. Run Migrations (including Notifications table for R10)
```bash
php artisan notifications:table
php artisan migrate
```

## 2. Add Sprint 2 Routes to `routes/web.php`
Place these inside your `Route::middleware(['auth'])->group(function () { ... });` block:

```php
use App\Http\Controllers\RecurringRuleController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\BillController;

// R6: Recurring Transactions
Route::post('recurring/run-due', [RecurringRuleController::class, 'runDue'])->name('recurring.run');
Route::resource('recurring', RecurringRuleController::class)->except(['show']);

// R7 & R8: Monthly Budgets & Limit Warnings
Route::post('budgets/copy-last-month', [BudgetController::class, 'copyLastMonth'])->name('budgets.copy');
Route::get('budgets/status', [BudgetController::class, 'status'])->name('budgets.status');
Route::resource('budgets', BudgetController::class)->except(['show']);

// R9: Savings Goals & Contributions
Route::resource('goals', SavingsGoalController::class);
Route::post('goals/{goal}/contributions', [SavingsGoalController::class, 'addContribution'])->name('goals.contributions.store');
Route::delete('goals/{goal}/contributions/{contribution}', [SavingsGoalController::class, 'destroyContribution'])->name('goals.contributions.destroy');

// R10: Bill Reminders
Route::post('bills/{bill}/pay', [BillController::class, 'markPaid'])->name('bills.pay');
Route::post('bills/reminders/{notification}/dismiss', [BillController::class, 'dismissReminder'])->name('bills.reminders.dismiss');
Route::resource('bills', BillController::class)->except(['show']);
```

## 3. Register Scheduler Tasks (R6 & R10)
- **Laravel 11 / 12** — add to `routes/console.php`:
```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('takatrack:generate-recurring')->dailyAt('00:05');
Schedule::command('takatrack:send-bill-reminders')->dailyAt('08:00');
```
- **Laravel 10** — add inside `schedule(Schedule $schedule)` in `app/Console/Kernel.php`:
```php
$schedule->command('takatrack:generate-recurring')->dailyAt('00:05');
$schedule->command('takatrack:send-bill-reminders')->dailyAt('08:00');
```
Test both commands manually at any time:
```bash
php artisan takatrack:generate-recurring
php artisan takatrack:send-bill-reminders
```

## 4. Wire Up Existing Sprint 1 Models & Dashboard
1. **`app/Models/Transaction.php`**: Add `'recurring_rule_id'` and `'bill_id'` to `$fillable`.
2. **`app/Models/Account.php`**: In `currentBalance()`, subtract `$this->hasMany(\App\Models\GoalContribution::class)->sum('amount')` so savings goal contributions reduce the source account balance.
3. **Dashboard Controller & View (R8)**: Pass `$alerts = app(\App\Services\BudgetMonitorService::class)->getAlerts(auth()->user());` to your dashboard view and add `@include('dashboard.budget-alerts-widget', ['alerts' => $alerts])`.
4. **Blade Layout Note**: Views extend `@extends('layouts.app')` with `@section('content')`. If your Sprint 1 views use Laravel Breeze's `<x-app-layout>` component, swap `@extends('layouts.app')` / `@section('content')` for `<x-app-layout> ... </x-app-layout>`.

## 5. Configure SMTP in `.env` (for R10 Email Reminders)
For local testing/viva, set `MAIL_MAILER=log` (writes emails to `storage/logs/laravel.log`) or plug in Mailtrap / Gmail SMTP credentials.

## 6. Run Tests
```bash
php artisan test --filter=Sprint2Test
```
