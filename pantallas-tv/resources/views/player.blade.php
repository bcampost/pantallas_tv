<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PantallasTV</title>
    <style>
        html, body { margin:0; padding:0; height:100%; background:#000; overflow:hidden; }
        .stage { position:relative; width:100%; height:100%; background:#000; }
        video { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; background:#000; }
        .on { z-index:2; }
        .off { z-index:1; }
        .overlay { position:fixed; left:12px; bottom:12px; color:#fff; font: 12px/1.2 Arial, sans-serif; opacity:0.35; user-select:none; }
    </style>
</head>
<body>
<div class="stage">
    <video id="v1" class="on" autoplay muted playsinline preload="auto"></video>
    <video id="v2" class="off" autoplay muted playsinline preload="auto"></video>
</div>
<div class="overlay" id="meta"></div>

<script>
(function () {
    const code = @json($code);

    const playlistUrl  = `/api/playlist/${code}`;
    const heartbeatUrl = `/api/heartbeat/${code}`;

    const v1 = document.getElementById('v1');
    const v2 = document.getElementById('v2');
    const meta = document.getElementById('meta');

    let active = v1;
    let standby = v2;

    let playlist = [];
    let idx = 0;
    let playlistVersion = 0;

    let switching = false;
    let lastSwitchAt = 0;

    const LS_KEY = `pantallas_tv_playlist_${code}`;
    const RV_KEY = `pantallas_tv_reload_${code}`;

    function setMeta(t) { meta.textContent = t || ''; }
    function safeJsonParse(str){ try { return JSON.parse(str); } catch(e){ return null; } }
    function getCurrentItem(){ return playlist.length ? (playlist[idx] || null) : null; }
    function nextIndex(){ return playlist.length ? ((idx + 1) % playlist.length) : 0; }

    async function sendHeartbeat(payload) {
        try {
            await fetch(heartbeatUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
                cache: 'no-store',
            });
        } catch (e) {}
    }

    function savePlaylistCache(data) {
        try {
            localStorage.setItem(LS_KEY, JSON.stringify({
                playlistVersion: data.playlist_version || 1,
                branch: data.branch || null,
                videos: data.videos || [],
                cachedAt: Date.now(),
            }));
        } catch (e) {}
    }

    function loadPlaylistCache() {
        const raw = localStorage.getItem(LS_KEY);
        const cached = safeJsonParse(raw);
        if (!cached || !Array.isArray(cached.videos)) return null;

        return {
            playlist_version: cached.playlistVersion || 1,
            branch: cached.branch || null,
            videos: cached.videos || [],
            cachedAt: cached.cachedAt || null,
        };
    }

    function applyPlaylist(data, sourceLabel) {
        playlist = (data.videos || []).slice().sort((a,b) => (a.order ?? 0) - (b.order ?? 0));
        playlistVersion = data.playlist_version || playlistVersion || 1;

        const branchName = data.branch?.name || '';
        const tag = sourceLabel ? ` • ${sourceLabel}` : '';
        setMeta(`${branchName} • ${playlist.length} video(s) • v${playlistVersion}${tag}`);

        if (!playlist.length) {
            active.removeAttribute('src'); active.load();
            standby.removeAttribute('src'); standby.load();
            return;
        }

        if (idx >= playlist.length) idx = 0;

        // si solo hay 1 video, no usamos swap
        if (playlist.length === 1) {
            standby.removeAttribute('src'); standby.load();
            active.loop = true;
            playIndex(0, true);
            return;
        }

        active.loop = false;

        if (!active.src) {
            playIndex(0, true);
        } else {
            preload(nextIndex());
        }
    }

    function handleReloadVersion(incoming) {
        const incomingRv = Number(incoming || 1);
        const lastRv = Number(localStorage.getItem(RV_KEY) || 0);

        // primera vez: guarda y no recarga
        if (!lastRv) {
            localStorage.setItem(RV_KEY, String(incomingRv));
            return;
        }

        // si subió: recarga
        if (incomingRv > lastRv) {
            localStorage.setItem(RV_KEY, String(incomingRv));
            location.reload();
        }
    }

    async function fetchPlaylist() {
        try {
            const res = await fetch(playlistUrl, { cache: 'no-store' });
            if (!res.ok) throw new Error('playlist fetch failed');

            const data = await res.json();

            // ✅ fuerza recarga si cambió
            handleReloadVersion(data.reload_version);

            savePlaylistCache(data);

            if ((data.playlist_version || 1) !== playlistVersion) {
                applyPlaylist(data, 'online');
            } else {
                const branchName = data.branch?.name || '';
                setMeta(`${branchName} • ${playlist.length} video(s) • v${playlistVersion}`);
            }
        } catch (e) {
            const cached = loadPlaylistCache();
            if (cached && playlist.length === 0) applyPlaylist(cached, 'offline cache');
            else if (!cached) setMeta('Sin conexión / playlist no disponible');
        }
    }

    function setVideoSource(videoEl, url) {
        if (videoEl.src === url) return;
        videoEl.src = url;
        videoEl.load();
    }

    function playIndex(i, immediateHeartbeat = false) {
        if (!playlist.length) return;

        idx = (i + playlist.length) % playlist.length;
        const item = playlist[idx];

        setVideoSource(active, item.url);

        const p = active.play();
        if (p && typeof p.catch === 'function') p.catch(() => {});

        if (immediateHeartbeat) {
            sendHeartbeat({ video_id: item.id, state: 'playing' });
        }

        preload(nextIndex());
        bindActiveEvents();
    }

    function preload(i) {
        if (playlist.length < 2) return;

        const item = playlist[i];
        if (!item) return;

        // precarga segura: NO play
        setVideoSource(standby, item.url);
    }

    function bindActiveEvents() {
        active.onended = () => {
            if (playlist.length === 1) return;

            sendHeartbeat({ video_id: getCurrentItem()?.id ?? null, state: 'ended' });
            idx = nextIndex();
            safeSwap();
        };

        active.onerror = () => {
            sendHeartbeat({ video_id: getCurrentItem()?.id ?? null, state: 'error', error: 'video_error' });

            if (playlist.length === 1) {
                setTimeout(() => playIndex(0, false), 1500);
                return;
            }

            idx = nextIndex();
            setTimeout(() => safeSwap(), 1500);
        };
    }

    function safeSwap() {
        const now = Date.now();
        if (switching) return;
        if (now - lastSwitchAt < 800) return;

        switching = true;
        lastSwitchAt = now;

        active.classList.remove('on'); active.classList.add('off');
        standby.classList.remove('off'); standby.classList.add('on');

        const tmp = active;
        active = standby;
        standby = tmp;

        const item = getCurrentItem();
        if (item) {
            const p = active.play();
            if (p && typeof p.catch === 'function') p.catch(() => {});
            sendHeartbeat({ video_id: item.id, state: 'playing' });
        }

        preload(nextIndex());
        bindActiveEvents();

        setTimeout(() => { switching = false; }, 300);
    }

    // Heartbeat alive cada 30s
    setInterval(() => {
        const current = getCurrentItem();
        sendHeartbeat({ video_id: current?.id ?? null, state: 'alive' });
    }, 30000);

    // Playlist cada 60s (incluye chequeo reload_version)
    setInterval(fetchPlaylist, 60000);

    // Arranque
    const cached = loadPlaylistCache();
    if (cached) applyPlaylist(cached, 'offline cache');
    fetchPlaylist();
})();
</script>
</body>
</html>
