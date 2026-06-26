<?php
/**
 * Cloaking Probe (PHP → Go /v1/decision)
 * - Collects visitor signals
 * - Sends compact JSON to Go
 * - Redirects instantly to offer/white
 *
 * Set DECISION_URL_* and FLOW_KEY below.
 */

//////////////////////////////////////////////////////////////
// 1) CONFIG
//////////////////////////////////////////////////////////////
const DECISION_URL_PRIMARY   = 'https://still-waters-61574.herokuapp.com/v1/decision';
const DECISION_URL_SECONDARY = ''; // optional: e.g. 'https://backup-app.yourdomain.com/v1/decision'
const FLOW_KEY               = '6f324662e2351e8216f49771355070dabb71bd9d6f063efe7f9038e3947ae687'; // flows.secret from your DB

// Tight but practical timeouts (shared hosts to Heroku)
const CONNECT_TIMEOUT_MS = 700;   // TCP connect
const TOTAL_TIMEOUT_MS   = 2000;  // whole HTTPS exchange

// Debug mode: add ?debug=1 to see JSON instead of redirect
$DEBUG = isset($_GET['debug']) && $_GET['debug'] === '1';


//////////////////////////////////////////////////////////////
// 2) HELPERS
//////////////////////////////////////////////////////////////
function client_ip(): string {
    $candidates = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_REAL_IP',
        'HTTP_X_FORWARDED_FOR', // may contain a list
        'HTTP_CLIENT_IP',
        'HTTP_FORWARDED',
        'REMOTE_ADDR',
    ];
    foreach ($candidates as $h) {
        if (!empty($_SERVER[$h])) {
            $val = trim($_SERVER[$h]);
            if ($h === 'HTTP_X_FORWARDED_FOR') {
                foreach (explode(',', $val) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                        return $ip;
                    }
                }
            } else {
                if (filter_var($val, FILTER_VALIDATE_IP)) return $val;
            }
        }
    }
    return '0.0.0.0';
}

function ref_domain(): array {
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    if ($ref === '') return [false, '', $ref];
    $parts = @parse_url($ref);
    $host  = strtolower(preg_replace('/^www\./i', '', ($parts['host'] ?? '')));
    return [true, $host, $ref];
}

function utm_pick(array $src): array {
    $keys = ['utm_source','utm_medium','utm_campaign','utm_term','utm_content','gclid','fbclid'];
    $out = [];
    foreach ($keys as $k) if (isset($src[$k])) $out[$k] = $src[$k];
    return $out;
}

function json_post(string $url, array $payload): array {
    $ch   = curl_init($url);
    $body = json_encode($payload, JSON_UNESCAPED_SLASHES);

    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST       => 'POST',
        CURLOPT_POSTFIELDS          => $body,
        CURLOPT_HTTPHEADER          => [
            'Content-Type: application/json',
            'X-Probe-Version: 1'
        ],
        CURLOPT_RETURNTRANSFER      => true,
        CURLOPT_CONNECTTIMEOUT_MS   => CONNECT_TIMEOUT_MS,
        CURLOPT_TIMEOUT_MS          => TOTAL_TIMEOUT_MS,
        CURLOPT_SSL_VERIFYPEER      => true,
        CURLOPT_SSL_VERIFYHOST      => 2,
        CURLOPT_IPRESOLVE           => CURL_IPRESOLVE_V4, // avoid flaky IPv6 paths
    ]);

    $resBody = curl_exec($ch);
    $err     = curl_error($ch);
    $code    = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($err || $code < 200 || $code >= 300 || !$resBody) {
        return ['ok'=>false, 'code'=>$code, 'error'=>$err ?: 'bad_http', 'body'=>null];
    }
    $json = json_decode($resBody, true);
    if (!is_array($json)) return ['ok'=>false, 'code'=>$code, 'error'=>'bad_json', 'body'=>null];
    return ['ok'=>true, 'code'=>$code, 'error'=>null, 'body'=>$json];
}

function fast_redirect(string $url, int $status = 302): never {
    header('Location: '.$url, true, $status);
    exit;
}


//////////////////////////////////////////////////////////////
// 3) COLLECT SIGNALS
//////////////////////////////////////////////////////////////
$ip   = client_ip();
$ua   = $_SERVER['HTTP_USER_AGENT']      ?? '';
$al   = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
[$refPresent, $refDomain, $refFull] = ref_domain();

// Optional timezone via JS (?tz=... or cookie)
$tz = '';
if (!empty($_GET['tz']))        $tz = substr($_GET['tz'], 0, 64);
elseif (!empty($_COOKIE['tz'])) $tz = substr($_COOKIE['tz'], 0, 64);

// Request context
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST']   ?? '';
$uri    = $_SERVER['REQUEST_URI'] ?? '';
$query  = $_SERVER['QUERY_STRING'] ?? '';
$utm    = utm_pick($_GET);

// Build payload
$payload = [
    'flow_key' => FLOW_KEY,
    'visitor'  => [
        'ip'               => $ip,
        'ua'               => substr($ua, 0, 512),
        'accept_language'  => substr($al, 0, 255),
        'timezone'         => $tz,
        'referrer_present' => $refPresent,
        'referrer_domain'  => $refDomain
    ],
    'request' => [
        'scheme' => $scheme,
        'host'   => $host,
        'uri'    => $uri,
        'query'  => $query,
        'utm'    => $utm
    ],
    'meta' => [
        'php_version' => PHP_VERSION,
        'sapi'        => PHP_SAPI
    ]
];


//////////////////////////////////////////////////////////////
// 4) CALL GO & ACT
//////////////////////////////////////////////////////////////
$res = json_post(DECISION_URL_PRIMARY, $payload);
if ((!$res['ok'] || empty($res['body'])) && DECISION_URL_SECONDARY !== '') {
    $res = json_post(DECISION_URL_SECONDARY, $payload);
}

if (!$res['ok'] || empty($res['body'])) {
    if ($DEBUG) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['decision'=>'white','reason'=>'upstream_unavailable','debug'=>$res], JSON_PRETTY_PRINT);
        exit;
    }
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><title></title>'; // safe white fallback
    exit;
}

$body     = $res['body'];
$decision = strtolower($body['decision'] ?? 'white');
$urls     = $body['urls'] ?? ['offer'=>'/','white'=>'/'];

$target = $urls['white'] ?? '/';
if ($decision === 'offer') $target = $urls['offer'] ?? '/';
if ($decision === 'block') $target = $urls['white'] ?? '/';

if ($DEBUG) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

fast_redirect($target, 302);



?>
<script>
try {
    var tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
    document.cookie = "tz=" + encodeURIComponent(tz) + "; path=/; max-age=7776000";
} catch(e) {}
</script>
<?php
