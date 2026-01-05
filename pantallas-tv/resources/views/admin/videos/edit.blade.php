<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="ui-card">
            <div class="p-6 space-y-5">

                <x-page-header :title="'Editar video — '.$video->name" subtitle="Actualiza datos y reemplaza el archivo si es necesario.">
                    <x-button-link :href="route('admin.videos.index')" variant="secondary">
                        Volver
                    </x-button-link>

                    @if(!empty($video->public_url))
                        <x-button-link :href="$video->public_url" target="_blank" variant="secondary">
                            Ver MP4
                        </x-button-link>
                    @endif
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

                <form method="POST" action="{{ route('admin.videos.update', $video) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label class="ui-label">Código</label>
                            <input name="code" value="{{ old('code', $video->code) }}"
                                   class="ui-input"
                                   required>
                        </div>

                        <div>
                            <label class="ui-label">Nombre</label>
                            <input name="name" value="{{ old('name', $video->name) }}"
                                   class="ui-input"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label class="ui-label">Reemplazar archivo (opcional)</label>
                        <input type="file" name="file" accept="video/mp4"
                               class="ui-input">
                        <div class="ui-help">Si subes un archivo, reemplaza el MP4 actual.</div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                               class="rounded border-mist-200 text-oxford-950 focus:ring-oxford-300"
                               {{ old('is_active', $video->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="text-sm font-semibold text-oxford-950">
                            Video activo
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <x-button-link :href="route('admin.videos.index')" variant="ghost">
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
