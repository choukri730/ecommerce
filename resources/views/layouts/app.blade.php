<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Boutique') | ZC Beauty</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">

    {{-- Barre de navigation --}}
    <header class="bg-white border-b border-slate-200">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-indigo-700">
                Shopping
            </a>

            <ul class="flex items-center gap-1 text-sm font-medium sm:gap-3">
                <li>
                    <a href="{{ route('products.index') }}"
                       class="rounded-md px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('products.*') ? 'text-indigo-700' : 'text-slate-600' }}">
                        Produits
                    </a>
                </li>
                <li>
                    <a href="{{ route('categories.index') }}"
                       class="rounded-md px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('categories.*') ? 'text-indigo-700' : 'text-slate-600' }}">
                        Catégories
                    </a>
                </li>
                <li>
                    <a href="{{ route('cart.index') }}"
                       class="rounded-md bg-indigo-700 px-4 py-2 text-white hover:bg-indigo-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700">
                        Mon panier
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    {{-- Messages --}}
    <div class="mx-auto w-full max-w-6xl px-4 pt-6 empty:hidden">
        @if (session('success'))
            <div class="rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Contenu de chaque page --}}
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        @yield('content')
    </main>

    {{-- Pied de page --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-slate-500">
            &copy; {{ date('Y') }} Shopping. Tous droits réservés.
        </div>
    </footer>

</body>
</html>