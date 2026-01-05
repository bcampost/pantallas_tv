<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="ui-card">
            <div class="p-6 space-y-5">

                <x-page-header :title="'Editar sucursal — '.$branch->name" subtitle="Actualiza el código, nombre y estado.">
                    <x-button-link :href="route('admin.branches.index')" variant="secondary">
                        Volver
                    </x-button-link>

                    <x-button-link :href="url('/s/'.$branch->code)" target="_blank" variant="primary">
                        Abrir player
                    </x-button-link>

                    <x-button-link :href="route('admin.branches.playlist.edit', $branch)" variant="secondary">
                        Playlist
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

                <form method="POST" action="{{ route('admin.branches.update', $branch) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="ui-label">Código</label>
                            <input name="code" value="{{ old('code', $branch->code) }}"
                                   class="ui-input"
                                   required>
                            <div class="ui-help">Este código se usa en la URL: <span class="font-semibold">{{ url('/s/'.$branch->code) }}</span></div>
                        </div>

                        <div>
                            <label class="ui-label">Nombre</label>
                            <input name="name" value="{{ old('name', $branch->name) }}"
                                   class="ui-input"
                                   required>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               class="rounded border-mist-200 text-oxford-950 focus:ring-oxford-300"
                               {{ old('is_active', $branch->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="text-sm font-semibold text-oxford-950">
                            Sucursal activa
                        </label>
                    </div>

                    <div class="rounded-xl border border-mist-200/70 bg-mist-50 p-4">
                        <div class="text-sm font-semibold text-oxford-950">Información de player</div>
                        <div class="mt-2 text-sm text-mist-700">
                            <div><span class="text-mist-500">URL pública:</span> <a class="ui-link" href="{{ url('/s/'.$branch->code) }}" target="_blank">{{ url('/s/'.$branch->code) }}</a></div>
                            <div class="mt-1"><span class="text-mist-500">Última señal:</span> {{ $branch->last_seen_at ? $branch->last_seen_at->format('Y-m-d H:i:s') : 'Nunca' }}</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <x-button-link :href="route('admin.branches.index')" variant="ghost">
                            Cancelar
                        </x-button-link>

                        <x-button type="submit" variant="primary">
                            Guardar cambios
                        </x-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
