@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto py-8 px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        {{ $goal->exists ? 'Edit Savings Goal' : 'Create Savings Goal' }}
    </h1>

    <form method="POST" action="{{ $goal->exists ? route('goals.update', $goal) : route('goals.store') }}" class="bg-white shadow rounded-lg p-6 space-y-4">
        @csrf
        @if($goal->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700">Goal Title</label>
            <input type="text" name="title" value="{{ old('title', $goal->title) }}" class="mt-1 w-full border rounded px-3 py-2" placeholder="e.g., New Laptop, Emergency Fund" required>
            @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Target Amount (BDT)</label>
            <input type="number" step="0.01" name="target_amount" value="{{ old('target_amount', $goal->target_amount) }}" class="mt-1 w-full border rounded px-3 py-2" required>
            @error('target_amount') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Target Date (Optional)</label>
            <input type="date" name="target_date" value="{{ old('target_date', optional($goal->target_date)->format('Y-m-d')) }}" class="mt-1 w-full border rounded px-3 py-2">
            @error('target_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('goals.index') }}" class="px-4 py-2 border rounded text-sm">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Save Goal</button>
        </div>
    </form>
</div>
@endsection
