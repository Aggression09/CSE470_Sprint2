<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoalContributionRequest;
use App\Http\Requests\StoreSavingsGoalRequest;
use App\Models\Account;
use App\Models\GoalContribution;
use App\Models\SavingsGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavingsGoalController extends Controller
{
    public function index(Request $request): View
    {
        $goals = SavingsGoal::with('contributions')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('goals.index', compact('goals'));
    }

    public function create(): View
    {
        return view('goals.form', ['goal' => new SavingsGoal()]);
    }

    public function store(StoreSavingsGoalRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $goal = SavingsGoal::create($data);

        return redirect()->route('goals.show', $goal)
            ->with('success', 'Savings goal created.');
    }

    public function show(Request $request, SavingsGoal $goal): View
    {
        abort_if($goal->user_id !== $request->user()->id, 403);

        $goal->load(['contributions.account']);
        $accounts = Account::where('user_id', $request->user()->id)->get();

        return view('goals.show', compact('goal', 'accounts'));
    }

    public function edit(Request $request, SavingsGoal $goal): View
    {
        abort_if($goal->user_id !== $request->user()->id, 403);

        return view('goals.form', compact('goal'));
    }

    public function update(StoreSavingsGoalRequest $request, SavingsGoal $goal): RedirectResponse
    {
        abort_if($goal->user_id !== $request->user()->id, 403);

        $goal->update($request->validated());

        return redirect()->route('goals.show', $goal)
            ->with('success', 'Savings goal updated.');
    }

    public function destroy(Request $request, SavingsGoal $goal): RedirectResponse
    {
        abort_if($goal->user_id !== $request->user()->id, 403);

        $goal->delete();

        return redirect()->route('goals.index')
            ->with('success', 'Savings goal deleted.');
    }

    public function addContribution(StoreGoalContributionRequest $request, SavingsGoal $goal): RedirectResponse
    {
        abort_if($goal->user_id !== $request->user()->id, 403);

        $data = $request->validated();

        // Ensure the selected account belongs to the authenticated user
        $account = Account::where('id', $data['account_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        GoalContribution::add(
            $goal,
            $account->id,
            (float) $data['amount'],
            $data['date'],
            $data['note'] ?? null
        );

        return redirect()->route('goals.show', $goal)
            ->with('success', 'Contribution added to savings goal.');
    }

    public function destroyContribution(Request $request, SavingsGoal $goal, GoalContribution $contribution): RedirectResponse
    {
        abort_if($goal->user_id !== $request->user()->id || $contribution->goal_id !== $goal->id, 403);

        $contribution->delete();

        return redirect()->route('goals.show', $goal)
            ->with('success', 'Contribution removed.');
    }
}
