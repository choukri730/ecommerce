@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
    <div class="mb-6 flex items-end justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Mon panier</h1>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            Continuer mes achats
        </a>
    </div>

    @if ($items->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium text-slate-900">Votre panier est vide</p>
            <p class="mt-1 text-sm text-slate-500">Ajoutez des produits pour commencer votre commande.</p>
            <a href="{{ route('products.index') }}"
               class="mt-6 inline-block rounded-md bg-indigo-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-800">
                Voir les produits
            </a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Liste des articles --}}
            <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white lg:col-span-2">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">Produit</th>
                            <th class="px-4 py-3 font-medium">Prix</th>
                            <th class="px-4 py-3 font-medium">Quantité</th>
                            <th class="px-4 py-3 font-medium">Sous-total</th>
                            <th class="px-4 py-3"><span class="sr-only">Action</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($items as $item)
                            <tr>
                                <td class="px-4 py-4 font-medium text-slate-900">{{ $item->product->name }}</td>
                                <td class="px-4 py-4 whitespace-nowrap">{{ $item->product->price }} MAD</td>
                                <td class="px-4 py-4">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                               aria-label="Quantité"
                                               class="w-16 rounded-md border border-slate-300 px-2 py-1.5 focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                                        <button type="submit" class="text-sm font-medium text-indigo-700 hover:underline">
                                            Mettre à jour
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap font-medium">{{ $item->getSubtotal() }} MAD</td>
                                <td class="px-4 py-4 text-right">
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-600 hover:underline">
                                            Retirer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Récapitulatif --}}
            <aside class="h-fit rounded-lg border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold text-slate-900">Récapitulatif</h2>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4">
                    <span class="text-slate-600">Total</span>
                    <span class="text-xl font-bold text-slate-900">{{ $total }} MAD</span>
                </div>

                <form action="{{ route('cart.clear') }}" method="POST" class="mt-6">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-md border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Vider le panier
                    </button>
                </form>
            </aside>

        </div>
    @endif
@endsection