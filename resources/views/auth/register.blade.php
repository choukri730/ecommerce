@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="font-display text-3xl text-black">Créer un compte</h1>
        <p class="mt-1 text-sm text-neutral-500">Rejoignez ZC Beauty pour passer commande.</p>

        <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-5 border border-neutral-200 p-6">
            @csrf

            <div>
                <label for="name" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Nom complet</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Mot de passe</label>
                <input type="password" id="password" name="password" required autocomplete="new-password"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
                <p class="mt-1 text-xs text-neutral-500">8 caractères minimum.</p>
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="font-cond text-xs uppercase tracking-wide text-neutral-600">Confirmer le mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                       class="mt-1 block w-full border border-neutral-300 px-3 py-2 text-sm focus:border-black focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-neutral-900 px-6 py-3 font-cond text-sm uppercase tracking-wider text-white hover:bg-black">
                Créer mon compte
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-neutral-600">
            Vous avez déjà un compte ?
            <a href="{{ route('login') }}" class="font-medium text-black underline">Se connecter</a>
        </p>
    </div>
@endsection
