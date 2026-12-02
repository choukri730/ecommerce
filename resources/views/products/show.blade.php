@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
        Retour aux produits
    </a>

    <article class="mt-4 grid gap-8 rounded-lg border border-slate-200 bg-white p-6 md:grid-cols-2">

        {{-- Zone image (remplacée par la vraie photo plus tard) --}}
        <div class="flex h-72 items-center justify-center rounded-lg bg-indigo-50 text-8xl font-bold text-indigo-300 md:h-full md:min-h-80">
            {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
        </div>

        <div class="flex flex-col">
            @if ($product->category)
                <a href="{{ route('categories.products', $product->category->id) }}"
                   class="mb-3 w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600 hover:bg-slate-200">
                    {{ $product->category->name }}
                </a>
            @endif

            <h1 class="text-3xl font-bold text-slate-900">{{ $product->name }}</h1>

            <p class="mt-4 text-3xl font-bold text-indigo-700">{{ $product->price }} MAD</p>

            <p class="mt-6 max-w-prose leading-relaxed text-slate-600">{{ $product->description }}</p>

            {{-- Ajouter au panier --}}
            <form action="{{ route('cart.add') }}" method="POST" class="mt-8 flex gap-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" value="1" min="1" aria-label="Quantité"
                       class="w-20 rounded-md border border-slate-300 px-3 py-2.5 focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                <button type="submit"
                        class="flex-1 rounded-md bg-indigo-700 px-6 py-2.5 font-medium text-white hover:bg-indigo-800 sm:flex-none">
                    Ajouter au panier
                </button>
            </form>

            {{-- Gestion --}}
            <div class="mt-auto flex items-center gap-4 border-t border-slate-100 pt-6 text-sm">
                <a href="{{ route('products.edit', $product->id) }}" class="font-medium text-slate-600 hover:underline">Modifier</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-medium text-red-600 hover:underline">Supprimer</button>
                </form>
            </div>
        </div>
    </article>
@endsection