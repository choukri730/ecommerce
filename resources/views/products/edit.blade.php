@extends('layouts.app')

@section('title', 'Modifier ' . $product->name)

@section('content')
@php
    // Liste des catégories pour le menu déroulant (utilise celle du contrôleur si elle existe)
    $categories = $categories ?? \App\Models\Category::orderBy('name')->get();
@endphp

    <div class="mx-auto max-w-xl">
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            Retour aux produits
        </a>

        <h1 class="mt-4 text-2xl font-bold text-slate-900">Modifier le produit</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $product->name }}</p>

        <form action="{{ route('products.update', $product->id) }}" method="POST"
              class="mt-6 space-y-5 rounded-lg border border-slate-200 bg-white p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="text-sm font-medium text-slate-700">Nom</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
            </div>

            <div>
                <label for="description" class="text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="price" class="text-sm font-medium text-slate-700">Prix (MAD)</label>
                    <input type="number" id="price" name="price" step="0.01" value="{{ old('price', $product->price) }}" required
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                </div>

                <div>
                    <label for="category_id" class="text-sm font-medium text-slate-700">Catégorie</label>
                    <select id="category_id" name="category_id" required
                            class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-md bg-indigo-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-800">
                    Enregistrer les modifications
                </button>
                <a href="{{ route('products.index') }}" class="text-sm font-medium text-slate-600 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection