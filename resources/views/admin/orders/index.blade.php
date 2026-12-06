@extends('layouts.app')

@section('title', 'Commandes clients')

@section('content')
    @include('partials.section-title', ['title' => 'Commandes clients'])

    @if ($orders->isEmpty())
        <div class="mt-10 border border-dashed border-neutral-300 px-6 py-16 text-center">
            <p class="font-display text-xl text-black">Aucune commande pour le moment</p>
        </div>
    @else
        <div class="mt-8 overflow-x-auto border border-neutral-200">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-neutral-200 bg-neutral-50 font-cond text-xs uppercase tracking-wide text-neutral-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Commande</th>
                        <th class="px-4 py-3 font-medium">Client</th>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Articles</th>
                        <th class="px-4 py-3 font-medium">Total</th>
                        <th class="px-4 py-3 font-medium">Statut</th>
                        <th class="px-4 py-3"><span class="sr-only">Détail</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach ($orders as $order)
                        <tr>
                            <td class="px-4 py-4 font-medium text-neutral-900">N° {{ $order->id }}</td>
                            <td class="px-4 py-4">
                                <p class="text-neutral-900">{{ $order->full_name ?? $order->user->name ?? '—' }}</p>
                                <p class="text-xs text-neutral-500">{{ $order->user->email ?? '' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-neutral-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-4">{{ $order->items_count }}</td>
                            <td class="whitespace-nowrap px-4 py-4 font-medium">{{ $order->total_price }} MAD</td>
                            <td class="px-4 py-4">@include('partials.order-status', ['order' => $order])</td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('orders.show', $order) }}" class="font-medium text-black underline">Gérer</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
