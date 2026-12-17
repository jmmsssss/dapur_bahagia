<?php
/**
 * Konfigurasi koneksi database MySQL (PDO singleton) & fungsi utilitas global.
 */

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'root');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'dapur_bahagia');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');
}

if (!defined('BRAND_LOGO_URL')) {   
    define('BRAND_LOGO_URL', 'images/logo.jpg');
}
if (!defined('BRAND_HERO_URL')) {
    define('BRAND_HERO_URL', 'images/dimsum-mentai.jpg');
}
if (!defined('BRAND_EVENT_URL')) {
    define('BRAND_EVENT_URL', 'images/mentaibg.jpg');
}

/**
 * Mengembalikan instance koneksi PDO MySQL tunggal (singleton) per request.
 */
function get_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!extension_loaded('pdo_mysql') || !class_exists('PDO')) {
        error_log('[Dapur Bahagia] PHP extension pdo_mysql is not enabled.');
        if (defined('API_REQUEST') && API_REQUEST) {
            json_response(500, 'Ekstensi database server belum aktif. Hubungi administrator.', null);
        }
        http_response_code(500);
        die(
            '<div style="font-family:sans-serif;padding:24px;max-width:680px;margin:40px auto;background:#1B3123;color:#fff;border-radius:16px;line-height:1.6;">'
            . '<h2 style="margin-top:0;color:#F5B041;">Ekstensi PHP PDO MySQL Belum Aktif</h2>'
            . '<p>Server PHP belum mengaktifkan ekstensi <code>pdo_mysql</code>.</p>'
            . '</div>'
        );
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        $pdo->exec("SET time_zone = '+07:00'");
        return $pdo;
    } catch (PDOException $e) {
        error_log('[Dapur Bahagia] Database connection failed: ' . $e->getMessage());
        if (defined('API_REQUEST') && API_REQUEST) {
            json_response(500, 'Layanan sedang mengalami gangguan koneksi database. Silakan coba beberapa saat lagi.', null);
        }
        http_response_code(500);
        die(
            '<div style="font-family:sans-serif;padding:24px;max-width:640px;margin:40px auto;background:#1B3123;color:#fff;border-radius:16px;">'
            . '<h2 style="margin-top:0;color:#F5B041;">Koneksi Database Gagal</h2>'
            . '<p>Pastikan layanan MySQL aktif dan database <strong>' . e(DB_NAME) . '</strong> sudah di-import dari file <code>database.sql</code>.</p>'
            . '</div>'
        );
    }
}

/**
 * Helper sanitasi output HTML (XSS prevention).
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Format angka ke mata uang Rupiah.
 */
function format_rupiah(int|float|string $angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/**
 * Respons JSON terstandar untuk seluruh endpoint di folder api/.
 */
function json_response(int $status, string $message, mixed $data = []): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Render ikon SVG dari file terpisah di images/icons/<nama>.svg.
 */
function icon_svg(string $name, string $class = '', string $id = ''): string
{
    static $svgCache = [];

    $safeName = preg_replace('/[^a-z0-9_]/i', '', $name);
    if ($safeName === '') {
        return '';
    }

    if (!isset($svgCache[$safeName])) {
        $viewBox = '0 0 24 24';
        $inner   = '';
        $path    = __DIR__ . '/../images/icons/' . $safeName . '.svg';

        if (is_file($path)) {
            $raw = (string) file_get_contents($path);
            if (preg_match('/<svg\b([^>]*)>(.*?)<\/svg>/is', $raw, $m)) {
                if (preg_match('/\bviewBox\s*=\s*["\']([^"\']+)["\']/i', $m[1], $vb)) {
                    $viewBox = trim($vb[1]);
                }
                $inner = trim($m[2]);
            }
        }

        $svgCache[$safeName] = [
            'viewBox' => $viewBox,
            'inner'   => $inner,
        ];
    }

    $idAttr = $id !== '' ? ' id="' . e($id) . '"' : '';
    $cls    = trim('inline-block w-[1em] h-[1em] shrink-0 align-middle ' . $class);
    $entry  = $svgCache[$safeName];

    return '<svg' . $idAttr . ' data-icon-name="' . e($safeName) . '" class="' . e($cls) . '" viewBox="' . e($entry['viewBox']) . '" fill="currentColor" aria-hidden="true">'
        . $entry['inner']
        . '</svg>';
}

/**
 * Validasi format nomor telepon / WA (10-15 digit angka).
 */
function is_valid_phone(string $phone): bool
{
    $trimmed = trim($phone);
    if ($trimmed === '' || !preg_match('/^[0-9+\-\s]+$/', $trimmed)) {
        return false;
    }
    $digits = preg_replace('/[\s\-+]/', '', $trimmed);
    return preg_match('/^[0-9]{10,15}$/', (string) $digits) === 1;
}
