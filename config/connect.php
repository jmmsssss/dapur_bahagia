<?php
/**
 * Konfigurasi koneksi database MySQL (PDO) & fungsi utilitas global.
 */

date_default_timezone_set('Asia/Jakarta');

// Konfigurasi database (sesuaikan dengan XAMPP / Laragon / MAMP)
$servername = '127.0.0.1';
$username   = 'root';
$password   = 'root'; // Ganti menjadi 'root' jika memakai MAMP
$dbname     = 'dapur_bahagia';

// Konfigurasi path gambar brand
if (!defined('BRAND_LOGO_URL'))  define('BRAND_LOGO_URL', 'images/logo.jpg');
if (!defined('BRAND_HERO_URL'))  define('BRAND_HERO_URL', 'images/dimsum-mentai.jpg');
if (!defined('BRAND_EVENT_URL')) define('BRAND_EVENT_URL', 'images/mentaibg.jpg');

// Koneksi database PDO menggunakan variabel $conn
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $conn->exec("SET time_zone = '+07:00'");
} catch (PDOException $e) {
    error_log('[Dapur Bahagia] Database connection failed: ' . $e->getMessage());
    if (defined('API_REQUEST') && API_REQUEST) {
        json_response(500, 'Koneksi database gagal. Silakan coba beberapa saat lagi.', null);
    }
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL aktif dan database <strong>' . e($dbname) . '</strong> sudah di-import.');
}

/**
 * Jembatan agar file lain yang masih memanggil get_pdo() tetap berjalan
 * tanpa menggunakan pola singleton.
 */
function get_pdo(): PDO
{
    global $conn;
    return $conn;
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