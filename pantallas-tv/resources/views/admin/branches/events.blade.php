<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Panel</div>
    </x-slot>

    <div class="py-8">
        <div class="ui-card">
            <div class="p-6 space-y-4">

                <x-page-header :title="'Eventos — '.$branch->name" subtitle="Registro de reproducción, errores y cambios relevantes.">
                    <x-button-link :href="route('admin.branches.index')" variant="secondary">
                        Volver
                    </x-button-link>

                    <x-button-link :href="route('admin.branches.playlist.edit', $branch)" variant="secondary">
                        Playlist
                    </x-button-link>

                    <x-button-link :href="url('/s/'.$branch->code)" target="_blank" variant="primary">
                        Abrir player
                    </x-button-link>
                </x-page-header>

                <div class="ui-table-wrap scrollbar-thin">
                    <table class="ui-table">
                        <thead class="ui-thead">
                        <tr>
                            <th class="ui-th">Fecha</th>
                            <th class="ui-th">Evento</th>
                            <th class="ui-th">Video</th>
                            <th class="ui-th">Mensaje</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y bg-white">
                        @forelse($events as $e)
                            <tr class="ui-tr">
                                <td class="ui-td whitespace-nowrap">{{ $e->created_at->format('Y-m-d H:i:s') }}</td>

                                <td class="ui-td">
                                    @php
                                        $t = $e->event_type;
                                    @endphp

                                    @if($t === 'playing')
                                        <span class="ui-badge-blue">playing</span>
                                    @elseif($t === 'ended')
                                        <span class="ui-badge-gray">ended</span>
                                    @elseif($t === 'error')
                                        <span class="ui-badge" style="background:#fff1f2;border-color:rgba(254,202,202,.7);color:#991b1b;">error</span>
                                    @else
                                        <span class="ui-badge-gray">{{ $t }}</span>
                                    @endif
                                </td>

                                <td class="ui-td">{{ $e->video?->name ?? '—' }}</td>
                                <td class="ui-td text-mist-700">{{ $e->message ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="ui-td text-center text-mist-500" colspan="4">
                                    Sin eventos registrados.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div>
                    {{ $events->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
