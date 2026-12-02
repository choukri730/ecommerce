@php $brand = 'ZC Beauty'; @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Boutique') | {{ $brand }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Roboto+Condensed:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
        .font-cond { font-family: 'Roboto Condensed', 'Arial Narrow', sans-serif; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-neutral-800 antialiased">

    {{-- Bandeau --}}
    <div class="bg-[#f7dfe2] py-1.5 text-center font-cond text-xs tracking-wide text-neutral-600">
        Maquillage et soins
    </div>

    {{-- En-tête --}}
    <header class="border-b border-neutral-200">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-5">
            <a href="{{ route('home') }}" class="w-24 font-cond text-xs uppercase tracking-wide text-neutral-600 hover:text-black">Accueil</a>
            <a href="{{ route('home') }}" class="font-display text-3xl uppercase tracking-[0.2em] text-black sm:text-4xl">{{ $brand }}</a>
            <a href="{{ route('cart.index') }}" class="w-24 text-right font-cond text-xs uppercase tracking-wide text-rose-700 hover:underline">Panier</a>
        </div>
        <nav class="border-t border-[#ddd8b0]">
            <ul class="mx-auto flex max-w-6xl items-center justify-center gap-8 px-4 py-3 font-cond text-sm uppercase tracking-wide">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-black underline underline-offset-8' : 'text-neutral-600 hover:text-black' }}">Accueil</a></li>
                <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'text-black underline underline-offset-8' : 'text-neutral-600 hover:text-black' }}">Produits</a></li>
                <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'text-black underline underline-offset-8' : 'text-neutral-600 hover:text-black' }}">Catégories</a></li>
            </ul>
        </nav>
    </header>

    {{-- Messages --}}
    <div class="mx-auto w-full max-w-6xl px-4 pt-6 empty:hidden">
        @if (session('success'))
            <div class="border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        @yield('content')
    </main>

    {{-- Pied de page --}}
    <footer class="bg-black text-neutral-300">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:grid-cols-3">
            <div>
                <p class="font-display text-2xl uppercase tracking-[0.2em] text-white">{{ $brand }}</p>
                <p class="mt-3 max-w-xs text-sm text-neutral-400">Maquillage et soins pour révéler votre éclat au quotidien.</p>
            </div>
            <div>
                <p class="font-cond text-sm uppercase tracking-wide text-white">Boutique</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white">Tous les produits</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-white">Catégories</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white">Mon panier</a></li>
                </ul>
            </div>
            <div>
                <p class="font-cond text-sm uppercase tracking-wide text-white">Gestion</p>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('products.create') }}" class="hover:text-white">Ajouter un produit</a></li>
                    <li><a href="{{ route('categories.create') }}" class="hover:text-white">Ajouter une catégorie</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-neutral-800 py-4 text-center text-xs text-neutral-500">
            &copy; {{ date('Y') }} {{ $brand }}. Tous droits réservés.
        </div>
    </footer>
</body>
</html>