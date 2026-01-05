<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PantallasTV') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ui-shell">
    <div class="min-h-screen relative overflow-hidden">
        <!-- Fondo pro -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-b from-mist-50 to-white"></div>
            <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full bg-oxford-200/40 blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-oxford-300/30 blur-3xl"></div>
            <div class="absolute inset-0 bg-[radial-gradient(900px_circle_at_20%_-10%,rgba(20,30,51,0.10),transparent_55%),radial-gradient(700px_circle_at_90%_0%,rgba(20,30,51,0.08),transparent_50%)]"></div>
        </div>

        <div class="relative min-h-screen flex items-center justify-center px-4 py-8">
            <div class="w-full max-w-xs">
                <!-- Header centrado -->
                <div class="mb-5 text-center">
                    <div class="mx-auto mb-3 flex justify-center">
                        <img
                            src="{{ asset('images/logo.webp') }}"
                            alt="Logo"
                            class="h-14 w-auto"
                            onerror="this.style.display='none'; document.getElementById('fallbackLogo').style.display='grid';"
                        >
                        <div id="fallbackLogo" class="hidden h-14 w-14 rounded-2xl bg-oxford-950 text-white place-items-center shadow-soft">
                            <span class="text-sm font-bold">TV</span>
                        </div>
                    </div>

                    <div class="text-lg font-semibold text-oxford-950">{{ config('app.name', 'PantallasTV') }}</div>
                    <div class="text-sm text-mist-600">Acceso administrativo</div>
                </div>

                <!-- Card más compacto -->
                <div class="ui-card shadow-soft2">
                    <div class="p-6">
                        {{ $slot }}
                    </div>
                </div>

                <div class="mt-5 text-center text-xs text-mist-500">
                    © {{ date('Y') }} {{ config('app.name', 'PantallasTV') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
