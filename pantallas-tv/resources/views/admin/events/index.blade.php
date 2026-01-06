{{-- resources/views/admin/events/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-10">
            <div class="bg-white shadow-soft sm:rounded-2xl overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-lg font-semibold text-oxford-950">Eventos</div>
                            <div class="mt-1 text-sm text-mist-600">Errores, reproducciones y desconexiones.</div>
                        </div>
                    </div>

                    {{-- Filtros --}}
                    <form method="GET" action="{{ route('admin.events.index') }}" class="mt-4 flex flex-wrap items-end gap-3">
                        <div>
                            <label class="ui-label block">Sucursal</label>
                            <select name="code" class="ui-input" style="width:220px;">
                                <option value="">Todas</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->code }}" {{ ($code ?? '') === $b->code ? 'selected' : '' }}>
                                        {{ $b->code }} — {{ $b->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="ui-label block">Tipo</label>
                            <select name="type" class="ui-input" style="width:200px;">
                                <option value="">Todos</option>
                                <option value="playing" {{ ($type ?? '')==='playing' ? 'selected' : '' }}>playing</option>
                                <option value="ended"   {{ ($type ?? '')==='ended' ? 'selected' : '' }}>ended</option>
                                <option value="error"   {{ ($type ?? '')==='error' ? 'selected' : '' }}>error</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button class="ui-btn-secondary" type="submit">Filtrar</button>

                            {{-- ✅ Limpiar REAL: redirige a la ruta base sin querystring --}}
                            <a class="ui-btn-ghost" href="{{ route('admin.events.index') }}">Limpiar</a>
                        </div>
                    </form>

                    {{-- Tabla --}}
                    <div class="mt-5 w-full overflow-x-auto rounded-xl border border-mist-200">
                        <table class="min-w-full w-full text-sm">
                            <thead class="bg-mist-50 text-mist-700">
                                <tr class="text-left border-b border-mist-200">
                                    <th class="px-4 py-3 whitespace-nowrap">Fecha</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Sucursal</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Evento</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Video</th>
                                    <th class="px-4 py-3">Mensaje</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-mist-200 bg-white">
                                @forelse($events as $e)
                                    <tr class="hover:bg-mist-50/60">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            {{ $e->created_at?->format('Y-m-d H:i:s') }}
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="font-semibold text-oxford-950">{{ $e->branch?->code }}</span>
                                            <span class="text-mist-600">— {{ $e->branch?->name }}</span>
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="ui-badge {{ $e->event_type === 'error' ? 'ui-badge-red' : 'ui-badge-gray' }}">
                                                {{ $e->event_type }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            {{ $e->video?->name ?? '—' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <span class="text-mist-700">{{ $e->message ?? '—' }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-mist-500">
                                            No hay eventos aún.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $events->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
