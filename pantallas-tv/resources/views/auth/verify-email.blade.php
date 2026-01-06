<x-guest-layout>
    <div class="space-y-5 text-center">
        <div>
            <div class="text-2xl font-semibold text-oxford-950 tracking-tight">Verifica tu correo</div>
            <div class="mt-1 text-sm text-mist-600">
                Te enviamos un enlace de verificación. Si no lo ves, puedes reenviarlo.
            </div>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div style="max-width: 420px; margin: 0 auto;"
                 class="rounded-xl border border-emerald-200/70 bg-emerald-50 p-4 text-emerald-900 text-left">
                <div class="text-sm font-semibold">Listo</div>
                <div class="mt-1 text-sm">Se envió un nuevo enlace a tu correo.</div>
            </div>
        @endif

        <div style="max-width: 420px; margin: 0 auto;" class="space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="ui-btn-primary" style="width:100%; padding-top:10px; padding-bottom:10px;">
                    Reenviar enlace
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ui-btn-secondary" style="width:100%; padding-top:10px; padding-bottom:10px;">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
