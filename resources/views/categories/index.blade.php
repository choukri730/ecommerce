@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Catégories</h1>
            <p class="mt-1 text-sm text-slate-500">Parcourez la boutique par rayon.</p>
        </div>
        <a href="{{ route('categories.create') }}"
           class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Ajouter une catégorie
        </a>
    </div>

    @if ($categories->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-medium text-slate-900">Aucune catégorie pour le moment</p>
            <p class="mt-1 text-sm text-slate-500">Créez une catégorie pour organiser vos produits.</p>
            <a href="{{ route('categories.create') }}"
               class="mt-6 inline-block rounded-md bg-indigo-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-800">
                Ajouter une catégorie
            </a>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                <a href="{{ route('categories.products', $category->id) }}"
                   class="group flex flex-col rounded-lg border border-slate-200 bg-white p-6 hover:border-indigo-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                    <h2 class="text-lg font-semibold text-slate-900 group-hover:text-indigo-700">{{ $category->name }}</h2>
                    <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-500">{{ $category->description }}</p>
                    <span class="mt-4 text-sm font-medium text-indigo-700">Voir les produits</span>
                </a>
            @endforeach
        </div>
    @endif
@endsection