<?php
/**
 * Pengelolaan PHP Session & Proteksi Akses Halaman/API.
 */

require_once __DIR__ . '/connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['role']);
}

function is_owner(): bool
{
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'owner';
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function current_user(): ?array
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

function sanitize_local_redirect(string $rawRedirect, string $fallback = 'landing.php'): string
{
    $allowedPages = [
        'landing.php',
        'menu.php',
        'menu_detail.php',
        'keranjang.php',
        'checkout.php',
        'payment.php',
        'pesanan.php',
        'owner_menu.php',
        'owner_orders.php',
    ];

    $trimmed = trim($rawRedirect);
    if ($trimmed === '') {
        return $fallback;
    }

    $parsed = parse_url($trimmed);
    if (!is_array($parsed) || !empty($parsed['scheme']) || !empty($parsed['host'])) {
        return $fallback;
    }

    $page = basename((string) ($parsed['path'] ?? ''));
    if ($page === '' || !in_array($page, $allowedPages, true)) {
        return $fallback;
    }

    $query = isset($parsed['query']) && $parsed['query'] !== '' ? ('?' . $parsed['query']) : '';
    return $page . $query;
}

function cek_login(): void
{
    if (!is_logged_in()) {
        $target   = sanitize_local_redirect((string) ($_SERVER['REQUEST_URI'] ?? ''), '');
        $redirect = 'login.php' . ($target !== '' ? '?redirect=' . urlencode($target) : '');
        header('Location: ' . $redirect);
        exit;
    }
}

function cek_owner(): void
{
    cek_login();
    if (!is_owner()) {
        header('Location: landing.php?error=forbidden');
        exit;
    }
}

function api_require_login(): void
{
    if (!is_logged_in()) {
        json_response(401, 'Sesi berakhir atau Anda belum login. Silakan masuk terlebih dahulu.', [
            'redirect' => 'login.php',
        ]);
    }
}

function api_require_owner(): void
{
    api_require_login();
    if (!is_owner()) {
        json_response(403, 'Akses ditolak. Fitur ini hanya tersedia untuk Owner.', null);
    }
}
