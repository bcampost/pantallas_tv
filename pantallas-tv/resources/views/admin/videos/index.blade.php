<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-6">
                    <x-page-header title="Videos">
                        <x-button-link :href="route('admin.videos.create')">
                            + Nuevo video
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
                                    <th class="py-3 px-4">Archivo</th>
                                    <th class="py-3 px-4 text-right">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y bg-white">
                                @forelse($videos as $v)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 font-medium text-gray-900">{{ $v->code }}</td>
                                        <td class="py-3 px-4">{{ $v->name }}</td>
                                        <td class="py-3 px-4">
                                            @if($v->is_active)
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">
                                                    Activo
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                                    Inactivo
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            <a class="text-indigo-600 hover:underline"
                                               href="{{ $v->public_url }}" target="_blank">
                                                Ver MP4
                                            </a>
                                            <div class="text-xs text-gray-500 break-all">{{ $v->original_name }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap">
                                            <a href="{{ route('admin.videos.edit', $v) }}"
                                               class="inline-flex items-center rounded-xl bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-800 hover:bg-gray-200">
                                                Editar
                                            </a>

                                            <form action="{{ route('admin.videos.destroy', $v) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('¿Eliminar video? Esto borrará el archivo.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="inline-flex items-center rounded-xl bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-200">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-10 text-center text-gray-500" colspan="5">
                                            No hay videos aún.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $videos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
