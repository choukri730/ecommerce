<article class="flex flex-col">
    <a href="{{ route('products.show', $product->id) }}" class="block aspect-square overflow-hidden bg-[#f7dfe2]"
       aria-label="Voir {{ $product->name }}">
        @if (!empty($product->image))
            <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
        @else
            <span class="flex h-full w-full items-center justify-center font-display text-6xl text-[#e3aab3]">
                {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col items-center px-2 pt-4 text-center">
        @if ($product->category)
            <p class="font-cond text-xs tracking-wide text-neutral-500">{{ $product->category->name }}</p>
        @endif
        <h3 class="mt-1 font-cond text-sm font-medium uppercase tracking-wide text-neutral-900">
            <a href="{{ route('products.show', $product->id) }}" class="hover:underline">{{ $product->name }}</a>
        </h3>
        <p class="mt-1 text-neutral-800">{{ $product->price }} MAD</p>

        <form action="{{ route('cart.add') }}" method="POST" class="mt-auto w-full pt-4">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit"
                    class="w-full bg-neutral-900 px-3 py-2.5 font-cond text-xs uppercase tracking-wider text-white hover:bg-black focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black">
                Ajouter au panier
            </button>
        </form>

        @if (($admin ?? false) && auth()->user()?->is_admin)
            <div class="mt-3 flex w-full items-center justify-center gap-4 text-xs text-neutral-500">
                <a href="{{ route('products.edit', $product->id) }}" class="hover:text-black hover:underline">Modifier</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="hover:text-red-600 hover:underline">Supprimer</button>
                </form>
            </div>
        @endif
    </div>
</article>
