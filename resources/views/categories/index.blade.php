@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
    @include('partials.section-title', ['title' => 'Catégories'])

    <div class="mt-4 text-right text-sm">
        @if (auth()->user()?->is_admin)
            <a href="{{ route('categories.create') }}" class="text-neutral-500 hover:text-black hover:underline">Ajouter une catégorie</a>
        @endif
    </div>

    @if ($categories->isEmpty())
        <div class="mt-10 border border-dashed border-neutral-300 px-6 py-16 text-center">
            <p class="font-display text-xl text-black">Aucune catégorie pour le moment</p>
            @if (auth()->user()?->is_admin)
            <a href="{{ route('categories.create') }}"
               class="mt-6 inline-block bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Ajouter une catégorie
            </a>
            @endif
        </div>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                @include('partials.category-card', ['category' => $category])
            @endforeach
        </div>
    @endif
@endsection
