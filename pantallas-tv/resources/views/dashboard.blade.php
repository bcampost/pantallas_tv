<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Dashboard</div>
    </x-slot>

    @php
        $thresholdSeconds = 90;

        $fmt = function ($sec) {
            $sec = max(0, (int)$sec);
            $h = intdiv($sec, 3600);
            $m = intdiv($sec % 3600, 60);
            $s = $sec % 60;
            return sprintf('%02d:%02d:%02d', $h, $m, $s);
        };
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-2xl overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <div class="text-lg font-semibold text-gray-900">Estado de pantallas</div>
                            <div class="text-sm text-gray-600">
                                Se actualiza automáticamente cada 3 segundos.
                                <span class="ml-2 text-gray-500" id="lastUpdated">Actualizado: —</span>
                            </div>
                        </div>

                        <a href="{{ route('admin.branches.index') }}"
                           class="inline-flex items-center rounded-xl bg-black/5 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-black/10">
                            Administrar sucursales
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-gray-200">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-gray-600 border-b">
                                    <th class="py-3 px-4">Código</th>
                                    <th class="py-3 px-4">Sucursal</th>
                                    <th class="py-3 px-4">Estado</th>
                                    <th class="py-3 px-4">Tiempo en línea</th>
                                    <th class="py-3 px-4">Conexión inicial</th>
                                    <th class="py-3 px-4">Última señal</th>
                                    <th class="py-3 px-4">Última desconexión</th>
                                    <th class="py-3 px-4">Reproduciendo</th>
                                    <th class="py-3 px-4">Player</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y bg-white" id="branchesTbody">
                                {{-- Fallback render server (por si JS falla) --}}
                                @forelse(($branches ?? []) as $b)
                                    @php
                                        $online = $b->last_seen_at && \Carbon\Carbon::parse($b->last_seen_at)->gt(now()->subSeconds($thresholdSeconds));
                                        $base = (int)($b->total_online_seconds ?? 0);
                                        $extra = ($online && $b->last_online_started_at)
                                            ? \Carbon\Carbon::parse($b->last_online_started_at)->diffInSeconds(now())
                                            : 0;
                                        $approx = $base + $extra;

                                        $playerUrl = url('/s/'.$b->code);
                                    @endphp

                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 font-medium text-gray-900">{{ $b->code }}</td>
                                        <td class="py-3 px-4">{{ $b->name }}</td>

                                        <td class="py-3 px-4">
                                            @if($online)
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">Online</span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">Offline</span>
                                            @endif
                                        </td>

                                        <td class="py-3 px-4 whitespace-nowrap">{{ $fmt($approx) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $b->first_seen_at ? $b->first_seen_at->format('Y-m-d H:i:s') : '—' }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $b->last_seen_at ? $b->last_seen_at->format('Y-m-d H:i:s') : '—' }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ $b->last_offline_at ? $b->last_offline_at->format('Y-m-d H:i:s') : '—' }}</td>
                                        <td class="py-3 px-4">{{ $b->lastVideo?->name ?? '—' }}</td>
                                        <td class="py-3 px-4">
                                            <a href="{{ $playerUrl }}" target="_blank" class="text-indigo-600 hover:underline">Abrir</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-10 text-center text-gray-500" colspan="9">
                                            No hay sucursales registradas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const tbody = document.getElementById('branchesTbody');
            const lastUpdated = document.getElementById('lastUpdated');
            const statusUrl = @json(route('dashboard.status'));

            function fmtHHMMSS(sec) {
                sec = Math.max(0, parseInt(sec || 0, 10));
                const h = Math.floor(sec / 3600);
                const m = Math.floor((sec % 3600) / 60);
                const s = sec % 60;
                const pad = (n) => String(n).padStart(2, '0');
                return `${pad(h)}:${pad(m)}:${pad(s)}`;
            }

            function esc(str) {
                return String(str ?? '').replace(/[&<>"']/g, (m) => ({
                    '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
                }[m]));
            }

            function badgeOnline(online) {
                if (online) {
                    return `<span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-800">Online</span>`;
                }
                return `<span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">Offline</span>`;
            }

            async function refresh() {
                try {
                    const res = await fetch(statusUrl, { cache: 'no-store' });
                    if (!res.ok) throw new Error('status failed');
                    const json = await res.json();

                    lastUpdated.textContent = `Actualizado: ${json.updated_at || '—'}`;

                    const rows = (json.branches || []).map(b => {
                        return `
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4 font-medium text-gray-900">${esc(b.code)}</td>
                                <td class="py-3 px-4">${esc(b.name)}</td>
                                <td class="py-3 px-4">${badgeOnline(!!b.online)}</td>
                                <td class="py-3 px-4 whitespace-nowrap">${fmtHHMMSS(b.approx_seconds)}</td>
                                <td class="py-3 px-4 whitespace-nowrap">${esc(b.first_seen_at || '—')}</td>
                                <td class="py-3 px-4 whitespace-nowrap">${esc(b.last_seen_at || '—')}</td>
                                <td class="py-3 px-4 whitespace-nowrap">${esc(b.last_offline_at || '—')}</td>
                                <td class="py-3 px-4">${esc(b.last_video_name || '—')}</td>
                                <td class="py-3 px-4">
                                    <a href="${esc(b.player_url)}" target="_blank" class="text-indigo-600 hover:underline">Abrir</a>
                                </td>
                            </tr>
                        `;
                    }).join('');

                    tbody.innerHTML = rows || `
                        <tr>
                            <td class="py-10 text-center text-gray-500" colspan="9">
                                No hay sucursales registradas.
                            </td>
                        </tr>
                    `;
                } catch (e) {
                    // si falla, no rompemos nada; dejamos la tabla como estaba
                }
            }

            refresh();
            setInterval(refresh, 3000);
        })();
    </script>
</x-app-layout>
