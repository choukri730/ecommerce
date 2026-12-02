@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

    {{-- Bannière : déposez une photo dans public/images/hero.jpg pour l'afficher --}}
    @php $hasHero = file_exists(public_path('images/hero.jpg')); @endphp
    <section class="grid overflow-hidden bg-[#f7dfe2] md:grid-cols-2">
        <div class="flex flex-col justify-center px-8 py-14 sm:px-14 sm:py-20">
            <h1 class="font-display text-4xl leading-tight text-black sm:text-5xl">
                ZC Beauty : révélez votre beauté éclatante
            </h1>
            <p class="mt-4 max-w-md text-neutral-700">
                Fonds de teint, rouges à lèvres, palettes et soins, en dirhams et à portée de clic.
            </p>
            <div class="mt-8">
                <a href="{{ route('products.index') }}"
                   class="inline-block bg-neutral-900 px-7 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                    Découvrez nos nouveautés
                </a>
            </div>
        </div>
        <div class="min-h-64 bg-[#f1c9cf] md:min-h-full"
             @if ($hasHero) style="background-image:url('{{ asset('images/hero.jpg') }}');background-size:cover;background-position:center" @endif
             role="img" aria-label="Maquillage"></div>
    </section>

    {{-- Catégories --}}
    @if ($categories->isNotEmpty())
        <section class="mt-16">
            @include('partials.section-title', ['title' => 'Nos catégories'])
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($categories as $category)
                    @include('partials.category-card', ['category' => $category])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Nouveautés --}}
    <section class="mt-16">
        @include('partials.section-title', ['title' => 'Nouveautés'])
        @if ($latestProducts->isEmpty())
            <p class="mt-8 text-center text-neutral-500">Aucun produit pour le moment.</p>
        @else
            <div class="mt-8 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($latestProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>

@endsection
