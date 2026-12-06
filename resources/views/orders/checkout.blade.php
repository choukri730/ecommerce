@extends('layouts.app')

@section('title', 'Valider la commande')

@section('content')
    <a href="{{ route('cart.index') }}" class="text-sm text-neutral-500 hover:text-black hover:underline">Retour au panier</a>

    <h1 class="mt-4 font-display text-3xl text-black">Valider la commande</h1>

    <div class="mt-8 grid gap-10 lg:grid-cols-5">

        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-5 lg:col-span-3">
            @csrf
            <h2 class="font-cond text-sm uppercase tracking-wide text-neutral-900">Informations de livraison</h2>

            <div>
                <label for="full_name" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Nom complet</label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" required autocomplete="name"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                @error('full_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="phone" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Téléphone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                           class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="city" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Ville</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" required autocomplete="address-level2"
                           class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                    @error('city') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="address" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Adresse de livraison</label>
                <textarea id="address" name="address" rows="3" required autocomplete="street-address"
                          class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">{{ old('address') }}</textarea>
                @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="border border-neutral-200 bg-neutral-50 px-4 py-3 text-sm text-neutral-600">
                Mode de paiement : <span class="font-medium text-neutral-900">paiement à la livraison</span>.
            </div>

            <button type="submit" class="w-full bg-neutral-900 px-6 py-3.5 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Confirmer la commande
            </button>
        </form>

        <aside class="h-fit border border-neutral-200 p-6 lg:col-span-2">
            <h2 class="font-cond text-sm uppercase tracking-wide text-neutral-900">Récapitulatif</h2>

            <ul class="mt-4 divide-y divide-neutral-100">
                @foreach ($items as $item)
                    <li class="flex items-start justify-between gap-4 py-3 text-sm">
                        <span class="text-neutral-800">{{ $item->product->name }} <span class="text-neutral-500">× {{ $item->quantity }}</span></span>
                        <span class="whitespace-nowrap font-medium text-neutral-900">{{ $item->getSubtotal() }} MAD</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-4 flex items-center justify-between border-t border-neutral-200 pt-4">
                <span class="font-cond uppercase tracking-wide text-neutral-600">Total</span>
                <span class="text-lg font-semibold text-black">{{ $total }} MAD</span>
            </div>
        </aside>
    </div>
@endsection
