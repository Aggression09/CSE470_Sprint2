@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Savings Goals</h1>
        <a href="{{ route('goals.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">+ New Goal</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    <div class="grid md:grid-cols-2 gap-5">
        @forelse($goals as $goal)
            @php
                $saved = $goal->savedAmount();
                $pct = $goal->progress();
            @endphp
            <div class="bg-white shadow rounded-lg p-5 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start">
                        <a href="{{ route('goals.show', $goal) }}" class="text-lg font-semibold text-indigo-700 hover:underline">
                            {{ $goal->title }}
                        </a>
                        @if($goal->target_date)
                            <span class="text-xs text-gray-500">Target: {{ $goal->target_date->format('d M Y') }}</span>
                        @endif
                    </div>

                    <div class="w-full bg-gray-200 rounded-full h-3 mt-3 overflow-hidden">
                        <div class="bg-emerald-500 h-3 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>

                    <div class="flex justify-between text-xs text-gray-600 mt-2">
                        <span>Saved: <strong>BDT {{ number_format($saved, 2) }}</strong></span>
                        <span>Target: BDT {{ number_format($goal->target_amount, 2) }} ({{ $pct }}%)</span>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-4 text-sm">
                    <a href="{{ route('goals.show', $goal) }}" class="text-emerald-700 font-medium hover:underline">Contribute / View</a>
                    <a href="{{ route('goals.edit', $goal) }}" class="text-indigo-600 hover:underline">Edit</a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white shadow rounded-lg p-8 text-center text-gray-500">
                No savings goals yet. Create one to start tracking progress.
            </div>
        @endforelse
    </div>
</div>
@endsection
