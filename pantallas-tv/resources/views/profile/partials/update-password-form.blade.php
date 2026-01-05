<section class="space-y-4">
    <header class="ui-subtitle">
        Usa una contraseña segura. Recomendado: 12+ caracteres.
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="ui-label" for="current_password">Actual</label>
                <input id="current_password" name="current_password" type="password" class="ui-input" autocomplete="current-password">
                <x-input-error :messages="$errors->updatePassword->get('current_password')" />
            </div>

            <div>
                <label class="ui-label" for="password">Nueva</label>
                <input id="password" name="password" type="password" class="ui-input" autocomplete="new-password">
                <x-input-error :messages="$errors->updatePassword->get('password')" />
            </div>

            <div>
                <label class="ui-label" for="password_confirmation">Confirmar</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="ui-input" autocomplete="new-password">
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
            </div>
        </div>

        <div class="flex items-center justify-end gap-2">
            <button type="submit" class="ui-btn-primary">Actualizar contraseña</button>
        </div>
    </form>
</section>
