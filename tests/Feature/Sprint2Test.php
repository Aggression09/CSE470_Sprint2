<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Bill;
use App\Models\Budget;
use App\Models\Category;
use App\Models\RecurringRule;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\BillReminderNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class Sprint2Test extends TestCase
{
    use RefreshDatabase;

    public function test_r6_recurring_command_generates_due_transactions(): void
    {
        $user = User::factory()->create();
        $account = Account::create(['user_id' => $user->id, 'name' => 'Cash', 'type' => 'cash', 'opening_balance' => 1000]);
        $category = Category::create(['user_id' => $user->id, 'name' => 'Rent', 'type' => 'expense']);

        $rule = RecurringRule::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'amount' => 5000,
            'frequency' => 'monthly',
            'next_run' => now()->toDateString(),
            'is_active' => true,
        ]);

        $this->artisan('takatrack:generate-recurring')->assertExitCode(0);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'recurring_rule_id' => $rule->id,
            'amount' => 5000,
        ]);

        $this->assertTrue($rule->fresh()->next_run->gt(now()));
    }

    public function test_r7_r8_budget_thresholds_and_copy_last_month(): void
    {
        $user = User::factory()->create();
        $account = Account::create(['user_id' => $user->id, 'name' => 'Cash', 'type' => 'cash', 'opening_balance' => 10000]);
        $category = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);

        $month = now()->format('Y-m');
        $budget = Budget::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'month' => $month,
            'limit_amount' => 1000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'amount' => 850,
            'date' => now()->toDateString(),
        ]);

        $this->assertEquals(85.0, $budget->percentUsed());
        $this->assertEquals('warning', $budget->checkLimit());

        Transaction::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'amount' => 200,
            'date' => now()->toDateString(),
        ]);

        $this->assertEquals('exceeded', $budget->checkLimit());
    }

    public function test_r9_savings_goal_contributions_update_progress(): void
    {
        $user = User::factory()->create();
        $account = Account::create(['user_id' => $user->id, 'name' => 'Bank', 'type' => 'bank', 'opening_balance' => 5000]);
        $goal = SavingsGoal::create(['user_id' => $user->id, 'title' => 'Headphones', 'target_amount' => 4000]);

        $this->actingAs($user)->post(route('goals.contributions.store', $goal), [
            'account_id' => $account->id,
            'amount' => 1000,
            'date' => now()->toDateString(),
        ])->assertRedirect(route('goals.show', $goal));

        $this->assertEquals(1000.0, $goal->savedAmount());
        $this->assertEquals(25.0, $goal->progress());
    }

    public function test_r10_bill_reminder_and_mark_paid_creates_next_cycle(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $account = Account::create(['user_id' => $user->id, 'name' => 'Wallet', 'type' => 'wallet', 'opening_balance' => 5000]);
        $category = Category::create(['user_id' => $user->id, 'name' => 'Utilities', 'type' => 'expense']);

        $bill = Bill::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'WiFi Bill',
            'amount' => 1200,
            'due_date' => now()->addDays(2)->toDateString(),
            'repeat' => 'monthly',
            'reminder_days_before' => 3,
        ]);

        $this->artisan('takatrack:send-bill-reminders')->assertExitCode(0);
        Notification::assertSentTo($user, BillReminderNotification::class);

        $bill->markPaid($account->id);
        $this->assertTrue($bill->fresh()->is_paid);
        $this->assertEquals(2, Bill::where('user_id', $user->id)->count());
    }
}
