<x-guest-layout>
    
    @if(!session('emailSent'))
        <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Mot de passe oublié ? Aucun problème. Indiquez simplement votre adresse e-mail et nous vous enverrons un lien de réinitialisation de mot de passe qui vous permettra d\'en choisir un nouveau.') }}
        </div>
    @endif
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if(session('emailSent'))
    <div class="alert alert-success">
        Lien de réinitialisation envoyé à {{ session('email') }} ! Veuillez vérifier votre boîte de réception.
    </div>
    @endif

    @if(!session('emailSent'))
    <form id="reset-password-form" method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div id="emailInput">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button type="submit">
                {{ __('Envoyer le lien de reinitialisation') }}
            </x-primary-button>
        </div>
    </form>
    @endif

    

    <script>
        document.getElementById('reset-password-form').addEventListener('submit', function(event) {
            // Masquer le formulaire
            this.style.display = 'none';
        });
    </script>

</x-guest-layout>