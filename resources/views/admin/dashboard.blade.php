@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    @include('partials.section-title', ['title' => 'Tableau de bord'])

    {{-- Chiffres clés --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-[#f7dfe2] p-5">
            <p class="font-cond text-xs uppercase tracking-wide text-neutral-600">Chiffre d'affaires</p>
            <p class="mt-2 font-display text-3xl text-black">{{ number_format($stats['revenue'], 2, '.', ' ') }} <span class="text-lg">MAD</span></p>
        </div>
        <div class="border border-neutral-200 p-5">
            <p class="font-cond text-xs uppercase tracking-wide text-neutral-600">Commandes</p>
            <p class="mt-2 font-display text-3xl text-black">{{ $stats['orders'] }}</p>
            <p class="mt-1 text-xs text-neutral-500">{{ $stats['pending'] }} en attente</p>
        </div>
        <div class="border border-neutral-200 p-5">
            <p class="font-cond text-xs uppercase tracking-wide text-neutral-600">Clients</p>
            <p class="mt-2 font-display text-3xl text-black">{{ $stats['customers'] }}</p>
        </div>
        <div class="border border-neutral-200 p-5">
            <p class="font-cond text-xs uppercase tracking-wide text-neutral-600">Catalogue</p>
            <p class="mt-2 font-display text-3xl text-black">{{ $stats['products'] }} <span class="text-lg text-neutral-500">produits</span></p>
            <p class="mt-1 text-xs text-neutral-500">{{ $stats['categories'] }} catégories</p>
        </div>
    </div>

    {{-- Actions rapides --}}
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('admin.orders.index') }}" class="bg-neutral-900 px-5 py-2.5 font-cond text-xs uppercase tracking-wider text-white hover:bg-black">Gérer les commandes</a>
        <a href="{{ route('products.create') }}" class="border border-neutral-900 px-5 py-2.5 font-cond text-xs uppercase tracking-wider text-neutral-900 hover:bg-neutral-100">Ajouter un produit</a>
        <a href="{{ route('categories.create') }}" class="border border-neutral-900 px-5 py-2.5 font-cond text-xs uppercase tracking-wider text-neutral-900 hover:bg-neutral-100">Ajouter une catégorie</a>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-2">

        {{-- Commandes par statut --}}
        <section class="border border-neutral-200 p-6">
            <h2 class="font-cond text-sm uppercase tracking-wide text-neutral-900">Commandes par statut</h2>
            @php $max = max($byStatus->max() ?? 0, 1); @endphp
            <ul class="mt-5 space-y-4">
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    @php $count = $byStatus[$key] ?? 0; @endphp
                    <li>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-neutral-700">{{ $label }}</span>
                            <span class="font-medium text-neutral-900">{{ $count }}</span>
                        </div>
                        <div class="mt-1 h-2 bg-neutral-100">
                            <div class="h-2 bg-neutral-900" style="width: {{ round($count / $max * 100) }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Produits les plus vendus --}}
        <section class="border border-neutral-200 p-6">
            <h2 class="font-cond text-sm uppercase tracking-wide text-neutral-900">Produits les plus vendus</h2>
            @if ($topProducts->isEmpty())
                <p class="mt-5 text-sm text-neutral-500">Aucune vente pour le moment.</p>
            @else
                <ol class="mt-5 divide-y divide-neutral-100">
                    @foreach ($topProducts as $row)
                        <li class="flex items-center justify-between gap-4 py-3 text-sm">
                            <span class="text-neutral-800">
                                <span class="mr-2 text-neutral-400">{{ $loop->iteration }}.</span>{{ $row->product->name ?? 'Produit supprimé' }}
                            </span>
                            <span class="whitespace-nowrap font-medium text-neutral-900">{{ $row->sold }} vendu(s)</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>

    {{-- Dernières commandes --}}
    <section class="mt-8 border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4">
            <h2 class="font-cond text-sm uppercase tracking-wide text-neutral-900">Dernières commandes</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-neutral-600 hover:text-black hover:underline">Tout voir</a>
        </div>
        @if ($latestOrders->isEmpty())
            <p class="border-t border-neutral-100 px-6 py-8 text-sm text-neutral-500">Aucune commande pour le moment.</p>
        @else
            <div class="overflow-x-auto border-t border-neutral-100">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($latestOrders as $order)
                            <tr>
                                <td class="px-6 py-3 font-medium text-neutral-900">N° {{ $order->id }}</td>
                                <td class="px-6 py-3 text-neutral-700">{{ $order->full_name ?? $order->user->name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-6 py-3 text-neutral-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="whitespace-nowrap px-6 py-3 font-medium">{{ $order->total_price }} MAD</td>
                                <td class="px-6 py-3">@include('partials.order-status', ['order' => $order])</td>
                                <td class="px-6 py-3 text-right"><a href="{{ route('orders.show', $order) }}" class="font-medium text-black underline">Gérer</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
