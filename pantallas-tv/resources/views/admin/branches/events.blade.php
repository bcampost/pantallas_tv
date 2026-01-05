<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-6">
                    <x-page-header :title="'Eventos — '.$branch->name">
                        <a href="{{ route('admin.branches.index') }}"
                           class="inline-flex items-center rounded-xl bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-200">
                            Volver
                        </a>
                        <a href="{{ url('/s/'.$branch->code) }}" target="_blank"
                           class="inline-flex items-center rounded-xl bg-black/5 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-black/10">
                            Abrir Player
                        </a>
                    </x-page-header>

                    <div class="overflow-x-auto rounded-xl border border-gray-200">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-gray-600 border-b">
                                    <th class="py-3 px-4">Fecha</th>
                                    <th class="py-3 px-4">Evento</th>
                                    <th class="py-3 px-4">Video</th>
                                    <th class="py-3 px-4">Mensaje</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y bg-white">
                                @forelse($events as $e)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            {{ $e->created_at->format('Y-m-d H:i:s') }}
                                        </td>
                                        <td class="py-3 px-4">
                                            {{ $e->event_type }}
                                        </td>
                                        <td class="py-3 px-4">
                                            {{ $e->video?->name ?? '—' }}
                                        </td>
                                        <td class="py-3 px-4">
                                            {{ $e->message ?? '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-10 text-center text-gray-500" colspan="4">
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
