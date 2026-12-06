@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="font-display text-3xl text-black">
            Votre panier
            @unless ($items->isEmpty())
                <span class="text-lg text-neutral-500">({{ $items->sum('quantity') }} article(s))</span>
            @endunless
        </h1>

        @if ($items->isEmpty())
            <div class="mt-8 border border-dashed border-neutral-300 px-6 py-16 text-center">
                <p class="font-display text-xl text-black">Votre panier est vide</p>
                <p class="mt-1 text-sm text-neutral-500">Ajoutez des produits pour commencer votre commande.</p>
                <a href="{{ route('products.index') }}"
                   class="mt-6 inline-block bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                    Voir les produits
                </a>
            </div>
        @else
            <ul class="mt-6 divide-y divide-neutral-200 border-y border-neutral-200">
                @foreach ($items as $item)
                    <li class="flex gap-4 py-5">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center bg-[#f7dfe2] font-display text-3xl text-[#e3aab3]">
                            @if (!empty($item->product->image))
                                <img src="{{ asset('images/products/' . $item->product->image) }}" alt="" class="h-full w-full object-cover">
                            @else
                                {{ mb_strtoupper(mb_substr($item->product->name, 0, 1)) }}
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col justify-between sm:flex-row">
                            <div>
                                <p class="font-cond text-sm font-medium uppercase tracking-wide text-neutral-900">{{ $item->product->name }}</p>
                                <p class="mt-1 text-sm text-neutral-500">{{ $item->product->price }} MAD l'unité</p>

                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="mt-3 flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" aria-label="Quantité"
                                           class="w-16 border border-neutral-300 px-2 py-1.5 text-center text-sm focus:border-black focus:outline-none">
                                    <button type="submit" class="text-sm text-neutral-600 hover:text-black hover:underline">Mettre à jour</button>
                                </form>
                            </div>

                            <div class="mt-3 flex items-end justify-between gap-6 sm:mt-0 sm:flex-col">
                                <p class="font-medium text-neutral-900">{{ $item->getSubtotal() }} MAD</p>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-neutral-500 hover:text-red-600 hover:underline">Retirer</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6 flex items-center justify-between text-lg">
                <span class="font-cond uppercase tracking-wide text-neutral-600">Total</span>
                <span class="font-semibold text-black">{{ $total }} MAD</span>
            </div>

            <a href="{{ route('checkout') }}"
               class="mt-8 block bg-neutral-900 px-6 py-3.5 text-center font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Valider la commande
            </a>

            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <a href="{{ route('products.index') }}"
                   class="border border-neutral-900 px-6 py-3 text-center font-cond text-sm uppercase tracking-wider text-neutral-900 hover:bg-neutral-100">
                    Continuer mes achats
                </a>
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full border border-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-neutral-900 hover:bg-neutral-100">
                        Vider le panier
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
