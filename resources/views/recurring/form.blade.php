@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $rule->exists ? 'Edit Recurring Rule' : 'New Recurring Rule' }}
    </h1>

    <form method="POST" action="{{ $rule->exists ? route('recurring.update', $rule) : route('recurring.store') }}" class="bg-white shadow rounded-lg p-6 space-y-4">
        @csrf
        @if($rule->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700">Type</label>
            <select name="type" class="mt-1 w-full border rounded px-3 py-2">
                <option value="expense" @selected(old('type', $rule->type) === 'expense')>Expense</option>
                <option value="income" @selected(old('type', $rule->type) === 'income')>Income</option>
            </select>
            @error('type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Account</label>
            <select name="account_id" class="mt-1 w-full border rounded px-3 py-2" required>
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}" @selected(old('account_id', $rule->account_id) == $account->id)>
                        {{ $account->name }} ({{ ucfirst($account->type) }})
                    </option>
                @endforeach
            </select>
            @error('account_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Category</label>
            <select name="category_id" class="mt-1 w-full border rounded px-3 py-2" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $rule->category_id) == $category->id)>
                        {{ $category->name }} ({{ ucfirst($category->type) }})
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Amount (BDT)</label>
            <input type="number" step="0.01" name="amount" value="{{ old('amount', $rule->amount) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            @error('amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Frequency</label>
            <select name="frequency" class="mt-1 w-full border rounded px-3 py-2">
                @foreach(['daily', 'weekly', 'monthly', 'yearly'] as $freq)
                    <option value="{{ $freq }}" @selected(old('frequency', $rule->frequency ?? 'monthly') === $freq)>{{ ucfirst($freq) }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Next Run Date</label>
                <input type="date" name="next_run" value="{{ old('next_run', optional($rule->next_run)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="mt-1 w-full border rounded px-3 py-2" required>
                @error('next_run') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">End Date (Optional)</label>
                <input type="date" name="end_date" value="{{ old('end_date', optional($rule->end_date)->format('Y-m-d')) }}" class="mt-1 w-full border rounded px-3 py-2">
                @error('end_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Note (Optional)</label>
            <input type="text" name="note" value="{{ old('note', $rule->note) }}" class="mt-1 w-full border rounded px-3 py-2" placeholder="e.g., Hostel rent, monthly allowance">
        </div>

        <div class="flex items-center gap-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $rule->exists ? $rule->is_active : true))>
            <label for="is_active" class="text-sm text-gray-700">Active</label>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('recurring.index') }}" class="px-4 py-2 border rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Save Rule</button>
        </div>
    </form>
</div>
@endsection
