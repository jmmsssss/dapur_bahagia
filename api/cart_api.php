<?php
define('API_REQUEST', true);
require_once __DIR__ . '/../config/api_helper.php';
require_once __DIR__ . '/../class/Menu.php';

$method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$menuObj = new Menu();
$userId  = current_user_id();

function build_cart_payload(Menu $menuObj, int $userId): array
{
    $items      = $menuObj->getCartItems($userId);
    $totalItems = 0;
    $subtotal   = 0;
    foreach ($items as $it) {
        $totalItems += (int) $it['qty'];
        $subtotal   += ((int) $it['harga_satuan']) * ((int) $it['qty']);
    }
    return [
        'items'       => $items,
        'total_items' => $totalItems,
        'subtotal'    => $subtotal,
    ];
}

if ($method === 'GET') {
    if ($userId === null) {
        json_response(200, 'Keranjang kosong (tamu).', [
            'items'       => [],
            'total_items' => 0,
            'subtotal'    => 0,
        ]);
    }
    json_response(200, 'Data keranjang berhasil diambil.', build_cart_payload($menuObj, $userId));
}

if ($method === 'POST') {
    api_require_login();

    $uid    = (int) current_user_id();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'add') {
        $menuId     = (int) ($_POST['menu_id'] ?? 0);
        $varianNama = trim((string) ($_POST['varian_nama'] ?? ''));
        $qty        = max(1, (int) ($_POST['qty'] ?? 1));

        if ($menuId <= 0) {
            json_response(400, 'Menu tidak valid.', null);
        }
        if (!$menuObj->addToCart($uid, $menuId, $varianNama, $qty)) {
            json_response(400, 'Menu atau varian tidak ditemukan.', null);
        }
        json_response(200, 'Menu berhasil ditambahkan ke keranjang.', build_cart_payload($menuObj, $uid));
    }

    if ($action === 'update_qty') {
        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
        $delta      = (int) ($_POST['delta'] ?? 0);

        if ($cartItemId <= 0 || $delta === 0) {
            json_response(400, 'Parameter pembaruan jumlah tidak valid.', null);
        }
        if (!$menuObj->updateCartQty($uid, $cartItemId, $delta)) {
            json_response(404, 'Item keranjang tidak ditemukan.', null);
        }
        json_response(200, 'Jumlah item diperbarui.', build_cart_payload($menuObj, $uid));
    }

    if ($action === 'remove') {
        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
        if ($cartItemId <= 0) {
            json_response(400, 'ID item keranjang tidak valid.', null);
        }
        if (!$menuObj->removeCartItem($uid, $cartItemId)) {
            json_response(404, 'Item keranjang tidak ditemukan.', null);
        }
        json_response(200, 'Item dihapus dari keranjang.', build_cart_payload($menuObj, $uid));
    }

    json_response(400, 'Aksi keranjang tidak dikenali.', null);
}

json_response(405, 'Metode HTTP tidak diizinkan.', null);
