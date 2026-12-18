<?php
/**
 * FEPO – instalator grafic pentru cPanel (fără SSH).
 *
 * Nouă pași: 1 cerințe de server → 2 permisiuni pe directoare → 3 bază de date → 4 site și companie →
 * 5 cont de administrator → 6 e-mail (SMTP, opțional) → 7 securitate → 8 verificare finală → 9 blocare.
 * Pașii 1–7 sunt pe o singură pagină (un formular); pașii 8 și 9 rulează automat și apar pe pagina de rezultat.
 * După instalare se creează install.lock și instalatorul devine inaccesibil; fișierul install.php poate fi șters.
 */

declare(strict_types=1);

$ROOT = __DIR__;
const MIN_PHP = '8.3.0';
const REQUIRED_EXT = ['pdo_mysql', 'mbstring', 'openssl', 'sodium', 'zip', 'gd', 'fileinfo', 'ctype', 'tokenizer', 'xml', 'dom', 'curl', 'filter', 'json', 'session'];
// Limitele formularului de ofertă din config/fepo.php → uploads (20 MB pe fișier, 60 MB pe cerere).
const RFQ_FILE_MB = 20;
const RFQ_TOTAL_MB = 60;
const STEPS = [
    1 => 'Cerințe de server', 2 => 'Permisiuni pe directoare', 3 => 'Bază de date', 4 => 'Site și companie', 5 => 'Cont de administrator',
    6 => 'E-mail (SMTP)', 7 => 'Securitate', 8 => 'Verificare finală', 9 => 'Blocare',
];

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('Cache-Control: no-store');

if (is_file($ROOT.'/install.lock')) {
    http_response_code(403);
    page('Instalarea a fost finalizată', '<p>Platforma este deja instalată. Instalatorul este blocat de fișierul <code>install.lock</code>.</p><p>Din motive de securitate, ștergeți <code>install.php</code> și <code>public/install.php</code> din cPanel → File Manager, dacă mai există.</p><p><a href="/admin">Mergi la administrare</a></p>');
    exit;
}

session_name('fepo_install');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => is_https()]);
session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
@set_time_limit(600);

$keyFile = $ROOT.'/storage/app/private/install-key.txt';
if (! is_file($keyFile) && is_writable(dirname($keyFile))) {
    file_put_contents($keyFile, 'FEPO-'.strtoupper(bin2hex(random_bytes(10)))."\n");
    @chmod($keyFile, 0600);
}
$installKey = is_file($keyFile) ? trim((string) file_get_contents($keyFile)) : '';

$step = $_POST['step'] ?? 'check';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        $errors[] = 'Sesiunea formularului a expirat. Reîncărcați pagina.';
        $step = 'check';
    }
}

