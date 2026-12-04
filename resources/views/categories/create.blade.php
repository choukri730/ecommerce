@extends('layouts.app')

@section('title', 'Ajouter une catégorie')

@section('content')
    <div class="mx-auto max-w-xl">
        <a href="{{ route('categories.index') }}" class="text-sm text-neutral-500 hover:text-black hover:underline">Retour aux catégories</a>

        <h1 class="mt-4 font-display text-3xl text-black">Ajouter une catégorie</h1>

        <form action="{{ route('categories.store') }}" method="POST" class="mt-6 space-y-5 border border-neutral-200 p-6">
            @csrf

            <div>
                <label for="name" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Nom de la catégorie</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                    Ajouter la catégorie
                </button>
                <a href="{{ route('categories.index') }}" class="text-sm text-neutral-600 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection
