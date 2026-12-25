<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBillRequest;
use App\Models\Account;
use App\Models\Bill;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $upcomingBills = Bill::with('category')
            ->where('user_id', $user->id)
            ->where('is_paid', false)
            ->orderBy('due_date')
            ->get();

        $paidBills = Bill::with('category')
            ->where('user_id', $user->id)
            ->where('is_paid', true)
            ->latest('paid_at')
            ->limit(20)
            ->get();

        $accounts = Account::where('user_id', $user->id)->get();
        $unreadReminders = $user->unreadNotifications()
            ->where('type', \App\Notifications\BillReminderNotification::class)
            ->get();

        return view('bills.index', compact('upcomingBills', 'paidBills', 'accounts', 'unreadReminders'));
    }

    public function create(Request $request): View
    {
        $categories = Category::where('type', 'expense')
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $request->user()->id))
            ->orderBy('name')
            ->get();

        return view('bills.form', [
            'bill' => new Bill(['reminder_days_before' => 3]),
            'categories' => $categories,
        ]);
    }

    public function store(StoreBillRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['reminder_days_before'] = $data['reminder_days_before'] ?? 3;

        Bill::create($data);

        return redirect()->route('bills.index')
            ->with('success', 'Bill added.');
    }

    public function edit(Request $request, Bill $bill): View
    {
        abort_if($bill->user_id !== $request->user()->id, 403);

        $categories = Category::where('type', 'expense')
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $request->user()->id))
            ->orderBy('name')
            ->get();

        return view('bills.form', compact('bill', 'categories'));
    }

    public function update(StoreBillRequest $request, Bill $bill): RedirectResponse
    {
        abort_if($bill->user_id !== $request->user()->id, 403);

        $bill->update($request->validated());

        return redirect()->route('bills.index')
            ->with('success', 'Bill updated.');
    }

    public function destroy(Request $request, Bill $bill): RedirectResponse
    {
        abort_if($bill->user_id !== $request->user()->id, 403);

        $bill->delete();

        return redirect()->route('bills.index')
            ->with('success', 'Bill deleted.');
    }

    public function markPaid(Request $request, Bill $bill): RedirectResponse
    {
        abort_if($bill->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'account_id' => ['nullable', 'integer', 'exists:accounts,id'],
        ]);

        $accountId = null;
        if (!empty($validated['account_id'])) {
            $account = Account::where('id', $validated['account_id'])
                ->where('user_id', $request->user()->id)
                ->firstOrFail();
            $accountId = $account->id;
        }

        $bill->markPaid($accountId);

        return redirect()->route('bills.index')
            ->with('success', "Bill \"{$bill->title}\" marked as paid.");
    }

    public function dismissReminder(Request $request, string $notificationId): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($notificationId);
        $notification->markAsRead();

        return redirect()->route('bills.index');
    }
}
