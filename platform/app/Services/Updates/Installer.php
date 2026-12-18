<?php

namespace App\Services\Updates;

use App\Models\Backup;
use App\Models\SystemUpdate;
use App\Services\BackupService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

/**
 * Applies a verified package:
 *  1. exclusive lock (one installation at a time)
 *  2. backup of the database and of every file the package will overwrite or delete; backup verified
 *  3. extraction to a staging directory, hashes re-checked, PHP syntax checked
 *  4. maintenance mode, atomic per-file replacement, deletions
 *  5. tracked migrations (Laravel migrations table)
 *  6. health checks (HTTP /health with token + in-process DB check)
 *  7. on any failure: files and database restored from step 2, then maintenance mode is lifted
 */
class Installer
{
    private array $log = [];

    private ?SystemUpdate $record = null;

    public function __construct(private PackageVerifier $verifier, private BackupService $backups) {}

    public static function workDir(): string
    {
        $d = storage_path('app/private/updates');
        if (! is_dir($d)) {
            mkdir($d, 0700, true);
            file_put_contents($d.'/.htaccess', "Require all denied\n");
        }

        return $d;
    }

    private function log(string $msg): void
    {
        $this->log[] = '['.now()->format('H:i:s').'] '.$msg;
        $this->record?->update(['log' => implode("\n", $this->log)]);
    }

    public function install(string $zipPath, ?int $userId): SystemUpdate
    {
        @set_time_limit(0);
        @ignore_user_abort(true);
        $lockFile = self::workDir().'/install.lock';
        $lock = fopen($lockFile, 'c');
        if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) {
            throw new RuntimeException('O altă actualizare este în curs. Așteptați finalizarea ei.');
        }
        if (SystemUpdate::where('status', 'in_curs')->where('started_at', '>', now()->subMinutes(30))->exists()) {
            flock($lock, LOCK_UN);
            throw new RuntimeException('O altă actualizare figurează ca fiind în curs.');
        }

        $from = config('fepo.version');
        $manifest = $this->verifier->verify($zipPath, $from); // verify again right before installing
        $this->record = SystemUpdate::create([
            'version_from' => $from, 'version_to' => $manifest['version'], 'package_sha256' => $manifest['_sha256'],
            'status' => 'in_curs', 'changelog' => $manifest['changelog'] ?? null, 'user_id' => $userId, 'started_at' => now(),
        ]);
        $this->log('Pachet verificat: semnătură '.$manifest['_key_id'].', '.count($manifest['files']).' fișiere, '.count($manifest['delete'] ?? []).' ștergeri.');

