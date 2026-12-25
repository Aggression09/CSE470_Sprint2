@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Recurring Transactions</h1>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('recurring.run') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800">
                    Run Due Now
                </button>
            </form>
            <a href="{{ route('recurring.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">
                + Add Rule
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Category / Note</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Account</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Type</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Amount (BDT)</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Frequency</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Next Run</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($rules as $rule)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $rule->category->name ?? '—' }}</div>
                            @if($rule->note)
                                <div class="text-xs text-gray-500">{{ $rule->note }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-700">{{ $rule->account->name ?? '—' }}</td>
                        <td class="px-4 py-3 capitalize">
                            <span class="px-2 py-0.5 rounded text-xs {{ $rule->type === 'income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $rule->type }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($rule->amount, 2) }}</td>
                        <td class="px-4 py-3 capitalize text-gray-700">{{ $rule->frequency }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $rule->next_run->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs {{ $rule->is_active ? 'bg-blue-100 text-blue-800' : 'bg-gray-200 text-gray-600' }}">
                                {{ $rule->is_active ? 'Active' : 'Paused' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('recurring.edit', $rule) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('recurring.destroy', $rule) }}" class="inline" onsubmit="return confirm('Delete this rule?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">No recurring rules set yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $rules->links() }}</div>
</div>
@endsection