/* ------------------------------------------------------------------ helpers */
function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function is_https(): bool
{
    return (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') || (($_SERVER['SERVER_PORT'] ?? '') === '443');
}
/** Cererea a trecut printr-un proxy invers sau CDN (aplicația nu are încredere în niciun proxy fără TRUSTED_PROXIES). */
function behind_proxy(): bool
{
    return ! empty($_SERVER['HTTP_X_FORWARDED_PROTO']) || ! empty($_SERVER['HTTP_X_FORWARDED_FOR']) || ! empty($_SERVER['HTTP_CF_CONNECTING_IP']);
}
function bytes(string $v): int
{
    $v = trim($v);
    if ($v === '-1') {
        return PHP_INT_MAX;
    }
    $n = (int) $v;

    return match (strtolower(substr($v, -1))) { 'g' => $n * 1024 ** 3, 'm' => $n * 1024 ** 2, 'k' => $n * 1024, default => $n };
}
function post(string $k, string $default = ''): string
{
    $v = $_POST[$k] ?? $default;

    return is_string($v) ? trim($v) : $default;
}
/** Lista numerotată a celor 9 pași. $done: pașii încheiați; $auto: pașii care rulează automat după „Instalează”. */
function stepper(array $done = [], array $auto = [], array $failed = []): string
{
    $h = '<ol class="steps" aria-label="Pașii instalării">';
    foreach (STEPS as $n => $label) {
        $cls = in_array($n, $failed, true) ? 'is-bad' : (in_array($n, $done, true) ? 'is-done' : (in_array($n, $auto, true) ? 'is-auto' : ''));
        $state = $cls === 'is-bad' ? ' – de verificat' : ($cls === 'is-done' ? ' – încheiat' : ($cls === 'is-auto' ? ' – automat, după instalare' : ''));
        $href = $cls === 'is-auto' ? '' : ' href="#pas-'.$n.'"';
        $h .= '<li class="'.$cls.'"><a'.$href.'><b>'.$n.'</b><span>'.e($label).'<i class="sr">'.e($state).'</i></span></a></li>';
    }

    return $h.'</ol>';
}
function h2(int $n, string $extra = ''): string
{
    return '<h2 id="pas-'.$n.'"><b>'.$n.'</b>'.e(STEPS[$n]).($extra !== '' ? ' <small>'.e($extra).'</small>' : '').'</h2>';
}
function page(string $title, string $body): void
{
    echo '<!DOCTYPE html><html lang="ro"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>'.e($title).' – Instalare FEPO</title><style>
    body{margin:0;font:16px/1.55 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:#050568;color:#14152b}
    main{max-width:860px;margin:2rem auto;background:#fff;padding:2rem 2.25rem 2.5rem;border-top:5px solid #0FE2E8}
    h1{font-size:1.6rem;margin:0 0 .75rem;color:#050568}
    h2{font-size:1.15rem;margin:2.25rem 0 .6rem;padding-top:1.1rem;border-top:1px solid #dfe3ee;color:#050568;display:flex;align-items:center;gap:.6rem;flex-wrap:wrap}
    h2 b{display:inline-grid;place-items:center;width:1.9rem;height:1.9rem;border-radius:50%;background:#050568;color:#fff;font-size:.95rem;flex:none}
    h2 small{font-size:.78rem;font-weight:600;color:#4a5170;background:#eef1f8;padding:.1rem .55rem;border-radius:1rem}
    h3{font-size:.98rem;margin:1.25rem 0 .25rem;color:#050568}
    a{color:#0E4FC1}
    .steps{list-style:none;margin:1.25rem 0 0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:.4rem}
    .steps a{display:flex;align-items:center;gap:.5rem;padding:.45rem .6rem;border:1px solid #dfe3ee;color:#14152b;text-decoration:none;font-size:.86rem;line-height:1.25;height:100%;box-sizing:border-box}
    .steps a[href]:hover{border-color:#0E4FC1}
    .steps b{display:inline-grid;place-items:center;width:1.6rem;height:1.6rem;border-radius:50%;background:#0E4FC1;color:#fff;font-size:.82rem;flex:none}
    .steps .is-auto a{background:#f4f6fb;color:#4a5170}.steps .is-auto b{background:#8a90ab}
    .steps .is-done b{background:#0b7a69}.steps .is-done a{border-color:#0b7a69}
    .steps .is-bad b{background:#b3261e}.steps .is-bad a{border-color:#b3261e}
    .sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
    table{width:100%;border-collapse:collapse;font-size:.92rem}td,th{padding:.45rem .5rem;border-bottom:1px solid #e6e9f2;text-align:left;vertical-align:top}
    th{font-size:.8rem;color:#4a5170}
    .ok{color:#0b7a69;font-weight:600}.bad{color:#b3261e;font-weight:600}.warn{color:#8a5a00;font-weight:600}
    label{display:block;font-weight:600;font-size:.9rem;margin:.9rem 0 .25rem}
    input,select{width:100%;box-sizing:border-box;padding:.6rem .7rem;border:1.5px solid #aab1c8;background:#fff;color:inherit;font:inherit;border-radius:0}
    input:focus,select:focus,button:focus-visible,a:focus-visible{outline:3px solid #0E4FC1;outline-offset:2px}
    .hint{font-size:.84rem;color:#4a5170;margin:.3rem 0 0}.opt{font-weight:400;color:#4a5170}
    .check{display:flex;gap:.6rem;align-items:flex-start;font-weight:600;margin-top:1rem}.check input{width:1.15rem;height:1.15rem;margin:.2rem 0 0;flex:none}
    button{margin-top:1.75rem;background:#0E4FC1;color:#fff;border:0;padding:.85rem 1.6rem;font:inherit;font-weight:700;cursor:pointer}button:hover{background:#050568}
    .err{background:#fbeeed;border-left:4px solid #b3261e;padding:.8rem 1rem;margin:1rem 0}.err ul{margin:.3rem 0 0;padding-left:1.2rem}
    .note{background:#eef1f8;border-left:4px solid #0E4FC1;padding:.7rem 1rem;margin:1rem 0;font-size:.9rem}
    .note.w{background:#fff6e0;border-left-color:#8a5a00}
    .list{margin:.5rem 0;padding-left:1.2rem;font-size:.93rem}.list li{margin:.3rem 0}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:0 1rem}.grid3{display:grid;grid-template-columns:2fr 1fr 1.4fr;gap:0 1rem}
    @media(max-width:680px){main{margin:0;padding:1.25rem 1rem 2rem}.grid,.grid3{grid-template-columns:1fr}.steps{grid-template-columns:1fr}}
    code{background:#eef1f8;padding:0 .25rem;word-break:break-all}
    </style></head><body><main><h1>'.e($title).'</h1>'.$body.'</main></body></html>';
}

/** Pasul 1: [etichetă, îndeplinit, indicație, obligatoriu]. */
function server_checks(string $root): array
{
    $c = [];
    $c[] = ['PHP '.MIN_PHP.' sau mai nou', version_compare(PHP_VERSION, MIN_PHP, '>='), 'Versiune actuală: '.PHP_VERSION.'. În cPanel: MultiPHP Manager / Select PHP Version.', true];
    foreach (REQUIRED_EXT as $ext) {
        $c[] = ['Extensia '.$ext, extension_loaded($ext), 'Activați-o în cPanel → Select PHP Version → Extensions.', true];
    }
    $c[] = ['vendor/ prezent', is_file($root.'/vendor/autoload.php'), 'Pachetul pare incomplet. Dezarhivați din nou arhiva completă.', true];
    $c[] = ['GD cu suport WebP', function_exists('imagewebp'), 'Necesar pentru imagini optimizate. Fără el, imaginile se servesc doar în JPEG/PNG.', false];
    $c[] = ['Memorie PHP ≥ 256M', bytes((string) ini_get('memory_limit')) >= 256 * 1024 * 1024, 'memory_limit = '.ini_get('memory_limit').'. Recomandat 256M (cPanel → MultiPHP INI Editor). Minim 128M.', false];
    $c[] = ['Timp de execuție ≥ 60 s', (int) ini_get('max_execution_time') === 0 || (int) ini_get('max_execution_time') >= 60, 'max_execution_time = '.ini_get('max_execution_time').'. Recomandat 120 pentru backup și actualizări.', false];
    $how = ' Pachetul include public/.user.ini cu valorile potrivite; dacă serverul nu îl aplică (poate dura câteva minute), măriți valoarea din cPanel → MultiPHP INI Editor.';
    $c[] = ['upload_max_filesize ≥ '.RFQ_FILE_MB.'M', bytes((string) ini_get('upload_max_filesize')) >= RFQ_FILE_MB * 1024 * 1024,
        'upload_max_filesize = '.ini_get('upload_max_filesize').'. Formularul de ofertă acceptă fișiere de până la '.RFQ_FILE_MB.' MB; cele mai mari decât limita PHP vor fi respinse.'.$how, false];
    $c[] = ['post_max_size ≥ '.RFQ_TOTAL_MB.'M', bytes((string) ini_get('post_max_size')) >= RFQ_TOTAL_MB * 1024 * 1024,
        'post_max_size = '.ini_get('post_max_size').'. O cerere de ofertă poate avea în total '.RFQ_TOTAL_MB.' MB de fișiere.'.$how, false];

    return $c;
}

/** Pasul 2. */
function permission_checks(string $root): array
{
    $c = [];
    foreach (['storage', 'storage/framework', 'storage/logs', 'storage/app/private', 'bootstrap/cache', 'public', 'public/media'] as $dir) {
        $p = $root.'/'.$dir;
        if (! is_dir($p)) {
            @mkdir($p, 0755, true);
        }
        $c[] = ['Director scriibil: '.$dir, is_dir($p) && is_writable($p), 'Setați permisiunile la 755 (File Manager → Permissions).', true];
    }
    $c[] = ['Directorul aplicației scriibil (pentru .env și install.lock)', is_writable($root), 'Permisiuni 755 pe directorul în care ați dezarhivat pachetul.', true];

    return $c;
}

function check_rows(array $checks): string
{
    $rows = '<table><tr><th>Verificare</th><th>Stare</th><th>Ce este de făcut</th></tr>';
    foreach ($checks as [$label, $ok, $hint, $req]) {
        $rows .= '<tr><td>'.e($label).($req ? '' : ' <span class="hint">(recomandat)</span>').'</td><td class="'.($ok ? 'ok' : ($req ? 'bad' : 'warn')).'">'.($ok ? 'OK' : ($req ? 'Lipsește' : 'Atenție')).'</td><td class="hint">'.($ok ? '' : e($hint)).'</td></tr>';
    }

    return $rows.'</table>';
}

/** Codul HTTP al unei adrese de pe acest site (0 = fără răspuns). */
function http_code(string $url, int $timeout = 5): int
{
    $ctx = stream_context_create(['http' => ['timeout' => $timeout, 'ignore_errors' => true, 'follow_location' => 0]]);
    $hdrs = @get_headers($url, false, $ctx);

    return $hdrs ? (int) (explode(' ', $hdrs[0])[1] ?? 0) : 0;
}

/**
 * Pasul 7: unde este rădăcina domeniului față de pachet.
 * Returnează ['public'|'root'|'other', cod HTTP pentru /artisan sau null dacă nu s-a verificat].
 */
function docroot_state(string $root, string $baseUrl): array
{
    $doc = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')) ?: '';
    if ($doc !== '' && $doc === realpath($root.'/public')) {
        return ['public', null];
    }

    // Rădăcina nu este public/: protecția depinde de .htaccess. Se verifică real, cu un fișier fără secrete.
    return [$doc === realpath($root) ? 'root' : 'other', http_code($baseUrl.'/artisan', 4)];
}

function test_db(array $d): ?string
{
    try {
        $pdo = new PDO('mysql:host='.$d['db_host'].';port='.$d['db_port'].';dbname='.$d['db_name'].';charset=utf8mb4', $d['db_user'], $d['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 8]);
        $v = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
        $isMaria = stripos($v, 'mariadb') !== false;
        if ((! $isMaria && version_compare($v, '8.0.0', '<')) || ($isMaria && version_compare($v, '10.3.0', '<'))) {
            return 'Versiunea bazei de date ('.$v.') este prea veche. Necesar: MySQL 8.0+ sau MariaDB 10.3+.';
        }
        $tables = (int) $pdo->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()')->fetchColumn();
        if ($tables > 0) {
            return 'Baza de date nu este goală ('.$tables.' tabele). Folosiți o bază de date nouă, creată în cPanel → MySQL Databases.';
        }
    } catch (Throwable $e) {
        return 'Conexiunea la baza de date a eșuat: '.$e->getMessage();
    }

    return null;
}

function env_value(string $v): string
{
    return '"'.str_replace(['\\', '"', "\n", '$'], ['\\\\', '\\"', '', '\\$'], $v).'"';
}

function password_problem(string $p, string $email): ?string
{
    if (mb_strlen($p) < 12) {
        return 'Parola trebuie să aibă cel puțin 12 caractere.';
    }
    if (! preg_match('/[a-z]/', $p) || ! preg_match('/[A-Z]/', $p) || ! preg_match('/\d/', $p)) {
        return 'Parola trebuie să conțină litere mici, litere mari și cifre.';
    }
    if (str_contains(strtolower($p), strtolower(strtok($email, '@')))) {
        return 'Parola nu poate conține numele contului de email.';
    }

    return null;
}

/* -------------------------------------------------------------------- state */
$serverChecks = server_checks($ROOT);
$permChecks = permission_checks($ROOT);
$blocking = array_filter(array_merge($serverChecks, $permChecks), fn ($c) => $c[3] && ! $c[1]);
$https = is_https();
$proxy = behind_proxy();
$scheme = $https ? 'https' : 'http';
$defaultUrl = $scheme.'://'.preg_replace('/[^a-z0-9.\-:]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
[$docState, $artisanCode] = docroot_state($ROOT, $defaultUrl);
$exposed = $artisanCode === 200; // fișierele aplicației se pot descărca din web: instalarea nu este permisă

/* ------------------------------------------------------------------ install */
if ($step === 'install' && ! $errors) {
    $d = [
        'app_url' => rtrim(post('app_url'), '/'),
        'db_host' => post('db_host', 'localhost'),
        'db_port' => (string) (int) post('db_port', '3306'),
        'db_name' => post('db_name'),
        'db_user' => post('db_user'),
        'db_pass' => is_string($_POST['db_pass'] ?? null) ? $_POST['db_pass'] : '',
        'admin_name' => post('admin_name'),
        'admin_email' => strtolower(post('admin_email')),
        'admin_pass' => is_string($_POST['admin_pass'] ?? null) ? $_POST['admin_pass'] : '',
        'admin_pass2' => is_string($_POST['admin_pass2'] ?? null) ? $_POST['admin_pass2'] : '',
        'notify' => strtolower(post('notify')),
    ];
    // Pasul 4: date juridice opționale. Cheile sunt cele din Administrare → Companie, contact și subsol.
    $company = [
        'company.legal_name' => post('legal_name'),
        'company.cui' => strtoupper(str_replace(' ', '', post('cui'))),
        'company.reg_com' => post('reg_com'),
        'company.legal_address' => post('legal_address'),
    ];
    // Pasul 6: SMTP opțional. Cheile și formatele sunt cele din Administrare → SMTP și notificări.
    $smtp = [
        'host' => strtolower(post('smtp_host')),
        'port' => post('smtp_port'),
        'encryption' => post('smtp_encryption', 'tls'),
        'username' => post('smtp_username'),
        'password' => is_string($_POST['smtp_password'] ?? null) ? $_POST['smtp_password'] : '',
        'from_email' => strtolower(post('smtp_from_email')),
        'from_name' => post('smtp_from_name'),
    ];
    $smtpUsed = $smtp['host'] !== '' || $smtp['port'] !== '' || $smtp['username'] !== '' || $smtp['password'] !== '' || $smtp['from_email'] !== '' || $smtp['from_name'] !== '';

    if ($blocking) {
        $errors[] = 'Serverul nu îndeplinește cerințele obligatorii.';
    }
    if ($exposed) {
        $errors[] = 'Fișierele aplicației sunt accesibile din web. Setați rădăcina domeniului pe directorul public (pasul 7).';
    }
    if ($installKey === '' || ! hash_equals($installKey, post('install_key'))) {
        $errors[] = 'Cheia de instalare este incorectă. O găsiți în fișierul storage/app/private/install-key.txt (cPanel → File Manager).';
    }
    if (! filter_var($d['app_url'], FILTER_VALIDATE_URL) || ! preg_match('#^https?://[^/]+$#', $d['app_url'])) {
        $errors[] = 'Adresa site-ului trebuie să fie de forma https://www.exemplu.ro (fără / la final).';
    } elseif (! str_starts_with($d['app_url'], 'https://')) {
        if ($https) {
            $errors[] = 'Site-ul are certificat SSL activ: adresa site-ului trebuie să înceapă cu https://.';
        } elseif (post('ack_http') !== '1') {
            $errors[] = 'Site-ul nu este pe HTTPS. Activați certificatul SSL și reîncărcați pagina sau bifați, la pasul 7, că instalați temporar fără HTTPS.';
        }
    }
    if ($d['db_name'] === '' || $d['db_user'] === '' || ! preg_match('/^[A-Za-z0-9_.\-]+$/', $d['db_host'])) {
        $errors[] = 'Completați datele bazei de date.';
    }
    if (mb_strlen($company['company.legal_name']) > 160 || mb_strlen($company['company.reg_com']) > 40 || mb_strlen($company['company.legal_address']) > 255) {
        $errors[] = 'Datele companiei sunt prea lungi (denumire: 160 de caractere, nr. Registrul Comerțului: 40, sediu: 255).';
    }
    if ($company['company.cui'] !== '' && ! preg_match('/^(RO)?\d{2,10}$/', $company['company.cui'])) {
        $errors[] = 'CUI-ul trebuie să conțină 2–10 cifre, opțional cu prefixul RO. Lăsați câmpul gol dacă îl completați mai târziu.';
    }
    if ($d['admin_name'] === '' || ! filter_var($d['admin_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Completați numele și emailul administratorului.';
    }
    if ($d['admin_pass'] !== $d['admin_pass2']) {
        $errors[] = 'Parolele administratorului nu coincid.';
    } elseif ($p = password_problem($d['admin_pass'], $d['admin_email'])) {
        $errors[] = $p;
    }
    if ($d['notify'] !== '' && ! filter_var($d['notify'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresa pentru notificări nu este validă.';
    }
    if ($smtpUsed) {
        if ($smtp['host'] === '' || $smtp['from_email'] === '') {
            $errors[] = 'SMTP: completați cel puțin serverul și adresa expeditorului sau lăsați toate câmpurile de la pasul 6 goale.';
        }
        if ($smtp['host'] !== '' && (strlen($smtp['host']) > 190 || ! preg_match('/^[a-z0-9.\-]+$/', $smtp['host']))) {
            $errors[] = 'SMTP: serverul trebuie să fie un nume de gazdă (ex. mail.domeniu.ro), fără http:// și fără port.';
        }
        if ($smtp['port'] !== '' && (! ctype_digit($smtp['port']) || (int) $smtp['port'] < 1 || (int) $smtp['port'] > 65535)) {
            $errors[] = 'SMTP: portul trebuie să fie un număr între 1 și 65535.';
        }
        if (! in_array($smtp['encryption'], ['tls', 'ssl', 'none'], true)) {
            $errors[] = 'SMTP: tipul de criptare nu este valid.';
        }
        if ($smtp['from_email'] !== '' && (strlen($smtp['from_email']) > 190 || ! filter_var($smtp['from_email'], FILTER_VALIDATE_EMAIL))) {
            $errors[] = 'SMTP: adresa expeditorului nu este validă.';
        }
        if (mb_strlen($smtp['username']) > 190 || mb_strlen($smtp['from_name']) > 120 || strlen($smtp['password']) > 500) {
            $errors[] = 'SMTP: utilizatorul, numele expeditorului sau parola sunt prea lungi.';
        }
    }
    if (! $errors && ($dbErr = test_db($d))) {
        $errors[] = $dbErr;
    }

    if (! $errors) {
        $log = [];
        try {
            $key = 'base64:'.base64_encode(random_bytes(32));
            $urlHttps = str_starts_with($d['app_url'], 'https://');
            $env = implode("\n", array_merge([
                'APP_NAME="FEPO"', 'APP_ENV=production', 'APP_KEY='.$key, 'APP_DEBUG=false', 'APP_URL='.$d['app_url'],
                'APP_LOCALE=ro', 'APP_FALLBACK_LOCALE=ro', 'APP_TIMEZONE=Europe/Bucharest',
                'LOG_CHANNEL=daily', 'LOG_LEVEL=warning', 'LOG_DAILY_DAYS=30',
                'DB_CONNECTION=mysql', 'DB_HOST='.env_value($d['db_host']), 'DB_PORT='.$d['db_port'], 'DB_DATABASE='.env_value($d['db_name']),
                'DB_USERNAME='.env_value($d['db_user']), 'DB_PASSWORD='.env_value($d['db_pass']),
                'SESSION_DRIVER=database', 'SESSION_LIFETIME=120', 'SESSION_ENCRYPT=true', 'SESSION_SECURE_COOKIE='.($urlHttps ? 'true' : 'false'), 'SESSION_SAME_SITE=lax',
                'CACHE_STORE=file', 'QUEUE_CONNECTION=sync', 'MAIL_MAILER=smtp', 'FILESYSTEM_DISK=local', 'BCRYPT_ROUNDS=12',
            ], $proxy ? ['TRUSTED_PROXIES=*'] : [], ['']));
            if (file_put_contents($ROOT.'/.env', $env) === false) {
                throw new RuntimeException('Fișierul .env nu poate fi scris.');
            }
            @chmod($ROOT.'/.env', 0600);
            $log[] = 'Fișierul .env a fost creat (cheie de criptare nouă, depanare dezactivată'.($proxy ? ', TRUSTED_PROXIES=* pentru proxy/CDN' : '').').';

            require $ROOT.'/vendor/autoload.php';
            $app = require $ROOT.'/bootstrap/app.php';
            $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
            $kernel->bootstrap();

            Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $log[] = 'Tabelele bazei de date au fost create.';
            Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
            $log[] = 'Conținutul inițial (pagini, servicii, imagini, redirect-uri) a fost importat.';

            // După conținutul inițial (care lasă datele juridice goale), ca valorile introduse aici să rămână.
            $companySaved = 0;
            foreach ($company as $k => $val) {
                if ($val !== '') {
                    App\Models\Setting::put($k, $val);
                    $companySaved++;
                }
            }
            $log[] = $companySaved ? 'Datele juridice ale companiei au fost salvate ('.$companySaved.' din 4 câmpuri).' : 'Datele juridice ale companiei nu au fost completate; se introduc din Administrare → Setări → Companie.';

            $user = new App\Models\User(['name' => $d['admin_name'], 'email' => $d['admin_email'], 'role' => 'admin', 'is_active' => true]);
            $user->password = Illuminate\Support\Facades\Hash::make($d['admin_pass']);
            $user->password_changed_at = now();
            $user->save();
            $log[] = 'Administratorul '.$d['admin_email'].' a fost creat. La prima autentificare configurați 2FA.';

            if ($d['notify'] !== '') {
                App\Models\Setting::put('notifications.recipients', [$d['notify']]);
            }
            if ($smtpUsed) {
                App\Models\Setting::put('smtp.host', $smtp['host']);
                App\Models\Setting::put('smtp.encryption', $smtp['encryption']);
                App\Models\Setting::put('smtp.from_email', $smtp['from_email']);
                if ($smtp['port'] !== '') {
                    App\Models\Setting::put('smtp.port', (int) $smtp['port']);
                }
                if ($smtp['username'] !== '') {
                    App\Models\Setting::put('smtp.username', $smtp['username']);
                }
                if ($smtp['from_name'] !== '') {
                    App\Models\Setting::put('smtp.from_name', $smtp['from_name']);
                }
                if ($smtp['password'] !== '') {
                    App\Models\Setting::put('smtp.password', $smtp['password'], true); // criptat cu APP_KEY, ca în administrare
                }
                $log[] = 'Setările SMTP au fost salvate (parola este stocată criptat). Trimiteți un email de test din Administrare → SMTP și notificări.';
            } else {
                $log[] = 'SMTP nu a fost configurat; emailurile rămân în coadă până îl configurați din Administrare → SMTP și notificări.';
            }
            file_put_contents($ROOT.'/storage/app/private/health.token', bin2hex(random_bytes(24)));
            App\Models\AuditLog::record('instalare.finalizata', $user, ['versiune' => config('fepo.version')], $user->id);

            Illuminate\Support\Facades\Artisan::call('optimize');
            $log[] = 'Cache-urile de configurare, rute și vederi au fost generate.';

            /* ---- Pasul 8: verificări reale, înainte de blocare ---- */
            $final = []; // [etichetă, 'ok'|'bad'|'warn', detaliu]
            try {
                Illuminate\Support\Facades\DB::select('select 1');
                $final[] = ['Conexiunea la baza de date', 'ok', 'Baza de date răspunde.'];
            } catch (Throwable $e) {
                $final[] = ['Conexiunea la baza de date', 'bad', $e->getMessage()];
            }
            try {
                $migrator = app('migrator');
                $files = array_keys($migrator->getMigrationFiles(array_merge([database_path('migrations')], $migrator->paths())));
                $pending = array_diff($files, $migrator->getRepository()->getRan());
                $final[] = ['Migrațiile bazei de date', $files && ! $pending ? 'ok' : 'bad', $pending ? count($pending).' migrații neaplicate.' : count($files).' migrații aplicate, niciuna în așteptare.'];
            } catch (Throwable $e) {
                $final[] = ['Migrațiile bazei de date', 'bad', $e->getMessage()];
            }
            try {
                $pages = App\Models\Page::where('status', 'published')->whereNotNull('published_data')->count();
                $final[] = ['Pagini publicate', $pages > 0 ? 'ok' : 'bad', $pages.' pagini publicate.'];
                $admins = App\Models\User::where('role', 'admin')->where('is_active', true)->count();
                $final[] = ['Cont de administrator', $admins > 0 ? 'ok' : 'bad', $admins > 0 ? 'Există un administrator activ: '.$d['admin_email'].'.' : 'Nu există niciun administrator activ.'];
            } catch (Throwable $e) {
                $final[] = ['Conținut și administrator', 'bad', $e->getMessage()];
            }
            $priv = $ROOT.'/storage/app/private';
            $probe = $priv.'/.scriere-'.bin2hex(random_bytes(4));
            $writable = @file_put_contents($probe, 'x') !== false;
            @unlink($probe);
            $final[] = ['Directorul fișierelor private (storage/app/private)', $writable ? 'ok' : 'bad', $writable ? 'Se poate scrie în el. Aici ajung fișierele din cererile de ofertă.' : 'Nu se poate scrie. Setați permisiunile la 755.'];

            $httpChecks = [
                '/health' => [true, 'Site-ul răspunde'],
                '/storage/app/private/health.token' => [false, 'Fișierele private nu sunt accesibile din web'],
                '/.env' => [false, 'Fișierul .env nu este accesibil din web'],
                '/storage/logs/laravel.log' => [false, 'Jurnalele nu sunt accesibile din web'],
                '/vendor/autoload.php' => [false, 'Directorul vendor nu este accesibil din web'],
            ];
            $noAnswer = 0;
            foreach ($httpChecks as $path => [$must200, $label]) {
                $code = $noAnswer >= 2 ? 0 : http_code($d['app_url'].$path);
                if ($code === 0) {
                    $noAnswer++;
                    $final[] = [$label, 'warn', 'Fără răspuns de la '.$path.' (serverul nu permite cereri către propriul domeniu). Verificați din browser.'];
                } elseif ($must200) {
                    $final[] = [$label, $code === 200 ? 'ok' : 'bad', $path.' → cod HTTP '.$code.($code === 200 ? '' : ' (așteptat 200).')];
                } else {
                    $final[] = [$label, $code !== 200 ? 'ok' : 'bad', $path.' → cod HTTP '.$code.($code !== 200 ? '' : '. Mutați imediat rădăcina domeniului pe directorul public.')];
                }
            }
            $final[] = ['HTTPS', $urlHttps ? 'ok' : 'warn', $urlHttps ? 'Adresa site-ului folosește https.' : 'Site-ul a fost instalat pe http. După activarea SSL, schimbați în .env APP_URL la https:// și SESSION_SECURE_COOKIE=true, apoi ștergeți fișierul bootstrap/cache/config.php.'];
            $final[] = ['E-mail (SMTP)', $smtpUsed ? 'ok' : 'warn', $smtpUsed ? 'Configurat; netestat încă – trimiteți un email de test din administrare.' : 'Neconfigurat. Administrare → SMTP și notificări.'];
            $final[] = ['Date juridice ale companiei', $companySaved === 4 ? 'ok' : 'warn', $companySaved === 4 ? 'Completate.' : ($companySaved.' din 4 completate. Restul: Administrare → Setări → Companie, contact și subsol.')];

            /* ---- Pasul 9: blocare ---- */
            $locked = file_put_contents($ROOT.'/install.lock', 'Instalat la '.date('c').' – versiunea '.config('fepo.version')."\n") !== false;
            if (! $locked) {
                throw new RuntimeException('Fișierul install.lock nu poate fi scris.');
            }
            @unlink($keyFile);
            $deleted = @unlink($ROOT.'/public/install.php');
            $deleted = @unlink($ROOT.'/install.php') && $deleted;
            clearstatcache();
            $lock = [
                ['Fișierul install.lock a fost creat', is_file($ROOT.'/install.lock'), 'Instalatorul nu mai poate fi rulat a doua oară.'],
                ['Cheia de instalare a fost ștearsă', ! is_file($keyFile), is_file($keyFile) ? 'Ștergeți manual storage/app/private/install-key.txt.' : 'storage/app/private/install-key.txt nu mai există.'],
                ['Fișierele instalatorului au fost șterse', $deleted, $deleted ? 'install.php și public/install.php nu mai există.' : 'Ștergerea automată nu a reușit. Ștergeți manual install.php și public/install.php din cPanel → File Manager (rămân oricum blocate de install.lock).'],
            ];
        } catch (Throwable $e) {
            $errors[] = 'Instalarea a eșuat: '.$e->getMessage();
            $errors[] = 'Corectați problema, ștergeți tabelele create (phpMyAdmin) și fișierul .env, apoi reluați instalarea.';
        }

        if (! $errors) {
            $bad = count(array_filter($final, fn ($f) => $f[1] === 'bad'));
            $html = stepper([1, 2, 3, 4, 5, 6, 7, 8, 9], [], $bad ? [8] : []);
            $html .= '<p class="ok">Instalarea a reușit.</p><ul class="list">';
            foreach ($log as $l) {
                $html .= '<li>'.e($l).'</li>';
            }
            $html .= '</ul>'.h2(8).'<table><tr><th>Verificare</th><th>Stare</th><th>Detalii</th></tr>';
            foreach ($final as [$label, $state, $detail]) {
                $html .= '<tr><td>'.e($label).'</td><td class="'.$state.'">'.['ok' => 'OK', 'bad' => 'EȘUAT', 'warn' => 'Atenție'][$state].'</td><td class="hint">'.e($detail).'</td></tr>';
            }
            $html .= '</table>';
            if ($bad) {
                $html .= '<div class="err">'.$bad.' '.($bad === 1 ? 'verificare a eșuat' : 'verificări au eșuat').'. Rezolvați-le înainte de a folosi site-ul.</div>';
            }
            require_once $ROOT.'/bootstrap/php_cli.php';
            [$phpPath, $phpFound] = fepo_cli_php();
            $php = e($phpPath);
            $html .= '<h3>De făcut acum: sarcina cron (obligatorie)</h3><p>În cPanel → Cron Jobs, adăugați o sarcină care rulează în fiecare minut:</p>
            <p><code>* * * * * '.$php.' '.e($ROOT).'/artisan schedule:run &gt;/dev/null 2&gt;&amp;1</code></p>
            <p class="hint">Folosiți calea completă de mai sus, nu doar <code>php</code>: PHP-ul din cron este separat de cel al site-ului și poate fi o versiune mai veche.'
            .($phpFound ? '' : ' Calea afișată este cea standard pentru cPanel și nu a putut fi confirmată pe acest server; dacă nu există, cereți furnizorului calea către PHP '.e(PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION).' pentru linia de comandă.').'</p>
            <p class="hint">Cron-ul trimite emailurile din coadă și le reîncearcă, face backup zilnic și aplică retenția datelor. Fără cron, emailurile se reîncearcă doar la vizitele în administrare. Panoul principal din administrare arată dacă cron-ul rulează.</p>';
            $html .= h2(9).'<table><tr><th>Verificare</th><th>Stare</th><th>Detalii</th></tr>';
            foreach ($lock as [$label, $ok, $detail]) {
                $html .= '<tr><td>'.e($label).'</td><td class="'.($ok ? 'ok' : 'warn').'">'.($ok ? 'OK' : 'Atenție').'</td><td class="hint">'.e($detail).'</td></tr>';
            }
            $html .= '</table>
            <h3>Următorii pași</h3><ol class="list"><li><a href="'.e($d['app_url']).'/admin">Autentificați-vă în administrare</a> și configurați 2FA; păstrați codurile de recuperare.</li>
            <li>Adăugați sarcina cron de mai sus.</li>
            <li>'.($smtpUsed ? 'Trimiteți un email de test (Administrare → SMTP și notificări).' : 'Configurați SMTP (Administrare → SMTP și notificări) și trimiteți un email de test.').'</li>
            <li>Parcurgeți lista „De completat” din panoul principal'.($companySaved === 4 ? '' : ' (inclusiv datele juridice ale companiei)').'.</li>
            <li>Verificați Administrare → Securitate și creați primul backup (Administrare → Backup).</li></ol>';
            session_destroy();
            page('Instalare finalizată', $html);
            exit;
        }
    }
    $step = 'form';
}

/* ------------------------------------------------------------------- render */
$errHtml = $errors ? '<div class="err" role="alert"><strong>Corectați:</strong><ul><li>'.implode('</li><li>', array_map('e', $errors)).'</li></ul></div>' : '';
$v = fn (string $k, string $def = '') => e(post($k, $def));
$body = '<p>Instalatorul verifică serverul, creează fișierul de configurare, tabelele, conținutul inițial și contul de administrator. Completați pașii 1–7 și apăsați „Instalează”; pașii 8 și 9 rulează automat.</p>'
    .stepper([], [8, 9]).$errHtml
    .h2(1).check_rows($serverChecks)
    .h2(2).check_rows($permChecks);

if ($blocking) {
    $body .= '<p class="bad">Rezolvați cerințele obligatorii marcate „Lipsește” la pașii 1 și 2, apoi reîncărcați pagina. Pașii 3–7 apar după aceea.</p>';
    page('Instalare FEPO', $body);
    exit;
}

$enc = post('smtp_encryption', 'tls');
$encOptions = '';
foreach (['tls' => 'STARTTLS (port 587)', 'ssl' => 'SSL/TLS (port 465)', 'none' => 'Fără (nerecomandat)'] as $val => $label) {
    $encOptions .= '<option value="'.$val.'"'.($enc === $val ? ' selected' : '').'>'.e($label).'</option>';
}

// Pasul 7: ce a constatat instalatorul.
$sec = '<table><tr><th>Verificare</th><th>Stare</th><th>Detalii</th></tr>';
$sec .= '<tr><td>HTTPS</td>'.($https
    ? '<td class="ok">OK</td><td class="hint">Pagina este servită prin https. Cookie-urile de sesiune vor fi marcate „secure”.</td>'
    : '<td class="warn">Atenție</td><td class="hint">Pagina nu este pe https: parolele introduse aici circulă necriptat. Activați certificatul SSL (cPanel → SSL/TLS Status → Run AutoSSL), apoi redeschideți instalatorul cu https://.</td>').'</tr>';
$sec .= '<tr><td>Rădăcina domeniului</td>'.match (true) {
    $docState === 'public' => '<td class="ok">OK</td><td class="hint">Domeniul are rădăcina pe directorul <code>public</code>: fișierul .env, codul și fișierele clienților sunt în afara zonei publice.</td>',
    $exposed => '<td class="bad">Nesigur</td><td class="hint">Adresa <code>/artisan</code> răspunde cu 200: fișierele aplicației (inclusiv viitorul .env) se pot descărca din web. Setați rădăcina domeniului pe directorul <code>public</code> (cPanel → Domains → Document Root) și reîncărcați pagina. Instalarea este oprită până atunci.</td>',
    $artisanCode === 0 => '<td class="warn">Atenție</td><td class="hint">Rădăcina domeniului nu este directorul <code>public</code>, iar protecția prin .htaccess nu a putut fi verificată (serverul nu permite cereri către propriul domeniu). Deschideți în browser <code>'.e($defaultUrl).'/artisan</code>: trebuie să primiți „403 Forbidden”. Recomandat: mutați rădăcina pe <code>public</code>.</td>',
    default => '<td class="warn">Atenție</td><td class="hint">Rădăcina domeniului nu este directorul <code>public</code>. Fișierul .htaccess din pachet blochează accesul la fișierele aplicației (verificat: <code>/artisan</code> → cod '.$artisanCode.'), dar varianta sigură este rădăcina pe <code>public</code> (cPanel → Domains → Document Root).</td>',
}.'</tr>';
$sec .= '<tr><td>Fișierul .env</td><td class="ok">OK</td><td class="hint">Se creează cu permisiuni 600, cu o cheie de criptare nouă și cu depanarea oprită. După instalare, pasul 8 verifică printr-o cerere reală că <code>/.env</code> nu este accesibil din web.</td></tr>';
if ($proxy) {
    $sec .= '<tr><td>Proxy / CDN</td><td class="ok">Detectat</td><td class="hint">Site-ul este accesat printr-un proxy sau CDN; instalatorul scrie <code>TRUSTED_PROXIES=*</code> în .env, ca https și adresele IP ale vizitatorilor să fie citite corect.</td></tr>';
}
$sec .= '</table><ul class="list">
<li><strong>Fără parolă implicită.</strong> Parola administratorului o alegeți la pasul 5: minimum 12 caractere, cu litere mici, litere mari și cifre, fără numele din adresa de email.</li>
<li><strong>Autentificare în doi pași (2FA).</strong> Se configurează obligatoriu la prima autentificare în administrare.</li>
<li><strong>Cheie de instalare.</strong> Dovedește că aveți acces la fișierele contului de hosting; fără ea, nimeni altcineva nu poate rula instalatorul.</li>
<li><strong>Blocare.</strong> La final se creează <code>install.lock</code>, cheia de instalare se șterge, iar instalatorul nu mai poate fi rulat.</li></ul>';

if ($exposed) {
    $body .= h2(7).$sec.'<p class="bad">Instalarea nu poate continua cât timp fișierele aplicației sunt accesibile din web.</p>';
    page('Instalare FEPO', $body);
    exit;
}

$body .= '<form method="post" autocomplete="off"><input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'"><input type="hidden" name="step" value="install">'
    .h2(3).'<p class="hint">Creați în cPanel → MySQL Databases o bază de date nouă și un utilizator cu toate privilegiile pe ea. Baza trebuie să fie goală.</p>
    <div class="grid"><div><label for="db_host">Server</label><input id="db_host" name="db_host" value="'.$v('db_host', 'localhost').'" required></div><div><label for="db_port">Port</label><input id="db_port" name="db_port" inputmode="numeric" value="'.$v('db_port', '3306').'" required></div>
    <div><label for="db_name">Nume bază de date</label><input id="db_name" name="db_name" value="'.$v('db_name').'" required></div><div><label for="db_user">Utilizator</label><input id="db_user" name="db_user" value="'.$v('db_user').'" required></div></div>
    <label for="db_pass">Parolă bază de date</label><input id="db_pass" name="db_pass" type="password" autocomplete="new-password" required>'

    .h2(4).'<label for="app_url">Adresa site-ului</label><input id="app_url" name="app_url" type="url" value="'.$v('app_url', $defaultUrl).'" required aria-describedby="app_url_h"><p class="hint" id="app_url_h">Cu https:// și fără / la final. Exemplu: https://www.fepo.ro</p>
    <h3>Date juridice ale companiei <span class="opt">(opțional)</span></h3>
    <p class="hint">Apar în subsol, în politicile legale și în datele structurate. Introduceți-le exact ca în certificatul de înregistrare. Câmpurile lăsate goale se completează mai târziu din Administrare → Setări → Companie, contact și subsol.</p>
    <div class="grid"><div><label for="legal_name">Denumire juridică</label><input id="legal_name" name="legal_name" maxlength="160" value="'.$v('legal_name').'"></div><div><label for="cui">CUI</label><input id="cui" name="cui" maxlength="20" value="'.$v('cui').'" aria-describedby="cui_h"><p class="hint" id="cui_h">2–10 cifre, opțional cu prefixul RO.</p></div>
    <div><label for="reg_com">Nr. Registrul Comerțului</label><input id="reg_com" name="reg_com" maxlength="40" value="'.$v('reg_com').'"></div><div><label for="legal_address">Sediul social</label><input id="legal_address" name="legal_address" maxlength="255" value="'.$v('legal_address').'"></div></div>'

    .h2(5).'<div class="grid"><div><label for="admin_name">Nume</label><input id="admin_name" name="admin_name" value="'.$v('admin_name').'" required></div><div><label for="admin_email">Email</label><input id="admin_email" name="admin_email" type="email" value="'.$v('admin_email').'" required></div>
    <div><label for="admin_pass">Parolă</label><input id="admin_pass" name="admin_pass" type="password" minlength="12" autocomplete="new-password" required aria-describedby="admin_pass_h"></div><div><label for="admin_pass2">Confirmare parolă</label><input id="admin_pass2" name="admin_pass2" type="password" minlength="12" autocomplete="new-password" required></div></div>
    <p class="hint" id="admin_pass_h">Minimum 12 caractere, cu litere mari, mici și cifre. La prima autentificare se configurează obligatoriu 2FA.</p>
    <label for="notify">Email pentru notificări cereri noi <span class="opt">(opțional)</span></label><input id="notify" name="notify" type="email" value="'.$v('notify', 'office@fepo.ro').'">'

    .h2(6, 'opțional').'<div class="note">Puteți sări peste acest pas: lăsați toate câmpurile goale și configurați mai târziu din <strong>Administrare → SMTP și notificări</strong>, unde există și buton de test. Până atunci, emailurile rămân în coadă și nu se pierd.</div>
    <p class="hint">Datele se găsesc în cPanel → Email Accounts → Connect Devices. Dacă completați pasul, serverul și adresa expeditorului sunt obligatorii. Instalatorul nu trimite niciun email.</p>
    <div class="grid3"><div><label for="smtp_host">Server SMTP</label><input id="smtp_host" name="smtp_host" maxlength="190" value="'.$v('smtp_host').'"></div><div><label for="smtp_port">Port</label><input id="smtp_port" name="smtp_port" inputmode="numeric" maxlength="5" value="'.$v('smtp_port').'" aria-describedby="smtp_port_h"></div><div><label for="smtp_encryption">Criptare</label><select id="smtp_encryption" name="smtp_encryption">'.$encOptions.'</select></div></div>
    <p class="hint" id="smtp_port_h">Port gol = 587 pentru STARTTLS, 465 pentru SSL/TLS.</p>
    <div class="grid"><div><label for="smtp_username">Utilizator</label><input id="smtp_username" name="smtp_username" maxlength="190" autocomplete="off" value="'.$v('smtp_username').'"></div><div><label for="smtp_password">Parolă</label><input id="smtp_password" name="smtp_password" type="password" maxlength="500" autocomplete="new-password" aria-describedby="smtp_password_h"><p class="hint" id="smtp_password_h">Se stochează criptat în baza de date.</p></div>
    <div><label for="smtp_from_email">Expeditor – email</label><input id="smtp_from_email" name="smtp_from_email" type="email" maxlength="190" value="'.$v('smtp_from_email').'"></div><div><label for="smtp_from_name">Expeditor – nume</label><input id="smtp_from_name" name="smtp_from_name" maxlength="120" value="'.$v('smtp_from_name').'"></div></div>'

    .h2(7).$sec.'
    <label for="install_key">Cheie de instalare</label><input id="install_key" name="install_key" required aria-describedby="install_key_h">
    <p class="hint" id="install_key_h">Deschideți în cPanel → File Manager fișierul <code>storage/app/private/install-key.txt</code> și copiați conținutul aici.</p>'
    .($https ? '' : '<div class="note w">Site-ul nu este pe HTTPS. Recomandat: activați SSL și redeschideți instalatorul cu https://. Dacă instalați totuși acum, după activarea SSL schimbați în <code>.env</code> valoarea <code>APP_URL</code> la https:// și <code>SESSION_SECURE_COOKIE=true</code>, apoi ștergeți fișierul <code>bootstrap/cache/config.php</code> (File Manager), ca modificarea să fie preluată.
    <label class="check" for="ack_http"><input id="ack_http" name="ack_http" type="checkbox" value="1" required'.(post('ack_http') === '1' ? ' checked' : '').'> <span>Înțeleg că instalez fără HTTPS și că datele din acest formular circulă necriptat.</span></label></div>')

    .'<h2 id="pas-8"><b>8</b>'.e(STEPS[8]).' <small>automat</small></h2><p class="hint">După „Instalează”, instalatorul verifică real: conexiunea la baza de date, migrațiile, paginile publicate, contul de administrator, directorul fișierelor private și faptul că <code>.env</code>, jurnalele și <code>vendor</code> nu sunt accesibile din web. Tot acolo primiți linia pentru cron.</p>
    <h2 id="pas-9"><b>9</b>'.e(STEPS[9]).' <small>automat</small></h2><p class="hint">Se creează <code>install.lock</code>, se șterge cheia de instalare și se încearcă ștergerea fișierelor <code>install.php</code> și <code>public/install.php</code>.</p>
    <button type="submit">Instalează</button><p class="hint">Instalarea durează de obicei sub un minut. Nu închideți pagina.</p></form>';
page('Instalare FEPO', $body);
