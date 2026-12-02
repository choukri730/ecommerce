@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <a href="{{ route('categories.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
        Retour aux catégories
    </a>

    <div class="mb-8 mt-4">
        <h1 class="text-2xl font-bold text-slate-900">{{ $category->name }}</h1>
        @if ($category->description)
            <p class="mt-1 max-w-prose text-sm text-slate-500">{{ $category->description }}</p>
        @endif
    </div>

    @if ($products->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium text-slate-900">Aucun produit dans cette catégorie</p>
            <p class="mt-1 text-sm text-slate-500">Ajoutez un produit et choisissez cette catégorie.</p>
            <a href="{{ route('products.create') }}"
               class="mt-6 inline-block rounded-md bg-indigo-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-800">
                Ajouter un produit
            </a>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($products as $product)
                <article class="flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white">
                    <a href="{{ route('products.show', $product->id) }}"
                       class="flex h-40 items-center justify-center bg-indigo-50 text-5xl font-bold text-indigo-300"
                       aria-label="Voir {{ $product->name }}">
                        {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
                    </a>

                    <div class="flex flex-1 flex-col p-4">
                        <h2 class="font-semibold text-slate-900">
                            <a href="{{ route('products.show', $product->id) }}" class="hover:text-indigo-700">{{ $product->name }}</a>
                        </h2>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $product->description }}</p>
                        <p class="mt-auto pt-3 text-lg font-bold text-slate-900">{{ $product->price }} MAD</p>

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
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection