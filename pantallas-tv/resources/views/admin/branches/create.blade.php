<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="ui-card">
            <div class="p-6 space-y-5">

                <x-page-header title="Nueva sucursal" subtitle="Crea una sucursal y genera su player público por código.">
                    <x-button-link :href="route('admin.branches.index')" variant="secondary">
                        Volver
                    </x-button-link>
                </x-page-header>

                @if ($errors->any())
                    <div class="rounded-xl border border-red-200/70 bg-red-50 p-4 text-red-800">
                        <div class="font-semibold">Revisa los campos</div>
                        <ul class="mt-2 list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.branches.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="ui-label">Código</label>
                            <input name="code" value="{{ old('code') }}"
                                   class="ui-input"
                                   placeholder="Ej: SUC001"
                                   required>
                            <div class="ui-help">Sin espacios. Puedes usar letras, números, guión y guión bajo.</div>
                        </div>

                        <div>
                            <label class="ui-label">Nombre</label>
                            <input name="name" value="{{ old('name') }}"
                                   class="ui-input"
                                   placeholder="Ej: Sucursal Centro"
                                   required>
                            <div class="ui-help">Nombre visible en el panel.</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               class="rounded border-mist-200 text-oxford-950 focus:ring-oxford-300"
                               {{ old('is_active', 1) ? 'checked' : '' }}>
                        <label for="is_active" class="text-sm font-semibold text-oxford-950">
                            Sucursal activa
                        </label>
                        <span class="text-xs text-mist-500">Si está inactiva, el player no carga.</span>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <x-button-link :href="route('admin.branches.index')" variant="ghost">
                            Cancelar
                        </x-button-link>

                        <x-button type="submit" variant="primary">
                            Guardar sucursal
                        </x-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
