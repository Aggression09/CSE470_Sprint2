@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Budget Limit Warnings ({{ $month }})</h1>
        <a href="{{ route('budgets.index', ['month' => $month]) }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Budgets</a>
    </div>

    @include('dashboard.budget-alerts-widget', ['alerts' => $alerts])

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Category</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Spent</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Limit</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Usage</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($items as $item)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $item['category_name'] }}</td>
                        <td class="px-4 py-3 text-right">BDT {{ number_format($item['spent'], 2) }}</td>
                        <td class="px-4 py-3 text-right">BDT {{ number_format($item['limit'], 2) }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ $item['percent'] }}%</td>
                        <td class="px-4 py-3">
                            @if($item['status'] === 'exceeded')
                                <span class="px-2 py-0.5 text-xs rounded bg-red-100 text-red-700 font-medium">Over Limit by BDT {{ number_format($item['overspent'], 2) }}</span>
                            @elseif($item['status'] === 'warning')
                                <span class="px-2 py-0.5 text-xs rounded bg-amber-100 text-amber-800 font-medium">Warning (&ge;80%)</span>
                            @else
                                <span class="px-2 py-0.5 text-xs rounded bg-emerald-100 text-emerald-700">On Track</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No budgets configured for {{ $month }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
