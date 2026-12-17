<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

/**
 * Content checks for client uploads. The extension allow-list alone is not trusted:
 * the file content must match its type and must not look like a script or executable.
 * Files are stored outside the web root under random names and are never executed.
 *
 * What is enforced (see problem()):
 *  - extension allow-list, no executable part anywhere in the name ("desen.php.pdf");
 *  - MIME sniffing (finfo) against a deny-list, plus per-type magic bytes / structure;
 *  - no PHP / HTML / SVG / script content, whatever the extension says;
 *  - images are really decoded; ZIP archives are inspected read-only (never extracted);
 *  - optional ClamAV scan when config('fepo.uploads.clamav_path') is an executable.
 * PDFs with active content are accepted but flagged (see scan()), so the admin sees a warning.
 */
class UploadInspector
{
    private const DANGEROUS_MIMES = [
        'text/x-php', 'application/x-php', 'application/x-httpd-php', 'text/html', 'application/xhtml+xml',
        'application/javascript', 'text/javascript', 'application/x-javascript', 'application/x-executable', 'application/x-dosexec',
        'application/x-sharedlib', 'application/x-pie-executable', 'application/x-mach-binary', 'application/x-msdownload', 'application/x-sh',
        'text/x-shellscript', 'text/x-python', 'text/x-perl', 'text/x-ruby', 'image/svg+xml', 'application/java-archive',
        'application/x-msi', 'application/vnd.microsoft.portable-executable', 'application/x-elf',
    ];

    /** Name parts that must never appear as an extension, not even before the real one. */
    private const EXECUTABLE_PARTS = [
        'php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar', 'pht', 'phps', 'cgi', 'pl', 'py', 'rb', 'sh', 'bash', 'zsh',
        'exe', 'com', 'bat', 'cmd', 'scr', 'pif', 'msi', 'dll', 'so', 'js', 'mjs', 'jse', 'vbs', 'vbe', 'wsf', 'wsh', 'ps1', 'psm1',
        'jar', 'jsp', 'jspx', 'asp', 'aspx', 'ashx', 'cer', 'htm', 'html', 'xhtml', 'shtml', 'svg', 'svgz', 'hta', 'htaccess', 'lnk', 'app', 'apk', 'elf',
    ];

    private const ARCHIVE_EXTS = ['zip', 'rar', '7z', 'tar', 'gz', 'tgz', 'bz2', 'xz', 'cab', 'iso', 'jar', 'war'];

    private const PDF_ACTIVE = ['/JavaScript', '/JS', '/Launch', '/EmbeddedFile'];

    /** Antivirus results per file hash, so a file checked at validation is not scanned again when it is stored. */
    private static array $avCache = [];

