@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Bills & Reminders</h1>
        <a href="{{ route('bills.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700">+ Add Bill</a>
    </div>

    @if(session('success'))
        <div class="p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
    @endif

    @if($unreadReminders->isNotEmpty())
        <div class="space-y-2">
            @foreach($unreadReminders as $notification)
                <div class="flex items-center justify-between p-3 rounded border border-amber-300 bg-amber-50 text-amber-900 text-sm">
                    <span><strong>Reminder:</strong> {{ $notification->data['message'] ?? 'Upcoming bill due.' }}</span>
                    <form method="POST" action="{{ route('bills.reminders.dismiss', $notification->id) }}">
                        @csrf
                        <button type="submit" class="text-xs underline ml-4">Dismiss</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <div class="px-4 py-3 border-b font-semibold text-gray-700">Upcoming & Overdue Bills</div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Title</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Category</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Amount (BDT)</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Due Date</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Repeat</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-600">Mark Paid / Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($upcomingBills as $bill)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $bill->title }}
                            @if($bill->isOverdue())
                                <span class="ml-1 px-2 py-0.5 text-xs rounded bg-red-100 text-red-700">Overdue</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-700">{{ $bill->category->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($bill->amount, 2) }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $bill->due_date->format('d M Y') }}</td>
                        <td class="px-4 py-3 capitalize text-gray-700">{{ $bill->repeat }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('bills.pay', $bill) }}" class="inline-flex items-center gap-1">
                                @csrf
                                <select name="account_id" class="border rounded px-2 py-1 text-xs">
                                    <option value="">No transaction</option>
                                    @foreach($accounts as $account)
                                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white text-xs rounded hover:bg-emerald-700">Mark Paid</button>
                            </form>
                            <a href="{{ route('bills.edit', $bill) }}" class="ml-2 text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('bills.destroy', $bill) }}" class="inline ml-2" onsubmit="return confirm('Delete this bill?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No upcoming bills.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <div class="px-4 py-3 border-b font-semibold text-gray-700">Recently Paid Bills</div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <tbody class="divide-y divide-gray-100">
                @forelse($paidBills as $bill)
                    <tr class="text-gray-500">
                        <td class="px-4 py-2">{{ $bill->title }}</td>
                        <td class="px-4 py-2">BDT {{ number_format($bill->amount, 2) }}</td>
                        <td class="px-4 py-2">Due {{ $bill->due_date->format('d M Y') }}</td>
                        <td class="px-4 py-2 text-right">Paid {{ optional($bill->paid_at)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-400">No paid bills yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
