@extends('layouts.app')

@section('title', 'Produits')

@section('content')
    @include('partials.section-title', ['title' => 'Nos produits'])

    <div class="mt-4 flex items-center justify-between text-sm text-neutral-500">
        <span>{{ $products->count() }} produit(s)</span>
        @if (auth()->user()?->is_admin)
            <a href="{{ route('products.create') }}" class="hover:text-black hover:underline">Ajouter un produit</a>
        @endif
    </div>

    @if ($products->isEmpty())
        <div class="mt-10 border border-dashed border-neutral-300 px-6 py-16 text-center">
            <p class="font-display text-xl text-black">Aucun produit pour le moment</p>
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
                @include('partials.product-card', ['product' => $product, 'admin' => true])
            @endforeach
        </div>
    @endif
@endsection