    public function problem(UploadedFile $file, array $allowedExt): ?string
    {
        $name = $this->name($file);
        if (! $file->isValid()) {
            return __('Fișierul „:name” nu a fost încărcat complet.', ['name' => $name]);
        }
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, $allowedExt, true)) {
            return __('Tipul fișierului „:name” nu este acceptat.', ['name' => $name]);
        }
        if ($this->hasExecutablePart($file->getClientOriginalName())) {
            return __('Fișierul „:name” nu este acceptat: numele conține o extensie executabilă.', ['name' => $name]);
        }
        $path = $file->getRealPath();
        $reason = $this->contentProblem($path, $ext);
        if ($reason !== null) {
            return $reason === ''
                ? __('Fișierul „:name” nu este acceptat.', ['name' => $name])
                : __('Fișierul „:name” nu este acceptat: :reason', ['name' => $name, 'reason' => $reason]);
        }
        $av = $this->antivirus($path);
        if ($av['status'] === 'infected') {
            return __('Fișierul „:name” a fost respins de scanarea antivirus.', ['name' => $name]);
        }

        return null;
    }

    /**
     * Result recorded next to a stored file: ['status' => not_scanned|clean|flagged|infected|error, 'note' => ?string].
     * "flagged" = a PDF with active content (JavaScript, launch actions, embedded files): kept, but shown with a warning.
     * Without a configured antivirus the status is "not_scanned" – no scan is ever implied.
     */
    public function scan(string $path, string $ext): array
    {
        $notes = [];
        $flags = strtolower($ext) === 'pdf' ? $this->pdfActiveContent($path) : [];
        if ($flags) {
            $notes[] = 'PDF cu conținut activ: '.implode(', ', $flags);
        }
        $av = $this->antivirus($path);
        if ($av['note']) {
            $notes[] = $av['note'];
        }
        $status = $av['status'];
        if ($flags && in_array($status, ['not_scanned', 'clean'], true)) {
            $notes[] = $status === 'clean' ? 'antivirus: curat' : 'antivirus: nescanat';
            $status = 'flagged';
        }

        return ['status' => $status, 'note' => $notes ? mb_substr(implode('; ', $notes), 0, 500) : null];
    }

    public function name(UploadedFile $file): string
    {
        return mb_substr(preg_replace('/[^\pL\pN ._\-()]+/u', '_', $file->getClientOriginalName()), 0, 120);
    }

    public function detectedMime(string $path): string
    {
        return (new \finfo(FILEINFO_MIME_TYPE))->file($path) ?: 'application/octet-stream';
    }

    public function hasExecutablePart(string $filename): bool
    {
        $parts = explode('.', strtolower(basename(str_replace('\\', '/', $filename))));
        array_shift($parts); // the base name itself

        return (bool) array_intersect($parts, self::EXECUTABLE_PARTS);
    }

    /** Active-content markers found in a PDF (names only). */
    public function pdfActiveContent(string $path): array
    {
        $found = [];
        foreach (self::PDF_ACTIVE as $marker) {
            // "/JS" is short enough to occur by chance in compressed streams, so it must be followed by its value
            // (a string, a hex string or an indirect reference). The other names only need to end at a delimiter.
            $pattern = $marker === '/JS'
                ? '~/JS\s*(\(|<|\d+\s+\d+\s+R)~'
                : '~'.preg_quote($marker, '~').'(?![A-Za-z0-9])~';
            if ($this->fileMatches($path, $pattern)) {
                $found[] = $marker;
            }
        }

        return $found;
    }

    /**
     * null = content is consistent with the extension; '' = rejected without detail;
     * otherwise a short, user-facing reason.
     */
    private function contentProblem(string $path, string $ext): ?string
    {
        $size = (int) @filesize($path);
        if ($size === 0) {
            return __('fișierul este gol.');
        }
        $mime = $this->detectedMime($path);
        if (in_array($mime, self::DANGEROUS_MIMES, true)) {
            return '';
        }
        $head = (string) file_get_contents($path, false, null, 0, 4096);
        if ($this->looksLikeScript($head, in_array($ext, ['dxf', 'step', 'stp', 'iges', 'igs', 'stl'], true))) {
            return '';
        }
        // PHP anywhere in the file (polyglots): the file is never executed, but there is no reason to keep it.
        if ($this->fileMatches($path, '~<\?php~i')) {
            return '';
        }
        $mismatch = __('conținutul nu corespunde tipului :type.', ['type' => strtoupper($ext)]);

        switch ($ext) {
            case 'pdf':
                return str_starts_with($head, '%PDF-') && in_array($mime, ['application/pdf', 'application/octet-stream', 'text/plain'], true) ? null : $mismatch;
            case 'jpg':
            case 'jpeg':
                return str_starts_with($head, "\xFF\xD8\xFF") && $mime === 'image/jpeg' ? $this->imageProblem($path, IMAGETYPE_JPEG, $mismatch) : $mismatch;
            case 'png':
                return str_starts_with($head, "\x89PNG\r\n\x1A\n") && $mime === 'image/png' ? $this->imageProblem($path, IMAGETYPE_PNG, $mismatch) : $mismatch;
            case 'zip':
                return str_starts_with($head, "PK\x03\x04") && in_array($mime, ['application/zip', 'application/octet-stream', 'application/x-zip-compressed'], true)
                    ? $this->zipProblem($path) : (str_starts_with($head, "PK\x05\x06") ? __('arhiva este goală.') : $mismatch);
            case 'dwg':
                return preg_match('/^AC1[0-9.]{3}/', $head) ? null : $mismatch;
            case 'step':
            case 'stp':
                return preg_match('/^(\xEF\xBB\xBF)?\s*ISO-10303-21\s*;/', $head) && str_contains($head, 'HEADER') && $this->isMostlyText($head) ? null : $mismatch;
            case 'iges':
            case 'igs':
                return $this->isIges($head) ? null : $mismatch;
            case 'dxf':
                return $this->isDxf($head) ? null : $mismatch;
            case 'stl':
                return $this->isStl($path, $head, $size) ? null : $mismatch;
        }

        return $mismatch;
    }

    private function looksLikeScript(string $head, bool $textFormat): bool
    {
        if (preg_match('~<\?php|<script[\s>]|<html[\s>]|<!DOCTYPE\s+html|<svg[\s>]|<iframe[\s>]|<body[\s>]~i', $head)) {
            return true;
        }
        if (preg_match('~^(\xEF\xBB\xBF)?\s*(#!\s*/|<\?xml|MZ\x90|\x7FELF)~', $head)) {
            return true;
        }

        // Short PHP tags can occur by chance in compressed binary data, so they are only checked in text formats.
        return $textFormat && (str_contains($head, '<?=') || preg_match('~<\?\s~', $head));
    }

    private function isMostlyText(string $head): bool
    {
        $sample = substr($head, 0, 2048);

        return $sample !== '' && ! str_contains($sample, "\x00") && preg_match_all('/[^\x09\x0A\x0D\x20-\x7E\x80-\xFF]/', $sample) < strlen($sample) / 50;
    }

    /** IGES fixed format: 80-column records; the first one is a Start record ("S" in column 73, sequence 1). */
    private function isIges(string $head): bool
    {
        $line = rtrim((string) strtok($head, "\n"), "\r");
        if (strlen($line) < 80 || ! $this->isMostlyText($head)) {
            return false;
        }

        // "C" in column 73 marks the compressed ASCII form, whose first record is a flag record.
        return in_array($line[72], ['S', 'C'], true) && (int) trim(substr($line, 73, 7)) === 1;
    }

    /** DXF: ASCII group-code pairs starting with "0 / SECTION" (comments "999" may precede), or the binary sentinel. */
    private function isDxf(string $head): bool
    {
        if (str_starts_with($head, "AutoCAD Binary DXF\r\n\x1A\x00")) {
            return true;
        }

        return $this->isMostlyText($head) && (bool) preg_match('/^(\xEF\xBB\xBF)?\s*(999\s*\r?\n[^\n]*\n\s*)*0\s*\r?\n\s*SECTION\s*\r?\n\s*2\s*\r?\n/i', $head);
    }

    /** STL: binary (80-byte header + uint32 triangle count + 50 bytes per triangle) or ASCII ("solid … facet / endsolid"). */
    private function isStl(string $path, string $head, int $size): bool
    {
        if ($size >= 84) {
            $n = unpack('V', substr($head, 80, 4))[1];
            if ($n > 0 && $size === 84 + 50 * $n) {
                return true;
            }
        }
        if (! preg_match('/^\s*solid\b/', $head) || ! $this->isMostlyText($head)) {
            return false;
        }

        return (bool) preg_match('/\b(facet\s+normal|endsolid)\b/', $head) || $this->fileMatches($path, '~\bendsolid\b~');
    }

    /** Dimensions, pixel budget and a real decode (when memory allows), so a renamed or truncated file is not accepted as an image. */
    private function imageProblem(string $path, int $type, string $mismatch): ?string
    {
        $info = @getimagesize($path);
        if ($info === false || ($info[2] ?? null) !== $type || $info[0] < 1 || $info[1] < 1) {
            return $mismatch;
        }
        $pixels = $info[0] * $info[1];
        if ($pixels > (int) config('fepo.uploads.image_max_pixels', 60000000)) {
            return __('imaginea are o rezoluție prea mare.');
        }
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }
        $limit = $this->memoryLimit();
        if ($limit > 0 && memory_get_usage() + $pixels * 5 + 16 * 1048576 > $limit) {
            return null; // too large to decode safely here: signature, MIME and header were checked
        }
        $img = @imagecreatefromstring((string) file_get_contents($path));
        if ($img === false) {
            return $mismatch;
        }
        unset($img);

        return null;
    }

    private function memoryLimit(): int
    {
        $v = trim((string) ini_get('memory_limit'));
        if ($v === '' || $v === '-1') {
            return 0;
        }
        $n = (int) $v;

        return match (strtolower(substr($v, -1))) {
            'g' => $n * 1073741824, 'm' => $n * 1048576, 'k' => $n * 1024, default => $n,
        };
    }

    /**
     * ZIP in controlled conditions: opened read-only, never extracted to disk. Limits the number of entries,
     * the declared uncompressed size and the compression ratio; refuses nested archives, encrypted entries,
     * absolute / traversal paths and any entry whose extension is not on the allow-list.
     */
    private function zipProblem(string $path): ?string
    {
        if (! class_exists(\ZipArchive::class)) {
            return __('arhivele ZIP nu pot fi verificate pe acest server.');
        }
        $zip = new \ZipArchive;
        if ($zip->open($path, \ZipArchive::RDONLY) !== true) {
            return __('arhiva ZIP este deteriorată sau nu poate fi citită.');
        }
        try {
            $allowed = array_values(array_diff((array) config('fepo.uploads.quote_extensions'), self::ARCHIVE_EXTS));
            $maxEntries = (int) config('fepo.uploads.zip_max_entries', 200);
            if ($zip->numFiles < 1) {
                return __('arhiva este goală.');
            }
            if ($zip->numFiles > $maxEntries) {
                return __('arhiva conține prea multe fișiere (maximum :n).', ['n' => $maxEntries]);
            }
            $total = 0;
            $packed = 0;
            $files = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $st = $zip->statIndex($i, \ZipArchive::FL_UNCHANGED);
                if ($st === false) {
                    return __('arhiva ZIP este deteriorată sau nu poate fi citită.');
                }
                $entry = (string) $st['name'];
                $norm = str_replace('\\', '/', $entry);
                if ($entry === '' || str_contains($entry, "\0") || str_starts_with($norm, '/') || preg_match('~^[A-Za-z]:~', $norm)
                    || in_array('..', explode('/', $norm), true)) {
                    return __('arhiva conține căi de fișier nepermise.');
                }
                if (str_ends_with($norm, '/')) {
                    continue; // directory entry
                }
                if (($st['encryption_method'] ?? 0) !== 0) {
                    return __('arhivele protejate cu parolă nu pot fi verificate. Trimiteți fișierele neprotejate sau bifați opțiunea NDA.');
                }
                $base = basename($norm);
                $ext = strtolower(pathinfo($base, PATHINFO_EXTENSION));
                if (in_array($ext, self::ARCHIVE_EXTS, true)) {
                    return __('arhiva conține o altă arhivă („:entry”). Arhivele imbricate nu sunt acceptate.', ['entry' => $this->clean($base)]);
                }
                if (! in_array($ext, $allowed, true) || $this->hasExecutablePart($base)) {
                    return __('arhiva conține un fișier de tip neacceptat („:entry”).', ['entry' => $this->clean($base)]);
                }
                $files++;
                $total += (int) $st['size'];
                $packed += (int) $st['comp_size'];
                if ($total > (int) config('fepo.uploads.zip_max_uncompressed_kb', 204800) * 1024) {
                    return __('conținutul arhivei este prea mare după dezarhivare.');
                }
                // First bytes of the entry, read from the stream (nothing is written to disk).
                if ($st['size'] > 0 && ($stream = @$zip->getStream($entry))) {
                    $chunk = (string) fread($stream, 4096);
                    fclose($stream);
                    if ($this->looksLikeScript($chunk, false) || in_array((new \finfo(FILEINFO_MIME_TYPE))->buffer($chunk) ?: '', self::DANGEROUS_MIMES, true)) {
                        return __('arhiva conține un fișier de tip neacceptat („:entry”).', ['entry' => $this->clean($base)]);
                    }
                }
            }
            if ($files === 0) {
                return __('arhiva este goală.');
            }
            $ratio = (int) config('fepo.uploads.zip_max_ratio', 100);
            if ($total > 1048576 && $total > max(1, $packed) * $ratio) {
                return __('arhiva are un raport de compresie neobișnuit de mare și nu poate fi acceptată.');
            }

            return null;
        } finally {
            $zip->close();
        }
    }

    private function clean(string $name): string
    {
        return mb_substr(preg_replace('/[^\pL\pN ._\-()]+/u', '_', $name), 0, 80);
    }

    /** Streamed regex search over the whole file (chunks overlap, so a match across a boundary is found). */
    private function fileMatches(string $path, string $pattern): bool
    {
        $h = @fopen($path, 'rb');
        if (! $h) {
            return false;
        }
        $tail = '';
        try {
            while (! feof($h)) {
                $buf = $tail.(string) fread($h, 1048576);
                if (preg_match($pattern, $buf)) {
                    return true;
                }
                $tail = substr($buf, -32);
            }
        } finally {
            fclose($h);
        }

        return false;
    }

    /**
     * Optional ClamAV scan. Returns not_scanned when no scanner is configured – never a fake "clean".
     * Exit codes of clamscan / clamdscan: 0 = clean, 1 = virus found, anything else = error.
     */
    public function antivirus(string $path): array
    {
        $bin = (string) config('fepo.uploads.clamav_path');
        if ($bin === '') {
            return ['status' => 'not_scanned', 'note' => null];
        }
        if (! in_array(basename($bin), ['clamscan', 'clamdscan'], true) || ! is_file($bin) || ! is_executable($bin) || ! function_exists('proc_open')) {
            return ['status' => 'not_scanned', 'note' => 'antivirus configurat, dar indisponibil'];
        }
        $key = $bin.'|'.hash_file('sha256', $path);
        if (isset(self::$avCache[$key])) {
            return self::$avCache[$key];
        }
        $cmd = [$bin, '--no-summary'];
        if (basename($bin) === 'clamdscan') {
            $cmd[] = '--fdpass';
        }
        $cmd[] = $path;
        $proc = @proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        if (! is_resource($proc)) {
            return ['status' => 'error', 'note' => 'antivirusul nu a putut fi pornit'];
        }
        stream_set_blocking($pipes[1], false);
        $out = '';
        $deadline = microtime(true) + (int) config('fepo.uploads.clamav_timeout', 60);
        $code = null;
        while (true) {
            $out .= (string) stream_get_contents($pipes[1]);
            $st = proc_get_status($proc);
            if (! $st['running']) {
                $code = $st['exitcode'];
                break;
            }
            if (microtime(true) > $deadline) {
                proc_terminate($proc, 9);
                break;
            }
            usleep(50000);
        }
        $out .= (string) stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($proc);

        $result = match (true) {
            $code === 0 => ['status' => 'clean', 'note' => null],
            $code === 1 => ['status' => 'infected', 'note' => 'antivirus: '.mb_substr(trim(preg_replace('/^.*?:\s*/', '', trim(strtok($out, "\n") ?: ''))), 0, 160)],
            $code === null => ['status' => 'error', 'note' => 'scanarea antivirus a depășit timpul alocat'],
            default => ['status' => 'error', 'note' => 'scanarea antivirus a eșuat (cod '.$code.')'],
        };
        if ($result['status'] !== 'error') {
            self::$avCache[$key] = $result;
        }

        return $result;
    }
}
