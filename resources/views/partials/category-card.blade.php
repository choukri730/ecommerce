@php
    $slug = \Illuminate\Support\Str::slug($category->name);
    $hasImage = file_exists(public_path("images/categories/{$slug}.jpg"));
@endphp
<a href="{{ route('categories.products', $category->id) }}"
   class="group flex flex-col bg-[#f7dfe2] p-4 text-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black">
    <h3 class="font-display text-2xl text-black">{{ $category->name }}</h3>

    <div class="mt-4 aspect-[4/5] overflow-hidden bg-[#f1c9cf]">
        @if ($hasImage)
            <img src="{{ asset("images/categories/{$slug}.jpg") }}" alt="{{ $category->name }}" class="h-full w-full object-cover">
        @endif
    </div>

    <span class="mx-auto mt-4 border border-neutral-900 px-5 py-1.5 font-cond text-xs uppercase tracking-wider text-neutral-900 group-hover:bg-neutral-900 group-hover:text-white">
        Voir les produits
    </span>
</a>
