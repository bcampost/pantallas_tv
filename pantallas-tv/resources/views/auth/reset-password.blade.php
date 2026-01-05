<x-guest-layout>
    <div class="space-y-5">
        <div class="ui-section">
            <div class="ui-title">Restablecer contraseña</div>
            <div class="ui-subtitle">Define una nueva contraseña segura.</div>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label class="ui-label" for="email">Correo</label>
                <input id="email" class="ui-input" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div>
                <label class="ui-label" for="password">Nueva contraseña</label>
                <input id="password" class="ui-input" type="password" name="password" required autocomplete="new-password">
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div>
                <label class="ui-label" for="password_confirmation">Confirmar contraseña</label>
                <input id="password_confirmation" class="ui-input" type="password" name="password_confirmation" required autocomplete="new-password">
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>

            <x-primary-button>
                Guardar contraseña
            </x-primary-button>
        </form>
    </div>
</x-guest-layout>
