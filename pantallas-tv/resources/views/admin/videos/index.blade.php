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
                            <div class="text-lg font-semibold text-oxford-950">Videos</div>
                            <div class="mt-1 text-sm text-mist-600">Administra tu catálogo de MP4.</div>
                        </div>

                        <a href="{{ route('admin.videos.create') }}" class="ui-btn-primary">
                            + Nuevo video
                        </a>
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
                                    <th class="px-4 py-3 whitespace-nowrap">Activo</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Archivo</th>
                                    <th class="px-4 py-3 whitespace-nowrap text-right">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-mist-200 bg-white">
                                @forelse($videos as $v)
                                    <tr class="hover:bg-mist-50/60">
                                        <td class="px-4 py-3 font-semibold text-oxford-950 whitespace-nowrap">{{ $v->code }}</td>
                                        <td class="px-4 py-3">{{ $v->name }}</td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if($v->is_active)
                                                <span class="ui-badge ui-badge-green">Activo</span>
                                            @else
                                                <span class="ui-badge ui-badge-gray">Inactivo</span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <a class="ui-link font-semibold" href="{{ $v->public_url }}" target="_blank">Ver MP4</a>
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center gap-2">
                                                <a class="ui-btn-secondary" href="{{ route('admin.videos.edit', $v) }}">Editar</a>

                                                <form method="POST" action="{{ route('admin.videos.destroy', $v) }}"
                                                      onsubmit="return confirm('¿Eliminar el video {{ $v->code }}?');"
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
                                        <td colspan="5" class="px-4 py-10 text-center text-mist-500">
                                            No hay videos registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($videos, 'links'))
                        <div class="mt-4">
                            {{ $videos->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
