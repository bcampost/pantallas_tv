<x-guest-layout>
    <div class="space-y-5">
        <div class="ui-section">
            <div class="ui-title">Confirmar contraseña</div>
            <div class="ui-subtitle">Por seguridad, confirma tu contraseña para continuar.</div>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <div>
                <label class="ui-label" for="password">Contraseña</label>
                <input id="password" class="ui-input" type="password" name="password" required autocomplete="current-password">
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <x-primary-button>
                Confirmar
            </x-primary-button>
        </form>
    </div>
</x-guest-layout>
