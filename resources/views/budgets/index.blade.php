@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Monthly Budgets ({{ $month }})</h1>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('budgets.index') }}" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $month }}" class="border rounded px-2 py-1.5 text-sm" onchange="this.form.submit()">
            </form>
            <form method="POST" action="{{ route('budgets.copy') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <button type="submit" class="px-3 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800">
                    Copy Last Month
                </button>
            </form>
            <a href="{{ route('budgets.status', ['month' => $month]) }}" class="px-3 py-2 bg-amber-600 text-white text-sm rounded hover:bg-amber-700">
                Warnings ({{ $alerts->count() }})
            </a>
            <a href="{{ route('budgets.create', ['month' => $month]) }}" class="px-3 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                + Set Budget
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">{{ session('error') }}</div>
    @endif

    @include('dashboard.budget-alerts-widget', ['alerts' => $alerts])

    <div class="space-y-4">
        @forelse($items as $item)
            @php
                $barColor = match($item['status']) {
                    'exceeded' => 'bg-red-600',
                    'warning' => 'bg-amber-500',
                    default => 'bg-emerald-500',
                };
            @endphp
            <div class="bg-white shadow rounded-lg p-5">
                <div class="flex justify-between items-center mb-2">
                    <div>
                        <span class="font-semibold text-gray-900">{{ $item['category_name'] }}</span>
                        @if($item['status'] === 'exceeded')
                            <span class="ml-2 px-2 py-0.5 text-xs rounded bg-red-100 text-red-700 font-medium">Exceeded (100%+)</span>
                        @elseif($item['status'] === 'warning')
                            <span class="ml-2 px-2 py-0.5 text-xs rounded bg-amber-100 text-amber-800 font-medium">Near Limit (80%+)</span>
                        @endif
                    </div>
                    <div class="text-sm space-x-3">
                        <a href="{{ route('budgets.edit', $item['budget']) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('budgets.destroy', $item['budget']) }}" class="inline" onsubmit="return confirm('Delete this budget?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                    <div class="{{ $barColor }} h-3 rounded-full" style="width: {{ $item['bar_width'] }}%"></div>
                </div>

                <div class="flex justify-between text-xs text-gray-600 mt-2">
                    <span>Spent: <strong>BDT {{ number_format($item['spent'], 2) }}</strong> / BDT {{ number_format($item['limit'], 2) }}</span>
                    <span>{{ $item['percent'] }}% used</span>
                </div>
            </div>
        @empty
            <div class="bg-white shadow rounded-lg p-8 text-center text-gray-500">
                No budgets set for {{ $month }}. Set one or copy from last month.
            </div>
        @endforelse
    </div>
</div>
@endsection