        $staging = self::workDir().'/staging-'.$this->record->id;
        $applied = false;
        $migrated = false;
        $added = [];
        $backup = null;
        try {
            // 2. backup
            $touched = array_values(array_unique(array_merge(array_keys($manifest['files']), (array) ($manifest['delete'] ?? []))));
            $existing = array_values(array_filter($touched, fn ($p) => is_file(base_path($p))));
            $backup = $this->backups->create('pre_actualizare', $userId, 'Înainte de '.$from.' → '.$manifest['version'], $existing);
            $this->record->update(['backup_id' => $backup->id]);
            $this->log('Backup verificat: '.$backup->filename.' ('.count($existing).' fișiere de cod + baza de date).');

            // 3. staging
            $this->extract($zipPath, $staging, $manifest);
            $this->log('Pachet dezarhivat în staging; hash-uri și sintaxă PHP verificate.');

            // 4. apply
            Artisan::call('down', ['--retry' => 60]);
            $this->log('Mod mentenanță activ.');
            foreach ($manifest['files'] as $rel => $hash) {
                if (self::isProtected($rel)) {
                    $this->log('Păstrat neschimbat: '.$rel.' (setările serverului, de ex. versiunea PHP din cPanel).');

                    continue;
                }
                $dest = base_path($rel);
                if (! is_file($dest)) {
                    $added[] = $rel;
                }
                if (! is_dir(dirname($dest)) && ! mkdir(dirname($dest), 0755, true) && ! is_dir(dirname($dest))) {
                    throw new RuntimeException('Nu se poate crea directorul pentru '.$rel);
                }
                $tmp = dirname($dest).'/.upd-'.Str::random(8);
                if (! copy($staging.'/'.$rel, $tmp) || ! rename($tmp, $dest)) {
                    @unlink($tmp);
                    throw new RuntimeException('Nu se poate scrie '.$rel.' (permisiuni?).');
                }
                if (str_ends_with($rel, '.php') && function_exists('opcache_invalidate')) {
                    // opcache_reset() only applies to the next requests; migrations run in this one.
                    @opcache_invalidate($dest, true);
                }
                $applied = true;
            }
            foreach ((array) ($manifest['delete'] ?? []) as $rel) {
                if (! self::isProtected($rel) && is_file(base_path($rel))) {
                    unlink(base_path($rel));
                    $applied = true;
                }
            }
            if (function_exists('opcache_reset')) {
                @opcache_reset();
            }
            // This process still holds the previous version's configuration; migrations must see the new one.
            // Când configurația este în cache (instalatorul rulează „optimize”), Laravel nu mai încarcă .env,
            // iar env() ar întoarce valorile implicite (altă bază de date!). Îl încărcăm explicit înainte de recitire.
            if (app()->configurationIsCached()) {
                \Dotenv\Dotenv::create(\Illuminate\Support\Env::getRepository(), app()->environmentPath(), app()->environmentFile())->safeLoad();
            }
            $dbBefore = [config('database.default'), config('database.connections.'.config('database.default').'.database')];
            $dbConfig = config('database');
            foreach (glob(config_path('*.php')) ?: [] as $cfg) {
                config([basename($cfg, '.php') => require $cfg]);
            }
            // Plasă de siguranță: migrațiile nu rulează niciodată pe altă bază de date decât cea a instalării.
            if ($dbBefore !== [config('database.default'), config('database.connections.'.config('database.default').'.database')]) {
                config(['database' => $dbConfig]); // restaurarea și jurnalul rămân pe baza de date reală
                throw new RuntimeException('Configurația bazei de date s-a schimbat în timpul actualizării; migrațiile nu au fost rulate.');
            }
            $this->log('Fișiere aplicate.');

            // 5. migrations
            $migrated = true;
            $code = Artisan::call('migrate', ['--force' => true]);
            $this->log('Migrații: '.trim(Artisan::output()));
            if ($code !== 0) {
                throw new RuntimeException('Migrațiile au eșuat.');
            }
            @unlink(base_path('bootstrap/cache/config.php'));
            @unlink(base_path('bootstrap/cache/routes-v7.php'));
            Artisan::call('view:clear');

            // 6. health
            $this->healthCheck($manifest['version']);
            Artisan::call('up');
            $this->record->update(['status' => 'instalat', 'finished_at' => now()]);
            $this->log('Actualizare instalată: '.$from.' → '.$manifest['version'].'.');
        } catch (\Throwable $e) {
            $this->log('EROARE: '.$e->getMessage());
            if ($applied || $backup) {
                $this->rollback($backup, $added, $applied, $migrated);
            }
            try {
                Artisan::call('up');
            } catch (\Throwable) {
                @unlink(storage_path('framework/down'));
            }
            $this->record->update(['status' => $this->record->status === 'esuat_critic' ? 'esuat_critic' : 'esuat_restaurat', 'finished_at' => now()]);
            throw new RuntimeException('Actualizarea a eșuat: '.$e->getMessage().' '.($this->record->status === 'esuat_critic' ? 'Restaurarea automată NU a reușit – urmați procedura din UPDATE_GUIDE.md.' : 'Fișierele și baza de date au fost restaurate.'), 0, $e);
        } finally {
            $this->rrmdir($staging);
            flock($lock, LOCK_UN);
            fclose($lock);
        }

