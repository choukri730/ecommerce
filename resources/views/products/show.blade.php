@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <nav class="text-sm text-neutral-500" aria-label="Fil d'Ariane">
        <a href="{{ route('home') }}" class="hover:text-black hover:underline">Accueil</a>
        <span class="mx-1">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-black hover:underline">Produits</a>
        @if ($product->category)
            <span class="mx-1">/</span>
            <a href="{{ route('categories.products', $product->category->id) }}" class="hover:text-black hover:underline">{{ $product->category->name }}</a>
        @endif
    </nav>

    <div class="mx-auto mt-8 max-w-xl text-center">
        <h1 class="font-display text-3xl uppercase tracking-wide text-black">{{ $product->name }}</h1>
        <p class="mt-3 text-2xl text-neutral-900">{{ $product->price }} MAD</p>

        <form action="{{ route('cart.add') }}" method="POST" class="mt-6 flex justify-center gap-2">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="number" name="quantity" value="1" min="1" aria-label="Quantité"
                   class="w-20 border border-neutral-300 px-3 py-3 text-center focus:border-black focus:outline-none">
            <button type="submit"
                    class="flex-1 bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Ajouter au panier
            </button>
        </form>
    </div>

    <div class="mx-auto mt-10 aspect-[4/3] max-w-3xl overflow-hidden bg-[#f7dfe2]">
        @if (!empty($product->image))
            <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
        @else
            <span class="flex h-full w-full items-center justify-center font-display text-9xl text-[#e3aab3]">
                {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
            </span>
        @endif
    </div>

    <div class="mx-auto mt-8 max-w-xl text-center">
        <p class="leading-relaxed text-neutral-600">{{ $product->description }}</p>
        @if (auth()->user()?->is_admin)
        <div class="mt-8 flex items-center justify-center gap-6 text-sm text-neutral-500">
            <a href="{{ route('products.edit', $product->id) }}" class="hover:text-black hover:underline">Modifier</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="hover:text-red-600 hover:underline">Supprimer</button>
            </form>
        </div>
        @endif
    </div>
@endsection
