<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Click Tester</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- If you have Tailwind compiled, include it; otherwise plain CSS is fine --}}
    <style>
        body { font-family: system-ui, sans-serif; background: #f9fafb; color:#111827; }
        .card { max-width: 720px; margin: 40px auto; background:#fff; border-radius:16px; padding:20px; box-shadow: 0 6px 24px rgba(17,24,39,.06); }
        label { display:block; font-size:14px; color:#4b5563; margin-bottom:6px; }
        input, select { width:100%; padding:10px 12px; border:1px solid #e5e7eb; border-radius:12px; }
        .row { display:grid; grid-template-columns: 1fr 1fr; gap:16px; }
        .btn { display:inline-block; background:#4f46e5; color:#fff; padding:10px 14px; border-radius:12px; border:0; cursor:pointer; }
        .btn.secondary { background:#111827; }
        .muted { color:#6b7280; font-size:13px; }
        .log { background:#f3f4f6; border-radius:12px; padding:10px 12px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size:12px; white-space:pre-wrap; }
        .help { font-size:13px; color:#374151; }
        .status { margin-top:10px; }
        .status.ok { color:#059669; }
        .status.warn { color:#b45309; }
        .status.err { color:#dc2626; }
    </style>
</head>
<body>
<div class="card">
    <h1 style="margin:0 0 8px 0;">HTML Click Tester</h1>
    <p class="muted">Simulate a visitor and see where the system sends them (offer / white page / block).</p>

    <div class="row" style="margin-top:16px;">
        <div>
            <label>Flow Domain (host)</label>
            <input id="host" value="{{ $defaultHost }}">
            <div class="help">This must match a Flow’s <b>domain</b> in your DB.</div>
        </div>
        <div>
            <label>Simulated Country (optional)</label>
            <input id="country" placeholder="MA, US, FR ...">
            <div class="help">Leave empty to use your real country via GeoIP.</div>
        </div>
    </div>

    <div style="margin-top:16px;">
        <label>User-Agent override (optional)</label>
        <input id="ua" placeholder="Leave blank to use your browser UA">
        <div class="help">You can paste a mobile UA to test device rules (e.g., iPhone).</div>
    </div>

    <div style="margin-top:16px; display:flex; gap:12px;">
        <button class="btn" id="go">Test Redirect</button>
        <button class="btn secondary" id="peek">Peek (don’t redirect)</button>
    </div>

    <div id="status" class="status"></div>

    <div style="margin-top:16px;">
        <label>Debug Log</label>
        <div id="log" class="log"></div>
    </div>
</div>

<script>
    (() => {
        const apiUrl = @json($apiUrl);
        const hostInput = document.getElementById('host');
        const countryInput = document.getElementById('country');
        const uaInput = document.getElementById('ua');
        const goBtn = document.getElementById('go');
        const peekBtn = document.getElementById('peek');
        const logEl = document.getElementById('log');
        const statusEl = document.getElementById('status');

        function log(msg) {
            logEl.textContent += (typeof msg === 'string' ? msg : JSON.stringify(msg, null, 2)) + "\n";
        }
        function clearLog() { logEl.textContent = ''; }
        function setStatus(text, cls) {
            statusEl.textContent = text;
            statusEl.className = 'status ' + (cls || '');
        }

        async function callClick(manualRedirect) {
            clearLog();
            setStatus('Calling API...', 'warn');

            const host = hostInput.value.trim();
            if (!host) { setStatus('Host (Flow domain) is required', 'err'); return; }

            const url = apiUrl + '?h=' + encodeURIComponent(host);

            const headers = {};
            // Optional simulated country header for dev/testing:
            const country = countryInput.value.trim();
            if (country) headers['x-country'] = country.toUpperCase();

            // Optional UA override:
            const ua = uaInput.value.trim();
            if (ua) headers['User-Agent'] = ua;

            log({ request: { url, headers } });

            // We want to see the 302 response and Location header, so prevent auto-follow.
            const res = await fetch(url, { method: 'GET', headers, redirect: 'manual' });

            const location = res.headers.get('Location');
            log({ response: { status: res.status, redirected: res.redirected, location } });

            if (res.status === 302 && location) {
                setStatus('Decision: REDIRECT → ' + location, 'ok');
                if (!manualRedirect) window.location = location; // follow to offer/white page
                return;
            }
            if (res.status === 403) {
                setStatus('Decision: BLOCK (403)', 'err');
                const text = await res.text().catch(() => '');
                if (text) log({ body: text });
                return;
            }

            // Some servers might auto-follow or return HTML directly (rare here)
            const text = await res.text().catch(() => '');
            setStatus('Unexpected response (see log).', 'warn');
            if (text) log({ body: text });
        }

        goBtn.addEventListener('click', () => callClick(false));
        peekBtn.addEventListener('click', () => callClick(true));
    })();
</script>
</body>
</html>
