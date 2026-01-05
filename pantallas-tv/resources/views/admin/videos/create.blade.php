<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="ui-card">
            <div class="p-6 space-y-5">

                <x-page-header title="Nuevo video" subtitle="Sube un MP4 y úsalo en playlists.">
                    <x-button-link :href="route('admin.videos.index')" variant="secondary">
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

                <form method="POST" action="{{ route('admin.videos.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="ui-label">Código</label>
                            <input name="code" value="{{ old('code') }}"
                                   class="ui-input"
                                   placeholder="Ej: VID001"
                                   required>
                            <div class="ui-help">Único, sin espacios.</div>
                        </div>

                        <div>
                            <label class="ui-label">Nombre</label>
                            <input name="name" value="{{ old('name') }}"
                                   class="ui-input"
                                   placeholder="Ej: Promoción Enero"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label class="ui-label">Archivo MP4</label>
                        <input type="file" name="file" accept="video/mp4"
                               class="ui-input"
                               required>
                        <div class="ui-help">Solo MP4. Recomiendo H.264 + AAC para máxima compatibilidad.</div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               class="rounded border-mist-200 text-oxford-950 focus:ring-oxford-300"
                               {{ old('is_active', 1) ? 'checked' : '' }}>
                        <label for="is_active" class="text-sm font-semibold text-oxford-950">
                            Video activo
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <x-button-link :href="route('admin.videos.index')" variant="ghost">
                            Cancelar
                        </x-button-link>

                        <x-button type="submit" variant="primary">
                            Guardar video
                        </x-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
