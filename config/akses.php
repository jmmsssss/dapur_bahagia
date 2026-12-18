<?php
/**
 * Pengelolaan PHP Session & Proteksi Akses Halaman/API.
 */

require_once __DIR__ . '/connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() //pastikan ada user_id dan role di session
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['role']);
}

function is_owner()
{
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'owner';
}

function current_user_id() //periksa dan tampilkan user_id pada session 
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function current_user() //data profil user aktif
{
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'       => (int) $_SESSION['user_id'],
        'username' => (string) ($_SESSION['username'] ?? ''),
        'nama'     => (string) ($_SESSION['nama'] ?? ''),
        'email'    => (string) ($_SESSION['email'] ?? ''),
        'role'     => (string) ($_SESSION['role'] ?? 'customer'),
    ];
}

function cek_login()
{
    if (!is_logged_in()) {
        header('Location: login.php'); //alihkan ke halaman login
        exit;
    }
}

function cek_owner()
{
    cek_login();
    if (!is_owner()) {
        header('Location: landing.php?error=forbidden');
        exit;
    }
}

//versi API yang mengembalikan JSON jika gagal
function api_require_login()
{
    if (!is_logged_in()) {
        json_response(401, 'Sesi berakhir atau Anda belum login. Silakan masuk terlebih dahulu.', [
            'redirect' => 'login.php',
        ]);
    }
}
function api_require_owner()
{
    api_require_login();
    if (!is_owner()) {
        json_response(403, 'Akses ditolak. Fitur ini hanya tersedia untuk Owner.', null);
    }
}
