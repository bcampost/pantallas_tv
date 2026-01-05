<x-guest-layout>
    <div class="space-y-5">
        <div class="ui-section">
            <div class="ui-title">Verifica tu correo</div>
            <div class="ui-subtitle">
                Te enviamos un enlace de verificación. Si no llegó, puedes reenviarlo.
            </div>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="rounded-xl border border-green-200/70 bg-green-50 p-4 text-green-800">
                Enlace de verificación enviado.
            </div>
        @endif

        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route('verification.send') }}" class="flex-1">
                @csrf
                <x-primary-button>Reenviar correo</x-primary-button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-secondary-button type="submit">Salir</x-secondary-button>
            </form>
        </div>
    </div>
</x-guest-layout>
