@extends('layouts.app')

@section('title', 'Produits')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Nos produits</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $products->count() }} produit(s) disponible(s)</p>
        </div>
        <a href="{{ route('products.create') }}"
           class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Ajouter un produit
        </a>
    </div>

    @if ($products->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium text-slate-900">Aucun produit pour le moment</p>
            <p class="mt-1 text-sm text-slate-500">Ajoutez votre premier produit pour remplir la boutique.</p>
            <a href="{{ route('products.create') }}"
               class="mt-6 inline-block rounded-md bg-indigo-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-800">
                Ajouter un produit
            </a>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($products as $product)
                <article class="flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white">

                    {{-- Zone image (remplacée par la vraie photo plus tard) --}}
                    <a href="{{ route('products.show', $product->id) }}"
                       class="flex h-40 items-center justify-center bg-indigo-50 text-5xl font-bold text-indigo-300"
                       aria-label="Voir {{ $product->name }}">
                        {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
                    </a>

                    <div class="flex flex-1 flex-col p-4">
                        @if ($product->category)
                            <a href="{{ route('categories.products', $product->category->id) }}"
                               class="mb-2 w-fit rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 hover:bg-slate-200">
                                {{ $product->category->name }}
                            </a>
                        @endif

                        <h2 class="font-semibold text-slate-900">
                            <a href="{{ route('products.show', $product->id) }}" class="hover:text-indigo-700">
                                {{ $product->name }}
                            </a>
                        </h2>

                        <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $product->description }}</p>

                        <p class="mt-auto pt-3 text-lg font-bold text-slate-900">{{ $product->price }} MAD</p>

                        {{-- Ajouter au panier --}}
                        <form action="{{ route('cart.add') }}" method="POST" class="mt-4 flex gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="number" name="quantity" value="1" min="1" aria-label="Quantité"
                                   class="w-16 rounded-md border border-slate-300 px-2 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                            <button type="submit"
                                    class="flex-1 rounded-md bg-indigo-700 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-800">
                                Ajouter au panier
                            </button>
                        </form>

                        {{-- Gestion --}}
                        <div class="mt-4 flex items-center gap-4 border-t border-slate-100 pt-3 text-sm">
                            <a href="{{ route('products.show', $product->id) }}" class="font-medium text-indigo-700 hover:underline">Voir</a>
                            <a href="{{ route('products.edit', $product->id) }}" class="font-medium text-slate-600 hover:underline">Modifier</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="ml-auto"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection