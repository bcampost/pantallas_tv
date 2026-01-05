<x-guest-layout>
    <div class="space-y-5 text-center">
        <div>
            <div class="text-2xl font-semibold text-oxford-950 tracking-tight">Iniciar sesión</div>
            <div class="mt-1 text-sm text-mist-600">
                Accede al panel para gestionar sucursales, videos y playlists.
            </div>
        </div>

        <x-auth-session-status :status="session('status')" />

        @if ($errors->any())
            <div style="max-width: 320px; margin: 0 auto;"
                 class="rounded-xl border border-red-200/70 bg-red-50 p-4 text-red-800 text-left">
                <div class="text-sm font-semibold">Revisa tus datos</div>
                <div class="mt-1 text-sm">Hay campos con error.</div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- SOLO CAMBIO: 420px -> 320px -->
            <div style="max-width: 320px; margin: 0 auto;" class="space-y-4">
                <div>
                    <label class="ui-label text-center block" for="email">Correo</label>
                    <input id="email"
                           class="ui-input"
                           style="width:100%;"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="admin@correo.com">
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <div>
                    <label class="ui-label text-center block" for="password">Contraseña</label>
                    <input id="password"
                           class="ui-input"
                           style="width:100%;"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div class="flex items-center justify-center gap-6 text-sm">
                    <label class="inline-flex items-center gap-2 text-mist-700 whitespace-nowrap">
                        <input class="rounded border-mist-200 text-oxford-950 focus:ring-oxford-300"
                               type="checkbox"
                               name="remember">
                        Recordarme
                    </label>

                    @if (Route::has('password.request'))
                        <a class="ui-link whitespace-nowrap" href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>

                <button type="submit" class="ui-btn-primary" style="width:100%; padding-top: 10px; padding-bottom: 10px;">
                    Entrar
                </button>
            </div>

            @if (Route::has('register'))
                <div class="pt-1 text-sm text-mist-600">
                    ¿No tienes cuenta?
                    <a class="ui-link font-semibold" href="{{ route('register') }}">Crear cuenta</a>
                </div>
            @endif
        </form>
    </div>
</x-guest-layout>
