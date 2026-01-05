<x-guest-layout>
    <div class="space-y-5">
        <div class="ui-section">
            <div class="ui-title">Recuperar contraseña</div>
            <div class="ui-subtitle">Te enviaremos un link al correo para restablecer tu acceso.</div>
        </div>

        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label class="ui-label" for="email">Correo</label>
                <input id="email" class="ui-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <x-primary-button>
                Enviar link
            </x-primary-button>

            <div class="pt-2 text-sm text-mist-600">
                <a class="ui-link font-semibold" href="{{ route('login') }}">Volver a login</a>
            </div>
        </form>
    </div>
</x-guest-layout>
