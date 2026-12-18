<?php // Konfigurasi koneksi database MySQL (PDO) & fungsi utilitas global.
date_default_timezone_set('Asia/Jakarta');

// Konfigurasi database (disesuaikan dengan XAMPP / Laragon)
$servername = '127.0.0.1';
$username   = 'root';
$password   = 'root';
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
    $conn->exec("SET time_zone = '+07:00'");
} catch (PDOException $e) {
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    die('Koneksi database gagal. Silakan periksa konfigurasi database dan coba lagi.');
}

// Jembatan agar file lain yang masih memanggil get_pdo() tetap berjalan
function get_pdo()
{
    global $conn;
    return $conn;
}

/**
 * Helper sanitasi output HTML (XSS prevention). [best practice]
 * Note: XSS adalah serangan yang memanfaatkan celah keamanan pada aplikasi web untuk menyisipkan kode berbahaya (biasanya JavaScript
 */
function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8'); //ubah (<, >, &, ", ') ke string agar tidak error jika null
}

// Format angka ke mata uang Rupiah.
function format_rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// Respons JSON terstandar untuk seluruh endpoint di folder api/.
function json_response($status, $message, $data = [])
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

// Render ikon Google Fonts Material Symbols Outlined melalui CDN.
function icon_svg($name, $class = '', $id = '')
{
    $safeName = trim(basename((string) $name)); //menghapus spasi di awal dan akhir nama ikon, serta menghapus path jika ada
    if ($safeName === '') {
        return '';
    }

    $cls = trim('material-symbols-outlined inline-flex items-center justify-center leading-none select-none align-middle ' . $class);
    $idAttr = ($id !== '') ? ' id="' . e($id) . '"' : ''; //rakit elemen <span> material-symbols-outlined dengan atribut id jika ada, agar bisa diakses via CSS / JS
    
    // if ($id !== '') {
    //     $idAttr = ' id="' . e($id) . '"';
    // } else {
    //     $idAttr = '';
    // }
    
    return '<span class="' . e($cls) . '"' . $idAttr . ' aria-hidden="true">' . e($safeName) . '</span>';
}

// Validasi format nomor telepon / WA (10-15 digit angka).
function is_valid_phone($phone)
{
    $angka = str_replace([' ', '-', '+'], '', trim($phone)); //hapus spasi, tanda strip (-), dan tanda plus (+)

    if (!ctype_digit($angka)) { //periksa apakah semua karakter adalah digit
        return false;
    }

    // Cek apakah jumlah digitnya antara 10 sampai 15
    $panjang = strlen($angka);
    return $panjang >= 10 && $panjang <= 15;
}