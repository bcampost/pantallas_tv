<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-6">

                    <x-page-header title="Sucursales">
                        <x-button-link :href="route('admin.branches.create')">
                            + Nueva sucursal
                        </x-button-link>
                    </x-page-header>

                    @if(session('success'))
                        <div class="mb-4 p-4 rounded-xl bg-green-50 text-green-800 border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto rounded-xl border border-gray-200">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50">
                            <tr class="text-left text-gray-600 border-b">
                                <th class="py-3 px-4">Código</th>
                                <th class="py-3 px-4">Nombre</th>
                                <th class="py-3 px-4">Estado</th>
                                <th class="py-3 px-4">Pantalla</th>
                                <th class="py-3 px-4">Última señal</th>
                                <th class="py-3 px-4">Reproduciendo</th>
                                <th class="py-3 px-4">Último error</th>
                                <th class="py-3 px-4">URL pública</th>
                                <th class="py-3 px-4 text-right">Acciones</th>
                            </tr>
                            </thead>

                            <tbody class="divide-y bg-white">
                            @forelse($branches as $b)
                                @php
                                    // URL pública: ahora por CODE
                                    $publicUrl = url('/s/'.$b->code);

                                    // Online si hay señal en los últimos 90s (heartbeat 30s)
                                    $online = $b->last_seen_at && \Carbon\Carbon::parse($b->last_seen_at)->gt(now()->subSeconds(90));
                                @endphp

                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4 font-medium text-gray-900">{{ $b->code }}</td>
                                    <td class="py-3 px-4">{{ $b->name }}</td>

                                    <td class="py-3 px-4">
                                        @if($b->is_active)
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                                Activa
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                                Inactiva
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4">
                                        @if($online)
                                            <span class="text-green-700 font-semibold">Online</span>
                                        @else
                                            <span class="text-gray-500">Offline</span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 whitespace-nowrap">
                                        {{ $b->last_seen_at ? \Carbon\Carbon::parse($b->last_seen_at)->diffForHumans() : 'Nunca' }}
                                    </td>

                                    <td class="py-3 px-4">
                                        {{ $b->lastVideo?->name ?? '—' }}
                                    </td>

                                    <td class="py-3 px-4">
                                        @if($b->last_error)
                                            <span class="text-red-700">
                                                {{ \Illuminate\Support\Str::limit($b->last_error, 40) }}
                                            </span>
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td class="py-3 px-4">
                                        <a class="text-indigo-600 hover:underline"
                                           href="{{ $publicUrl }}" target="_blank"
                                           title="{{ $publicUrl }}">
                                            {{ $publicUrl }}
                                        </a>
                                    </td>

                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2 flex-wrap justify-end">

                                            <a href="{{ $publicUrl }}" target="_blank"
                                               class="inline-flex items-center rounded-xl bg-black/5 px-3 py-1.5 text-sm font-medium text-gray-800 hover:bg-black/10">
                                                Abrir
                                            </a>

                                            <button type="button"
                                                    class="inline-flex items-center rounded-xl bg-black/5 px-3 py-1.5 text-sm font-medium text-gray-800 hover:bg-black/10"
                                                    onclick="navigator.clipboard.writeText('{{ $publicUrl }}'); this.innerText='Copiado'; setTimeout(()=>this.innerText='Copiar URL',1200);">
                                                Copiar URL
                                            </button>

                                            {{-- Forzar recarga --}}
                                            <form action="{{ route('admin.branches.force_reload', $b) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('¿Forzar recarga del player en esta sucursal?')">
                                                @csrf
                                                <button class="inline-flex items-center rounded-xl bg-amber-50 px-3 py-1.5 text-sm font-medium text-amber-800 hover:bg-amber-100">
                                                    Recargar
                                                </button>
                                            </form>

                                            <a href="{{ route('admin.branches.events.index', $b) }}"
                                               class="inline-flex items-center rounded-xl bg-black/5 px-3 py-1.5 text-sm font-medium text-gray-800 hover:bg-black/10">
                                                Eventos
                                            </a>

                                            <a href="{{ route('admin.branches.playlist.edit', $b) }}"
                                               class="inline-flex items-center rounded-xl bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-100">
                                                Playlist
                                            </a>

                                            <a href="{{ route('admin.branches.edit', $b) }}"
                                               class="inline-flex items-center rounded-xl bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-800 hover:bg-gray-200">
                                                Editar
                                            </a>

                                            <form action="{{ route('admin.branches.destroy', $b) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('¿Eliminar sucursal? Esta acción no se puede deshacer.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="inline-flex items-center rounded-xl bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-200">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-10 text-center text-gray-500" colspan="9">
                                        No hay sucursales aún.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $branches->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
