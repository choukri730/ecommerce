@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')
    <div class="mx-auto max-w-xl">
        <a href="{{ route('products.index') }}" class="text-sm text-neutral-500 hover:text-black hover:underline">Retour aux produits</a>

        <h1 class="mt-4 font-display text-3xl text-black">Ajouter un produit</h1>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
              class="mt-6 space-y-5 border border-neutral-200 p-6">
            @csrf

            <div>
                <label for="name" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Nom du produit</label>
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

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="price" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Prix (MAD)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price') }}"
                           class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                    @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Catégorie</label>
                    <select id="category_id" name="category_id"
                            class="mt-1 block w-full border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-black focus:outline-none">
                        <option value="">Choisir une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="image" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Photo du produit</label>
                <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
                       onchange="const f = this.files[0]; const p = document.getElementById('preview'); if (f) { p.src = URL.createObjectURL(f); p.classList.remove('hidden'); }"
                       class="mt-1 block w-full text-sm text-neutral-600 file:mr-4 file:border-0 file:bg-neutral-900 file:px-4 file:py-2 file:text-xs file:uppercase file:tracking-wider file:text-white hover:file:bg-black">
                <p class="mt-1 text-xs text-neutral-500">JPG, PNG ou WebP, 2 Mo maximum.</p>
                <img id="preview" alt="Aperçu de la photo" class="mt-3 hidden h-32 w-32 object-cover">
                @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                    Ajouter le produit
                </button>
                <a href="{{ route('products.index') }}" class="text-sm text-neutral-600 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
@endsection
