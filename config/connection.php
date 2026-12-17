<?php
/**
 * Konfigurasi koneksi database MySQL (PDO) & fungsi utilitas global.
 */

date_default_timezone_set('Asia/Jakarta');

// Konfigurasi database (disesuaikan dengan XAMPP / Laragon / MAMP)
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
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //error handling
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); //default fetch mode
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); //secure prepared statements (cegah serangan SQL injection)
    $conn->exec("SET time_zone = '+07:00'");
} catch (PDOException $e) {
    error_log('[Dapur Bahagia] Database connection failed: ' . $e->getMessage()); // Log error ke console
    if (defined('API_REQUEST') && API_REQUEST) {
        json_response(500, 'Koneksi database gagal. Silakan coba beberapa saat lagi.', null); // Respons JSON untuk request API mysql
    }
    http_response_code(500);
    die(
        '<!doctype html><html lang="id"><head><meta charset="UTF-8"><title>Koneksi Database Gagal</title>'
        . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />'
        . '</head><body style="font-family:sans-serif;padding:24px;background:#FCF9F2;color:#231F1D;">'
        . '<div style="display:flex;align-items:center;gap:8px;color:#C62828;">'
        . '<span class="material-symbols-outlined">error</span>'
        . '<span>Koneksi database gagal. Pastikan MySQL aktif dan database <strong>' . e($dbname) . '</strong> sudah di-import.</span>'
        . '</div></body></html>'
    );
}

/**
 * Jembatan agar file lain yang masih memanggil get_pdo() tetap berjalan
 */
function get_pdo(): PDO
{
    global $conn;
    return $conn;
}

/**
 * Helper sanitasi output HTML (XSS prevention).
 * Note: XSS adalah singkatan dari Cross-Site Scripting, yaitu serangan yang memanfaatkan celah keamanan pada aplikasi web untuk menyisipkan kode berbahaya (biasanya JavaScript) ke dalam halaman web yang ditampilkan kepada pengguna. Fungsi ini membantu mencegah serangan XSS dengan mengubah karakter-karakter khusus (<, >, &, ", ') menjadi teks HTML yang aman.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8'); //ubah ke string agar tidak error jika null dan mencegah XSS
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
    header('Content-Type: application/json; charset=utf-8'); // agar browser / client tahu bahwa ini adalah respons JSON
    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data,
    ], JSON_UNESCAPED_UNICODE); //jaga agar karakter non-ASCII (misal: huruf Indonesia, emoji) tidak diubah menjadi \uXXXX
    exit;
}

/**
 * Render ikon Google Fonts Material Symbols Outlined melalui CDN.
 */
function icon_svg($name, $class = '', $id = '')
{
    $safeName = trim(basename((string) $name));
    if ($safeName === '') {
        return '';
    }

    $cls = trim('material-symbols-outlined inline-flex items-center justify-center leading-none select-none align-middle ' . $class);
    $idAttr = ($id !== '') ? ' id="' . e($id) . '"' : ''; //if-else singkat
    // if ($id !== '') {
    //     $idAttr = ' id="' . e($id) . '"';
    // } else {
    //     $idAttr = '';
    // }
    
    return '<span class="' . e($cls) . '"' . $idAttr . ' aria-hidden="true">' . e($safeName) . '</span>';
}

/**
 * Validasi format nomor telepon / WA (10-15 digit angka).
 */
function is_valid_phone($phone)
{
    // Hapus spasi, tanda strip (-), dan tanda plus (+)
    $angka = str_replace([' ', '-', '+'], '', trim($phone));

    // Cek apakah sisanya benar-benar angka semua (0-9)
    if (!ctype_digit($angka)) { //periksa apakah semua karakter adalah digit
        return false;
    }

    // Cek apakah jumlah digitnya antara 10 sampai 15
    $panjang = strlen($angka);
    return $panjang >= 10 && $panjang <= 15;
}