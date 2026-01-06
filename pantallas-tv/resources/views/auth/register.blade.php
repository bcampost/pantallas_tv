<x-guest-layout>
    <div class="space-y-5 text-center">
        <div>
            <div class="text-2xl font-semibold text-oxford-950 tracking-tight">Crear cuenta</div>
            <div class="mt-1 text-sm text-mist-600">
                Registro para acceso al panel.
            </div>
        </div>

        @if ($errors->any())
            <div style="max-width: 420px; margin: 0 auto;"
                 class="rounded-xl border border-red-200/70 bg-red-50 p-4 text-red-800 text-left">
                <div class="text-sm font-semibold">Revisa tus datos</div>
                <div class="mt-1 text-sm">Hay campos con error.</div>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- MISMO ANCHO que login -->
            <div style="max-width: 420px; margin: 0 auto;" class="space-y-4">
                <div>
                    <label class="ui-label text-center block" for="name">Nombre</label>
                    <input id="name"
                           class="ui-input w-full"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="Tu nombre">
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div>
                    <label class="ui-label text-center block" for="email">Correo</label>
                    <input id="email"
                           class="ui-input w-full"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="username"
                           placeholder="admin@correo.com">
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <div>
                    <label class="ui-label text-center block" for="password">Contraseña</label>
                    <input id="password"
                           class="ui-input w-full"
                           type="password"
                           name="password"
                           required
                           autocomplete="new-password"
                           placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div>
                    <label class="ui-label text-center block" for="password_confirmation">Confirmar contraseña</label>
                    <input id="password_confirmation"
                           class="ui-input w-full"
                           type="password"
                           name="password_confirmation"
                           required
                           autocomplete="new-password"
                           placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password_confirmation')" />
                </div>

                <button type="submit" class="ui-btn-primary" style="width:100%; padding-top:10px; padding-bottom:10px;">
                    Crear cuenta
                </button>

                <div class="pt-1 text-sm text-mist-600">
                    ¿Ya tienes cuenta?
                    <a class="ui-link font-semibold" href="{{ route('login') }}">Iniciar sesión</a>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>
