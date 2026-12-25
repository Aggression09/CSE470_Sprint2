<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Services\BudgetMonitorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function __construct(protected BudgetMonitorService $monitor)
    {
    }

    public function index(Request $request): View
    {
        $month = $request->query('month', now()->format('Y-m'));
        $items = $this->monitor->getMonthStatus($request->user(), $month);
        $alerts = $items->filter(fn ($i) => in_array($i['status'], ['warning', 'exceeded'], true));

        return view('budgets.index', compact('month', 'items', 'alerts'));
    }

    public function create(Request $request): View
    {
        $categories = Category::where('type', 'expense')
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $request->user()->id))
            ->orderBy('name')
            ->get();

        return view('budgets.form', [
            'budget' => new Budget(['month' => $request->query('month', now()->format('Y-m'))]),
            'categories' => $categories,
        ]);
    }

    public function store(StoreBudgetRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Budget::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'category_id' => $data['category_id'],
                'month' => $data['month'],
            ],
            ['limit_amount' => $data['limit_amount']]
        );

        return redirect()->route('budgets.index', ['month' => $data['month']])
            ->with('success', 'Monthly budget saved.');
    }

    public function edit(Request $request, Budget $budget): View
    {
        abort_if($budget->user_id !== $request->user()->id, 403);

        $categories = Category::where('type', 'expense')
            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $request->user()->id))
            ->orderBy('name')
            ->get();

        return view('budgets.form', compact('budget', 'categories'));
    }

    public function update(StoreBudgetRequest $request, Budget $budget): RedirectResponse
    {
        abort_if($budget->user_id !== $request->user()->id, 403);

        $budget->update($request->validated());

        return redirect()->route('budgets.index', ['month' => $budget->month])
            ->with('success', 'Budget updated.');
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        abort_if($budget->user_id !== $request->user()->id, 403);

        $month = $budget->month;
        $budget->delete();

        return redirect()->route('budgets.index', ['month' => $month])
            ->with('success', 'Budget deleted.');
    }

    /**
     * Copy all budgets from the previous month into the selected month (SRS R7).
     */
    public function copyLastMonth(Request $request): RedirectResponse
    {
        $targetMonth = $request->input('month', now()->format('Y-m'));
        $prevMonth = Carbon::createFromFormat('Y-m', $targetMonth)->subMonth()->format('Y-m');

        $previousBudgets = Budget::where('user_id', $request->user()->id)
            ->where('month', $prevMonth)
            ->get();

        if ($previousBudgets->isEmpty()) {
            return redirect()->route('budgets.index', ['month' => $targetMonth])
                ->with('error', "No budgets found for {$prevMonth} to copy.");
        }

        $copied = 0;
        foreach ($previousBudgets as $prev) {
            $budget = Budget::firstOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'category_id' => $prev->category_id,
                    'month' => $targetMonth,
                ],
                ['limit_amount' => $prev->limit_amount]
            );

            if ($budget->wasRecentlyCreated) {
                $copied++;
            }
        }

        return redirect()->route('budgets.index', ['month' => $targetMonth])
            ->with('success', "Copied {$copied} budget(s) from {$prevMonth}.");
    }

    /**
     * Dedicated budget limit status and warnings page (SRS R8).
     */
    public function status(Request $request): View
    {
        $month = $request->query('month', now()->format('Y-m'));
        $items = $this->monitor->getMonthStatus($request->user(), $month);
        $alerts = $this->monitor->getAlerts($request->user(), $month);

        return view('budgets.status', compact('month', 'items', 'alerts'));
    }
}
