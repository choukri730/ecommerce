@extends('layouts.app')

@section('title', 'Commande N° ' . $order->id)

@section('content')
    @if (auth()->user()->is_admin)
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-neutral-500 hover:text-black hover:underline">Toutes les commandes</a>
    @else
        <a href="{{ route('orders.index') }}" class="text-sm text-neutral-500 hover:text-black hover:underline">Mes commandes</a>
    @endif

    <div class="mt-4 flex flex-wrap items-center gap-4">
        <h1 class="font-display text-3xl text-black">Commande N° {{ $order->id }}</h1>
        @include('partials.order-status', ['order' => $order])
    </div>
    <p class="mt-1 text-sm text-neutral-500">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>

    <div class="mt-8 grid gap-10 lg:grid-cols-3">

        <div class="lg:col-span-2">
            <ul class="divide-y divide-neutral-200 border-y border-neutral-200">
                @foreach ($order->items as $item)
                    <li class="flex gap-4 py-4">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center bg-[#f7dfe2] font-display text-2xl text-[#e3aab3]">
                            @if ($item->product && !empty($item->product->image))
                                <img src="{{ asset('images/products/' . $item->product->image) }}" alt="" class="h-full w-full object-cover">
                            @else
                                {{ mb_strtoupper(mb_substr($item->product->name ?? '?', 0, 1)) }}
                            @endif
                        </div>
                        <div class="flex flex-1 items-start justify-between gap-4 text-sm">
                            <div>
                                <p class="font-cond font-medium uppercase tracking-wide text-neutral-900">{{ $item->product->name ?? 'Produit supprimé' }}</p>
                                <p class="mt-1 text-neutral-500">{{ $item->unit_price }} MAD × {{ $item->quantity }}</p>
                            </div>
                            <p class="whitespace-nowrap font-medium text-neutral-900">{{ $item->unit_price * $item->quantity }} MAD</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 flex items-center justify-between text-lg">
                <span class="font-cond uppercase tracking-wide text-neutral-600">Total</span>
                <span class="font-semibold text-black">{{ $order->total_price }} MAD</span>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="border border-neutral-200 p-6 text-sm">
                <h2 class="font-cond text-sm uppercase tracking-wide text-neutral-900">Livraison</h2>
                <p class="mt-3 font-medium text-neutral-900">{{ $order->full_name }}</p>
                <p class="text-neutral-600">{{ $order->address }}</p>
                <p class="text-neutral-600">{{ $order->city }}</p>
                <p class="mt-2 text-neutral-600">Tél. {{ $order->phone }}</p>
                <p class="mt-4 text-neutral-500">Paiement à la livraison</p>
            </div>

            @if (auth()->user()->is_admin)
                <div class="border border-neutral-200 p-6 text-sm">
                    <h2 class="font-cond text-sm uppercase tracking-wide text-neutral-900">Client</h2>
                    <p class="mt-3 text-neutral-900">{{ $order->user->name ?? '—' }}</p>
                    <p class="text-neutral-500">{{ $order->user->email ?? '' }}</p>

                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-5 space-y-3">
                        @csrf
                        @method('PUT')
                        <label for="status" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Changer le statut</label>
                        <select id="status" name="status" class="block w-full border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-black focus:outline-none">
                            @foreach (\App\Models\Order::STATUSES as $value => $label)
                                <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-neutral-900 px-4 py-2.5 font-cond text-xs uppercase tracking-wider text-white hover:bg-black">
                            Mettre à jour
                        </button>
                    </form>
                </div>
            @endif
        </aside>
    </div>
@endsection
