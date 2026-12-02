@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
    @include('partials.section-title', ['title' => 'Catégories'])

    <div class="mt-4 text-right text-sm">
        <a href="{{ route('categories.create') }}" class="text-neutral-500 hover:text-black hover:underline">Ajouter une catégorie</a>
    </div>

    @if ($categories->isEmpty())
        <div class="mt-10 border border-dashed border-neutral-300 px-6 py-16 text-center">
            <p class="font-display text-xl text-black">Aucune catégorie pour le moment</p>
            <a href="{{ route('categories.create') }}"
               class="mt-6 inline-block bg-rose-700 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-rose-800">
                Ajouter une catégorie
            </a>
        </div>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('categories.products', $category->id) }}"
                   class="flex min-h-48 flex-col items-center justify-center bg-[#f7dfe2] px-4 text-center hover:bg-[#f1c9cf] focus-visible:outline focus-visible:outline-2 focus-visible:outline-black">
                    <span class="font-display text-2xl text-black">{{ $category->name }}</span>
                    @if ($category->description)
                        <span class="mt-2 line-clamp-2 text-sm text-neutral-600">{{ $category->description }}</span>
                    @endif
                    <span class="mt-4 border border-rose-600 px-4 py-1 font-cond text-xs uppercase tracking-wider text-rose-700">Voir les produits</span>
                </a>
            @endforeach
        </div>
    @endif
@endsection