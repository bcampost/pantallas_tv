<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'PantallasTV') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ui-shell">
<div class="min-h-screen">
    @include('layouts.navigation')

    @isset($header)
        <header class="py-6">
            <div class="ui-container">
                <div class="ui-card">
                    <div class="ui-card-header">
                        <div class="ui-section">
                            <div class="ui-title">{{ $header }}</div>
                            <div class="ui-subtitle">Panel de administración</div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    @endisset

    <main class="pb-10">
        <div class="ui-container">
            {{ $slot }}
        </div>
    </main>
</div>
</body>
</html>
