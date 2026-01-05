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

        .overlay {
            position:fixed;
            left:12px;
            bottom:12px;
            color:#fff;
            font: 12px/1.2 Arial, sans-serif;
            opacity:0.35;
            user-select:none;
        }

        .mini-controls{
            position:fixed;
            right:14px;
            bottom:14px;
            display:flex;
            gap:10px;
            z-index:9999;
            user-select:none;
        }
        .mini-btn{
            appearance:none;
            border:1px solid rgba(255,255,255,.18);
            background: rgba(20,20,20,.55);
            color:#fff;
            font: 12px/1 Arial, sans-serif;
            padding:10px 12px;
            border-radius:12px;
            cursor:pointer;
            backdrop-filter: blur(10px);
        }
        .mini-btn:hover{ background: rgba(20,20,20,.72); }
        .mini-btn:active{ transform: translateY(1px); }
        .mini-btn .dot{
            display:inline-block;
            width:8px; height:8px;
            border-radius:999px;
            margin-right:8px;
            vertical-align:middle;
            background:#9aa3b2;
        }
        .mini-btn.on .dot{ background:#22c55e; }
    </style>
</head>
<body>
<div class="stage">
    <!-- ✅ SOLO el activo con autoplay -->
    <video id="v1" class="on" autoplay muted playsinline preload="auto"></video>

    <!-- ✅ standby SIN autoplay para evitar audio duplicado -->
    <video id="v2" class="off" muted playsinline preload="auto"></video>
</div>

<div class="overlay" id="meta"></div>

<div class="mini-controls">
    <button id="btnAudio" class="mini-btn" type="button">
        <span class="dot"></span>Audio
    </button>

    <button id="btnFs" class="mini-btn" type="button">
        Pantalla completa
    </button>
</div>

<script>
(function () {
    const code = @json($code);

    const playlistUrl  = `/api/playlist/${code}`;
    const heartbeatUrl = `/api/heartbeat/${code}`;

    const v1 = document.getElementById('v1');
    const v2 = document.getElementById('v2');
    const meta = document.getElementById('meta');

    const stage = document.querySelector('.stage');
    const btnAudio = document.getElementById('btnAudio');
    const btnFs = document.getElementById('btnFs');

    let active = v1;
    let standby = v2;

    let playlist = [];
    let idx = 0;
    let playlistVersion = 0;

    let switching = false;
    let lastSwitchAt = 0;

    const LS_KEY = `pantallas_tv_playlist_${code}`;

    // ✅ Audio: por defecto apagado
    let audioEnabled = false;

    function setMeta(t) { meta.textContent = t || ''; }
    function safeJsonParse(str){ try { return JSON.parse(str); } catch(e){ return null; } }
    function getCurrentItem(){ return playlist.length ? (playlist[idx] || null) : null; }
    function nextIndex(){ return playlist.length ? ((idx + 1) % playlist.length) : 0; }

    // ✅ Solo el activo puede tener audio. Standby SIEMPRE mute.
    function applyAudioState() {
        active.muted = !audioEnabled;
        standby.muted = true; // <- clave para evitar duplicación

        if (audioEnabled) {
            active.volume = 1;
        }

        btnAudio.classList.toggle('on', audioEnabled);
    }

    btnAudio.addEventListener('click', () => {
        audioEnabled = !audioEnabled;
        applyAudioState();

        // gesto del usuario => reintenta play del activo
        try {
            const p = active.play();
            if (p && typeof p.catch === 'function') p.catch(() => {});
        } catch (e) {}
    });

    function requestFs() {
        const el = stage;
        if (el.requestFullscreen) return el.requestFullscreen();
        if (el.webkitRequestFullscreen) return el.webkitRequestFullscreen();
        if (active.requestFullscreen) return active.requestFullscreen();
        if (active.webkitEnterFullscreen) return active.webkitEnterFullscreen();
    }

    btnFs.addEventListener('click', () => {
        try { requestFs(); } catch (e) {}
    });

    applyAudioState();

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

    async function fetchPlaylist() {
        try {
            const res = await fetch(playlistUrl, { cache: 'no-store' });
            if (!res.ok) throw new Error('playlist fetch failed');
            const data = await res.json();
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
        applyAudioState();
    }

    function preload(i) {
        if (playlist.length < 2) return;

        const item = playlist[i];
        if (!item) return;

        // ✅ precarga SIN play. Además lo dejamos pausado.
        setVideoSource(standby, item.url);
        standby.pause();
        standby.currentTime = 0;

        applyAudioState(); // standby vuelve a mute sí o sí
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

        // ✅ por si el standby estaba “medio corriendo”
        standby.pause();

        active.classList.remove('on'); active.classList.add('off');
        standby.classList.remove('off'); standby.classList.add('on');

        const tmp = active;
        active = standby;
        standby = tmp;

        applyAudioState();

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

    setInterval(() => {
        const current = getCurrentItem();
        sendHeartbeat({ video_id: current?.id ?? null, state: 'alive' });
    }, 30000);

    setInterval(fetchPlaylist, 60000);

    const cached = loadPlaylistCache();
    if (cached) applyPlaylist(cached, 'offline cache');
    fetchPlaylist();
})();
</script>
</body>
</html>
