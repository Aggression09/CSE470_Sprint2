@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $budget->exists ? 'Edit Monthly Budget' : 'Set Monthly Budget' }}
    </h1>

    <form method="POST" action="{{ $budget->exists ? route('budgets.update', $budget) : route('budgets.store') }}" class="bg-white shadow rounded-lg p-6 space-y-4">
        @csrf
        @if($budget->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700">Month</label>
            <input type="month" name="month" value="{{ old('month', $budget->month) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            @error('month') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Expense Category</label>
            <select name="category_id" class="mt-1 w-full border rounded px-3 py-2" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $budget->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Monthly Limit (BDT)</label>
            <input type="number" step="0.01" name="limit_amount" value="{{ old('limit_amount', $budget->limit_amount) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            @error('limit_amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('budgets.index', ['month' => $budget->month]) }}" class="px-4 py-2 border rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Save Budget</button>
        </div>
    </form>
</div>
@endsection
