<x-guest-layout>
    {{-- On ne met le logo qu'une seule fois, au-dessus du formulaire --}}
    <div>
        <a href="/">
            <h1 class="text-white text-4xl font-bold text-center mb-4">
                Immat<span class="text-cyan-400">Moto</span>
            </h1>
        </a>
    </div>

    {{-- La nouvelle carte du formulaire --}}
    <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-gray-800/80 backdrop-blur-md border border-gray-700 shadow-2xl overflow-hidden sm:rounded-2xl">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Nom complet')" class="!text-gray-400" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Adresse e-mail')" class="!text-gray-400" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Mot de passe')" class="!text-gray-400" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" class="!text-gray-400" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-6">
                <a class="underline text-sm text-gray-400 hover:text-cyan-400 rounded-md" href="{{ route('login') }}">
                    {{ __('Déjà un compte ?') }}
                </a>

                {{-- Bouton principal avec la nouvelle couleur d'accentuation --}}
                <button type="submit" class="ms-4 inline-flex items-center px-4 py-2 bg-cyan-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-cyan-500 active:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('S\'inscrire') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>