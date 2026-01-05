<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-6">
                    <x-page-header :title="'Playlist — '.$branch->name">
                        <a href="{{ route('admin.branches.index') }}"
                           class="inline-flex items-center rounded-xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200">
                            Volver
                        </a>

                        <a href="{{ route('admin.branches.events.index', $branch) }}"
                           class="inline-flex items-center rounded-xl bg-black/5 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-black/10">
                            Eventos
                        </a>

                        <a href="{{ url('/s/'.$branch->code) }}" target="_blank"
                           class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                            Abrir Player
                        </a>
                    </x-page-header>

                    @if(session('success'))
                        <div class="mb-4 p-4 rounded-xl bg-green-50 text-green-800 border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form id="playlistForm" method="POST" action="{{ route('admin.branches.playlist.update', $branch) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="text-sm text-gray-600">
                            Selecciona videos y define el orden. (0, 1, 2…)
                        </div>

                        <div class="overflow-x-auto rounded-xl border border-gray-200">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50">
                                <tr class="text-left text-gray-600 border-b">
                                    <th class="py-3 px-4">Usar</th>
                                    <th class="py-3 px-4">Orden</th>
                                    <th class="py-3 px-4">Activo</th>
                                    <th class="py-3 px-4">Código</th>
                                    <th class="py-3 px-4">Nombre</th>
                                    <th class="py-3 px-4">Archivo</th>
                                </tr>
                                </thead>

                                <tbody class="divide-y bg-white">
                                @foreach($videos as $v)
                                    @php
                                        $isAssigned = $assigned->has($v->id);
                                        $pivot = $isAssigned ? $assigned[$v->id]->pivot : null;
                                        $order = $pivot ? $pivot->sort_order : 0;
                                        $active = $pivot ? (bool)$pivot->is_active : true;
                                    @endphp

                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4">
                                            <input type="checkbox"
                                                   class="rounded border-gray-300"
                                                   onchange="toggleRow(this, {{ $v->id }})"
                                                   {{ $isAssigned ? 'checked' : '' }}>
                                        </td>

                                        <td class="py-3 px-4">
                                            <input id="order-{{ $v->id }}"
                                                   type="number"
                                                   class="w-24 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                                   value="{{ $order }}"
                                                   min="0"
                                                   {{ $isAssigned ? '' : 'disabled' }}>
                                        </td>

                                        <td class="py-3 px-4">
                                            <input id="active-{{ $v->id }}"
                                                   type="checkbox"
                                                   class="rounded border-gray-300"
                                                   {{ $active ? 'checked' : '' }}
                                                   {{ $isAssigned ? '' : 'disabled' }}>
                                        </td>

                                        <td class="py-3 px-4 font-medium text-gray-900">{{ $v->code }}</td>
                                        <td class="py-3 px-4">{{ $v->name }}</td>
                                        <td class="py-3 px-4">
                                            <a class="text-indigo-600 hover:underline" href="{{ $v->public_url }}" target="_blank">
                                                Ver MP4
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-500"
                                    onclick="preparePayload(event)">
                                Guardar playlist
                            </button>
                        </div>
                    </form>

                    <script>
                        const selected = new Set(@json($assigned->keys()->values()));

                        function toggleRow(checkbox, id) {
                            const order = document.getElementById(`order-${id}`);
                            const active = document.getElementById(`active-${id}`);

                            if (checkbox.checked) {
                                selected.add(id);
                                order.disabled = false;
                                active.disabled = false;
                            } else {
                                selected.delete(id);
                                order.disabled = true;
                                active.disabled = true;
                            }
                        }

                        function preparePayload(e) {
                            // Creamos estructura esperada por el controller SOLO con los seleccionados
                            const rows = Array.from(selected).map(id => {
                                const orderVal = document.getElementById(`order-${id}`).value || 0;
                                const activeVal = document.getElementById(`active-${id}`).checked ? 1 : 0;

                                return {
                                    id: Number(id),
                                    sort_order: Number(orderVal),
                                    is_active: !!activeVal
                                };
                            });

                            // Ordena por sort_order antes de mandar (opcional)
                            rows.sort((a, b) => a.sort_order - b.sort_order);

                            // Limpia inputs dinámicos previos
                            document.querySelectorAll('input[data-dyn="1"]').forEach(el => el.remove());

                            const form = document.getElementById('playlistForm');

                            rows.forEach((row, idx) => {
                                const i1 = document.createElement('input');
                                i1.type = 'hidden';
                                i1.name = `videos[${idx}][id]`;
                                i1.value = row.id;
                                i1.setAttribute('data-dyn', '1');

                                const i2 = document.createElement('input');
                                i2.type = 'hidden';
                                i2.name = `videos[${idx}][sort_order]`;
                                i2.value = row.sort_order;
                                i2.setAttribute('data-dyn', '1');

                                const i3 = document.createElement('input');
                                i3.type = 'hidden';
                                i3.name = `videos[${idx}][is_active]`;
                                i3.value = row.is_active ? 1 : 0;
                                i3.setAttribute('data-dyn', '1');

                                form.appendChild(i1);
                                form.appendChild(i2);
                                form.appendChild(i3);
                            });

                            // submit normal
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
