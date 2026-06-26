<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Traffic Filters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html,body{height:100%}
        .content{min-height:calc(100vh - 64px - 72px)}
        .multi-select{min-height:200px}
        .badge-count{font-size:.75rem}
        .sticky-bar{position:sticky;bottom:0;z-index:1030;border-top:1px solid var(--bs-border-color)}
        pre{white-space:pre-wrap}
    </style>
</head>
<body class="bg-body-tertiary">

<!-- Top bar -->
<nav class="navbar bg-body border-bottom" style="height:64px">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold">Cloaking & Filters</a>
        <div class="d-flex align-items-center gap-2">
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="tg_cloaking">
                <label class="form-check-label" for="tg_cloaking">Cloaking</label>
            </div>
            <a class="btn btn-sm btn-outline-secondary" href="/dev/login" title="Quick dev login">Dev Login</a>
            <button class="btn btn-sm btn-outline-secondary" id="btnTheme">Theme</button>
        </div>
    </div>
</nav>

<main class="content container py-4">

    <!-- Flow -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">Flow</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Domain (host)</label>
                    <input id="f_domain" class="form-control" value="{{ $defaultDomain }}" placeholder="router.local">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input id="f_name" class="form-control" value="My Flow">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Offer Page URL</label>
                    <input id="f_offer" class="form-control" value="https://example.com/offer">
                </div>
                <div class="col-md-6">
                    <label class="form-label">White Page URL</label>
                    <input id="f_white" class="form-control" value="https://example.com/white">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select id="f_status" class="form-select">
                        <option value="active" selected>active</option>
                        <option value="paused">paused</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Max Clicks / IP / Day</label>
                    <input id="f_cap" class="form-control" type="number" min="1" value="5">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Auth</label>
                    <input class="form-control" value="Session (Sanctum stateful). No token needed." disabled>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2 align-items-center">
                <button class="btn btn-primary" id="saveFlow">Create / Update Flow</button>
                <span id="flowStatus" class="text-secondary small"></span>
            </div>
        </div>
    </div>

    <!-- Limits & protection switches -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">Limits & Protection</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Clicks from one IP per day</label>
                    <div class="input-group">
                        <input id="limit_ip_day" class="form-control" type="number" value="100" min="0">
                        <span class="input-group-text">Clicks</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Clicks before filtering</label>
                    <div class="input-group">
                        <input id="limit_before_filter" class="form-control" type="number" value="100" min="0">
                        <span class="input-group-text">Clicks</span>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-12 col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="tg_black_ip">
                        <label class="form-check-label" for="tg_black_ip">Black IP</label>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="tg_vpn">
                        <label class="form-check-label" for="tg_vpn">Block VPN / Proxy</label>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="tg_no_ref">
                        <label class="form-check-label" for="tg_no_ref">Block without Referrer</label>
                    </div>
                </div>
            </div>
            <div class="text-secondary small mt-2">These switches map to rule flags (<code>block_vpn_proxy</code>, <code>require_referrer</code>).</div>
        </div>
    </div>

    <!-- Rule -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="card-title mb-3">Rule</h5>
            <div class="row g-3 mb-2">
                <div class="col-md-3">
                    <label class="form-label">Priority</label>
                    <input id="r_priority" class="form-control" type="number" value="10" min="1">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Action for matches</label>
                    <select id="r_action" class="form-select">
                        <option value="redirect" selected>redirect (to Action URL or Flow Offer)</option>
                        <option value="white_page">white_page</option>
                        <option value="block">block (403)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Action URL (if redirect)</label>
                    <input id="r_action_url" class="form-control" placeholder="https://example.com/special">
                </div>
            </div>

            <!-- Accordion filters -->
            <div class="accordion" id="filtersAccordion"></div>

            <div class="mt-3 d-flex gap-2 align-items-center">
                <button class="btn btn-success" id="addRule">Add Rule</button>
                <button class="btn btn-outline-dark" id="addCatchAll">Add Catch-all White Page (priority 9999)</button>
                <span id="ruleStatus" class="text-secondary small"></span>
            </div>
        </div>
    </div>

    <!-- Tester -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Test</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Simulated Country (optional)</label>
                    <input id="t_country" class="form-control" placeholder="MA, US, FR">
                </div>
                <div class="col-md-6">
                    <label class="form-label">User-Agent override (optional)</label>
                    <input id="t_ua" class="form-control" placeholder="Paste iPhone / Windows UA">
                </div>
            </div>
            <div class="mt-3 d-flex gap-2 align-items-center">
                <button class="btn btn-primary" id="testGo">Test Redirect</button>
                <button class="btn btn-outline-secondary" id="testPeek">Peek (don’t navigate)</button>
                <span id="testStatus" class="text-secondary small"></span>
            </div>
            <div class="mt-3">
                <label class="form-label">Debug</label>
                <pre id="log" class="bg-dark text-light p-3 rounded" style="max-height:320px;overflow:auto"></pre>
            </div>
        </div>
    </div>

