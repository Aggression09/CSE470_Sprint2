@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('goals.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; All Goals</a>
            <h1 class="text-2xl font-bold text-gray-800 mt-1">{{ $goal->title }}</h1>
        </div>
        <form method="POST" action="{{ route('goals.destroy', $goal) }}" onsubmit="return confirm('Delete this savings goal and all its contributions?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-1.5 bg-red-600 text-white text-sm rounded hover:bg-red-700">Delete Goal</button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-3 gap-4 text-center mb-4">
            <div>
                <div class="text-xs text-gray-500">Saved</div>
                <div class="text-lg font-bold text-emerald-600">BDT {{ number_format($goal->savedAmount(), 2) }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Target</div>
                <div class="text-lg font-bold text-gray-800">BDT {{ number_format($goal->target_amount, 2) }}</div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Remaining</div>
                <div class="text-lg font-bold text-amber-600">BDT {{ number_format($goal->remainingAmount(), 2) }}</div>
            </div>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-3.5 overflow-hidden">
            <div class="bg-emerald-500 h-3.5 rounded-full" style="width: {{ $goal->progress() }}%"></div>
        </div>
        <div class="text-right text-xs text-gray-600 mt-1">{{ $goal->progress() }}% complete</div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Add Contribution</h2>
        <form method="POST" action="{{ route('goals.contributions.store', $goal) }}" class="grid md:grid-cols-4 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-700">From Account</label>
                <select name="account_id" class="mt-1 w-full border rounded px-2 py-2 text-sm" required>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700">Amount (BDT)</label>
                <input type="number" step="0.01" name="amount" class="mt-1 w-full border rounded px-2 py-2 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700">Date</label>
                <input type="date" name="date" value="{{ now()->format('Y-m-d') }}" class="mt-1 w-full border rounded px-2 py-2 text-sm" required>
            </div>
            <div>
                <button type="submit" class="w-full px-4 py-2 bg-emerald-600 text-white text-sm rounded hover:bg-emerald-700">
                    + Add
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Date</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Account</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Amount (BDT)</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($goal->contributions as $c)
                    <tr>
                        <td class="px-4 py-3">{{ $c->date->format('d M Y') }}</td>
                        <td class="px-4 py-3">{{ $c->account->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($c->amount, 2) }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('goals.contributions.destroy', [$goal, $c]) }}" onsubmit="return confirm('Remove this contribution?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Remove</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">No contributions recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
