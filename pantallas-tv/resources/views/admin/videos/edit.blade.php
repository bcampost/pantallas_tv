<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Videos</div>
    </x-slot>

    @php
        // Ajusta si tu modelo usa otros nombres
        $isActive = (bool) ($video->is_active ?? false);

        // URL al MP4 (ajusta si tu route es otra)
        $mp4Url = isset($video->path)
            ? asset('storage/'.$video->path)
            : (method_exists($video, 'url') ? $video->url() : null);

        // Tamaño (si lo guardas)
        $sizeHuman = $video->size_human ?? (isset($video->size_bytes) ? number_format($video->size_bytes/1024/1024, 2).' MB' : '—');

        // Fechas
        $updatedAt = $video->updated_at ? $video->updated_at->format('Y-m-d H:i:s') : '—';
        $createdAt = $video->created_at ? $video->created_at->format('Y-m-d H:i:s') : '—';

        // Nombre archivo (si lo guardas)
        $fileName = $video->filename ?? ($video->original_name ?? '—');
    @endphp

    <div class="py-8">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-10">

            {{-- HERO / HEADER PRO --}}
            <div class="relative overflow-hidden rounded-3xl border border-mist-200 bg-white shadow-soft">
                <div class="pointer-events-none absolute -top-24 left-1/2 h-64 w-[900px] -translate-x-1/2 rounded-full bg-mist-100/70 blur-3xl"></div>
                <div class="pointer-events-none absolute -top-10 right-10 h-40 w-40 rounded-full bg-oxford-950/5 blur-2xl"></div>

                <div class="relative p-6 sm:p-8">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <div class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-oxford-950 text-white shadow-soft">
                                    {{-- icon --}}
                                    <svg class="h-5 w-5 opacity-90" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M10 8l6 4-6 4V8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                        <path d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6Z"
                                              stroke="currentColor" stroke-width="1.6"/>
                                    </svg>
                                </div>

                                <div class="text-xl sm:text-2xl font-extrabold tracking-tight text-oxford-950">
                                    Editar video
                                    <span class="text-oxford-950/70 font-semibold">—</span>
                                    <span class="font-extrabold">{{ $video->name }}</span>
                                </div>

                                <span class="inline-flex items-center gap-2 rounded-2xl border border-mist-200 bg-mist-50 px-3 py-1 text-xs font-semibold text-oxford-950">
                                    <span class="inline-block h-2 w-2 rounded-full {{ $isActive ? 'bg-green-500' : 'bg-mist-400' }}"></span>
                                    {{ $isActive ? 'Activo' : 'Inactivo' }}
                                </span>

                                <span class="inline-flex items-center rounded-2xl bg-oxford-950/5 px-3 py-1 text-xs font-semibold text-oxford-950">
                                    {{ $video->code }}
                                </span>
                            </div>

                            <div class="mt-2 text-sm text-mist-600">
                                Actualiza datos y reemplaza el archivo si es necesario. Recomendado: MP4 H.264 + AAC para máxima compatibilidad.
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.videos.index') }}" class="ui-btn-soft">Volver</a>

                            @if($mp4Url)
                                <a href="{{ $mp4Url }}" target="_blank" class="ui-btn-secondary">Ver MP4</a>
                            @endif
                        </div>
                    </div>

                    {{-- STATS --}}
                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="rounded-2xl border border-mist-200 bg-white p-4 shadow-soft">
                            <div class="text-xs text-mist-600">Archivo</div>
                            <div class="mt-1 text-sm font-semibold text-oxford-950 break-all">{{ $fileName }}</div>
                            <div class="mt-2 text-xs text-mist-600">Tamaño: <span class="font-semibold text-oxford-950">{{ $sizeHuman }}</span></div>
                        </div>

                        <div class="rounded-2xl border border-mist-200 bg-white p-4 shadow-soft">
                            <div class="text-xs text-mist-600">Actualizado</div>
                            <div class="mt-1 text-sm font-semibold text-oxford-950">{{ $updatedAt }}</div>
                            <div class="mt-2 text-xs text-mist-600">Última modificación.</div>
                        </div>

                        <div class="rounded-2xl border border-mist-200 bg-white p-4 shadow-soft">
                            <div class="text-xs text-mist-600">Creado</div>
                            <div class="mt-1 text-sm font-semibold text-oxford-950">{{ $createdAt }}</div>
                            <div class="mt-2 text-xs text-mist-600">Fecha de alta.</div>
                        </div>

                        <div class="rounded-2xl border border-mist-200 bg-white p-4 shadow-soft">
                            <div class="text-xs text-mist-600">URL MP4</div>
                            <div class="mt-1 text-sm font-semibold text-oxford-950 truncate" title="{{ $mp4Url ?? '—' }}">{{ $mp4Url ?? '—' }}</div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @if($mp4Url)
                                    <button type="button"
                                            class="ui-btn-soft js-copy"
                                            data-copy="{{ $mp4Url }}"
                                            data-label="Copiar URL"
                                            data-copied="Copiado">
                                        Copiar URL
                                    </button>
                                @else
                                    <span class="text-xs text-mist-500">—</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="mt-4 rounded-2xl border border-red-200/70 bg-red-50 p-4 text-left">
                            <div class="text-sm font-semibold text-red-900">Revisa tus datos</div>
                            <div class="mt-1 text-sm text-red-800">Hay campos con error.</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- MAIN FORM --}}
                <div class="lg:col-span-2">
                    <div class="rounded-3xl border border-mist-200 bg-white shadow-soft overflow-hidden">
                        <div class="p-6 sm:p-8">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <div class="text-sm font-semibold text-oxford-950">Configuración</div>
                                    <div class="mt-1 text-xs text-mist-600">Edita datos o reemplaza el MP4.</div>
                                </div>
                                <span class="hidden sm:inline-flex items-center gap-2 rounded-2xl bg-mist-100 px-3 py-1 text-xs font-semibold text-oxford-950">
                                    <svg class="h-4 w-4 opacity-80" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M12 3v18M3 12h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                    Edición
                                </span>
                            </div>

                            <div class="ui-divider my-6"></div>

                            <form method="POST"
                                  action="{{ route('admin.videos.update', $video) }}"
                                  enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="code" class="ui-label">Código</label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-mist-500">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <path d="M8 7h8M8 12h8M8 17h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                    <path d="M6 3h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"
                                                          stroke="currentColor" stroke-width="1.6"/>
                                                </svg>
                                            </span>

                                            <input id="code"
                                                   name="code"
                                                   type="text"
                                                   value="{{ old('code', $video->code) }}"
                                                   class="ui-input w-full pl-10"
                                                   placeholder="VID010"
                                                   required>
                                        </div>
                                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                                    </div>

                                    <div>
                                        <label for="name" class="ui-label">Nombre</label>
                                        <div class="relative">
                                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-mist-500">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                    <path d="M4 20h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                    <path d="M7 20V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14" stroke="currentColor" stroke-width="1.6"/>
                                                    <path d="M10 10h4M10 13h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                                </svg>
                                            </span>

                                            <input id="name"
                                                   name="name"
                                                   type="text"
                                                   value="{{ old('name', $video->name) }}"
                                                   class="ui-input w-full pl-10"
                                                   placeholder="LINEA VETTA"
                                                   required>
                                        </div>
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>
                                </div>

                                {{-- Upload pro --}}
                                <div class="mt-6 rounded-2xl border border-mist-200 bg-mist-50/50 p-4">
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <div class="text-sm font-semibold text-oxford-950">Reemplazar archivo (opcional)</div>
                                            <div class="mt-1 text-xs text-mist-600">
                                                Si subes un archivo, reemplaza el MP4 actual.
                                                <span class="font-semibold">Recomendado:</span> MP4 (H.264/AAC).
                                            </div>
                                        </div>
                                        <div class="shrink-0">
                                            <label class="ui-btn-soft cursor-pointer">
                                                Seleccionar archivo
                                                <input type="file"
                                                       name="file"
                                                       accept="video/mp4"
                                                       class="hidden"
                                                       id="videoFileInput">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-xs text-mist-600">
                                        Archivo seleccionado: <span class="font-semibold text-oxford-950" id="videoFileName">Ninguno</span>
                                    </div>
                                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                                </div>

                                {{-- Active --}}
                                <div class="mt-6 rounded-2xl border border-mist-200 bg-mist-50/50 p-4">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <label for="is_active" class="inline-flex items-center gap-3">
                                            <input id="is_active"
                                                   type="checkbox"
                                                   name="is_active"
                                                   value="1"
                                                   {{ old('is_active', $video->is_active) ? 'checked' : '' }}
                                                   class="h-4 w-4 rounded border-mist-200 text-oxford-950 focus:ring-oxford-300">
                                            <span>
                                                <span class="block text-sm font-semibold text-oxford-950">Video activo</span>
                                                <span class="block text-xs text-mist-600">Disponible para asignación/reproducción.</span>
                                            </span>
                                        </label>

                                        <span class="inline-flex items-center gap-2 rounded-2xl bg-white border border-mist-200 px-3 py-1 text-xs font-semibold text-oxford-950">
                                            <span class="inline-block h-2 w-2 rounded-full {{ old('is_active', $video->is_active) ? 'bg-green-500' : 'bg-mist-400' }}"></span>
                                            {{ old('is_active', $video->is_active) ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-7 flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end">
                                    <a href="{{ route('admin.videos.index') }}" class="ui-btn-ghost">
                                        Cancelar
                                    </a>
                                    <button type="submit" class="ui-btn-primary">
                                        Guardar cambios
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- SIDEBAR --}}
                <div class="lg:col-span-1">
                    <div class="sticky top-6 space-y-4">
                        <div class="rounded-3xl border border-mist-200 bg-white shadow-soft overflow-hidden">
                            <div class="p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-sm font-semibold text-oxford-950">Acciones rápidas</div>
                                        <div class="mt-1 text-xs text-mist-600">Operación sin salir de aquí.</div>
                                    </div>

                                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-mist-100 text-oxford-950">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M12 6v12M6 12h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                </div>

                                <div class="mt-4 grid grid-cols-1 gap-2">
                                    @if($mp4Url)
                                        <a href="{{ $mp4Url }}" target="_blank" class="ui-btn-secondary w-full justify-center">
                                            Ver MP4
                                        </a>

                                        <button type="button"
                                                class="ui-btn-soft js-copy w-full justify-center"
                                                data-copy="{{ $mp4Url }}"
                                                data-label="Copiar URL"
                                                data-copied="Copiado">
                                            Copiar URL
                                        </button>
                                    @else
                                        <div class="rounded-2xl border border-mist-200 bg-mist-50/60 p-4 text-sm text-mist-600">
                                            No hay URL disponible (faltan datos del archivo).
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-4 rounded-2xl border border-mist-200 bg-mist-50/60 p-4">
                                    <div class="text-xs text-mist-600">Resumen</div>
                                    <div class="mt-2 space-y-2 text-sm">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-mist-600">Código</span>
                                            <span class="font-semibold text-oxford-950">{{ $video->code }}</span>
                                        </div>
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-mist-600">Estado</span>
                                            <span class="font-semibold text-oxford-950">{{ $isActive ? 'Activo' : 'Inactivo' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-mist-600">Tamaño</span>
                                            <span class="font-semibold text-oxford-950">{{ $sizeHuman }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 text-xs text-mist-600">
                                    Tip: Si el player no reproduce, revisa que sea <b>MP4 H.264 + AAC</b>.
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('admin.videos.index') }}" class="ui-btn-soft w-full justify-center">
                            Volver a listado
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- JS compatible: nombre de archivo + copiar URL (sin inline JS) --}}
    <script>
    (function () {
        // filename ui
        function byId(id){ return document.getElementById ? document.getElementById(id) : null; }
        var input = byId('videoFileInput');
        var label = byId('videoFileName');
        if (input && label) {
            var onChange = function () {
                var v = input.value || '';
                var name = v.split('\\').pop().split('/').pop();
                label.innerHTML = name ? name : 'Ninguno';
            };
            if (input.addEventListener) input.addEventListener('change', onChange, false);
            else input.onchange = onChange;
        }

        // copy helpers
        function qsa(selector) {
            if (document.querySelectorAll) return document.querySelectorAll(selector);
            var all = document.getElementsByTagName('button');
            var out = [];
            for (var i = 0; i < all.length; i++) {
                var cls = all[i].className || '';
                if ((' ' + cls + ' ').indexOf(' js-copy ') !== -1) out.push(all[i]);
            }
            return out;
        }

        function copyFallback(text) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.top = '0';
            ta.style.left = '-9999px';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            try { ta.setSelectionRange(0, ta.value.length); } catch (e) {}
            var ok = false;
            try { ok = document.execCommand('copy'); } catch (e2) { ok = false; }
            document.body.removeChild(ta);
            return ok;
        }

        function copyText(text, done) {
            try {
                if (navigator && navigator.clipboard && navigator.clipboard.writeText) {
                    var p = navigator.clipboard.writeText(text);
                    if (p && p.then) {
                        p.then(function () { done(true); }, function () { done(copyFallback(text)); });
                        return;
                    }
                }
            } catch (e) {}
            done(copyFallback(text));
        }

        function onCopyClick(ev) {
            ev = ev || window.event;
            var btn = ev.currentTarget || ev.srcElement;
            if (!btn) return false;

            var text = btn.getAttribute('data-copy') || '';
            if (!text) return false;

            var label = btn.getAttribute('data-label') || btn.innerHTML;
            var copied = btn.getAttribute('data-copied') || 'Copiado';

            btn.innerHTML = copied;

            copyText(text, function (ok) {
                if (!ok) btn.innerHTML = 'No se pudo';
                setTimeout(function () { btn.innerHTML = label; }, ok ? 900 : 1200);
            });

            if (ev.preventDefault) ev.preventDefault();
            ev.returnValue = false;
            return false;
        }

        function bind(btn) {
            if (btn.addEventListener) btn.addEventListener('click', onCopyClick, false);
            else if (btn.attachEvent) btn.attachEvent('onclick', onCopyClick);
            else btn.onclick = onCopyClick;
        }

        function init() {
            var btns = qsa('.js-copy');
            for (var i = 0; i < btns.length; i++) bind(btns[i]);
        }

        if (document.readyState === 'loading') {
            if (document.addEventListener) document.addEventListener('DOMContentLoaded', init);
            else if (window.attachEvent) window.attachEvent('onload', init);
            else window.onload = init;
        } else {
            init();
        }
    })();
    </script>
</x-app-layout>
