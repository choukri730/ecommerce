@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <a href="{{ route('categories.index') }}" class="text-sm text-neutral-500 hover:text-black hover:underline">Catégories</a>

    <div class="mt-4">
        @include('partials.section-title', ['title' => $category->name])
        @if ($category->description)
            <p class="mx-auto mt-3 max-w-xl text-center text-sm text-neutral-500">{{ $category->description }}</p>
        @endif
    </div>

    @if ($products->isEmpty())
        <div class="mt-10 border border-dashed border-neutral-300 px-6 py-16 text-center">
            <p class="font-display text-xl text-black">Aucun produit dans cette catégorie</p>
            @if (auth()->user()?->is_admin)
            <a href="{{ route('products.create') }}"
               class="mt-6 inline-block bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Ajouter un produit
            </a>
            @endif
        </div>
    @else
        <div class="mt-8 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @endif
@endsection
