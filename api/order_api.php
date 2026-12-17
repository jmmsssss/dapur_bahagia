<?php
define('API_REQUEST', true);
require_once __DIR__ . '/../config/api_helper.php';
require_once __DIR__ . '/../class/Order.php';
require_once __DIR__ . '/../class/Menu.php';

api_require_login();

$method   = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$orderObj = new Order();
$userId   = (int) current_user_id();

if ($method === 'GET') {
    $status = (string) ($_GET['status'] ?? 'all');
    $search = (string) ($_GET['search'] ?? '');
    $scope  = (string) ($_GET['scope'] ?? '');

    if (is_owner() && $scope !== 'customer') {
        $orders = $orderObj->getAllWithItems($status, $search, null, false);
    } else {
        $orders = $orderObj->getAllWithItems($status, $search, $userId, $scope === 'history');
    }

    json_response(200, 'Daftar pesanan berhasil diambil.', $orders);
}

if ($method === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'create_online') {
        $pelanggan   = trim((string) ($_POST['pelanggan'] ?? ''));
        $noHp        = trim((string) ($_POST['no_hp'] ?? ''));
        $alamat      = trim((string) ($_POST['alamat'] ?? ''));
        $catatan     = trim((string) ($_POST['catatan'] ?? ''));
        $metode    = ((string) ($_POST['metode'] ?? 'transfer')) === 'cod' ? 'cod' : 'transfer';
        $area      = (string) ($_POST['area'] ?? 'sidoarjo');

        if ($area !== 'sidoarjo') {
            json_response(400, 'Pengiriman luar Sidoarjo dilayani melalui GoFood.', null);
        }
        if ($pelanggan === '' || $noHp === '' || $alamat === '') {
            json_response(400, 'Harap lengkapi nama penerima, nomor WA, dan alamat lengkap.', null);
        }
        if (!is_valid_phone($noHp)) {
            json_response(400, 'Nomor telepon / WA harus berupa angka valid (10–15 digit).', null);
        }

        $menuObj   = new Menu();
        $cartItems = $menuObj->getCartItems($userId);
        if (empty($cartItems)) {
            json_response(400, 'Keranjang Anda masih kosong.', null);
        }

        $created = $orderObj->createOnlineOrder($userId, [
            'pelanggan' => $pelanggan,
            'no_hp'     => $noHp,
            'alamat'    => $alamat,
            'catatan'   => $catatan,
            'metode'    => $metode,
        ], $cartItems);

        if (!$created) {
            json_response(500, 'Gagal menyimpan pesanan baru.', null);
        }

        $menuObj->clearCart($userId);

        json_response(201, 'Pesanan berhasil dibuat.', $created);
    }

    if ($action === 'upload_proof') {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $order   = $orderObj->getByIdWithItems($orderId);
        if (!$order) {
            json_response(404, 'Pesanan tidak ditemukan.', null);
        }
        if (!is_owner() && (int) $order['user_id'] !== $userId) {
            json_response(403, 'Anda tidak berhak memperbarui pesanan ini.', null);
        }
        if ($order['status'] !== Order::STATUS_UNPAID || stripos((string) ($order['pembayaran'] ?? ''), 'cod') !== false) {
            json_response(400, 'Pesanan ini tidak memerlukan unggah bukti transfer.', null);
        }

        $proofPath = api_handle_uploaded_image(
            'bukti_transfer',
            'bukti',
            2097152,
            true,
            'Silakan pilih file bukti transfer terlebih dahulu.'
        );

        if (!$orderObj->attachPaymentProof($orderId, (string) $proofPath, $userId)) {
            api_delete_local_upload($proofPath);
            json_response(500, 'Gagal menyimpan bukti pembayaran.', null);
        }

        if (!empty($order['bukti_transfer']) && $order['bukti_transfer'] !== $proofPath) {
            api_delete_local_upload($order['bukti_transfer']);
        }

        $updated = $orderObj->getByIdWithItems($orderId);
        json_response(200, 'Bukti pembayaran berhasil dikirim!', $updated);
    }

    // Aksi Walk-in dan Update Status khusus Owner
    api_require_owner();

    if ($action === 'create_walkin') {
        $pelanggan  = trim((string) ($_POST['pelanggan'] ?? ''));
        $menuId     = (int) ($_POST['menu_id'] ?? 0);
        $varianNama = trim((string) ($_POST['varian_nama'] ?? ''));
        $noHp       = trim((string) ($_POST['no_hp'] ?? ''));
        $alamat     = trim((string) ($_POST['alamat'] ?? ''));
        $pembayaran = trim((string) ($_POST['pembayaran'] ?? 'COD'));

        if ($pelanggan === '') {
            json_response(400, 'Harap isi nama pelanggan terlebih dahulu.', null);
        }
        if ($noHp === '' || !is_valid_phone($noHp)) {
            json_response(400, 'Nomor HP / WA wajib diisi dengan format valid (10–15 digit angka).', null);
        }
        if ($alamat === '') {
            json_response(400, 'Harap isi alamat pelanggan terlebih dahulu.', null);
        }
        if (!in_array($pembayaran, $orderObj->getValidPaymentOptions(), true)) {
            json_response(400, 'Metode pembayaran wajib Transfer atau COD.', null);
        }
        if ($menuId <= 0) {
            json_response(400, 'Harap pilih menu yang valid dari database.', null);
        }

        $menuObj = new Menu();
        $menu    = $menuObj->getByIdWithVariants($menuId);
        if (!$menu) {
            json_response(400, 'Menu tidak ditemukan.', null);
        }

        $resolvedMenuNama   = (string) $menu['nama'];
        $resolvedVarianNama = 'Reguler';
        $resolvedHarga      = (int) $menu['harga'];

        if (!empty($menu['varian'])) {
            $matched = null;
            foreach ($menu['varian'] as $v) {
                if (strcasecmp($v['nama'], $varianNama) === 0 || (string) $v['id'] === $varianNama) {
                    $matched = $v;
                    break;
                }
            }
            if (!$matched) {
                json_response(400, 'Varian yang dipilih tidak ditemukan.', null);
            }
            $resolvedVarianNama = (string) $matched['nama'];
            $resolvedHarga      = (int) $matched['harga'];
        }

        $proofPath = api_handle_uploaded_image('bukti_transfer', 'bukti', 2097152, false);

        $created = $orderObj->createWalkinOrder($userId, [
            'pelanggan'      => $pelanggan,
            'no_hp'          => $noHp,
            'alamat'         => $alamat,
            'pembayaran'     => $pembayaran,
            'menu_id'        => (int) $menu['id'],
            'menu_nama'      => $resolvedMenuNama,
            'varian_nama'    => $resolvedVarianNama,
            'harga'          => $resolvedHarga,
            'qty'            => max(1, (int) ($_POST['qty'] ?? 1)),
            'status'         => (string) ($_POST['status'] ?? Order::STATUS_DONE),
            'catatan'        => trim((string) ($_POST['catatan'] ?? '')),
            'bukti_transfer' => (string) ($proofPath ?? ''),
        ]);

        if (!$created) {
            api_delete_local_upload($proofPath);
            json_response(500, 'Gagal mencatat pesanan walk-in.', null);
        }
        json_response(201, "Pesanan walk-in {$created['kode']} berhasil dicatat.", $created);
    }

    if ($action === 'update_order') {
        $orderId    = (int) ($_POST['order_id'] ?? 0);
        $pelanggan  = trim((string) ($_POST['pelanggan'] ?? ''));
        $noHp       = trim((string) ($_POST['no_hp'] ?? ''));
        $alamat     = trim((string) ($_POST['alamat'] ?? ''));
        $waktu      = trim((string) ($_POST['waktu'] ?? ''));
        $status     = (string) ($_POST['status'] ?? '');
        $pembayaran = trim((string) ($_POST['pembayaran'] ?? ''));
        $catatan    = trim((string) ($_POST['catatan'] ?? ''));

        if ($orderId <= 0) {
            json_response(400, 'ID pesanan tidak valid.', null);
        }
        if ($pelanggan === '') {
            json_response(400, 'Nama pelanggan wajib diisi.', null);
        }
        if ($noHp === '' || !is_valid_phone($noHp)) {
            json_response(400, 'Nomor HP / WA wajib diisi dengan format valid (10–15 digit angka).', null);
        }
        if ($alamat === '') {
            json_response(400, 'Alamat pelanggan wajib diisi.', null);
        }
        if ($status !== '' && !in_array($status, $orderObj->getValidStatuses(), true)) {
            json_response(400, 'Status pesanan tidak valid.', null);
        }
        if (!in_array($pembayaran, $orderObj->getValidPaymentOptions(), true)) {
            json_response(400, 'Metode pembayaran wajib Transfer atau COD.', null);
        }
        if ($waktu === '') {
            json_response(400, 'Waktu pesan/kirim wajib diisi.', null);
        }

        if (!$orderObj->updateOrderByOwner($orderId, [
            'pelanggan'  => $pelanggan,
            'no_hp'      => $noHp,
            'alamat'     => $alamat,
            'waktu'      => $waktu,
            'status'     => $status,
            'pembayaran' => $pembayaran,
            'catatan'    => $catatan,
        ], $userId)) {
            json_response(404, 'Pesanan tidak ditemukan atau gagal diperbarui.', null);
        }

        $updated = $orderObj->getByIdWithItems($orderId);
        json_response(200, "Pesanan {$updated['kode']} berhasil diperbarui.", $updated);
    }

    if ($action === 'update_status') {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $status  = (string) ($_POST['status'] ?? '');
        if ($orderId <= 0 || !in_array($status, $orderObj->getValidStatuses(), true)) {
            json_response(400, 'Parameter status pesanan tidak valid.', null);
        }
        if (!$orderObj->updateStatus($orderId, $status, $userId)) {
            json_response(404, 'Pesanan tidak ditemukan atau gagal diperbarui.', null);
        }
        $updated = $orderObj->getByIdWithItems($orderId);
        json_response(200, "Status {$updated['kode']} diperbarui menjadi \"{$status}\".", $updated);
    }

    if ($action === 'delete') {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        if ($orderId <= 0) {
            json_response(400, 'ID pesanan tidak valid.', null);
        }
        $deleted = $orderObj->deleteOrder($orderId);
        if (!$deleted) {
            json_response(404, 'Pesanan tidak ditemukan atau gagal dihapus.', null);
        }
        if (!empty($deleted['bukti_transfer'])) {
            api_delete_local_upload((string) $deleted['bukti_transfer']);
        }
        json_response(200, "Pesanan {$deleted['kode']} berhasil dihapus.", ['id' => $orderId]);
    }

    json_response(400, 'Aksi pesanan tidak dikenali.', null);
}

json_response(405, 'Metode HTTP tidak diizinkan.', null);
