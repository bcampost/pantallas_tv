<x-guest-layout>
    <div class="space-y-5 text-center">
        <div>
            <div class="text-2xl font-semibold text-oxford-950 tracking-tight">Recuperar contraseña</div>
            <div class="mt-1 text-sm text-mist-600">
                Te enviaremos un enlace para restablecer tu contraseña.
            </div>
        </div>

        <x-auth-session-status :status="session('status')" />

        @if ($errors->any())
            <div style="max-width: 420px; margin: 0 auto;"
                 class="rounded-xl border border-red-200/70 bg-red-50 p-4 text-red-800 text-left">
                <div class="text-sm font-semibold">Revisa tus datos</div>
                <div class="mt-1 text-sm">Hay campos con error.</div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div style="max-width: 420px; margin: 0 auto;" class="space-y-4">
                <div>
                    <label class="ui-label text-center block" for="email">Correo</label>
                    <input id="email"
                           class="ui-input w-full"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="admin@correo.com">
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <button type="submit" class="ui-btn-primary" style="width:100%; padding-top:10px; padding-bottom:10px;">
                    Enviar enlace
                </button>

                <div class="pt-1 text-sm text-mist-600">
                    ¿Ya la recordaste?
                    <a class="ui-link font-semibold" href="{{ route('login') }}">Iniciar sesión</a>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>
