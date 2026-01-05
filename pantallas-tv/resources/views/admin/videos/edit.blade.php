<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar video</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-5 p-4 rounded-lg bg-gray-50 border">
                        <div class="text-sm text-gray-600">Archivo actual</div>
                        <a class="text-blue-600 hover:underline" href="{{ $video->public_url }}" target="_blank">Ver MP4</a>
                        <div class="text-xs text-gray-500 mt-1">{{ $video->original_name }}</div>
                    </div>

                    <form method="POST" action="{{ route('admin.videos.update', $video) }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Código (único)</label>
                            <input name="code" value="{{ old('code', $video->code) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300" required>
                            @error('code') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre (único)</label>
                            <input name="name" value="{{ old('name', $video->name) }}"
                                   class="mt-1 w-full rounded-lg border-gray-300" required>
                            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Reemplazar archivo (opcional)</label>
                            <input type="file" name="file" accept="video/mp4"
                                   class="mt-1 w-full rounded-lg border border-gray-300 p-2 bg-white">
                            <p class="text-xs text-gray-500 mt-1">Si subes uno nuevo, se borrará el anterior.</p>
                            @error('file') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1"
                                   class="rounded border-gray-300" {{ old('is_active', $video->is_active) ? 'checked' : '' }}>
                            <label class="text-sm text-gray-700">Activo</label>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.videos.index') }}"
                               class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200">
                                Volver
                            </a>
                            <button class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-4 text-xs text-gray-500">
                Tip: para máxima compatibilidad, exporta MP4 H.264 + AAC, 1080p o 720p, bitrate razonable.
            </div>
        </div>
    </div>
</x-app-layout>
