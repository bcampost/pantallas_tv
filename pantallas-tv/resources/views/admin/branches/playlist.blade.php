<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="ui-card">
            <div class="p-6 space-y-4">

                <x-page-header :title="'Playlist — '.$branch->name" subtitle="Selecciona videos y define el orden de reproducción.">
                    <x-button-link :href="route('admin.branches.index')" variant="secondary">
                        Volver
                    </x-button-link>

                    <x-button-link :href="url('/s/'.$branch->code)" target="_blank" variant="primary">
                        Abrir player
                    </x-button-link>
                </x-page-header>

                <x-flash type="success" :message="session('success')" />

                <form method="POST" action="{{ route('admin.branches.playlist.update', $branch) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="ui-subtitle">
                        Tip: Usa orden 0,1,2… y marca “Activo” para que se reproduzca.
                    </div>

                    <div class="ui-table-wrap scrollbar-thin">
                        <table class="ui-table">
                            <thead class="ui-thead">
                            <tr>
                                <th class="ui-th">Usar</th>
                                <th class="ui-th">Orden</th>
                                <th class="ui-th">Activo</th>
                                <th class="ui-th">Código</th>
                                <th class="ui-th">Nombre</th>
                                <th class="ui-th">Archivo</th>
                            </tr>
                            </thead>

                            <tbody class="divide-y bg-white">
                            @foreach($videos as $v)
                                @php
                                    $isAssigned = $assigned->has($v->id);
                                    $pivot = $isAssigned ? $assigned[$v->id]->pivot : null;
                                    $order = $pivot ? (int)$pivot->sort_order : 0;
                                    $active = $pivot ? (bool)$pivot->is_active : true;
                                @endphp

                                <tr class="ui-tr">
                                    <td class="ui-td">
                                        <input type="checkbox"
                                               class="rounded border-mist-200 text-oxford-950 focus:ring-oxford-300"
                                               onchange="toggleRow(this, {{ $v->id }})"
                                               {{ $isAssigned ? 'checked' : '' }}>
                                    </td>

                                    <td class="ui-td">
                                        <input id="order-{{ $v->id }}"
                                               type="number"
                                               class="ui-input w-28"
                                               value="{{ $order }}"
                                               min="0"
                                               {{ $isAssigned ? '' : 'disabled' }}>
                                    </td>

                                    <td class="ui-td">
                                        <input id="active-{{ $v->id }}"
                                               type="checkbox"
                                               class="rounded border-mist-200 text-oxford-950 focus:ring-oxford-300"
                                               {{ $active ? 'checked' : '' }}
                                               {{ $isAssigned ? '' : 'disabled' }}>
                                    </td>

                                    <td class="ui-td font-semibold text-oxford-950">{{ $v->code }}</td>
                                    <td class="ui-td">{{ $v->name }}</td>
                                    <td class="ui-td">
                                        <a class="ui-link" href="{{ $v->public_url }}" target="_blank">Ver MP4</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <x-button type="submit" variant="primary" onclick="preparePayload(event)">
                            Guardar playlist
                        </x-button>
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
                        document.querySelectorAll('input[data-dyn="1"]').forEach(el => el.remove());
                        const form = e.target.closest('form');

                        const rows = Array.from(selected).map(id => {
                            const order = document.getElementById(`order-${id}`).value || 0;
                            const active = document.getElementById(`active-${id}`).checked ? 1 : 0;
                            return { id: Number(id), sort_order: Number(order), is_active: !!active };
                        });

                        rows.sort((a, b) => a.sort_order - b.sort_order);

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
                    }
                </script>

            </div>
        </div>
    </div>
</x-app-layout>
