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
                            <div class="text-lg font-semibold text-oxford-950">Sucursales</div>
                            <div class="mt-1 text-sm text-mist-600">Administra pantallas y su estado en tiempo real.</div>
                        </div>

                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.branches.force_reload_all') }}">
                                @csrf
                                <button type="submit" class="ui-btn-soft">
                                    Recargar todas
                                </button>
                            </form>

                            <a href="{{ route('admin.branches.create') }}" class="ui-btn-primary">
                                + Nueva sucursal
                            </a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mt-4 rounded-xl border border-green-200/70 bg-green-50 p-4 text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mt-5 w-full overflow-x-auto rounded-xl border border-mist-200">
                        <table class="min-w-full w-full text-sm">
                            <thead class="bg-mist-50 text-mist-700">
                                <tr class="text-left border-b border-mist-200">
                                    <th class="px-4 py-3 whitespace-nowrap">Código</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Nombre</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Activa</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Pantalla</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Última señal</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Reproduciendo</th>
                                    <th class="px-4 py-3 whitespace-nowrap">URL pública</th>
                                    <th class="px-4 py-3 whitespace-nowrap text-right">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-mist-200 bg-white">
                                @forelse($branches as $b)
                                    <tr class="hover:bg-mist-50/60">
                                        <td class="px-4 py-3 font-semibold text-oxford-950 whitespace-nowrap">{{ $b->code }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">{{ $b->name }}</td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if($b->is_active)
                                                <span class="ui-badge ui-badge-green">Activa</span>
                                            @else
                                                <span class="ui-badge ui-badge-gray">Inactiva</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if($b->is_online ?? false)
                                                <span class="ui-badge ui-badge-green">Online</span>
                                            @else
                                                <span class="ui-badge ui-badge-gray">Offline</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            {{ $b->last_seen_at ? $b->last_seen_at->diffForHumans() : 'Nunca' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $b->lastVideo?->name ?? '—' }}
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="text-mist-600">{{ url('/s/'.$b->code) }}</span>
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center gap-2">
                                                <a class="ui-btn-soft" href="{{ url('/s/'.$b->code) }}" target="_blank">Abrir</a>

                                                <button type="button"
                                                        class="ui-btn-soft"
                                                        onclick="navigator.clipboard.writeText(@json(url('/s/'.$b->code))); this.innerText='Copiado'; setTimeout(()=>this.innerText='Copiar URL',900);">
                                                    Copiar URL
                                                </button>

                                                <a class="ui-btn-secondary" href="{{ route('admin.branches.edit', $b) }}">Editar</a>

                                                <form method="POST" action="{{ route('admin.branches.destroy', $b) }}"
                                                      onsubmit="return confirm('¿Eliminar sucursal {{ $b->code }}?');"
                                                      class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ui-btn-danger">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-10 text-center text-mist-500">
                                            No hay sucursales registradas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($branches, 'links'))
                        <div class="mt-4">
                            {{ $branches->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
