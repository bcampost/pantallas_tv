<x-guest-layout>
    <div class="space-y-5 text-center">
        <div>
            <div class="text-2xl font-semibold text-oxford-950 tracking-tight">Confirmar contraseña</div>
            <div class="mt-1 text-sm text-mist-600">
                Por seguridad, confirma tu contraseña para continuar.
            </div>
        </div>

        @if ($errors->any())
            <div style="max-width: 420px; margin: 0 auto;"
                 class="rounded-xl border border-red-200/70 bg-red-50 p-4 text-red-800 text-left">
                <div class="text-sm font-semibold">Revisa tus datos</div>
                <div class="mt-1 text-sm">Hay campos con error.</div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <div style="max-width: 420px; margin: 0 auto;" class="space-y-4">
                <div>
                    <label class="ui-label text-center block" for="password">Contraseña</label>
                    <input id="password"
                           class="ui-input w-full"
                           type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div class="flex items-center justify-center gap-6 text-sm">
                    @if (Route::has('password.request'))
                        <a class="ui-link whitespace-nowrap" href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>

                <button type="submit" class="ui-btn-primary" style="width:100%; padding-top:10px; padding-bottom:10px;">
                    Confirmar
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
