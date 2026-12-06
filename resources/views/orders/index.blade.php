@extends('layouts.app')

@section('title', 'Mes commandes')

@section('content')
    @include('partials.section-title', ['title' => 'Mes commandes'])

    @if ($orders->isEmpty())
        <div class="mt-10 border border-dashed border-neutral-300 px-6 py-16 text-center">
            <p class="font-display text-xl text-black">Vous n'avez pas encore de commande</p>
            <a href="{{ route('products.index') }}"
               class="mt-6 inline-block bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Découvrir les produits
            </a>
        </div>
    @else
        <div class="mt-8 overflow-x-auto border border-neutral-200">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-neutral-200 bg-neutral-50 font-cond text-xs uppercase tracking-wide text-neutral-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">Commande</th>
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
                            <td class="whitespace-nowrap px-4 py-4 text-neutral-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-4">{{ $order->items_count }}</td>
                            <td class="whitespace-nowrap px-4 py-4 font-medium">{{ $order->total_price }} MAD</td>
                            <td class="px-4 py-4">@include('partials.order-status', ['order' => $order])</td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('orders.show', $order) }}" class="font-medium text-black underline">Voir</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