</main>

<!-- Sticky bottom -->
<div class="sticky-bar bg-body">
    <div class="container py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-secondary">Tip: to block only Morocco → Countries mode = Blocked, select Morocco (MA), Action = block, Priority 10. Then add a catch-all.</small>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" id="btnReset">Reset</button>
            <button class="btn btn-success" id="btnShowCfg">Show JSON</button>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="jsonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Current Configuration (JSON)</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <pre id="output" class="bg-dark text-light p-3 rounded"></pre>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary" id="btnCopy">Copy</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const apiBase = @json($apiBase);

    // ---- STATEFUL SANCTUM HELPERS (session + CSRF) ----
    async function ensureCsrfCookie(){
        await fetch('/sanctum/csrf-cookie', { credentials: 'include' });
    }
    function getCookie(name){
        return document.cookie.split('; ').find(c=>c.startsWith(name+'='))?.split('=')[1] || '';
    }
    async function apiJson(method, url, bodyObj){
        await ensureCsrfCookie();
        const xsrf = decodeURIComponent(getCookie('XSRF-TOKEN'));
        const res = await fetch(url, {
            method,
            credentials: 'include',
            headers: {
                'Content-Type':'application/json',
                'X-XSRF-TOKEN': xsrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: bodyObj ? JSON.stringify(bodyObj) : undefined
        });
        const raw = await res.text(); let json=null; try{ json=JSON.parse(raw) }catch{}
        return { res, data: json ?? raw };
    }

    // ---- Demo data ----
    const DATA = {
        countries: [
            ["MA","Morocco"],["DZ","Algeria"],["TN","Tunisia"],["EG","Egypt"],
            ["FR","France"],["ES","Spain"],["IT","Italy"],["DE","Germany"],
            ["GB","United Kingdom"],["US","United States"],["CA","Canada"],["BR","Brazil"],
            ["IN","India"],["TR","Türkiye"],["SA","Saudi Arabia"],["AE","United Arab Emirates"]
        ],
        devices: ["mobile","desktop"],
        os: ["Windows","Mac","Android","iOS","Linux","ChromeOS"],
        browsers: ["Chrome","Safari","Firefox","Edge","Opera","Samsung Internet","Brave","Other"],
        languages: ["Arabic","French","English","Spanish","German","Italian","Portuguese","Turkish"], // UI only
        timezones: ["UTC-08:00","UTC-05:00","UTC±00:00","UTC+01:00","UTC+02:00","UTC+03:00","UTC+05:30","UTC+08:00"], // UI only
        connection: ["WiFi","4G","5G","Ethernet","Satellite","Unknown"] // UI only
    };
    const FILTERS = [
        { id:"countries", label:"Countries", type:"country" },
        { id:"devices", label:"Devices" },
        { id:"os", label:"Operating Systems" },
        { id:"browsers", label:"Browsers" },
        { id:"languages", label:"Languages (UI only)" },
        { id:"timezones", label:"Time Zones (UI only)" },
        { id:"connection", label:"Connection Type (UI only)" }
    ];

    // Elements
    const f_domain = document.getElementById('f_domain');
    const f_name   = document.getElementById('f_name');
    const f_offer  = document.getElementById('f_offer');
    const f_white  = document.getElementById('f_white');
    const f_status = document.getElementById('f_status');
    const f_cap    = document.getElementById('f_cap');
    const flowStatus = document.getElementById('flowStatus');

    const r_priority = document.getElementById('r_priority');
    const r_action = document.getElementById('r_action');
    const r_action_url = document.getElementById('r_action_url');
    const ruleStatus = document.getElementById('ruleStatus');

    const t_country = document.getElementById('t_country');
    const t_ua = document.getElementById('t_ua');
    const testStatus = document.getElementById('testStatus');
    const logEl = document.getElementById('log');

    let flowId = null;

    // Build accordion
    const acc = document.getElementById('filtersAccordion');
    acc.innerHTML = FILTERS.map((f, i) => sectionHTML(f, i===0)).join('');
    FILTERS.forEach(f => populateSelect(f.id, DATA[f.id]));

    function sectionHTML(f, expanded){
        const hid=`head_${f.id}`, cid=`collapse_${f.id}`;
        return `
      <div class="accordion-item border-0 shadow-sm mb-2">
        <h2 class="accordion-header" id="${hid}">
          <button class="accordion-button ${expanded?'':'collapsed'}" type="button" data-bs-toggle="collapse" data-bs-target="#${cid}" aria-expanded="${expanded}">
            <div class="d-flex w-100 justify-content-between">
              <span class="fw-semibold">${f.label}</span>
              <span class="badge text-bg-secondary badge-count" id="count_${f.id}">0 selected</span>
            </div>
          </button>
        </h2>
        <div id="${cid}" class="accordion-collapse collapse ${expanded?'show':''}">
          <div class="accordion-body">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-2">
              <div class="btn-group btn-group-sm" role="group" data-target="${f.id}">
                <button type="button" class="btn btn-outline-success active" data-mode="allow">Allowed</button>
                <button type="button" class="btn btn-outline-danger" data-mode="block">Blocked</button>
              </div>
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-primary" data-select-all="${f.id}">Select all</button>
                <button class="btn btn-sm btn-outline-secondary" data-clear="${f.id}">Clear</button>
              </div>
            </div>
            <select id="${f.id}" class="form-select multi-select" multiple size="9"></select>
          </div>
        </div>
      </div>`;
    }

    function populateSelect(id, arr){
        const sel = document.getElementById(id);
        sel.innerHTML = (id==='countries'
                ? arr.map(([code,name])=>`<option value="${code}">${name} (${code})</option>`).join('')
                : arr.map(v=>`<option value="${v}">${v}</option>`).join('')
        );
        updateCount(id);
        sel.addEventListener('change', ()=>updateCount(id));
    }
    function updateCount(id){
        const sel=document.getElementById(id);
        const n=[...sel.options].filter(o=>o.selected).length;
        document.getElementById(`count_${id}`).textContent = `${n} selected`;
    }

    // Mode toggle
    document.querySelectorAll('.btn-group').forEach(group=>{
        group.addEventListener('click', e=>{
            const btn=e.target.closest('button'); if(!btn) return;
            group.querySelectorAll('button').forEach(b=>b.classList.remove('active'));
            btn.classList.add('active');
            if (group.dataset.target==='countries' && btn.dataset.mode==='block') r_action.value='block'; // UX helper
        });
    });

    // Select all / Clear
    document.querySelectorAll('[data-select-all]').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            const id=btn.dataset.selectAll;
            [...document.getElementById(id).options].forEach(o=>o.selected=true);
            updateCount(id);
        });
    });
    document.querySelectorAll('[data-clear]').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            const id=btn.dataset.clear;
            [...document.getElementById(id).options].forEach(o=>o.selected=false);
            updateCount(id);
        });
    });

    // Utils
    function vals(id){ return [...document.getElementById(id).options].filter(o=>o.selected).map(o=>o.value); }
    function modeOf(id){ return document.querySelector(`.btn-group[data-target="${id}"] .active`).dataset.mode; }
    function log(x){ logEl.textContent += (typeof x==='string'? x : JSON.stringify(x,null,2)) + "\\n"; }
    function clearLog(){ logEl.textContent=''; }
    function set(el,txt,cls){ el.textContent = txt; el.className = 'text-'+(cls||'secondary')+' small'; }

    // Save / Update Flow
    document.getElementById('saveFlow').addEventListener('click', async ()=>{
        set(flowStatus,'Saving...','warning'); clearLog();
        const payload = {
            name: f_name.value.trim(),
            domain: f_domain.value.trim(),
            offer_page_url: f_offer.value.trim(),
            white_page_url: f_white.value.trim(),
            status: f_status.value,
            max_clicks_per_ip_per_day: f_cap.value ? Number(f_cap.value) : null
        };

        // Try to find existing (requires session)
        let existing=null;
        try{
            const {res,data} = await apiJson('GET', apiBase+'/flows');
            if (res.ok && data?.data) existing = data.data.find(x => x.domain===payload.domain);
        }catch{}

        let result;
        if (existing) {
            result = await apiJson('PUT', apiBase+'/flows/'+existing.id, payload);
        } else {
            result = await apiJson('POST', apiBase+'/flows', payload);
            // if duplicate domain (422), try PUT
            if (!result.res.ok && result.res.status===422) {
                try{
                    const {res:res2,data:list2} = await apiJson('GET', apiBase+'/flows');
                    const found = list2?.data?.find(x => x.domain===payload.domain);
                    if (res2.ok && found) result = await apiJson('PUT', apiBase+'/flows/'+found.id, payload);
                }catch{}
            }
        }

        log({flowResponse:{status:result.res.status, body:result.data}});
        if (result.res.ok) {
            flowId = result.data?.id ?? existing?.id ?? null;
            set(flowStatus, `Flow saved (id=${flowId})`, 'success');
        } else {
            set(flowStatus, 'Failed to save flow', 'danger');
        }
    });

    // Add rule
    async function addRulePayload(payload){
        if (!flowId){ set(ruleStatus,'Save the flow first.','danger'); return; }
        set(ruleStatus,'Saving rule...','warning'); clearLog();
        const r = await apiJson('POST', `${apiBase}/flows/${flowId}/rules`, payload);
        log({ruleResponse:{status:r.res.status, body:r.data}});
        if (r.res.ok && r.data && r.data.id) set(ruleStatus, `Rule saved (id=${r.data.id})`, 'success');
        else set(ruleStatus, `Failed to save rule (${r.res.status})`, 'danger');
    }

    document.getElementById('addRule').addEventListener('click', async ()=>{
        const payload = {
            priority: Number(r_priority.value || 10),
            action_type: r_action.value,
            action_url: r_action.value === 'redirect' ? (r_action_url.value.trim() || null) : null,
            countries: vals('countries'),
            devices: vals('devices'),
            operating_systems: vals('os'),
            browsers: vals('browsers'),
            require_referrer: document.getElementById('tg_no_ref').checked,
            block_vpn_proxy: document.getElementById('tg_vpn').checked,
            enabled: true
        };
        await addRulePayload(payload);
    });

    document.getElementById('addCatchAll').addEventListener('click', async ()=>{
        await addRulePayload({ priority: 9999, action_type: 'white_page', enabled: true });
    });

    // Tester
    async function test(manual=false){
        if (!f_domain.value.trim()){ set(testStatus,'Set Flow domain.','danger'); return; }
        const url = `${apiBase}/click?h=${encodeURIComponent(f_domain.value.trim())}`;
        const headers = {};
        if (t_country.value.trim()) headers['x-country'] = t_country.value.trim().toUpperCase();
        if (t_ua.value.trim()) headers['User-Agent'] = t_ua.value.trim();

        clearLog(); set(testStatus,'Calling /api/click ...','warning');
        log({testRequest:{url,headers}});
        const res = await fetch(url,{method:'GET',headers,redirect:'manual',credentials:'include'});
        const loc = res.headers.get('Location'); const body = await res.text().catch(()=> '');
        log({testResponse:{status:res.status, location:loc, body}});
        if (res.status===302 && loc){ set(testStatus,'Decision: REDIRECT → '+loc,'success'); if(!manual) location=loc; return; }
        if (res.status===403){ set(testStatus,'Decision: BLOCK (403)','danger'); return; }
        set(testStatus,'Unexpected response (see debug).','secondary');
    }
    document.getElementById('testGo').addEventListener('click', ()=>test(false));
    document.getElementById('testPeek').addEventListener('click', ()=>test(true));

    // Modal + copy + reset + theme
    const jsonModal = new bootstrap.Modal('#jsonModal');
    document.getElementById('btnShowCfg').addEventListener('click',()=>{
        const cfg = currentConfig();
        document.getElementById('output').textContent = JSON.stringify(cfg,null,2);
        jsonModal.show();
    });
    document.getElementById('btnCopy').addEventListener('click', async ()=>{
        try { await navigator.clipboard.writeText(document.getElementById('output').textContent); } catch {}
    });
    document.getElementById('btnReset').addEventListener('click', resetAll);
    document.getElementById('btnTheme').addEventListener('click', ()=>{
        const html=document.documentElement; html.setAttribute('data-bs-theme', html.getAttribute('data-bs-theme')==='dark'?'light':'dark');
    });

    function currentConfig(){
        return {
            flow:{
                domain:f_domain.value.trim(), name:f_name.value.trim(),
                offer:f_offer.value.trim(), white:f_white.value.trim(),
                status:f_status.value, cap:Number(f_cap.value||0)
            },
            toggles:{
                cloaking: document.getElementById('tg_cloaking').checked,
                black_ip: document.getElementById('tg_black_ip').checked,
                block_vpn_proxy: document.getElementById('tg_vpn').checked,
                block_without_referrer: document.getElementById('tg_no_ref').checked
            },
            limits:{
                per_ip_per_day:Number(document.getElementById('limit_ip_day').value||0),
                clicks_before_filtering:Number(document.getElementById('limit_before_filter').value||0)
            },
            filters:{
                countries:{ mode: modeOf('countries'), values: vals('countries') },
                devices:{ mode: modeOf('devices'), values: vals('devices') },
                os:{ mode: modeOf('os'), values: vals('os') },
                browsers:{ mode: modeOf('browsers'), values: vals('browsers') },
                languages:{ mode: modeOf('languages'), values: vals('languages') },       // UI only
                timezones:{ mode: modeOf('timezones'), values: vals('timezones') },       // UI only
                connection:{ mode: modeOf('connection'), values: vals('connection') }     // UI only
            }
        };
    }
    function modeOf(id){ return document.querySelector(`.btn-group[data-target="${id}"] .active`).dataset.mode; }
    function resetAll(){
        document.querySelectorAll('input[type="checkbox"]').forEach(cb=>cb.checked=false);
        document.getElementById('limit_ip_day').value=100;
        document.getElementById('limit_before_filter').value=100;
        ['countries','devices','os','browsers','languages','timezones','connection'].forEach(id=>{
            [...document.getElementById(id).options].forEach(o=>o.selected=false);
            updateCount(id);
            const group=document.querySelector(`.btn-group[data-target="${id}"]`);
            group.querySelectorAll('button').forEach(b=>b.classList.remove('active'));
            group.querySelector('[data-mode="allow"]').classList.add('active');
        });
        window.scrollTo({top:0,behavior:'smooth'});
    }
</script>
</body>
</html>
