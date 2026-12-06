@php
    $badge = match ($order->status) {
        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
        'processing' => 'bg-sky-50 text-sky-800 border-sky-200',
        'shipped' => 'bg-violet-50 text-violet-800 border-violet-200',
        'delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'cancelled' => 'bg-red-50 text-red-800 border-red-200',
        default => 'bg-neutral-50 text-neutral-700 border-neutral-200',
    };
@endphp
<span class="inline-block border px-2.5 py-0.5 font-cond text-xs uppercase tracking-wide {{ $badge }}">{{ $order->status_label }}</span>
