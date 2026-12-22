<?php // $_SESSION: utk simpan data user sementara di server
require_once __DIR__ . '/connection.php';

if (session_status() === PHP_SESSION_NONE){ // var lain: PHP_SESSION_DISABLED, PHP_SESSION_ACTIVE
    session_start();
}

function is_logged_in(){
    return !empty($_SESSION['user_id']) && !empty($_SESSION['role']);
        // Note: $_SESSION['user_id'] menyimpan assosiative array (variable superglobal)
}
function is_owner(){
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'owner';
}
function current_user_id(){
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}
function current_user(){ //panggil data current_user
    if (!is_logged_in()){
        return null;
    }
    return [
        'id' => (int) $_SESSION['user_id'],
        'username' => (string) ($_SESSION['username'] ?? ''),
        'nama' => (string) ($_SESSION['nama'] ?? ''),
        'email' => (string) ($_SESSION['email'] ?? ''),
        'role' => (string) ($_SESSION['role'] ?? ''),
    ];
}
function cek_login(){
    if (!is_logged_in()){
        header('Location: login.php'); //alihkan ke page login
        exit;
    }
}
function cek_owner(){
    cek_login();
    if(!is_owner()){
        header('Location: index.php?error=forbidden');
        exit;
    }
}
function api_require_login(){
    if (!is_logged_in()) {
        json_response(401, 'Sesi berakhir atau Anda belum login. Silakan masuk terlebih dahulu.', [
            'redirect' => 'login.php',
        ]);
    }
}
function api_require_owner(){
    api_require_login();
    if (!is_owner()) {
        json_response(403, 'Akses ditolak. Fitur ini hanya tersedia untuk Owner.', null);
    }
}