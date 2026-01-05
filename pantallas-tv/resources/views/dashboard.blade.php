<x-app-layout>
    <x-slot name="header">
        <div class="text-gray-800 font-semibold">Dashboard</div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-10">
            <div class="bg-white shadow-soft sm:rounded-2xl overflow-hidden">
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-lg font-semibold text-oxford-950">Estado de pantallas</div>
                            <div class="mt-1 text-sm text-mist-600">Actualización en vivo (cada 3 segundos).</div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div id="lastUpdated" class="text-sm text-mist-600">
                                Actualizado: <span class="font-semibold text-oxford-950">{{ now()->format('Y-m-d H:i:s') }}</span>
                            </div>

                            <a href="{{ route('admin.branches.index') }}" class="ui-btn-soft">
                                Administrar sucursales
                            </a>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="w-full overflow-x-auto rounded-xl border border-mist-200">
                            <table class="min-w-full w-full text-sm">
                                <thead class="bg-mist-50 text-mist-700">
                                    <tr class="text-left border-b border-mist-200">
                                        <th class="px-4 py-3 whitespace-nowrap">Código</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Sucursal</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Estado</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Tiempo en línea</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Conexión inicial</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Última señal</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Última desconexión</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Reproduciendo</th>
                                        <th class="px-4 py-3 whitespace-nowrap text-right">Player</th>
                                    </tr>
                                </thead>

                                <tbody id="branchesTbody" class="divide-y divide-mist-200 bg-white">
                                    @foreach($branches as $b)
                                        <tr class="hover:bg-mist-50/60">
                                            <td class="px-4 py-3 font-semibold text-oxford-950 whitespace-nowrap">{{ $b->code }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap">{{ $b->name }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="ui-badge ui-badge-gray">—</span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">—</td>
                                            <td class="px-4 py-3 whitespace-nowrap">{{ $b->first_seen_at ? $b->first_seen_at->format('Y-m-d H:i:s') : '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap">{{ $b->last_seen_at ? $b->last_seen_at->format('Y-m-d H:i:s') : '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap">{{ $b->last_offline_at ? $b->last_offline_at->format('Y-m-d H:i:s') : '—' }}</td>
                                            <td class="px-4 py-3">{{ $b->lastVideo?->name ?? '—' }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                                <a class="ui-link font-semibold" href="{{ url('/s/'.$b->code) }}" target="_blank">Abrir</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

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

            function badge(online) {
                return online
                    ? `<span class="ui-badge ui-badge-green">Online</span>`
                    : `<span class="ui-badge ui-badge-gray">Offline</span>`;
            }

            async function refresh() {
                try {
                    const res = await fetch(statusUrl, { cache: 'no-store' });
                    if (!res.ok) throw new Error('status failed');
                    const json = await res.json();

                    lastUpdated.innerHTML = `Actualizado: <span class="font-semibold text-oxford-950">${esc(json.updated_at || '—')}</span>`;

                    const items = (json.branches || []).slice();

                    const rows = items.map(b => `
                        <tr class="hover:bg-mist-50/60">
                            <td class="px-4 py-3 font-semibold text-oxford-950 whitespace-nowrap">${esc(b.code)}</td>
                            <td class="px-4 py-3 whitespace-nowrap">${esc(b.name)}</td>
                            <td class="px-4 py-3 whitespace-nowrap">${badge(!!b.online)}</td>
                            <td class="px-4 py-3 whitespace-nowrap">${fmtHHMMSS(b.approx_seconds)}</td>
                            <td class="px-4 py-3 whitespace-nowrap">${esc(b.first_seen_at || '—')}</td>
                            <td class="px-4 py-3 whitespace-nowrap">${esc(b.last_seen_at || '—')}</td>
                            <td class="px-4 py-3 whitespace-nowrap">${esc(b.last_offline_at || '—')}</td>
                            <td class="px-4 py-3">${esc(b.last_video_name || '—')}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <a href="${esc(b.player_url)}" target="_blank" class="ui-link font-semibold">Abrir</a>
                            </td>
                        </tr>
                    `).join('');

                    tbody.innerHTML = rows || `
                        <tr>
                            <td class="px-4 py-10 text-center text-mist-500" colspan="9">
                                No hay sucursales registradas.
                            </td>
                        </tr>
                    `;
                } catch (e) {
                    // si falla, no rompemos la tabla
                }
            }

            refresh();
            setInterval(refresh, 3000);
        })();
    </script>
</x-app-layout>
