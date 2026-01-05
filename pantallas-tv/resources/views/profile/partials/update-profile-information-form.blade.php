<section class="space-y-4">
    <header class="ui-subtitle">
        Cambia tu nombre o correo. Si cambias el correo, podrías requerir verificación.
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="ui-label" for="name">Nombre</label>
                <input id="name" name="name" class="ui-input" value="{{ old('name', $user->name) }}" required autocomplete="name">
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <label class="ui-label" for="email">Correo</label>
                <input id="email" name="email" class="ui-input" value="{{ old('email', $user->email) }}" required autocomplete="username">
                <x-input-error :messages="$errors->get('email')" />
            </div>
        </div>

        <div class="flex items-center justify-end gap-2">
            <span class="text-xs text-mist-500" x-data="{ show: false }" x-show="show"></span>
            <x-secondary-button type="reset">Reset</x-secondary-button>
            <button type="submit" class="ui-btn-primary">Guardar</button>
        </div>
    </form>
</section>
