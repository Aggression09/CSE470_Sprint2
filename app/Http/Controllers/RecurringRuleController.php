<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecurringRuleRequest;
use App\Models\Account;
use App\Models\Category;
use App\Models\RecurringRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecurringRuleController extends Controller
{
    public function index(Request $request): View
    {
        $rules = RecurringRule::with(['account', 'category'])
            ->where('user_id', $request->user()->id)
            ->orderBy('next_run')
            ->paginate(15);

        return view('recurring.index', compact('rules'));
    }

    public function create(Request $request): View
    {
        $accounts = Account::where('user_id', $request->user()->id)->get();
        $categories = Category::whereNull('user_id')
            ->orWhere('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();

        return view('recurring.form', [
            'rule' => new RecurringRule(),
            'accounts' => $accounts,
            'categories' => $categories,
        ]);
    }

    public function store(StoreRecurringRuleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['is_active'] = $request->boolean('is_active', true);

        RecurringRule::create($data);

        return redirect()->route('recurring.index')
            ->with('success', 'Recurring rule created.');
    }

    public function edit(Request $request, RecurringRule $recurring): View
    {
        abort_if($recurring->user_id !== $request->user()->id, 403);

        $accounts = Account::where('user_id', $request->user()->id)->get();
        $categories = Category::whereNull('user_id')
            ->orWhere('user_id', $request->user()->id)
            ->orderBy('name')
            ->get();

        return view('recurring.form', [
            'rule' => $recurring,
            'accounts' => $accounts,
            'categories' => $categories,
        ]);
    }

    public function update(StoreRecurringRuleRequest $request, RecurringRule $recurring): RedirectResponse
    {
        abort_if($recurring->user_id !== $request->user()->id, 403);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $recurring->update($data);

        return redirect()->route('recurring.index')
            ->with('success', 'Recurring rule updated.');
    }

    public function destroy(Request $request, RecurringRule $recurring): RedirectResponse
    {
        abort_if($recurring->user_id !== $request->user()->id, 403);

        $recurring->delete();

        return redirect()->route('recurring.index')
            ->with('success', 'Recurring rule deleted.');
    }

    /**
     * Manually trigger due recurring rules for the authenticated user (useful for testing/viva).
     */
    public function runDue(Request $request): RedirectResponse
    {
        $rules = RecurringRule::where('user_id', $request->user()->id)
            ->where('is_active', true)
            ->whereDate('next_run', '<=', now()->toDateString())
            ->get();

        $totalCreated = 0;
        foreach ($rules as $rule) {
            $totalCreated += $rule->generateDue();
        }

        return redirect()->route('recurring.index')
            ->with('success', "Generated {$totalCreated} due recurring transaction(s).");
    }
}
