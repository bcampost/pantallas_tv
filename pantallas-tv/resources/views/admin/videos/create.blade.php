<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-6">
                    <x-page-header title="Nuevo video">
                        <a href="{{ route('admin.videos.index') }}"
                           class="inline-flex items-center rounded-xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200">
                            Volver
                        </a>
                    </x-page-header>

                    <form id="videoForm" method="POST" action="{{ route('admin.videos.store') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Código (único)</label>
                            <input name="code" value="{{ old('code') }}"
                                   class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="VID001" required>
                            @error('code') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre (único)</label>
                            <input name="name" value="{{ old('name') }}"
                                   class="mt-1 w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Promo Enero 2026" required>
                            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Archivo MP4</label>

                            <!-- Dropzone -->
                            <div id="dropzone"
                                 class="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center transition
                                        hover:border-indigo-400 hover:bg-indigo-50 cursor-pointer">
                                <div class="text-sm font-semibold text-gray-900">Arrastra y suelta tu .mp4 aquí</div>
                                <div class="mt-1 text-sm text-gray-600">o haz click para seleccionarlo</div>

                                <div id="fileInfo" class="mt-3 text-xs text-gray-700 font-medium"></div>

                                <!-- IMPORTANT: sr-only (NO hidden) para evitar "not focusable" -->
                                <input id="fileInput"
                                       type="file"
                                       name="file"
                                       accept="video/mp4"
                                       class="sr-only"
                                       required>
                            </div>

                            <p class="text-xs text-gray-500 mt-2">
                                Solo .mp4 (recomendado H.264 + AAC). Si falla la carga, revisa límites en php.ini.
                            </p>

                            @error('file') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1"
                                   class="rounded border-gray-300" {{ old('is_active') ? 'checked' : '' }}>
                            <label class="text-sm text-gray-700">Activo</label>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.videos.index') }}"
                               class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200">
                                Cancelar
                            </a>
                            <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-500">
                                Subir video
                            </button>
                        </div>
                    </form>

                    <script>
                        (function () {
                            const form = document.getElementById('videoForm');
                            const dropzone = document.getElementById('dropzone');
                            const input = document.getElementById('fileInput');
                            const info = document.getElementById('fileInfo');

                            function setInfo(file) {
                                if (!file) {
                                    info.textContent = '';
                                    return;
                                }
                                const mb = (file.size / (1024 * 1024)).toFixed(2);
                                info.textContent = `Seleccionado: ${file.name} (${mb} MB)`;
                            }

                            function isMp4(file) {
                                const nameOk = file.name.toLowerCase().endsWith('.mp4');
                                const typeOk = (file.type === 'video/mp4' || file.type === '');
                                return nameOk && typeOk;
                            }

                            dropzone.addEventListener('click', () => input.click());

                            input.addEventListener('change', () => {
                                const file = input.files && input.files[0];
                                if (file && !isMp4(file)) {
                                    alert('Solo se permite archivo .mp4');
                                    input.value = '';
                                    setInfo(null);
                                    return;
                                }
                                setInfo(file);
                            });

                            ['dragenter', 'dragover'].forEach(evt => {
                                dropzone.addEventListener(evt, (e) => {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    dropzone.classList.add('border-indigo-500', 'bg-indigo-50');
                                });
                            });

                            ['dragleave', 'drop'].forEach(evt => {
                                dropzone.addEventListener(evt, (e) => {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    dropzone.classList.remove('border-indigo-500', 'bg-indigo-50');
                                });
                            });

                            dropzone.addEventListener('drop', (e) => {
                                const file = e.dataTransfer.files && e.dataTransfer.files[0];
                                if (!file) return;

                                if (!isMp4(file)) {
                                    alert('Solo se permite archivo .mp4');
                                    return;
                                }

                                const dt = new DataTransfer();
                                dt.items.add(file);
                                input.files = dt.files;

                                setInfo(file);
                            });

                            // Evita submits sin archivo (mejor UX)
                            form.addEventListener('submit', function (e) {
                                if (!input.files || !input.files.length) {
                                    e.preventDefault();
                                    alert('Selecciona un archivo MP4 antes de guardar.');
                                }
                            });
                        })();
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
