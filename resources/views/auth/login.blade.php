@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="font-display text-3xl text-black">Connexion</h1>
        <p class="mt-1 text-sm text-neutral-500">Accédez à votre compte ZC Beauty.</p>

        <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-5 border border-neutral-200 p-6">
            @csrf

            <div>
                <label for="email" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Mot de passe</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-neutral-600">
                <input type="checkbox" name="remember" class="h-4 w-4 border-neutral-300 accent-black">
                Rester connecté
            </label>

            <button type="submit" class="w-full bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Se connecter
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-neutral-600">
            Pas encore de compte ?
            <a href="{{ route('register') }}" class="font-medium text-black underline">Créer un compte</a>
        </p>
    </div>
@endsection
