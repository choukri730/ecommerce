@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

    {{-- Bannière --}}
    <section class="rounded-xl bg-indigo-700 px-6 py-14 text-white sm:px-12 sm:py-20">
        <h1 class="max-w-2xl text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
            Votre beauté, à portée de main.
        </h1>
        <p class="mt-4 max-w-xl text-lg text-indigo-100">
            Fonds de teint, rouges à lèvres, palettes et soins : trouvez votre routine maquillage en dirhams et commandez en un clic.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('products.index') }}"
               class="rounded-md bg-white px-6 py-3 font-medium text-indigo-700 hover:bg-indigo-50">
                Découvrir le maquillage
            </a>
            <a href="{{ route('categories.index') }}"
               class="rounded-md border border-indigo-300 px-6 py-3 font-medium text-white hover:bg-indigo-600">
                Choisir par catégorie
            </a>
        </div>
    </section>

    {{-- Catégories --}}
    @if ($categories->isNotEmpty())
        <section class="mt-14">
            <div class="mb-6 flex items-end justify-between">
                <h2 class="text-xl font-bold text-slate-900">Catégories</h2>
                <a href="{{ route('categories.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">Tout voir</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.products', $category->id) }}"
                       class="rounded-lg border border-slate-200 bg-white px-5 py-4 font-medium text-slate-900 hover:border-indigo-300 hover:text-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Nouveautés --}}
    <section class="mt-14">
        <div class="mb-6 flex items-end justify-between">
            <h2 class="text-xl font-bold text-slate-900">Nouveautés</h2>
            <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">Tout voir</a>
        </div>

        @if ($latestProducts->isEmpty())
            <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <p class="font-medium text-slate-900">Aucun produit pour le moment</p>
                <a href="{{ route('products.create') }}" class="mt-3 inline-block text-sm font-medium text-indigo-700 hover:underline">
                    Ajouter un produit
                </a>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($latestProducts as $product)
                    <article class="flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <a href="{{ route('products.show', $product->id) }}"
                           class="flex h-36 items-center justify-center bg-indigo-50 text-5xl font-bold text-indigo-300"
                           aria-label="Voir {{ $product->name }}">
                            {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
                        </a>
                        <div class="flex flex-1 flex-col p-4">
                            @if ($product->category)
                                <span class="mb-2 w-fit rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            <h3 class="font-semibold text-slate-900">
                                <a href="{{ route('products.show', $product->id) }}" class="hover:text-indigo-700">{{ $product->name }}</a>
                            </h3>
                            <p class="mt-auto pt-3 text-lg font-bold text-slate-900">{{ $product->price }} MAD</p>
                            <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit"
                                        class="w-full rounded-md bg-indigo-700 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-800">
                                    Ajouter au panier
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

@endsection