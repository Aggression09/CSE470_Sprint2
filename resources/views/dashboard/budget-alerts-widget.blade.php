@if(isset($alerts) && $alerts->isNotEmpty())
    <div class="mb-6 space-y-2">
        @foreach($alerts as $alert)
            @if($alert['status'] === 'exceeded')
                <div class="p-3 rounded border border-red-300 bg-red-50 text-red-800 text-sm">
                    <strong>Budget Exceeded:</strong> {{ $alert['category_name'] }} is at {{ $alert['percent'] }}%
                    (BDT {{ number_format($alert['spent'], 2) }} / {{ number_format($alert['limit'], 2) }}).
                </div>
            @else
                <div class="p-3 rounded border border-amber-300 bg-amber-50 text-amber-900 text-sm">
                    <strong>Approaching Limit:</strong> {{ $alert['category_name'] }} has reached {{ $alert['percent'] }}%
                    (BDT {{ number_format($alert['spent'], 2) }} / {{ number_format($alert['limit'], 2) }}).
                </div>
            @endif
        @endforeach
    </div>
@endif
