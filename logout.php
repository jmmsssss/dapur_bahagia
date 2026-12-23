<?php
require_once __DIR__ . '/config/akses.php';

$_SESSION = []; //kosongkan array
session_unset(); //hapus semua variabel dalam sesi yg terdaftar
session_destroy(); //hapus sesi di server

header('Location: login.php'); //arahkan ke halaman login
exit;
