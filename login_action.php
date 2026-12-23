<?php
require_once __DIR__ . '/config/akses.php';
require_once __DIR__ . '/class/User.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: login.php');
    exit;
}

// simpan input dari user
$role           = (string) ($_POST['role'] ?? '' === User::ROLE_OWNER ? User::ROLE_OWNER : User::ROLE_CUSTOMER);
$identifier     = trim((string) ($_POST['identifier'] ?? ''));
$password       = (string) ($_POST['password'] ?? '');

//verifikasi kredensial
$userModel = new User();
$result    = $userModel->verifyCredentials($identifier, $password, $role); // simpan array hasil (success, code, message, user)

if (!$result['success']) {
    if ($role === User::ROLE_CUSTOMER && $result['code'] === 'not_found') { //jika akun pelanggan belum terdaftar
        $_SESSION['register_info']       = 'Akun belum terdaftar. Silakan lengkapi pendaftaran akun baru.';
        $_SESSION['register_identifier'] = $identifier;
        header('Location: register.php');
        exit;
    }

    $_SESSION['login_error'] = $result['message'];
    $_SESSION['login_role']  = $role;
    $_SESSION['login_email'] = $identifier;
    header('Location: login.php');
    exit;
}

//jika berhasil login
$user = $result['user'];
$_SESSION['user_id']  = (int) $user['id'];
$_SESSION['username'] = (string) $user['username'];
$_SESSION['nama']     = (string) $user['nama'];
$_SESSION['email']    = (string) $user['email'];
$_SESSION['role']     = (string) $user['role'];

if ($user['role'] === User::ROLE_OWNER) {
    header('Location: owner_orders.php');
    exit;
}

header('Location: index.php');
exit;
