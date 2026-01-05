<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Perfil</div>
    </x-slot>

    <div class="py-8 space-y-6">
        <div class="ui-card">
            <div class="p-6 space-y-4">
                <x-page-header title="Información de perfil" subtitle="Actualiza tu nombre y correo." />
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="ui-card">
            <div class="p-6 space-y-4">
                <x-page-header title="Seguridad" subtitle="Cambia tu contraseña." />
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="ui-card">
            <div class="p-6 space-y-4">
                <x-page-header title="Zona de riesgo" subtitle="Elimina tu cuenta (irreversible)." />
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