        return $this->record->fresh();
    }

    private function extract(string $zipPath, string $staging, array $manifest): void
    {
        $this->rrmdir($staging);
        mkdir($staging, 0700, true);
        $zip = new ZipArchive;
        $zip->open($zipPath);
        foreach ($manifest['files'] as $rel => $hash) {
            $dest = $staging.'/'.$rel;
            if (! is_dir(dirname($dest))) {
                mkdir(dirname($dest), 0700, true);
            }
            $in = $zip->getStream('files/'.$rel);
            $out = fopen($dest, 'w');
            stream_copy_to_stream($in, $out);
            fclose($in);
            fclose($out);
            if (! hash_equals($hash, hash_file('sha256', $dest))) {
                throw new RuntimeException('Hash diferit după dezarhivare: '.$rel);
            }
            // Own code only: vendor/ contains polyfills written for newer PHP versions that are never loaded here.
            if (str_ends_with($rel, '.php') && ! str_starts_with($rel, 'vendor/') && ! str_ends_with($rel, '.blade.php')) {
                try {
                    token_get_all(file_get_contents($dest), TOKEN_PARSE);
                } catch (\ParseError $pe) {
                    throw new RuntimeException('Eroare de sintaxă PHP în '.$rel.': '.$pe->getMessage());
                }
            }
        }
        $zip->close();
    }

    /** Server-specific files an update never replaces or deletes: cPanel keeps the domain's PHP version in .htaccess. */
    public static function isProtected(string $rel): bool
    {
        return in_array($rel, ['.htaccess', 'public/.htaccess', '.user.ini', 'public/.user.ini', 'php.ini', 'public/php.ini'], true);
    }

    private function healthCheck(string $expected): void
    {
        DB::select('select 1');
        $tokenFile = storage_path('app/private/health.token');
        if (! is_file($tokenFile)) {
            file_put_contents($tokenFile, Str::random(48));
        }
        $token = trim(file_get_contents($tokenFile));
        // Maintenance mode blocks normal requests; the health route is exercised right after "up".
        Artisan::call('up');
        try {
            $problem = $this->httpHealth($token, $expected);
            if ($problem === null) {
                $this->log('Verificare HTTP /health: OK, versiune '.$expected.'.');

                return;
            }
            // Many shared hosts block or filter requests from the server to its own domain (firewall, WAF, CDN).
            // That says nothing about the update: check the application from inside instead.
            $this->log('Verificarea HTTP /health nu este concludentă pe acest server: '.$problem.'. Verificare internă.');
            preg_match("/'version' => '([^']+)'/", (string) file_get_contents(config_path('fepo.php')), $m);
            if (($m[1] ?? null) !== $expected) {
                throw new RuntimeException('Versiunea din fișiere ('.($m[1] ?? '?').') nu este '.$expected.'.');
            }
            if (! \App\Models\Page::where('status', 'published')->exists()) {
                throw new RuntimeException('Baza de date nu conține pagini publicate după actualizare.');
            }
            if (! is_writable(storage_path('framework'))) {
                throw new RuntimeException('Directorul storage/framework nu poate fi scris.');
            }
            $this->log('Verificare internă: OK (versiune '.$expected.', bază de date, fișiere).');
        } finally {
            Artisan::call('down', ['--retry' => 60]);
        }
    }

    /**
     * Calls /health over HTTP. Returns null when the new version answers correctly, a description when the
     * result is inconclusive (blocked, filtered, old cached answer), and throws when the site answers with an error.
     */
    private function httpHealth(string $token, string $expected): ?string
    {
        $problem = null;
        try {
            // A few attempts: the PHP cache of the web server can need a moment to see the new files.
            for ($i = 0; $i < 3; $i++) {
                if ($i > 0) {
                    sleep(2);
                }
                $r = Http::timeout(15)->withHeaders(['User-Agent' => 'FEPO-Updater/'.$expected])->get(route('health', ['token' => $token]));
                $j = $r->successful() ? $r->json() : null;
                if (($j['ok'] ?? false) && ($j['version'] ?? null) === $expected) {
                    return null;
                }
                if ($r->status() >= 500 && $r->status() !== 503) {
                    // The site really answers with an error (e.g. a PHP version that is too old): keep the previous version.
                    throw new RuntimeException('Site-ul răspunde cu eroare după actualizare (HTTP '.$r->status().'): '.mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($r->body()))), 0, 300));
                }
                $problem = $r->successful() ? 'răspuns neașteptat '.mb_substr((string) json_encode($j), 0, 200) : 'HTTP '.$r->status();
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $problem = 'conexiune imposibilă ('.$e->getMessage().')';
        }

        return $problem;
    }

    private function rollback(?Backup $backup, array $added, bool $filesTouched, bool $migrated): void
    {
        $this->log('Restaurare automată pornită.');
        try {
            if (! $backup) {
                $this->log('Nu există backup (eșec înainte de modificări): nimic de restaurat.');

                return;
            }
            $zip = new ZipArchive;
            if ($zip->open($backup->absolutePath()) !== true) {
                throw new RuntimeException('Backup-ul nu poate fi deschis.');
            }
            $manifest = json_decode($zip->getFromName('manifest.json'), true);
            if ($filesTouched) {
                foreach (array_keys($manifest['files']) as $name) {
                    if (str_starts_with($name, 'code/')) {
                        $rel = substr($name, 5);
                        file_put_contents(base_path($rel), $zip->getFromName($name));
                    }
                }
                foreach ($added as $rel) {
                    @unlink(base_path($rel));
                }
                $this->log('Fișiere restaurate ('.count($added).' fișiere noi eliminate).');
            }
            if (! $migrated) {
                $zip->close();
                $this->log('Migrațiile nu au rulat: baza de date nu a fost modificată.');

                return;
            }
            // Tables created by new migrations are not in the dump: drop them so the schema matches the backup.
            foreach (DB::select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"') as $row) {
                $t = array_values((array) $row)[0];
                if (! in_array($t, $manifest['tables'] ?? [], true) && ! in_array($t, BackupService::SKIP_TABLES, true)) {
                    DB::statement('DROP TABLE IF EXISTS `'.$t.'`');
                }
            }
            $this->backups->importSql($zip->getFromName('database.sql'));
            $zip->close();
            if (function_exists('opcache_reset')) {
                @opcache_reset();
            }
            $this->log('Baza de date restaurată din backup.');
        } catch (\Throwable $e) {
            $this->log('RESTAURARE EȘUATĂ: '.$e->getMessage());
            $this->record?->update(['status' => 'esuat_critic']);
        }
    }

    private function rrmdir(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $f) {
            $f->isDir() && ! $f->isLink() ? rmdir($f->getPathname()) : unlink($f->getPathname());
        }
        rmdir($dir);
    }
}
