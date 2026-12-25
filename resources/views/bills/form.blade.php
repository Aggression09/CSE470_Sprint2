@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $bill->exists ? 'Edit Bill' : 'Add New Bill' }}
    </h1>

    <form method="POST" action="{{ $bill->exists ? route('bills.update', $bill) : route('bills.store') }}" class="bg-white shadow rounded-lg p-6 space-y-4">
        @csrf
        @if($bill->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700">Bill Title</label>
            <input type="text" name="title" value="{{ old('title', $bill->title) }}" class="mt-1 w-full border rounded px-3 py-2" placeholder="e.g., Internet Bill, Hostel Fee" required>
            @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Category</label>
            <select name="category_id" class="mt-1 w-full border rounded px-3 py-2">
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $bill->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Amount (BDT)</label>
            <input type="number" step="0.01" name="amount" value="{{ old('amount', $bill->amount) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            @error('amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Due Date</label>
                <input type="date" name="due_date" value="{{ old('due_date', optional($bill->due_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Repeat</label>
                <select name="repeat" class="mt-1 w-full border rounded px-3 py-2">
                    @foreach(['none', 'weekly', 'monthly', 'yearly'] as $rep)
                        <option value="{{ $rep }}" @selected(old('repeat', $bill->repeat ?? 'none') === $rep)>{{ ucfirst($rep) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Remind Me (Days Before Due Date)</label>
            <input type="number" min="0" max="30" name="reminder_days_before" value="{{ old('reminder_days_before', $bill->reminder_days_before ?? 3) }}" class="mt-1 w-full border rounded px-3 py-2">
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('bills.index') }}" class="px-4 py-2 border rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Save Bill</button>
        </div>
    </form>
</div>
@endsection
