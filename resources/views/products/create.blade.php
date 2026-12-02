@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')
    <div class="mx-auto max-w-xl">
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-indigo-700 hover:underline">
            Retour aux produits
        </a>

        <h1 class="mt-4 text-2xl font-bold text-slate-900">Ajouter un produit</h1>

        <form action="{{ route('products.store') }}" method="POST"
              class="mt-6 space-y-5 rounded-lg border border-slate-200 bg-white p-6">
            @csrf

            <div>
                <label for="name" class="text-sm font-medium text-slate-700">Nom du produit</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="price" class="text-sm font-medium text-slate-700">Prix (MAD)</label>
                    <input type="number" id="price" name="price" step="0.01" value="{{ old('price') }}"
                           class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="text-sm font-medium text-slate-700">Catégorie</label>
                    <select id="category_id" name="category_id"
                            class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-600">
                        <option value="">Choisir une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-md bg-indigo-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-800">
                    Ajouter le produit
                </button>
                <a href="{{ route('products.index') }}" class="text-sm font-medium text-slate-600 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection