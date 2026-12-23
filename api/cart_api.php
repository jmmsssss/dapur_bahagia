<?php
define('API_REQUEST', true); // petanda bahwa request berupa API, bukan HTML. Supaya respons dalam format JSON saat error/blm login
require_once __DIR__ . '/../config/api_helper.php';
require_once __DIR__ . '/../class/Menu.php';

$method  = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$menuObj = new Menu();
$userId  = current_user_id();

function build_cart_payload($menuObj, $userId) // helper pengisi cart, jumlah item, dan total harga dalam array
{
    $items      = $menuObj->getCartItems($userId); //ambil isi cart berupa array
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

if ($method === 'GET') { // mengambil isi keranjang
    if ($userId === null) { //jika belum login
        json_response(200, 'Keranjang kosong (tamu).', [
            'items'       => [],
            'total_items' => 0,
            'subtotal'    => 0,
        ]);
    }
    json_response(200, 'Data keranjang berhasil diambil.', build_cart_payload($menuObj, $userId));
}

if ($method === 'POST') { //CRUD keranjang
    api_require_login(); // proteksi akses khusus API

    $uid    = (int) current_user_id(); // 
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'add') { // masukkan item ke keranjang (create)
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

    if ($action === 'update_qty') { // update jumlah item di keranjang
        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
        $delta      = (int) ($_POST['delta'] ?? 0); // menyimpan perubahan quantity (draft, bukan saved)

        if ($cartItemId <= 0 || $delta === 0) {
            json_response(400, 'Parameter pembaruan jumlah tidak valid.', null);
        }
        if (!$menuObj->updateCartQty($uid, $cartItemId, $delta)) { // sesuaikan quantity item dengan delta sekaligus periksa keberhasilan
            json_response(404, 'Item keranjang tidak ditemukan.', null);
        }
        json_response(200, 'Jumlah item diperbarui.', build_cart_payload($menuObj, $uid));
    }

    if ($action === 'remove') { // hapus item dari keranjang
        $cartItemId = (int) ($_POST['cart_item_id'] ?? 0);
        if ($cartItemId <= 0) {
            json_response(400, 'ID item keranjang tidak valid.', null);
        }
        if (!$menuObj->removeCartItem($uid, $cartItemId)) { // hapus item dari keranjang sekaligus periksa keberhasilan
            json_response(404, 'Item keranjang tidak ditemukan.', null);
        }
        json_response(200, 'Item dihapus dari keranjang.', build_cart_payload($menuObj, $uid));
    }

    json_response(400, 'Aksi keranjang tidak dikenali.', null);
}

json_response(405, 'Metode HTTP tidak diizinkan.', null);
